<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Database\Factories\UserMatchingDailyClosingFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMatchingDailyClosing extends Model
{
    /** @use HasFactory<UserMatchingDailyClosingFactory> */
    use BelongsToCompany, HasFactory;

    public const CARRY_NONE = 0;

    public const CARRY_LEFT = 1;

    public const CARRY_RIGHT = 2;

    public $timestamps = false;

    protected $table = 'user_matching_daily_closing';

    protected $fillable = [
        'company_id',
        'user_id',
        'matching_date',
        'myteamleftpaidmember',
        'myteamrightpaidmember',
        'total_pair',
        'flash_out',
        'carry_fard',
        'c_type',
        'total_income',
        'self_income',
        'sponsor_income',
        'grand_income',
        'upgrade_wallet',
        'recalculation_date',
        'website_role',
        'closing_type',
        'deleted_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'matching_date' => 'date',
            'myteamleftpaidmember' => 'decimal:2',
            'myteamrightpaidmember' => 'decimal:2',
            'total_pair' => 'decimal:2',
            'flash_out' => 'decimal:2',
            'carry_fard' => 'decimal:2',
            'c_type' => 'integer',
            'total_income' => 'decimal:2',
            'self_income' => 'decimal:2',
            'sponsor_income' => 'decimal:2',
            'grand_income' => 'decimal:2',
            'upgrade_wallet' => 'decimal:2',
            'recalculation_date' => 'date',
            'deleted_at' => 'integer',
        ];
    }

    /**
     * Rows that have not been removed. deleted_at is 0 on a live closing.
     *
     * @param  Builder<UserMatchingDailyClosing>  $query
     * @return Builder<UserMatchingDailyClosing>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where(function (Builder $query): void {
            $query->whereNull('deleted_at')
                ->orWhere('deleted_at', 0)
                ->orWhere('deleted_at', '0000-00-00 00:00:00')
                ->orWhere('deleted_at', '0000-00-00');
        });
    }

    /**
     * Member this closing belongs to.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function formattedDate(): string
    {
        return $this->matching_date?->format('M j, Y') ?: '—';
    }

    public function formattedLeftPaid(): string
    {
        return $this->formatNumber($this->myteamleftpaidmember);
    }

    public function formattedRightPaid(): string
    {
        return $this->formatNumber($this->myteamrightpaidmember);
    }

    public function formattedIncome(): string
    {
        return '₹'.$this->formatNumber($this->total_income);
    }

    /**
     * Member's share stored on this closing.
     */
    public function selfIncome(): float
    {
        return round((float) $this->self_income, 2);
    }

    /**
     * Sponsor's share stored on this closing.
     */
    public function sponsorIncome(): float
    {
        return round((float) $this->sponsor_income, 2);
    }

    public function formattedSelfIncome(): string
    {
        return '₹'.$this->formatNumber($this->selfIncome());
    }

    public function formattedSponsorIncome(): string
    {
        return '₹'.$this->formatNumber($this->sponsorIncome());
    }

    public function formattedCarryForward(): string
    {
        return $this->formatNumber($this->carry_fard);
    }

    public function carrySide(): string
    {
        return match ((int) $this->c_type) {
            self::CARRY_LEFT => 'Left',
            self::CARRY_RIGHT => 'Right',
            default => '—',
        };
    }

    private function formatNumber(mixed $amount): string
    {
        return number_format((float) $amount, 2);
    }
}
