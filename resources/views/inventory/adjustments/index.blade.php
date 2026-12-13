```blade
@extends('layouts.app')

@section('title', 'Stock Adjustments')
@section('page-heading', 'Stock Adjustments')

@section('content')

@php
    $totalAdjustments = method_exists($adjustments, 'total')
        ? $adjustments->total()
        : $adjustments->count();

    $visibleAdjustments = $adjustments->count();

    $reasonLabels = [
        'damaged' => 'Damaged',
        'expired' => 'Expired',
        'lost' => 'Lost',
        'found' => 'Found',
        'recount' => 'Stock Recount',
        'other' => 'Other',
    ];
@endphp

<div class="adjustments-page">

    <style>
        .adjustments-page {
            --adj-bg: #f8faf8;
            --adj-card: #ffffff;
            --adj-text: #17251d;
            --adj-muted: #718078;
            --adj-border: #dfe7e1;
            --adj-border-strong: #cbd7ce;
            --adj-soft: #f0f6f1;
            --adj-green: #15803d;
            --adj-green-dark: #166534;

            width: calc(100% + 16px);
            margin: 0 0 0 -8px !important;
            padding: 0 !important;
            max-width: none;
            min-width: 0;

            color: var(--adj-text);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            font-size: 12px;
            line-height: 1.5;
        }

        .adjustments-page *,
        .adjustments-page *::before,
        .adjustments-page *::after {
            box-sizing: border-box;
        }

        /* Header */

        .adj-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .adj-heading h2 {
            margin: 0;
            color: black;
            font-size: 20px;
            font-weight: 750;
            letter-spacing: -.4px;
            line-height: 1.3;
        }

        .adj-heading p {
            margin: 3px 0 0;
            color: var(--adj-muted);
            font-size: 11px;
            line-height: 1.5;
        }

        .adj-actions {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        /* Buttons */

        .adj-btn {
            min-height: 34px;
            padding: 0 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;

            border: 1px solid transparent;
            border-radius: 6px;

            font-family: inherit;
            font-size: 11px;
            font-weight: 650;
            line-height: 1.2;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;

            transition: background .18s ease,
                        border-color .18s ease,
                        color .18s ease;
        }

        .adj-btn-primary {
            background: var(--adj-green);
            border-color: var(--adj-green);
            color: #fff;
        }

        .adj-btn-primary:hover {
            background: var(--adj-green-dark);
            border-color: var(--adj-green-dark);
            color: #fff;
        }

        .adj-btn-secondary {
            background: var(--adj-card);
            border-color: var(--adj-border-strong);
            color: var(--adj-text);
        }

        .adj-btn-secondary:hover {
            background: var(--adj-soft);
            border-color: var(--adj-green);
            color: var(--adj-green-dark);
        }

        /* Alerts */

        .adj-alert {
            padding: 9px 11px;
            margin-bottom: 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }

        .adj-alert-success {
            color: #166534;
            background: #f0f6f1;
            border: 1px solid #cfe4d3;
        }

        .adj-alert-error {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        /* Summary */

        .adj-stat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 13px;
            margin-bottom: 10px;

            background: var(--adj-card);
            border: 1px solid var(--adj-border);
            border-radius: 8px;
        }

        .adj-stat-label {
            display: block;
            margin-bottom: 3px;
            color: var(--adj-muted);
            font-size: 10px;
            font-weight: 600;
        }

        .adj-stat-value {
            display: block;
            color: var(--adj-green-dark);
            font-size: 21px;
            font-weight: 750;
            line-height: 1.2;
            font-variant-numeric: tabular-nums;
        }

        .adj-stat-icon {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 6px;
            background: var(--adj-soft);
            color: var(--adj-green);
            font-size: 17px;
            font-weight: 700;
        }

        /* Main card */

        .adj-card {
            overflow: hidden;
            background: var(--adj-card);
            border: 1px solid var(--adj-border);
            border-radius: 8px;
        }

        .adj-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            padding: 10px 12px;
            border-bottom: 1px solid var(--adj-border);
        }

        .adj-card-title {
            margin: 0;
            color: var(--adj-text);
            font-size: 13px;
            font-weight: 750;
            letter-spacing: -.2px;
        }

        .adj-card-subtitle {
            margin: 2px 0 0;
            color: var(--adj-muted);
            font-size: 10px;
        }

        /* Filters */

        .adj-filters {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            padding: 9px 12px;
            border-bottom: 1px solid var(--adj-border);
        }

        .adj-search {
            position: relative;
            flex: 1 1 220px;
            max-width: 340px;
            min-width: 0;
        }

        .adj-search input {
            width: 100%;
            height: 34px;
            padding: 0 10px 0 31px;

            border: 1px solid var(--adj-border-strong);
            border-radius: 6px;
            background: var(--adj-card);
            color: var(--adj-text);

            font-family: inherit;
            font-size: 11px;
            outline: none;

            transition: border-color .18s ease,
                        background .18s ease;
        }

        .adj-search input::placeholder {
            color: var(--adj-muted);
            font-size: 10px;
        }

        .adj-search input:hover {
            border-color: var(--adj-border-strong);
            background: var(--adj-bg);
        }

        .adj-search input:focus {
            border: 1px solid var(--adj-green);
            outline: none;
            box-shadow: none;
            background: var(--adj-card);
        }

        .adj-search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--adj-muted);
            pointer-events: none;
            font-size: 14px;
        }

        /* Custom dropdown */

        .adj-native-select {
            display: none !important;
        }

        .adj-custom-select {
            position: relative;
            z-index: 10;
            width: 175px;
            flex: 0 0 175px;
            font-family: inherit;
        }

        .adj-select-trigger {
            width: 100%;
            height: 34px;
            padding: 0 9px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;

            border: 1px solid var(--adj-border-strong);
            border-radius: 6px;
            background: var(--adj-card);
            color: var(--adj-text);

            font-family: inherit;
            font-size: 11px;
            font-weight: 550;
            text-align: left;
            cursor: pointer;

            transition: border-color .18s ease,
                        background .18s ease;
        }

        .adj-select-trigger:hover {
            border-color: var(--adj-border-strong);
            background: var(--adj-bg);
        }

        .adj-custom-select.is-open .adj-select-trigger,
        .adj-select-trigger:focus {
            border: 1px solid var(--adj-green);
            outline: none;
            box-shadow: none;
            background: var(--adj-card);
        }

        .adj-select-arrow {
            color: var(--adj-muted);
            font-size: 9px;
            transition: transform .18s ease;
        }

        .adj-custom-select.is-open .adj-select-arrow {
            transform: rotate(180deg);
        }

        .adj-select-menu {
            position: absolute;
            top: calc(100% + 5px);
            left: 0;
            right: 0;
            z-index: 100;

            display: none;
            max-height: 230px;
            padding: 5px;
            overflow-y: auto;

            background: var(--adj-card);
            border: 1px solid var(--adj-border);
            border-radius: 7px;
            box-shadow: none;
        }

        .adj-custom-select.is-open .adj-select-menu {
            display: block;
        }

        .adj-select-option {
            width: 100%;
            min-height: 32px;
            padding: 6px 8px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;

            border: 0;
            border-radius: 5px;
            background: transparent;
            color: var(--adj-text);

            font-family: inherit;
            font-size: 11px;
            font-weight: 500;
            text-align: left;
            cursor: pointer;

            transition: background .15s ease, color .15s ease;
        }

        .adj-select-option:hover,
        .adj-select-option.is-highlighted {
            background: var(--adj-soft);
            color: var(--adj-green-dark);
        }

        .adj-select-option.is-selected {
            background: var(--adj-soft);
            color: var(--adj-green-dark);
            font-weight: 700;
        }

        .adj-select-check {
            color: var(--adj-green);
            font-weight: 800;
        }

        .adj-filter-count {
            margin-left: auto;
            color: var(--adj-muted);
            font-size: 10px;
            font-weight: 550;
            white-space: nowrap;
        }

        /* Table */

        .adj-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .adj-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            font-family: inherit;
            font-size: 11px;
        }

        .adj-table thead th {
            padding: 10px 11px;
            background: var(--adj-bg);
            color: var(--adj-muted);

            font-size: 9px;
            font-weight: 750;
            letter-spacing: .35px;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;

            border-bottom: 1px solid var(--adj-border);
        }

        .adj-table tbody td {
            padding: 10px 11px;
            color: var(--adj-text);
            font-size: 11px;
            font-weight: 400;
            line-height: 1.45;

            border-bottom: 1px solid var(--adj-border);
            vertical-align: middle;
        }

        .adj-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .adj-table tbody tr:hover {
            background: var(--adj-bg);
        }

        .adj-product {
            color: var(--adj-text);
            font-size: 11px;
            font-weight: 700;
        }

        .adj-muted {
            display: block;
            margin-top: 2px;
            color: var(--adj-muted);
            font-size: 10px;
            font-weight: 400;
        }

        .adj-quantity {
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .adj-positive {
            color: #15803d !important;
        }

        .adj-negative {
            color: #dc2626 !important;
        }

        .adj-neutral {
            color: var(--adj-muted) !important;
        }

        /* Reason badges */

        .adj-reason {
            display: inline-flex;
            align-items: center;
            padding: 3px 7px;
            border-radius: 4px;

            background: var(--adj-soft);
            color: var(--adj-muted);

            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .adj-reason-damaged,
        .adj-reason-expired,
        .adj-reason-lost {
            background: #fef2f2;
            color: #b91c1c;
        }

        .adj-reason-found,
        .adj-reason-recount {
            background: #f0f6f1;
            color: #166534;
        }

        /* User */

        .adj-user {
            display: flex;
            align-items: center;
            gap: 7px;
            min-width: 110px;
        }

        .adj-avatar {
            width: 25px;
            height: 25px;
            flex: 0 0 25px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;
            background: var(--adj-soft);
            color: var(--adj-green-dark);

            font-size: 9px;
            font-weight: 750;
        }

        .adj-user-name {
            color: var(--adj-text);
            font-size: 10px;
            font-weight: 650;
        }

        .adj-date {
            color: var(--adj-text);
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .adj-notes {
            max-width: 190px;
            color: var(--adj-muted);
            font-size: 10px;
            font-weight: 400;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        /* Empty states */

        .adj-empty {
            padding: 35px 15px !important;
            text-align: center;
        }

        .adj-empty-icon {
            width: 38px;
            height: 38px;
            margin: 0 auto 9px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 7px;
            background: var(--adj-soft);
            color: var(--adj-green);
            font-size: 18px;
        }

        .adj-empty strong {
            display: block;
            margin-bottom: 3px;
            color: var(--adj-text);
            font-size: 12px;
            font-weight: 750;
        }

        .adj-empty span {
            display: block;
            margin-bottom: 11px;
            color: var(--adj-muted);
            font-size: 10px;
        }

        .adj-no-results {
            display: none;
            padding: 25px 12px;
            color: var(--adj-muted);
            text-align: center;
            font-size: 11px;
        }

        /* Pagination */

        .adj-pagination {
            padding: 10px 12px;
            border-top: 1px solid var(--adj-border);
        }

        .adj-pagination nav {
            display: flex;
            justify-content: flex-end;
        }

        .adj-pagination svg {
            width: 14px;
            height: 14px;
        }

        .adj-pagination p {
            font-size: 10px;
        }

        /* Dark mode */

        html.dark .adjustments-page,
        body.dark .adjustments-page,
        .dark .adjustments-page,
        [data-theme="dark"] .adjustments-page {
            --adj-bg: #111a14;
            --adj-card: #17231b;
            --adj-text: #e5eee8;
            --adj-muted: #9aaba0;
            --adj-border: #2b3b30;
            --adj-border-strong: #405346;
            --adj-soft: #1c3023;
            --adj-green: #4ade80;
            --adj-green-dark: #22c55e;
        }

        html.dark .adjustments-page .adj-stat-value,
        body.dark .adjustments-page .adj-stat-value,
        .dark .adjustments-page .adj-stat-value,
        [data-theme="dark"] .adjustments-page .adj-stat-value {
            color: #4ade80;
        }

        html.dark .adjustments-page .adj-table thead th,
        body.dark .adjustments-page .adj-table thead th,
        .dark .adjustments-page .adj-table thead th,
        [data-theme="dark"] .adjustments-page .adj-table thead th {
            background: #111a14;
            color: #9aaba0;
            border-color: #2b3b30;
        }

        html.dark .adjustments-page .adj-table tbody td,
        body.dark .adjustments-page .adj-table tbody td,
        .dark .adjustments-page .adj-table tbody td,
        [data-theme="dark"] .adjustments-page .adj-table tbody td {
            border-color: #2b3b30;
        }

        html.dark .adjustments-page .adj-table tbody tr:hover,
        body.dark .adjustments-page .adj-table tbody tr:hover,
        .dark .adjustments-page .adj-table tbody tr:hover,
        [data-theme="dark"] .adjustments-page .adj-table tbody tr:hover {
            background: #1c3023;
        }

        html.dark .adjustments-page .adj-search input,
        body.dark .adjustments-page .adj-search input,
        .dark .adjustments-page .adj-search input,
        [data-theme="dark"] .adjustments-page .adj-search input,
        html.dark .adjustments-page .adj-select-trigger,
        body.dark .adjustments-page .adj-select-trigger,
        .dark .adjustments-page .adj-select-trigger,
        [data-theme="dark"] .adjustments-page .adj-select-trigger {
            background: #111a14;
            color: #e5eee8;
            border-color: #405346;
        }

        html.dark .adjustments-page .adj-select-menu,
        body.dark .adjustments-page .adj-select-menu,
        .dark .adjustments-page .adj-select-menu,
        [data-theme="dark"] .adjustments-page .adj-select-menu {
            background: #17231b;
            border-color: #405346;
        }

        html.dark .adjustments-page .adj-select-option,
        body.dark .adjustments-page .adj-select-option,
        .dark .adjustments-page .adj-select-option,
        [data-theme="dark"] .adjustments-page .adj-select-option {
            color: #e5eee8;
        }

        html.dark .adjustments-page .adj-select-option:hover,
        html.dark .adjustments-page .adj-select-option.is-highlighted,
        body.dark .adjustments-page .adj-select-option:hover,
        body.dark .adjustments-page .adj-select-option.is-highlighted,
        .dark .adjustments-page .adj-select-option:hover,
        .dark .adjustments-page .adj-select-option.is-highlighted,
        [data-theme="dark"] .adjustments-page .adj-select-option:hover,
        [data-theme="dark"] .adjustments-page .adj-select-option.is-highlighted {
            background: #1c3023;
            color: #4ade80;
        }

        html.dark .adjustments-page .adj-select-option.is-selected,
        body.dark .adjustments-page .adj-select-option.is-selected,
        .dark .adjustments-page .adj-select-option.is-selected,
        [data-theme="dark"] .adjustments-page .adj-select-option.is-selected {
            background: #1c3023;
            color: #4ade80;
        }

        html.dark .adjustments-page .adj-reason-damaged,
        html.dark .adjustments-page .adj-reason-expired,
        html.dark .adjustments-page .adj-reason-lost,
        body.dark .adjustments-page .adj-reason-damaged,
        body.dark .adjustments-page .adj-reason-expired,
        body.dark .adjustments-page .adj-reason-lost,
        .dark .adjustments-page .adj-reason-damaged,
        .dark .adjustments-page .adj-reason-expired,
        .dark .adjustments-page .adj-reason-lost,
        [data-theme="dark"] .adjustments-page .adj-reason-damaged,
        [data-theme="dark"] .adjustments-page .adj-reason-expired,
        [data-theme="dark"] .adjustments-page .adj-reason-lost {
            background: #3b2020;
            color: #fca5a5;
        }

        html.dark .adjustments-page .adj-reason-found,
        html.dark .adjustments-page .adj-reason-recount,
        body.dark .adjustments-page .adj-reason-found,
        body.dark .adjustments-page .adj-reason-recount,
        .dark .adjustments-page .adj-reason-found,
        .dark .adjustments-page .adj-reason-recount,
        [data-theme="dark"] .adjustments-page .adj-reason-found,
        [data-theme="dark"] .adjustments-page .adj-reason-recount {
            background: #1c3023;
            color: #4ade80;
        }

        html.dark .adjustments-page .adj-alert-success,
        body.dark .adjustments-page .adj-alert-success,
        .dark .adjustments-page .adj-alert-success,
        [data-theme="dark"] .adjustments-page .adj-alert-success {
            background: #1c3023;
            border-color: #315a3b;
            color: #4ade80;
        }

        html.dark .adjustments-page .adj-alert-error,
        body.dark .adjustments-page .adj-alert-error,
        .dark .adjustments-page .adj-alert-error,
        [data-theme="dark"] .adjustments-page .adj-alert-error {
            background: #351f1f;
            border-color: #633333;
            color: #fca5a5;
        }

        /* Responsive */

        @media (max-width: 700px) {
            .adjustments-page {
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
            }

            .adj-top {
                align-items: flex-start;
            }

            .adj-actions {
                width: 100%;
            }

            .adj-actions .adj-btn {
                flex: 1;
            }

            .adj-filters {
                align-items: stretch;
            }

            .adj-search {
                flex-basis: 100%;
                max-width: none;
            }

            .adj-custom-select {
                width: 100%;
                flex: 1 1 100%;
            }

            .adj-filter-count {
                width: 100%;
                margin-left: 0;
            }

            .adj-card-header {
                align-items: flex-start;
            }
        }

        @media (max-width: 420px) {
            .adj-heading h2 {
                font-size: 16px;
            }

            .adj-btn {
                padding: 0 8px;
                font-size: 10px;
            }

            .adj-stat {
                padding: 10px;
            }
        }
    </style>

    {{-- Page heading --}}
    <div class="adj-top">
        <div class="adj-heading">
            <h2>Stock Adjustments</h2>        
        </div>

        <div class="adj-actions">
            <a href="{{ route('stock.index') }}" class="adj-btn adj-btn-secondary">
                Back to Stock
            </a>

            <a href="{{ route('adjustments.create') }}" class="adj-btn adj-btn-primary">
                New Adjustment
            </a>
        </div>
    </div>

    {{-- Feedback messages --}}
    @if(session('status'))
        <div class="adj-alert adj-alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if(session('success'))
        <div class="adj-alert adj-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="adj-alert adj-alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Summary --}}
    <div class="adj-stat">
        <div>
            <span class="adj-stat-label">Total stock adjustments</span>
            <strong class="adj-stat-value">{{ number_format($totalAdjustments) }}</strong>
        </div>
    </div>

    {{-- Adjustments table --}}
    <div class="adj-card">

        <div class="adj-card-header">
            <div>
                <h3 class="adj-card-title">Adjustment History</h3>
                <p class="adj-card-subtitle">
                    A record of stock additions, removals and corrections.
                </p>
            </div>
        </div>

        {{-- Search and custom reason filter --}}
        <div class="adj-filters">

            <div class="adj-search">
                <span class="adj-search-icon" aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input
                    type="search"
                    id="adjSearch"
                    placeholder="Search product, user, reason or notes..."
                    autocomplete="off"
                    aria-label="Search stock adjustments"
                >
            </div>

            <select id="adjReasonFilter" class="adj-native-select" aria-label="Filter by reason">
                <option value="">All reasons</option>
                @foreach($reasonLabels as $reasonValue => $reasonLabel)
                    <option value="{{ $reasonValue }}">{{ $reasonLabel }}</option>
                @endforeach
            </select>

            <div class="adj-filter-count" id="adjFilterCount" aria-live="polite">
                Showing {{ $visibleAdjustments }} of {{ $totalAdjustments }} records
            </div>
        </div>

        <div class="adj-table-wrap">
            <table class="adj-table" id="adjTable">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Stock Before</th>
                        <th>Change</th>
                        <th>Stock After</th>
                        <th>Reason</th>
                        <th>Notes</th>
                        <th>Adjusted By</th>
                    </tr>
                </thead>

                <tbody id="adjTableBody">

                    @forelse($adjustments as $adjustment)
                        @php
                            $productName = $adjustment->product->name ?? 'Deleted product';
                            $userName = $adjustment->user->name ?? 'Unknown user';
                            $reason = strtolower((string) ($adjustment->reason ?? 'other'));
                            $reasonLabel = $reasonLabels[$reason] ?? ucfirst(str_replace('_', ' ', $reason));

                            $change = (int) ($adjustment->change ?? 0);
                            $stockBefore = (int) ($adjustment->stock_before ?? 0);
                            $stockAfter = (int) ($adjustment->stock_after ?? 0);

                            $notes = $adjustment->note ?? $adjustment->notes ?? '';

                            $initials = collect(explode(' ', trim($userName)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                ->implode('');
                        @endphp

                        <tr
                            class="adj-row"
                            data-reason="{{ $reason }}"
                            data-search="{{ strtolower($productName . ' ' . $userName . ' ' . $reasonLabel . ' ' . $reason . ' ' . $notes) }}"
                        >
                            <td>
                                <span class="adj-date">
                                    {{ $adjustment->created_at
                                        ? $adjustment->created_at->format('d M Y')
                                        : '—' }}
                                </span>
                                <span class="adj-muted">
                                    {{ $adjustment->created_at
                                        ? $adjustment->created_at->format('h:i A')
                                        : '' }}
                                </span>
                            </td>

                            <td>
                                <span class="adj-product">{{ $productName }}</span>
                            </td>

                            <td>
                                <span class="adj-quantity">
                                    {{ number_format($stockBefore) }}
                                </span>
                            </td>

                            <td>
                                <span class="adj-quantity {{ $change > 0 ? 'adj-positive' : ($change < 0 ? 'adj-negative' : 'adj-neutral') }}">
                                    {{ $change > 0 ? '+' : '' }}{{ number_format($change) }}
                                </span>
                            </td>

                            <td>
                                <span class="adj-quantity">
                                    {{ number_format($stockAfter) }}
                                </span>
                            </td>

                            <td>
                                <span class="adj-reason adj-reason-{{ $reason }}">
                                    {{ $reasonLabel }}
                                </span>
                            </td>

                            <td>
                                <div class="adj-notes">
                                    {{ $notes !== '' ? $notes : '—' }}
                                </div>
                            </td>

                            <td>
                                <div class="adj-user">
                                    <span class="adj-avatar">
                                        {{ $initials !== '' ? $initials : '?' }}
                                    </span>
                                    <span class="adj-user-name">{{ $userName }}</span>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="adj-empty">
                                <div class="adj-empty-icon" aria-hidden="true">↕</div>
                                <strong>No stock adjustments yet</strong>
                                <span>Stock changes will appear here once an adjustment is recorded.</span>

                                <a href="{{ route('adjustments.create') }}" class="adj-btn adj-btn-primary">
                                    Create First Adjustment
                                </a>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

            <div class="adj-no-results" id="adjNoResults">
                No adjustments match your search or selected reason.
            </div>
        </div>

        {{-- Pagination --}}
        @if(method_exists($adjustments, 'links') && $adjustments->hasPages())
            <div class="adj-pagination">
                {{ $adjustments->links() }}
            </div>
        @endif

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('adjSearch');
    const nativeSelect = document.getElementById('adjReasonFilter');
    const tableBody = document.getElementById('adjTableBody');
    const filterCount = document.getElementById('adjFilterCount');
    const noResults = document.getElementById('adjNoResults');

    if (!searchInput || !nativeSelect || !tableBody) {
        return;
    }

    const rows = Array.from(tableBody.querySelectorAll('.adj-row'));
    const totalRows = rows.length;

    function filterAdjustments() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedReason = nativeSelect.value;

        let visibleCount = 0;

        rows.forEach(function (row) {
            const searchText = row.dataset.search || '';
            const reason = row.dataset.reason || '';

            const matchesSearch = !searchTerm || searchText.includes(searchTerm);
            const matchesReason = !selectedReason || reason === selectedReason;

            const visible = matchesSearch && matchesReason;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }
        });

        if (filterCount) {
            filterCount.textContent =
                'Showing ' + visibleCount + ' of ' + totalRows + ' records';
        }

        if (noResults) {
            noResults.style.display =
                totalRows > 0 && visibleCount === 0 ? 'block' : 'none';
        }
    }

    searchInput.addEventListener('input', filterAdjustments);
    nativeSelect.addEventListener('change', filterAdjustments);

    /* Build the custom dropdown */
    const customSelect = document.createElement('div');
    customSelect.className = 'adj-custom-select';

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'adj-select-trigger';
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');

    const selectedText = document.createElement('span');
    const arrow = document.createElement('span');
    arrow.className = 'adj-select-arrow';
    arrow.setAttribute('aria-hidden', 'true');
    arrow.textContent = '▼';

    trigger.appendChild(selectedText);
    trigger.appendChild(arrow);

    const menu = document.createElement('div');
    menu.className = 'adj-select-menu';
    menu.setAttribute('role', 'listbox');

    let highlightedIndex = 0;
    const optionButtons = [];

    function updateSelectedOption() {
        const selectedOption = nativeSelect.options[nativeSelect.selectedIndex];

        selectedText.textContent = selectedOption
            ? selectedOption.textContent
            : 'All reasons';

        optionButtons.forEach(function (button, index) {
            const isSelected =
                nativeSelect.options[index].value === nativeSelect.value;

            button.classList.toggle('is-selected', isSelected);

            const check = button.querySelector('.adj-select-check');

            if (check) {
                check.textContent = isSelected ? '✓' : '';
            }
        });
    }

    function closeDropdown() {
        customSelect.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
    }

    function openDropdown() {
        customSelect.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');

        const currentIndex = Array.from(nativeSelect.options)
            .findIndex(option => option.value === nativeSelect.value);

        highlightedIndex = currentIndex >= 0 ? currentIndex : 0;

        updateHighlight();
    }

    function updateHighlight() {
        optionButtons.forEach(function (button, index) {
            button.classList.toggle(
                'is-highlighted',
                index === highlightedIndex
            );
        });

        const activeButton = optionButtons[highlightedIndex];

        if (activeButton) {
            activeButton.scrollIntoView({ block: 'nearest' });
        }
    }

    Array.from(nativeSelect.options).forEach(function (option, index) {
        const optionButton = document.createElement('button');
        optionButton.type = 'button';
        optionButton.className = 'adj-select-option';
        optionButton.setAttribute('role', 'option');
        optionButton.textContent = option.textContent;

        const check = document.createElement('span');
        check.className = 'adj-select-check';
        check.setAttribute('aria-hidden', 'true');

        optionButton.appendChild(check);

        optionButton.addEventListener('click', function () {
            nativeSelect.value = option.value;

            nativeSelect.dispatchEvent(
                new Event('change', { bubbles: true })
            );

            updateSelectedOption();
            closeDropdown();
            trigger.focus();
        });

        optionButton.addEventListener('mouseenter', function () {
            highlightedIndex = index;
            updateHighlight();
        });

        menu.appendChild(optionButton);
        optionButtons.push(optionButton);
    });

    customSelect.appendChild(trigger);
    customSelect.appendChild(menu);

    nativeSelect.parentNode.insertBefore(customSelect, nativeSelect.nextSibling);

    trigger.addEventListener('click', function () {
        if (customSelect.classList.contains('is-open')) {
            closeDropdown();
        } else {
            openDropdown();
        }
    });

    trigger.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();

            if (!customSelect.classList.contains('is-open')) {
                openDropdown();
                return;
            }

            const direction = event.key === 'ArrowDown' ? 1 : -1;

            highlightedIndex =
                (highlightedIndex + direction + optionButtons.length) %
                optionButtons.length;

            updateHighlight();
        }

        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();

            if (!customSelect.classList.contains('is-open')) {
                openDropdown();
            } else if (optionButtons[highlightedIndex]) {
                optionButtons[highlightedIndex].click();
            }
        }

        if (event.key === 'Escape') {
            closeDropdown();
        }

        if (event.key === 'Tab') {
            closeDropdown();
        }
    });

    document.addEventListener('click', function (event) {
        if (!customSelect.contains(event.target)) {
            closeDropdown();
        }
    });

    nativeSelect.addEventListener('change', updateSelectedOption);

    updateSelectedOption();
    filterAdjustments();
});
</script>

@endsection
```