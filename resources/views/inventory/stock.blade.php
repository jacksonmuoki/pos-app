
@extends('layouts.app')

@section('title', 'Stock Management')
@section('page-heading', 'Stock Management')

@section('content')

@php
    $currentProducts = $products->getCollection();

    $lowStockCount = $currentProducts->filter(function ($product) {
        return (int) $product->stock <= (int) $product->reorder_level;
    })->count();

    $totalProducts = $products->total();
@endphp

<style>
    .stock-page {
        --stock-bg: #f8faf8;
        --stock-card: #ffffff;
        --stock-text: #17251d;
        --stock-muted: #718078;
        --stock-border: #dfe7e1;
        --stock-border-strong: #cbd7ce;
        --stock-soft: #f0f6f1;
        --stock-green: #15803d;
        --stock-green-dark: #166534;

        width: calc(100% + 16px);
        max-width: none;
        min-width: 0;
        padding: 0 !important;
        margin: 0 0 0 -8px !important;
        color: var(--stock-text);
        font-size: 12px;
        box-sizing: border-box;
    }

    .stock-page *,
    .stock-page *::before,
    .stock-page *::after {
        box-sizing: border-box;
    }

    html.dark .stock-page,
    body.dark .stock-page,
    [data-theme="dark"] .stock-page {
        --stock-bg: #111a14;
        --stock-card: #17231b;
        --stock-text: #e5eee8;
        --stock-muted: #9aaba0;
        --stock-border: #2b3b30;
        --stock-border-strong: #405346;
        --stock-soft: #1c3023;
        --stock-green: #4ade80;
        --stock-green-dark: #22c55e;
    }

    /* Header */
    .stock-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .stock-title {
        margin: 0;
        color: var(--stock-text);
        font-size: 20px;
        font-weight: 800;
        letter-spacing: -.035em;
    }

    .stock-subtitle {
        margin: 5px 0 0;
        color: var(--stock-muted);
        font-size: 12px;
    }

    .stock-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    /* Buttons */
    .stock-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        min-height: 34px;
        padding: 0 11px;
        border-radius: 6px;
        border: 1px solid transparent;
        text-decoration: none;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        white-space: nowrap;
        transition: background .18s ease, color .18s ease, border-color .18s ease;
    }

    .stock-btn-primary {
        background: var(--stock-green);
        border-color: var(--stock-green);
        color: #fff;
    }

    .stock-btn-primary:hover {
        background: var(--stock-green-dark);
        border-color: var(--stock-green-dark);
        color: #fff;
    }

    .stock-btn-light {
        background: var(--stock-card);
        color: var(--stock-text);
        border-color: var(--stock-border);
    }

    .stock-btn-light:hover {
        background: var(--stock-soft);
        border-color: var(--stock-border-strong);
        color: var(--stock-text);
    }

    /* Summary cards */
    .stock-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 10px;
    }

    .stock-stat {
        background: var(--stock-card);
        border: 1px solid var(--stock-border);
        border-radius: 8px;
        padding: 10px 12px;
        min-width: 0;
    }

    .stock-stat-label {
        display: block;
        color: var(--stock-muted);
        font-size: 10px;
        font-weight: 650;
    }

    .stock-stat-value {
        display: block;
        margin-top: 4px;
        color: var(--stock-text);
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.035em;
    }

    .stock-stat-note {
        display: block;
        margin-top: 2px;
        color: var(--stock-muted);
        font-size: 9px;
    }

    .stock-stat-warning .stock-stat-value {
        color: #d97706;
    }

    /* Main card */
    .stock-card {
        background: var(--stock-card);
        border: 1px solid var(--stock-border);
        border-radius: 8px;
        overflow: hidden;
        width: 100%;
    }

    .stock-card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        padding: 9px 10px;
        border-bottom: 1px solid var(--stock-border);
    }

    .stock-card-heading h3 {
        margin: 0;
        color: var(--stock-text);
        font-size: 13px;
        font-weight: 800;
    }

    .stock-card-heading p {
        margin: 3px 0 0;
        color: var(--stock-muted);
        font-size: 10px;
    }

    /* Search and filters */
    .stock-filter {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        padding: 9px 10px;
        background: var(--stock-card);
        border-bottom: 1px solid var(--stock-border);
    }

    .stock-input,
    .stock-select {
        height: 34px;
        min-width: 125px;
        padding: 0 8px;
        border: 1px solid var(--stock-border);
        border-radius: 6px;
        background: var(--stock-card);
        color: var(--stock-text);
        font-size: 11px;
        outline: none;
        box-shadow: none;
        transition: border-color .18s ease, background .18s ease;
    }

    .stock-input:hover,
    .stock-select:hover {
        border-color: var(--stock-border);
        box-shadow: none;
    }

    .stock-input:focus,
    .stock-input:focus-visible,
    .stock-select:focus,
    .stock-select:focus-visible {
        border: 1px solid var(--stock-green);
        outline: none;
        box-shadow: none;
    }

    .stock-input::placeholder {
        color: var(--stock-muted);
        opacity: .85;
    }

    .stock-search {
        flex: 1;
        min-width: 200px;
    }

    /* Custom dropdown */
    .stock-custom-select {
        position: relative;
        min-width: 145px;
    }

    .stock-custom-select select {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    .stock-custom-trigger {
        width: 100%;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 0 8px;
        border: 1px solid var(--stock-border);
        border-radius: 6px;
        background: var(--stock-card);
        color: var(--stock-text);
        font-size: 11px;
        font-weight: 650;
        cursor: pointer;
        text-align: left;
        outline: none;
        box-shadow: none;
        transition: border-color .18s ease, background .18s ease;
    }

    .stock-custom-trigger:hover {
        border-color: var(--stock-border);
        box-shadow: none;
    }

    .stock-custom-select.open .stock-custom-trigger,
    .stock-custom-trigger:focus,
    .stock-custom-trigger:focus-visible {
        border: 1px solid var(--stock-green);
        outline: none;
        box-shadow: none;
    }

    .stock-custom-arrow {
        color: var(--stock-green);
        font-size: 13px;
        transition: transform .2s ease;
    }

    .stock-custom-select.open .stock-custom-arrow {
        transform: rotate(180deg);
    }

    .stock-custom-menu {
        position: absolute;
        z-index: 1000;
        top: calc(100% + 5px);
        left: 0;
        width: 100%;
        min-width: 160px;
        max-height: 230px;
        overflow-y: auto;
        padding: 4px;
        border: 1px solid var(--stock-border);
        border-radius: 6px;
        background: var(--stock-card);
        box-shadow: 0 8px 22px rgba(0, 0, 0, .12);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(-5px);
        transition: .16s ease;
    }

    .stock-custom-select.open .stock-custom-menu {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0);
    }

    .stock-custom-option {
        width: 100%;
        min-height: 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 6px 8px;
        border: 0;
        border-radius: 5px;
        background: transparent;
        color: var(--stock-text);
        font-size: 11px;
        text-align: left;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    .stock-custom-option:hover,
    .stock-custom-option.highlighted,
    .stock-custom-option.selected {
        background: var(--stock-soft);
        color: var(--stock-green);
    }

    .stock-custom-option.selected {
        font-weight: 750;
    }

    .stock-custom-check {
        color: var(--stock-green);
        font-weight: 900;
        min-width: 12px;
        text-align: center;
    }

    .stock-custom-option:focus-visible {
        outline: 1px solid var(--stock-green);
        outline-offset: 1px;
    }

    /* Table */
    .stock-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .stock-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .stock-table thead {
        background: var(--stock-bg);
    }

    .stock-table th {
        padding: 9px;
        color: var(--stock-muted);
        font-size: 9px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .07em;
        border-bottom: 1px solid var(--stock-border);
    }

    .stock-table td {
        padding: 9px;
        color: var(--stock-text);
        font-size: 11px;
        border-bottom: 1px solid var(--stock-border);
    }

    .stock-table tbody tr {
        transition: background .15s ease;
    }

    .stock-table tbody tr:hover {
        background: var(--stock-bg);
    }

    .product-name {
        color: var(--stock-text);
        font-weight: 750;
    }

    .product-category {
        color: var(--stock-muted);
        font-size: 10px;
    }

    .stock-quantity {
        font-size: 12px;
        font-weight: 800;
        color: var(--stock-text);
    }

    /* Status badges */
    .stock-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 7px;
        border-radius: 4px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .stock-pill-good {
        background: var(--stock-soft);
        color: var(--stock-green);
    }

    .stock-pill-low {
        background: rgba(245, 158, 11, .12);
        color: #b45309;
    }

    .stock-pill-out {
        background: rgba(220, 38, 38, .10);
        color: #dc2626;
    }

    /* Empty state */
    .stock-empty {
        padding: 35px 15px !important;
        text-align: center;
        color: var(--stock-muted) !important;
        white-space: normal;
    }

    .stock-empty strong {
        display: block;
        margin-bottom: 5px;
        color: var(--stock-text);
        font-size: 12px;
    }

    /* Pagination */
    .stock-pagination {
        padding: 8px 10px;
        border-top: 1px solid var(--stock-border);
    }

    .stock-pagination nav {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
    }

    .stock-pagination svg {
        width: 14px;
        height: 14px;
    }

    .stock-pagination p {
        color: var(--stock-muted);
        font-size: 10px;
    }

    /* Alerts */
    .stock-alert {
        margin-bottom: 9px;
        padding: 8px 10px;
        border-radius: 6px;
        font-size: 11px;
    }

    .stock-alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .stock-alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .stock-filter {
            width: 100%;
        }
    }

    @media (max-width: 700px) {
        .stock-page {
            width: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }

        .stock-header {
            align-items: flex-start;
        }

        .stock-stats {
            gap: 7px;
        }

        .stock-filter {
            align-items: stretch;
        }

        .stock-search,
        .stock-custom-select {
            width: 100%;
            min-width: 100%;
            flex: 1 1 100%;
        }

        .stock-filter .stock-btn {
            flex: 1;
        }

        .stock-card-heading {
            padding: 9px;
        }
    }

    @media (max-width: 420px) {
        .stock-stats {
            gap: 6px;
        }

        .stock-stat {
            padding: 8px;
        }

        .stock-stat-value {
            font-size: 19px;
        }

        .stock-actions {
            width: 100%;
        }
    }
