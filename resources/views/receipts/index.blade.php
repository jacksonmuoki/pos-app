
@extends('layouts.app')

@section('title', 'Receipts')
@section('page-heading', 'Receipts Management')

@section('content')

@php
    $receipts = $receipts ?? collect();

    $filters = [
        'from' => request('from'),
        'to' => request('to'),
        'method' => request('method'),
        'search' => request('search'),
    ];

    $receiptCount = method_exists($receipts, 'total')
        ? $receipts->total()
        : $receipts->count();
@endphp

<style>
    .receipts-page {
        --r-bg: #f5f8f6;
        --r-card: #ffffff;
        --r-text: #17251d;
        --r-muted: #718078;
        --r-border: #e4ebe6;
        --r-soft: #eff7f1;
        --r-green: #16a34a;
        --r-green-dark: #166534;
        --r-green-light: #dcfce7;
        --r-danger: #dc2626;
        --r-shadow: 0 3px 14px rgba(15, 23, 42, .035);

        color: var(--r-text);
        width: 100%;
    }

    [data-theme="dark"] .receipts-page,
    .dark .receipts-page {
        --r-bg: #101a14;
        --r-card: #17231b;
        --r-text: #e5eee8;
        --r-muted: #9aaba0;
        --r-border: #2a3a30;
        --r-soft: #1d3325;
        --r-green: #4ade80;
        --r-green-dark: #22c55e;
        --r-green-light: #173d27;
        --r-danger: #f87171;
        --r-shadow: 0 3px 14px rgba(0, 0, 0, .12);
    }

    .receipts-page *,
    .receipts-page *::before,
    .receipts-page *::after {
        box-sizing: border-box;
    }

    /* HEADER */

    .receipts-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 20px;
    }

    .receipts-heading h2 {
        margin: 0;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.5px;
        color: var(--r-text);
    }

    .receipts-heading p {
        margin: 5px 0 0;
        color: var(--r-muted);
        font-size: 12px;
    }

    .receipts-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--r-soft);
        color: var(--r-green);
        border: 1px solid var(--r-border);
        padding: 9px 14px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .receipts-count svg {
        width: 16px;
        height: 16px;
    }

    /* MAIN CARD */

    .receipts-card {
        background: var(--r-card);
        border: 1px solid var(--r-border);
        border-radius: 15px;
        overflow: visible;
        box-shadow: var(--r-shadow);
    }

    /* FILTER SECTION */

    .receipts-filters {
        padding: 19px;
        border-bottom: 1px solid var(--r-border);
        background: var(--r-card);
        border-radius: 15px 15px 0 0;
        position: relative;
        z-index: 5;
    }

    .receipts-filter-heading {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 15px;
        color: var(--r-text);
    }

    .receipts-filter-heading svg {
        width: 16px;
        height: 16px;
        color: var(--r-green);
    }

    .receipts-filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(120px, 1fr)) auto auto;
        gap: 11px;
        align-items: end;
    }

    .receipts-field {
        min-width: 0;
    }

    .receipts-field label {
        display: block;
        margin-bottom: 7px;
        font-size: 10px;
        font-weight: 800;
        color: var(--r-muted);
        letter-spacing: .5px;
    }

    .receipts-field input,
    .receipts-field select {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        border: 1px solid var(--r-border);
        border-radius: 9px;
        background: var(--r-bg);
        color: var(--r-text);
        font-size: 12px;
        outline: none;
        transition: .2s ease;
    }

    .receipts-field input:focus,
    .receipts-field select:focus {
        border-color: var(--r-green);
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .10);
    }

    .receipts-field input::placeholder {
        color: var(--r-muted);
        opacity: .8;
    }

    /* BUTTONS */

    .receipt-btn {
        height: 42px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 0 16px;
        border-radius: 9px;
        border: 1px solid transparent;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s ease;
    }

    .receipt-btn svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .receipt-btn-primary {
        background: var(--r-green);
        color: #fff;
    }

    .receipt-btn-primary:hover {
        background: var(--r-green-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .receipt-btn-light {
        background: var(--r-soft);
        color: var(--r-text);
        border-color: var(--r-border);
    }

    .receipt-btn-light:hover {
        border-color: var(--r-green);
        color: var(--r-green);
    }

    /* CUSTOM GREEN DROPDOWN */

    .receipt-custom-select {
        position: relative;
        width: 100%;
    }

    .receipt-select-native {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        padding: 0 !important;
        margin: -1px !important;
        overflow: hidden !important;
        clip: rect(0, 0, 0, 0) !important;
        white-space: nowrap !important;
        border: 0 !important;
    }

    .receipt-select-trigger {
        width: 100%;
        height: 42px;
        padding: 0 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border: 1px solid var(--r-border);
        border-radius: 9px;
        background: var(--r-bg);
        color: var(--r-text);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-align: left;
        transition: .2s ease;
    }

    .receipt-select-trigger:hover,
    .receipt-custom-select.open .receipt-select-trigger {
        border-color: var(--r-green);
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .08);
    }

    .receipt-select-trigger svg {
        width: 15px;
        height: 15px;
        color: var(--r-muted);
        transition: transform .2s ease;
        flex-shrink: 0;
    }

    .receipt-custom-select.open .receipt-select-trigger svg {
        transform: rotate(180deg);
        color: var(--r-green);
    }

    .receipt-select-menu {
        position: absolute;
        z-index: 100;
        top: calc(100% + 7px);
        left: 0;
        right: 0;
        padding: 5px;
        background: var(--r-card);
        border: 1px solid var(--r-border);
        border-radius: 11px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
        opacity: 0;
        visibility: hidden;
        transform: translateY(-7px);
        transition: opacity .18s ease, transform .18s ease,
                    visibility .18s ease;
    }

    .receipt-custom-select.open .receipt-select-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .receipt-select-option {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 11px;
        border: none;
        border-radius: 7px;
        background: transparent;
        color: var(--r-text);
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .15s ease;
    }

    .receipt-select-option:hover,
    .receipt-select-option:focus {
        background: var(--r-soft);
        color: var(--r-green);
        outline: none;
    }

    .receipt-select-option.selected {
        background: var(--r-green-light);
        color: var(--r-green-dark);
        font-weight: 800;
    }

    [data-theme="dark"] .receipt-select-option.selected,
    .dark .receipt-select-option.selected {
        color: var(--r-green);
    }

    .receipt-select-option svg {
        width: 15px;
        height: 15px;
        opacity: 0;
        color: var(--r-green);
    }

    .receipt-select-option.selected svg {
        opacity: 1;
    }

    /* TABLE */

    .receipts-table-wrap {
        width: 100%;
        overflow-x: auto;
        border-radius: 0;
    }

    .receipts-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
    }

    .receipts-table th {
        padding: 14px 17px;
        text-align: left;
        background: var(--r-bg);
        color: var(--r-muted);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .55px;
        border-bottom: 1px solid var(--r-border);
        white-space: nowrap;
    }

    .receipts-table td {
        padding: 15px 17px;
        border-bottom: 1px solid var(--r-border);
        color: var(--r-text);
        font-size: 12px;
        vertical-align: middle;
    }

    .receipts-table tbody tr {
        transition: background .15s ease;
    }

    .receipts-table tbody tr:last-child td {
        border-bottom: none;
    }

    .receipts-table tbody tr:hover {
        background: var(--r-bg);
    }

    .receipt-number {
        display: inline-flex;
        align-items: center;
        color: var(--r-green);
        font-weight: 800;
        white-space: nowrap;
    }

    .receipt-customer {
        font-weight: 750;
        color: var(--r-text);
    }

    .receipt-subtext {
        display: block;
        margin-top: 4px;
        color: var(--r-muted);
        font-size: 10px;
    }

    .receipt-total {
        font-size: 13px;
        font-weight: 850;
        white-space: nowrap;
    }

    /* ACTIONS */

    .receipt-actions {
        display: flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
    }

    .receipt-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 7px;
        background: var(--r-soft);
        color: var(--r-green);
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        border: 1px solid var(--r-border);
        transition: .2s ease;
    }

    .receipt-action svg {
        width: 13px;
        height: 13px;
    }

    .receipt-action:hover {
        border-color: var(--r-green);
        background: var(--r-green-light);
        color: var(--r-green-dark);
    }

    [data-theme="dark"] .receipt-action:hover,
    .dark .receipt-action:hover {
        color: var(--r-green);
    }

    /* EMPTY STATE */

    .receipts-empty {
        padding: 60px 20px !important;
        text-align: center;
    }

    .receipts-empty-icon {
        width: 52px;
        height: 52px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 13px;
        border-radius: 14px;
        background: var(--r-soft);
        color: var(--r-green);
    }

    .receipts-empty-icon svg {
        width: 25px;
        height: 25px;
    }

    .receipts-empty strong {
        display: block;
        font-size: 14px;
        margin-bottom: 6px;
        color: var(--r-text);
    }

    .receipts-empty span {
        color: var(--r-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    /* FOOTER */

    .receipts-footer {
        padding: 15px 18px;
        border-top: 1px solid var(--r-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        background: var(--r-card);
        border-radius: 0 0 15px 15px;
    }

    .receipts-footer-note {
        color: var(--r-muted);
        font-size: 11px;
    }

    .receipts-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .receipts-pagination svg {
        width: 16px;
        height: 16px;
    }

    .receipts-pagination nav > div {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* ACCESSIBILITY */

    .receipts-page button:focus-visible,
    .receipts-page a:focus-visible,
    .receipts-page input:focus-visible {
        outline: 2px solid var(--r-green);
        outline-offset: 3px;
    }

    /* RESPONSIVE */

    @media (max-width: 1100px) {
        .receipts-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .receipts-header {
            align-items: flex-start;
        }

        .receipts-heading h2 {
            font-size: 19px;
        }

        .receipts-filters {
            padding: 14px;
        }

        .receipts-filter-grid {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .receipts-field-search {
            grid-column: 1 / -1;
        }

        .receipts-filter-grid .receipt-btn {
            width: 100%;
            padding: 0 10px;
        }

        .receipts-footer {
            align-items: flex-start;
        }

        .receipts-pagination {
            width: 100%;
        }

        .receipts-pagination nav {
            justify-content: flex-start;
        }
    }
</style>

<div class="receipts-page">

    {{-- PAGE HEADER --}}

    <div class="receipts-header">

        <div class="receipts-heading">
            <h2>Receipts</h2>
            <p>View, search and download completed sale receipts.</p>
        </div>

        <div class="receipts-count">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <path d="M7 3h10l3 3v15H4V3h3z"/>
                <path d="M8 3v5h8V3M8 13h8M8 17h5"/>
            </svg>

            {{ number_format($receiptCount) }} Receipts
        </div>

    </div>

    {{-- MAIN RECEIPTS CARD --}}

    <div class="receipts-card">

        {{-- FILTERS --}}

        <form method="GET"
              action="{{ route('receipts.index') }}"
              class="receipts-filters">

            <div class="receipts-filter-heading">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="M4 5h16M7 12h10m-7 7h4"/>
                </svg>

                Filter Receipts

            </div>

            <div class="receipts-filter-grid">

                {{-- FROM DATE --}}

                <div class="receipts-field">

                    <label for="receipt-from">FROM DATE</label>

                    <input
                        type="date"
                        id="receipt-from"
                        name="from"
                        value="{{ $filters['from'] }}"
                    >

                </div>

                {{-- TO DATE --}}

                <div class="receipts-field">

                    <label for="receipt-to">TO DATE</label>

                    <input
                        type="date"
                        id="receipt-to"
                        name="to"
                        value="{{ $filters['to'] }}"
                    >

                </div>

                {{-- PAYMENT METHOD CUSTOM DROPDOWN --}}

                <div class="receipts-field">

                    <label for="receipt-method">PAYMENT METHOD</label>

                    <div class="receipt-custom-select"
                         id="receipt-method-dropdown">

                        <select
                            id="receipt-method"
                            name="method"
                            class="receipt-select-native"
                            tabindex="-1"
                            aria-hidden="true"
                        >

                            <option value=""
                                @selected($filters['method'] === '')>
                                All methods
                            </option>

                            <option value="cash"
                                @selected($filters['method'] === 'cash')>
                                Cash
                            </option>

                            <option value="mpesa"
                                @selected($filters['method'] === 'mpesa')>
                                M-Pesa
                            </option>

                        </select>

                        <button
                            type="button"
                            class="receipt-select-trigger"
                            aria-haspopup="listbox"
                            aria-expanded="false"
                            aria-controls="receipt-method-menu"
                        >

                            <span class="receipt-select-value">
                                All methods
                            </span>

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>

                        </button>

                        <div
                            class="receipt-select-menu"
                            id="receipt-method-menu"
                            role="listbox"
                            aria-label="Payment method"
                        >

                            <button type="button"
                                    class="receipt-select-option"
                                    role="option"
                                    data-value="">
                                <span>All methods</span>
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="3">
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>
                            </button>

                            <button type="button"
                                    class="receipt-select-option"
                                    role="option"
                                    data-value="cash">
                                <span>Cash</span>
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="3">
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>
                            </button>

                            <button type="button"
                                    class="receipt-select-option"
                                    role="option"
                                    data-value="mpesa">
                                <span>M-Pesa</span>
                                <svg viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="3">
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>
                            </button>

                        </div>

                    </div>

                </div>

                {{-- SEARCH --}}

                <div class="receipts-field receipts-field-search">

                    <label for="receipt-search">SEARCH RECEIPTS</label>

                    <input
                        type="text"
                        id="receipt-search"
                        name="search"
                        value="{{ $filters['search'] }}"
                        placeholder="Receipt no., customer, phone..."
                    >

                </div>

                {{-- FILTER BUTTON --}}

                <button type="submit"
                        class="receipt-btn receipt-btn-primary">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>
                    </svg>

                    Filter

                </button>

                {{-- CLEAR BUTTON --}}

                <a href="{{ route('receipts.index') }}"
                   class="receipt-btn receipt-btn-light">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14"/>
                    </svg>

                    Reset

                </a>

            </div>

        </form>

        {{-- RECEIPTS TABLE --}}

        <div class="receipts-table-wrap">

            <table class="receipts-table">

                <thead>
                    <tr>
                        <th>Receipt Number</th>
                        <th>Date & Time</th>
                        <th>Customer</th>
                        <th>Cashier</th>
                        <th>Total Amount</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($receipts as $r)

                        <tr>

                            {{-- RECEIPT NUMBER --}}

                            <td>
                                <span class="receipt-number">
                                    {{ $r->receipt_no }}
                                </span>
                            </td>

                            {{-- DATE --}}

                            <td>

                                <strong>
                                    {{ $r->created_at?->format('d M Y') ?? '-' }}
                                </strong>

                                <span class="receipt-subtext">
                                    {{ $r->created_at?->format('H:i') ?? '' }}
                                </span>

                            </td>

                            {{-- CUSTOMER --}}

                            <td>

                                <span class="receipt-customer">
                                    {{ $r->customer->name ?? 'Walk-in Customer' }}
                                </span>

                                @if(!empty($r->customer?->phone))

                                    <span class="receipt-subtext">
                                        {{ $r->customer->phone }}
                                    </span>

                                @endif

                            </td>

                            {{-- CASHIER --}}

                            <td>
                                {{ $r->user->name ?? '-' }}
                            </td>

                            {{-- TOTAL --}}

                            <td>

                                <span class="receipt-total">
                                    {{ number_format((float) $r->total, 2) }}
                                </span>

                            </td>

                            {{-- ACTIONS --}}

                            <td>

                                <div class="receipt-actions">

                                    <a
                                        href="{{ route('receipts.show', $r) }}"
                                        class="receipt-action"
                                    >

                                        <svg viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>

                                        View

                                    </a>

                                    <a
                                        href="{{ route('receipts.download', $r) }}"
                                        class="receipt-action"
                                    >

                                        <svg viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <path d="m7 10 5 5 5-5M12 15V3"/>
                                        </svg>

                                        Download

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="receipts-empty">

                                <div class="receipts-empty-icon">

                                    <svg viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="1.7">
                                        <path d="M7 3h10l3 3v15H4V3h3z"/>
                                        <path d="M8 3v5h8V3M8 13h8M8 17h5"/>
                                    </svg>

                                </div>

                                <strong>No receipts found</strong>

                                <span>
                                    No receipts match your current filters.
                                    Try changing your search or date range.
                                </span>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER AND PAGINATION --}}

        <div class="receipts-footer">

            <div class="receipts-footer-note">

                Showing

                <strong>
                    {{ $receipts->count() }}
                </strong>

                {{ $receipts->count() === 1 ? 'receipt' : 'receipts' }}

                on this page

                @if(method_exists($receipts, 'total'))

                    of {{ number_format($receipts->total()) }} total

                @endif

            </div>

            @if(method_exists($receipts, 'links'))

                <div class="receipts-pagination">

                    {{ $receipts->withQueryString()->links() }}

                </div>

            @endif

        </div>

    </div>

</div>

{{-- CUSTOM DROPDOWN JAVASCRIPT --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const dropdown = document.getElementById(
        'receipt-method-dropdown'
    );

    if (!dropdown) return;

    const nativeSelect = dropdown.querySelector(
        '.receipt-select-native'
    );

    const trigger = dropdown.querySelector(
        '.receipt-select-trigger'
    );

    const selectedText = dropdown.querySelector(
        '.receipt-select-value'
    );

    const menu = dropdown.querySelector(
        '.receipt-select-menu'
    );

    const options = Array.from(
        dropdown.querySelectorAll('.receipt-select-option')
    );

    function updateSelection(value) {

        const option = options.find(function (item) {
            return item.dataset.value === value;
        });

        if (!option) return;

        nativeSelect.value = value;

        selectedText.textContent =
            option.querySelector('span').textContent;

        options.forEach(function (item) {

            const selected = item.dataset.value === value;

            item.classList.toggle('selected', selected);

            item.setAttribute(
                'aria-selected',
                selected ? 'true' : 'false'
            );

        });
    }

    function openDropdown() {

        dropdown.classList.add('open');

        trigger.setAttribute('aria-expanded', 'true');

        const selected = options.find(function (item) {
            return item.dataset.value === nativeSelect.value;
        });

        if (selected) selected.focus();
    }

    function closeDropdown(returnFocus = false) {

        dropdown.classList.remove('open');

        trigger.setAttribute('aria-expanded', 'false');

        if (returnFocus) trigger.focus();
    }

    function toggleDropdown() {

        if (dropdown.classList.contains('open')) {
            closeDropdown();
        } else {
            openDropdown();
        }

    }

    trigger.addEventListener('click', toggleDropdown);

    options.forEach(function (option, index) {

        option.addEventListener('click', function () {

            updateSelection(option.dataset.value);

            closeDropdown(true);

            nativeSelect.dispatchEvent(
                new Event('change', { bubbles: true })
            );

        });

        option.addEventListener('keydown', function (event) {

            if (event.key === 'ArrowDown') {

                event.preventDefault();

                options[(index + 1) % options.length].focus();

            }

            if (event.key === 'ArrowUp') {

                event.preventDefault();

                options[
                    (index - 1 + options.length) % options.length
                ].focus();

            }

            if (event.key === 'Enter' || event.key === ' ') {

                event.preventDefault();

                option.click();

            }

            if (event.key === 'Escape') {

                event.preventDefault();

                closeDropdown(true);

            }

        });

    });

    trigger.addEventListener('keydown', function (event) {

        if (event.key === 'ArrowDown' || event.key === 'Enter') {

            event.preventDefault();

            openDropdown();

        }

        if (event.key === 'Escape') {
            closeDropdown(true);
        }

    });

    document.addEventListener('click', function (event) {

        if (!dropdown.contains(event.target)) {
            closeDropdown();
        }

    });

    nativeSelect.addEventListener('change', function () {
        updateSelection(nativeSelect.value);
    });

    // Restore the selected Laravel filter value.

    updateSelection(nativeSelect.value);

});
</script>

@endsection
