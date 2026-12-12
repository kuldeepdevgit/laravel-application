<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvestmentItem extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'investment_setting_id',
        'kind',
        'position',
        'title',
        'body',
        'detail',
        'note',
        'value',
        'extra',
        'tone',
        'is_featured',
    ];

    /**
     * @return BelongsTo<InvestmentSetting, $this>
     */
    public function setting(): BelongsTo
    {
        return $this->belongsTo(InvestmentSetting::class, 'investment_setting_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_featured' => 'boolean',
        ];
    }
};
