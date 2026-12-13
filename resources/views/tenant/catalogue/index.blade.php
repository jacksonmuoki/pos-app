
@extends('layouts.app')

@section('title', $title ?? 'Catalogue')
@section('page-heading', $title ?? 'Catalogue')

@section('content')
@php
    $isProducts = $type === 'products';
    $isCategories = $type === 'categories';
    $isBrands = $type === 'brands';

    $singular = $isProducts ? 'product' : ($isCategories ? 'category' : 'brand');
    $baseRoute = 'catalogue.' . $type;
@endphp

<style>
    .catalogue-page {
        --cat-bg: #f8faf8;
        --cat-card: #ffffff;
        --cat-text: #17251d;
        --cat-muted: #718078;
        --cat-border: #dfe7e1;
        --cat-border-strong: #cbd7ce;
        --cat-soft: #f0f6f1;
        --cat-green: #15803d;
        --cat-green-dark: #166534;

        width: calc(100% + 16px);
        max-width: none;
        min-width: 0;
        padding: 0 !important;
        margin: 0 0 0 -8px !important;
        color: var(--cat-text);
        box-sizing: border-box;
    }

    .catalogue-page *,
    .catalogue-page *::before,
    .catalogue-page *::after {
        box-sizing: border-box;
    }

    html.dark .catalogue-page,
    body.dark .catalogue-page,
    [data-theme="dark"] .catalogue-page {
        --cat-bg: #111a14;
        --cat-card: #17231b;
        --cat-text: #e5eee8;
        --cat-muted: #9aaba0;
        --cat-border: #2b3b30;
        --cat-border-strong: #405346;
        --cat-soft: #1c3023;
        --cat-green: #4ade80;
        --cat-green-dark: #22c55e;
    }

    /* Heading */
    .cat-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .cat-eyebrow {
        color: var(--cat-green);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .cat-title {
        font-size: clamp(22px, 2.5vw, 29px);
        font-weight: 800;
        letter-spacing: -.035em;
        margin: 0;
        color: var(--cat-text);
    }

    .cat-description {
        color: var(--cat-muted);
        margin: 5px 0 0;
        font-size: 12px;
    }

    /* Buttons */
    .cat-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 34px;
        padding: 0 11px;
        border-radius: 6px;
        border: 1px solid transparent;
        background: var(--cat-green);
        color: #fff;
        text-decoration: none;
        font-size: 11px;
        font-weight: 750;
        cursor: pointer;
        white-space: nowrap;
        transition: background .18s ease, border-color .18s ease, color .18s ease;
    }

    .cat-btn:hover {
        background: var(--cat-green-dark);
        color: #fff;
    }

    .cat-btn-light {
        background: var(--cat-card);
        color: var(--cat-text);
        border-color: var(--cat-border);
    }

    .cat-btn-light:hover {
        background: var(--cat-soft);
        color: var(--cat-text);
        border-color: var(--cat-border-strong);
    }

    /* Statistics */
    .cat-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 10px;
    }

    .cat-stat {
        background: var(--cat-card);
        border: 1px solid var(--cat-border);
        border-radius: 8px;
        padding: 9px 11px;
        min-width: 0;
    }

    .cat-stat-label {
        color: var(--cat-muted);
        font-size: 10px;
        font-weight: 650;
    }

    .cat-stat-value {
        color: var(--cat-text);
        font-size: 21px;
        font-weight: 800;
        margin-top: 3px;
        letter-spacing: -.035em;
    }

    .cat-stat-note {
        color: var(--cat-muted);
        font-size: 9px;
        margin-top: 1px;
    }

    /* Main panel */
    .cat-panel {
        background: var(--cat-card);
        border: 1px solid var(--cat-border);
        border-radius: 8px;
        overflow: hidden;
        width: 100%;
    }

    .cat-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 9px;
        flex-wrap: wrap;
        padding: 9px 10px;
        border-bottom: 1px solid var(--cat-border);
    }

    .cat-toolbar-title {
        font-size: 13px;
        font-weight: 800;
        color: var(--cat-text);
    }

    .cat-toolbar-sub {
        font-size: 10px;
        color: var(--cat-muted);
        margin-top: 2px;
    }

    .cat-filters {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        margin: 0;
    }

    /* Text fields and native controls */
    .cat-control {
        height: 34px;
        min-width: 0;
        border: 1px solid var(--cat-border);
        border-radius: 6px;
        background: var(--cat-card);
        color: var(--cat-text);
        padding: 0 8px;
        outline: none;
        box-shadow: none;
        font-size: 11px;
        width: auto;
        transition: border-color .18s ease, background .18s ease;
    }

    /* Hover retains existing field appearance */
    .cat-control:hover {
        border-color: var(--cat-border);
        box-shadow: none;
    }

    /* Selected field: clean full green border */
    .cat-control:focus,
    .cat-control:focus-visible {
        border: 1px solid var(--cat-green);
        outline: none;
        box-shadow: none;
    }

    .cat-search {
        width: min(200px, 65vw);
    }

    .cat-control::placeholder {
        color: var(--cat-muted);
        opacity: .85;
    }

    /* Custom dropdowns */
    .cat-custom-select {
        position: relative;
        min-width: 125px;
    }

    .cat-custom-select select {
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

    .cat-custom-trigger {
        width: 100%;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 0 8px;
        border: 1px solid var(--cat-border);
        border-radius: 6px;
        background: var(--cat-card);
        color: var(--cat-text);
        font-size: 11px;
        font-weight: 650;
        cursor: pointer;
        text-align: left;
        outline: none;
        box-shadow: none;
        transition: border-color .18s ease, background .18s ease;
    }

    /* No decorative underline on hover */
    .cat-custom-trigger:hover {
        border-color: var(--cat-border);
        box-shadow: none;
    }

    /* Open or selected dropdown: full green border */
    .cat-custom-select.open .cat-custom-trigger,
    .cat-custom-trigger:focus,
    .cat-custom-trigger:focus-visible {
        border: 1px solid var(--cat-green);
        outline: none;
        box-shadow: none;
    }

    .cat-custom-arrow {
        color: var(--cat-green);
        font-size: 13px;
        transition: transform .2s ease;
    }

    .cat-custom-select.open .cat-custom-arrow {
        transform: rotate(180deg);
    }

    .cat-custom-menu {
        position: absolute;
        z-index: 1000;
        top: calc(100% + 5px);
        left: 0;
        width: 100%;
        min-width: 160px;
        max-height: 230px;
        overflow-y: auto;
        padding: 4px;
        border: 1px solid var(--cat-border);
        border-radius: 6px;
        background: var(--cat-card);
        box-shadow: 0 8px 22px rgba(0, 0, 0, .12);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(-5px);
        transition: .16s ease;
    }

    .cat-custom-select.open .cat-custom-menu {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(0);
    }

    .cat-custom-option {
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
        color: var(--cat-text);
        font-size: 11px;
        text-align: left;
        cursor: pointer;
        transition: background .15s ease, color .15s ease;
    }

    /* Preserve green option hover and selection effects */
    .cat-custom-option:hover,
    .cat-custom-option.highlighted,
    .cat-custom-option.selected {
        background: var(--cat-soft);
        color: var(--cat-green);
    }

    .cat-custom-option.selected {
        font-weight: 750;
    }

    .cat-custom-check {
        color: var(--cat-green);
        font-weight: 900;
        min-width: 12px;
        text-align: center;
    }

    .cat-custom-option:focus-visible {
        outline: 1px solid var(--cat-green);
        outline-offset: 1px;
    }

    /* Table */
    .cat-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .cat-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
    }

    .cat-table th {
        padding: 9px;
        text-align: left;
        white-space: nowrap;
        background: var(--cat-bg);
        color: var(--cat-muted);
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: .07em;
        font-weight: 800;
    }

    .cat-table td {
        padding: 8px 9px;
        border-top: 1px solid var(--cat-border);
        color: var(--cat-text);
        font-size: 11px;
        vertical-align: middle;
    }

    .cat-table tbody tr {
        transition: background .15s ease;
    }

    .cat-table tbody tr:hover {
        background: var(--cat-bg);
    }

    .cat-item {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 160px;
    }

    .cat-thumb {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        border-radius: 5px;
        display: grid;
        place-items: center;
        overflow: hidden;
        background: var(--cat-soft);
        color: var(--cat-green);
        font-weight: 800;
        font-size: 12px;
    }

    .cat-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cat-item-name {
        font-weight: 750;
        color: var(--cat-text);
        font-size: 11px;
    }

    .cat-item-meta {
        color: var(--cat-muted);
        font-size: 9px;
        margin-top: 2px;
    }

    .cat-muted {
        color: var(--cat-muted);
    }

    .cat-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 7px;
        border-radius: 4px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
        background: var(--cat-soft);
        color: var(--cat-green);
    }

    .cat-badge.off {
        background: rgba(148, 163, 184, .14);
        color: var(--cat-muted);
    }

    .cat-badge.warning {
        background: rgba(245, 158, 11, .12);
        color: #b45309;
    }

    .cat-stock-value {
        font-weight: 800;
        color: var(--cat-text);
    }

    /* Actions stay in one horizontal row */
    .cat-table td:last-child {
        text-align: right;
        white-space: nowrap;
    }

    .cat-actions {
        display: inline-flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 5px !important;
        flex-wrap: nowrap !important;
        white-space: nowrap !important;
        width: auto !important;
    }

    .cat-actions form {
        display: inline-flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: center !important;
        flex: 0 0 auto !important;
        width: auto !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .cat-icon-btn,
    .cat-actions > a,
    .cat-actions form button {
        width: 29px !important;
        height: 29px !important;
        min-width: 29px !important;
        max-width: 29px !important;
        flex: 0 0 29px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 !important;
        margin: 0 !important;
        border-radius: 5px;
        border: 1px solid var(--cat-border);
        color: var(--cat-muted);
        background: var(--cat-card);
        text-decoration: none;
        cursor: pointer;
        line-height: 1 !important;
        font-size: 11px;
        box-sizing: border-box;
        transition: color .18s ease, background .18s ease, border-color .18s ease;
    }

    .cat-icon-btn:hover {
        color: var(--cat-green);
        background: var(--cat-soft);
        border-color: var(--cat-green);
    }

    .cat-icon-btn.delete:hover {
        color: #dc2626;
        background: rgba(220, 38, 38, .08);
        border-color: #dc2626;
    }

    /* Empty state */
    .cat-empty {
        text-align: center;
        padding: 30px 10px;
        color: var(--cat-muted);
    }

    .cat-empty-icon {
        width: 40px;
        height: 40px;
        margin: 0 auto 9px;
        border-radius: 7px;
        background: var(--cat-soft);
        color: var(--cat-green);
        display: grid;
        place-items: center;
        font-size: 18px;
    }

    .cat-empty p {
        font-size: 11px;
        margin: 5px 0 12px;
    }

    /* Pagination */
    .cat-pagination {
        padding: 8px 10px;
        border-top: 1px solid var(--cat-border);
    }

    .cat-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .cat-pagination svg {
        width: 14px;
        height: 14px;
    }

    .cat-pagination p {
        color: var(--cat-muted);
        font-size: 10px;
    }

    /* Alerts */
    .cat-alert {
        padding: 8px 10px;
        border-radius: 5px;
        margin-bottom: 9px;
        font-size: 11px;
    }

    .cat-alert.success {
        background: #dcfce7;
        color: #166534;
    }

    .cat-alert.error {
        background: #fee2e2;
        color: #991b1b;
    }

    /* Responsive */
    @media(max-width: 900px) {
        .cat-toolbar {
            align-items: flex-start;
        }

        .cat-filters {
            width: 100%;
        }
    }

    @media(max-width: 700px) {
        .catalogue-page {
            width: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }

        .cat-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px;
        }

        .cat-stat:last-child {
            grid-column: 1 / -1;
        }

        .cat-toolbar {
            padding: 9px;
        }

        .cat-filters {
            gap: 6px;
        }

        .cat-search {
            width: 100%;
            flex: 1 1 100%;
        }

        .cat-filters .cat-custom-select {
            flex: 1;
            min-width: 0;
        }

        .cat-btn {
            min-height: 33px;
        }
    }

    @media(max-width: 420px) {
        .cat-stats {
            gap: 6px;
        }

        .cat-stat {
            padding: 8px;
        }

        .cat-stat-value {
            font-size: 19px;
        }
    }
