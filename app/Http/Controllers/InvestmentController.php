<?php

namespace App\Http\Controllers;

use App\Models\InvestmentSetting;
use Illuminate\View\View;

class InvestmentController extends Controller
{
    public function home(): View
    {
        return $this->page('investment.home');
    }

    public function plans(): View
    {
        return $this->page('investment.plans');
    }

    public function watchlist(): View
    {
        return $this->page('investment.watchlist');
    }

    public function pnl(): View
    {
        return $this->page('investment.pnl');
    }

    public function terms(): View
    {
        return $this->page('investment.legal', [
            'pageTitle' => 'terms_title',
            'pageBody' => 'terms_body',
        ]);
    }

    public function privacy(): View
    {
        return $this->page('investment.legal', [
            'pageTitle' => 'privacy_title',
            'pageBody' => 'privacy_body',
        ]);
    }

    /**
     * @param  array<string, string>  $extra
     */
    private function page(string $view, array $extra = []): View
    {
        $setting = InvestmentSetting::current();

        return view($view, array_merge([
            'setting' => $setting,
            'stats' => $setting->ofKind('stat'),
            'steps' => $setting->ofKind('step'),
            'features' => $setting->ofKind('feature'),
            'plans' => $setting->ofKind('plan'),
            'reasons' => $setting->ofKind('reason'),
            'quotes' => $setting->ofKind('quote'),
            'pnlStats' => $setting->ofKind('pnl_stat'),
            'trades' => $setting->ofKind('trade'),
        ], $extra));
    }
};
