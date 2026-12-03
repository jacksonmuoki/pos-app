
@extends('layouts.app')

@section('title', 'New Credit Account')
@section('page-heading', 'New Credit Account')

@section('content')

<div class="credit-create-page">

    <style>
        .credit-create-page {
            --cr-green: #15803d;
            --cr-green-dark: #166534;
            --cr-bg: #f5f8f6;
            --cr-card: #ffffff;
            --cr-border: #e4ebe6;
            --cr-text: #1f2937;
            --cr-muted: #64748b;
            color: var(--cr-text);
        }

        .credit-create-page .create-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .credit-create-page .create-title {
            font-size: 23px;
            font-weight: 800;
            margin: 0 0 5px;
            color: #172b1e;
        }

        .credit-create-page .create-subtitle {
            color: var(--cr-muted);
            font-size: 13px;
            margin: 0;
        }

        .credit-create-page .create-btn {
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
        }

        .credit-create-page .create-btn-back {
            color: #334155;
            background: #fff;
            border: 1px solid var(--cr-border);
        }

        .credit-create-page .create-btn-back:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .credit-create-page .create-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(250px, .8fr);
            gap: 20px;
            align-items: start;
        }

        .credit-create-page .create-card,
        .credit-create-page .info-card {
            background: var(--cr-card);
            border: 1px solid var(--cr-border);
            border-radius: 13px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
            overflow: hidden;
        }

        .credit-create-page .card-heading {
            padding: 18px 21px;
            border-bottom: 1px solid var(--cr-border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .credit-create-page .heading-icon {
            width: 39px;
            height: 39px;
            border-radius: 10px;
            background: #dcfce7;
            color: var(--cr-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .credit-create-page .card-heading strong {
            display: block;
            font-size: 15px;
            font-weight: 800;
            color: #1f2937;
        }

        .credit-create-page .card-heading small {
            display: block;
            color: var(--cr-muted);
            font-size: 12px;
            margin-top: 3px;
        }

        .credit-create-page .form-content {
            padding: 22px;
        }

        .credit-create-page .form-group {
            margin-bottom: 19px;
        }

        .credit-create-page .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
        }

        .credit-create-page .required {
            color: #dc2626;
        }

        .credit-create-page .form-control,
        .credit-create-page .form-select {
            width: 100%;
            min-height: 44px;
            border: 1px solid #dbe4de;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 13px;
            color: #1f2937;
            background-color: #fff;
            box-shadow: none;
        }

        .credit-create-page textarea.form-control {
            min-height: 105px;
            resize: vertical;
        }

        .credit-create-page .form-control:focus,
        .credit-create-page .form-select:focus {
            border-color: var(--cr-green);
            box-shadow: 0 0 0 3px rgba(21, 128, 61, .10);
            outline: none;
        }

        .credit-create-page .form-help {
            display: block;
            margin-top: 6px;
            font-size: 11px;
            color: var(--cr-muted);
        }

        .credit-create-page .form-actions {
            display: flex;
            gap: 10px;
            padding-top: 17px;
            border-top: 1px solid var(--cr-border);
            flex-wrap: wrap;
        }

        .credit-create-page .btn-create {
            background: var(--cr-green);
            color: #fff;
            border: 1px solid var(--cr-green);
        }

        .credit-create-page .btn-create:hover {
            background: var(--cr-green-dark);
            color: #fff;
        }

        .credit-create-page .btn-create:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .credit-create-page .btn-cancel {
            background: #f8fafc;
            color: #475569;
            border: 1px solid var(--cr-border);
        }

        .credit-create-page .btn-cancel:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .credit-create-page .alert-danger {
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .credit-create-page .info-card {
            padding: 20px;
        }

        .credit-create-page .info-title {
            font-size: 14px;
            font-weight: 800;
            margin: 0 0 16px;
            color: #1f2937;
        }

        .credit-create-page .info-item {
            display: flex;
            gap: 11px;
            margin-bottom: 17px;
        }

        .credit-create-page .info-item:last-child {
            margin-bottom: 0;
        }

        .credit-create-page .info-icon {
            flex: 0 0 32px;
            height: 32px;
            border-radius: 8px;
            background: #f0fdf4;
            color: var(--cr-green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 800;
        }

        .credit-create-page .info-item strong {
            display: block;
            font-size: 12px;
            margin-bottom: 4px;
        }

        .credit-create-page .info-item p {
            margin: 0;
            color: var(--cr-muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .credit-create-page .empty-customers {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 9px;
            padding: 13px;
            color: #92400e;
            font-size: 12px;
            margin-bottom: 18px;
        }

        @media(max-width: 850px) {
            .credit-create-page .create-layout {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 576px) {
            .credit-create-page .form-content {
                padding: 16px;
            }

            .credit-create-page .card-heading {
                padding: 15px;
            }

            .credit-create-page .create-title {
                font-size: 20px;
            }

            .credit-create-page .form-actions .create-btn {
                flex: 1;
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
        }
    </style>

    <div class="create-header">
        <div>
         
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
                        <strong><i class="fas fa-info-circle me-1"></i> No eligible customers</strong>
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

                        <small class="form-help">
                            Select the customer who will be allowed to purchase on credit.
                        </small>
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

                        <small class="form-help">
                            Set the maximum outstanding credit this customer is authorised to have.
                        </small>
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

                        <small class="form-help">
                            Record relevant approval information for future reference.
                        </small>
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
