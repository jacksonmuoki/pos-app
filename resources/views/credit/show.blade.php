 @extends('layouts.app')

@section('title', 'Customer Credit Account')
@section('page-heading', 'Customer Credit Account')

@push('styles')
<style>
    .credit-detail-page {
        --cd-green: #16a34a;
        --cd-green-dark: #15803d;
        --cd-green-soft: #f0fdf4;
        --cd-blue: #2563eb;
        --cd-red: #dc2626;
        --cd-bg: #f8faf9;
        --cd-border: #e5e7eb;
        --cd-muted: #64748b;
        --cd-text: #1f2937;
        color: var(--cd-text);
        width: 100%;
    }

    .credit-detail-page * {
        box-sizing: border-box;
    }

    /* Page header */
    .credit-detail-page .cd-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .credit-detail-page .cd-customer {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .credit-detail-page .cd-customer-avatar {
        width: 50px;
        height: 50px;
        min-width: 50px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dcfce7;
        color: #15803d;
        font-size: 20px;
        font-weight: 800;
    }

    .credit-detail-page .cd-title {
        font-size: 22px;
        font-weight: 800;
        color: #172b1e;
        margin: 0 0 5px;
        overflow-wrap: anywhere;
    }

    .credit-detail-page .cd-subtitle {
        color: var(--cd-muted);
        font-size: 12px;
        margin: 0;
        line-height: 1.5;
    }

    .credit-detail-page .cd-back,
    .credit-detail-page .cd-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .credit-detail-page .cd-back {
        background: #fff;
        border: 1px solid var(--cd-border);
        color: #475569;
    }

    .credit-detail-page .cd-back:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #1e293b;
    }

    /* Summary cards */
    .credit-detail-page .cd-metric {
        background: #fff;
        border: 1px solid var(--cd-border);
        border-radius: 11px;
        padding: 19px;
        height: 100%;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .025);
        transition: .2s ease;
    }

    .credit-detail-page .cd-metric:hover {
        box-shadow: 0 5px 15px rgba(15, 23, 42, .055);
        transform: translateY(-2px);
    }

    .credit-detail-page .cd-metric-limit {
        border-left: 4px solid #16a34a;
    }

    .credit-detail-page .cd-metric-balance {
        border-left: 4px solid #dc2626;
    }

    .credit-detail-page .cd-metric-available {
        border-left: 4px solid #0d9488;
    }

    .credit-detail-page .cd-metric-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        color: var(--cd-muted);
        font-weight: 700;
        margin-bottom: 10px;
    }

    .credit-detail-page .cd-metric-value {
        font-size: 22px;
        font-weight: 800;
        color: #172b1e;
        margin: 0;
        overflow-wrap: anywhere;
    }

    /* General cards */
    .credit-detail-page .cd-card {
        background: #fff;
        border: 1px solid var(--cd-border);
        border-radius: 11px;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .025);
        height: 100%;
        overflow: visible;
    }

    .credit-detail-page .cd-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 15px 19px;
        border-bottom: 1px solid var(--cd-border);
    }

    .credit-detail-page .cd-card-header strong {
        color: #1f2937;
        font-size: 13px;
        font-weight: 800;
    }

    .credit-detail-page .cd-card-body {
        padding: 19px;
    }

    /* Forms */
    .credit-detail-page .form-group {
        margin-bottom: 15px;
    }

    .credit-detail-page .form-label {
        display: block;
        color: #334155;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .credit-detail-page .form-control,
    .credit-detail-page .form-select {
        display: block;
        width: 100%;
        min-height: 41px;
        padding: 9px 12px;
        border: 1px solid #dbe4de;
        border-radius: 8px;
        background: #fff;
        color: #1f2937;
        font-size: 12px;
        box-shadow: none;
        transition: .2s ease;
    }

    .credit-detail-page .form-control:focus,
    .credit-detail-page .form-select:focus {
        border-color: var(--cd-green);
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .10);
        outline: none;
    }

    .credit-detail-page .form-control::placeholder {
        color: #94a3b8;
    }

    .credit-detail-page .cd-help {
        display: block;
        margin-top: 7px;
        color: var(--cd-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    /* Buttons */
    .credit-detail-page .cd-btn-green {
        background: var(--cd-green);
        border: 1px solid var(--cd-green);
        color: #fff;
    }

    .credit-detail-page .cd-btn-green:hover {
        background: var(--cd-green-dark);
        border-color: var(--cd-green-dark);
        color: #fff;
    }

    .credit-detail-page .cd-btn-blue {
        background: var(--cd-blue);
        border: 1px solid var(--cd-blue);
        color: #fff;
    }

    .credit-detail-page .cd-btn-blue:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #fff;
    }

    .credit-detail-page .cd-btn-outline {
        background: #fff;
        border: 1px solid var(--cd-border);
        color: #475569;
    }

    .credit-detail-page .cd-btn-outline:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .credit-detail-page .cd-btn:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    /* Transaction table */
    .credit-detail-page .cd-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .credit-detail-page .cd-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
        font-size: 11px;
    }

    .credit-detail-page .cd-table thead th {
        padding: 12px 15px;
        background: #f8faf9;
        color: #64748b;
        border-bottom: 1px solid var(--cd-border);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .35px;
    }

    .credit-detail-page .cd-table tbody td {
        padding: 13px 15px;
        border-bottom: 1px solid #edf2ee;
        color: #334155;
        vertical-align: middle;
    }

    .credit-detail-page .cd-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .credit-detail-page .cd-table tbody tr:hover {
        background: #f8faf9;
    }

    /* Badges */
    .credit-detail-page .cd-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
    }

    .credit-detail-page .cd-badge-charge {
        background: #fef3c7;
        color: #92400e;
    }

    .credit-detail-page .cd-badge-payment,
    .credit-detail-page .cd-badge-active {
        background: #dcfce7;
        color: #166534;
    }

    .credit-detail-page .cd-badge-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .credit-detail-page .cd-amount-charge {
        color: #b45309;
        font-weight: 800;
    }

    .credit-detail-page .cd-amount-payment {
        color: #15803d;
        font-weight: 800;
    }

    /* Account status */
    .credit-detail-page .cd-status-area {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .credit-detail-page .cd-status-area > div > strong {
        font-size: 13px;
        color: #1f2937;
    }

    /* Alerts */
    .credit-detail-page .alert {
        border-radius: 9px;
        font-size: 12px;
        padding: 12px 15px;
    }

    /* Custom payment dropdown */
    .credit-detail-page .custom-select-source {
        display: none !important;
    }

    .credit-detail-page .custom-dropdown {
        position: relative;
        width: 100%;
    }

    .credit-detail-page .custom-dropdown-trigger {
        width: 100%;
        min-height: 41px;
        padding: 9px 12px;
        border: 1px solid #dbe4de;
        border-radius: 8px;
        background: #fff;
        color: #334155;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        font-size: 12px;
        text-align: left;
        transition: .2s ease;
    }

    .credit-detail-page .custom-dropdown-trigger:hover,
    .credit-detail-page .custom-dropdown.is-open .custom-dropdown-trigger {
        border-color: var(--cd-green);
    }

    .credit-detail-page .custom-dropdown-trigger:focus-visible {
        outline: none;
        border-color: var(--cd-green);
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .10);
    }

    .credit-detail-page .dropdown-placeholder {
        color: #94a3b8;
    }

    .credit-detail-page .dropdown-value {
        color: #1f2937;
        font-weight: 600;
    }

    .credit-detail-page .dropdown-arrow {
        color: #64748b;
        font-size: 10px;
        transition: transform .2s ease;
    }

    .credit-detail-page .custom-dropdown.is-open .dropdown-arrow {
        transform: rotate(180deg);
    }

    .credit-detail-page .dropdown-menu {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        z-index: 1080;
        padding: 5px;
        background: #fff;
        border: 1px solid var(--cd-border);
        border-radius: 9px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, .13);
        max-height: 220px;
        overflow-y: auto;
    }

    .credit-detail-page .custom-dropdown.is-open .dropdown-menu {
        display: block;
        animation: cdDropdownOpen .16s ease;
    }

    @keyframes cdDropdownOpen {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .credit-detail-page .dropdown-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 10px 11px;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: #334155;
        text-align: left;
        font-size: 11px;
        cursor: pointer;
    }

    .credit-detail-page .dropdown-option:hover,
    .credit-detail-page .dropdown-option.highlighted {
        background: #f0fdf4;
        color: #166534;
    }

    .credit-detail-page .dropdown-option.selected {
        background: #dcfce7;
        color: #166534;
        font-weight: 800;
    }

    .credit-detail-page .dropdown-option i {
        color: var(--cd-green);
        font-size: 10px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .credit-detail-page .cd-title {
            font-size: 19px;
        }

        .credit-detail-page .cd-metric-value {
            font-size: 19px;
        }

        .credit-detail-page .cd-card-body {
            padding: 15px;
        }

        .credit-detail-page .cd-card-header {
            padding: 13px 15px;
        }
    }

    @media (max-width: 576px) {
        .credit-detail-page .cd-header {
            align-items: flex-start;
        }

        .credit-detail-page .cd-back {
            width: 100%;
        }

        .credit-detail-page .cd-status-area {
            align-items: flex-start;
        }

        .credit-detail-page .cd-status-area form {
            width: 100%;
        }

        .credit-detail-page .cd-status-area form button {
            width: 100%;
        }

        .credit-detail-page .cd-metric {
            padding: 15px;
        }
    }

    /* Dark mode */
    [data-bs-theme="dark"] .credit-detail-page,
    .dark-mode .credit-detail-page {
        color: #e2e8f0;
    }

    [data-bs-theme="dark"] .credit-detail-page .cd-card,
    [data-bs-theme="dark"] .credit-detail-page .cd-metric,
    [data-bs-theme="dark"] .credit-detail-page .custom-dropdown-trigger,
    [data-bs-theme="dark"] .credit-detail-page .dropdown-menu,
    [data-bs-theme="dark"] .credit-detail-page .cd-back,
    [data-bs-theme="dark"] .credit-detail-page .cd-btn-outline,
    .dark-mode .credit-detail-page .cd-card,
    .dark-mode .credit-detail-page .cd-metric,
    .dark-mode .credit-detail-page .custom-dropdown-trigger,
    .dark-mode .credit-detail-page .dropdown-menu,
    .dark-mode .credit-detail-page .cd-back,
    .dark-mode .credit-detail-page .cd-btn-outline {
        background: #1e293b;
        border-color: #334155;
        color: #e2e8f0;
    }

    [data-bs-theme="dark"] .credit-detail-page .cd-title,
    [data-bs-theme="dark"] .credit-detail-page .cd-customer-name,
    [data-bs-theme="dark"] .credit-detail-page .cd-metric-value,
    [data-bs-theme="dark"] .credit-detail-page .cd-card-header strong,
    [data-bs-theme="dark"] .credit-detail-page .cd-status-area > div > strong,
    [data-bs-theme="dark"] .credit-detail-page .dropdown-value,
    .dark-mode .credit-detail-page .cd-title,
    .dark-mode .credit-detail-page .cd-customer-name,
    .dark-mode .credit-detail-page .cd-metric-value,
    .dark-mode .credit-detail-page .cd-card-header strong,
    .dark-mode .credit-detail-page .cd-status-area > div > strong,
    .dark-mode .credit-detail-page .dropdown-value {
        color: #f1f5f9;
    }

    [data-bs-theme="dark"] .credit-detail-page .form-control,
    [data-bs-theme="dark"] .credit-detail-page .form-select,
    .dark-mode .credit-detail-page .form-control,
    .dark-mode .credit-detail-page .form-select {
        background: #0f172a;
        border-color: #475569;
        color: #e2e8f0;
    }

    [data-bs-theme="dark"] .credit-detail-page .form-label,
    .dark-mode .credit-detail-page .form-label {
        color: #cbd5e1;
    }

    [data-bs-theme="dark"] .credit-detail-page .cd-table thead th,
    .dark-mode .credit-detail-page .cd-table thead th {
        background: #0f172a;
        color: #94a3b8;
        border-color: #334155;
    }

    [data-bs-theme="dark"] .credit-detail-page .cd-table tbody td,
    .dark-mode .credit-detail-page .cd-table tbody td {
        color: #cbd5e1;
        border-color: #334155;
    }

    [data-bs-theme="dark"] .credit-detail-page .cd-table tbody tr:hover,
    .dark-mode .credit-detail-page .cd-table tbody tr:hover {
        background: #263449;
    }

    [data-bs-theme="dark"] .credit-detail-page .dropdown-option,
    .dark-mode .credit-detail-page .dropdown-option {
        color: #e2e8f0;
    }

    [data-bs-theme="dark"] .credit-detail-page .dropdown-option:hover,
    [data-bs-theme="dark"] .credit-detail-page .dropdown-option.highlighted,
    .dark-mode .credit-detail-page .dropdown-option:hover,
    .dark-mode .credit-detail-page .dropdown-option.highlighted {
        background: #14532d;
    }
    /* Fix spacing between credit charge and repayment cards */
