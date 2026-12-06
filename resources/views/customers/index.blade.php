
@extends('layouts.app')

@section('title', 'Customers')
@section('page-heading', 'Customer Management')

@push('styles')
<style>
    .customers-page {
        --customer-green: #15803d;
        --customer-dark: #14532d;
        --customer-muted: #64746a;
    }

    .customers-page .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 24px;
    }

    .customers-page .page-title {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -.7px;
        margin: 0 0 6px;
        color: var(--text);
    }

    .customers-page .page-subtitle {
        color: var(--muted);
        margin: 0;
        font-size: 13px;
    }

    .customers-page .add-customer-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 11px 18px;
        border-radius: 10px;
        background: var(--customer-green);
        color: #fff;
        font-weight: 700;
        border: 0;
        text-decoration: none;
        transition: .2s ease;
    }

    .customers-page .add-customer-btn:hover {
        background: var(--customer-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .customers-page .customer-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        min-height: 125px;
        padding: 22px;
        margin-bottom: 24px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: var(--shadow);
    }

    .customers-page .summary-label {
        color: var(--muted);
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .customers-page .summary-number {
        font-size: 30px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -1px;
        color: var(--text);
    }

    .customers-page .summary-description {
        color: var(--muted);
        font-size: 11px;
        margin-top: 9px;
    }

    .customers-page .summary-icon {
        width: 52px;
        height: 52px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: var(--primary-light);
        color: var(--primary);
        font-size: 22px;
        flex-shrink: 0;
    }

    .customers-page .customers-panel {
        padding: 0;
        overflow: hidden;
    }

    .customers-page .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 21px 22px;
        border-bottom: 1px solid var(--border);
    }

    .customers-page .panel-title {
        font-size: 15px;
        font-weight: 800;
        color: var(--text);
        margin: 0 0 4px;
    }

    .customers-page .panel-description {
        color: var(--muted);
        font-size: 11px;
        margin: 0;
    }

    .customers-page .customer-count {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 20px;
        background: var(--primary-light);
        color: var(--primary);
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .customers-page .search-area {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        padding: 19px 22px;
    }

    .customers-page .search-box {
        position: relative;
        flex: 1;
        min-width: 220px;
        max-width: 520px;
    }

    .customers-page .search-box i {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: var(--muted);
    }

    .customers-page .search-input {
        width: 100%;
        height: 43px;
        padding: 0 14px 0 40px;
        background: var(--surface-soft);
        color: var(--text);
        border: 1px solid var(--border);
        border-radius: 9px;
        outline: none;
    }

    .customers-page .search-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(21, 128, 61, .09);
    }

    .customers-page .search-btn,
    .customers-page .clear-btn {
        height: 43px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 16px;
        border-radius: 9px;
        font-weight: 700;
        font-size: 12px;
        text-decoration: none;
        cursor: pointer;
    }

    .customers-page .search-btn {
        color: #fff;
        background: var(--customer-dark);
        border: 1px solid var(--customer-dark);
    }

    .customers-page .search-btn:hover {
        background: var(--customer-green);
    }

    .customers-page .clear-btn {
        color: var(--text);
        background: var(--surface);
        border: 1px solid var(--border);
    }

    .customers-page .clear-btn:hover {
        background: var(--surface-soft);
        color: var(--text);
    }

    .customers-page .table-responsive {
        width: 100%;
        overflow-x: auto;
        border-top: 1px solid var(--border);
    }

    .customers-page .customers-table {
        width: 100%;
        min-width: 760px;
        margin: 0;
        border-collapse: collapse;
        color: var(--text);
    }

    .customers-page .customers-table thead th {
        padding: 15px 20px;
        background: var(--surface-soft);
        color: var(--muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .7px;
        white-space: nowrap;
        border-bottom: 1px solid var(--border);
        text-align: left;
    }

    .customers-page .customers-table tbody td {
        padding: 15px 20px;
        border-bottom: 1px solid var(--border);
        font-size: 12px;
        vertical-align: middle;
        text-align: left;
    }

    .customers-page .customers-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .customers-page .customers-table tbody tr:hover {
        background: var(--surface-soft);
    }

    .customers-page .row-number {
        color: var(--muted);
        font-weight: 700;
        width: 55px;
    }

    .customers-page .customer-name {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 190px;
    }

    .customers-page .customer-avatar {
        width: 36px;
        height: 36px;
        min-width: 36px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: var(--primary-light);
        color: var(--primary);
        font-weight: 800;
        font-size: 13px;
    }

    .customers-page .customer-name strong {
        font-size: 12px;
        font-weight: 800;
        color: var(--text);
    }

    .customers-page .customer-contact {
        color: var(--text);
        white-space: nowrap;
    }

    .customers-page .customer-email {
        color: var(--muted);
    }

    .customers-page .registered-date {
        white-space: nowrap;
        color: var(--muted);
    }

    .customers-page .empty-state {
        padding: 55px 20px !important;
        text-align: center !important;
    }

    .customers-page .empty-icon {
        width: 65px;
        height: 65px;
        display: grid;
        place-items: center;
        margin: 0 auto 17px;
        border-radius: 18px;
        background: var(--primary-light);
        color: var(--primary);
        font-size: 26px;
    }

    .customers-page .empty-state h5 {
        font-size: 16px;
        font-weight: 800;
        color: var(--text);
        margin-bottom: 7px;
    }

    .customers-page .empty-state p {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 18px;
    }

    .customers-page .pagination-area {
        padding: 17px 22px;
        border-top: 1px solid var(--border);
    }

    .customers-page .pagination-area nav {
        display: flex;
        justify-content: flex-end;
    }

    .customers-page .pagination-area p {
        color: var(--muted);
        font-size: 11px;
    }

    .customers-page .alert {
        margin-bottom: 20px;
    }

    @media(max-width: 600px) {
        .customers-page .page-title {
            font-size: 21px;
        }

        .customers-page .add-customer-btn {
            width: 100%;
        }

        .customers-page .search-box {
            max-width: none;
            flex-basis: 100%;
        }

        .customers-page .search-btn,
        .customers-page .clear-btn {
            flex: 1;
        }

        .customers-page .panel-header,
        .customers-page .search-area {
            padding-left: 15px;
            padding-right: 15px;
        }

        .customers-page .customer-summary {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')

<div class="customers-page">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            Please check the form for errors.
        </div>
    @endif

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div>
            <h3 class="page-title">Customers</h3>
            <p class="page-subtitle">
                Manage your business customers and their contact information.
            </p>
        </div>

        <a href="{{ route('customers.create') }}" class="add-customer-btn">
            <i class="fa-solid fa-user-plus"></i>
            Add Customer
        </a>
    </div>

    {{-- CUSTOMER SUMMARY --}}
    <div class="customer-summary">
        <div>
            <div class="summary-label">TOTAL REGISTERED CUSTOMERS</div>

            <div class="summary-number">
                {{ number_format($totalCustomers) }}
            </div>

            <div class="summary-description">
                Customers registered in your business
            </div>
        </div>

        <div class="summary-icon">
            <i class="fa-solid fa-users"></i>
        </div>
    </div>

    {{-- CUSTOMER DIRECTORY --}}
    <div class="card customers-panel">

        <div class="panel-header">
            <div>
                <h5 class="panel-title">Customer Directory</h5>

                <p class="panel-description">
                    Customer names, contact details and registration dates.
                </p>
            </div>

            <span class="customer-count">
                {{ number_format($customers->total()) }} Records
            </span>
        </div>

        {{-- SEARCH --}}
        <form method="GET"
              action="{{ route('customers.index') }}"
              class="search-area">

            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    class="search-input"
                    placeholder="Search customer name, phone number or email..."
                >
            </div>

            <button type="submit" class="search-btn">
                <i class="fa-solid fa-search"></i>
                Search
            </button>

            @if($search !== '')
                <a href="{{ route('customers.index') }}" class="clear-btn">
                    <i class="fa-solid fa-xmark"></i>
                    Clear
                </a>
            @endif
        </form>

        {{-- CUSTOMER TABLE --}}
        <div class="table-responsive">

            <table class="customers-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Customer Name</th>
                        <th>Phone Number</th>
                        <th>Email Address</th>
                        <th>Date Registered</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($customers as $customer)

                        @php
                            $customerInitials = collect(
                                preg_split('/\s+/', trim((string) $customer->name))
                            )
                            ->filter()
                            ->take(2)
                            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                            ->implode('');
                        @endphp

                        <tr>

                            {{-- NO. --}}
                            <td class="row-number">
                                {{ $customers->firstItem() + $loop->index }}
                            </td>

                            {{-- CUSTOMER NAME --}}
                            <td>
                                <div class="customer-name">

                                    <div class="customer-avatar">
                                        {{ $customerInitials ?: 'C' }}
                                    </div>

                                    <strong>
                                        {{ $customer->name ?: 'Unnamed Customer' }}
                                    </strong>

                                </div>
                            </td>

                            {{-- PHONE NUMBER --}}
                            <td class="customer-contact">
                                {{ filled($customer->phone) ? $customer->phone : '—' }}
                            </td>

                            {{-- EMAIL ADDRESS --}}
                            <td class="customer-contact customer-email">
                                {{ filled($customer->email) ? $customer->email : '—' }}
                            </td>

                            {{-- DATE REGISTERED --}}
                            <td class="registered-date">
                                @if($customer->created_at)
                                    {{ \Illuminate\Support\Carbon::parse($customer->created_at)->format('d M Y') }}
                                @else
                                    —
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="empty-state">

                                <div class="empty-icon">
                                    <i class="fa-solid fa-users"></i>
                                </div>

                                <h5>
                                    {{ $search !== ''
                                        ? 'No matching customers'
                                        : 'No customers registered yet' }}
                                </h5>

                                <p>
                                    {{ $search !== ''
                                        ? 'Try another search term or clear your search.'
                                        : 'Register your first customer to get started.' }}
                                </p>

                                @if($search !== '')

                                    <a href="{{ route('customers.index') }}"
                                       class="clear-btn">
                                        <i class="fa-solid fa-xmark"></i>
                                        Clear Search
                                    </a>

                                @else

                                    <a href="{{ route('customers.create') }}"
                                       class="add-customer-btn">
                                        <i class="fa-solid fa-user-plus"></i>
                                        Add First Customer
                                    </a>

                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($customers->hasPages())
            <div class="pagination-area">
                {{ $customers->appends(request()->query())->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
