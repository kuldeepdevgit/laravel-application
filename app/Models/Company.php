<?php

namespace App\Models;

use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Company extends Model
{
    /** @use HasFactory<CompanyFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'email',
        'phone',
        'address',
        'website',
        'website_role',
        'shortcode',
        'template_id',
        'logo',
        'is_active',
        'company_plan',
    ];

    public const PLAN_ENABLED = 'enabled';

    public const PLAN_DISABLED = 'disabled';

    protected static function booted(): void
    {
        static::deleting(function (Company $company): void {
            $company->deleteOwnedRecords();
            $company->deleteLogo();
        });
    }

    public function delete(): ?bool
    {
        return DB::transaction(fn () => parent::delete());
    }

    /**
     * Remove every row that belongs to this website.
     * The company foreign key also cascades, so a database delete does the same.
     */
    public function deleteOwnedRecords(): void
    {
        $id = $this->getKey();

        foreach ([OrderPayment::class, Product::class, Category::class, Banner::class, FundAddress::class] as $class) {
            $class::query()
                ->where('company_id', $id)
                ->chunkById(100, function (Collection $rows): void {
                    foreach ($rows as $row) {
                        $row->delete();
                    }
                });
        }

        foreach ([
            'level_income_history',
            'wallet_entries',
            'incomes',
            'order_items',
            'orders',
            'users_package_qualification',
            'user_auto_pool_member_list',
            'user_auto_pool_tree',
            'user_matching_daily_closing',
            'user_matching_binaryabtree',
            'investment_items',
            'investment_settings',
            'package',
            'email_templates',
            'smtp_settings',
        ] as $table) {
            DB::table($table)->where('company_id', $id)->delete();
        }

        DB::table('users')
            ->where('company_id', $id)
            ->where('user_role', 'super_admin')
            ->update(['company_id' => null]);

        DB::table('users')->where('company_id', $id)->delete();
    }

    /**
     * @return BelongsTo<Template, $this>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public static function frontKey(?string $slug = null, ?string $host = null): ?string
    {
        if (is_string($slug) && $slug !== '') {
            $chosen = static::query()->where('slug', $slug)->with('template')->first();
            $chosenKey = $chosen?->template?->key;

            if (is_string($chosenKey) && $chosenKey !== '') {
                return $chosenKey;
            }
        }

        $matched = static::forHost($host);
        $matchedKey = $matched?->template?->key;

        if (is_string($matchedKey) && $matchedKey !== '') {
            return $matchedKey;
        }

        $company = static::query()
            ->where('is_active', true)
            ->whereNotNull('template_id')
            ->orderBy('id')
            ->with('template')
            ->first();
        $key = $company?->template?->key;

        return is_string($key) && $key !== '' ? $key : null;
    }

    public static function forWebsite(?string $host): ?self
    {
        $needle = static::normalizeHost($host);

        if ($needle === '' || ! Schema::hasTable('companies')) {
            return null;
        }

        return static::query()
            ->where('is_active', true)
            ->whereNotNull('website')
            ->orderBy('id')
            ->get()
            ->first(function (Company $company) use ($needle): bool {
                return static::normalizeHost($company->website) === $needle;
            });
    }

    public static function forHost(?string $host): ?self
    {
        $company = static::forWebsite($host);

        if ($company === null || $company->template_id === null) {
            return null;
        }

        return $company->load('template');
    }

    public static function normalizeHost(?string $value): string
    {
        $value = strtolower(trim((string) $value));

        if ($value === '') {
            return '';
        }

        if (! str_contains($value, '://')) {
            $value = 'http://'.$value;
        }

        $host = parse_url($value, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return '';
        }

        $bare = preg_replace('/^www\./', '', $host);

        return is_string($bare) ? $bare : $host;
    }

    public function deleteLogo(?string $path = null): void
    {
        $path ??= $this->logo;

        if (! is_string($path) || $path === '') {
            return;
        }

        if (str_starts_with($path, 'uploads/')) {
            Storage::disk('uploads')->delete(substr($path, strlen('uploads/')));

            return;
        }

        Storage::disk('public')->delete($path);
    }

    /**
     * Saved plan flag for this company. Missing values are treated as disabled.
     */
    public function matchingPlan(): string
    {
        $plan = $this->company_plan;
        $status = is_array($plan) ? ($plan['matching_plan'] ?? null) : null;

        return $status === self::PLAN_ENABLED ? self::PLAN_ENABLED : self::PLAN_DISABLED;
    }

    public function hasMatchingPlan(): bool
    {
        return $this->matchingPlan() === self::PLAN_ENABLED;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'company_plan' => 'array',
        ];
    }

    public function logoUrl(): ?string
    {
        if (! filled($this->logo)) {
            return null;
        }

        if (str_starts_with($this->logo, 'uploads/')) {
            return asset($this->logo);
        }

        return Storage::disk('public')->url($this->logo);
    }
}
