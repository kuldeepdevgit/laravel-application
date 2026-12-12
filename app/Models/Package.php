<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Database\Factories\PackageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    /** @use HasFactory<PackageFactory> */
    use BelongsToCompany, HasFactory;

    protected $table = 'package';

    protected $fillable = [
        'company_id',
        'package_name',
        'package_amount',
        'package_bv',
        'direct_bv',
        'package_status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'package_amount' => 'decimal:2',
            'package_bv' => 'decimal:2',
            'direct_bv' => 'decimal:2',
        ];
    }

    public function isActive(): bool
    {
        return $this->package_status === 'active';
    }

    /**
     * Confirmed BV required from members who joined directly under the sponsor.
     */
    public function directBv(): float
    {
        return round((float) $this->direct_bv, 2);
    }

    /**
     * Auto pool this package fills. 1 is silver, 2 is gold, and 3 is diamond.
     * The stored diamond name is DAIMOND.
     */
    public function poolType(): ?int
    {
        $name = strtolower($this->package_name);

        return match (true) {
            str_contains($name, 'silver') => UserAutoPoolTree::POOL_SILVER,
            str_contains($name, 'gold') => UserAutoPoolTree::POOL_GOLD,
            str_contains($name, 'diamond'), str_contains($name, 'daimond') => UserAutoPoolTree::POOL_DIAMOND,
            default => null,
        };
    }

    /**
     * Highest active package this BV qualifies for.
     */
    public static function forBv(float $bv): ?self
    {
        return static::query()
            ->where('package_status', 'active')
            ->where('package_bv', '<=', number_format($bv, 2, '.', ''))
            ->orderByDesc('package_bv')
            ->orderByDesc('id')
            ->first();
    }
}
