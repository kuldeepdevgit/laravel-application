<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TemplateController extends Controller
{
    public function front(Request $request): View|BinaryFileResponse
    {
        if ($this->isInvestmentHost($request)) {
            return $this->investmentPage();
        }

        $key = Company::frontKey($request->string('company')->toString()) ?? Template::activeKey();

        return match ($key) {
            'ai' => app()->call([app(AiController::class), 'home']),
            'bootstrap' => app()->call([app(BootstrapController::class), 'home']),
            'investment' => $this->investmentPage(),
            default => app()->call([app(ShopController::class), 'home']),
        };
    }

    private function isInvestmentHost(Request $request): bool
    {
        $host = strtolower($request->getHost());

        return in_array($host, ['theleveragebiz.com', 'www.theleveragebiz.com'], true);
    }

    private function investmentPage(): BinaryFileResponse
    {
        return response()->file(public_path('investment-template/index.html'), [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    public function index(): View
    {
        return view('templates.index', [
            'templates' => Template::query()->orderBy('id')->get(),
        ]);
    }

    public function update(Template $template): RedirectResponse
    {
        $template->activate();

        return redirect()->route('templates.index')->with('status', $template->name.' is the front page.');
    }
}
