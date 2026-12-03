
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
            --adj-primary: #15803d;
            --adj-primary-dark: #14532d;
            --adj-primary-light: #f0fdf4;
            --adj-border: #e2e8f0;
            --adj-text: #1e293b;
            --adj-muted: #64748b;
            --adj-surface: #ffffff;

            font-family: Inter, "Segoe UI", Arial, sans-serif;
            font-size: 13px;
            line-height: 1.5;
            color: var(--adj-text);
            width: 100%;
        }

        .adjustments-page *,
        .adjustments-page *::before,
        .adjustments-page *::after {
            box-sizing: border-box;
        }

        .adj-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .adj-heading h2 {
            margin: 0;
            color: var(--adj-primary-dark);
            font-size: 21px;
            font-weight: 850;
            letter-spacing: -.6px;
            line-height: 1.25;
        }

        .adj-heading p {
            margin: 6px 0 0;
            color: var(--adj-muted);
            font-size: 13px;
            font-weight: 400;
            line-height: 1.5;
        }

        .adj-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .adj-btn {
            min-height: 38px;
            padding: 0 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            line-height: 1.2;
            text-decoration: none;
            cursor: pointer;
            transition: background .18s ease, border-color .18s ease,
                        color .18s ease, transform .18s ease;
        }

        .adj-btn:hover {
            transform: translateY(-1px);
        }

        .adj-btn-primary {
            background: var(--adj-primary);
            color: #fff;
        }

        .adj-btn-primary:hover {
            background: var(--adj-primary-dark);
            color: #fff;
        }

        .adj-btn-secondary {
            background: #fff;
            color: #334155;
            border-color: var(--adj-border);
        }

        .adj-btn-secondary:hover {
            background: var(--adj-primary-light);
            border-color: #86efac;
            color: var(--adj-primary-dark);
        }

        .adj-alert {
            padding: 12px 14px;
            margin-bottom: 15px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
        }

        .adj-alert-success {
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .adj-alert-error {
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
        }

        .adj-stat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 16px 18px;
            margin-bottom: 16px;
            background: var(--adj-surface);
            border: 1px solid var(--adj-border);
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
        }

        .adj-stat-label {
            display: block;
            color: var(--adj-muted);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .adj-stat-value {
            display: block;
            color: var(--adj-primary-dark);
            font-size: 23px;
            font-weight: 850;
            line-height: 1.2;
        }

        .adj-stat-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--adj-primary-light);
            color: var(--adj-primary);
            font-size: 20px;
            font-weight: 800;
        }

        .adj-card {
            background: var(--adj-surface);
            border: 1px solid var(--adj-border);
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
            overflow: visible;
        }

        .adj-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 16px 18px;
            border-bottom: 1px solid var(--adj-border);
        }

        .adj-card-title {
            margin: 0;
            color: #1e293b;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -.3px;
        }

        .adj-card-subtitle {
            margin: 4px 0 0;
            color: var(--adj-muted);
            font-size: 12px;
            font-weight: 400;
        }

        .adj-filters {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            padding: 13px 18px;
            border-bottom: 1px solid var(--adj-border);
        }

        .adj-search {
            position: relative;
            flex: 1 1 220px;
            max-width: 330px;
        }

        .adj-search input {
            width: 100%;
            height: 39px;
            padding: 0 12px 0 35px;
            border: 1px solid var(--adj-border);
            border-radius: 8px;
            background: #fff;
            color: var(--adj-text);
            font-family: inherit;
            font-size: 13px;
            font-weight: 400;
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .adj-search input::placeholder {
            color: #94a3b8;
            font-size: 12px;
        }

        .adj-search input:focus {
            border-color: var(--adj-primary);
            box-shadow: 0 0 0 3px rgba(21, 128, 61, .09);
        }

        .adj-search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
            font-size: 15px;
        }

        /* Custom dropdown */

        .adj-native-select {
            display: none !important;
        }

        .adj-custom-select {
            position: relative;
            width: 190px;
            flex: 0 0 190px;
            font-family: inherit;
            z-index: 10;
        }

        .adj-select-trigger {
            width: 100%;
            height: 39px;
            padding: 0 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            border: 1px solid var(--adj-border);
            border-radius: 8px;
            background: #fff;
            color: #334155;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
            cursor: pointer;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        .adj-select-trigger:hover,
        .adj-custom-select.is-open .adj-select-trigger {
            border-color: #86efac;
        }

        .adj-custom-select.is-open .adj-select-trigger {
            box-shadow: 0 0 0 3px rgba(21, 128, 61, .08);
        }

        .adj-select-arrow {
            color: #64748b;
            font-size: 10px;
            transition: transform .18s ease;
        }

        .adj-custom-select.is-open .adj-select-arrow {
            transform: rotate(180deg);
        }

        .adj-select-menu {
            position: absolute;
            top: calc(100% + 7px);
            left: 0;
            right: 0;
            z-index: 100;
            display: none;
            max-height: 235px;
            padding: 6px;
            overflow-y: auto;
            background: #fff;
            border: 1px solid var(--adj-border);
            border-radius: 9px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, .13);
            animation: adjDropdownIn .15s ease;
        }

        .adj-custom-select.is-open .adj-select-menu {
            display: block;
        }

        @keyframes adjDropdownIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .adj-select-option {
            width: 100%;
            min-height: 36px;
            padding: 8px 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #334155;
            font-family: inherit;
            font-size: 12px;
            font-weight: 500;
            line-height: 1.4;
            text-align: left;
            cursor: pointer;
        }

        .adj-select-option:hover,
        .adj-select-option.is-highlighted {
            background: #f0fdf4;
            color: var(--adj-primary-dark);
        }

        .adj-select-option.is-selected {
            background: #ecfdf3;
            color: var(--adj-primary-dark);
            font-weight: 700;
        }

        .adj-select-check {
            color: var(--adj-primary);
            font-weight: 800;
        }

        .adj-filter-count {
            margin-left: auto;
            color: var(--adj-muted);
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        /* Table */

        .adj-table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 0 0 14px 14px;
        }

        .adj-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            font-family: inherit;
            font-size: 12px;
        }

        .adj-table thead th {
            padding: 13px 14px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .35px;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
            border-bottom: 1px solid var(--adj-border);
        }

        .adj-table tbody td {
            padding: 13px 14px;
            color: #334155;
            font-size: 12px;
            font-weight: 400;
            line-height: 1.5;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .adj-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .adj-table tbody tr:hover {
            background: #fbfefc;
        }

        .adj-product {
            color: #1e293b;
            font-size: 12px;
            font-weight: 750;
        }

        .adj-muted {
            display: block;
            margin-top: 4px;
            color: var(--adj-muted);
            font-size: 11px;
            font-weight: 400;
        }

        .adj-quantity {
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .adj-positive {
            color: #15803d !important;
        }

        .adj-negative {
            color: #dc2626 !important;
        }

        .adj-neutral {
            color: #475569 !important;
        }

        .adj-reason {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 20px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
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
            background: #f0fdf4;
            color: #166534;
        }

        .adj-user {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 110px;
        }

        .adj-avatar {
            width: 28px;
            height: 28px;
            flex: 0 0 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dcfce7;
            color: #166534;
            font-size: 10px;
            font-weight: 800;
        }

        .adj-user-name {
            color: #334155;
            font-size: 12px;
            font-weight: 700;
        }

        .adj-date {
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .adj-notes {
            max-width: 190px;
            color: var(--adj-muted);
            font-size: 12px;
            font-weight: 400;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .adj-empty {
            padding: 48px 20px !important;
            text-align: center;
        }

        .adj-empty-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: var(--adj-primary-light);
            color: var(--adj-primary);
            font-size: 21px;
        }

        .adj-empty strong {
            display: block;
            margin-bottom: 5px;
            color: #334155;
            font-size: 14px;
            font-weight: 800;
        }

        .adj-empty span {
            display: block;
            margin-bottom: 15px;
            color: var(--adj-muted);
            font-size: 12px;
        }

        .adj-no-results {
            display: none;
            padding: 30px 15px;
            color: var(--adj-muted);
            text-align: center;
            font-size: 13px;
        }

        .adj-pagination {
            padding: 14px 18px;
            border-top: 1px solid var(--adj-border);
        }

        .adj-pagination nav {
            display: flex;
            justify-content: flex-end;
        }

        .adj-pagination svg {
            width: 15px;
            height: 15px;
        }

        .adj-pagination p {
            font-size: 12px;
        }

        /* Dark mode */

        .dark .adjustments-page,
        [data-theme="dark"] .adjustments-page {
            --adj-border: #334155;
            --adj-text: #e2e8f0;
            --adj-muted: #94a3b8;
            --adj-surface: #1e293b;
        }

        .dark .adjustments-page .adj-card,
        .dark .adjustments-page .adj-stat,
        [data-theme="dark"] .adjustments-page .adj-card,
        [data-theme="dark"] .adjustments-page .adj-stat {
            background: #1e293b;
            border-color: #334155;
        }

        .dark .adjustments-page .adj-heading h2,
        .dark .adjustments-page .adj-card-title,
        .dark .adjustments-page .adj-product,
        .dark .adjustments-page .adj-empty strong,
        [data-theme="dark"] .adjustments-page .adj-heading h2,
        [data-theme="dark"] .adjustments-page .adj-card-title,
        [data-theme="dark"] .adjustments-page .adj-product,
        [data-theme="dark"] .adjustments-page .adj-empty strong {
            color: #f1f5f9;
        }

        .dark .adjustments-page .adj-table thead th,
        [data-theme="dark"] .adjustments-page .adj-table thead th {
            background: #0f172a;
            color: #94a3b8;
            border-color: #334155;
        }

        .dark .adjustments-page .adj-table tbody td,
        [data-theme="dark"] .adjustments-page .adj-table tbody td {
            color: #cbd5e1;
            border-color: #334155;
        }

        .dark .adjustments-page .adj-table tbody tr:hover,
        [data-theme="dark"] .adjustments-page .adj-table tbody tr:hover {
            background: #263449;
        }

        .dark .adjustments-page .adj-search input,
        .dark .adjustments-page .adj-select-trigger,
        .dark .adjustments-page .adj-select-menu,
        .dark .adjustments-page .adj-btn-secondary,
        [data-theme="dark"] .adjustments-page .adj-search input,
        [data-theme="dark"] .adjustments-page .adj-select-trigger,
        [data-theme="dark"] .adjustments-page .adj-select-menu,
        [data-theme="dark"] .adjustments-page .adj-btn-secondary {
            background: #0f172a;
            color: #e2e8f0;
            border-color: #334155;
        }

        .dark .adjustments-page .adj-select-option,
        [data-theme="dark"] .adjustments-page .adj-select-option {
            color: #cbd5e1;
        }

        .dark .adjustments-page .adj-select-option:hover,
        .dark .adjustments-page .adj-select-option.is-highlighted,
        [data-theme="dark"] .adjustments-page .adj-select-option:hover,
        [data-theme="dark"] .adjustments-page .adj-select-option.is-highlighted {
            background: #263449;
            color: #bbf7d0;
        }

        .dark .adjustments-page .adj-select-option.is-selected,
        [data-theme="dark"] .adjustments-page .adj-select-option.is-selected {
            background: #14532d;
            color: #dcfce7;
        }

        .dark .adjustments-page .adj-stat-label,
        [data-theme="dark"] .adjustments-page .adj-stat-label {
            color: #94a3b8;
        }

        .dark .adjustments-page .adj-stat-value,
        [data-theme="dark"] .adjustments-page .adj-stat-value {
            color: #bbf7d0;
        }

        @media (max-width: 700px) {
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
                font-size: 19px;
            }

            .adj-btn {
                padding: 0 10px;
            }

            .adj-stat {
                padding: 13px;
            }
        }
    </style>

    {{-- Page heading --}}
    <div class="adj-top">
        <div class="adj-heading">
            <h2>Stock Adjustments</h2>
            <p>Review and track changes made to your product stock levels.</p>
        </div>

        <div class="adj-actions">
            <a href="{{ route('stock.index') }}" class="adj-btn adj-btn-secondary">
                <span aria-hidden="true">←</span>
                Back to Stock
            </a>

            <a href="{{ route('adjustments.create') }}" class="adj-btn adj-btn-primary">
                <span aria-hidden="true">＋</span>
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

        <div class="adj-stat-icon" aria-hidden="true">↕</div>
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
                <span class="adj-search-icon" aria-hidden="true">⌕</span>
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
