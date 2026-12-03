
@extends('layouts.app')

@section('title', 'Credit & Debtors')
@section('page-heading', 'Credit & Debtors')

@section('content')

@php
    $totalOutstanding = $accounts->sum('balance');
    $activeAccounts = $accounts->where('status', 'active')->count();
    $inactiveAccounts = $accounts->count() - $activeAccounts;
    $totalCreditLimit = $accounts->sum('credit_limit');

    $totalAvailable = $accounts->sum(function ($account) {
        return max(0, (float) $account->credit_limit - (float) $account->balance);
    });
@endphp

<style>
    .credit-page {
        --cr-green: #15803d;
        --cr-green-dark: #166534;
        --cr-bg: #f5f8f6;
        --cr-card: #ffffff;
        --cr-border: #e4ebe6;
        --cr-text: #1f2937;
        --cr-muted: #6b7280;

        color: var(--cr-text);
    }

    .credit-page .cr-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .credit-page .cr-title {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 5px;
        letter-spacing: -.5px;
    }

    .credit-page .cr-subtitle {
        color: var(--cr-muted);
        font-size: 13px;
        margin: 0;
    }

    .credit-page .cr-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
        cursor: pointer;
    }

    .credit-page .cr-btn-primary {
        background: var(--cr-green);
        border: 1px solid var(--cr-green);
        color: #fff;
    }

    .credit-page .cr-btn-primary:hover {
        background: var(--cr-green-dark);
        color: #fff;
    }

    .credit-page .cr-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .credit-page .cr-metric {
        background: var(--cr-card);
        border: 1px solid var(--cr-border);
        border-radius: 14px;
        padding: 19px;
        box-shadow: 0 2px 8px rgba(22, 101, 52, .035);
        min-width: 0;
    }

    .credit-page .cr-metric-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 15px;
    }

    .credit-page .cr-metric-label {
        color: var(--cr-muted);
        font-size: 12px;
        font-weight: 700;
    }

    .credit-page .cr-metric-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 15px;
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
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -.6px;
        margin: 0;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .credit-page .cr-metric-note {
        color: var(--cr-muted);
        font-size: 11px;
        margin-top: 7px;
    }

    .credit-page .cr-panel {
        background: var(--cr-card);
        border: 1px solid var(--cr-border);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(22, 101, 52, .035);
        margin-bottom: 20px;
    }

    .credit-page .cr-panel-header {
        padding: 18px 21px;
        border-bottom: 1px solid var(--cr-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .credit-page .cr-panel-title {
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .credit-page .cr-panel-subtitle {
        font-size: 12px;
        color: var(--cr-muted);
        margin: 4px 0 0;
    }

    .credit-page .cr-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .credit-page .cr-table thead th {
        background: var(--cr-bg);
        color: var(--cr-muted);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 17px;
        white-space: nowrap;
        border-bottom: 1px solid var(--cr-border);
    }

    .credit-page .cr-table tbody td {
        padding: 15px 17px;
        font-size: 13px;
        border-bottom: 1px solid var(--cr-border);
        vertical-align: middle;
        white-space: nowrap;
    }

    .credit-page .cr-table tbody tr:last-child td {
        border-bottom: none;
    }

    .credit-page .cr-table tbody tr:hover {
        background: #f8fcf9;
    }

    .credit-page .cr-customer {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .credit-page .cr-avatar {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dcfce7;
        color: #166534;
        font-weight: 800;
        font-size: 13px;
        flex-shrink: 0;
    }

    .credit-page .cr-customer-name {
        font-weight: 700;
        color: var(--cr-text);
    }

    .credit-page .cr-customer-info {
        font-size: 11px;
        color: var(--cr-muted);
        margin-top: 3px;
    }

    .credit-page .cr-amount {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .credit-page .cr-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .credit-page .cr-status-active {
        background: #dcfce7;
        color: #15803d;
    }

    .credit-page .cr-status-inactive {
        background: #f3f4f6;
        color: #6b7280;
    }

    .credit-page .cr-view {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border: 1px solid #bbf7d0;
        border-radius: 7px;
        background: #f0fdf4;
        color: #15803d;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
    }

    .credit-page .cr-view:hover {
        background: var(--cr-green);
        color: #fff;
        border-color: var(--cr-green);
    }

    .credit-page .cr-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .credit-page .cr-empty-icon {
        font-size: 30px;
        color: #15803d;
        margin-bottom: 14px;
    }

    .credit-page .cr-secondary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .credit-page .cr-secondary {
        background: var(--cr-card);
        border: 1px solid var(--cr-border);
        border-radius: 12px;
        padding: 17px 20px;
    }

    .credit-page .cr-secondary-label {
        color: var(--cr-muted);
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .credit-page .cr-secondary-value {
        font-size: 19px;
        font-weight: 800;
        margin: 0;
    }

    .credit-page .alert {
        border-radius: 9px;
        font-size: 13px;
    }

    @media(max-width: 1100px) {
        .credit-page .cr-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .credit-page .cr-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .credit-page .cr-metric {
            padding: 13px;
        }

        .credit-page .cr-metric-value {
            font-size: 17px;
        }

        .credit-page .cr-metric-icon {
            width: 32px;
            height: 32px;
        }

        .credit-page .cr-title {
            font-size: 20px;
        }

        .credit-page .cr-secondary-grid {
            grid-template-columns: 1fr;
        }

        .credit-page .cr-header {
            align-items: flex-start;
        }

        .credit-page .cr-btn {
            padding: 9px 12px;
        }
    }
</style>

<div class="container-fluid credit-page">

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
                <p class="cr-panel-subtitle">
                    All registered customer credit accounts and their current balances.
                </p>
            </div>

            <span class="badge bg-light text-dark border px-3 py-2">
                {{ $accounts->count() }} Accounts
            </span>
        </div>

        <div class="table-responsive">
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
                            $initial = strtoupper(substr(trim($account->name), 0, 1));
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

                                    

                                    <a href="{{ route('credit.create') }}"
                                       class="cr-btn cr-btn-primary">
                                        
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
