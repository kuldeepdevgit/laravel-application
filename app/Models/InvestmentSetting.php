<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class InvestmentSetting extends Model
{
    use BelongsToCompany;

    /**
     * @var array<string, int>
     */
    public const LIMITS = [
        'brand_mark' => 8,
        'brand_lead' => 40,
        'brand_accent' => 40,
        'brand_name' => 80,
        'hero_eyebrow' => 80,
        'hero_title' => 180,
        'hero_lede' => 2000,
        'plans_button' => 40,
        'start_button' => 40,
        'process_kicker' => 40,
        'process_title' => 120,
        'process_intro' => 2000,
        'membership_kicker' => 40,
        'membership_title' => 120,
        'membership_intro' => 2000,
        'features_kicker' => 40,
        'features_title' => 120,
        'features_intro' => 2000,
        'choose_kicker' => 40,
        'choose_title' => 120,
        'choose_intro' => 2000,
        'cta_title' => 180,
        'cta_body' => 2000,
        'cta_button' => 40,
        'reasons_kicker' => 40,
        'reasons_title' => 120,
        'reasons_intro' => 2000,
        'footer_text' => 2000,
        'copyright' => 180,
        'profit_share' => 40,
        'cycle_label' => 40,
        'loss_rule' => 80,
        'terminal_label' => 80,
        'terms_title' => 120,
        'terms_body' => 10000,
        'privacy_title' => 120,
        'privacy_body' => 10000,
        'watchlist_kicker' => 40,
        'watchlist_title' => 120,
        'watchlist_intro' => 2000,
        'watchlist_note' => 180,
        'pnl_kicker' => 40,
        'pnl_title' => 120,
        'pnl_intro' => 2000,
        'pnl_note' => 180,
    ];

    protected $fillable = [
        'company_id',
        'brand_mark',
        'brand_lead',
        'brand_accent',
        'brand_name',
        'hero_eyebrow',
        'hero_title',
        'hero_lede',
        'plans_button',
        'start_button',
        'process_kicker',
        'process_title',
        'process_intro',
        'membership_kicker',
        'membership_title',
        'membership_intro',
        'features_kicker',
        'features_title',
        'features_intro',
        'choose_kicker',
        'choose_title',
        'choose_intro',
        'cta_title',
        'cta_body',
        'cta_button',
        'reasons_kicker',
        'reasons_title',
        'reasons_intro',
        'footer_text',
        'copyright',
        'profit_share',
        'cycle_label',
        'loss_rule',
        'terminal_label',
        'terms_title',
        'terms_body',
        'privacy_title',
        'privacy_body',
        'watchlist_kicker',
        'watchlist_title',
        'watchlist_intro',
        'watchlist_note',
        'pnl_kicker',
        'pnl_title',
        'pnl_intro',
        'pnl_note',
    ];

    public static function current(): self
    {
        return static::query()->with('items')->firstOrFail();
    }

    /**
     * @return HasMany<InvestmentItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(InvestmentItem::class)->orderBy('position');
    }

    /**
     * @return list<string>
     */
    public function paragraphs(string $field): array
    {
        $text = trim((string) $this->getAttribute($field));

        if ($text === '') {
            return [];
        }

        $parts = preg_split("/\n\s*\n/", $text) ?: [];

        return array_values(array_filter(array_map(trim(...), $parts), fn (string $part): bool => $part !== ''));
    }

    /**
     * @return Collection<int, InvestmentItem>
     */
    public function ofKind(string $kind): Collection
    {
        return $this->items->where('kind', $kind)->values();
    }

    /**
     * @param  array<string, array<int, array<string, mixed>>>  $lists
     */
    public function syncLists(array $lists): void
    {
        foreach ($lists as $kind => $rows) {
            $this->items()->where('kind', $kind)->delete();
            $position = 1;

            foreach ($rows as $row) {
                if (! is_array($row)) {
                    continue;
                }

                $title = trim((string) ($row['title'] ?? ''));

                if ($title === '') {
                    continue;
                }

                $this->items()->create([
                    'kind' => $kind,
                    'position' => $position,
                    'title' => $title,
                    'body' => $this->blankToNull($row['body'] ?? null),
                    'detail' => $this->blankToNull($row['detail'] ?? null),
                    'note' => $this->blankToNull($row['note'] ?? null),
                    'value' => $this->blankToNull($row['value'] ?? null),
                    'extra' => $this->blankToNull($row['extra'] ?? null),
                    'tone' => ($row['tone'] ?? '') === 'down' ? 'down' : 'up',
                    'is_featured' => (string) ($row['is_featured'] ?? '0') === '1',
                ]);
                $position++;
            }
        }

        $this->unsetRelation('items');
    }

    private function blankToNull(mixed $value): ?string
    {
        $text = trim((string) $value);

        return $text === '' ? null : $text;
    }
};
