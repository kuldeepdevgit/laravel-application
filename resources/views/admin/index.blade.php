@extends('admin.layout')

@section('title', 'Admin — '.auth()->user()->name)

@section('heading', 'Admin')

@section('content')
    <p class="mb-4">Welcome back, {{ auth()->user()->name }}. This desk is for the super admin.</p>

    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
                <span>Customers</span>
                <strong>{{ $customerCount }}</strong>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
                <span>Franchise members</span>
                <strong>{{ $franchiseCount }}</strong>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
                <span>Committee members</span>
                <strong>{{ $committeeCount }}</strong>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
                <span>Products</span>
                <strong>{{ $productCount }}</strong>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
                <span>Categories</span>
                <strong>{{ $categoryCount }}</strong>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
                <span>Companies</span>
                <strong>{{ $companyCount }}</strong>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
                <span>Orders</span>
                <strong>{{ $orderCount }}</strong>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
                <span>Banners</span>
                <strong>{{ $bannerCount }}</strong>
            </article>
        </div>
        <div class="col-sm-6 col-xl-3">
            <article class="stat-card">
                <span>Signed in as</span>
                <strong>{{ auth()->user()->email }}</strong>
            </article>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Customer Management</h2>
                <p class="text-secondary">See every account, edit details, or sign in as that customer.</p>
                <a class="btn dash-btn" href="{{ route('admin.customers.index') }}">Open customers</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Franchise Members</h2>
                <p class="text-secondary">See every franchise member. Their user ID can be entered as a franchise sponsor ID.</p>
                <a class="btn dash-btn" href="{{ route('admin.franchises.index') }}">Open franchise members</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Committee</h2>
                <p class="text-secondary">See every committee member and the committee add and remove history.</p>
                <a class="btn dash-btn" href="{{ route('admin.committee.members') }}">Open committee</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Product</h2>
                <p class="text-secondary">Add, edit, and remove products from this admin desk.</p>
                <a class="btn dash-btn" href="{{ route('admin.products.index') }}">Open products</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Order Management</h2>
                <p class="text-secondary">See every order and the products, customer, and totals on it.</p>
                <a class="btn dash-btn" href="{{ route('admin.orders.index') }}">Open orders</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Income Management</h2>
                <p class="text-secondary">See every franchise income credit from approved orders.</p>
                <a class="btn dash-btn" href="{{ route('admin.incomes.franchise') }}">Open franchise income</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Withdrawal Management</h2>
                <p class="text-secondary">Review pending withdrawal requests, then see approved and rejected requests.</p>
                <a class="btn dash-btn" href="{{ route('admin.withdrawals.index', 'pending') }}">Open withdrawals</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Auto Pool Management</h2>
                <p class="text-secondary">See every silver, gold, and diamond auto pool seat.</p>
                <a class="btn dash-btn" href="{{ route('admin.auto-pool.index') }}">Open auto pool</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Category</h2>
                <p class="text-secondary">Add, edit, and remove categories from this admin desk.</p>
                <a class="btn dash-btn" href="{{ route('admin.categories.index') }}">Open categories</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Company</h2>
                <p class="text-secondary">Add, edit, and remove companies from this admin desk.</p>
                <a class="btn dash-btn" href="{{ route('admin.companies.index') }}">Open companies</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Investment site</h2>
                <p class="text-secondary">Edit the investment homepage, plans, watchlist, and P&amp;L.</p>
                <a class="btn dash-btn" href="{{ route('admin.investment.edit') }}">Open investment site</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Package Management</h2>
                <p class="text-secondary">List packages and review member upgrade history.</p>
                <a class="btn dash-btn" href="{{ route('admin.packages.index') }}">Open packages</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Fund Management</h2>
                <p class="text-secondary">Review fund requests, update the fund address, and send funds.</p>
                <a class="btn dash-btn" href="{{ route('admin.funds.requests') }}">Open funds</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Banner</h2>
                <p class="text-secondary">Add, edit, and remove home page banners from this admin desk.</p>
                <a class="btn dash-btn" href="{{ route('admin.banners.index') }}">Open banners</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>Email template</h2>
                <p class="text-secondary">Change the welcome, forget password, and reset password messages.</p>
                <a class="btn dash-btn" href="{{ route('admin.email.index') }}">Open email template</a>
            </section>
        </div>
        <div class="col-lg-3">
            <section class="panel h-100">
                <h2>SMTP</h2>
                <p class="text-secondary">Change the account that sends outgoing mail.</p>
                <a class="btn dash-btn" href="{{ route('admin.smtp.edit') }}">Open SMTP</a>
            </section>
        </div>
    </div>
@endsection
