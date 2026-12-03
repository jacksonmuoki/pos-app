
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
        --stock-bg: #f0fdf4;
        --stock-brand: #16a34a;
        --stock-dark: #166534;
        --stock-soft: #dcfce7;
        --stock-border: #d1fae5;
        --stock-text: #14532d;
        --stock-muted: #64748b;
        --stock-radius: 14px;
        color: var(--stock-text);
        font-size: 12px;
    }

    .stock-page * {
        box-sizing: border-box;
    }

    .stock-page .stock-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .stock-page .stock-title {
        margin: 0;
        color: #14532d;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .stock-page .stock-subtitle {
        margin: 5px 0 0;
        color: var(--stock-muted);
        font-size: 12px;
    }

    .stock-page .stock-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .stock-page .stock-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        min-height: 38px;
        padding: 0 15px;
        border-radius: 8px;
        border: 1px solid var(--stock-border);
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .stock-page .stock-btn-primary {
        background: var(--stock-brand);
        border-color: var(--stock-brand);
        color: white;
    }

    .stock-page .stock-btn-primary:hover {
        background: var(--stock-dark);
        border-color: var(--stock-dark);
        color: white;
    }

    .stock-page .stock-btn-light {
        background: white;
        color: var(--stock-dark);
    }

    .stock-page .stock-btn-light:hover {
        background: var(--stock-soft);
    }

    .stock-page .stock-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 19px;
    }

    .stock-page .stock-stat {
        background: white;
        border: 1px solid var(--stock-border);
        border-radius: var(--stock-radius);
        padding: 16px;
        box-shadow: 0 2px 8px rgba(5, 46, 22, .035);
    }

    .stock-page .stock-stat-label {
        color: var(--stock-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .stock-page .stock-stat-value {
        display: block;
        margin-top: 8px;
        color: var(--stock-dark);
        font-size: 23px;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .stock-page .stock-stat-note {
        display: block;
        margin-top: 4px;
        color: var(--stock-muted);
        font-size: 10px;
    }

    .stock-page .stock-stat-warning .stock-stat-value {
        color: #d97706;
    }

    .stock-page .stock-card {
        background: white;
        border: 1px solid var(--stock-border);
        border-radius: var(--stock-radius);
        box-shadow: 0 2px 8px rgba(5, 46, 22, .035);
        overflow: hidden;
    }

    .stock-page .stock-card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 17px 18px;
        border-bottom: 1px solid #ecfdf5;
    }

    .stock-page .stock-card-heading h3 {
        margin: 0;
        color: var(--stock-dark);
        font-size: 14px;
        font-weight: 800;
    }

    .stock-page .stock-card-heading p {
        margin: 4px 0 0;
        color: var(--stock-muted);
        font-size: 10px;
    }

    .stock-page .stock-filter {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        padding: 15px 18px;
        background: #fbfffc;
        border-bottom: 1px solid #ecfdf5;
    }

    .stock-page .stock-input,
    .stock-page .stock-select {
        height: 39px;
        min-width: 150px;
        padding: 0 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: white;
        color: #334155;
        font-size: 11px;
        outline: none;
    }

    .stock-page .stock-search {
        flex: 1;
        min-width: 210px;
    }

    .stock-page .stock-input:focus,
    .stock-page .stock-select:focus {
        border-color: var(--stock-brand);
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .10);
    }

    .stock-page .stock-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .stock-page .stock-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .stock-page .stock-table thead {
        background: #f0fdf4;
    }

    .stock-page .stock-table th {
        padding: 13px 16px;
        color: #166534;
        font-size: 10px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .45px;
        border-bottom: 1px solid #d1fae5;
    }

    .stock-page .stock-table td {
        padding: 14px 16px;
        color: #334155;
        font-size: 11px;
        border-bottom: 1px solid #f1f5f9;
    }

    .stock-page .stock-table tbody tr {
        transition: background .15s ease;
    }

    .stock-page .stock-table tbody tr:hover {
        background: #f7fef8;
    }

    .stock-page .product-name {
        color: #14532d;
        font-weight: 700;
    }

    .stock-page .product-category {
        color: var(--stock-muted);
        font-size: 10px;
    }

    .stock-page .stock-quantity {
        font-size: 12px;
        font-weight: 800;
    }

    .stock-page .stock-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: 800;
    }

    .stock-page .stock-pill-good {
        background: #dcfce7;
        color: #166534;
    }

    .stock-page .stock-pill-low {
        background: #fef3c7;
        color: #92400e;
    }

    .stock-page .stock-pill-out {
        background: #fee2e2;
        color: #991b1b;
    }

    .stock-page .stock-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: var(--stock-muted) !important;
    }

    .stock-page .stock-empty strong {
        display: block;
        margin-bottom: 5px;
        color: var(--stock-dark);
        font-size: 13px;
    }

    .stock-page .stock-pagination {
        padding: 15px 18px;
        border-top: 1px solid #ecfdf5;
    }

    .stock-page .stock-pagination nav {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .stock-page .stock-pagination svg {
        width: 16px;
        height: 16px;
    }

    .stock-page .stock-alert {
        margin-bottom: 15px;
        padding: 11px 14px;
        border-radius: 8px;
        font-size: 11px;
    }

    .stock-page .stock-alert-success {
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .stock-page .stock-alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    @media (min-width: 768px) {
        .stock-page .stock-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .stock-page .stock-title {
            font-size: 18px;
        }

        .stock-page .stock-filter {
            align-items: stretch;
        }

        .stock-page .stock-search,
        .stock-page .stock-select {
            width: 100%;
            min-width: 100%;
        }

        .stock-page .stock-filter .stock-btn {
            flex: 1;
        }
    }
</style>

<div class="stock-page">

    {{-- Page heading --}}
    <div class="stock-header">
        <div>
            
        </div>

        <div class="stock-actions">
            <a href="{{ route('suppliers.index') }}" class="stock-btn stock-btn-light">
                Suppliers
            </a>

            <a href="{{ route('adjustments.index') }}" class="stock-btn stock-btn-primary">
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
          
        </div>

        <div class="stock-stat stock-stat-warning">
            <span class="stock-stat-label">Low / Reorder Stock</span>
            <strong class="stock-stat-value">
                {{ number_format($lowStockCount) }}
            </strong>
        </div>

    </div>

    {{-- Stock table --}}
    <div class="stock-card">

        <div class="stock-card-heading">
            <div>
                <h3>Product Stock Overview</h3>
                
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
                Search
            </button>

            <a href="{{ route('stock.index') }}" class="stock-btn stock-btn-light">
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
                {{ $products->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
