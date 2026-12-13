```blade
@extends('layouts.app')

@section('title', 'Purchases')
@section('page-heading', 'Purchases')

@section('content')

@php
    $purchases = $purchases ?? collect();

    $totalPurchases = method_exists($purchases, 'total')
        ? $purchases->total()
        : $purchases->count();

    $pageTotal = $purchases->sum('total');
@endphp

<style>
    .purchases-page {
        --pu-bg: #f8faf8;
        --pu-card: #ffffff;
        --pu-text: #17251d;
        --pu-muted: #718078;
        --pu-border: #dfe7e1;
        --pu-border-strong: #cbd7ce;
        --pu-soft: #f0f6f1;
        --pu-green: #15803d;
        --pu-green-dark: #166534;

        width: calc(100% + 16px);
        margin: 0 0 0 -8px !important;
        padding: 0 !important;
        max-width: none;
        min-width: 0;
        color: var(--pu-text);
    }

    [data-theme="dark"] .purchases-page,
    .dark .purchases-page {
        --pu-bg: #111a14;
        --pu-card: #17231b;
        --pu-text: #e5eee8;
        --pu-muted: #9aaba0;
        --pu-border: #2b3b30;
        --pu-border-strong: #405346;
        --pu-soft: #1c3023;
        --pu-green: #4ade80;
        --pu-green-dark: #22c55e;
    }

    .purchases-page *,
    .purchases-page *::before,
    .purchases-page *::after {
        box-sizing: border-box;
    }

    /* Header */

    .purchases-page .pu-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .purchases-page .pu-heading h2 {
        margin: 0 0 4px;
        color: var(--pu-text);
        font-size: 21px;
        font-weight: 750;
        letter-spacing: -.4px;
    }

    .purchases-page .pu-heading p {
        margin: 0;
        color: var(--pu-muted);
        font-size: 12px;
    }

    /* Buttons */

    .purchases-page .pu-btn {
        min-height: 37px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 13px;
        border: 1px solid var(--pu-green);
        border-radius: 6px;
        background: var(--pu-green);
        color: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: background .18s, border-color .18s;
    }

    .purchases-page .pu-btn:hover {
        background: var(--pu-green-dark);
        border-color: var(--pu-green-dark);
    }

    /* Alert */

    .purchases-page .pu-alert {
        padding: 11px 14px;
        margin-bottom: 15px;
        border: 1px solid #bbf7d0;
        border-radius: 7px;
        background: #f0fdf4;
        color: #166534;
        font-size: 12px;
    }

    /* Statistics */

    .purchases-page .pu-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 15px;
    }

    .purchases-page .pu-stat {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 14px 15px;
        border: 1px solid var(--pu-border);
        border-radius: 8px;
        background: var(--pu-card);
    }

    .purchases-page .pu-stat-icon {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 7px;
        background: var(--pu-soft);
        color: var(--pu-green);
        font-size: 17px;
    }

    .purchases-page .pu-stat-label {
        margin-bottom: 4px;
        color: var(--pu-muted);
        font-size: 11px;
    }

    .purchases-page .pu-stat-value {
        color: var(--pu-text);
        font-size: 19px;
        font-weight: 750;
        line-height: 1.3;
    }

    /* Table card */

    .purchases-page .pu-table-card {
        width: 100%;
        overflow: hidden;
        border: 1px solid var(--pu-border);
        border-radius: 8px;
        background: var(--pu-card);
    }

    .purchases-page .pu-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 13px 16px;
        border-bottom: 1px solid var(--pu-border);
    }

    .purchases-page .pu-table-header h3 {
        margin: 0;
        color: var(--pu-text);
        font-size: 13px;
        font-weight: 700;
    }

    .purchases-page .pu-table-header span {
        color: var(--pu-muted);
        font-size: 11px;
    }

    .purchases-page .pu-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .purchases-page table {
        width: 100%;
        min-width: 680px;
        border-collapse: collapse;
    }

    .purchases-page thead {
        background: var(--pu-bg);
    }

    .purchases-page th {
        padding: 11px 14px;
        background: var(--pu-bg);
        color: var(--pu-muted);
        font-size: 10px;
        font-weight: 750;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .45px;
        white-space: nowrap;
        border-bottom: 1px solid var(--pu-border);
    }

    .purchases-page td {
        padding: 12px 14px;
        border-bottom: 1px solid var(--pu-border);
        color: var(--pu-text);
        font-size: 12px;
        vertical-align: middle;
    }

    .purchases-page tbody tr {
        transition: background .15s;
    }

    .purchases-page tbody tr:hover {
        background: var(--pu-bg);
    }

    .purchases-page tbody tr:last-child td {
        border-bottom: 0;
    }

    .purchases-page .pu-reference {
        font-weight: 700;
        color: var(--pu-text);
        white-space: nowrap;
    }

    .purchases-page .pu-date {
        color: var(--pu-muted);
        white-space: nowrap;
        font-size: 11px;
    }

    .purchases-page .pu-supplier {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .purchases-page .pu-avatar {
        display: grid;
        place-items: center;
        width: 29px;
        height: 29px;
        flex-shrink: 0;
        border-radius: 6px;
        background: var(--pu-soft);
        color: var(--pu-green);
        font-size: 10px;
        font-weight: 750;
    }

    .purchases-page .pu-supplier-name {
        color: var(--pu-text);
        font-size: 12px;
        font-weight: 600;
    }

    .purchases-page .pu-total {
        color: var(--pu-text);
        font-weight: 750;
        white-space: nowrap;
    }

    /* View button */

    .purchases-page .pu-view {
        min-height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid var(--pu-border);
        border-radius: 6px;
        background: var(--pu-card);
        color: var(--pu-green);
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        transition: background .18s, border-color .18s;
    }

    .purchases-page .pu-view:hover {
        border-color: var(--pu-green);
        background: var(--pu-soft);
    }

    /* Empty state */

    .purchases-page .pu-empty {
        padding: 35px 20px;
        text-align: center;
    }

    .purchases-page .pu-empty-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        margin: 0 auto 11px;
        border-radius: 8px;
        background: var(--pu-soft);
        color: var(--pu-muted);
        font-size: 20px;
    }

    .purchases-page .pu-empty h4 {
        margin: 0 0 6px;
        color: var(--pu-text);
        font-size: 13px;
        font-weight: 700;
    }

    .purchases-page .pu-empty p {
        margin: 0 0 13px;
        color: var(--pu-muted);
        font-size: 11px;
    }

    /* Pagination */

    .purchases-page .pu-pagination {
        padding: 13px 16px;
        border-top: 1px solid var(--pu-border);
    }

    /* Mobile */

    @media (max-width: 600px) {
        .purchases-page {
            width: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }

        .purchases-page .pu-heading h2 {
            font-size: 19px;
        }

        .purchases-page .pu-header {
            align-items: flex-start;
        }

        .purchases-page .pu-header .pu-btn {
            width: 100%;
        }

        .purchases-page .pu-stats {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .purchases-page .pu-stat {
            padding: 12px;
        }

        .purchases-page .pu-table-header {
            padding: 12px;
        }

        .purchases-page .pu-pagination {
            padding: 12px;
            overflow-x: auto;
        }
    }
</style>

<div class="purchases-page">

    {{-- Page header --}}
    <div class="pu-header">
        <div class="pu-heading">
            <h2>Purchases</h2>
        </div>

        <a href="{{ route('purchases.create') }}" class="pu-btn">
            New Purchase
        </a>
    </div>

    {{-- Success message --}}
    @if(session('status'))
        <div class="pu-alert">
            {{ session('status') }}
        </div>
    @endif

    {{-- Purchase statistics --}}
    <div class="pu-stats">

        <div class="pu-stat">
            <div class="pu-stat-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>

            <div>
                <div class="pu-stat-label">Total purchases</div>
                <div class="pu-stat-value">
                    {{ number_format($totalPurchases) }}
                </div>
            </div>
        </div>

        <div class="pu-stat">
            <div class="pu-stat-icon">
                <i class="fas fa-coins"></i>
            </div>

            <div>
                <div class="pu-stat-label">Purchase value on this page</div>
                <div class="pu-stat-value">
                    {{ number_format($pageTotal, 2) }}
                </div>
            </div>
        </div>

    </div>

    {{-- Purchase history --}}
    <div class="pu-table-card">

        <div class="pu-table-header">
            <h3>Purchase History</h3>

            <span>
                {{ number_format($purchases->count()) }} records on this page
            </span>
        </div>

        <div class="pu-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Purchase Date</th>
                        <th>Supplier</th>
                        <th>Total Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($purchases as $p)
                        @php
                            $supplierName = $p->supplier->name ?? 'Unknown supplier';
                            $initial = strtoupper(substr(trim($supplierName), 0, 1));
                        @endphp

                        <tr>
                            <td>
                                <span class="pu-reference">
                                    {{ $p->reference }}
                                </span>
                            </td>

                            <td>
                                <span class="pu-date">
                                    {{ $p->purchase_date?->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <div class="pu-supplier">
                                    <span class="pu-avatar">
                                        {{ $initial }}
                                    </span>

                                    <span class="pu-supplier-name">
                                        {{ $supplierName }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <span class="pu-total">
                                    {{ number_format($p->total, 2) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('purchases.show', $p) }}" class="pu-view">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="pu-empty">
                                    <div class="pu-empty-icon">
                                        <i class="fas fa-box-open"></i>
                                    </div>

                                    <h4>No purchases recorded</h4>

                                    <p>
                                        Your purchase records will appear here once you record a purchase.
                                    </p>

                                    <a href="{{ route('purchases.create') }}" class="pu-btn">
                                        ＋ Create First Purchase
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($purchases, 'links'))
            <div class="pu-pagination">
                {{ $purchases->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
```