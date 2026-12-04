
@extends('layouts.app')

@section('title', 'Sales')
@section('page-heading', 'Sales Management')

@section('content')

@php
    $summary = $summary ?? (object) [
        'orders' => 0,
        'revenue' => 0,
        'discounts' => 0,
        'tax' => 0,
    ];

    $cashiers = $cashiers ?? collect();
    $orders = $orders ?? collect();

    $filtersActive = request()->hasAny([
        'date_preset', 'from', 'to', 'status', 'user_id', 'method', 'search'
    ]);

    $datePreset = request(
        'date_preset',
        (request()->filled('from') || request()->filled('to'))
            ? 'custom'
            : 'all'
    );

    $statuses = [
        'paid' => 'Paid',
        'pending' => 'Pending',
        'cancelled' => 'Cancelled',
        'refunded' => 'Refunded',
    ];

    $statusStyles = [
        'paid' => 'paid',
        'pending' => 'pending',
        'cancelled' => 'cancelled',
        'refunded' => 'refunded',
    ];
@endphp

<style>
/* =========================================================
   SALES MANAGEMENT
========================================================= */

.sales-page {
    --s-bg: #f5f8f6;
    --s-card: #ffffff;
    --s-text: #17251d;
    --s-muted: #718078;
    --s-border: #e4ebe6;
    --s-soft: #eff7f1;
    --s-green: #15803d;
    --s-green-dark: #166534;

    width: 100%;
    min-width: 0;
    color: var(--s-text);
}

html.dark .sales-page,
body.dark .sales-page,
[data-theme="dark"] .sales-page {
    --s-bg: #101a14;
    --s-card: #17231b;
    --s-text: #e5eee8;
    --s-muted: #9aaba0;
    --s-border: #2a3a30;
    --s-soft: #1d3325;
    --s-green: #4ade80;
    --s-green-dark: #22c55e;
}

/* =========================================================
   PAGE HEADING
========================================================= */

.sales-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 23px;
}

.sales-eyebrow {
    color: var(--s-green);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .13em;
    text-transform: uppercase;
    margin-bottom: 7px;
}

.sales-title {
    color: var(--s-text);
    font-size: clamp(24px, 3vw, 32px);
    font-weight: 800;
    letter-spacing: -.04em;
    margin: 0;
}

/* =========================================================
   BUTTONS
========================================================= */

.sales-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 0 14px;
    border-radius: 10px;
    border: 1px solid var(--s-border);
    background: var(--s-card);
    color: var(--s-text);
    text-decoration: none;
    font-size: 12px;
    font-weight: 750;
    cursor: pointer;
    transition: .2s ease;
    white-space: nowrap;
    font-family: inherit;
}

.sales-btn:hover {
    background: var(--s-soft);
    color: var(--s-green);
    border-color: var(--s-green);
}

.sales-btn-primary {
    background: var(--s-green);
    color: #ffffff;
    border-color: var(--s-green);
}

.sales-btn-primary:hover {
    background: var(--s-green-dark);
    color: #ffffff;
}

/* =========================================================
   SUMMARY CARDS
========================================================= */

.sales-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 20px;
}

.sales-stat {
    background: var(--s-card);
    border: 1px solid var(--s-border);
    border-radius: 15px;
    padding: 17px;
    min-width: 0;
}

.sales-stat-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.sales-stat-label {
    font-size: 12px;
    font-weight: 650;
    color: var(--s-muted);
}

.sales-stat-value {
    font-size: clamp(20px, 2.5vw, 25px);
    font-weight: 800;
    letter-spacing: -.04em;
    color: var(--s-text);
    margin-top: 12px;
    overflow-wrap: anywhere;
}

.sales-stat-note {
    color: var(--s-muted);
    font-size: 11px;
    margin-top: 4px;
}

/* =========================================================
   PANELS
========================================================= */

.sales-panel {
    background: var(--s-card);
    border: 1px solid var(--s-border);
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 18px;
    position: relative;
}

