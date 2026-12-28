<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AutoPoolController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\BootstrapController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CronJobController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailTemplateController;
use App\Http\Controllers\FundController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\InvestmentSettingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SmtpSettingController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\WithdrawalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/cron-job-service/autopool', [CronJobController::class, 'autopool'])->name('cron.autopool');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/register/sponsor', [AuthController::class, 'sponsor'])->middleware('throttle:30,1')->name('register.sponsor');
    Route::get('/register', [AuthController::class, 'createRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'storeRegister'])->middleware('throttle:10,1')->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'createForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'storeForgot'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'createReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'storeReset'])->middleware('throttle:5,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::post('/impersonation/stop', [CustomerController::class, 'stop'])->name('impersonation.stop');
    Route::get('/registered', [AuthController::class, 'registered'])->name('registered');

    Route::middleware('super-admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/franchises', [CustomerController::class, 'franchises'])->name('franchises.index');
        Route::post('/customers/{user}/franchise', [CustomerController::class, 'toggleFranchise'])->name('customers.franchise');
        Route::get('/committee/members', [CommitteeController::class, 'members'])->name('committee.members');
        Route::post('/committee/members', [CommitteeController::class, 'store'])->name('committee.members.store');
        Route::post('/committee/members/{user}', [CommitteeController::class, 'toggle'])->name('committee.toggle');
        Route::get('/committee/history', [CommitteeController::class, 'history'])->name('committee.history');
        Route::get('/customers/{user}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{user}', [CustomerController::class, 'update'])->name('customers.update');
        Route::post('/customers/{user}/login', [CustomerController::class, 'login'])->name('customers.login');
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('/incomes/franchise', [IncomeController::class, 'franchise'])->name('incomes.franchise');
        Route::get('/withdrawals/{status}', [WithdrawalController::class, 'index'])
            ->whereIn('status', ['pending', 'approved', 'rejected'])
            ->name('withdrawals.index');
        Route::patch('/withdrawals/{withdrawal}/status', [WithdrawalController::class, 'updateStatus'])->name('withdrawals.status');
        Route::get('/auto-pool', [AutoPoolController::class, 'index'])->name('auto-pool.index');
        Route::get('/auto-pool/tree', [AutoPoolController::class, 'tree'])->name('auto-pool.tree');
        Route::get('/investment', [InvestmentSettingController::class, 'edit'])->name('investment.edit');
        Route::put('/investment', [InvestmentSettingController::class, 'update'])->name('investment.update');
        Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::get('/templates', [TemplateController::class, 'adminIndex'])->name('templates.index');
        Route::patch('/templates/{template}', [TemplateController::class, 'adminUpdate'])->name('templates.update');
        Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
        Route::get('/companies/{company}/plan-list', [CompanyController::class, 'plans'])->name('companies.plans');
        Route::patch('/companies/{company}/plan-list', [CompanyController::class, 'updatePlan'])->name('companies.plans.update');
        Route::get('/companies/{company}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
        Route::put('/companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
        Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');
        Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
        Route::get('/packages/create', [PackageController::class, 'create'])->name('packages.create');
        Route::post('/packages', [PackageController::class, 'store'])->name('packages.store');
        Route::get('/packages/upgrades', [PackageController::class, 'history'])->name('packages.history');
        Route::get('/packages/qualifications', [PackageController::class, 'qualifications'])->name('packages.qualifications');
        Route::get('/packages/{package}/edit', [PackageController::class, 'edit'])->name('packages.edit');
        Route::put('/packages/{package}', [PackageController::class, 'update'])->name('packages.update');
        Route::delete('/packages/{package}', [PackageController::class, 'destroy'])->name('packages.destroy');
        Route::get('/funds/requests', [FundController::class, 'requests'])->name('funds.requests');
        Route::get('/funds/address', [FundController::class, 'address'])->name('funds.address');
        Route::get('/funds/address/create', [FundController::class, 'createAddress'])->name('funds.address.create');
        Route::post('/funds/address', [FundController::class, 'storeAddress'])->name('funds.address.store');
        Route::get('/funds/address/{fundAddress}/edit', [FundController::class, 'editAddress'])->name('funds.address.edit');
        Route::put('/funds/address/{fundAddress}', [FundController::class, 'updateAddress'])->name('funds.address.update');
        Route::delete('/funds/address/{fundAddress}', [FundController::class, 'destroyAddress'])->name('funds.address.destroy');
        Route::get('/funds/send', [FundController::class, 'send'])->name('funds.send');
        Route::post('/funds/send', [FundController::class, 'storeSend'])->name('funds.send.store');
        Route::get('/funds/history', [FundController::class, 'history'])->name('funds.history');
        Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
        Route::get('/banners/create', [BannerController::class, 'create'])->name('banners.create');
        Route::post('/banners', [BannerController::class, 'store'])->name('banners.store');
        Route::get('/banners/{banner}/edit', [BannerController::class, 'edit'])->name('banners.edit');
        Route::put('/banners/{banner}', [BannerController::class, 'update'])->name('banners.update');
        Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');
        Route::get('/email', [EmailTemplateController::class, 'index'])->name('email.index');
        Route::get('/email/{emailTemplate}/edit', [EmailTemplateController::class, 'edit'])->name('email.edit');
        Route::put('/email/{emailTemplate}', [EmailTemplateController::class, 'update'])->name('email.update');
        Route::delete('/email/{emailTemplate}', [EmailTemplateController::class, 'destroy'])->name('email.destroy');
        Route::post('/email/{emailTemplate}/resend', [EmailTemplateController::class, 'resend'])->name('email.resend');
        Route::get('/smtp', [SmtpSettingController::class, 'edit'])->name('smtp.edit');
        Route::put('/smtp', [SmtpSettingController::class, 'update'])->name('smtp.update');
    });

    Route::middleware('member')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/dashboard/edit-profile', [DashboardController::class, 'updateProfile'])->name('dashboard.profile.update');
        Route::post('/dashboard/change-password', [DashboardController::class, 'updatePassword'])->name('dashboard.password.update');
        Route::post('/dashboard/update-wallet-address', [DashboardController::class, 'updateWallet'])->name('dashboard.wallet.update');
        Route::post('/dashboard/withdrawal-now', [DashboardController::class, 'storeWithdrawal'])->name('dashboard.withdrawal.store');
        Route::get('/dashboard/orders/{order}', [DashboardController::class, 'order'])->name('dashboard.orders.show');
        Route::post('/dashboard/orders/{order}/payment', [DashboardController::class, 'storePayment'])->name('dashboard.orders.payment');
        Route::get('/user/autopool/wallet', [AutoPoolController::class, 'wallet'])->name('user.autopool.wallet');
        Route::get('/user/autopool', [AutoPoolController::class, 'show'])->name('user.autopool');
        Route::get('/dashboard/{section}', [DashboardController::class, 'section'])->name('dashboard.section');
    });
});

