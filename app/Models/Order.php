<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use BelongsToCompany, HasFactory;

    /**
     * Statuses whose BV counts for a member.
     *
     * @var list<string>
     */
    public const BV_STATUSES = ['paid', 'confirmed'];

    protected $fillable = [
        'company_id',
        'number',
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'region',
        'postal',
        'country',
        'pay_method',
        'status',
        'promo',
        'subtotal',
        'discount',
        'shipping',
        'total',
        'total_bv',
        'total_dcb',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
            'total_bv' => 'decimal:2',
            'total_dcb' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return HasOne<OrderPayment, $this>
     */
    public function payment(): HasOne
    {
        return $this->hasOne(OrderPayment::class);
    }

    /**
     * @return HasOne<Income, $this>
     */
    public function franchiseIncome(): HasOne
    {
        return $this->hasOne(Income::class)->where('type', Income::TYPE_FRANCHISE);
    }

    public function formattedSubtotal(): string
    {
        return $this->rupees($this->subtotal);
    }

    public function formattedDiscount(): string
    {
        return $this->rupees($this->discount);
    }

    public function formattedShipping(): string
    {
        return $this->rupees($this->shipping);
    }

    public function formattedTotal(): string
    {
        return $this->rupees($this->total);
    }

    public function totalBv(): float
    {
        return round((float) $this->total_bv, 2);
    }

    public function formattedTotalBv(): string
    {
        return number_format($this->totalBv(), 2);
    }

    public function totalDcb(): float
    {
        return round((float) $this->total_dcb, 2);
    }

    public function formattedTotalDcb(): string
    {
        return number_format($this->totalDcb(), 2);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'confirmed' => 'Confirmed',
            'rejected' => 'Rejected',
            default => 'Pending',
        };
    }

    public function paymentLabel(): string
    {
        return match ($this->pay_method) {
            'cash' => 'Cash',
            default => ucfirst(str_replace('_', ' ', $this->pay_method)),
        };
    }

    public function shippingAddress(): string
    {
        return collect([$this->address, $this->city, $this->region, $this->postal, $this->country])
            ->filter(fn (mixed $part): bool => filled($part))
            ->implode(', ');
    }

    private function rupees(mixed $amount): string
    {
        return '₹'.number_format((float) $amount, 2);
    }
}