.credit-detail-page .row.g-3 {
    --bs-gutter-x: 24px !important;
    --bs-gutter-y: 20px !important;
}

.credit-detail-page .row.g-3 > [class*="col-"] {
    padding-left: 12px !important;
    padding-right: 12px !important;
    margin-bottom: 4px;
}

.credit-detail-page .cd-card {
    margin-bottom: 8px;
}

/* Give the forms breathing room */
.credit-detail-page .cd-card-header {
    padding: 18px 20px !important;
}

.credit-detail-page .cd-card-body {
    padding: 22px 20px !important;
}

@media (max-width: 768px) {
    .credit-detail-page .row.g-3 {
        --bs-gutter-x: 16px !important;
        --bs-gutter-y: 16px !important;
    }
}
/* Account Transactions table alignment */
.credit-detail-page .cd-table-wrap {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.credit-detail-page .cd-table {
    width: 100%;
    min-width: 950px;
    table-layout: fixed;
    border-collapse: collapse;
    white-space: nowrap;
    font-size: 11px;
}

.credit-detail-page .cd-table th,
.credit-detail-page .cd-table td {
    text-align: left;
    vertical-align: middle;
}

/* Match column widths */
.credit-detail-page .cd-table th:nth-child(1),
.credit-detail-page .cd-table td:nth-child(1) {
    width: 15%;
}

.credit-detail-page .cd-table th:nth-child(2),
.credit-detail-page .cd-table td:nth-child(2) {
    width: 10%;
}

.credit-detail-page .cd-table th:nth-child(3),
.credit-detail-page .cd-table td:nth-child(3) {
    width: 22%;
}

.credit-detail-page .cd-table th:nth-child(4),
.credit-detail-page .cd-table td:nth-child(4) {
    width: 16%;
}

.credit-detail-page .cd-table th:nth-child(5),
.credit-detail-page .cd-table td:nth-child(5) {
    width: 11%;
}

.credit-detail-page .cd-table th:nth-child(6),
.credit-detail-page .cd-table td:nth-child(6) {
    width: 13%;
}

.credit-detail-page .cd-table th:nth-child(7),
.credit-detail-page .cd-table td:nth-child(7) {
    width: 13%;
    text-align: right;
}

/* Keep amount values aligned to the right */
.credit-detail-page .cd-table th.text-end,
.credit-detail-page .cd-table td.text-end {
    text-align: right !important;
}
</style>
@endpush

@section('content')
<div class="credit-detail-page">

    @if(session('success'))
        <div class="alert alert-success mb-3">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mb-3">
            <i class="fas fa-exclamation-circle me-1"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-3">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Customer heading --}}
    <div class="cd-header">
        <div class="cd-customer">
            <div class="cd-customer-avatar">
                {{ strtoupper(substr($account->name, 0, 1)) }}
            </div>

            <div>
                <h2 class="cd-title">{{ $account->name }}</h2>
                <p class="cd-subtitle">
                    {{ $account->phone ?: 'No phone number' }}
                    @if($account->email)
                        · {{ $account->email }}
                    @endif
                </p>
            </div>
        </div>

        <a href="{{ route('credit.index') }}" class="cd-back">
            
            Back to Credit Accounts
        </a>
    </div>

    {{-- Account summary --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="cd-metric cd-metric-limit">
                <div class="cd-metric-label">
                    <i class="fas fa-wallet"></i>
                    Credit Limit
                </div>
                <h3 class="cd-metric-value">
                    KES {{ number_format($account->credit_limit, 2) }}
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="cd-metric cd-metric-balance">
                <div class="cd-metric-label">
                    <i class="fas fa-chart-line"></i>
                    Outstanding Balance
                </div>
                <h3 class="cd-metric-value text-danger">
                    KES {{ number_format($account->balance, 2) }}
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="cd-metric cd-metric-available">
                <div class="cd-metric-label">
                    <i class="fas fa-coins"></i>
                    Available Credit
                </div>
                <h3 class="cd-metric-value text-success">
                    KES {{ number_format(max(0, $account->credit_limit - $account->balance), 2) }}
                </h3>
            </div>
        </div>

    </div>

    {{-- Charge and repayment forms --}}
    <div class="row g-3 mb-4">

        {{-- Credit charge --}}
        <div class="col-lg-6">
            <div class="cd-card">

                <div class="cd-card-header">
                    <strong>
                        <i class="fas fa-plus-circle text-success me-2"></i>
                        Record Credit Charge
                    </strong>
                </div>

                <div class="cd-card-body">

                    <form method="POST" action="{{ route('credit.charge', $account->id) }}">
                        @csrf

                        <div class="form-group">
                            <label class="form-label">Amount (KES)</label>
                            <input
                                type="number"
                                name="amount"
                                class="form-control"
                                min="0.01"
                                step="0.01"
                                value="{{ old('amount') }}"
                                placeholder="Enter charge amount"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <input
                                type="text"
                                name="description"
                                class="form-control"
                                value="{{ old('description') }}"
                                placeholder="Reason for credit charge"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Reference (optional)</label>
                            <input
                                type="text"
                                name="reference"
                                class="form-control"
                                value="{{ old('reference') }}"
                                placeholder="Invoice or transaction reference"
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Due Date (optional)</label>
                            <input
                                type="date"
                                name="due_date"
                                class="form-control"
                                value="{{ old('due_date') }}"
                            >
                        </div>

                        <button
                            class="cd-btn cd-btn-green"
                            type="submit"
                            @disabled($account->status !== 'active')
                        >
                            <i class="fas fa-plus-circle"></i>
                            Record Charge
                        </button>

                    </form>

                    <small class="cd-help">
                        Only authorised staff should record approved credit charges.
                    </small>

                </div>
            </div>
        </div>

        {{-- Repayment --}}
        <div class="col-lg-6">
            <div class="cd-card">

                <div class="cd-card-header">
                    <strong>
                        <i class="fas fa-hand-holding-usd text-primary me-2"></i>
                        Record Repayment
                    </strong>
                </div>

                <div class="cd-card-body">

                    <form method="POST" action="{{ route('credit.repayment', $account->id) }}">
                        @csrf

                        <div class="form-group">
                            <label class="form-label">Amount (KES)</label>
                            <input
                                type="number"
                                name="amount"
                                class="form-control"
                                min="0.01"
                                max="{{ $account->balance }}"
                                step="0.01"
                                value="{{ old('amount') }}"
                                placeholder="Enter repayment amount"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Payment Method</label>

                            <select
                                name="payment_method"
                                class="form-select custom-select-source"
                                required
                            >
                                <option value="">Select payment method</option>
                                <option value="cash" @selected(old('payment_method') === 'cash')>
                                    Cash
                                </option>
                                <option value="mpesa" @selected(old('payment_method') === 'mpesa')>
                                    M-Pesa
                                </option>
                                <option value="bank" @selected(old('payment_method') === 'bank')>
                                    Bank
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Payment Reference</label>
                            <input
                                type="text"
                                name="reference"
                                class="form-control"
                                value="{{ old('reference') }}"
                                placeholder="M-Pesa code / bank reference"
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Notes (optional)</label>
                            <input
                                type="text"
                                name="description"
                                class="form-control"
                                value="{{ old('description') }}"
                                placeholder="Additional repayment notes"
                            >
                        </div>

                        <button
                            class="cd-btn cd-btn-blue"
                            type="submit"
                            @disabled($account->balance <= 0)
                        >
                            <i class="fas fa-check-circle"></i>
                            Record Repayment
                        </button>

                    </form>

                    <small class="cd-help">
                        Record M-Pesa repayments only after confirming the payment has been received.
                    </small>

                </div>
            </div>
        </div>

    </div>

    {{-- Transactions --}}
    <div class="cd-card mb-4">

        <div class="cd-card-header">
            <strong>
                <i class="fas fa-history text-success me-2"></i>
                Account Transactions
            </strong>

            <span class="cd-subtitle">
                {{ $transactions->count() }} records
            </span>
        </div>

        <div class="cd-table-wrap">
            <table class="cd-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Reference</th>
                        <th>Method</th>
                        <th>Due Date</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y H:i') }}
                            </td>

                            <td>
                                @if($transaction->type === 'payment')
                                    <span class="cd-badge cd-badge-payment">Payment</span>
                                @else
                                    <span class="cd-badge cd-badge-charge">
                                        {{ ucfirst($transaction->type) }}
                                    </span>
                                @endif
                            </td>

                            <td>{{ $transaction->description ?: '—' }}</td>

                            <td>{{ $transaction->reference ?: '—' }}</td>

                            <td>
                                {{ $transaction->payment_method ? ucfirst($transaction->payment_method) : '—' }}
                            </td>

                            <td>
                                {{ $transaction->due_date ? \Carbon\Carbon::parse($transaction->due_date)->format('d M Y') : '—' }}
                            </td>

                            <td class="text-end">
                                @if($transaction->type === 'payment')
                                    <span class="cd-amount-payment">
                                        - KES {{ number_format($transaction->amount, 2) }}
                                    </span>
                                @else
                                    <span class="cd-amount-charge">
                                        + KES {{ number_format($transaction->amount, 2) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted mb-2">
                                    <i class="fas fa-receipt fa-2x"></i>
                                </div>
                                <strong>No transactions yet</strong>
                                <div class="cd-subtitle mt-1">
                                    Credit charges and repayments will appear here.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- Account status --}}
    <div class="cd-card">
        <div class="cd-card-body">

            <div class="cd-status-area">

                <div>
                    <strong>Credit Account Status</strong>

                    <div class="mt-2">
                        @if($account->status === 'active')
                            <span class="cd-badge cd-badge-active">Active</span>
                        @else
                            <span class="cd-badge cd-badge-inactive">
                                {{ ucfirst($account->status) }}
                            </span>
                        @endif
                    </div>

                    <small class="cd-help">
                        Blocking an account prevents new credit charges.
                    </small>
                </div>

                <form
                    method="POST"
                    action="{{ route('credit.toggle-status', $account->id) }}"
                    onsubmit="return confirm('Are you sure you want to change this account status?')"
                >
                    @csrf

                    @if($account->status === 'active')
                        <button type="submit" class="cd-btn cd-btn-outline">
                            <i class="fas fa-ban text-danger"></i>
                            Block Credit Account
                        </button>
                    @else
                        <button type="submit" class="cd-btn cd-btn-green">
                            <i class="fas fa-check-circle"></i>
                            Activate Credit Account
                        </button>
                    @endif
                </form>

            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const page = document.querySelector('.credit-detail-page');

    if (!page) return;

    const nativeSelects = page.querySelectorAll('.custom-select-source');

    nativeSelects.forEach(function (select) {
        if (select.dataset.customized === 'true') return;

        select.dataset.customized = 'true';

        const wrapper = document.createElement('div');
        wrapper.className = 'custom-dropdown';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'custom-dropdown-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const value = document.createElement('span');
        value.className = 'dropdown-value';

        const arrow = document.createElement('i');
        arrow.className = 'fas fa-chevron-down dropdown-arrow';

        trigger.appendChild(value);
        trigger.appendChild(arrow);

        const menu = document.createElement('div');
        menu.className = 'dropdown-menu';
        menu.setAttribute('role', 'listbox');
        menu.setAttribute('aria-hidden', 'true');

        const options = Array.from(select.options);
        const optionButtons = [];

        options.forEach(function (option) {
            const item = document.createElement('button');

            item.type = 'button';
            item.className = 'dropdown-option';
            item.setAttribute('role', 'option');
            item.dataset.value = option.value;
            item.textContent = option.textContent.trim();
            item.disabled = option.disabled;

            item.addEventListener('click', function () {
                if (item.disabled) return;

                select.value = option.value;
                select.dispatchEvent(new Event('change', {
                    bubbles: true
                }));

                updateSelected();
                closeDropdown(true);
            });

            menu.appendChild(item);
            optionButtons.push(item);
        });

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);
        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);

        let highlightedIndex = -1;

        function updateSelected() {
            const selectedOption = select.options[select.selectedIndex];

            if (!selectedOption || !selectedOption.value) {
                value.textContent = selectedOption
                    ? selectedOption.textContent.trim()
                    : 'Select an option';

                value.className = 'dropdown-placeholder';
            } else {
                value.textContent = selectedOption.textContent.trim();
                value.className = 'dropdown-value';
            }

            optionButtons.forEach(function (item) {
                const isSelected = item.dataset.value === select.value;

                item.classList.toggle('selected', isSelected);
                item.setAttribute(
                    'aria-selected',
                    isSelected ? 'true' : 'false'
                );

                const existingIcon = item.querySelector('i');

                if (existingIcon) existingIcon.remove();

                if (isSelected) {
                    const check = document.createElement('i');
                    check.className = 'fas fa-check';
                    item.appendChild(check);
                }
            });
        }

        function closeOtherDropdowns(current) {
            page.querySelectorAll('.custom-dropdown.is-open').forEach(function (other) {
                if (other === current) return;

                other.classList.remove('is-open');

                const otherTrigger = other.querySelector('.custom-dropdown-trigger');
                const otherMenu = other.querySelector('.dropdown-menu');

                if (otherTrigger) {
                    otherTrigger.setAttribute('aria-expanded', 'false');
                }

                if (otherMenu) {
                    otherMenu.setAttribute('aria-hidden', 'true');
                }
            });
        }

        function highlightOption() {
            optionButtons.forEach(function (item, index) {
                item.classList.toggle(
                    'highlighted',
                    index === highlightedIndex
                );
            });

            const current = optionButtons[highlightedIndex];

            if (current) {
                current.scrollIntoView({
                    block: 'nearest'
                });
            }
        }

        function openDropdown() {
            closeOtherDropdowns(wrapper);

            wrapper.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            menu.setAttribute('aria-hidden', 'false');

            highlightedIndex = optionButtons.findIndex(function (item) {
                return item.dataset.value === select.value;
            });

            if (highlightedIndex < 0) {
                highlightedIndex = 0;
            }

            highlightOption();
        }

        function closeDropdown(returnFocus) {
            wrapper.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            menu.setAttribute('aria-hidden', 'true');

            optionButtons.forEach(function (item) {
                item.classList.remove('highlighted');
            });

            highlightedIndex = -1;

            if (returnFocus) {
                trigger.focus();
            }
        }

        function selectHighlighted() {
            const current = optionButtons[highlightedIndex];

            if (current && !current.disabled) {
                current.click();
            }
        }

        trigger.addEventListener('click', function () {
            if (wrapper.classList.contains('is-open')) {
                closeDropdown(false);
            } else {
                openDropdown();
            }
        });

        trigger.addEventListener('keydown', function (event) {
            if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(event.key)) {
                event.preventDefault();

                if (!wrapper.classList.contains('is-open')) {
                    openDropdown();
                    return;
                }

                if (event.key === 'ArrowDown') {
                    highlightedIndex = Math.min(
                        highlightedIndex + 1,
                        optionButtons.length - 1
                    );

                    highlightOption();
                } else if (event.key === 'ArrowUp') {
                    highlightedIndex = Math.max(
                        highlightedIndex - 1,
                        0
                    );

                    highlightOption();
                } else {
                    selectHighlighted();
                }
            }
        });

        menu.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();

                highlightedIndex = event.key === 'ArrowDown'
                    ? Math.min(highlightedIndex + 1, optionButtons.length - 1)
                    : Math.max(highlightedIndex - 1, 0);

                highlightOption();
            } else if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                selectHighlighted();
            } else if (event.key === 'Escape') {
                event.preventDefault();
                closeDropdown(true);
            } else if (event.key === 'Tab') {
                closeDropdown(false);
            }
        });

        updateSelected();
    });

    document.addEventListener('click', function (event) {
        if (!page.contains(event.target)) return;

        page.querySelectorAll('.custom-dropdown.is-open').forEach(function (wrapper) {
            if (wrapper.contains(event.target)) return;

            wrapper.classList.remove('is-open');

            const trigger = wrapper.querySelector('.custom-dropdown-trigger');
            const menu = wrapper.querySelector('.dropdown-menu');

            if (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
            }

            if (menu) {
                menu.setAttribute('aria-hidden', 'true');
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;

        page.querySelectorAll('.custom-dropdown.is-open').forEach(function (wrapper) {
            wrapper.classList.remove('is-open');

            const trigger = wrapper.querySelector('.custom-dropdown-trigger');
            const menu = wrapper.querySelector('.dropdown-menu');

            if (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
                trigger.focus();
            }

            if (menu) {
                menu.setAttribute('aria-hidden', 'true');
            }
        });
    });
});
</script>
@endpush