</style>

<div class="stock-page">

    {{-- Page heading --}}
    <div class="stock-header">
        <div>
            <h2 class="stock-title">Stock Management</h2>
        </div>

        <div class="stock-actions">
            <a href="{{ route('suppliers.index') }}" class="stock-btn stock-btn-light">
                <i class="fa-solid fa-truck-field"></i>
                Suppliers
            </a>

            <a href="{{ route('adjustments.index') }}" class="stock-btn stock-btn-primary">
                <i class="fa-solid fa-boxes-stacked"></i>
                Stock Adjustments
            </a>
        </div>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="stock-alert stock-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="stock-alert stock-alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Summary cards --}}
    <div class="stock-stats">

        <div class="stock-stat">
            <span class="stock-stat-label">Total Products</span>
            <strong class="stock-stat-value">
                {{ number_format($totalProducts) }}
            </strong>
            <span class="stock-stat-note">Products in the current result set</span>
        </div>

        <div class="stock-stat stock-stat-warning">
            <span class="stock-stat-label">Low / Reorder Stock</span>
            <strong class="stock-stat-value">
                {{ number_format($lowStockCount) }}
            </strong>
            <span class="stock-stat-note">Low-stock products on this page</span>
        </div>

    </div>

    {{-- Stock table --}}
    <div class="stock-card">

        <div class="stock-card-heading">
            <div>
                <h3>Product Stock Overview</h3>
                <p>Review available quantities and reorder levels.</p>
            </div>

            <span class="stock-pill stock-pill-good">
                {{ $products->count() }} displayed
            </span>
        </div>

        {{-- Search and filters --}}
        <form method="GET"
              action="{{ route('stock.index') }}"
              class="stock-filter">

            <input
                type="text"
                name="search"
                class="stock-input stock-search"
                placeholder="Search product name, SKU or barcode..."
                value="{{ request('search') }}"
            >

            <select name="filter" class="stock-select">
                <option value="">All Stock Levels</option>
                <option value="low" @selected(request('filter') === 'low')>
                    Low Stock
                </option>
            </select>

            <button type="submit" class="stock-btn stock-btn-primary">
                <i class="fa-solid fa-magnifying-glass"></i>
                Search
            </button>

            <a href="{{ route('stock.index') }}" class="stock-btn stock-btn-light">
                <i class="fa-solid fa-rotate-left"></i>
                Reset
            </a>

        </form>

        {{-- Products table --}}
        <div class="stock-table-wrap">

            <table class="stock-table">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Available Stock</th>
                        <th>Reorder Level</th>
                        <th>Stock Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        @php
                            $quantity = (int) ($product->stock ?? 0);
                            $reorderLevel = (int) ($product->reorder_level ?? 0);

                            if ($quantity <= 0) {
                                $status = 'out';
                                $statusLabel = 'Out of Stock';
                            } elseif ($quantity <= $reorderLevel) {
                                $status = 'low';
                                $statusLabel = 'Low Stock';
                            } else {
                                $status = 'good';
                                $statusLabel = 'In Stock';
                            }
                        @endphp

                        <tr>

                            <td>
                                <span class="product-name">
                                    {{ $product->name }}
                                </span>
                            </td>

                            <td>
                                {{ $product->sku ?: 'N/A' }}
                            </td>

                            <td>
                                <span class="product-category">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </span>
                            </td>

                            <td>
                                <span class="stock-quantity">
                                    {{ number_format($quantity) }}
                                </span>
                            </td>

                            <td>
                                {{ number_format($reorderLevel) }}
                            </td>

                            <td>
                                <span class="stock-pill stock-pill-{{ $status }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="stock-empty">
                                <strong>No products found</strong>
                                Try changing your search or stock filter.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
            <div class="stock-pagination">
                {{ $products->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const selects = document.querySelectorAll('.stock-filter select');

    function closeAll(except = null) {
        document.querySelectorAll('.stock-custom-select.open').forEach(wrapper => {
            if (wrapper !== except) {
                wrapper.classList.remove('open');

                wrapper.querySelector('.stock-custom-trigger')
                    ?.setAttribute('aria-expanded', 'false');
            }
        });
    }

    selects.forEach(select => {
        if (select.dataset.customized === 'true') return;

        select.dataset.customized = 'true';

        const wrapper = document.createElement('div');
        wrapper.className = 'stock-custom-select';

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'stock-custom-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const label = document.createElement('span');

        const arrow = document.createElement('span');
        arrow.className = 'stock-custom-arrow';
        arrow.textContent = '▾';

        trigger.append(label, arrow);
        wrapper.appendChild(trigger);

        const menu = document.createElement('div');
        menu.className = 'stock-custom-menu';
        menu.setAttribute('role', 'listbox');

        wrapper.appendChild(menu);

        let highlighted = Math.max(select.selectedIndex, 0);

        function update() {
            const selected = select.options[select.selectedIndex];

            label.textContent = selected
                ? selected.textContent.trim()
                : '';

            menu.querySelectorAll('.stock-custom-option').forEach((button, index) => {
                const active = index === select.selectedIndex;

                button.classList.toggle('selected', active);
                button.classList.toggle('highlighted', index === highlighted);

                button.setAttribute(
                    'aria-selected',
                    active ? 'true' : 'false'
                );

                const check = button.querySelector('.stock-custom-check');

                if (check) {
                    check.textContent = active ? '✓' : '';
                }
            });
        }

        Array.from(select.options).forEach((option, index) => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'stock-custom-option';
            button.setAttribute('role', 'option');
            button.disabled = option.disabled;

            const text = document.createElement('span');
            text.textContent = option.textContent.trim();

            const check = document.createElement('span');
            check.className = 'stock-custom-check';

            button.append(text, check);
            menu.appendChild(button);

            button.addEventListener('click', () => {
                if (option.disabled) return;

                select.selectedIndex = index;

                select.dispatchEvent(
                    new Event('change', { bubbles: true })
                );

                update();

                wrapper.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.focus();
            });
        });

        trigger.addEventListener('click', () => {
            const opening = !wrapper.classList.contains('open');

            closeAll(wrapper);

            wrapper.classList.toggle('open', opening);

            trigger.setAttribute(
                'aria-expanded',
                opening ? 'true' : 'false'
            );

            if (opening) {
                highlighted = Math.max(select.selectedIndex, 0);
                update();
            }
        });

        trigger.addEventListener('keydown', event => {
            const options = Array.from(
                menu.querySelectorAll('.stock-custom-option:not(:disabled)')
            );

            if (!options.length) return;

            const currentIndex = options.findIndex(
                option => option.classList.contains('highlighted')
            );

            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                event.preventDefault();

                if (!wrapper.classList.contains('open')) {
                    closeAll(wrapper);
                    wrapper.classList.add('open');
                    trigger.setAttribute('aria-expanded', 'true');
                }

                const nextIndex = event.key === 'ArrowDown'
                    ? Math.min(currentIndex + 1, options.length - 1)
                    : Math.max(currentIndex - 1, 0);

                highlighted = Array.from(
                    menu.querySelectorAll('.stock-custom-option')
                ).indexOf(options[nextIndex]);

                update();

                options[nextIndex]?.scrollIntoView({
                    block: 'nearest'
                });
            }

            if (event.key === 'Home' || event.key === 'End') {
                event.preventDefault();

                highlighted = event.key === 'Home'
                    ? Array.from(menu.querySelectorAll('.stock-custom-option'))
                        .indexOf(options[0])
                    : Array.from(menu.querySelectorAll('.stock-custom-option'))
                        .indexOf(options[options.length - 1]);

                update();
            }

            if (event.key === 'Enter' || event.key === ' ') {
                if (wrapper.classList.contains('open')) {
                    event.preventDefault();

                    const active = options.find(
                        option => option.classList.contains('highlighted')
                    );

                    active?.click();
                } else {
                    event.preventDefault();
                    trigger.click();
                }
            }

            if (event.key === 'Escape' || event.key === 'Tab') {
                wrapper.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            }
        });

        select.addEventListener('change', update);

        update();
    });

    document.addEventListener('click', event => {
        if (!event.target.closest('.stock-custom-select')) {
            closeAll();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeAll();
        }
    });

});
</script>

@endsection
