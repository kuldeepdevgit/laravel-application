<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function front(Request $request): View
    {
        $key = Company::frontKey($request->string('company')->toString(), $request->getHost()) ?? Template::activeKey();

        return match ($key) {
            'ai' => app()->call([app(AiController::class), 'home']),
            'bootstrap' => app()->call([app(BootstrapController::class), 'home']),
            'investment' => app()->call([app(InvestmentController::class), 'home']),
            default => app()->call([app(ShopController::class), 'home']),
        };
    }

    public function index(): View
    {
        return view('templates.index', [
            'templates' => Template::query()->orderBy('id')->get(),
        ]);
    }

    public function adminIndex(): View
    {
        return view('admin.templates.index', [
            'templates' => Template::query()->orderBy('id')->get(),
        ]);
    }

    public function update(Template $template): RedirectResponse
    {
        $template->activate();

        return redirect()->route('templates.index')->with('status', $template->name.' is the front page.');
    }

    public function adminUpdate(Template $template): RedirectResponse
    {
        $template->activate();

        return redirect()->route('admin.templates.index')->with('status', $template->name.' is the front page.');
    }
}