Route::get('/', [TemplateController::class, 'front'])->name('home');
Route::get('/investment', [InvestmentController::class, 'home'])->name('investment.home');
Route::get('/investment/plans', [InvestmentController::class, 'plans'])->name('investment.plans');
Route::get('/investment/watchlist', [InvestmentController::class, 'watchlist'])->name('investment.watchlist');
Route::get('/investment/pnl', [InvestmentController::class, 'pnl'])->name('investment.pnl');
Route::get('/investment/terms', [InvestmentController::class, 'terms'])->name('investment.terms');
Route::get('/investment/privacy', [InvestmentController::class, 'privacy'])->name('investment.privacy');
Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
Route::patch('/templates/{template}', [TemplateController::class, 'update'])->name('templates.update');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/products/{product}', [ShopController::class, 'show'])->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::post('/cart/promo', [CartController::class, 'promo'])->name('cart.promo');
Route::post('/cart/shipping', [CartController::class, 'shipping'])->name('cart.shipping');

Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

Route::get('/ai', [AiController::class, 'home'])->name('ai.home');
Route::get('/ai/product', [AiController::class, 'product'])->name('ai.product');
Route::get('/ai/pricing', [AiController::class, 'pricing'])->name('ai.pricing');
Route::get('/ai/workspace', [AiController::class, 'workspace'])->name('ai.workspace');

Route::get('/bootstrap', [BootstrapController::class, 'home'])->name('bootstrap.home');
Route::get('/bootstrap/services', [BootstrapController::class, 'services'])->name('bootstrap.services');
Route::get('/bootstrap/contact', [BootstrapController::class, 'createContact'])->name('bootstrap.contact');
Route::post('/bootstrap/contact', [BootstrapController::class, 'storeContact'])->middleware('throttle:10,1')->name('bootstrap.contact.store');

Route::post('/newsletter', function (Request $request) {
    $request->validate(['email' => ['required', 'email']]);

    return back()->with('status', 'You are on the list. This demo does not send email.');
})->name('newsletter.store');
