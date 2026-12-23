<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Company;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $admin = auth()->user();
        $companyId = $admin instanceof User ? $admin->company_id : null;

        return view('admin.index', [
            'productCount' => Product::query()->count(),
            'categoryCount' => Category::query()->count(),
            'companyCount' => Company::query()->count(),
            'bannerCount' => Banner::query()->count(),
            'customerCount' => User::query()->inCompany($companyId)->count(),
            'franchiseCount' => User::query()->inCompany($companyId)->where('is_franchise', true)->count(),
            'committeeCount' => User::query()->inCompany($companyId)->where('is_committee', true)->count(),
            'orderCount' => Order::query()->count(),
        ]);
    }
}