</style>

<div class="catalogue-page">

    {{-- Statistics --}}
    <div class="cat-stats">
        <div class="cat-stat">
            <div class="cat-stat-label">Total {{ $title }}</div>
            <div class="cat-stat-value">{{ number_format($total) }}</div>
            <div class="cat-stat-note">All registered {{ $type }}</div>
        </div>

        <div class="cat-stat">
            <div class="cat-stat-label">Active</div>
            <div class="cat-stat-value">{{ number_format($activeCount) }}</div>
            <div class="cat-stat-note">Currently enabled</div>
        </div>

        <div class="cat-stat">
            <div class="cat-stat-label">On this page</div>
            <div class="cat-stat-value">{{ number_format($items->count()) }}</div>
            <div class="cat-stat-note">Displayed records</div>
        </div>
    </div>

    {{-- Catalogue panel --}}
    <div class="cat-panel">

        <div class="cat-toolbar">
            <div>
                <div class="cat-toolbar-title">All {{ $title }}</div>
                <div class="cat-toolbar-sub">
                    Manage {{ $type }}.
                </div>
            </div>

            <form method="GET" action="{{ route($baseRoute . '.index') }}" class="cat-filters">

                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search {{ $type }}..."
                    class="cat-control cat-search"
                >

                @if($isProducts)
                    <select name="category" class="cat-control">
                        <option value="">All categories</option>
                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(request('category') == $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="brand" class="cat-control">
                        <option value="">All brands</option>
                        @foreach($brands as $brand)
                            <option
                                value="{{ $brand->id }}"
                                @selected(request('brand') == $brand->id)
                            >
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <select name="status" class="cat-control">
                    <option value="">All statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>

                <button type="submit" class="cat-btn">
                    <i class="fa-solid fa-filter"></i> Filter
                </button>

                @if(request()->hasAny(['search', 'category', 'brand', 'status']))
                    <a href="{{ route($baseRoute . '.index') }}" class="cat-btn cat-btn-light">
                        Clear
                    </a>
                @endif

            </form>
        </div>

        {{-- Records table --}}
        <div class="cat-table-wrap">
            <table class="cat-table">
                <thead>
                    <tr>
                        @if($isProducts)
                            <th>Product</th>
                            <th>SKU / Barcode</th>
                            <th>Category / Brand</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                        @elseif($isCategories)
                            <th>Category</th>
                            <th>Parent category</th>
                            <th>Products</th>
                            <th>Status</th>
                        @else
                            <th>Brand</th>
                            <th>Description</th>
                            <th>Products</th>
                            <th>Status</th>
                        @endif

                        <th style="text-align:right">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($items as $item)
                    <tr>

                        @if($isProducts)

                            {{-- Product --}}
                            <td>
                                <div class="cat-item">
                                    <div class="cat-thumb">
                                        @if($item->image_path)
                                            <img
                                                src="{{ route('tenant.product-image', [
                                                    'filename' => basename($item->image_path)
                                                ]) }}"
                                                alt="{{ $item->name }}"
                                                loading="lazy"
                                                decoding="async"
                                                onerror="this.style.display='none';"
                                            >
                                        @else
                                            {{ strtoupper(substr($item->name, 0, 1)) }}
                                        @endif
                                    </div>

                                    <div>
                                        <div class="cat-item-name">{{ $item->name }}</div>
                                        <div class="cat-item-meta">
                                            {{ ucfirst($item->unit ?? 'piece') }}
                                            @if(($item->product_type ?? 'goods') === 'service')
                                                · Service
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- SKU and barcode --}}
                            <td>
                                <div>{{ $item->sku ?: '—' }}</div>
                                <div class="cat-item-meta">
                                    {{ $item->barcode ?: '—' }}
                                </div>
                            </td>

                            {{-- Category and brand --}}
                            <td>
                                <div>{{ $item->category?->name ?? 'Uncategorised' }}</div>
                                <div class="cat-item-meta">
                                    {{ $item->brand?->name ?? '—' }}
                                </div>
                            </td>

                            {{-- Price --}}
                            <td>
                                <strong>{{ number_format((float)$item->price, 2) }}</strong>
                                <div class="cat-item-meta">
                                    Cost: {{ number_format((float)$item->cost, 2) }}
                                </div>
                            </td>

                            {{-- Branch-aware stock --}}
                            <td>
                                @if($item->track_stock)
                                    @php
                                        $hasBranchStock = isset($item->branch_stock);
                                        $displayStock = $hasBranchStock
                                            ? (float) $item->branch_stock
                                            : null;

                                        $reorderLevel = (int)($item->reorder_level ?? 0);
                                    @endphp

                                    @if($hasBranchStock)
                                        <span class="cat-stock-value">
                                            {{ number_format($displayStock) }}
                                        </span>

                                        <div class="cat-item-meta">
                                            Reorder at {{ number_format($reorderLevel) }}
                                        </div>

                                        @if($displayStock <= $reorderLevel)
                                            <span class="cat-badge warning">Low stock</span>
                                        @endif
                                    @else
                                        <span class="cat-muted">—</span>
                                    @endif
                                @else
                                    <span class="cat-muted">Not tracked</span>
                                @endif
                            </td>

                            {{-- Product status --}}
                            <td>
                                <span class="cat-badge {{ $item->active ? '' : 'off' }}">
                                    {{ $item->active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                        @elseif($isCategories)

                            {{-- Category --}}
                            <td>
                                <div class="cat-item">
                                    <div class="cat-thumb">
                                        @if($item->image_path)
                                            <img
                                                src="{{ asset('storage/' . $item->image_path) }}"
                                                alt="{{ $item->name }}"
                                                loading="lazy"
                                            >
                                        @else
                                            {{ strtoupper(substr($item->name, 0, 1)) }}
                                        @endif
                                    </div>

                                    <div>
                                        <div class="cat-item-name">{{ $item->name }}</div>
                                        <div class="cat-item-meta">{{ $item->slug }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $item->parent?->name ?? '—' }}</td>
                            <td>{{ number_format($item->products_count) }}</td>

                            <td>
                                <span class="cat-badge {{ $item->is_active ? '' : 'off' }}">
                                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                        @else

                            {{-- Brand --}}
                            <td>
                                <div class="cat-item">
                                    <div class="cat-thumb">
                                        @if($item->logo_path)
                                            <img
                                                src="{{ asset('storage/' . $item->logo_path) }}"
                                                alt="{{ $item->name }}"
                                                loading="lazy"
                                            >
                                        @else
                                            {{ strtoupper(substr($item->name, 0, 1)) }}
                                        @endif
                                    </div>

                                    <div>
                                        <div class="cat-item-name">{{ $item->name }}</div>
                                        <div class="cat-item-meta">{{ $item->slug }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="cat-muted">
                                {{ \Illuminate\Support\Str::limit($item->description ?: '—', 55) }}
                            </td>

                            <td>{{ number_format($item->products_count) }}</td>

                            <td>
                                <span class="cat-badge {{ $item->is_active ? '' : 'off' }}">
                                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                        @endif

                        {{-- Actions --}}
                        <td>
                            <div class="cat-actions">
                                <a
                                    href="{{ route($baseRoute . '.edit', $item) }}"
                                    class="cat-icon-btn"
                                    title="Edit"
                                    aria-label="Edit"
                                >
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route($baseRoute . '.destroy', $item) }}"
                                    onsubmit="return confirm('Are you sure you want to delete this {{ $singular }}?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="cat-icon-btn delete"
                                        title="Delete"
                                        aria-label="Delete"
                                    >
                                        <i class="fa-solid fa-delete-left"></i>
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="{{ $isProducts ? 7 : 5 }}">
                            <div class="cat-empty">
                                <div class="cat-empty-icon">⌕</div>
                                <strong>No {{ $type }} found</strong>

                                <p>
                                    Try changing your search or add your first {{ $singular }}.
                                </p>

                                <a href="{{ route($createRoute) }}" class="cat-btn">
                                    Add {{ $singular }}
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($items->hasPages())
            <div class="cat-pagination">
                {{ $items->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const selects = document.querySelectorAll('.cat-filters select');

    function closeAll(except = null) {
        document.querySelectorAll('.cat-custom-select.open').forEach(wrapper => {
            if (wrapper !== except) {
                wrapper.classList.remove('open');

                wrapper.querySelector('.cat-custom-trigger')
                    ?.setAttribute('aria-expanded', 'false');
            }
        });
    }

    selects.forEach(select => {
        if (select.dataset.customized === 'true') return;

        select.dataset.customized = 'true';

        const wrapper = document.createElement('div');
        wrapper.className = 'cat-custom-select';

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'cat-custom-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const label = document.createElement('span');

        const arrow = document.createElement('span');
        arrow.className = 'cat-custom-arrow';
        arrow.textContent = '▾';

        trigger.append(label, arrow);
        wrapper.appendChild(trigger);

        const menu = document.createElement('div');
        menu.className = 'cat-custom-menu';
        menu.setAttribute('role', 'listbox');

        wrapper.appendChild(menu);

        let highlighted = Math.max(select.selectedIndex, 0);

        function update() {
            const selected = select.options[select.selectedIndex];

            label.textContent = selected
                ? selected.textContent.trim()
                : '';

            menu.querySelectorAll('.cat-custom-option').forEach((button, index) => {
                const active = index === select.selectedIndex;

                button.classList.toggle('selected', active);
                button.classList.toggle('highlighted', index === highlighted);

                button.setAttribute(
                    'aria-selected',
                    active ? 'true' : 'false'
                );

                const check = button.querySelector('.cat-custom-check');

                if (check) {
                    check.textContent = active ? '✓' : '';
                }
            });
        }

        Array.from(select.options).forEach((option, index) => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'cat-custom-option';
            button.setAttribute('role', 'option');
            button.disabled = option.disabled;

            const text = document.createElement('span');
            text.textContent = option.textContent.trim();

            const check = document.createElement('span');
            check.className = 'cat-custom-check';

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
                menu.querySelectorAll('.cat-custom-option:not(:disabled)')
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
                    menu.querySelectorAll('.cat-custom-option')
                ).indexOf(options[nextIndex]);

                update();

                options[nextIndex]?.scrollIntoView({
                    block: 'nearest'
                });
            }

            if (event.key === 'Home' || event.key === 'End') {
                event.preventDefault();

                highlighted = event.key === 'Home'
                    ? Array.from(menu.querySelectorAll('.cat-custom-option'))
                        .indexOf(options[0])
                    : Array.from(menu.querySelectorAll('.cat-custom-option'))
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
        if (!event.target.closest('.cat-custom-select')) {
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
