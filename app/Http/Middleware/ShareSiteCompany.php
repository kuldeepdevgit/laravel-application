<?php

namespace App\Http\Middleware;

use App\Models\Company;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ShareSiteCompany
{
    /**
     * Share the company logo for the website the visitor is on.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $company = Company::forWebsite($request->getHost());
        } catch (Throwable) {
            $company = null;
        }

        View::share('siteCompany', $company);
        View::share('siteLogo', $company?->logoUrl() ?? asset('images/green-smart-india.png'));
        View::share('siteName', filled($company?->name) ? $company->name : 'Green Smart India E Services');

        return $next($request);
    }
}
