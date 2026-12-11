<?php

namespace App\Models;

use Database\Factories\CompanyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
    ];

    protected static function booted(): void
    {
        static::deleting(function (Company $company): void {
            $company->deleteLogo();
        });
    }

    /**
     * @return BelongsTo<Template, $this>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public static function frontKey(?string $slug = null): ?string
    {
        if (is_string($slug) && $slug !== '') {
            $chosen = static::query()->where('slug', $slug)->with('template')->first();
            $chosenKey = $chosen?->template?->key;

            if (is_string($chosenKey) && $chosenKey !== '') {
                return $chosenKey;
            }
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
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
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