.sales-panel-header {
    padding: 16px 18px;
    border-bottom: 1px solid var(--s-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.sales-panel-title {
    font-size: 14px;
    font-weight: 800;
    color: var(--s-text);
}

.sales-panel-subtitle {
    color: var(--s-muted);
    font-size: 11px;
    margin-top: 4px;
}

/*
 * Important:
 * The filter panel must allow dropdowns to extend outside
 * the panel instead of clipping their menus.
 */
.sales-filter-panel {
    overflow: visible;
    z-index: 20;
}

/* =========================================================
   FILTER FORM
========================================================= */

.sales-filter-form {
    padding: 17px;
}

.sales-filter-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 13px;
}

.sales-field {
    min-width: 0;
    position: relative;
}

.sales-field label {
    display: block;
    color: var(--s-muted);
    font-size: 11px;
    font-weight: 750;
    margin-bottom: 7px;
}

.sales-control {
    width: 100%;
    height: 41px;
    min-width: 0;
    border: 1px solid var(--s-border);
    border-radius: 10px;
    background: var(--s-card);
    color: var(--s-text);
    padding: 0 11px;
    outline: none;
    font-size: 12px;
    font-family: inherit;
}

.sales-control:focus {
    border-color: var(--s-green);
    box-shadow: 0 0 0 3px color-mix(
        in srgb,
        var(--s-green) 13%,
        transparent
    );
}

.sales-filter-bottom {
    display: flex;
    align-items: flex-end;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 14px;
}

.sales-search-field {
    flex: 1 1 260px;
    min-width: 180px;
}

.sales-filter-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

/* =========================================================
   CUSTOM DROPDOWNS
========================================================= */

.sales-custom-select {
    position: relative;
    width: 100%;
    min-width: 0;
}

/* Keep original select as the actual form control. */
.sales-custom-select > select {
    position: absolute !important;
    width: 1px !important;
    height: 1px !important;
    padding: 0 !important;
    margin: -1px !important;
    overflow: hidden !important;
    clip: rect(0, 0, 0, 0) !important;
    white-space: nowrap !important;
    border: 0 !important;
}

/* Dropdown trigger */

.sales-custom-trigger {
    width: 100%;
    height: 41px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 0 13px;

    border: 1px solid var(--s-border);
    border-radius: 10px;

    background: var(--s-card);
    color: var(--s-text);

    font-family: inherit;
    font-size: 12px;
    font-weight: 650;
    text-align: left;

    cursor: pointer;

    transition:
        border-color .2s ease,
        box-shadow .2s ease,
        background .2s ease;
}

.sales-custom-trigger:hover {
    border-color: var(--s-green);
}

.sales-custom-select.is-open .sales-custom-trigger {
    border-color: var(--s-green);

    box-shadow: 0 0 0 3px color-mix(
        in srgb,
        var(--s-green) 12%,
        transparent
    );
}

.sales-custom-trigger:focus-visible {
    outline: 2px solid var(--s-green);
    outline-offset: 2px;
}

.sales-custom-trigger > span:first-child {
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.sales-custom-chevron {
    flex-shrink: 0;
    color: var(--s-muted);
    font-size: 13px;
    transition: transform .2s ease;
}

.sales-custom-select.is-open .sales-custom-chevron {
    transform: rotate(180deg);
}

/* Dropdown menu */

.sales-custom-menu {
    display: none;

    position: absolute;
    z-index: 9999;

    top: calc(100% + 7px);
    left: 0;
    right: 0;

    /*
     * Every option remains available.
     * Longer lists can be accessed by scrolling.
     */
    max-height: min(320px, 55vh);
    overflow-y: auto;
    overflow-x: hidden;

    padding: 5px;

    border: 1px solid var(--s-border);
    border-radius: 12px;

    background: var(--s-card);

    box-shadow: 0 14px 35px rgba(0, 0, 0, .13);

    overscroll-behavior: contain;

    scrollbar-width: thin;
    scrollbar-color: var(--s-muted) transparent;
}

.sales-custom-select.is-open .sales-custom-menu {
    display: block;
}

@keyframes salesDropdownIn {
    from {
        opacity: 0;
        transform: translateY(-5px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.sales-custom-select.is-open .sales-custom-menu {
    animation: salesDropdownIn .16s ease;
}

/* Individual options */

.sales-custom-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;

    width: 100%;
    min-height: 38px;

    padding: 9px 11px;

    border: 0;
    border-radius: 8px;

    background: transparent;
    color: var(--s-text);

    font-family: inherit;
    font-size: 12px;
    font-weight: 550;
    text-align: left;

    cursor: pointer;

    transition:
        background .15s ease,
        color .15s ease;
}

.sales-custom-option:hover {
    background: var(--s-soft);
    color: var(--s-green);
}

.sales-custom-option[aria-selected="true"] {
    background: var(--s-soft);
    color: var(--s-green);
    font-weight: 750;
}

.sales-custom-option[aria-selected="true"]::after {
    content: "✓";
    font-size: 13px;
    font-weight: 900;
}

.sales-custom-option:focus-visible {
    outline: 2px solid var(--s-green);
    outline-offset: -2px;
}

/* Scrollbar */

.sales-custom-menu::-webkit-scrollbar {
    width: 6px;
}

.sales-custom-menu::-webkit-scrollbar-track {
    background: transparent;
}

.sales-custom-menu::-webkit-scrollbar-thumb {
    background: var(--s-border);
    border-radius: 10px;
}

.sales-custom-menu::-webkit-scrollbar-thumb:hover {
    background: var(--s-muted);
}

/* Dark mode dropdown */

html.dark .sales-custom-menu,
body.dark .sales-custom-menu,
[data-theme="dark"] .sales-custom-menu {
    box-shadow: 0 14px 35px rgba(0, 0, 0, .35);
}

/* =========================================================
   SALES TABLE
========================================================= */

.sales-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.sales-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

.sales-table th {
    padding: 13px 16px;
    text-align: left;
    white-space: nowrap;
    background: var(--s-bg);
    color: var(--s-muted);
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .08em;
    font-weight: 800;
}

.sales-table td {
    padding: 14px 16px;
    border-top: 1px solid var(--s-border);
    color: var(--s-text);
    font-size: 12px;
    vertical-align: middle;
}

.sales-table tbody tr {
    transition: background .15s ease;
}

.sales-table tbody tr:hover {
    background: var(--s-bg);
}

.sales-receipt {
    color: var(--s-green);
    font-weight: 800;
    text-decoration: none;
}

.sales-receipt:hover {
    text-decoration: underline;
}

.sales-primary-text {
    font-weight: 750;
    color: var(--s-text);
}

.sales-secondary-text {
    font-size: 11px;
    color: var(--s-muted);
    margin-top: 4px;
}

/* =========================================================
   STATUS BADGES
========================================================= */

.sales-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 9px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.sales-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.sales-status.paid {
    color: #15803d;
    background: #dcfce7;
}

.sales-status.pending {
    color: #a16207;
    background: #fef3c7;
}

.sales-status.cancelled {
    color: #b91c1c;
    background: #fee2e2;
}

.sales-status.refunded {
    color: #6d28d9;
    background: #ede9fe;
}

/* =========================================================
   TABLE ACTIONS
========================================================= */

.sales-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 7px;
}

.sales-action {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    min-height: 31px;
    padding: 0 10px;
    border-radius: 8px;
    border: 1px solid var(--s-border);
    background: var(--s-card);
    color: var(--s-text);
    font-size: 11px;
    font-weight: 750;
    text-decoration: none;
    white-space: nowrap;
}

.sales-action:hover {
    background: var(--s-soft);
    color: var(--s-green);
    border-color: var(--s-green);
}

/* =========================================================
   EMPTY STATE
========================================================= */

.sales-empty {
    text-align: center;
    padding: 55px 20px;
    color: var(--s-muted);
}

.sales-empty-icon {
    display: grid;
    place-items: center;
    width: 54px;
    height: 54px;
    border-radius: 16px;
    margin: 0 auto 13px;
    background: var(--s-soft);
    color: var(--s-green);
    font-size: 23px;
}

.sales-empty strong {
    color: var(--s-text);
    font-size: 14px;
}

.sales-empty p {
    font-size: 12px;
    margin: 6px 0 15px;
}

/* =========================================================
   PAGINATION
========================================================= */

.sales-pagination {
    padding: 15px 17px;
    border-top: 1px solid var(--s-border);
}

.sales-pagination nav {
    display: flex;
    justify-content: flex-end;
}

.sales-pagination svg {
    width: 16px;
    height: 16px;
}

.sales-pagination p {
    color: var(--s-muted);
    font-size: 12px;
}

/* =========================================================
   MOBILE
========================================================= */

.sales-mobile-hint {
    display: none;
    padding: 9px 15px;
    font-size: 11px;
    color: var(--s-muted);
    border-bottom: 1px solid var(--s-border);
}

@media(max-width: 950px) {
    .sales-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .sales-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 560px) {
    .sales-stats {
        gap: 9px;
    }

    .sales-stat {
        padding: 13px;
    }

    .sales-stat-value {
        font-size: 20px;
    }

    .sales-filter-grid {
        grid-template-columns: 1fr;
    }

    .sales-filter-actions {
        width: 100%;
    }

    .sales-filter-actions .sales-btn {
        flex: 1;
    }

    .sales-filter-bottom {
        align-items: stretch;
    }

    .sales-search-field {
        flex-basis: 100%;
    }

    .sales-heading > .sales-btn {
        width: 100%;
    }

    .sales-mobile-hint {
        display: block;
    }

    .sales-custom-menu {
        max-height: min(300px, 50vh);
    }
}
</style>

<div class="sales-page">

    {{-- PAGE HEADING --}}
    <div class="sales-heading">

        <div></div>

        <div style="display:flex;gap:8px;flex-wrap:wrap">

            <a href="{{ route('sales.export', request()->query()) }}"
               class="sales-btn">
                <span>↓</span> Export CSV
            </a>

            <a href="{{ route('sales.export.pdf', request()->query()) }}"
               class="sales-btn sales-btn-primary">
                <span>↓</span> Export PDF
            </a>

        </div>

    </div>

    {{-- SUMMARY CARDS --}}
    <div class="sales-stats">

        <div class="sales-stat">
            <div class="sales-stat-top">
                <span class="sales-stat-label">Total Sales</span>
            </div>

            <div class="sales-stat-value">
                {{ number_format($summary->orders ?? 0) }}
            </div>

            <div class="sales-stat-note">
                Matching transactions
            </div>
        </div>

        <div class="sales-stat">
            <div class="sales-stat-top">
                <span class="sales-stat-label">Total Revenue</span>
            </div>

            <div class="sales-stat-value">
                {{ number_format((float) ($summary->revenue ?? 0), 2) }}
            </div>

            <div class="sales-stat-note">
                Sales revenue
            </div>
        </div>

        <div class="sales-stat">
            <div class="sales-stat-top">
                <span class="sales-stat-label">Discounts</span>
            </div>

            <div class="sales-stat-value">
                {{ number_format((float) ($summary->discounts ?? 0), 2) }}
            </div>

            <div class="sales-stat-note">
                Total discounts applied
            </div>
        </div>

        <div class="sales-stat">
            <div class="sales-stat-top">
                <span class="sales-stat-label">Tax Collected</span>
            </div>

            <div class="sales-stat-value">
                {{ number_format((float) ($summary->tax ?? 0), 2) }}
            </div>

            <div class="sales-stat-note">
                Tax across matching sales
            </div>
        </div>

    </div>

    {{-- FILTERS --}}
    <div class="sales-panel sales-filter-panel">

        <div class="sales-panel-header">

            <div>
                <div class="sales-panel-title">
                    Filter transactions
                </div>
            </div>

            @if($filtersActive)
                <span class="sales-status paid">
                    Filters applied
                </span>
            @endif

        </div>

        <form method="GET"
              action="{{ route('sales.index') }}"
              class="sales-filter-form">

            <div class="sales-filter-grid">

                {{-- REPORTING PERIOD --}}
                <div class="sales-field">

                    <label for="sales-date-preset">
                        Reporting period
                    </label>

                    <select id="sales-date-preset"
                            name="date_preset"
                            class="sales-control">

                        <option value="all" @selected($datePreset === 'all')>
                            All time
                        </option>

                        <option value="today" @selected($datePreset === 'today')>
                            Today
                        </option>

                        <option value="yesterday" @selected($datePreset === 'yesterday')>
                            Yesterday
                        </option>

                        <option value="this_week" @selected($datePreset === 'this_week')>
                            This week
                        </option>

                        <option value="this_month" @selected($datePreset === 'this_month')>
                            This month
                        </option>

                        <option value="custom" @selected($datePreset === 'custom')>
                            Custom range
                        </option>

                    </select>

                </div>

                {{-- FROM DATE --}}
                <div class="sales-field">

                    <label for="sales-from">
                        From date
                    </label>

                    <input id="sales-from"
                           type="date"
                           name="from"
                           value="{{ request('from') }}"
                           class="sales-control">

                </div>

                {{-- TO DATE --}}
                <div class="sales-field">

                    <label for="sales-to">
                        To date
                    </label>

                    <input id="sales-to"
                           type="date"
                           name="to"
                           value="{{ request('to') }}"
                           class="sales-control">

                </div>

                {{-- PAYMENT STATUS --}}
                <div class="sales-field">

                    <label for="sales-status">
                        Payment status
                    </label>

                    <select id="sales-status"
                            name="status"
                            class="sales-control">

                        <option value="">
                            Paid (default)
                        </option>

                        @foreach($statuses as $value => $label)

                            <option value="{{ $value }}"
                                @selected(request('status') === $value)>
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- CASHIER --}}
                <div class="sales-field">

                    <label for="sales-cashier">
                        Cashier
                    </label>

                    <select id="sales-cashier"
                            name="user_id"
                            class="sales-control">

                        <option value="">
                            All cashiers
                        </option>

                        @foreach($cashiers as $cashier)

                            <option value="{{ $cashier->id }}"
                                @selected(
                                    (string) request('user_id') ===
                                    (string) $cashier->id
                                )>
                                {{ $cashier->name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- PAYMENT METHOD --}}
                <div class="sales-field">

                    <label for="sales-method">
                        Payment method
                    </label>

                    <select id="sales-method"
                            name="method"
                            class="sales-control">

                        <option value="">
                            All methods
                        </option>

                        <option value="cash"
                            @selected(request('method') === 'cash')>
                            Cash
                        </option>

                        <option value="mpesa"
                            @selected(request('method') === 'mpesa')>
                            M-Pesa
                        </option>

                    </select>

                </div>

            </div>

            {{-- SEARCH AND FILTER BUTTONS --}}
            <div class="sales-filter-bottom">

                <div class="sales-field sales-search-field">

                    <label for="sales-search">
                        Search transactions
                    </label>

                    <input id="sales-search"
                           type="search"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Receipt number, customer or phone..."
                           class="sales-control">

                </div>

                <div class="sales-filter-actions">

                    <button type="submit"
                            class="sales-btn sales-btn-primary">
                        <span>⌕</span> Apply filters
                    </button>

                    @if($filtersActive)

                        <a href="{{ route('sales.index') }}"
                           class="sales-btn">
                            Reset filters
                        </a>

                    @endif

                </div>

            </div>

        </form>

    </div>

    {{-- TRANSACTIONS TABLE --}}
    <div class="sales-panel">

        <div class="sales-panel-header">

            <div>
                <div class="sales-panel-title">
                    Sales transactions
                </div>
            </div>

            <span class="sales-panel-subtitle">
                {{ method_exists($orders, 'total') ? number_format($orders->total()) : number_format($orders->count()) }}
                records
            </span>

        </div>

        <div class="sales-mobile-hint">
            Scroll horizontally to view all transaction details.
        </div>

        <div class="sales-table-wrap">

            <table class="sales-table">

                <thead>
                    <tr>
                        <th>Receipt</th>
                        <th>Date & Time</th>
                        <th>Cashier</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                        @php
                            $status = strtolower($order->status ?? 'pending');
                            $statusClass = $statusStyles[$status] ?? 'pending';
                        @endphp

                        <tr>

                            <td>

                                <a href="{{ route('sales.show', $order) }}"
                                   class="sales-receipt">
                                    {{ $order->receipt_no }}
                                </a>

                            </td>

                            <td>

                                <div class="sales-primary-text">
                                    {{ $order->created_at?->format('d M Y') ?? '-' }}
                                </div>

                                <div class="sales-secondary-text">
                                    {{ $order->created_at?->format('H:i') ?? '-' }}
                                </div>

                            </td>

                            <td>
                                <div class="sales-primary-text">
                                    {{ $order->user->name ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="sales-primary-text">
                                    {{ $order->customer->name ?? 'Walk-in Customer' }}
                                </div>
                            </td>

                            <td>

                                <span class="sales-status {{ $statusClass }}">
                                    {{ ucfirst($status) }}
                                </span>

                            </td>

                            <td>

                                <div class="sales-primary-text">
                                    {{ number_format((float) $order->total, 2) }}
                                </div>

                            </td>

                            <td>

                                <div class="sales-actions">

                                    <a href="{{ route('sales.show', $order) }}"
                                       class="sales-action">
                                        View
                                    </a>

                                    @if($order->status === 'paid')

                                        <a href="{{ route('receipts.show', $order) }}"
                                           class="sales-action">
                                            Receipt
                                        </a>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7">

                                <div class="sales-empty">

                                    <div class="sales-empty-icon">
                                        ⌕
                                    </div>

                                    <strong>No sales found</strong>

                                    <p>
                                        No transactions match your current filters.
                                        Try adjusting your search or date range.
                                    </p>

                                    @if($filtersActive)

                                        <a href="{{ route('sales.index') }}"
                                           class="sales-btn">
                                            Clear all filters
                                        </a>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if(method_exists($orders, 'hasPages') && $orders->hasPages())

            <div class="sales-pagination">
                {{ $orders->withQueryString()->links() }}
            </div>

        @endif

    </div>

</div>

<script>
(function () {

    'use strict';

    const form = document.querySelector('.sales-filter-form');

    if (!form) return;

    /*
    |--------------------------------------------------------------------------
    | CUSTOM DROPDOWN INITIALIZATION
    |--------------------------------------------------------------------------
    */

    const dropdowns = [];

    function closeDropdown(wrapper) {

        wrapper.classList.remove('is-open');

        const trigger = wrapper.querySelector(
            '.sales-custom-trigger'
        );

        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
        }
    }

    function closeAllDropdowns(except = null) {

        dropdowns.forEach(function (dropdown) {

            if (dropdown.wrapper !== except) {
                closeDropdown(dropdown.wrapper);
            }

        });

    }

    function refreshDropdown(dropdown) {

        const select = dropdown.select;

        const selectedIndex = select.selectedIndex;

        const selectedOption = select.options[selectedIndex];

        dropdown.label.textContent = selectedOption
            ? selectedOption.textContent.trim()
            : 'Select';

        dropdown.options.forEach(function (item, index) {

            item.setAttribute(
                'aria-selected',
                index === selectedIndex ? 'true' : 'false'
            );

        });
    }

    form.querySelectorAll('select.sales-control').forEach(function (select) {

        if (select.dataset.customized === '1') {
            return;
        }

        select.dataset.customized = '1';

        /*
         * Wrapper
         */

        const wrapper = document.createElement('div');

        wrapper.className = 'sales-custom-select';

        select.parentNode.insertBefore(wrapper, select);

        wrapper.appendChild(select);

        /*
         * Trigger
         */

        const trigger = document.createElement('button');

        trigger.type = 'button';

        trigger.className = 'sales-custom-trigger';

        trigger.setAttribute('aria-haspopup', 'listbox');

        trigger.setAttribute('aria-expanded', 'false');

        const label = document.createElement('span');

        const chevron = document.createElement('span');

        chevron.className = 'sales-custom-chevron';

        chevron.textContent = '▾';

        trigger.append(label, chevron);

        /*
         * Menu
         */

        const menu = document.createElement('div');

        menu.className = 'sales-custom-menu';

        menu.setAttribute('role', 'listbox');

        const options = [];

        /*
         * Create an option for EVERY native select option.
         * No options are removed or limited.
         */

        Array.from(select.options).forEach(function (option, index) {

            const item = document.createElement('button');

            item.type = 'button';

            item.className = 'sales-custom-option';

            item.textContent = option.textContent.trim();

            item.setAttribute('role', 'option');

            item.setAttribute('aria-selected', 'false');

            if (option.disabled) {
                item.disabled = true;
            }

            item.addEventListener('click', function () {

                if (option.disabled) {
                    return;
                }

                select.selectedIndex = index;

                /*
                 * Keep the original select synchronized
                 * so Laravel receives the correct value.
                 */

                select.dispatchEvent(
                    new Event('change', {
                        bubbles: true
                    })
                );

                refreshDropdown(dropdown);

                closeDropdown(wrapper);

                trigger.focus();

            });

            options.push(item);

            menu.appendChild(item);

        });

        /*
         * Dropdown data
         */

        const dropdown = {
            wrapper: wrapper,
            trigger: trigger,
            label: label,
            menu: menu,
            select: select,
            options: options
        };

        dropdowns.push(dropdown);

        /*
         * Trigger click
         */

        trigger.addEventListener('click', function () {

            const opening = !wrapper.classList.contains('is-open');

            closeAllDropdowns();

            if (opening) {

                wrapper.classList.add('is-open');

                trigger.setAttribute('aria-expanded', 'true');

                refreshDropdown(dropdown);

            }

        });

        /*
         * Keep custom dropdown updated if native select changes.
         */

        select.addEventListener('change', function () {

            refreshDropdown(dropdown);

        });

        wrapper.append(trigger, menu);

        refreshDropdown(dropdown);

    });

    /*
    |--------------------------------------------------------------------------
    | CLOSE DROPDOWNS WHEN CLICKING OUTSIDE
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function (event) {

        if (!event.target.closest('.sales-custom-select')) {

            closeAllDropdowns();

        }

    });

    /*
    |--------------------------------------------------------------------------
    | KEYBOARD SUPPORT
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function (event) {

        const active = dropdowns.find(function (dropdown) {

            return dropdown.wrapper.classList.contains('is-open');

        });

        if (!active) return;

        /*
         * Escape closes dropdown.
         */

        if (event.key === 'Escape') {

            closeDropdown(active.wrapper);

            active.trigger.focus();

            return;

        }

        /*
         * Arrow navigation.
         */

        if (
            event.key === 'ArrowDown' ||
            event.key === 'ArrowUp'
        ) {

            event.preventDefault();

            const enabledOptions = active.options
                .map(function (item, index) {

                    return {
                        item: item,
                        index: index,
                        disabled: active.select.options[index].disabled
                    };

                })
                .filter(function (option) {

                    return !option.disabled;

                });

            if (!enabledOptions.length) return;

            let current = enabledOptions.findIndex(function (option) {

                return option.index === active.select.selectedIndex;

            });

            if (event.key === 'ArrowDown') {

                current = (current + 1) % enabledOptions.length;

            } else {

                current = current <= 0
                    ? enabledOptions.length - 1
                    : current - 1;

            }

            const next = enabledOptions[current].item;

            next.focus();

            /*
             * Keep the focused item visible while scrolling.
             */

            next.scrollIntoView({
                block: 'nearest'
            });

        }

    });

    /*
    |--------------------------------------------------------------------------
    | DATE PRESET HANDLING
    |--------------------------------------------------------------------------
    */

    const preset = form.querySelector(
        '[name="date_preset"]'
    );

    const from = form.querySelector(
        '[name="from"]'
    );

    const to = form.querySelector(
        '[name="to"]'
    );

    function dateString(date) {

        const year = date.getFullYear();

        const month = String(
            date.getMonth() + 1
        ).padStart(2, '0');

        const day = String(
            date.getDate()
        ).padStart(2, '0');

        return year + '-' + month + '-' + day;

    }

    if (preset && from && to) {

        preset.addEventListener('change', function () {

            const now = new Date();

            let start = null;

            let end = null;

            /*
             * TODAY
             */

            if (preset.value === 'today') {

                start = new Date(
                    now.getFullYear(),
                    now.getMonth(),
                    now.getDate()
                );

                end = new Date(start);

            }

            /*
             * YESTERDAY
             */

            else if (preset.value === 'yesterday') {

                start = new Date(
                    now.getFullYear(),
                    now.getMonth(),
                    now.getDate() - 1
                );

                end = new Date(start);

            }

            /*
             * THIS WEEK
             * Monday is the first day.
             */

            else if (preset.value === 'this_week') {

                const day = (now.getDay() + 6) % 7;

                start = new Date(
                    now.getFullYear(),
                    now.getMonth(),
                    now.getDate() - day
                );

                end = new Date(
                    now.getFullYear(),
                    now.getMonth(),
                    now.getDate()
                );

            }

            /*
             * THIS MONTH
             */

            else if (preset.value === 'this_month') {

                start = new Date(
                    now.getFullYear(),
                    now.getMonth(),
                    1
                );

                end = new Date(
                    now.getFullYear(),
                    now.getMonth(),
                    now.getDate()
                );

            }

            /*
             * APPLY DATE VALUES
             */

            if (start && end) {

                from.value = dateString(start);

                to.value = dateString(end);

            }

            /*
             * ALL TIME
             */

            else if (preset.value === 'all') {

                from.value = '';

                to.value = '';

            }

            /*
             * CUSTOM RANGE:
             * Keep manually entered dates unchanged.
             */

        });

    }

})();
</script>

@endsection
