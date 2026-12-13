
@extends('layouts.app')

@section('title', 'New Stock Adjustment')
@section('page-heading', 'New Stock Adjustment')

@section('content')

@php
    $products = $products ?? collect();
    $reasons = ['damaged', 'expired', 'lost', 'found', 'recount', 'other'];
@endphp

<style>
    .new-adjustment {
        --na-bg: #f8faf8;
        --na-card: #ffffff;
        --na-soft: #f0f6f1;
        --na-text: #17251d;
        --na-muted: #718078;
        --na-border: #dfe7e1;
        --na-border-strong: #cbd7ce;
        --na-green: #15803d;
        --na-green-dark: #166534;

        width: 100%;
        max-width: none;
        min-width: 0;
        margin: 0 !important;
        padding: 0 !important;

        color: var(--na-text);
        font-family: Inter, "Segoe UI", Arial, sans-serif;
        font-size: 12px;
        line-height: 1.5;
    }

    .new-adjustment *,
    .new-adjustment *::before,
    .new-adjustment *::after {
        box-sizing: border-box;
    }

    /* Header */

    .new-adjustment .na-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .new-adjustment .na-heading h2 {
        margin: 0;
        color: var(--na-text);
        font-size: 20px;
        font-weight: 750;
        letter-spacing: -.4px;
        line-height: 1.3;
    }

    .new-adjustment .na-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 0 10px;
        border: 1px solid var(--na-border-strong);
        border-radius: 6px;
        color: var(--na-text);
        background: var(--na-card);
        text-decoration: none;
        font-size: 11px;
        font-weight: 650;
        transition: background .18s ease, border-color .18s ease, color .18s ease;
    }

    .new-adjustment .na-back:hover {
        background: var(--na-soft);
        border-color: var(--na-green);
        color: var(--na-green-dark);
    }

    /* Form card */

    .new-adjustment .na-card {
        position: relative;
        width: 100%;
        max-width: none;
        min-width: 0;
        padding: 15px;
        overflow: visible !important;
        background: var(--na-card);
        border: 1px solid var(--na-border);
        border-radius: 8px;
    }

    .new-adjustment .na-card-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        padding-bottom: 12px;
        margin-bottom: 14px;
        border-bottom: 1px solid var(--na-border);
    }

    .new-adjustment .na-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: grid;
        place-items: center;
        border-radius: 6px;
        background: var(--na-soft);
        color: var(--na-green);
        font-size: 17px;
    }

    .new-adjustment .na-card-heading h3 {
        margin: 0 0 2px;
        color: var(--na-text);
        font-size: 13px;
        font-weight: 750;
    }

    .new-adjustment .na-card-heading p {
        margin: 0;
        color: var(--na-muted);
        font-size: 10px;
    }

    /* Grid */

    .new-adjustment .na-grid {
        position: relative;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        overflow: visible !important;
    }

    .new-adjustment .na-field {
        position: relative;
        z-index: 1;
        min-width: 0;
        overflow: visible !important;
    }

    .new-adjustment .na-field-full {
        grid-column: 1 / -1;
    }

    /* Active dropdown stacking */

    .new-adjustment .na-field.is-dropdown-open {
        z-index: 1000;
    }

    .new-adjustment .na-custom-select {
        position: relative;
        z-index: 1;
        width: 100%;
        font-family: inherit;
    }

    .new-adjustment .na-custom-select.is-open {
        z-index: 1001;
    }

    /* Labels */

    .new-adjustment label {
        display: block;
        margin-bottom: 5px;
        color: var(--na-text);
        font-size: 11px;
        font-weight: 650;
    }

    .new-adjustment .na-required {
        color: #dc2626;
    }

    /* Inputs */

    .new-adjustment input,
    .new-adjustment select {
        display: block;
        width: 100%;
        height: 35px;
        min-height: 35px;
        padding: 0 9px;
        border: 1px solid var(--na-border-strong);
        border-radius: 6px;
        outline: none;
        background: var(--na-card);
        color: var(--na-text);
        font-family: inherit;
        font-size: 11px;
        font-weight: 450;
        transition: border-color .18s ease, background .18s ease;
    }

    .new-adjustment input:hover,
    .new-adjustment select:hover {
        border-color: var(--na-border-strong);
        background: var(--na-bg);
    }

    .new-adjustment input:focus,
    .new-adjustment select:focus {
        border: 1px solid var(--na-green);
        outline: none;
        box-shadow: none;
        background: var(--na-card);
    }

    .new-adjustment input::placeholder {
        color: var(--na-muted);
        font-size: 10px;
    }

    .new-adjustment select {
        cursor: pointer;
    }

    .new-adjustment select option {
        background: var(--na-card);
        color: var(--na-text);
    }

    .new-adjustment .na-native-select {
        display: none !important;
    }

    /* Custom dropdown trigger */

    .new-adjustment .na-select-trigger {
        position: relative;
        z-index: 2;
        width: 100%;
        height: 35px;
        padding: 0 9px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        border: 1px solid var(--na-border-strong);
        border-radius: 6px;
        background: var(--na-card);
        color: var(--na-text);
        font-family: inherit;
        font-size: 11px;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
        transition: border-color .18s ease, background .18s ease;
    }

    .new-adjustment .na-select-trigger:hover {
        border-color: var(--na-border-strong);
        background: var(--na-bg);
    }

    .new-adjustment .na-custom-select.is-open .na-select-trigger,
    .new-adjustment .na-select-trigger:focus {
        border: 1px solid var(--na-green);
        outline: none;
        box-shadow: none;
        background: var(--na-card);
    }

    .new-adjustment .na-select-trigger:disabled {
        cursor: not-allowed;
        opacity: .6;
    }

    .new-adjustment .na-select-arrow {
        color: var(--na-muted);
        font-size: 9px;
        transition: transform .18s ease;
    }

    .new-adjustment .na-custom-select.is-open .na-select-arrow {
        transform: rotate(180deg);
    }

    /* Dropdown options menu */

    .new-adjustment .na-select-menu {
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        right: 0;
        z-index: 1002;

        display: none;
        max-height: 240px;
        padding: 5px;
        overflow-y: auto;
        overscroll-behavior: contain;

        background: var(--na-card);
        border: 1px solid var(--na-border);
        border-radius: 7px;
    }

    .new-adjustment .na-custom-select.is-open .na-select-menu {
        display: block;
    }

    .new-adjustment .na-select-option {
        position: relative;
        width: 100%;
        min-height: 32px;
        padding: 6px 8px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: var(--na-text);
        font-family: inherit;
        font-size: 11px;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .new-adjustment .na-select-option:hover,
    .new-adjustment .na-select-option.is-highlighted {
        background: var(--na-soft);
        color: var(--na-green-dark);
    }

    .new-adjustment .na-select-option.is-selected {
        background: var(--na-soft);
        color: var(--na-green-dark);
        font-weight: 700;
    }

    .new-adjustment .na-select-check {
        color: var(--na-green);
        font-weight: 800;
    }

    /* Help and validation */

    .new-adjustment .na-help {
        margin-top: 4px;
        color: var(--na-muted);
        font-size: 10px;
        line-height: 1.5;
    }

    .new-adjustment .na-error {
        margin-top: 4px;
        color: #dc2626;
        font-size: 10px;
    }

    .new-adjustment .na-input-error {
        border-color: #dc2626 !important;
    }

    .new-adjustment .na-input-error:focus {
        border-color: #dc2626 !important;
    }

    /* Information notice */

    .new-adjustment .na-info {
        display: flex;
        gap: 8px;
        align-items: flex-start;
        padding: 10px 11px;
        margin-top: 15px;
        border: 1px solid var(--na-border);
        border-radius: 6px;
        background: var(--na-soft);
        color: var(--na-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .new-adjustment .na-info > span {
        flex: 0 0 auto;
        color: var(--na-green);
        font-size: 13px;
    }

    .new-adjustment .na-info strong {
        color: var(--na-text);
    }

    /* Actions */

    .new-adjustment .na-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 7px;
        padding-top: 13px;
        margin-top: 14px;
        border-top: 1px solid var(--na-border);
    }

    .new-adjustment .na-cancel,
    .new-adjustment .na-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 0 12px;
        border-radius: 6px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        transition: background .18s ease, border-color .18s ease, color .18s ease;
    }

    .new-adjustment .na-cancel {
        border: 1px solid var(--na-border-strong);
        background: var(--na-card);
        color: var(--na-text);
    }

    .new-adjustment .na-cancel:hover {
        background: var(--na-soft);
        border-color: var(--na-green);
        color: var(--na-green-dark);
    }

    .new-adjustment .na-submit {
        border: 1px solid var(--na-green);
        background: var(--na-green);
        color: #fff;
    }

    .new-adjustment .na-submit:hover {
        background: var(--na-green-dark);
        border-color: var(--na-green-dark);
    }

    /* Dark mode */

    html.dark .new-adjustment,
    body.dark .new-adjustment,
    .dark .new-adjustment,
    [data-theme="dark"] .new-adjustment {
        --na-bg: #111a14;
        --na-card: #17231b;
        --na-soft: #1c3023;
        --na-text: #e5eee8;
        --na-muted: #9aaba0;
        --na-border: #2b3b30;
        --na-border-strong: #405346;
        --na-green: #4ade80;
        --na-green-dark: #22c55e;
    }

    html.dark .new-adjustment .na-select-option:hover,
    html.dark .new-adjustment .na-select-option.is-highlighted,
    body.dark .new-adjustment .na-select-option:hover,
    body.dark .new-adjustment .na-select-option.is-highlighted,
    .dark .new-adjustment .na-select-option:hover,
    .dark .new-adjustment .na-select-option.is-highlighted,
    [data-theme="dark"] .new-adjustment .na-select-option:hover,
    [data-theme="dark"] .new-adjustment .na-select-option.is-highlighted {
        background: #1c3023;
        color: #4ade80;
    }

    html.dark .new-adjustment .na-select-option.is-selected,
    body.dark .new-adjustment .na-select-option.is-selected,
    .dark .new-adjustment .na-select-option.is-selected,
    [data-theme="dark"] .new-adjustment .na-select-option.is-selected {
        background: #1c3023;
        color: #4ade80;
    }

    /* Responsive */

    @media (max-width: 600px) {
        .new-adjustment .na-card {
            padding: 12px;
        }

        .new-adjustment .na-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .new-adjustment .na-field-full {
            grid-column: auto;
        }

        .new-adjustment .na-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .new-adjustment .na-actions a,
        .new-adjustment .na-actions button {
            width: 100%;
        }
    }

    @media (max-width: 420px) {
        .new-adjustment .na-heading h2 {
            font-size: 16px;
        }

        .new-adjustment .na-back {
            font-size: 10px;
        }
    }
</style>

<div class="new-adjustment">

    <div class="na-header">
        <div class="na-heading">
            <h2>New Stock Adjustment</h2>
        </div>

        <a href="{{ route('adjustments.index') }}" class="na-back">
            Back to adjustments
        </a>
    </div>

    <div class="na-card">

        <div class="na-card-heading">
            <div class="na-icon" aria-hidden="true">↕</div>
            <div>
                <h3>Adjustment information</h3>
                <p>Enter the product, adjustment type and reason.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('adjustments.store') }}">
            @csrf

            <div class="na-grid">

                <div class="na-field na-field-full">
                    <label for="product_id">
                        Product <span class="na-required">*</span>
                    </label>

                    <select
                        name="product_id"
                        id="product_id"
                        required
                        class="na-native-select @error('product_id') na-input-error @enderror"
                    >
                        <option value="">Select a product</option>

                        @foreach($products as $p)
                            <option
                                value="{{ $p->id }}"
                                @selected((string) old('product_id') === (string) $p->id)
                            >
                                {{ $p->name }} — Current stock: {{ $p->stock }}
                            </option>
                        @endforeach
                    </select>

                    @error('product_id')
                        <div class="na-error">{{ $message }}</div>
                    @enderror

                    <div class="na-help">
                        Choose the product whose stock you want to adjust.
                    </div>
                </div>

                <div class="na-field">
                    <label for="type">
                        Adjustment type <span class="na-required">*</span>
                    </label>

                    <select
                        name="type"
                        id="type"
                        required
                        class="na-native-select"
                    >
                        <option value="add" @selected(old('type', 'add') === 'add')>
                            Add stock
                        </option>

                        <option value="remove" @selected(old('type') === 'remove')>
                            Remove stock
                        </option>

                        <option value="set" @selected(old('type') === 'set')>
                            Set exact stock count
                        </option>
                    </select>

                    <div class="na-help">
                        Choose whether to increase, decrease or replace the stock count.
                    </div>
                </div>

                <div class="na-field">
                    <label for="quantity">
                        Quantity <span class="na-required">*</span>
                    </label>

                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        min="0"
                        step="1"
                        value="{{ old('quantity') }}"
                        placeholder="Enter quantity"
                        required
                        class="@error('quantity') na-input-error @enderror"
                    >

                    @error('quantity')
                        <div class="na-error">{{ $message }}</div>
                    @enderror

                    <div class="na-help">
                        Enter the quantity to add, remove or set.
                    </div>
                </div>

                <div class="na-field na-field-full">
                    <label for="reason">
                        Reason for adjustment <span class="na-required">*</span>
                    </label>

                    <select
                        name="reason"
                        id="reason"
                        required
                        class="na-native-select"
                    >
                        @foreach($reasons as $r)
                            <option
                                value="{{ $r }}"
                                @selected(old('reason', 'other') === $r)
                            >
                                {{ ucfirst($r) }}
                            </option>
                        @endforeach
                    </select>

                    @error('reason')
                        <div class="na-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="na-field na-field-full">
                    <label for="notes">Additional notes</label>

                    <input
                        type="text"
                        name="notes"
                        id="notes"
                        value="{{ old('notes') }}"
                        placeholder="Add any useful explanation (optional)"
                        maxlength="1000"
                        class="@error('notes') na-input-error @enderror"
                    >

                    @error('notes')
                        <div class="na-error">{{ $message }}</div>
                    @enderror

                    <div class="na-help">
                        Optional details to explain this stock adjustment.
                    </div>
                </div>

            </div>

            <div class="na-info">
                <span aria-hidden="true">ⓘ</span>
                <div>
                    <strong>Important:</strong>
                    Stock adjustments affect your inventory records.
                    Verify the selected product and quantity before saving.
                </div>
            </div>

            <div class="na-actions">
                <a href="{{ route('adjustments.index') }}" class="na-cancel">
                    Cancel
                </a>

                <button type="submit" class="na-submit">
                    Save adjustment
                </button>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const page = document.querySelector('.new-adjustment');

    if (!page) {
        return;
    }

    const selects = page.querySelectorAll('.na-native-select');

    selects.forEach(function (nativeSelect) {
        if (nativeSelect.dataset.customized === 'true') {
            return;
        }

        nativeSelect.dataset.customized = 'true';

        const customSelect = document.createElement('div');
        customSelect.className = 'na-custom-select';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'na-select-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        if (nativeSelect.disabled) {
            trigger.disabled = true;
        }

        const selectedText = document.createElement('span');

        const arrow = document.createElement('span');
        arrow.className = 'na-select-arrow';
        arrow.setAttribute('aria-hidden', 'true');
        arrow.textContent = '▼';

        trigger.appendChild(selectedText);
        trigger.appendChild(arrow);

        const menu = document.createElement('div');
        menu.className = 'na-select-menu';
        menu.setAttribute('role', 'listbox');

        let highlightedIndex = 0;
        const optionButtons = [];

        function updateSelectedOption() {
            const selectedOption =
                nativeSelect.options[nativeSelect.selectedIndex];

            selectedText.textContent = selectedOption
                ? selectedOption.textContent.trim()
                : '';

            optionButtons.forEach(function (button, index) {
                const isSelected =
                    nativeSelect.options[index].value === nativeSelect.value;

                button.classList.toggle('is-selected', isSelected);

                button.setAttribute(
                    'aria-selected',
                    isSelected ? 'true' : 'false'
                );

                const check = button.querySelector('.na-select-check');

                if (check) {
                    check.textContent = isSelected ? '✓' : '';
                }
            });
        }

        function closeDropdown() {
            customSelect.classList.remove('is-open');

            customSelect
                .closest('.na-field')
                ?.classList.remove('is-dropdown-open');

            trigger.setAttribute('aria-expanded', 'false');
        }

        function updateHighlight() {
            optionButtons.forEach(function (button, index) {
                button.classList.toggle(
                    'is-highlighted',
                    index === highlightedIndex
                );
            });

            const activeButton = optionButtons[highlightedIndex];

            if (activeButton) {
                activeButton.scrollIntoView({ block: 'nearest' });
            }
        }

        function openDropdown() {
            customSelect.classList.add('is-open');

            customSelect
                .closest('.na-field')
                ?.classList.add('is-dropdown-open');

            trigger.setAttribute('aria-expanded', 'true');

            const currentIndex = Array.from(nativeSelect.options)
                .findIndex(function (option) {
                    return option.value === nativeSelect.value;
                });

            highlightedIndex = currentIndex >= 0 ? currentIndex : 0;

            updateHighlight();
        }

        Array.from(nativeSelect.options).forEach(function (option, index) {
            const optionButton = document.createElement('button');

            optionButton.type = 'button';
            optionButton.className = 'na-select-option';
            optionButton.setAttribute('role', 'option');
            optionButton.textContent = option.textContent.trim();

            const check = document.createElement('span');
            check.className = 'na-select-check';
            check.setAttribute('aria-hidden', 'true');

            optionButton.appendChild(check);

            optionButton.addEventListener('click', function () {
                if (option.disabled) {
                    return;
                }

                nativeSelect.value = option.value;

                nativeSelect.dispatchEvent(
                    new Event('change', { bubbles: true })
                );

                updateSelectedOption();
                closeDropdown();
                trigger.focus();
            });

            optionButton.addEventListener('mouseenter', function () {
                highlightedIndex = index;
                updateHighlight();
            });

            menu.appendChild(optionButton);
            optionButtons.push(optionButton);
        });

        customSelect.appendChild(trigger);
        customSelect.appendChild(menu);

        nativeSelect.parentNode.insertBefore(
            customSelect,
            nativeSelect.nextSibling
        );

        trigger.addEventListener('click', function () {
            if (customSelect.classList.contains('is-open')) {
                closeDropdown();
            } else {
                openDropdown();
            }
        });

        trigger.addEventListener('keydown', function (event) {
            if (
                event.key === 'ArrowDown' ||
                event.key === 'ArrowUp'
            ) {
                event.preventDefault();

                if (!customSelect.classList.contains('is-open')) {
                    openDropdown();
                    return;
                }

                const direction =
                    event.key === 'ArrowDown' ? 1 : -1;

                highlightedIndex =
                    (highlightedIndex + direction + optionButtons.length) %
                    optionButtons.length;

                updateHighlight();
            }

            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();

                if (!customSelect.classList.contains('is-open')) {
                    openDropdown();
                } else if (optionButtons[highlightedIndex]) {
                    optionButtons[highlightedIndex].click();
                }
            }

            if (event.key === 'Escape') {
                closeDropdown();
            }

            if (event.key === 'Tab') {
                closeDropdown();
            }
        });

        nativeSelect.addEventListener('change', updateSelectedOption);

        document.addEventListener('click', function (event) {
            if (!customSelect.contains(event.target)) {
                closeDropdown();
            }
        });

        updateSelectedOption();
    });
});
</script>

@endsection
