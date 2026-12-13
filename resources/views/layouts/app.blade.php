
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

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

            --radius: 8px;
            --radius-sm: 6px;
            --shadow: none;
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

            --shadow: none;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: Inter, sans-serif;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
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

        button {
            -webkit-tap-highlight-color: transparent;
        }

        .app-shell {
            min-height: 100vh;
        }

        /* =========================================================
           SIDEBAR
        ========================================================= */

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
            min-width: 38px;
            display: grid;
            place-items: center;
            background: var(--primary);
            color: #ffffff;
            border-radius: 8px;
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
            letter-spacing: .5px;
        }

        .sidebar-content {
            flex: 1;
            overflow-y: auto;
            padding: 18px 13px;
            scrollbar-width: thin;
            scrollbar-color: var(--border) transparent;
        }

        .nav-section {
            margin-bottom: 23px;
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
            min-height: 41px;
            padding: 0 12px;
            margin: 3px 0;
            border-radius: 6px;
            color: var(--muted);
            font-weight: 600;
            font-size: 13px;
            transition: background .15s ease, color .15s ease;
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
            min-width: 21px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-bottom {
            padding: 14px;
            border-top: 1px solid var(--border);
        }

        .company-card {
            padding: 12px;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            border-radius: 8px;
        }

        .company-card strong {
            display: block;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .company-card small {
            color: var(--muted);
            font-size: 11px;
        }

        /* =========================================================
           MAIN AREA
        ========================================================= */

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
        }

        .topbar-left,
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 0;
        }

        .topbar-right {
            margin-left: auto;
        }

        .page-context {
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .topbar-search {
            width: 260px;
            height: 37px;
            padding: 0 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--surface-soft);
            color: var(--text);
            outline: none;
            font-size: 12px;
            transition: border-color .15s ease;
        }

        .topbar-search:focus {
            border-color: var(--primary);
        }

        .topbar-search::placeholder {
            color: var(--muted);
        }

        .icon-button {
            width: 37px;
            height: 37px;
            min-width: 37px;
            display: grid;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--surface);
            color: var(--text);
            cursor: pointer;
            transition: background .15s ease, color .15s ease;
        }

        .icon-button:hover {
            background: var(--surface-soft);
            color: var(--primary);
        }

        /* =========================================================
           GLOBAL BRANCH SELECTOR
        ========================================================= */

        .branch-switcher {
            position: relative;
            display: flex;
            align-items: center;
            gap: 9px;
            height: 39px;
            padding: 0 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--surface-soft);
            color: var(--text);
            white-space: nowrap;
            margin: 0;
        }

        .branch-switcher > i {
            color: var(--primary);
            font-size: 14px;
        }

        .branch-switcher-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .branch-switcher-content label {
            color: var(--muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .branch-dropdown-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-width: 115px;
            max-width: 175px;
            padding: 0;
            border: 0;
            outline: none;
            background: transparent;
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-align: left;
        }

        .branch-dropdown-trigger:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 4px;
            border-radius: 3px;
        }

        .branch-dropdown-current {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .branch-dropdown-arrow {
            color: var(--muted);
            font-size: 10px;
            transition: transform .2s ease;
        }

        .branch-switcher.open .branch-dropdown-arrow {
            transform: rotate(180deg);
        }

        .branch-dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 245px;
            max-height: 310px;
            overflow-y: auto;
            padding: 6px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: var(--surface);
            z-index: 500;
        }

        .branch-switcher.open .branch-dropdown-menu {
            display: block;
            animation: branchMenuIn .15s ease;
        }

        @keyframes branchMenuIn {
            from {
                opacity: 0;
                transform: translateY(-4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .branch-dropdown-heading {
            padding: 8px 10px 9px;
            color: var(--muted);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .branch-option {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: var(--text);
            cursor: pointer;
            text-align: left;
            transition: background .15s ease;
        }

        .branch-option:hover {
            background: var(--surface-soft);
        }

        .branch-option.active {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        [data-theme="dark"] .branch-option.active {
            color: #86efac;
        }

        .branch-option-icon {
            width: 30px;
            height: 30px;
            min-width: 30px;
            display: grid;
            place-items: center;
            border-radius: 6px;
            background: var(--surface-soft);
            color: var(--primary);
            font-size: 12px;
        }

        .branch-option.active .branch-option-icon {
            background: rgba(21, 128, 61, .13);
        }

        .branch-option-details {
            min-width: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .branch-option-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 12px;
            font-weight: 700;
        }

        .branch-option-description {
            color: var(--muted);
            font-size: 10px;
        }

        .branch-option-check {
            color: var(--primary);
            font-size: 12px;
        }

        .branch-dropdown-divider {
            height: 1px;
            background: var(--border);
            margin: 6px 4px;
        }

        /* =========================================================
           USER ACCOUNT
        ========================================================= */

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
            font-size: 12px;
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
            font-size: 10px;
        }

        /* =========================================================
           LOGOUT
        ========================================================= */

        .logout-form {
            margin: 0;
            padding: 0;
        }

        .logout-button {
            width: 37px;
            height: 37px;
            min-width: 37px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #fecaca;
            border-radius: 6px;
            background: #fff7f7;
            color: #dc2626;
            font-size: 14px;
            cursor: pointer;
            transition: background .15s ease, color .15s ease;
        }

        .logout-button:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #ffffff;
        }

        .logout-button:focus-visible {
            outline: 2px solid rgba(220, 38, 38, .3);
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

        /* =========================================================
           PAGE CONTENT
        ========================================================= */

        .content {
            width: 100%;
            max-width: 1600px;
            padding: 24px 28px;
            margin: auto;
            min-height: calc(100vh - var(--topbar-height));
        }

        /* =========================================================
           ALERTS
        ========================================================= */

        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-weight: 600;
            font-size: 13px;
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

        /* =========================================================
           FORMS AND CARDS
        ========================================================= */

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            box-shadow: none;
            padding: 20px;
            margin-bottom: 18px;
        }

        .card input:not([type="checkbox"]):not([type="radio"]),
        .card textarea,
        .card select {
            background: var(--surface-soft);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 6px;
        }

        .card input:focus,
        .card textarea:focus,
        .card select:focus {
            border-color: var(--primary);
            outline: none;
        }

        .card button[type="submit"] {
            background: var(--primary);
            color: #ffffff;
            border: 0;
            border-radius: 6px;
            padding: 10px 17px;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s ease;
        }

        .card button[type="submit"]:hover {
            background: var(--primary-dark);
        }

        /* =========================================================
           FOOTER
        ========================================================= */

        .app-footer {
            padding: 16px 28px;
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

        /* =========================================================
           TABLET
        ========================================================= */

        @media (max-width: 1100px) {
            .topbar {
                padding-left: 18px;
                padding-right: 18px;
                gap: 10px;
            }

            .topbar-search {
                width: 190px;
            }

            .branch-dropdown-trigger {
                max-width: 135px;
            }

            .content {
                padding: 22px 20px;
            }
        }

        /* =========================================================
           MOBILE NAVIGATION
        ========================================================= */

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

        /* =========================================================
           SMALL MOBILE
        ========================================================= */

        @media (max-width: 600px) {
            .topbar {
                padding: 0 10px;
                gap: 6px;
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
                padding: 15px 16px;
            }

            .topbar-left,
            .topbar-right {
                gap: 7px;
            }

            .user-menu {
                gap: 5px;
            }

            .branch-switcher {
                height: 36px;
                padding: 0 7px;
                gap: 6px;
            }

            .branch-switcher > i {
                font-size: 13px;
            }

            .branch-switcher-content label {
                font-size: 8px;
            }

            .branch-dropdown-trigger {
                min-width: 75px;
                max-width: 105px;
                gap: 7px;
                font-size: 11px;
            }

            .branch-dropdown-menu {
                width: 225px;
                right: 0;
            }

            .icon-button,
            .logout-button {
                width: 35px;
                height: 35px;
                min-width: 35px;
            }
        }

        @media (max-width: 380px) {
            .branch-dropdown-trigger {
                max-width: 82px;
            }

            .topbar-right {
                gap: 5px;
            }

            .user-avatar {
                width: 32px;
                height: 32px;
                min-width: 32px;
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

    $isAdmin = $isActiveUser
        && $currentUser->hasRole('admin', 'web');

    $canSwitchAllBranches = $isCompanyOwner || $isAdmin;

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

    /*
    |--------------------------------------------------------------------------
    | Global branch context
    |--------------------------------------------------------------------------
    */

    $availableBranches = collect();
    $selectedBranch = null;
    $selectedBranchId = null;
    $isAllBranches = false;

    if ($isActiveUser) {
        try {
            if (
                \Illuminate\Support\Facades\Schema::hasTable('branches')
                && \Illuminate\Support\Facades\Schema::hasTable('branch_user')
            ) {
                $branchQuery = \App\Models\Branch::query()
                    ->where('is_active', true)
                    ->orderByDesc('is_main')
                    ->orderBy('name');

                // Company Owners and Admins can access all active branches.
                // Other employees only see branches assigned to them.
                if (!$canSwitchAllBranches) {
                    $branchQuery->whereIn('id', function ($query) use ($currentUser) {
                        $query->select('branch_id')
                            ->from('branch_user')
                            ->where('user_id', $currentUser->id);
                    });
                }

                $availableBranches = $branchQuery->get();

                $sessionBranchId = session('current_branch_id');

                // Restore the All Branches selection for Owners and Admins.
                if (
                    $canSwitchAllBranches
                    && (string) $sessionBranchId === 'all'
                ) {
                    $isAllBranches = true;
                    $selectedBranchId = 'all';
                    $selectedBranch = null;
                } else {
                    $selectedBranch = $availableBranches->first(
                        fn ($branch) =>
                            (string) $branch->id === (string) $sessionBranchId
                    );

                    // Default to Main Branch, then first available branch.
                    if (!$selectedBranch) {
                        $selectedBranch = $availableBranches->first(
                            fn ($branch) => (bool) $branch->is_main
                        ) ?: $availableBranches->first();
                    }

                    $selectedBranchId = $selectedBranch?->id;
                }
            }
        } catch (\Throwable $e) {
            report($e);

            $availableBranches = collect();
            $selectedBranch = null;
            $selectedBranchId = null;
            $isAllBranches = false;
        }
    }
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

                {{-- GLOBAL BRANCH SWITCHER --}}
                @if(
                    $isActiveUser
                    && $availableBranches->isNotEmpty()
                    && $routeExists('branch.switch')
                )
                    <form
                        method="POST"
                        action="{{ route('branch.switch') }}"
                        class="branch-switcher"
                        id="branchSwitcherForm"
                    >
                        @csrf

                        <i class="fa-solid fa-building"></i>

                        <div class="branch-switcher-content">
                            <label>Active branch</label>

                            <button
                                type="button"
                                class="branch-dropdown-trigger"
                                id="branchDropdownTrigger"
                                aria-haspopup="true"
                                aria-expanded="false"
                            >
                                <span class="branch-dropdown-current" id="branchDropdownCurrent">
                                    {{ $isAllBranches ? 'All Branches' : ($selectedBranch?->name ?? 'Select branch') }}
                                </span>

                                <i class="fa-solid fa-chevron-down branch-dropdown-arrow"></i>
                            </button>
                        </div>

                        <input
                            type="hidden"
                            name="branch_id"
                            id="branchDropdownInput"
                            value="{{ $selectedBranchId }}"
                        >

                        <div class="branch-dropdown-menu" id="branchDropdownMenu">

                            <div class="branch-dropdown-heading">
                                Select a branch
                            </div>

                            {{-- ALL BRANCHES: OWNER AND ADMIN ONLY --}}
                            @if($canSwitchAllBranches)
                                <button
                                    type="button"
                                    class="branch-option {{ $isAllBranches ? 'active' : '' }}"
                                    data-branch-id="all"
                                    data-branch-name="All Branches"
                                >
                                    <span class="branch-option-icon">
                                        <i class="fa-solid fa-building"></i>
                                    </span>

                                    <span class="branch-option-details">
                                        <span class="branch-option-name">
                                            All Branches
                                        </span>

                                        <span class="branch-option-description">
                                            Consolidated business view
                                        </span>
                                    </span>

                                    @if($isAllBranches)
                                        <i class="fa-solid fa-check branch-option-check"></i>
                                    @endif
                                </button>

                                <div class="branch-dropdown-divider"></div>
                            @endif

                            {{-- INDIVIDUAL BRANCHES --}}
                            @foreach($availableBranches as $branch)
                                <button
                                    type="button"
                                    class="branch-option {{ !$isAllBranches && (string) $selectedBranchId === (string) $branch->id ? 'active' : '' }}"
                                    data-branch-id="{{ $branch->id }}"
                                    data-branch-name="{{ $branch->name }}"
                                >
                                    <span class="branch-option-icon">
                                        <i class="fa-solid fa-store"></i>
                                    </span>

                                    <span class="branch-option-details">
                                        <span class="branch-option-name">
                                            {{ $branch->name }}
                                        </span>

                                        <span class="branch-option-description">
                                            {{ $branch->is_main ? 'Main Branch' : 'Business Branch' }}
                                        </span>
                                    </span>

                                    @if(
                                        !$isAllBranches
                                        && (string) $selectedBranchId === (string) $branch->id
                                    )
                                        <i class="fa-solid fa-check branch-option-check"></i>
                                    @endif
                                </button>
                            @endforeach

                        </div>
                    </form>
                @endif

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

    /* =========================================================
       THEME
    ========================================================= */

    let savedTheme = 'light';

    try {
        savedTheme = localStorage.getItem('pos-admin-theme') || 'light';
    } catch (e) {}

    if (!['light', 'dark'].includes(savedTheme)) {
        savedTheme = 'light';
    }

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

    /* =========================================================
       MOBILE NAVIGATION
    ========================================================= */

    function closeSidebar() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('show');

        menuButton?.setAttribute('aria-expanded', 'false');
    }

    menuButton?.addEventListener('click', () => {
        const isOpen = sidebar?.classList.toggle('open') ?? false;

        overlay?.classList.toggle('show', isOpen);

        menuButton.setAttribute('aria-expanded', String(isOpen));
    });

    overlay?.addEventListener('click', closeSidebar);

    document.querySelectorAll('.sidebar a.nav-link, .sidebar a.brand').forEach(link => {
        link.addEventListener('click', closeSidebar);
    });

    /* =========================================================
       GLOBAL SEARCH SHORTCUT
    ========================================================= */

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

    /* =========================================================
       GLOBAL BRANCH DROPDOWN
    ========================================================= */

    const branchForm = document.getElementById('branchSwitcherForm');
    const branchTrigger = document.getElementById('branchDropdownTrigger');
    const branchMenu = document.getElementById('branchDropdownMenu');
    const branchInput = document.getElementById('branchDropdownInput');

    function closeBranchDropdown() {
        if (!branchForm || !branchTrigger) return;

        branchForm.classList.remove('open');
        branchTrigger.setAttribute('aria-expanded', 'false');
    }

    branchTrigger?.addEventListener('click', event => {
        event.stopPropagation();

        const isOpen = branchForm.classList.toggle('open');

        branchTrigger.setAttribute('aria-expanded', String(isOpen));
    });

    branchMenu?.querySelectorAll('.branch-option').forEach(option => {
        option.addEventListener('click', () => {
            if (!branchInput || !branchForm) return;

            const branchId = option.dataset.branchId;

            if (!branchId) return;

            // Supports numeric branch IDs and the special "all" value.
            branchInput.value = branchId;

            closeBranchDropdown();

            branchForm.submit();
        });
    });

    document.addEventListener('click', event => {
        if (branchForm && !branchForm.contains(event.target)) {
            closeBranchDropdown();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeBranchDropdown();
        }
    });

    /* =========================================================
       FLASH MESSAGE DISMISSAL
    ========================================================= */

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
