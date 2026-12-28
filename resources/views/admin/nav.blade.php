<nav class="dash-nav" aria-label="Admin">
    <a class="dash-brand" href="{{ route('admin.dashboard') }}">
        <img src="{{ $siteLogo ?? asset('images/green-smart-india.png') }}" alt="{{ $siteName ?? 'Green Smart India E Services' }}" width="220" height="220">
    </a>
    <p class="admin-role">Super Admin</p>
    <a class="dash-item @if (request()->routeIs('admin.dashboard')) is-active @endif" href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
        <i class="bi bi-speedometer2" aria-hidden="true"></i>
        <span>Dashboard</span>
    </a>
    <details class="dash-group" @if (request()->routeIs('admin.customers.*', 'admin.franchises.*')) open @endif>
        <summary class="dash-item">
            <i class="bi bi-people" aria-hidden="true"></i>
            <span>Customer Management</span>
            <i class="bi bi-chevron-right dash-chevron" aria-hidden="true"></i>
        </summary>
        <div class="dash-sub">
            <a class="dash-subitem @if (request()->routeIs('admin.customers.*')) is-active @endif" href="{{ route('admin.customers.index') }}" @if (request()->routeIs('admin.customers.*')) aria-current="page" @endif>
                <i class="bi bi-person-lines-fill" aria-hidden="true"></i>
                <span>All Customers</span>
            </a>
            <a class="dash-subitem @if (request()->routeIs('admin.franchises.*')) is-active @endif" href="{{ route('admin.franchises.index') }}" @if (request()->routeIs('admin.franchises.*')) aria-current="page" @endif>
                <i class="bi bi-shop" aria-hidden="true"></i>
                <span>Franchise Members</span>
            </a>
        </div>
    </details>
    <details class="dash-group" @if (request()->routeIs('admin.committee.*')) open @endif>
        <summary class="dash-item">
            <i class="bi bi-person-badge" aria-hidden="true"></i>
            <span>Committee</span>
            <i class="bi bi-chevron-right dash-chevron" aria-hidden="true"></i>
        </summary>
        <div class="dash-sub">
            <a class="dash-subitem @if (request()->routeIs('admin.committee.members')) is-active @endif" href="{{ route('admin.committee.members') }}" @if (request()->routeIs('admin.committee.members')) aria-current="page" @endif>
                <i class="bi bi-people" aria-hidden="true"></i>
                <span>Committee Member</span>
            </a>
            <a class="dash-subitem @if (request()->routeIs('admin.committee.history')) is-active @endif" href="{{ route('admin.committee.history') }}" @if (request()->routeIs('admin.committee.history')) aria-current="page" @endif>
                <i class="bi bi-clock-history" aria-hidden="true"></i>
                <span>Committee History</span>
            </a>
        </div>
    </details>
    <a class="dash-item @if (request()->routeIs('admin.categories.*')) is-active @endif" href="{{ route('admin.categories.index') }}" @if (request()->routeIs('admin.categories.*')) aria-current="page" @endif>
        <i class="bi bi-grid" aria-hidden="true"></i>
        <span>Category</span>
    </a>
    <a class="dash-item @if (request()->routeIs('admin.products.*')) is-active @endif" href="{{ route('admin.products.index') }}" @if (request()->routeIs('admin.products.*')) aria-current="page" @endif>
        <i class="bi bi-box-seam" aria-hidden="true"></i>
        <span>Product</span>
    </a>
    <details class="dash-group" @if (request()->routeIs('admin.orders.*')) open @endif>
        <summary class="dash-item">
            <i class="bi bi-bag-check" aria-hidden="true"></i>
            <span>Order Management</span>
            <i class="bi bi-chevron-right dash-chevron" aria-hidden="true"></i>
        </summary>
        <div class="dash-sub">
            <a class="dash-subitem @if (request()->routeIs('admin.orders.*')) is-active @endif" href="{{ route('admin.orders.index') }}" @if (request()->routeIs('admin.orders.*')) aria-current="page" @endif>
                <i class="bi bi-card-list" aria-hidden="true"></i>
                <span>Show all orders</span>
            </a>
        </div>
    </details>
    <details class="dash-group" @if (request()->routeIs('admin.incomes.*')) open @endif>
        <summary class="dash-item">
            <i class="bi bi-graph-up-arrow" aria-hidden="true"></i>
            <span>Income Management</span>
            <i class="bi bi-chevron-right dash-chevron" aria-hidden="true"></i>
        </summary>
        <div class="dash-sub">
            <a class="dash-subitem @if (request()->routeIs('admin.incomes.franchise')) is-active @endif" href="{{ route('admin.incomes.franchise') }}" @if (request()->routeIs('admin.incomes.franchise')) aria-current="page" @endif>
                <i class="bi bi-clock-history" aria-hidden="true"></i>
                <span>Franchise Income History</span>
            </a>
        </div>
    </details>
    <details class="dash-group" @if (request()->routeIs('admin.withdrawals.*')) open @endif>
        <summary class="dash-item">
            <i class="bi bi-cash-coin" aria-hidden="true"></i>
            <span>Withdrawal Management</span>
            <i class="bi bi-chevron-right dash-chevron" aria-hidden="true"></i>
        </summary>
        <div class="dash-sub">
            <a class="dash-subitem @if (request()->routeIs('admin.withdrawals.index') && request()->route('status') === 'pending') is-active @endif" href="{{ route('admin.withdrawals.index', 'pending') }}" @if (request()->routeIs('admin.withdrawals.index') && request()->route('status') === 'pending') aria-current="page" @endif>
                <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                <span>Pending List</span>
            </a>
            <a class="dash-subitem @if (request()->routeIs('admin.withdrawals.index') && request()->route('status') === 'approved') is-active @endif" href="{{ route('admin.withdrawals.index', 'approved') }}" @if (request()->routeIs('admin.withdrawals.index') && request()->route('status') === 'approved') aria-current="page" @endif>
                <i class="bi bi-check-circle" aria-hidden="true"></i>
                <span>Approve List</span>
            </a>
            <a class="dash-subitem @if (request()->routeIs('admin.withdrawals.index') && request()->route('status') === 'rejected') is-active @endif" href="{{ route('admin.withdrawals.index', 'rejected') }}" @if (request()->routeIs('admin.withdrawals.index') && request()->route('status') === 'rejected') aria-current="page" @endif>
                <i class="bi bi-x-circle" aria-hidden="true"></i>
                <span>Rejected List</span>
            </a>
        </div>
    </details>
    <details class="dash-group" @if (request()->routeIs('admin.auto-pool.*')) open @endif>
        <summary class="dash-item">
            <i class="bi bi-diagram-3" aria-hidden="true"></i>
            <span>Auto Pool Management</span>
            <i class="bi bi-chevron-right dash-chevron" aria-hidden="true"></i>
        </summary>
        <div class="dash-sub">
            <a class="dash-subitem @if (request()->routeIs('admin.auto-pool.index')) is-active @endif" href="{{ route('admin.auto-pool.index') }}" @if (request()->routeIs('admin.auto-pool.index')) aria-current="page" @endif>
                <i class="bi bi-card-list" aria-hidden="true"></i>
                <span>Seat List</span>
            </a>
            <a class="dash-subitem @if (request()->routeIs('admin.auto-pool.tree')) is-active @endif" href="{{ route('admin.auto-pool.tree') }}" @if (request()->routeIs('admin.auto-pool.tree')) aria-current="page" @endif>
                <i class="bi bi-diagram-3" aria-hidden="true"></i>
                <span>Tree Structure</span>
            </a>
        </div>
    </details>
    <details class="dash-group" @if (request()->routeIs('admin.companies.*', 'admin.templates.*')) open @endif>
        <summary class="dash-item">
            <i class="bi bi-building" aria-hidden="true"></i>
            <span>Company</span>
            <i class="bi bi-chevron-right dash-chevron" aria-hidden="true"></i>
        </summary>
        <div class="dash-sub">
            <a class="dash-subitem @if (request()->routeIs('admin.companies.*')) is-active @endif" href="{{ route('admin.companies.index') }}" @if (request()->routeIs('admin.companies.*')) aria-current="page" @endif>
                <i class="bi bi-card-list" aria-hidden="true"></i>
                <span>List of Company</span>
            </a>
            <a class="dash-subitem @if (request()->routeIs('admin.templates.*')) is-active @endif" href="{{ route('admin.templates.index') }}" @if (request()->routeIs('admin.templates.*')) aria-current="page" @endif>
                <i class="bi bi-layout-text-window-reverse" aria-hidden="true"></i>
                <span>List of Template</span>
            </a>
        </div>
    </details>
    <a class="dash-item @if (request()->routeIs('admin.investment.*')) is-active @endif" href="{{ route('admin.investment.edit') }}" @if (request()->routeIs('admin.investment.*')) aria-current="page" @endif>
        <i class="bi bi-graph-up" aria-hidden="true"></i>
        <span>Investment site</span>
    </a>
    <details class="dash-group" @if (request()->routeIs('admin.packages.*')) open @endif>
        <summary class="dash-item">
            <i class="bi bi-layers" aria-hidden="true"></i>
            <span>Package Management</span>
            <i class="bi bi-chevron-right dash-chevron" aria-hidden="true"></i>
        </summary>
        <div class="dash-sub">
            <a class="dash-subitem @if (request()->routeIs('admin.packages.*') && ! request()->routeIs('admin.packages.history', 'admin.packages.qualifications')) is-active @endif" href="{{ route('admin.packages.index') }}" @if (request()->routeIs('admin.packages.*') && ! request()->routeIs('admin.packages.history', 'admin.packages.qualifications')) aria-current="page" @endif>
                <i class="bi bi-card-list" aria-hidden="true"></i>
                <span>List package</span>
            </a>
            <a class="dash-subitem @if (request()->routeIs('admin.packages.history')) is-active @endif" href="{{ route('admin.packages.history') }}" @if (request()->routeIs('admin.packages.history')) aria-current="page" @endif>
                <i class="bi bi-clock-history" aria-hidden="true"></i>
                <span>Upgrade History</span>
            </a>
            <a class="dash-subitem @if (request()->routeIs('admin.packages.qualifications')) is-active @endif" href="{{ route('admin.packages.qualifications') }}" @if (request()->routeIs('admin.packages.qualifications')) aria-current="page" @endif>
                <i class="bi bi-clock-history" aria-hidden="true"></i>
                <span>Package Qualification History</span>
            </a>
        </div>
    </details>
    <details class="dash-group" @if (request()->routeIs('admin.funds.*')) open @endif>
        <summary class="dash-item">
            <i class="bi bi-wallet2" aria-hidden="true"></i>
            <span>Fund Management</span>
            <i class="bi bi-chevron-right dash-chevron" aria-hidden="true"></i>
        </summary>
        <div class="dash-sub">
            <a class="dash-subitem @if (request()->routeIs('admin.funds.requests')) is-active @endif" href="{{ route('admin.funds.requests') }}" @if (request()->routeIs('admin.funds.requests')) aria-current="page" @endif>
                <i class="bi bi-card-list" aria-hidden="true"></i>
                <span>Fund Request List</span>
            </a>
            <a class="dash-subitem @if (request()->routeIs('admin.funds.address')) is-active @endif" href="{{ route('admin.funds.address') }}" @if (request()->routeIs('admin.funds.address')) aria-current="page" @endif>
                <i class="bi bi-wallet" aria-hidden="true"></i>
                <span>Update Fund Address</span>
            </a>
            <a class="dash-subitem @if (request()->routeIs('admin.funds.send')) is-active @endif" href="{{ route('admin.funds.send') }}" @if (request()->routeIs('admin.funds.send')) aria-current="page" @endif>
                <i class="bi bi-send" aria-hidden="true"></i>
                <span>Send Fund</span>
            </a>
            <a class="dash-subitem @if (request()->routeIs('admin.funds.history')) is-active @endif" href="{{ route('admin.funds.history') }}" @if (request()->routeIs('admin.funds.history')) aria-current="page" @endif>
                <i class="bi bi-clock-history" aria-hidden="true"></i>
                <span>Fund Transfer History</span>
            </a>
        </div>
    </details>
    <a class="dash-item @if (request()->routeIs('admin.banners.*')) is-active @endif" href="{{ route('admin.banners.index') }}" @if (request()->routeIs('admin.banners.*')) aria-current="page" @endif>
        <i class="bi bi-image" aria-hidden="true"></i>
        <span>Banner</span>
    </a>
    <a class="dash-item @if (request()->routeIs('admin.email.*')) is-active @endif" href="{{ route('admin.email.index') }}" @if (request()->routeIs('admin.email.*')) aria-current="page" @endif>
        <i class="bi bi-envelope" aria-hidden="true"></i>
        <span>Email template</span>
    </a>
    <a class="dash-item @if (request()->routeIs('admin.smtp.*')) is-active @endif" href="{{ route('admin.smtp.edit') }}" @if (request()->routeIs('admin.smtp.*')) aria-current="page" @endif>
        <i class="bi bi-hdd-network" aria-hidden="true"></i>
        <span>SMTP</span>
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="dash-item" type="submit">
            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
            <span>Logout</span>
        </button>
    </form>
</nav>
