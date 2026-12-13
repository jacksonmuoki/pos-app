
@extends('layouts.app')

@section('title', 'New Credit Account')
@section('page-heading', 'New Credit Account')

@section('content')

<div class="credit-create-page">

    <style>
        .credit-create-page {
            --cr-green: #15803d;
            --cr-green-dark: #14532d;
            --cr-bg: #f5f8f6;
            --cr-card: #ffffff;
            --cr-border: #e4ebe6;
            --cr-text: #1f2937;
            --cr-muted: #64748b;

            width: calc(100% + 16px);
            margin: 0 0 0 -8px !important;
            padding: 0 !important;
            max-width: none;
            min-width: 0;
            color: var(--cr-text);
        }

        .credit-create-page *,
        .credit-create-page *::before,
        .credit-create-page *::after {
            box-sizing: border-box;
        }

        .credit-create-page .create-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .credit-create-page .create-title {
            font-size: 21px;
            font-weight: 750;
            margin: 0 0 4px;
            color: #172b1e;
        }

        .credit-create-page .create-subtitle {
            color: var(--cr-muted);
            font-size: 12px;
            margin: 0;
        }

        .credit-create-page .create-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 9px 14px;
            min-height: 38px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: background-color .15s, border-color .15s, color .15s;
        }

        .credit-create-page .create-btn-back {
            color: #334155;
            background: #fff;
            border-color: var(--cr-border);
        }

        .credit-create-page .create-btn-back:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .credit-create-page .create-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(250px, .8fr);
            gap: 16px;
            align-items: start;
        }

        .credit-create-page .create-card,
        .credit-create-page .info-card {
            background: var(--cr-card);
            border: 1px solid var(--cr-border);
            border-radius: 8px;
            box-shadow: none;
            overflow: hidden;
            min-width: 0;
        }

        .credit-create-page .card-heading {
            padding: 15px 18px;
            border-bottom: 1px solid var(--cr-border);
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .credit-create-page .heading-icon {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            border-radius: 8px;
            background: #dcfce7;
            color: var(--cr-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .credit-create-page .card-heading strong {
            display: block;
            font-size: 14px;
            font-weight: 750;
            color: #1f2937;
        }

        .credit-create-page .card-heading small {
            display: block;
            color: var(--cr-muted);
            font-size: 11px;
            margin-top: 3px;
        }

        .credit-create-page .form-content {
            padding: 19px;
        }

        .credit-create-page .form-group {
            margin-bottom: 17px;
        }

        .credit-create-page .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .credit-create-page .required {
            color: #dc2626;
        }

        .credit-create-page .form-control,
        .credit-create-page .form-select {
            display: block;
            width: 100%;
            min-height: 40px;
            border: 1px solid #dbe4de;
            border-radius: 6px;
            padding: 9px 11px;
            font-size: 13px;
            color: #1f2937;
            background-color: #fff;
            box-shadow: none;
            outline: none;
            transition: border-color .15s;
        }

        .credit-create-page textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .credit-create-page .form-control:focus,
        .credit-create-page .form-select:focus {
            border-color: var(--cr-green);
            box-shadow: 0 0 0 2px rgba(21, 128, 61, .10);
            outline: none;
        }

        .credit-create-page .form-control:disabled,
        .credit-create-page .form-select:disabled {
            background: #f8fafc;
            cursor: not-allowed;
        }

        .credit-create-page .form-help {
            display: block;
            margin-top: 5px;
            font-size: 11px;
            color: var(--cr-muted);
            line-height: 1.5;
        }

        .credit-create-page .form-actions {
            display: flex;
            gap: 9px;
            padding-top: 15px;
            border-top: 1px solid var(--cr-border);
            flex-wrap: wrap;
        }

        .credit-create-page .btn-create {
            background: var(--cr-green);
            color: #fff;
            border-color: var(--cr-green);
        }

        .credit-create-page .btn-create:hover {
            background: var(--cr-green-dark);
            border-color: var(--cr-green-dark);
            color: #fff;
        }

        .credit-create-page .btn-create:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .credit-create-page .btn-cancel {
            background: #f8fafc;
            color: #475569;
            border-color: var(--cr-border);
        }

        .credit-create-page .btn-cancel:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .credit-create-page .alert-danger {
            border-radius: 6px;
            font-size: 12px;
            margin-bottom: 17px;
            padding: 12px 14px;
        }

        .credit-create-page .alert-danger ul {
            padding-left: 19px;
        }

        .credit-create-page .info-card {
            padding: 17px;
        }

        .credit-create-page .info-title {
            font-size: 13px;
            font-weight: 800;
            margin: 0 0 16px;
            color: #1f2937;
            padding-bottom: 11px;
            border-bottom: 1px solid var(--cr-border);
        }

        .credit-create-page .info-item {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .credit-create-page .info-item:last-child {
            margin-bottom: 0;
        }

        .credit-create-page .info-icon {
            flex: 0 0 30px;
            height: 30px;
            border-radius: 6px;
            background: #f0fdf4;
            color: var(--cr-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .credit-create-page .info-item strong {
            display: block;
            font-size: 12px;
            margin-bottom: 3px;
            color: #334155;
        }

        .credit-create-page .info-item p {
            margin: 0;
            color: var(--cr-muted);
            font-size: 11px;
            line-height: 1.55;
        }

        .credit-create-page .empty-customers {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 6px;
            padding: 12px;
            color: #92400e;
            font-size: 12px;
            margin-bottom: 17px;
        }

        .credit-create-page .empty-customers strong {
            display: block;
            font-weight: 750;
        }

        @media(max-width: 850px) {
            .credit-create-page .create-layout {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 650px) {
            .credit-create-page {
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
            }
        }

        @media(max-width: 576px) {
            .credit-create-page .form-content {
                padding: 15px;
            }

            .credit-create-page .card-heading {
                padding: 13px 15px;
            }

            .credit-create-page .create-title {
                font-size: 19px;
            }

            .credit-create-page .form-actions .create-btn {
                flex: 1;
            }

            .credit-create-page .info-card {
                padding: 15px;
            }
        }

        [data-bs-theme="dark"] .credit-create-page,
        .dark-mode .credit-create-page {
            --cr-card: #1e293b;
            --cr-border: #334155;
            --cr-text: #e2e8f0;
            --cr-muted: #94a3b8;
        }

        [data-bs-theme="dark"] .credit-create-page .create-title,
        [data-bs-theme="dark"] .credit-create-page .card-heading strong,
        [data-bs-theme="dark"] .credit-create-page .info-title,
        [data-bs-theme="dark"] .credit-create-page .info-item strong,
        .dark-mode .credit-create-page .create-title,
        .dark-mode .credit-create-page .card-heading strong,
        .dark-mode .credit-create-page .info-title,
        .dark-mode .credit-create-page .info-item strong {
            color: #f1f5f9;
        }

        [data-bs-theme="dark"] .credit-create-page .create-btn-back,
        .dark-mode .credit-create-page .create-btn-back {
            background: #1e293b;
            color: #e2e8f0;
            border-color: #475569;
        }

        [data-bs-theme="dark"] .credit-create-page .form-label,
        .dark-mode .credit-create-page .form-label {
            color: #cbd5e1;
        }

        [data-bs-theme="dark"] .credit-create-page .form-control,
        [data-bs-theme="dark"] .credit-create-page .form-select,
        .dark-mode .credit-create-page .form-control,
        .dark-mode .credit-create-page .form-select {
            background: #0f172a;
            color: #e2e8f0;
            border-color: #475569;
        }

        [data-bs-theme="dark"] .credit-create-page .btn-cancel,
        .dark-mode .credit-create-page .btn-cancel {
            background: #334155;
            color: #e2e8f0;
            border-color: #475569;
        }

        [data-bs-theme="dark"] .credit-create-page .info-icon,
        .dark-mode .credit-create-page .info-icon {
            background: #14532d;
            color: #bbf7d0;
        }

        [data-bs-theme="dark"] .credit-create-page .heading-icon,
        .dark-mode .credit-create-page .heading-icon {
            background: #14532d;
            color: #bbf7d0;
        }
    </style>

    <div class="create-header">
        <div>
            <h2 class="create-title">Create Credit Account</h2>
        </div>

        <a href="{{ route('credit.index') }}" class="create-btn create-btn-back">
            Back to Credit Accounts
        </a>
    </div>

    <div class="create-layout">

        <div class="create-card">

            <div class="card-heading">
                <div class="heading-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <strong>Create Customer Credit Account</strong>
                    <small>Enter the customer and credit approval details below.</small>
                </div>
            </div>

            <div class="form-content">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please correct the following:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($customers->isEmpty())
                    <div class="empty-customers">
                        <strong>
                            <i class="fas fa-info-circle me-1"></i>
                            No eligible customers
                        </strong>
                        <div class="mt-1">
                            All existing customers may already have credit accounts, or you have not registered any customers yet.
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('credit.store') }}">
                    @csrf

                    <div class="form-group">
                        <label for="customer_id" class="form-label">
                            Customer <span class="required">*</span>
                        </label>

                        <select
                            name="customer_id"
                            id="customer_id"
                            class="form-select"
                            required
                        >
                            <option value="">Select customer</option>

                            @foreach($customers as $customer)
                                <option
                                    value="{{ $customer->id }}"
                                    @selected(old('customer_id') == $customer->id)
                                >
                                    {{ $customer->name }}
                                    @if($customer->phone)
                                        — {{ $customer->phone }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="credit_limit" class="form-label">
                            Approved Credit Limit (KES) <span class="required">*</span>
                        </label>

                        <input
                            type="number"
                            name="credit_limit"
                            id="credit_limit"
                            class="form-control"
                            min="0"
                            step="0.01"
                            value="{{ old('credit_limit', 0) }}"
                            placeholder="e.g. 10000"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="notes" class="form-label">
                            Notes / Approval Details
                        </label>

                        <textarea
                            name="notes"
                            id="notes"
                            class="form-control"
                            rows="4"
                            placeholder="Approval notes, authorised by or other details"
                        >{{ old('notes') }}</textarea>
                    </div>

                    <div class="form-actions">
                        <button
                            type="submit"
                            class="create-btn btn-create"
                            @disabled($customers->isEmpty())
                        >
                            <i class="fas fa-check-circle"></i>
                            Create Credit Account
                        </button>

                        <a href="{{ route('credit.index') }}" class="create-btn btn-cancel">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>
        </div>

        <div class="info-card">
            <h3 class="info-title">Credit Account Guidelines</h3>

            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <strong>Customer selection</strong>
                    <p>Each customer should have one credit account. Select the correct customer before creating it.</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <div>
                    <strong>Credit limit</strong>
                    <p>The approved limit controls how much outstanding credit the customer can have.</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div>
                    <strong>Approval records</strong>
                    <p>Use the notes field to document the approval details and any relevant conditions.</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon">
                    <i class="fas fa-history"></i>
                </div>
                <div>
                    <strong>Transaction history</strong>
                    <p>Credit purchases and repayments should be recorded so the outstanding balance remains traceable.</p>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
