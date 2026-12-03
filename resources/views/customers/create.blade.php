
@extends('layouts.app')

@section('title', 'Add Customer')
@section('page-heading', 'Register Customer')

@push('styles')
<style>
    .customer-create {
        max-width: 850px;
        margin: 0 auto;
    }

    .customer-create .back-link {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 22px;
        transition: .2s;
    }

    .customer-create .back-link:hover {
        color: var(--primary);
    }

    .customer-create .form-card {
        padding: 0;
        overflow: hidden;
    }

    .customer-create .form-header {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 24px;
        border-bottom: 1px solid var(--border);
    }

    .customer-create .header-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        background: var(--primary-light);
        color: var(--primary);
        font-size: 21px;
    }

    .customer-create .form-title {
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 5px;
        color: var(--text);
    }

    .customer-create .form-subtitle {
        color: var(--muted);
        font-size: 12px;
        margin: 0;
    }

    .customer-create .form-body {
        padding: 26px;
    }

    .customer-create .section-heading {
        font-size: 12px;
        font-weight: 800;
        color: var(--text);
        margin-bottom: 19px;
        text-transform: uppercase;
        letter-spacing: .6px;
    }

    .customer-create .form-group {
        margin-bottom: 22px;
    }

    .customer-create .form-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 8px;
    }

    .customer-create .required {
        color: #dc2626;
    }

    .customer-create .input-wrapper {
        position: relative;
    }

    .customer-create .input-wrapper > i {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 14px;
        pointer-events: none;
    }

    .customer-create .form-control {
        width: 100%;
        min-height: 46px;
        padding: 11px 14px 11px 42px;
        border: 1px solid var(--border);
        border-radius: 9px;
        background: var(--surface-soft);
        color: var(--text);
        font-size: 13px;
        outline: none;
        transition: .2s;
    }

    .customer-create .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(21, 128, 61, .09);
        background: var(--surface);
    }

    .customer-create .form-control::placeholder {
        color: var(--muted);
        opacity: .75;
    }

    .customer-create .field-hint {
        display: block;
        color: var(--muted);
        font-size: 10px;
        margin-top: 7px;
    }

    .customer-create .form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding: 19px 26px;
        background: var(--surface-soft);
        border-top: 1px solid var(--border);
    }

    .customer-create .footer-note {
        color: var(--muted);
        font-size: 11px;
    }

    .customer-create .form-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .customer-create .save-btn,
    .customer-create .cancel-btn {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0 17px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .customer-create .save-btn {
        background: var(--primary);
        color: #fff;
        border: 1px solid var(--primary);
        cursor: pointer;
    }

    .customer-create .save-btn:hover {
        background: var(--primary-dark);
        border-color: var(--primary-dark);
    }

    .customer-create .cancel-btn {
        background: var(--surface);
        color: var(--text);
        border: 1px solid var(--border);
    }

    .customer-create .cancel-btn:hover {
        background: var(--surface-soft);
    }

    .customer-create .error-message {
        color: #dc2626;
        font-size: 11px;
        margin-top: 6px;
    }

    [data-theme="dark"] .customer-create .error-message {
        color: #fca5a5;
    }

    @media(max-width: 600px) {
        .customer-create .form-header,
        .customer-create .form-body {
            padding: 19px;
        }

        .customer-create .form-footer {
            padding: 17px 19px;
            align-items: stretch;
        }

        .customer-create .footer-note {
            width: 100%;
        }

        .customer-create .form-actions {
            width: 100%;
        }

        .customer-create .save-btn,
        .customer-create .cancel-btn {
            flex: 1;
        }
    }
</style>
@endpush

@section('content')

<div class="customer-create">

    {{-- BACK NAVIGATION --}}
    <a href="{{ route('customers.index') }}" class="back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Back to Customers
    </a>

    {{-- FORM CARD --}}
    <div class="card form-card">

        <div class="form-header">
            <div class="header-icon">
                <i class="fa-solid fa-user-plus"></i>
            </div>

            <div>
                <h4 class="form-title">Register New Customer</h4>
                <p class="form-subtitle">
                    Add a customer to your business directory.
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('customers.store') }}">
            @csrf

            <div class="form-body">

                @if($errors->any())
                    <div class="alert alert-danger mb-4">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        Please correct the errors below before saving.
                    </div>
                @endif

                <div class="section-heading">
                    <i class="fa-solid fa-address-card me-2"></i>
                    Customer Information
                </div>

                {{-- CUSTOMER NAME --}}
                <div class="form-group">
                    <label for="customer-name" class="form-label">
                        Customer Full Name
                        <span class="required">*</span>
                    </label>

                    <div class="input-wrapper">
                        <i class="fa-solid fa-user"></i>

                        <input
                            type="text"
                            id="customer-name"
                            name="name"
                            class="form-control"
                            value="{{ old('name') }}"
                            placeholder="Enter customer's full name"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >
                    </div>

                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <small class="field-hint">
                        Enter the customer's registered or preferred name.
                    </small>
                </div>

                {{-- PHONE NUMBER --}}
                <div class="form-group">
                    <label for="customer-phone" class="form-label">
                        Phone Number
                    </label>

                    <div class="input-wrapper">
                        <i class="fa-solid fa-phone"></i>

                        <input
                            type="tel"
                            id="customer-phone"
                            name="phone"
                            class="form-control"
                            value="{{ old('phone') }}"
                            placeholder="e.g. 07XXXXXXXX"
                            maxlength="255"
                            autocomplete="tel"
                        >
                    </div>

                    @error('phone')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <small class="field-hint">
                        Used for customer communication and account follow-ups.
                    </small>
                </div>

                {{-- EMAIL ADDRESS --}}
                <div class="form-group mb-0">
                    <label for="customer-email" class="form-label">
                        Email Address
                    </label>

                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope"></i>

                        <input
                            type="email"
                            id="customer-email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="customer@example.com"
                            maxlength="255"
                            autocomplete="email"
                        >
                    </div>

                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <small class="field-hint">
                        Optional. Enter a valid email address.
                    </small>
                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="form-footer">

                <div class="footer-note">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Fields marked with * are required.
                </div>

                <div class="form-actions">
                    <a href="{{ route('customers.index') }}" class="cancel-btn">
                        Cancel
                    </a>

                    <button type="submit" class="save-btn">
                        <i class="fa-solid fa-user-plus"></i>
                        Save Customer
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>

@endsection
