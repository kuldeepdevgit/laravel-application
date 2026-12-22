<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Database\Factories\WithdrawalFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Withdrawal extends Model
{
    /** @use HasFactory<WithdrawalFactory> */
    use BelongsToCompany, HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const FEE_PERCENT = 15.0;

    public const AVAILABLE_PERCENT = 50.0;

    public const MIN_AMOUNT = 500.0;

    protected $fillable = [
        'company_id',
        'user_id',
        'amount',
        'admin_charge',
        'tds',
        'grand_amount',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'admin_charge' => 'decimal:2',
            'tds' => 'decimal:2',
            'grand_amount' => 'decimal:2',
        ];
    }

    /**
     * Pending and approved requests reduce the member's available income.
     *
     * @param  Builder<Withdrawal>  $query
     * @return Builder<Withdrawal>
     */
    public function scopeCounted(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_PENDING, self::STATUS_APPROVED]);
    }

    /**
     * Half of the current income-wallet balance can be withdrawn.
     */
    public static function availableAmount(float $currentBalance): float
    {
        return round(max($currentBalance, 0) * self::AVAILABLE_PERCENT / 100, 2);
    }

    /**
     * Fees are 15% of the withdrawal amount.
     *
     * @return array{amount: float, admin_charge: float, tds: float, fee: float, grand_amount: float}
     */
    public static function quote(float $amount): array
    {
        $amount = round($amount, 2);
        $fee = round($amount * self::FEE_PERCENT / 100, 2);

        return [
            'amount' => $amount,
            'admin_charge' => $fee,
            'tds' => 0.0,
            'fee' => $fee,
            'grand_amount' => round($amount - $fee, 2),
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function formattedAmount(): string
    {
        return '₹'.number_format((float) $this->amount, 2);
    }

    public function feeAmount(): float
    {
        return round((float) $this->admin_charge + (float) $this->tds, 2);
    }

    public function formattedFee(): string
    {
        return '₹'.number_format($this->feeAmount(), 2);
    }

    public function formattedGrandAmount(): string
    {
        return '₹'.number_format((float) $this->grand_amount, 2);
    }

    public function formattedDate(): string
    {
        return $this->created_at?->format('M j, Y') ?: '—';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            default => 'Pending',
        };
    }
}
