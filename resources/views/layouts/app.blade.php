
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#14532d">

    @php
        try {
            $shopName = \App\Support\CompanySettings::get('business_name')
                ?: config('app.name', 'POS');
        } catch (\Throwable $e) {
            $shopName = config('app.name', 'POS');
        }
    @endphp

    <title>@yield('title', 'Dashboard') | {{ $shopName }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >

    <style>
        :root {
            --primary: #15803d;
            --primary-dark: #14532d;
            --primary-light: #dcfce7;
            --bg: #f0fdf4;
            --surface: #ffffff;
            --surface-soft: #f8faf9;
            --text: #17251c;
            --muted: #64746a;
            --border: #e2e8e4;
            --danger: #dc2626;
            --danger-light: #fef2f2;
            --sidebar-width: 255px;
            --topbar-height: 68px;
            --radius: 14px;
            --shadow: 0 5px 20px rgba(15, 50, 28, .06);
        }

        [data-theme="dark"] {
            --bg: #101914;
            --surface: #17231b;
            --surface-soft: #1d2b22;
            --text: #e8f1eb;
            --muted: #9aada0;
            --border: #304236;
            --primary-light: #193c27;
            --danger-light: #3b1d1d;
            --shadow: 0 5px 20px rgba(0, 0, 0, .18);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, sans-serif;
            font-size: 14px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        input,
        textarea,
        select {
            font: inherit;
        }

        .app-shell {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform .25s ease;
        }

        .sidebar a i {
            width: 22px;
            min-width: 22px;
            font-size: 16px;
            margin-right: 12px;
            text-align: center;
        }

        .brand {
            height: var(--topbar-height);
            min-height: var(--topbar-height);
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 22px;
            border-bottom: 1px solid var(--border);
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            background: var(--primary);
            color: white;
            border-radius: 11px;
            font-size: 18px;
            font-weight: 800;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-caption {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 3px;
        }

        .sidebar-content {
            flex: 1;
            overflow-y: auto;
            padding: 18px 13px;
        }

        .nav-section {
            margin-bottom: 24px;
        }

        .nav-heading {
            padding: 0 11px;
            margin-bottom: 9px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.1px;
            text-transform: uppercase;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 42px;
            padding: 0 12px;
            margin: 3px 0;
            border-radius: 9px;
            color: var(--muted);
            font-weight: 600;
            transition: .2s;
        }

        .nav-link:hover {
            background: var(--surface-soft);
            color: var(--primary);
        }

        .nav-link.active {
            background: var(--primary-light);
            color: var(--primary-dark);
            font-weight: 700;
        }

        [data-theme="dark"] .nav-link.active {
            color: #86efac;
        }

        .nav-icon {
            width: 21px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-bottom {
            padding: 15px;
            border-top: 1px solid var(--border);
        }

        .company-card {
            padding: 12px;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            border-radius: 11px;
        }

        .company-card strong {
            display: block;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .company-card small {
            color: var(--muted);
        }

        /* MAIN AREA */
        .main-wrapper {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
        }

        .topbar {
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            z-index: 200;
            height: var(--topbar-height);
            min-height: var(--topbar-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 0 28px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 3px 12px rgba(15, 50, 28, .05);
        }

        .topbar-left,
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .topbar-right {
            margin-left: auto;
        }

        .page-context {
            font-size: 13px;
            font-weight: 700;
        }

        .topbar-search {
            width: 260px;
            height: 38px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--surface-soft);
            color: var(--text);
            outline: none;
        }

        .topbar-search:focus {
            border-color: var(--primary);
        }

        .icon-button {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--surface);
            color: var(--text);
            cursor: pointer;
            transition: all .2s ease;
        }

        .icon-button:hover {
            background: var(--surface-soft);
        }

        /* USER ACCOUNT */
        .user-menu {
            display: flex;
            align-items: center;
            gap: 9px;
            white-space: nowrap;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            min-width: 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary-dark);
            font-weight: 800;
        }

        [data-theme="dark"] .user-avatar {
            color: #86efac;
        }

        .user-details strong {
            display: block;
            font-size: 12px;
        }

        .user-details small {
            display: block;
            color: var(--muted);
            margin-top: 3px;
        }

        /* LOGOUT */
        .logout-form {
            margin: 0;
            padding: 0;
        }

        .logout-button {
            width: 39px;
            height: 39px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #fecaca;
            border-radius: 10px;
            background: #fff7f7;
            color: #dc2626;
            font-size: 15px;
            cursor: pointer;
            transition: all .2s ease;
        }

        .logout-button:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(220, 38, 38, .20);
            transform: translateY(-1px);
        }

        .logout-button:active {
            transform: translateY(0);
        }

        .logout-button:focus-visible {
            outline: 3px solid rgba(220, 38, 38, .25);
            outline-offset: 2px;
        }

        [data-theme="dark"] .logout-button {
            background: var(--danger-light);
            border-color: #713333;
            color: #fca5a5;
        }

        [data-theme="dark"] .logout-button:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .mobile-menu {
            display: none;
        }

        .content {
            max-width: 1600px;
            padding: 28px;
            margin: auto;
            min-height: calc(100vh - var(--topbar-height));
        }

        /* ALERTS */
        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-weight: 600;
        }

        .alert-success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        [data-theme="dark"] .alert-success {
            color: #bbf7d0;
            background: #193c27;
            border-color: #285c3a;
        }

        [data-theme="dark"] .alert-danger {
            color: #fecaca;
            background: #451c1c;
            border-color: #713333;
        }

        /* FORMS AND CARDS */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 22px;
            margin-bottom: 20px;
        }

        .card input:not([type=checkbox]):not([type=radio]),
        .card textarea,
        .card select {
            background: var(--surface-soft);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .card button[type=submit] {
            background: var(--primary);
            color: #fff;
            border: 0;
            border-radius: 9px;
            padding: 10px 18px;
            font-weight: 700;
            cursor: pointer;
        }

        .card button[type=submit]:hover {
            background: var(--primary-dark);
        }

        /* FOOTER */
        .app-footer {
            padding: 18px 28px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 11px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .sidebar-overlay {
            display: none;
        }

        /* TABLET AND MOBILE */
        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .topbar {
                left: 0;
            }

            .mobile-menu {
                display: grid;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 90;
                background: rgba(0, 0, 0, .45);
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 600px) {
            .topbar {
                padding: 0 14px;
                gap: 8px;
            }

            .topbar-search,
            .user-details,
            .page-context {
                display: none;
            }

            .content {
                padding: 16px;
            }

            .app-footer {
                padding: 16px;
            }

            .topbar-left,
            .topbar-right {
                gap: 9px;
            }

            .user-menu {
                gap: 6px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $currentUser = auth()->user();

    $userName = $currentUser->name ?? 'User';

    $assignedRole = null;

    if ($currentUser && method_exists($currentUser, 'getRoleNames')) {
        $assignedRole = $currentUser->getRoleNames()->first();
    }

    $userRole = $assignedRole ?: ucfirst(
        strtolower((string) ($currentUser->role ?? 'Staff'))
    );

    $initials = collect(explode(' ', trim($userName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');

    $isActiveUser = $currentUser && $currentUser->isActive();

    $isCompanyOwner = $isActiveUser
        && $currentUser->isCompanyOwner();

    /*
     * All sidebar permissions use the same authorization method
     * as EnsureCompanyPermission middleware.
     */
    $can = function (string $permission) use ($currentUser, $isActiveUser): bool {
        return $isActiveUser
            && $currentUser->hasStaffPermission($permission);
    };

    $canViewDashboard = $can('view dashboard');
    $canViewSales = $can('view sales');
    $canViewTransactions = $can('view transactions');
    $canViewReceipts = $can('view receipts');

    $canManageProducts = $can('manage products');

    $canViewInventory = $can('view inventory');
    $canAdjustStock = $can('adjust stock');
    $canManageSuppliers = $can('manage suppliers');
    $canManagePurchases = $can('manage purchases');

    $canViewCredit = $can('view credit');
    $canViewCustomers = $can('view customers');

    $canViewPayments = $can('view payments');
    $canManageExpenses = $can('manage expenses');

    $canViewReports = $can('view reports');
    $canViewActivity = $can('view activity logs');

    $canManageStaff = $can('manage staff');
    $canManageSettings = $can('manage settings');
    $canManageBranches = $can('manage branches');

    $routeExists = fn (string $name): bool =>
        \Illuminate\Support\Facades\Route::has($name);
@endphp

<div class="app-shell">

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="sidebar">

        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark">{{ strtoupper(substr($shopName, 0, 1)) }}</span>

            <span>
                <span class="brand-name">{{ $shopName }}</span>
                <span class="brand-caption">BUSINESS MANAGEMENT</span>
            </span>
        </a>

        <div class="sidebar-content">

            {{-- OVERVIEW --}}
            @if(
                ($canViewDashboard && $routeExists('dashboard'))
                || ($canViewSales && $routeExists('cashier.index'))
            )
                <div class="nav-section">
                    <div class="nav-heading">Overview</div>

                    @if($canViewDashboard && $routeExists('dashboard'))
                        <a href="{{ route('dashboard') }}"
                           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-gauge-high"></i></span>
                            Dashboard
                        </a>
                    @endif

                    @if($canViewSales && $routeExists('cashier.index'))
                        <a href="{{ route('cashier.index') }}"
                           class="nav-link {{ request()->routeIs('cashier.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-cash-register"></i></span>
                            Point of Sale
                        </a>
                    @endif
                </div>
            @endif

            {{-- TRADE --}}
            @if(
                ($canViewSales && $routeExists('sales.index'))
                || ($canViewTransactions && $routeExists('transactions.index'))
                || ($canViewReceipts && $routeExists('receipts.index'))
            )
                <div class="nav-section">
                    <div class="nav-heading">Trade</div>

                    @if($canViewSales && $routeExists('sales.index'))
                        <a href="{{ route('sales.index') }}"
                           class="nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                            Sales
                        </a>
                    @endif

                    @if($canViewTransactions && $routeExists('transactions.index'))
                        <a href="{{ route('transactions.index') }}"
                           class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-exchange-alt"></i></span>
                            Transactions
                        </a>
                    @endif

                    @if($canViewReceipts && $routeExists('receipts.index'))
                        <a href="{{ route('receipts.index') }}"
                           class="nav-link {{ request()->routeIs('receipts.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-receipt"></i></span>
                            Receipts
                        </a>
                    @endif
                </div>
            @endif

            {{-- CATALOGUE --}}
            @if($canManageProducts)
                <div class="nav-section">
                    <div class="nav-heading">Catalogue</div>

                    @if($routeExists('products.create'))
                        <a href="{{ route('products.create') }}"
                           class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-plus"></i></span>
                            Add Product
                        </a>
                    @endif

                    @if($routeExists('products.index'))
                        <a href="{{ route('products.index') }}"
                           class="nav-link {{ request()->routeIs('products.index', 'products.edit', 'products.show') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-box-open"></i></span>
                            Products
                        </a>
                    @endif

                    @if($routeExists('categories.create'))
                        <a href="{{ route('categories.create') }}"
                           class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-list"></i></span>
                            Categories
                        </a>
                    @endif

                    @if($routeExists('brands.create'))
                        <a href="{{ route('brands.create') }}"
                           class="nav-link {{ request()->routeIs('brands.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-tag"></i></span>
                            Brands
                        </a>
                    @endif
                </div>
            @endif

            {{-- INVENTORY --}}
            @if(
                ($canViewInventory && $routeExists('stock.index'))
                || ($canAdjustStock && $routeExists('adjustments.index'))
                || ($canManageSuppliers && $routeExists('suppliers.index'))
                || ($canManagePurchases && $routeExists('purchases.index'))
            )
                <div class="nav-section">
                    <div class="nav-heading">Inventory</div>

                    @if($canViewInventory && $routeExists('stock.index'))
                        <a href="{{ route('stock.index') }}"
                           class="nav-link {{ request()->routeIs('stock.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                            Stock Management
                        </a>
                    @endif

                    @if($canAdjustStock && $routeExists('adjustments.index'))
                        <a href="{{ route('adjustments.index') }}"
                           class="nav-link {{ request()->routeIs('adjustments.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-exchange-alt"></i></span>
                            Stock Adjustments
                        </a>
                    @endif

                    @if($canManageSuppliers && $routeExists('suppliers.index'))
                        <a href="{{ route('suppliers.index') }}"
                           class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-truck"></i></span>
                            Suppliers
                        </a>
                    @endif

                    @if($canManagePurchases && $routeExists('purchases.index'))
                        <a href="{{ route('purchases.index') }}"
                           class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-shopping-bag"></i></span>
                            Purchases
                        </a>
                    @endif
                </div>
            @endif

            {{-- FINANCE --}}
            @if(
                ($canViewCredit && $routeExists('credit.index'))
                || ($canViewPayments && $routeExists('payments.index'))
                || ($canManageExpenses && $routeExists('expenses.index'))
            )
                <div class="nav-section">
                    <div class="nav-heading">Finance</div>

                    @if($canViewCredit && $routeExists('credit.index'))
                        <a href="{{ route('credit.index') }}"
                           class="nav-link {{ request()->routeIs('credit.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                            Credit &amp; Debtors
                        </a>
                    @endif

                    @if($canViewPayments && $routeExists('payments.index'))
                        <a href="{{ route('payments.index') }}"
                           class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-money-bill-transfer"></i></span>
                            Payments
                        </a>
                    @endif

                    @if($canManageExpenses && $routeExists('expenses.index'))
                        <a href="{{ route('expenses.index') }}"
                           class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-money-bill-wave"></i></span>
                            Expenses
                        </a>
                    @endif
                </div>
            @endif

            {{-- BUSINESS INTELLIGENCE --}}
            @if(
                ($canViewReports && $routeExists('reports.index'))
                || ($canViewActivity && $routeExists('activity.index'))
            )
                <div class="nav-section">
                    <div class="nav-heading">Business Intelligence</div>

                    @if($canViewReports && $routeExists('reports.index'))
                        <a href="{{ route('reports.index') }}"
                           class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-chart-bar"></i></span>
                            Reports
                        </a>
                    @endif

                    @if($canViewActivity && $routeExists('activity.index'))
                        <a href="{{ route('activity.index') }}"
                           class="nav-link {{ request()->routeIs('activity.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-clock"></i></span>
                            Activity Logs
                        </a>
                    @endif
                </div>
            @endif

            {{-- ADMINISTRATION --}}
            @if(
                ($canManageStaff && $routeExists('staff.index'))
                || ($canViewCustomers && $routeExists('customers.index'))
                || ($canManageSettings && $routeExists('settings.edit'))
                || ($isCompanyOwner && $routeExists('settings.roles.index'))
                || ($canManageBranches && $routeExists('branches.index'))
            )
                <div class="nav-section">
                    <div class="nav-heading">Administration</div>

                    @if($canManageStaff && $routeExists('staff.index'))
                        <a href="{{ route('staff.index') }}"
                           class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-user-friends"></i></span>
                            Staff Management
                        </a>
                    @endif

                    @if($canViewCustomers && $routeExists('customers.index'))
                        <a href="{{ route('customers.index') }}"
                           class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-users"></i></span>
                            Customers
                        </a>
                    @endif

                    @if($canManageSettings && $routeExists('settings.edit'))
                        <a href="{{ route('settings.edit') }}"
                           class="nav-link {{ request()->routeIs('settings.edit', 'settings.update') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-cog"></i></span>
                            Company Settings
                        </a>
                    @endif

                    {{-- Role definitions are restricted to the Company Owner. --}}
                    @if($isCompanyOwner && $routeExists('settings.roles.index'))
                        <a href="{{ route('settings.roles.index') }}"
                           class="nav-link {{ request()->routeIs('settings.roles.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-chess-king"></i></span>
                            Roles &amp; Permissions
                        </a>
                    @endif

                    @if($canManageBranches && $routeExists('branches.index'))
                        <a href="{{ route('branches.index') }}"
                           class="nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="fa-solid fa-building"></i></span>
                            Branches
                        </a>
                    @endif
                </div>
            @endif

        </div>

        <div class="sidebar-bottom">
            <div class="company-card">
                <strong>{{ $shopName }}</strong>
                <small>Company workspace</small>
            </div>
        </div>

    </aside>

    <div class="main-wrapper">

        <header class="topbar">

            <div class="topbar-left">
                <button
                    class="icon-button mobile-menu"
                    id="mobileMenu"
                    type="button"
                    aria-label="Open navigation"
                >
                    <i class="fa-solid fa-bars"></i>
                </button>

                <span class="page-context">
                    @yield('page-heading', 'Company Workspace')
                </span>
            </div>

            <div class="topbar-right">

                <input
                    type="search"
                    class="topbar-search"
                    id="globalSearch"
                    placeholder="Search workspace... (Ctrl + K)"
                >

                <button
                    class="icon-button"
                    id="themeToggle"
                    type="button"
                    title="Toggle theme"
                    aria-label="Toggle theme"
                >
                    <i class="fa-solid fa-circle-half-stroke"></i>
                </button>

                <div class="user-menu">
                    <div class="user-avatar">{{ $initials ?: 'U' }}</div>

                    <div class="user-details">
                        <strong>{{ $userName }}</strong>
                        <small>{{ $userRole }}</small>
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('logout') }}"
                    class="logout-form"
                >
                    @csrf

                    <button
                        class="logout-button"
                        type="submit"
                        title="Logout"
                        aria-label="Logout"
                    >
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>

            </div>

        </header>

        <main class="content" id="main">

            @if(session('success'))
                <div class="alert alert-success flash">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('status'))
                <div class="alert alert-success flash">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger flash">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')

        </main>

        <footer class="app-footer">
            <span>© {{ date('Y') }} {{ $shopName }}. All rights reserved.</span>
            <span>Business Management System</span>
        </footer>

    </div>
</div>

<script>
(() => {
    const root = document.documentElement;
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const menuButton = document.getElementById('mobileMenu');
    const themeButton = document.getElementById('themeToggle');
    const searchInput = document.getElementById('globalSearch');

    // Theme
    let savedTheme = 'light';

    try {
        savedTheme = localStorage.getItem('pos-admin-theme') || 'light';
    } catch (e) {}

    root.setAttribute('data-theme', savedTheme);

    themeButton?.addEventListener('click', () => {
        const next = root.getAttribute('data-theme') === 'dark'
            ? 'light'
            : 'dark';

        root.setAttribute('data-theme', next);

        try {
            localStorage.setItem('pos-admin-theme', next);
        } catch (e) {}
    });

    // Mobile navigation
    function closeSidebar() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('show');
    }

    menuButton?.addEventListener('click', () => {
        sidebar?.classList.toggle('open');
        overlay?.classList.toggle('show');
    });

    overlay?.addEventListener('click', closeSidebar);

    // Close mobile navigation when a sidebar link is selected.
    document.querySelectorAll('.sidebar a.nav-link, .sidebar a.brand').forEach(link => {
        link.addEventListener('click', closeSidebar);
    });

    // Global search shortcut
    document.addEventListener('keydown', event => {
        if (
            (event.ctrlKey || event.metaKey) &&
            event.key.toLowerCase() === 'k'
        ) {
            event.preventDefault();
            searchInput?.focus();
        }

        if (event.key === 'Escape') {
            closeSidebar();
            searchInput?.blur();
        }
    });

    // Flash messages fade out
    document.querySelectorAll('.flash').forEach(flash => {
        setTimeout(() => {
            flash.style.transition = 'opacity .3s ease';
            flash.style.opacity = '0';

            setTimeout(() => flash.remove(), 350);
        }, 4500);
    });
})();
</script>

@stack('scripts')

</body>
</html>
