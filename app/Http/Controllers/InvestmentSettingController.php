<?php

namespace App\Http\Controllers;

use App\Models\InvestmentItem;
use App\Models\InvestmentSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InvestmentSettingController extends Controller
{
    public function edit(): View
    {
        $setting = InvestmentSetting::current();

        return view('admin.investment.edit', [
            'setting' => $setting,
            'stats' => $this->rows($setting, 'stat', ['title', 'body']),
            'steps' => $this->rows($setting, 'step', ['title', 'body']),
            'features' => $this->rows($setting, 'feature', ['title']),
            'plans' => $this->rows($setting, 'plan', ['title', 'body', 'detail', 'note', 'value', 'is_featured']),
            'reasons' => $this->rows($setting, 'reason', ['title', 'body']),
            'quotes' => $this->rows($setting, 'quote', ['title', 'value', 'extra', 'note', 'tone']),
            'pnlStats' => $this->rows($setting, 'pnl_stat', ['title', 'body']),
            'trades' => $this->rows($setting, 'trade', ['title', 'note', 'detail', 'value', 'tone']),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [];

        foreach (InvestmentSetting::LIMITS as $field => $max) {
            $rules[$field] = ['required', 'string', 'max:'.$max];
        }

        $line = ['nullable', 'string', 'max:500'];
        $rules['stats'] = ['array'];
        $rules['stats.*.title'] = $line;
        $rules['stats.*.body'] = $line;
        $rules['steps'] = ['array'];
        $rules['steps.*.title'] = $line;
        $rules['steps.*.body'] = $line;
        $rules['features'] = ['array'];
        $rules['features.*.title'] = $line;
        $rules['plans'] = ['array'];
        $rules['plans.*.title'] = $line;
        $rules['plans.*.body'] = $line;
        $rules['plans.*.detail'] = $line;
        $rules['plans.*.note'] = $line;
        $rules['plans.*.value'] = $line;
        $rules['plans.*.is_featured'] = ['nullable', 'in:0,1'];
        $rules['reasons'] = ['array'];
        $rules['reasons.*.title'] = $line;
        $rules['reasons.*.body'] = $line;
        $rules['quotes'] = ['array'];
        $rules['quotes.*.title'] = $line;
        $rules['quotes.*.value'] = $line;
        $rules['quotes.*.extra'] = $line;
        $rules['quotes.*.note'] = $line;
        $rules['quotes.*.tone'] = ['nullable', 'in:up,down'];
        $rules['pnl_stats'] = ['array'];
        $rules['pnl_stats.*.title'] = $line;
        $rules['pnl_stats.*.body'] = $line;
        $rules['trades'] = ['array'];
        $rules['trades.*.title'] = $line;
        $rules['trades.*.note'] = $line;
        $rules['trades.*.detail'] = $line;
        $rules['trades.*.value'] = $line;
        $rules['trades.*.tone'] = ['nullable', 'in:up,down'];

        $data = $request->validate($rules);

        DB::transaction(function () use ($data): void {
            $setting = InvestmentSetting::query()->firstOrFail();
            $setting->update(collect($data)->only(array_keys(InvestmentSetting::LIMITS))->all());
            $setting->syncLists([
                'stat' => $data['stats'] ?? [],
                'step' => $data['steps'] ?? [],
                'feature' => $data['features'] ?? [],
                'plan' => $data['plans'] ?? [],
                'reason' => $data['reasons'] ?? [],
                'quote' => $data['quotes'] ?? [],
                'pnl_stat' => $data['pnl_stats'] ?? [],
                'trade' => $data['trades'] ?? [],
            ]);
        });

        return redirect()
            ->route('admin.investment.edit')
            ->with('status', 'Investment site saved.');
    }

    /**
     * @param  list<string>  $keys
     * @return list<array<string, string>>
     */
    private function rows(InvestmentSetting $setting, string $kind, array $keys): array
    {
        $oldKey = match ($kind) {
            'pnl_stat' => 'pnl_stats',
            'quote' => 'quotes',
            default => $kind.'s',
        };
        $old = old($oldKey);

        if (is_array($old)) {
            return array_values($old);
        }

        $rows = $setting->ofKind($kind)->map(function (InvestmentItem $item) use ($keys): array {
            $row = [];

            foreach ($keys as $key) {
                $value = $item->getAttribute($key);
                $row[$key] = is_bool($value) ? ($value ? '1' : '0') : (string) ($value ?? '');
            }

            return $row;
        })->all();

        $blank = array_fill_keys($keys, '');

        if (in_array('is_featured', $keys, true)) {
            $blank['is_featured'] = '0';
        }

        if (in_array('tone', $keys, true)) {
            $blank['tone'] = 'up';
        }

        $rows[] = $blank;
        $rows[] = $blank;

        return $rows;
    }
};
