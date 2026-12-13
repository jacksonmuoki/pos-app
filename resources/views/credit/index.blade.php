
@extends('layouts.app')

@section('title', 'Credit & Debtors')
@section('page-heading', 'Credit & Debtors')

@section('content')
@php
    $accounts = $accounts ?? collect();

    $totalOutstanding = $accounts->sum('balance');
    $activeAccounts = $accounts->where('status', 'active')->count();
    $inactiveAccounts = $accounts->count() - $activeAccounts;
    $totalCreditLimit = $accounts->sum('credit_limit');

    $totalAvailable = $accounts->sum(function ($account) {
        return max(
            0,
            (float) $account->credit_limit - (float) $account->balance
        );
    });
@endphp

<style>
    .credit-page {
        --cr-green: #15803d;
        --cr-green-dark: #14532d;
        --cr-bg: var(--surface-soft, #f5f8f6);
        --cr-card: var(--surface, #fff);
        --cr-border: var(--border, #e4ebe6);
        --cr-text: var(--text, #1f2937);
        --cr-muted: var(--muted, #6b7280);

        width: calc(100% + 16px);
        margin: 0 0 0 -8px !important;
        padding: 0 !important;
        max-width: none;
        min-width: 0;
        color: var(--cr-text);
    }

    .credit-page *,
    .credit-page *::before,
    .credit-page *::after {
        box-sizing: border-box;
    }

    .credit-page .cr-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 16px;
    }

    .credit-page .cr-title {
        font-size: 20px;
        font-weight: 800;
        margin: 0 0 4px;
        letter-spacing: -.5px;
    }

    .credit-page .cr-subtitle {
        color: var(--cr-muted);
        font-size: 12px;
        margin: 0;
    }

    .credit-page .cr-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
    }

    .credit-page .cr-btn-primary {
        background: var(--cr-green);
        border-color: var(--cr-green);
        color: #fff;
    }

    .credit-page .cr-btn-primary:hover {
        background: var(--cr-green-dark);
        border-color: var(--cr-green-dark);
        color: #fff;
    }

    .credit-page .cr-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 14px;
    }

    .credit-page .cr-metric {
        background: var(--cr-card);
        border: 1px solid var(--cr-border);
        border-radius: 8px;
        padding: 14px 15px;
        min-width: 0;
    }

    .credit-page .cr-metric-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 11px;
    }

    .credit-page .cr-metric-label {
        color: var(--cr-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .credit-page .cr-metric-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 13px;
        flex-shrink: 0;
    }

    .credit-page .cr-icon-green {
        background: #dcfce7;
        color: #15803d;
    }

    .credit-page .cr-icon-red {
        background: #fee2e2;
        color: #dc2626;
    }

    .credit-page .cr-icon-blue {
        background: #dbeafe;
        color: #2563eb;
    }

    .credit-page .cr-icon-orange {
        background: #ffedd5;
        color: #ea580c;
    }

    .credit-page .cr-metric-value {
        font-size: 20px;
        font-weight: 800;
        letter-spacing: -.5px;
        margin: 0;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .credit-page .cr-metric-note {
        color: var(--cr-muted);
        font-size: 10px;
        margin-top: 5px;
    }

    .credit-page .cr-panel {
        background: var(--cr-card);
        border: 1px solid var(--cr-border);
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 16px;
        min-width: 0;
    }

    .credit-page .cr-panel-header {
        padding: 13px 16px;
        border-bottom: 1px solid var(--cr-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .credit-page .cr-panel-title {
        font-size: 14px;
        font-weight: 800;
        margin: 0;
    }

    .credit-page .cr-panel-subtitle {
        font-size: 11px;
        color: var(--cr-muted);
        margin: 3px 0 0;
    }

    .credit-page .cr-account-count {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border: 1px solid var(--cr-border);
        border-radius: 4px;
        background: var(--cr-bg);
        color: var(--cr-muted);
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .credit-page .cr-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .credit-page .cr-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        min-width: 760px;
    }

    .credit-page .cr-table thead th {
        background: var(--cr-bg);
        color: var(--cr-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 10px 14px;
        white-space: nowrap;
        border-bottom: 1px solid var(--cr-border);
    }

    .credit-page .cr-table tbody td {
        padding: 11px 14px;
        font-size: 12px;
        border-bottom: 1px solid var(--cr-border);
        vertical-align: middle;
        white-space: nowrap;
    }

    .credit-page .cr-table tbody tr:last-child td {
        border-bottom: none;
    }

    .credit-page .cr-customer {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .credit-page .cr-avatar {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dcfce7;
        color: #166534;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }

    .credit-page .cr-customer-name {
        font-weight: 700;
        color: var(--cr-text);
    }

    .credit-page .cr-customer-info {
        font-size: 10px;
        color: var(--cr-muted);
        margin-top: 2px;
    }

    .credit-page .cr-amount {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .credit-page .cr-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
    }

    .credit-page .cr-status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .credit-page .cr-status-inactive {
        background: var(--cr-bg);
        color: var(--cr-muted);
    }

    .credit-page .cr-view {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border: 1px solid #bbf7d0;
        border-radius: 6px;
        background: #f0fdf4;
        color: #15803d;
        text-decoration: none;
        font-size: 10px;
        font-weight: 700;
    }

    .credit-page .cr-view:hover {
        background: var(--cr-green);
        color: #fff;
        border-color: var(--cr-green);
    }

    .credit-page .cr-empty {
        padding: 35px 16px;
        text-align: center;
    }

    .credit-page .cr-empty-icon {
        font-size: 27px;
        color: var(--cr-green);
        margin-bottom: 10px;
    }

    .credit-page .cr-secondary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 14px;
    }

    .credit-page .cr-secondary {
        background: var(--cr-card);
        border: 1px solid var(--cr-border);
        border-radius: 8px;
        padding: 13px 15px;
        min-width: 0;
    }

    .credit-page .cr-secondary-label {
        color: var(--cr-muted);
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .credit-page .cr-secondary-value {
        font-size: 17px;
        font-weight: 800;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .credit-page .alert {
        border-radius: 6px;
        font-size: 12px;
        padding: 10px 12px;
    }

    .credit-page .btn-close {
        font-size: 10px;
    }

    @media (max-width: 1100px) {
        .credit-page .cr-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .credit-page {
            width: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }
    }

    @media (max-width: 560px) {
        .credit-page .cr-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .credit-page .cr-metric {
            padding: 11px;
        }

        .credit-page .cr-metric-value {
            font-size: 16px;
        }

        .credit-page .cr-metric-icon {
            width: 29px;
            height: 29px;
        }

        .credit-page .cr-title {
            font-size: 20px;
        }

        .credit-page .cr-secondary-grid {
            grid-template-columns: 1fr;
            gap: 9px;
        }

        .credit-page .cr-header {
            align-items: flex-start;
        }

        .credit-page .cr-btn {
            padding: 8px 10px;
        }

        .credit-page .cr-panel-header {
            padding: 12px;
        }
    }
</style>

<div class="credit-page">

    {{-- Notifications --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="cr-header">
        <div>
            <h2 class="cr-title">Credit & Debtors</h2>
        </div>

        <a href="{{ route('credit.create') }}" class="cr-btn cr-btn-primary">
            New Credit Account
        </a>
    </div>

    {{-- Main Statistics --}}
    <div class="cr-grid">

        <div class="cr-metric">
            <div class="cr-metric-top">
                <span class="cr-metric-label">Total Outstanding</span>
            </div>
            <h4 class="cr-metric-value text-danger">
                KES {{ number_format($totalOutstanding, 2) }}
            </h4>
        </div>

        <div class="cr-metric">
            <div class="cr-metric-top">
                <span class="cr-metric-label">Credit Accounts</span>
            </div>
            <h4 class="cr-metric-value">
                {{ number_format($accounts->count()) }}
            </h4>
        </div>

        <div class="cr-metric">
            <div class="cr-metric-top">
                <span class="cr-metric-label">Active Accounts</span>
            </div>
            <h4 class="cr-metric-value text-success">
                {{ number_format($activeAccounts) }}
            </h4>
        </div>

        <div class="cr-metric">
            <div class="cr-metric-top">
                <span class="cr-metric-label">Available Credit</span>
            </div>
            <h4 class="cr-metric-value">
                KES {{ number_format($totalAvailable, 2) }}
            </h4>
        </div>

    </div>

    {{-- Secondary Statistics --}}
    <div class="cr-secondary-grid">

        <div class="cr-secondary">
            <div class="cr-secondary-label">
                <i class="fas fa-shield-alt text-success me-2"></i>
                Total Approved Credit Limits
            </div>
            <h5 class="cr-secondary-value">
                KES {{ number_format($totalCreditLimit, 2) }}
            </h5>
        </div>

        <div class="cr-secondary">
            <div class="cr-secondary-label">
                <i class="fas fa-user-slash text-secondary me-2"></i>
                Inactive Accounts
            </div>
            <h5 class="cr-secondary-value">
                {{ number_format($inactiveAccounts) }}
            </h5>
        </div>

    </div>

    {{-- Customer Register --}}
    <div class="cr-panel">

        <div class="cr-panel-header">
            <div>
                <h6 class="cr-panel-title">
                    Customer Credit Register
                </h6>
            </div>

            <span class="cr-account-count">
                {{ $accounts->count() }} Accounts
            </span>
        </div>

        <div class="cr-table-wrap">
            <table class="cr-table">

                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Credit Limit</th>
                        <th>Outstanding</th>
                        <th>Available Credit</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($accounts as $account)

                        @php
                            $balance = (float) $account->balance;
                            $limit = (float) $account->credit_limit;
                            $available = max(0, $limit - $balance);
                            $isActive = $account->status === 'active';

                            $initial = strtoupper(
                                substr(trim($account->name), 0, 1)
                            );
                        @endphp

                        <tr>
                            <td>
                                <div class="cr-customer">
                                    <div class="cr-avatar">
                                        {{ $initial }}
                                    </div>

                                    <div>
                                        <div class="cr-customer-name">
                                            {{ $account->name }}
                                        </div>
                                        <div class="cr-customer-info">
                                            Customer account
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $account->phone ?: '—' }}</td>

                            <td>
                                <span class="cr-amount">
                                    KES {{ number_format($limit, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="cr-amount {{ $balance > 0 ? 'text-danger' : 'text-success' }}">
                                    KES {{ number_format($balance, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="cr-amount text-success">
                                    KES {{ number_format($available, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="cr-status {{ $isActive ? 'cr-status-active' : 'cr-status-inactive' }}">
                                    <i class="fas {{ $isActive ? 'fa-check-circle' : 'fa-pause-circle' }}"></i>
                                    {{ ucfirst($account->status) }}
                                </span>
                            </td>

                            <td class="text-end">
                                <a href="{{ route('credit.show', $account->id) }}"
                                   class="cr-view">
                                    <i class="fas fa-eye"></i>
                                    View Account
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="cr-empty">
                                    <div class="cr-empty-icon">
                                        <i class="fas fa-file-invoice-dollar"></i>
                                    </div>

                                    <h6 class="fw-bold">No Credit Accounts Found</h6>

                                    <p class="text-muted small mb-3">
                                        Create a customer credit account to start managing outstanding balances.
                                    </p>

                                    <a href="{{ route('credit.create') }}"
                                       class="cr-btn cr-btn-primary">
                                        <i class="fas fa-plus"></i>
                                        Create Credit Account
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>
@endsection
