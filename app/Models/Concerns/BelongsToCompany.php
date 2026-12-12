<?php

namespace App\Models\Concerns;

use App\Models\Company;
use App\Models\InvestmentSetting;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

trait BelongsToCompany
{
    public function initializeBelongsToCompany(): void
    {
        $this->mergeCasts([
            'company_id' => 'integer',
        ]);
    }

    /**
     * @return BelongsTo<Company, $this>
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    protected static function bootBelongsToCompany(): void
    {
        static::creating(function (Model $model): void {
            if ($model->getAttribute('company_id') !== null) {
                return;
            }

            if (! Schema::hasColumn($model->getTable(), 'company_id')) {
                return;
            }

            if ($model instanceof User && $model->user_role === 'super_admin') {
                return;
            }

            $companyId = self::companyIdFromOwner($model);

            if ($companyId === null) {
                $companyId = Company::forWebsite(request()->getHost())?->getKey();
            }

            if ($companyId !== null) {
                $model->setAttribute('company_id', $companyId);
            }
        });
    }

    private static function companyIdFromOwner(Model $model): ?int
    {
        if ($model instanceof User) {
            return null;
        }

        foreach ([
            'user_id' => User::class,
            'order_id' => Order::class,
            'investment_setting_id' => InvestmentSetting::class,
        ] as $attribute => $class) {
            $ownerId = $model->getAttribute($attribute);

            if ($ownerId === null || $ownerId === '' || (int) $ownerId === 0) {
                continue;
            }

            $companyId = $class::query()->whereKey($ownerId)->value('company_id');

            if ($companyId !== null) {
                return (int) $companyId;
            }
        }

        return null;
    }
}
