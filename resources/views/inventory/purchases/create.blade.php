```blade
@extends('layouts.app')

@section('title', 'New Purchase')
@section('page-heading', 'New Purchase')

@section('content')

@php
    $suppliers = $suppliers ?? collect();
    $products = $products ?? collect();

    $oldItems = old('items', [
        ['product_id' => '', 'quantity' => '', 'unit_cost' => '']
    ]);
@endphp

<style>
    .purchase-create {
        --pc-bg: #f8faf8;
        --pc-card: #ffffff;
        --pc-text: #17251d;
        --pc-muted: #718078;
        --pc-border: #dfe7e1;
        --pc-border-strong: #cbd7ce;
        --pc-soft: #f0f6f1;
        --pc-green: #15803d;
        --pc-green-dark: #166534;
        --pc-danger: #dc2626;

        width: calc(100% + 16px);
        margin: 0 0 0 -8px !important;
        padding: 0 !important;
        max-width: none;
        min-width: 0;
        color: var(--pc-text);
    }

    [data-theme="dark"] .purchase-create,
    .dark .purchase-create {
        --pc-bg: #111a14;
        --pc-card: #17231b;
        --pc-text: #e5eee8;
        --pc-muted: #9aaba0;
        --pc-border: #2b3b30;
        --pc-border-strong: #405346;
        --pc-soft: #1c3023;
        --pc-green: #4ade80;
        --pc-green-dark: #22c55e;
    }

    .purchase-create *,
    .purchase-create *::before,
    .purchase-create *::after {
        box-sizing: border-box;
    }

    .purchase-create .pc-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .purchase-create .pc-title {
        margin: 0;
        color: var(--pc-text);
        font-size: 21px;
        font-weight: 750;
        letter-spacing: -.4px;
    }

    .purchase-create .pc-subtitle {
        margin: 4px 0 0;
        color: var(--pc-muted);
        font-size: 12px;
    }

    .purchase-create .pc-card {
        width: 100%;
        background: var(--pc-card);
        border: 1px solid var(--pc-border);
        border-radius: 8px;
        overflow: visible;
        margin-bottom: 15px;
    }

    .purchase-create .pc-card-header {
        min-height: 53px;
        padding: 13px 17px;
        border-bottom: 1px solid var(--pc-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .purchase-create .pc-card-header h3 {
        margin: 0;
        color: var(--pc-text);
        font-size: 14px;
        font-weight: 700;
    }

    .purchase-create .pc-card-body {
        padding: 17px;
    }

    .purchase-create .pc-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .purchase-create .pc-field {
        position: relative;
        min-width: 0;
        z-index: 1;
    }

    .purchase-create .pc-field.is-dropdown-open {
        z-index: 1000;
    }

    .purchase-create .pc-field.full {
        grid-column: 1 / -1;
    }

    .purchase-create label {
        display: block;
        margin-bottom: 6px;
        color: var(--pc-text);
        font-size: 12px;
        font-weight: 650;
    }

    .purchase-create .pc-required {
        color: #dc2626;
    }

    .purchase-create input,
    .purchase-create select,
    .purchase-create textarea {
        width: 100%;
        min-height: 40px;
        padding: 9px 11px;
        border: 1px solid var(--pc-border-strong);
        border-radius: 6px;
        background: var(--pc-card);
        color: var(--pc-text);
        font-family: inherit;
        font-size: 12px;
        outline: none;
        box-shadow: none;
        transition: border-color .18s, background .18s;
    }

    .purchase-create input:hover,
    .purchase-create select:hover,
    .purchase-create textarea:hover {
        border-color: var(--pc-border-strong);
        box-shadow: none;
    }

    .purchase-create input:focus,
    .purchase-create select:focus,
    .purchase-create textarea:focus {
        border: 1px solid var(--pc-green);
        outline: none;
        box-shadow: none;
    }

    .purchase-create textarea {
        min-height: 78px;
        resize: vertical;
    }

    .purchase-create input::placeholder,
    .purchase-create textarea::placeholder {
        color: var(--pc-muted);
        opacity: .8;
    }

    .purchase-create .pc-hint {
        display: block;
        margin-top: 5px;
        color: var(--pc-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    /* Custom dropdown */

    .purchase-create .pc-native-select {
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

    .purchase-create .pc-custom-select {
        position: relative;
        width: 100%;
        z-index: 1;
    }

    .purchase-create .pc-custom-select.is-open {
        z-index: 1001;
    }

    .purchase-create .pc-select-trigger {
        width: 100%;
        min-height: 40px;
        padding: 9px 34px 9px 11px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border: 1px solid var(--pc-border-strong);
        border-radius: 6px;
        background: var(--pc-card);
        color: var(--pc-text);
        font-family: inherit;
        font-size: 12px;
        text-align: left;
        cursor: pointer;
        position: relative;
        transition: border-color .18s, background .18s;
    }

    .purchase-create .pc-select-trigger:hover {
        border-color: var(--pc-border-strong);
        background: var(--pc-card);
    }

    .purchase-create .pc-custom-select.is-open .pc-select-trigger,
    .purchase-create .pc-select-trigger:focus {
        border: 1px solid var(--pc-green);
        outline: none;
        box-shadow: none;
    }

    .purchase-create .pc-select-trigger .pc-select-value {
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .purchase-create .pc-select-trigger.is-placeholder .pc-select-value {
        color: var(--pc-muted);
    }

    .purchase-create .pc-select-chevron {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--pc-muted);
        font-size: 11px;
        transition: transform .18s;
        pointer-events: none;
    }

    .purchase-create .pc-custom-select.is-open .pc-select-chevron {
        transform: translateY(-50%) rotate(180deg);
    }

    .purchase-create .pc-select-menu {
        display: none;
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        right: 0;
        z-index: 1002;
        max-height: 230px;
        overflow-y: auto;
        padding: 5px;
        background: var(--pc-card);
        border: 1px solid var(--pc-border);
        border-radius: 7px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, .12);
    }

    .purchase-create .pc-custom-select.is-open .pc-select-menu {
        display: block;
    }

    .purchase-create .pc-select-option {
        width: 100%;
        min-height: 34px;
        padding: 8px 10px;
        display: flex;
        align-items: center;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: var(--pc-text);
        font-family: inherit;
        font-size: 12px;
        text-align: left;
        cursor: pointer;
        transition: background .15s, color .15s;
    }

    .purchase-create .pc-select-option:hover,
    .purchase-create .pc-select-option.is-highlighted {
        background: var(--pc-soft);
        color: var(--pc-green);
    }

    .purchase-create .pc-select-option.is-selected {
        background: var(--pc-soft);
        color: var(--pc-green);
        font-weight: 700;
    }

    .purchase-create .pc-select-empty {
        padding: 10px;
        color: var(--pc-muted);
        font-size: 12px;
        text-align: center;
    }

    /* Purchase items table */

    .purchase-create .pc-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .purchase-create table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .purchase-create thead {
        background: var(--pc-bg);
    }

    .purchase-create th {
        padding: 11px 13px;
        text-align: left;
        color: var(--pc-muted);
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .45px;
        border-bottom: 1px solid var(--pc-border);
        white-space: nowrap;
    }

    .purchase-create td {
        padding: 10px 13px;
        border-bottom: 1px solid var(--pc-border);
        vertical-align: middle;
    }

    .purchase-create tbody tr {
        transition: background .15s;
    }

    .purchase-create tbody tr:hover {
        background: var(--pc-bg);
    }

    .purchase-create tbody tr:last-child td {
        border-bottom: 0;
    }

    .purchase-create .pc-row-number {
        width: 45px;
        color: var(--pc-muted);
        font-size: 12px;
        font-weight: 700;
    }

    .purchase-create td input,
    .purchase-create td select,
    .purchase-create td .pc-select-trigger {
        min-height: 37px;
    }

    .purchase-create .pc-remove {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--pc-border);
        border-radius: 6px;
        background: transparent;
        color: #dc2626;
        cursor: pointer;
        font-size: 18px;
        transition: background .18s, border-color .18s;
    }

    .purchase-create .pc-remove:hover {
        background: #fef2f2;
        border-color: #fecaca;
    }

    .purchase-create .pc-add {
        min-height: 34px;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border: 1px solid var(--pc-border);
        border-radius: 6px;
        background: var(--pc-card);
        color: var(--pc-green);
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: background .18s, border-color .18s;
    }

    .purchase-create .pc-add:hover {
        background: var(--pc-soft);
        border-color: var(--pc-green);
    }

    .purchase-create .pc-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 17px;
        border-top: 1px solid var(--pc-border);
        flex-wrap: wrap;
    }

    .purchase-create .pc-btn {
        min-height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 15px;
        border-radius: 6px;
        border: 1px solid transparent;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background .18s, border-color .18s;
    }

    .purchase-create .pc-btn-primary {
        background: var(--pc-green);
        color: #fff;
    }

    .purchase-create .pc-btn-primary:hover {
        background: var(--pc-green-dark);
    }

    .purchase-create .pc-btn-secondary {
        background: var(--pc-card);
        color: var(--pc-text);
        border-color: var(--pc-border);
    }

    .purchase-create .pc-btn-secondary:hover {
        background: var(--pc-bg);
    }

    .purchase-create .pc-error {
        padding: 12px 14px;
        margin-bottom: 15px;
        border: 1px solid #fecaca;
        border-radius: 7px;
        background: #fef2f2;
        color: #991b1b;
        font-size: 12px;
    }

    .purchase-create .pc-error ul {
        margin: 6px 0 0;
        padding-left: 19px;
    }

    .purchase-create .pc-empty {
        padding: 20px;
        text-align: center;
        color: var(--pc-muted);
        font-size: 12px;
    }

    @media(max-width: 650px) {
        .purchase-create {
            width: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }

        .purchase-create .pc-grid {
            grid-template-columns: 1fr;
        }

        .purchase-create .pc-field.full {
            grid-column: auto;
        }

        .purchase-create .pc-card-body {
            padding: 14px;
        }

        .purchase-create .pc-header {
            align-items: flex-start;
        }

        .purchase-create .pc-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .purchase-create .pc-actions .pc-btn {
            width: 100%;
        }

        .purchase-create .pc-card-header {
            padding: 12px 14px;
        }
    }
</style>

<div class="purchase-create">

    <div class="pc-header">
        <div>
            <h2 class="pc-title">New Purchase</h2>
        </div>
    </div>

    @if($errors->any())
        <div class="pc-error">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('purchases.store') }}" id="purchaseForm">
        @csrf

        {{-- Purchase information --}}
        <div class="pc-card">
            <div class="pc-card-header">
                <h3>Purchase Information</h3>
            </div>

            <div class="pc-card-body">
                <div class="pc-grid">

                    <div class="pc-field">
                        <label for="supplier_id">
                            Supplier <span class="pc-required">*</span>
                        </label>

                        <select name="supplier_id" id="supplier_id" required>
                            <option value="">Select supplier</option>
                            @foreach($suppliers as $s)
                                <option value="{{ $s->id }}"
                                    @selected(old('supplier_id') == $s->id)>
                                    {{ $s->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="pc-field">
                        <label for="purchase_date">
                            Purchase Date <span class="pc-required">*</span>
                        </label>

                        <input
                            type="date"
                            name="purchase_date"
                            id="purchase_date"
                            value="{{ old('purchase_date', now()->toDateString()) }}"
                            required
                        >
                    </div>

                    <div class="pc-field full">
                        <label for="notes">Notes</label>

                        <textarea
                            name="notes"
                            id="notes"
                            placeholder="Optional purchase notes..."
                        >{{ old('notes') }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        {{-- Purchase items --}}
        <div class="pc-card">
            <div class="pc-card-header">
                <div>
                    <h3>Purchase Items</h3>
                    <span class="pc-hint">Add each product, quantity and unit cost.</span>
                </div>

                <button type="button" class="pc-add" id="addRow">
                    <span>＋</span> Add Product
                </button>
            </div>

            <div class="pc-table-wrap">
                <table id="purchaseRows">
                    <thead>
                        <tr>
                            <th style="width:45px">#</th>
                            <th>Product</th>
                            <th style="width:150px">Quantity</th>
                            <th style="width:180px">Unit Cost</th>
                            <th style="width:65px">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($oldItems as $index => $item)
                            <tr>
                                <td class="pc-row-number">{{ $loop->iteration }}</td>

                                <td>
                                    <select
                                        name="items[{{ $index }}][product_id]"
                                        class="pc-product-select"
                                        required
                                    >
                                        <option value="">Select product</option>

                                        @foreach($products as $p)
                                            <option
                                                value="{{ $p->id }}"
                                                @selected(($item['product_id'] ?? '') == $p->id)
                                            >
                                                {{ $p->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input
                                        type="number"
                                        name="items[{{ $index }}][quantity]"
                                        min="1"
                                        step="1"
                                        value="{{ $item['quantity'] ?? '' }}"
                                        placeholder="Quantity"
                                        required
                                    >
                                </td>

                                <td>
                                    <input
                                        type="number"
                                        name="items[{{ $index }}][unit_cost]"
                                        min="0"
                                        step="0.01"
                                        value="{{ $item['unit_cost'] ?? '' }}"
                                        placeholder="0.00"
                                        required
                                    >
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="pc-remove"
                                        title="Remove row"
                                        aria-label="Remove row"
                                        onclick="removePurchaseRow(this)"
                                    >×</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pc-actions">
                <span class="pc-hint">
                    Make sure the quantities and unit costs are correct before receiving.
                </span>

                <button type="submit" class="pc-btn pc-btn-primary">
                    Receive Purchase
                </button>
            </div>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const addButton = document.getElementById('addRow');
    const tbody = document.querySelector('#purchaseRows tbody');

    let nextIndex = {{ count($oldItems) }};

    function updateRowNumbers() {
        tbody.querySelectorAll('tr').forEach((row, index) => {
            row.querySelector('.pc-row-number').textContent = index + 1;
        });
    }

    function closeDropdown(customSelect) {
        if (!customSelect) return;

        customSelect.classList.remove('is-open');

        const field = customSelect.closest('.pc-field');
        if (field) field.classList.remove('is-dropdown-open');

        const trigger = customSelect.querySelector('.pc-select-trigger');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
    }

    function closeAllDropdowns(except = null) {
        document.querySelectorAll('.purchase-create .pc-custom-select.is-open')
            .forEach(function (dropdown) {
                if (dropdown !== except) {
                    closeDropdown(dropdown);
                }
            });
    }

    function refreshDropdown(customSelect) {
        const nativeSelect = customSelect.previousElementSibling;
        const trigger = customSelect.querySelector('.pc-select-trigger');
        const valueElement = trigger.querySelector('.pc-select-value');
        const menu = customSelect.querySelector('.pc-select-menu');

        const selectedOption = nativeSelect.options[nativeSelect.selectedIndex];

        valueElement.textContent = selectedOption ? selectedOption.textContent.trim() : '';

        trigger.classList.toggle(
            'is-placeholder',
            !nativeSelect.value
        );

        menu.innerHTML = '';

        Array.from(nativeSelect.options).forEach(function (option, index) {
            if (index === 0 && option.value === '') return;

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'pc-select-option';
            button.textContent = option.textContent.trim();
            button.setAttribute('role', 'option');
            button.setAttribute('aria-selected', option.selected ? 'true' : 'false');

            if (option.selected) {
                button.classList.add('is-selected');
            }

            button.addEventListener('click', function () {
                nativeSelect.selectedIndex = index;
                nativeSelect.dispatchEvent(new Event('change', { bubbles: true }));

                refreshDropdown(customSelect);
                closeDropdown(customSelect);
                trigger.focus();
            });

            menu.appendChild(button);
        });

        if (!menu.children.length) {
            const empty = document.createElement('div');
            empty.className = 'pc-select-empty';
            empty.textContent = 'No options available';
            menu.appendChild(empty);
        }
    }

    function initialiseDropdown(nativeSelect) {
        if (nativeSelect.dataset.customised === 'true') return;

        nativeSelect.dataset.customised = 'true';
        nativeSelect.classList.add('pc-native-select');

        const customSelect = document.createElement('div');
        customSelect.className = 'pc-custom-select';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'pc-select-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const value = document.createElement('span');
        value.className = 'pc-select-value';

        const chevron = document.createElement('span');
        chevron.className = 'pc-select-chevron';
        chevron.textContent = '▼';

        trigger.appendChild(value);
        trigger.appendChild(chevron);

        const menu = document.createElement('div');
        menu.className = 'pc-select-menu';
        menu.setAttribute('role', 'listbox');

        customSelect.appendChild(trigger);
        customSelect.appendChild(menu);

        nativeSelect.insertAdjacentElement('afterend', customSelect);

        trigger.addEventListener('click', function () {
            const isOpen = customSelect.classList.contains('is-open');

            closeAllDropdowns(customSelect);

            if (isOpen) {
                closeDropdown(customSelect);
                return;
            }

            customSelect.classList.add('is-open');

            const field = customSelect.closest('.pc-field');
            if (field) field.classList.add('is-dropdown-open');

            trigger.setAttribute('aria-expanded', 'true');
            refreshDropdown(customSelect);
        });

        trigger.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDropdown(customSelect);
                trigger.focus();
            }

            if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();

                if (!customSelect.classList.contains('is-open')) {
                    trigger.click();
                }

                const firstOption = menu.querySelector('.pc-select-option');
                if (firstOption) firstOption.focus();
            }
        });

        menu.addEventListener('keydown', function (event) {
            const options = Array.from(menu.querySelectorAll('.pc-select-option'));
            const currentIndex = options.indexOf(document.activeElement);

            if (event.key === 'ArrowDown') {
                event.preventDefault();
                options[Math.min(currentIndex + 1, options.length - 1)]?.focus();
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();

                if (currentIndex <= 0) {
                    trigger.focus();
                } else {
                    options[currentIndex - 1]?.focus();
                }
            }

            if (event.key === 'Escape') {
                closeDropdown(customSelect);
                trigger.focus();
            }
        });

        nativeSelect.addEventListener('change', function () {
            refreshDropdown(customSelect);
        });

        refreshDropdown(customSelect);
    }

    function initialiseAllDropdowns(container = document) {
        container.querySelectorAll('.purchase-create select').forEach(function (select) {
            initialiseDropdown(select);
        });
    }

    addButton.addEventListener('click', function () {
        const firstRow = tbody.querySelector('tr');

        if (!firstRow) return;

        const newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('select, input').forEach(function (field) {
            field.name = field.name.replace(
                /items\[\d+\]/,
                `items[${nextIndex}]`
            );

            if (field.tagName === 'SELECT') {
                field.selectedIndex = 0;
                delete field.dataset.customised;
                field.classList.remove('pc-native-select');

                const customSelect = field.nextElementSibling;
                if (customSelect && customSelect.classList.contains('pc-custom-select')) {
                    customSelect.remove();
                }
            } else {
                field.value = '';
            }
        });

        tbody.appendChild(newRow);
        nextIndex++;

        initialiseAllDropdowns(newRow);
        updateRowNumbers();

        const productSelect = newRow.querySelector('select');
        if (productSelect) {
            const customTrigger = productSelect.nextElementSibling?.querySelector('.pc-select-trigger');
            if (customTrigger) customTrigger.focus();
        }
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.purchase-create .pc-custom-select')) {
            closeAllDropdowns();
        }
    });

    initialiseAllDropdowns();
    updateRowNumbers();
});

function removePurchaseRow(button) {
    const tbody = document.querySelector('#purchaseRows tbody');
    const rows = tbody.querySelectorAll('tr');

    if (rows.length <= 1) {
        alert('At least one purchase item is required.');
        return;
    }

    button.closest('tr').remove();

    tbody.querySelectorAll('tr').forEach((row, index) => {
        row.querySelector('.pc-row-number').textContent = index + 1;
    });
}
</script>

@endsection
```