
@extends('layouts.app')

@section('title', $title ?? 'Catalogue')
@section('page-heading', $title ?? 'Catalogue')

@section('content')

@php
    $editing = $item->exists;

    $baseRoute = 'catalogue.' . $type;

    $isProducts = $type === 'products';
    $isCategories = $type === 'categories';
    $isBrands = $type === 'brands';

    $imagePath = $isProducts || $isCategories
        ? $item->image_path
        : $item->logo_path;

    $uploadField = $isBrands ? 'logo' : 'image';

    $statusField = $isProducts ? 'active' : 'is_active';

    $statusValue = old(
        $statusField,
        $item->{$statusField} ?? true
    );

    $branchContext = app(\App\Support\BranchContext::class);

    $selectedBranch = $branchContext->branch();

    $isAllBranches = $branchContext->isAll();

    $selectedBranchName = $isAllBranches
        ? 'All Branches'
        : ($selectedBranch->name ?? 'Selected Branch');

    $productImageUrl = $isProducts
        ? $item->image_url
        : null;
@endphp

<style>
    /* =========================================================
       CATALOGUE FORM — TRANSACTIONS DESIGN STANDARD
    ========================================================= */

    .catalogue-form-page {
        --f-bg: #f8faf8;
        --f-card: #ffffff;
        --f-text: #17251d;
        --f-muted: #718078;
        --f-border: #dfe7e1;
        --f-border-strong: #cbd7ce;
        --f-soft: #f0f6f1;
        --f-green: #15803d;
        --f-green-dark: #166534;
        --f-green-hover: #f0fdf4;
        --f-green-selected: #ecfdf3;

        width: calc(100% + 16px);
        margin: 0 0 0 -8px !important;
        padding: 0 !important;
        max-width: none;
        min-width: 0;
        color: var(--f-text);
        box-sizing: border-box;
    }

    .catalogue-form-page *,
    .catalogue-form-page *::before,
    .catalogue-form-page *::after {
        box-sizing: border-box;
    }

    html.dark .catalogue-form-page,
    body.dark .catalogue-form-page,
    [data-theme="dark"] .catalogue-form-page {
        --f-bg: #111a14;
        --f-card: #17231b;
        --f-text: #e5eee8;
        --f-muted: #9aaba0;
        --f-border: #2b3b30;
        --f-border-strong: #405346;
        --f-soft: #1c3023;
        --f-green: #4ade80;
        --f-green-dark: #22c55e;
        --f-green-hover: #1b3323;
        --f-green-selected: #1d3b28;
    }

    /* Heading */

    .catalogue-form-page .form-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 16px;
    }

    .catalogue-form-page .form-title {
        color: var(--f-text);
        font-size: 20px;
        font-weight: 800;
        letter-spacing: -.035em;
        margin: 0;
    }

    .catalogue-form-page .form-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 0 12px;
        border: 1px solid var(--f-border);
        border-radius: 6px;
        background: var(--f-card);
        color: var(--f-text);
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: border-color .18s ease, color .18s ease,
                    background .18s ease;
    }

    .catalogue-form-page .form-back:hover {
        border-color: var(--f-green);
        background: var(--f-soft);
        color: var(--f-green);
    }

    /* Main card */

    .catalogue-form-page .form-card {
        background: var(--f-card);
        border: 1px solid var(--f-border);
        border-radius: 8px;
        overflow: visible;
    }

    .catalogue-form-page .form-card-head {
        padding: 14px 17px;
        border-bottom: 1px solid var(--f-border);
    }

    .catalogue-form-page .form-card-head strong {
        display: block;
        color: var(--f-text);
        font-size: 13px;
        font-weight: 800;
    }

    .catalogue-form-page .form-card-head span {
        display: block;
        color: var(--f-muted);
        font-size: 11px;
        margin-top: 4px;
    }

    .catalogue-form-page .form-body {
        padding: 18px;
    }

    .catalogue-form-page .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .catalogue-form-page .form-field {
        min-width: 0;
    }

    .catalogue-form-page .form-field.full {
        grid-column: 1 / -1;
    }

    .catalogue-form-page .form-label {
        display: block;
        color: var(--f-text);
        font-size: 11px;
        font-weight: 750;
        margin-bottom: 6px;
    }

    .catalogue-form-page .optional {
        color: var(--f-muted);
        font-weight: 500;
    }

    /* =========================================================
       INPUTS AND TEXTAREAS
       Neutral border normally.
       No green underline on hover.
       Full green border only when focused.
    ========================================================= */

    .catalogue-form-page .form-input,
    .catalogue-form-page .form-textarea {
        display: block;
        width: 100%;
        min-width: 0;
        min-height: 39px;
        padding: 9px 11px;
        border: 1px solid var(--f-border);
        border-radius: 6px;
        background: var(--f-card);
        color: var(--f-text);
        font: inherit;
        font-size: 12px;
        outline: none;
        box-shadow: none;
        transition: border-color .18s ease, background .18s ease;
    }

    .catalogue-form-page .form-textarea {
        min-height: 90px;
        resize: vertical;
    }

    /* Hover stays neutral */

    .catalogue-form-page .form-input:hover,
    .catalogue-form-page .form-textarea:hover {
        border-color: var(--f-border-strong);
        outline: none;
        box-shadow: none;
    }

    /* Selected/focused field gets a complete green border */

    .catalogue-form-page .form-input:focus,
    .catalogue-form-page .form-textarea:focus,
    .catalogue-form-page .form-input:focus-visible,
    .catalogue-form-page .form-textarea:focus-visible {
        border: 1px solid var(--f-green);
        outline: none;
        box-shadow: none;
    }

    .catalogue-form-page .form-input::placeholder,
    .catalogue-form-page .form-textarea::placeholder {
        color: var(--f-muted);
        opacity: .8;
    }

    .catalogue-form-page .form-input:disabled,
    .catalogue-form-page .form-textarea:disabled {
        opacity: .6;
        cursor: not-allowed;
        background: var(--f-bg);
    }

    .catalogue-form-page .form-hint {
        color: var(--f-muted);
        font-size: 10px;
        margin-top: 5px;
        line-height: 1.5;
    }

    .catalogue-form-page .form-error {
        color: #dc2626;
        font-size: 11px;
        margin-top: 5px;
    }

    .catalogue-form-page .form-section-title {
        grid-column: 1 / -1;
        color: var(--f-green);
        font-size: 10px;
        font-weight: 850;
        text-transform: uppercase;
        letter-spacing: .08em;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--f-border);
        margin-top: 5px;
    }

    /* =========================================================
       CUSTOM DROPDOWNS
    ========================================================= */

    .catalogue-form-page .custom-dropdown {
        position: relative;
        width: 100%;
        min-width: 0;
        z-index: 1;
    }

    .catalogue-form-page .custom-dropdown.is-open {
        z-index: 1000;
    }

    .catalogue-form-page .custom-dropdown-native {
        position: absolute !important;
        width: 1px !important;
        height: 1px !important;
        padding: 0 !important;
        margin: -1px !important;
        overflow: hidden !important;
        clip: rect(0, 0, 0, 0) !important;
        white-space: nowrap !important;
        border: 0 !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }

    .catalogue-form-page .custom-dropdown-trigger {
        width: 100%;
        min-height: 39px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 0 11px;
        border: 1px solid var(--f-border);
        border-radius: 6px;
        background: var(--f-card);
        color: var(--f-text);
        font: inherit;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
        outline: none;
        box-shadow: none;
        transition: border-color .18s ease, background .18s ease;
    }

    .catalogue-form-page .custom-dropdown-trigger:hover {
        border-color: var(--f-border-strong);
        background: var(--f-soft);
    }

    .catalogue-form-page .custom-dropdown-trigger:focus,
    .catalogue-form-page .custom-dropdown-trigger:focus-visible,
    .catalogue-form-page .custom-dropdown.is-open .custom-dropdown-trigger {
        border: 1px solid var(--f-green);
        outline: none;
        box-shadow: none;
    }

    .catalogue-form-page .custom-dropdown-value {
        display: block;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        color: var(--f-text);
    }

    .catalogue-form-page .custom-dropdown-value.is-placeholder {
        color: var(--f-muted);
        font-weight: 500;
    }

    .catalogue-form-page .custom-dropdown-arrow {
        width: 17px;
        height: 17px;
        flex: 0 0 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--f-muted);
        font-size: 11px;
        transition: transform .18s ease, color .18s ease;
    }

    .catalogue-form-page .custom-dropdown.is-open .custom-dropdown-arrow {
        transform: rotate(180deg);
        color: var(--f-green);
    }

    .catalogue-form-page .custom-dropdown-menu {
        position: absolute;
        top: calc(100% + 7px);
        left: 0;
        right: 0;
        z-index: 1001;
        display: none;
        max-height: 250px;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: 6px;
        border: 1px solid var(--f-border);
        border-radius: 8px;
        background: var(--f-card);
        box-shadow: 0 10px 24px rgba(15, 23, 42, .10);
        scrollbar-width: thin;
        scrollbar-color: var(--f-border-strong) transparent;
    }

    .catalogue-form-page .custom-dropdown.is-open .custom-dropdown-menu {
        display: block;
        animation: catalogueDropdownOpen .15s ease-out;
    }

    @keyframes catalogueDropdownOpen {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .catalogue-form-page .custom-dropdown-option {
        width: 100%;
        min-height: 37px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 10px;
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: var(--f-text);
        font: inherit;
        font-size: 12px;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
        outline: none;
        transition: background .16s ease, color .16s ease;
    }

    .catalogue-form-page .custom-dropdown-option:hover,
    .catalogue-form-page .custom-dropdown-option.is-highlighted {
        background: var(--f-green-hover);
        color: var(--f-green);
    }

    .catalogue-form-page .custom-dropdown-option.is-selected {
        background: var(--f-green-selected);
        color: var(--f-green);
        font-weight: 750;
    }

    .catalogue-form-page .custom-dropdown-option:focus-visible {
        outline: 1px solid var(--f-green);
        outline-offset: -1px;
    }

    .catalogue-form-page .custom-dropdown-option:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .catalogue-form-page .custom-dropdown-check {
        width: 16px;
        height: 16px;
        flex: 0 0 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--f-green);
        font-size: 12px;
        font-weight: 900;
        opacity: 0;
    }

    .catalogue-form-page .custom-dropdown-option.is-selected .custom-dropdown-check {
        opacity: 1;
    }

    .catalogue-form-page .custom-dropdown-native:disabled + .custom-dropdown-trigger {
        opacity: .55;
        cursor: not-allowed;
    }

    /* Checkboxes */

    .catalogue-form-page .form-checks {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .catalogue-form-page .form-check {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 11px;
        border: 1px solid var(--f-border);
        border-radius: 6px;
        background: var(--f-bg);
        color: var(--f-text);
        font-size: 11px;
        font-weight: 650;
        flex: 1 1 170px;
        cursor: pointer;
        transition: border-color .18s ease, background .18s ease;
    }

    .catalogue-form-page .form-check:hover {
        border-color: var(--f-green);
        background: var(--f-soft);
    }

    .catalogue-form-page .form-check input[type="checkbox"] {
        accent-color: var(--f-green);
        width: 15px;
        height: 15px;
        flex-shrink: 0;
        margin: 0;
        cursor: pointer;
    }

    /* Form actions */

    .catalogue-form-page .form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
        padding: 13px 17px;
        border-top: 1px solid var(--f-border);
        flex-wrap: wrap;
    }

    .catalogue-form-page .form-btn {
        min-height: 37px;
        padding: 0 15px;
        border-radius: 6px;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 750;
        cursor: pointer;
        text-decoration: none;
        transition: background .18s ease, border-color .18s ease,
                    color .18s ease;
    }

    .catalogue-form-page .form-btn-primary {
        background: var(--f-green);
        color: #fff;
    }

    .catalogue-form-page .form-btn-primary:hover {
        background: var(--f-green-dark);
        color: #fff;
    }

    .catalogue-form-page .form-btn-secondary {
        background: var(--f-card);
        color: var(--f-text);
        border-color: var(--f-border);
    }

    .catalogue-form-page .form-btn-secondary:hover {
        border-color: var(--f-green);
        background: var(--f-soft);
        color: var(--f-green);
    }

    /* Branch context */

    .catalogue-form-page .branch-context {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 11px 13px;
        margin-bottom: 15px;
        border: 1px solid color-mix(in srgb, var(--f-green) 30%, var(--f-border));
        border-radius: 8px;
        background: color-mix(in srgb, var(--f-green) 7%, var(--f-card));
    }

    .catalogue-form-page .branch-context-icon {
        width: 31px;
        height: 31px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 6px;
        background: color-mix(in srgb, var(--f-green) 15%, transparent);
        color: var(--f-green);
        font-size: 16px;
        font-weight: 800;
    }

    .catalogue-form-page .branch-context-content {
        min-width: 0;
    }

    .catalogue-form-page .branch-context-label {
        display: block;
        color: var(--f-muted);
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .08em;
        margin-bottom: 3px;
    }

    .catalogue-form-page .branch-context-name {
        display: block;
        color: var(--f-text);
        font-size: 12px;
        font-weight: 800;
    }

    /* Stock information */

    .catalogue-form-page .stock-notice {
        padding: 11px 13px;
        border: 1px solid var(--f-border);
        border-radius: 6px;
        background: var(--f-bg);
        color: var(--f-muted);
        font-size: 10px;
        line-height: 1.6;
    }

    .catalogue-form-page .stock-notice strong {
        color: var(--f-text);
    }

    /* =========================================================
       IMAGE UPLOADER
       Retains hover, drag-over, keyboard focus and preview states.
    ========================================================= */

    .catalogue-form-page .product-dropzone {
        position: relative;
        border: 2px dashed var(--f-border-strong);
        border-radius: 8px;
        padding: 22px 14px;
        background: var(--f-bg);
        text-align: center;
        cursor: pointer;
        transition: border-color .2s ease, background .2s ease,
                    transform .2s ease;
        outline: none;
        box-shadow: none;
    }

    .catalogue-form-page .product-dropzone:hover {
        border-color: var(--f-green);
        background: var(--f-soft);
    }

    .catalogue-form-page .product-dropzone.drag-over {
        border-color: var(--f-green);
        background: var(--f-green-hover);
        border-style: solid;
        transform: scale(1.005);
    }

    .catalogue-form-page .product-dropzone:focus-visible {
        border-color: var(--f-green);
        outline: 2px solid color-mix(in srgb, var(--f-green) 22%, transparent);
        outline-offset: 3px;
    }

    .catalogue-form-page .product-drop-icon {
        width: 42px;
        height: 42px;
        margin: 0 auto 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: color-mix(in srgb, var(--f-green) 12%, transparent);
        color: var(--f-green);
        font-size: 22px;
        font-weight: 800;
        transition: background .2s ease, transform .2s ease;
    }

    .catalogue-form-page .product-dropzone:hover .product-drop-icon {
        background: color-mix(in srgb, var(--f-green) 18%, transparent);
        transform: translateY(-2px);
    }

    .catalogue-form-page .product-drop-title {
        color: var(--f-text);
        font-size: 12px;
        font-weight: 800;
    }

    .catalogue-form-page .product-drop-hint {
        color: var(--f-muted);
        font-size: 10px;
        margin-top: 6px;
    }

    .catalogue-form-page .product-browse {
        display: inline-flex;
        margin-top: 11px;
        padding: 8px 14px;
        border-radius: 6px;
        background: var(--f-green);
        color: #fff;
        font-size: 11px;
        font-weight: 750;
        transition: background .18s ease, transform .18s ease;
    }

    .catalogue-form-page .product-dropzone:hover .product-browse {
        background: var(--f-green-dark);
        transform: translateY(-1px);
    }

    .catalogue-form-page .product-file-input {
        display: none !important;
    }

    .catalogue-form-page .product-image-preview {
        display: none;
        margin-top: 12px;
        padding: 12px;
        border: 1px solid var(--f-border);
        border-radius: 8px;
        background: var(--f-card);
        text-align: center;
        transition: border-color .2s ease, background .2s ease;
    }

    .catalogue-form-page .product-image-preview img {
        width: 135px;
        height: 135px;
        object-fit: contain;
        border-radius: 6px;
        border: 1px solid var(--f-border);
        background: #fff;
        padding: 5px;
    }

    .catalogue-form-page .product-image-name {
        color: var(--f-muted);
        font-size: 11px;
        margin-top: 8px;
        overflow-wrap: anywhere;
    }

    .catalogue-form-page .product-image-remove {
        display: inline-flex;
        margin-top: 9px;
        padding: 7px 11px;
        border: 1px solid var(--f-border);
        border-radius: 6px;
        background: var(--f-card);
        color: #dc2626;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: background .18s ease, border-color .18s ease;
    }

    .catalogue-form-page .product-image-remove:hover {
        background: #fef2f2;
        border-color: #fecaca;
    }

    /* File inputs used by category and brand forms */

    .catalogue-form-page input[type="file"].form-input {
        padding: 6px 8px;
        cursor: pointer;
    }

    .catalogue-form-page input[type="file"].form-input::file-selector-button {
        margin-right: 10px;
        padding: 6px 10px;
        border: 0;
        border-radius: 4px;
        background: var(--f-soft);
        color: var(--f-green);
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: background .18s ease;
    }

    .catalogue-form-page input[type="file"].form-input::file-selector-button:hover {
        background: var(--f-green-hover);
    }

    @media(max-width:650px) {
        .catalogue-form-page {
            width: 100%;
            margin: 0 !important;
            padding: 0 !important;
        }

        .catalogue-form-page .form-grid {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .catalogue-form-page .form-field.full,
        .catalogue-form-page .form-section-title {
            grid-column: 1;
        }

        .catalogue-form-page .form-body {
            padding: 14px;
        }

        .catalogue-form-page .form-card-head {
            padding: 13px 14px;
        }

        .catalogue-form-page .form-actions {
            padding: 12px 14px;
        }

        .catalogue-form-page .form-actions .form-btn {
            flex: 1;
        }

        .catalogue-form-page .form-heading {
            align-items: flex-start;
        }
    }
</style>

<div class="catalogue-form-page">

    <div class="form-heading">
        <div>
            <h1 class="form-title">
                {{ $editing ? 'Edit ' . rtrim($type, 's') : 'Add ' . rtrim($type, 's') }}
            </h1>
        </div>

        <a href="{{ route($baseRoute . '.index') }}" class="form-back">
            Back to {{ ucfirst($type) }}
        </a>
    </div>

    @if($isProducts)
        <div class="branch-context">
            <div class="branch-context-icon">
                <i class="fa-solid fa-code-branch"></i>
            </div>

            <div class="branch-context-content">
                <span class="branch-context-label">
                    Current branch selection
                </span>

                <span class="branch-context-name">
                    {{ $selectedBranchName }}
                </span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="form-error" style="margin-bottom:14px;">
            <ul style="padding-left:20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $editing
            ? route($baseRoute . '.update', $item)
            : route($baseRoute . '.store') }}"
        enctype="multipart/form-data"
        class="form-card"
    >
        @csrf

        @if($editing)
            @method('PUT')
        @endif

        <div class="form-card-head">
            <strong>
                {{ $editing ? 'Record information' : 'New record information' }}
            </strong>

            <span>
                Fields marked with * are required.
            </span>
        </div>

        <div class="form-body">
            <div class="form-grid">

                @if($isProducts)

                    <div class="form-section-title">
                        Basic information
                    </div>

                    <div class="form-field full">
                        <label class="form-label" for="name">
                            Product name *
                        </label>

                        <input
                            class="form-input"
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name', $item->name) }}"
                            required
                            maxlength="255"
                            placeholder="e.g. Premium cooking oil"
                        >

                        @error('name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="sku">
                            SKU <span class="optional">(optional)</span>
                        </label>

                        <input
                            class="form-input"
                            id="sku"
                            name="sku"
                            value="{{ old('sku', $item->sku) }}"
                            maxlength="100"
                            placeholder="e.g. PROD-001"
                        >

                        @error('sku')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="barcode">
                            Barcode <span class="optional">(optional)</span>
                        </label>

                        <input
                            class="form-input"
                            id="barcode"
                            name="barcode"
                            value="{{ old('barcode', $item->barcode) }}"
                            maxlength="100"
                            placeholder="Scan or enter barcode"
                        >

                        @error('barcode')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="category_id">
                            Category
                        </label>

                        <select class="form-select" id="category_id" name="category_id">
                            <option value="">Select category</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id', $item->category_id) == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="brand_id">
                            Brand
                        </label>

                        <select class="form-select" id="brand_id" name="brand_id">
                            <option value="">Select brand</option>

                            @foreach($brands as $brand)
                                <option
                                    value="{{ $brand->id }}"
                                    @selected(old('brand_id', $item->brand_id) == $brand->id)
                                >
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('brand_id')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field full">
                        <label class="form-label" for="description">
                            Description
                        </label>

                        <textarea
                            class="form-textarea"
                            id="description"
                            name="description"
                            placeholder="Describe this product..."
                        >{{ old('description', $item->description) }}</textarea>

                        @error('description')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-section-title">
                        Pricing and product type
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="price">
                            Selling price (KES) *
                        </label>

                        <input
                            class="form-input"
                            id="price"
                            type="number"
                            name="price"
                            min="0"
                            step="0.01"
                            required
                            value="{{ old('price', $item->price) }}"
                            placeholder="0.00"
                        >

                        @error('price')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="cost">
                            Cost price (KES)
                        </label>

                        <input
                            class="form-input"
                            id="cost"
                            type="number"
                            name="cost"
                            min="0"
                            step="0.01"
                            value="{{ old('cost', $item->cost ?? 0) }}"
                            placeholder="0.00"
                        >

                        @error('cost')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="wholesale_price">
                            Wholesale price (KES)
                        </label>

                        <input
                            class="form-input"
                            id="wholesale_price"
                            type="number"
                            name="wholesale_price"
                            min="0"
                            step="0.01"
                            value="{{ old('wholesale_price', $item->wholesale_price ?? 0) }}"
                            placeholder="0.00"
                        >

                        @error('wholesale_price')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="unit">
                            Unit *
                        </label>

                        <select class="form-select" id="unit" name="unit" required>
                            @foreach([
                                'piece',
                                'packet',
                                'box',
                                'carton',
                                'kg',
                                'gram',
                                'litre',
                                'ml',
                                'metre',
                                'dozen',
                                'pair',
                                'service'
                            ] as $unit)
                                <option
                                    value="{{ $unit }}"
                                    @selected(old('unit', $item->unit ?? 'piece') === $unit)
                                >
                                    {{ ucfirst($unit) }}
                                </option>
                            @endforeach
                        </select>

                        @error('unit')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="product_type">
                            Product type *
                        </label>

                        <select
                            class="form-select"
                            id="product_type"
                            name="product_type"
                            required
                        >
                            <option
                                value="goods"
                                @selected(old('product_type', $item->product_type ?? 'goods') === 'goods')
                            >
                                Physical goods
                            </option>

                            <option
                                value="service"
                                @selected(old('product_type', $item->product_type ?? 'goods') === 'service')
                            >
                                Service
                            </option>
                        </select>

                        @error('product_type')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-section-title">
                        Inventory management
                    </div>

                    <input
                        type="hidden"
                        name="stock"
                        value="{{ old('stock', $item->stock ?? 0) }}"
                    >

                    <div class="form-field full">
                        <label class="form-label" for="reorder_level">
                            Low-stock alert level
                        </label>

                        <input
                            class="form-input"
                            id="reorder_level"
                            type="number"
                            name="reorder_level"
                            min="0"
                            step="1"
                            value="{{ old('reorder_level', $item->reorder_level ?? 0) }}"
                        >

                        <div class="form-hint">
                            Configure the reorder threshold used by your inventory workflow.
                        </div>

                        @error('reorder_level')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-section-title">
                        Product image
                    </div>

                    <div class="form-field full">
                        <label class="form-label">
                            Product image
                            <span class="optional">(maximum 2 MB)</span>
                        </label>

                        <div
                            class="product-dropzone"
                            id="productDropzone"
                            tabindex="0"
                            role="button"
                            aria-label="Choose or drop a product image"
                        >
                            <div class="product-drop-icon">↑</div>

                            <div class="product-drop-title">
                                Drag and drop your product image here
                            </div>

                            <div class="product-drop-hint">
                                JPG, JPEG, PNG or WEBP
                            </div>

                            <span class="product-browse">
                                Browse images
                            </span>

                            <input
                                type="file"
                                name="image"
                                id="productImageInput"
                                class="product-file-input"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            >
                        </div>

                        <div
                            class="product-image-preview"
                            id="productImagePreview"
                            style="{{ $imagePath ? 'display:block' : '' }}"
                        >
                            <img
                                id="productPreviewImage"
                                src="{{ $productImageUrl ?? '' }}"
                                alt="Product image preview"
                                style="{{ $imagePath ? '' : 'display:none' }}"
                                onerror="this.style.display='none';"
                            >

                            <div
                                class="product-image-name"
                                id="productImageName"
                            >
                                {{ $imagePath ? 'Current product image' : '' }}
                            </div>

                            <button
                                type="button"
                                class="product-image-remove"
                                id="removeProductImage"
                            >
                                Clear selected image
                            </button>
                        </div>

                        <div class="form-error" id="productImageError"></div>

                        @error('image')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-section-title">
                        Tax and product settings
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="tax_rate">
                            Tax rate (%)
                        </label>

                        <input
                            class="form-input"
                            id="tax_rate"
                            type="number"
                            name="tax_rate"
                            min="0"
                            max="100"
                            step="0.01"
                            value="{{ old('tax_rate', $item->tax_rate ?? 0) }}"
                            placeholder="0.00"
                        >

                        @error('tax_rate')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field full">
                        <div class="form-checks">

                            <label class="form-check">
                                <input type="hidden" name="track_stock" value="0">

                                <input
                                    type="checkbox"
                                    name="track_stock"
                                    value="1"
                                    @checked(old('track_stock', $item->track_stock ?? true))
                                >

                                Track stock levels
                            </label>

                            <label class="form-check">
                                <input type="hidden" name="is_taxable" value="0">

                                <input
                                    type="checkbox"
                                    name="is_taxable"
                                    value="1"
                                    @checked(old('is_taxable', $item->is_taxable ?? false))
                                >

                                Apply tax to this product
                            </label>

                            <label class="form-check">
                                <input type="hidden" name="active" value="0">

                                <input
                                    type="checkbox"
                                    name="active"
                                    value="1"
                                    @checked($statusValue)
                                >

                                Product is active
                            </label>

                        </div>
                    </div>

                @elseif($isCategories)

                    <div class="form-section-title">
                        Category information
                    </div>

                    <div class="form-field full">
                        <label class="form-label" for="name">
                            Category name *
                        </label>

                        <input
                            class="form-input"
                            id="name"
                            type="text"
                            name="name"
                            required
                            maxlength="150"
                            value="{{ old('name', $item->name) }}"
                            placeholder="e.g. Beverages"
                        >

                        @error('name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field full">
                        <label class="form-label" for="parent_id">
                            Parent category
                            <span class="optional">(optional)</span>
                        </label>

                        <select class="form-select" id="parent_id" name="parent_id">
                            <option value="">No parent category</option>

                            @foreach($categories as $category)
                                @if($category->id !== $item->id)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected(old('parent_id', $item->parent_id) == $category->id)
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="form-field full">
                        <label class="form-label" for="description">
                            Description
                        </label>

                        <textarea
                            class="form-textarea"
                            id="description"
                            name="description"
                            placeholder="What products belong in this category?"
                        >{{ old('description', $item->description) }}</textarea>
                    </div>

                    <div class="form-field full">
                        <label class="form-label">
                            Category image
                            <span class="optional">(maximum 2 MB)</span>
                        </label>

                        <div class="form-field">
                            @if($imagePath)
                                <img
                                    class="product-image-preview"
                                    style="display:block;width:100px;height:100px;object-fit:cover;"
                                    src="{{ asset('storage/' . $imagePath) }}"
                                    alt="Current category image"
                                >
                            @endif

                            <input
                                class="form-input"
                                type="file"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                            >
                        </div>
                    </div>

                    <div class="form-field full">
                        <div class="form-checks">
                            <label class="form-check">
                                <input type="hidden" name="is_active" value="0">

                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    @checked($statusValue)
                                >

                                Category is active
                            </label>
                        </div>
                    </div>

                @else

                    <div class="form-section-title">
                        Brand information
                    </div>

                    <div class="form-field full">
                        <label class="form-label" for="name">
                            Brand name *
                        </label>

                        <input
                            class="form-input"
                            id="name"
                            type="text"
                            name="name"
                            required
                            maxlength="150"
                            value="{{ old('name', $item->name) }}"
                            placeholder="e.g. Coca-Cola"
                        >

                        @error('name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-field full">
                        <label class="form-label" for="description">
                            Description
                        </label>

                        <textarea
                            class="form-textarea"
                            id="description"
                            name="description"
                            placeholder="Tell customers about this brand..."
                        >{{ old('description', $item->description) }}</textarea>
                    </div>

                    <div class="form-field full">
                        <label class="form-label">
                            Brand logo
                            <span class="optional">(maximum 2 MB)</span>
                        </label>

                        @if($imagePath)
                            <img
                                class="product-image-preview"
                                style="display:block;width:100px;height:100px;object-fit:contain;"
                                src="{{ asset('storage/' . $imagePath) }}"
                                alt="Current brand logo"
                            >
                        @endif

                        <input
                            class="form-input"
                            type="file"
                            name="logo"
                            accept="image/jpeg,image/png,image/webp"
                        >
                    </div>

                    <div class="form-field full">
                        <div class="form-checks">
                            <label class="form-check">
                                <input type="hidden" name="is_active" value="0">

                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    @checked($statusValue)
                                >

                                Brand is active
                            </label>
                        </div>
                    </div>

                @endif

            </div>
        </div>

        <div class="form-actions">
            <a
                href="{{ route($baseRoute . '.index') }}"
                class="form-btn form-btn-secondary"
            >
                Cancel
            </a>

            <button type="submit" class="form-btn form-btn-primary">
                {{ $editing ? 'Save changes' : 'Create ' . rtrim($type, 's') }}
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Custom dropdown system
    |--------------------------------------------------------------------------
    */

    const page = document.querySelector('.catalogue-form-page');

    if (!page) {
        return;
    }

    const dropdowns = [];

    function closeDropdown(dropdown, returnFocus = false) {
        if (!dropdown) {
            return;
        }

        dropdown.wrapper.classList.remove('is-open');
        dropdown.trigger.setAttribute('aria-expanded', 'false');

        dropdown.options.forEach(function (option) {
            option.classList.remove('is-highlighted');
        });

        if (returnFocus) {
            dropdown.trigger.focus();
        }
    }

    function closeAllDropdowns(except = null) {
        dropdowns.forEach(function (dropdown) {
            if (dropdown !== except) {
                closeDropdown(dropdown);
            }
        });
    }

    function getEnabledOptions(dropdown) {
        return dropdown.options.filter(function (option) {
            return !option.disabled;
        });
    }

    function highlightOption(dropdown, index) {
        const enabled = getEnabledOptions(dropdown);

        if (!enabled.length) {
            return;
        }

        index = Math.max(0, Math.min(index, enabled.length - 1));

        dropdown.options.forEach(function (option) {
            option.classList.remove('is-highlighted');
        });

        const option = enabled[index];

        option.classList.add('is-highlighted');

        option.scrollIntoView({
            block: 'nearest'
        });

        dropdown.highlightedIndex = index;
    }

    function refreshDropdown(dropdown) {
        const select = dropdown.select;
        const selectedOption = select.options[select.selectedIndex];

        dropdown.value.textContent = selectedOption
            ? selectedOption.textContent.trim()
            : '';

        dropdown.value.classList.toggle(
            'is-placeholder',
            !select.value
        );

        dropdown.options.forEach(function (button) {
            const selected = button.dataset.value === select.value;

            button.classList.toggle('is-selected', selected);

            button.setAttribute(
                'aria-selected',
                selected ? 'true' : 'false'
            );
        });

        dropdown.trigger.disabled = select.disabled;
    }

    function selectDropdownOption(dropdown, value) {
        const select = dropdown.select;

        const matchingOption = Array.from(select.options).find(function (option) {
            return option.value === value && !option.disabled;
        });

        if (!matchingOption) {
            return;
        }

        select.value = value;

        select.dispatchEvent(new Event('change', {
            bubbles: true
        }));

        refreshDropdown(dropdown);
        closeDropdown(dropdown, true);
    }

    function openDropdown(dropdown) {
        if (dropdown.select.disabled) {
            return;
        }

        closeAllDropdowns(dropdown);

        dropdown.wrapper.classList.add('is-open');
        dropdown.trigger.setAttribute('aria-expanded', 'true');

        const enabled = getEnabledOptions(dropdown);

        const selectedIndex = enabled.findIndex(function (option) {
            return option.dataset.value === dropdown.select.value;
        });

        highlightOption(
            dropdown,
            selectedIndex >= 0 ? selectedIndex : 0
        );
    }

    function buildDropdown(select) {
        if (select.dataset.customDropdownInitialized === 'true') {
            return;
        }

        select.dataset.customDropdownInitialized = 'true';

        const wrapper = document.createElement('div');
        wrapper.className = 'custom-dropdown';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'custom-dropdown-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const value = document.createElement('span');
        value.className = 'custom-dropdown-value';

        const arrow = document.createElement('span');
        arrow.className = 'custom-dropdown-arrow';
        arrow.innerHTML = '<i class="fa-solid fa-chevron-down"></i>';

        trigger.appendChild(value);
        trigger.appendChild(arrow);

        const menu = document.createElement('div');
        menu.className = 'custom-dropdown-menu';
        menu.setAttribute('role', 'listbox');

        const options = [];

        Array.from(select.options).forEach(function (nativeOption) {
            const optionButton = document.createElement('button');

            optionButton.type = 'button';
            optionButton.className = 'custom-dropdown-option';
            optionButton.setAttribute('role', 'option');
            optionButton.dataset.value = nativeOption.value;
            optionButton.disabled = nativeOption.disabled;

            const optionText = document.createElement('span');
            optionText.textContent = nativeOption.textContent.trim();

            const check = document.createElement('span');
            check.className = 'custom-dropdown-check';
            check.innerHTML = '<i class="fa-solid fa-check"></i>';

            optionButton.appendChild(optionText);
            optionButton.appendChild(check);

            optionButton.addEventListener('click', function () {
                selectDropdownOption(
                    dropdown,
                    nativeOption.value
                );
            });

            menu.appendChild(optionButton);
            options.push(optionButton);
        });

        const dropdown = {
            select: select,
            wrapper: wrapper,
            trigger: trigger,
            value: value,
            menu: menu,
            options: options,
            highlightedIndex: 0
        };

        dropdowns.push(dropdown);

        select.classList.add('custom-dropdown-native');

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);
        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);

        trigger.addEventListener('click', function () {
            if (wrapper.classList.contains('is-open')) {
                closeDropdown(dropdown);
            } else {
                openDropdown(dropdown);
            }
        });

        trigger.addEventListener('keydown', function (event) {
            const enabled = getEnabledOptions(dropdown);

            if (!enabled.length) {
                return;
            }

            const isOpen = wrapper.classList.contains('is-open');

            if (event.key === 'ArrowDown') {
                event.preventDefault();

                if (!isOpen) {
                    openDropdown(dropdown);
                } else {
                    highlightOption(
                        dropdown,
                        dropdown.highlightedIndex + 1
                    );
                }
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();

                if (!isOpen) {
                    openDropdown(dropdown);
                } else {
                    highlightOption(
                        dropdown,
                        dropdown.highlightedIndex - 1
                    );
                }
            }

            if (event.key === 'Home' && isOpen) {
                event.preventDefault();
                highlightOption(dropdown, 0);
            }

            if (event.key === 'End' && isOpen) {
                event.preventDefault();
                highlightOption(dropdown, enabled.length - 1);
            }

            if (
                (event.key === 'Enter' || event.key === ' ') &&
                !isOpen
            ) {
                event.preventDefault();
                openDropdown(dropdown);
            } else if (
                (event.key === 'Enter' || event.key === ' ') &&
                isOpen
            ) {
                event.preventDefault();

                const highlighted = enabled[dropdown.highlightedIndex];

                if (highlighted) {
                    selectDropdownOption(
                        dropdown,
                        highlighted.dataset.value
                    );
                }
            }

            if (event.key === 'Escape' && isOpen) {
                event.preventDefault();
                closeDropdown(dropdown, true);
            }

            if (event.key === 'Tab') {
                closeDropdown(dropdown);
            }
        });

        select.addEventListener('change', function () {
            refreshDropdown(dropdown);
        });

        refreshDropdown(dropdown);
    }

    page.querySelectorAll('select.form-select').forEach(buildDropdown);

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.catalogue-form-page .custom-dropdown')) {
            closeAllDropdowns();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            dropdowns.forEach(function (dropdown) {
                if (dropdown.wrapper.classList.contains('is-open')) {
                    closeDropdown(dropdown, true);
                }
            });
        }
    });

    const form = page.querySelector('form');

    if (form) {
        form.addEventListener('reset', function () {
            setTimeout(function () {
                dropdowns.forEach(refreshDropdown);
            }, 0);
        });
    }

    dropdowns.forEach(function (dropdown) {
        if (!dropdown.select.validity.valid) {
            dropdown.trigger.setAttribute('aria-invalid', 'true');
        }

        dropdown.select.addEventListener('invalid', function () {
            openDropdown(dropdown);
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Product image uploader
    |--------------------------------------------------------------------------
    */

    const dropzone = document.getElementById('productDropzone');
    const input = document.getElementById('productImageInput');
    const preview = document.getElementById('productImagePreview');
    const previewImage = document.getElementById('productPreviewImage');
    const imageName = document.getElementById('productImageName');
    const removeButton = document.getElementById('removeProductImage');
    const error = document.getElementById('productImageError');

    if (dropzone && input) {

        const currentImage = @json($productImageUrl);

        let previewUrl = null;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        function showError(message = '') {
            if (error) {
                error.textContent = message;
            }
        }

        function selectImage(file) {
            showError();

            if (!file) {
                return;
            }

            if (!allowedTypes.includes(file.type)) {
                showError('Please select a JPG, PNG or WEBP image.');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                showError('The image must not exceed 2 MB.');
                return;
            }

            const transfer = new DataTransfer();

            transfer.items.add(file);

            input.files = transfer.files;

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);

            previewImage.src = previewUrl;
            previewImage.style.display = 'inline-block';

            imageName.textContent = file.name;

            preview.style.display = 'block';
        }

        dropzone.addEventListener('click', function (event) {
            if (event.target === input) {
                return;
            }

            input.click();
        });

        dropzone.addEventListener('keydown', function (event) {
            if (event.target !== dropzone) {
                return;
            }

            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                input.click();
            }
        });

        input.addEventListener('change', function () {
            if (this.files.length) {
                selectImage(this.files[0]);
            }
        });

        ['dragenter', 'dragover'].forEach(function (eventName) {
            dropzone.addEventListener(eventName, function (event) {
                event.preventDefault();
                event.stopPropagation();

                dropzone.classList.add('drag-over');
            });
        });

        ['dragleave', 'dragend'].forEach(function (eventName) {
            dropzone.addEventListener(eventName, function (event) {
                event.preventDefault();

                if (
                    event.relatedTarget &&
                    dropzone.contains(event.relatedTarget)
                ) {
                    return;
                }

                dropzone.classList.remove('drag-over');
            });
        });

        dropzone.addEventListener('drop', function (event) {
            event.preventDefault();
            event.stopPropagation();

            dropzone.classList.remove('drag-over');

            const files = event.dataTransfer.files;

            if (files.length) {
                selectImage(files[0]);
            }
        });

        if (removeButton) {
            removeButton.addEventListener('click', function () {
                input.value = '';

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                showError();

                if (currentImage) {
                    previewImage.src = currentImage;
                    previewImage.style.display = 'inline-block';

                    imageName.textContent = 'Current product image';

                    preview.style.display = 'block';
                } else {
                    previewImage.src = '';
                    previewImage.style.display = 'none';

                    imageName.textContent = '';

                    preview.style.display = 'none';
                }
            });
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Product type and stock tracking
    |--------------------------------------------------------------------------
    */

    const productType = document.getElementById('product_type');

    const trackStock = document.querySelector(
        'input[name="track_stock"][type="checkbox"]'
    );

    function updateProductType() {
        if (!productType || !trackStock) {
            return;
        }

        if (productType.value === 'service') {
            trackStock.checked = false;
            trackStock.disabled = true;
        } else {
            trackStock.disabled = false;
        }
    }

    if (productType) {
        productType.addEventListener('change', updateProductType);
        updateProductType();
    }

});
</script>

@endsection
