@extends('layouts.app')

@section('title', 'Company Branches')
@section('page-heading', 'Company Branches')

@section('content')

@php
    $totalBranches = $totalBranches ?? $branches->total();
    $activeBranches = $activeBranches ?? 0;
    $inactiveBranches = $inactiveBranches ?? 0;
    $mainBranch = $mainBranch ?? null;
@endphp

<style>
.branch-page {
    --br-bg: var(--background, #f8fafc);
    --br-card: var(--surface, #ffffff);
    --br-text: var(--text, #0f172a);
    --br-muted: var(--muted, #64748b);
    --br-border: var(--border, #e2e8f0);
    --br-primary: #15803d;
    --br-primary-dark: #14532d;
    --br-soft: #dcfce7;

    width: calc(100% + 16px);
    margin: 0 0 0 -8px !important;
    padding: 0 !important;
    max-width: none;
    min-width: 0;

    color: var(--br-text);
    font-family: Inter, system-ui, sans-serif;
}

.branch-page *,
.branch-page *::before,
.branch-page *::after {
    box-sizing: border-box;
}

/* Header */

.branch-page .br-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 18px;
}

.branch-page .br-title {
    font-size: 21px;
    font-weight: 800;
    letter-spacing: -.5px;
    margin: 0;
}

.branch-page .br-subtitle {
    color: var(--br-muted);
    font-size: 12px;
    margin-top: 5px;
}

/* Buttons */

.branch-page .br-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    min-height: 38px;
    padding: 9px 14px;
    border-radius: 8px;
    text-decoration: none;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    border: 1px solid var(--br-border);
    cursor: pointer;
    transition: background .15s ease, border-color .15s ease, color .15s ease;
}

.branch-page .br-btn-primary {
    background: var(--br-primary);
    color: #fff;
    border-color: var(--br-primary);
}

.branch-page .br-btn-primary:hover {
    background: var(--br-primary-dark);
    border-color: var(--br-primary-dark);
    color: #fff;
}

.branch-page .br-btn-light {
    color: var(--br-text);
    background: var(--br-card);
}

.branch-page .br-btn-light:hover {
    border-color: var(--br-primary);
    color: var(--br-primary);
    background: rgba(21,128,61,.045);
}

/* Statistics */

.branch-page .br-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 18px;
}

.branch-page .br-stat {
    background: var(--br-card);
    border: 1px solid var(--br-border);
    border-radius: 11px;
    padding: 15px;
    min-width: 0;
}

.branch-page .br-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.branch-page .br-stat-label {
    color: var(--br-muted);
    font-size: 11px;
    font-weight: 650;
}

.branch-page .br-stat-icon {
    width: 33px;
    height: 33px;
    display: grid;
    place-items: center;
    border-radius: 8px;
    background: var(--br-soft);
    color: var(--br-primary-dark);
    font-size: 15px;
}

.branch-page .br-stat-value {
    font-size: 24px;
    font-weight: 800;
    margin-top: 10px;
    letter-spacing: -.5px;
    overflow-wrap: anywhere;
}

.branch-page .br-stat-note {
    font-size: 10px;
    color: var(--br-muted);
    margin-top: 4px;
}

/* Main panel */

.branch-page .br-panel {
    background: var(--br-card);
    border: 1px solid var(--br-border);
    border-radius: 12px;
    overflow: hidden;
}

.branch-page .br-panel-head {
    padding: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 13px;
    flex-wrap: wrap;
    border-bottom: 1px solid var(--br-border);
}

.branch-page .br-panel-title {
    font-size: 14px;
    font-weight: 800;
    margin: 0;
}

.branch-page .br-panel-description {
    font-size: 11px;
    color: var(--br-muted);
    margin-top: 4px;
}

/* Search filters */

.branch-page .br-filters {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: center;
}

.branch-page .br-input,
.branch-page .br-select {
    min-height: 38px;
    border: 1px solid var(--br-border);
    background: var(--br-card);
    color: var(--br-text);
    border-radius: 8px;
    padding: 8px 11px;
    outline: none;
    box-shadow: none;
    font-family: inherit;
    font-size: 12px;
    min-width: 0;
    transition: border-color .15s ease, background .15s ease;
}

.branch-page .br-input {
    width: min(230px, 100%);
}

.branch-page .br-input:focus,
.branch-page .br-select:focus {
    border: 1px solid var(--br-primary);
    outline: none;
    box-shadow: none;
}

.branch-page .br-input::placeholder {
    color: var(--br-muted);
    opacity: .8;
}

/* Table */

.branch-page .br-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.branch-page .br-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 760px;
}

.branch-page .br-table th {
    background: var(--br-bg);
    color: var(--br-muted);
    text-align: left;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .6px;
    padding: 12px 15px;
    font-weight: 800;
    white-space: nowrap;
}

.branch-page .br-table td {
    padding: 13px 15px;
    border-top: 1px solid var(--br-border);
    font-size: 12px;
    vertical-align: middle;
}

.branch-page .br-table tbody tr:hover td {
    background: rgba(21,128,61,.025);
}

.branch-page .br-branch-name {
    font-size: 12px;
    font-weight: 750;
}

.branch-page .br-branch-code {
    font-size: 10px;
    color: var(--br-muted);
    margin-top: 4px;
}

.branch-page .br-contact {
    color: var(--br-muted);
    line-height: 1.7;
}

.branch-page .br-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border-radius: 30px;
    padding: 5px 9px;
    font-size: 10px;
    font-weight: 750;
    white-space: nowrap;
}

.branch-page .br-status.active {
    color: #166534;
    background: #dcfce7;
}

.branch-page .br-status.inactive {
    color: #92400e;
    background: #fef3c7;
}

.branch-page .br-main {
    display: inline-flex;
    padding: 4px 8px;
    border-radius: 6px;
    background: #ecfdf5;
    color: #047857;
    font-size: 10px;
    font-weight: 800;
    margin-top: 5px;
}

/* Table actions */

.branch-page .br-actions {
    display: flex;
    gap: 6px;
    align-items: center;
}

.branch-page .br-actions form {
    margin: 0;
}

.branch-page .br-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border: 1px solid var(--br-border);
    background: var(--br-card);
    color: var(--br-muted);
    border-radius: 7px;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    transition: border-color .15s ease, color .15s ease, background .15s ease;
}

.branch-page .br-action:hover {
    color: var(--br-primary);
    border-color: var(--br-primary);
    background: rgba(21,128,61,.04);
}

.branch-page .br-action.delete:hover {
    color: #dc2626;
    border-color: #dc2626;
    background: rgba(220,38,38,.04);
}

/* Empty state */

.branch-page .br-empty {
    text-align: center;
    padding: 45px 18px;
}

.branch-page .br-empty-icon {
    font-size: 32px;
    color: var(--br-primary);
    margin-bottom: 10px;
}

.branch-page .br-empty h3 {
    margin: 0;
    font-size: 15px;
    font-weight: 750;
}

.branch-page .br-empty p {
    font-size: 11px;
    color: var(--br-muted);
    margin: 7px 0 15px;
}

/* Pagination */

.branch-page .br-pagination {
    padding: 13px 16px;
    border-top: 1px solid var(--br-border);
}

/* Mobile cards */

.branch-page .br-mobile-list {
    display: none;
}

.branch-page .br-mobile-card {
    padding: 15px;
    border-bottom: 1px solid var(--br-border);
}

.branch-page .br-mobile-card:last-child {
    border-bottom: 0;
}

.branch-page .br-mobile-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
}

.branch-page .br-mobile-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 14px;
}

.branch-page .br-mobile-label {
    font-size: 10px;
    color: var(--br-muted);
    margin-bottom: 4px;
}

.branch-page .br-mobile-value {
    font-size: 11px;
    font-weight: 650;
    overflow-wrap: anywhere;
}

.branch-page .br-mobile-actions {
    display: flex;
    gap: 7px;
    margin-top: 14px;
}

.branch-page .br-mobile-actions .br-btn {
    flex: 1;
    min-height: 35px;
    font-size: 11px;
}

.branch-page .br-mobile-actions form {
    flex: 1;
    margin: 0;
}

.branch-page .br-mobile-actions button {
    width: 100%;
}

/* Responsive */

@media (max-width: 900px) {
    .branch-page .br-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .branch-page {
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
    }

    .branch-page .br-header {
        align-items: stretch;
    }

    .branch-page .br-header > .br-btn {
        width: 100%;
    }

    .branch-page .br-panel-head {
        align-items: stretch;
    }

    .branch-page .br-filters {
        width: 100%;
    }

    .branch-page .br-input,
    .branch-page .br-select {
        flex: 1;
        width: 100%;
    }

    .branch-page .br-table-wrap {
        display: none;
    }

    .branch-page .br-mobile-list {
        display: block;
    }

    .branch-page .br-stats {
        gap: 9px;
    }

    .branch-page .br-stat {
        padding: 13px;
    }

    .branch-page .br-stat-value {
        font-size: 22px;
    }
}

@media (max-width: 380px) {
    .branch-page .br-mobile-details {
        grid-template-columns: 1fr;
    }
}

/* Dark mode */

html.dark .branch-page,
body.dark .branch-page,
[data-theme="dark"] .branch-page {
    --br-bg: #111a14;
    --br-card: #17231b;
    --br-text: #e5eee8;
    --br-muted: #9aaba0;
    --br-border: #2b3b30;
    --br-soft: #123b29;
}

html.dark .branch-page .br-main,
body.dark .branch-page .br-main,
[data-theme="dark"] .branch-page .br-main {
    background: #123b29;
    color: #86efac;
}

html.dark .branch-page .br-status.active,
body.dark .branch-page .br-status.active,
[data-theme="dark"] .branch-page .br-status.active {
    background: #123b29;
    color: #86efac;
}

html.dark .branch-page .br-status.inactive,
body.dark .branch-page .br-status.inactive,
[data-theme="dark"] .branch-page .br-status.inactive {
    background: #422006;
    color: #fcd34d;
}

html.dark .branch-page .br-table tbody tr:hover td,
body.dark .branch-page .br-table tbody tr:hover td,
[data-theme="dark"] .branch-page .br-table tbody tr:hover td {
    background: rgba(74,222,128,.035);
}

</style>

<div class="branch-page">

    {{-- Header --}}
    <div class="br-header">
        <div>
            <h1 class="br-title">Company Branches</h1>
        </div>

        <a href="{{ route('branches.create') }}" class="br-btn br-btn-primary">
            Add New Branch
        </a>
    </div>

    {{-- Statistics --}}
    <div class="br-stats">

        <div class="br-stat">
            <div class="br-stat-top">
                <span class="br-stat-label">Total Branches</span>
                <span class="br-stat-icon">
                    <i class="fa-solid fa-building"></i>
                </span>
            </div>

            <div class="br-stat-value">
                {{ number_format($totalBranches) }}
            </div>
        </div>

        <div class="br-stat">
            <div class="br-stat-top">
                <span class="br-stat-label">Active Branches</span>
                <span class="br-stat-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>

            <div class="br-stat-value">
                {{ number_format($activeBranches) }}
            </div>
        </div>

        <div class="br-stat">
            <div class="br-stat-top">
                <span class="br-stat-label">Inactive Branches</span>
                <span class="br-stat-icon">
                    <i class="fa-solid fa-circle-pause"></i>
                </span>
            </div>

            <div class="br-stat-value">
                {{ number_format($inactiveBranches) }}
            </div>
        </div>

        <div class="br-stat">
            <div class="br-stat-top">
                <span class="br-stat-label">Main Branch</span>
                <span class="br-stat-icon">
                    <i class="fa-solid fa-star"></i>
                </span>
            </div>

            <div class="br-stat-value" style="font-size:17px">
                {{ $mainBranch?->name ?? 'Not assigned' }}
            </div>
        </div>

    </div>

    {{-- Branches panel --}}
    <div class="br-panel">

        <div class="br-panel-head">

            <div>
                <h2 class="br-panel-title">All Branches</h2>

                <p class="br-panel-description">
                    View and manage your registered business locations.
                </p>
            </div>

            {{-- Filters --}}
            <form method="GET" action="{{ route('branches.index') }}" class="br-filters">

                <input
                    type="search"
                    name="search"
                    class="br-input"
                    placeholder="Search branch..."
                    value="{{ request('search') }}"
                >

                <select
                    name="status"
                    class="br-select"
                    onchange="this.form.submit()"
                >
                    <option value="">All statuses</option>

                    <option value="active" @selected(request('status') === 'active')>
                        Active
                    </option>

                    <option value="inactive" @selected(request('status') === 'inactive')>
                        Inactive
                    </option>
                </select>

                <button type="submit" class="br-btn br-btn-light">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Search
                </button>

                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('branches.index') }}" class="br-btn br-btn-light">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </a>
                @endif

            </form>

        </div>

        {{-- Desktop table --}}
        <div class="br-table-wrap">

            <table class="br-table">

                <thead>
                    <tr>
                        <th>Branch</th>
                        <th>Contact details</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Branch type</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($branches as $branch)

                        <tr>
                            <td>
                                <div class="br-branch-name">
                                    {{ $branch->name }}
                                </div>

                                <div class="br-branch-code">
                                    Code: {{ $branch->code }}
                                </div>
                            </td>

                            <td>
                                <div class="br-contact">
                                    {{ $branch->phone ?: 'No phone provided' }}
                                    <br>
                                    {{ $branch->email ?: 'No email provided' }}
                                </div>
                            </td>

                            <td>
                                <div>{{ $branch->city ?: '—' }}</div>

                                <div class="br-branch-code">
                                    {{ $branch->address ?: 'Address not provided' }}
                                </div>
                            </td>

                            <td>
                                @if($branch->is_active)
                                    <span class="br-status active">
                                        <i class="fa-solid fa-circle" style="font-size:6px"></i>
                                        Active
                                    </span>
                                @else
                                    <span class="br-status inactive">
                                        <i class="fa-solid fa-circle" style="font-size:6px"></i>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($branch->is_main)
                                    <span class="br-main">★ Main branch</span>
                                @else
                                    <span class="br-main">Standard branch</span>
                                @endif
                            </td>

                            <td>
                                <div class="br-actions">

                                    <a
                                        href="{{ route('branches.show', ['branch' => $branch->id]) }}"
                                        class="br-action"
                                        title="View branch"
                                    >
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                    </a>

                                    <a
                                        href="{{ route('branches.edit', ['branch' => $branch->id]) }}"
                                        class="br-action"
                                        title="Edit branch"
                                    >
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('branches.destroy', ['branch' => $branch->id]) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this branch?');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="br-action delete"
                                            title="Delete branch"
                                        >
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">

                                <div class="br-empty">
                                    <div class="br-empty-icon">
                                        <i class="fa-solid fa-building"></i>
                                    </div>

                                    <h3>No branches found</h3>

                                    <p>
                                        Add your first company branch to start managing multiple locations.
                                    </p>

                                    <a
                                        href="{{ route('branches.create') }}"
                                        class="br-btn br-btn-primary"
                                    >
                                        <i class="fa-solid fa-plus"></i>
                                        Add First Branch
                                    </a>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>

        {{-- Mobile branch cards --}}
        <div class="br-mobile-list">

            @forelse($branches as $branch)

                <div class="br-mobile-card">

                    <div class="br-mobile-top">

                        <div>
                            <div class="br-branch-name">
                                {{ $branch->name }}
                            </div>

                            <div class="br-branch-code">
                                Code: {{ $branch->code }}
                            </div>

                            @if($branch->is_main)
                                <span class="br-main">★ Main branch</span>
                            @endif
                        </div>

                        @if($branch->is_active)
                            <span class="br-status active">● Active</span>
                        @else
                            <span class="br-status inactive">● Inactive</span>
                        @endif

                    </div>

                    <div class="br-mobile-details">

                        <div>
                            <div class="br-mobile-label">Phone</div>
                            <div class="br-mobile-value">
                                {{ $branch->phone ?: 'Not provided' }}
                            </div>
                        </div>

                        <div>
                            <div class="br-mobile-label">Email</div>
                            <div class="br-mobile-value">
                                {{ $branch->email ?: 'Not provided' }}
                            </div>
                        </div>

                        <div>
                            <div class="br-mobile-label">City</div>
                            <div class="br-mobile-value">
                                {{ $branch->city ?: 'Not provided' }}
                            </div>
                        </div>

                        <div>
                            <div class="br-mobile-label">Address</div>
                            <div class="br-mobile-value">
                                {{ $branch->address ?: 'Not provided' }}
                            </div>
                        </div>

                    </div>

                    <div class="br-mobile-actions">

                        <a
                            href="{{ route('branches.show', ['branch' => $branch->id]) }}"
                            class="br-btn br-btn-light"
                        >
                            <i class="fa-solid fa-eye"></i>
                            View
                        </a>

                        <a
                            href="{{ route('branches.edit', ['branch' => $branch->id]) }}"
                            class="br-btn br-btn-light"
                        >
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </a>

                        <form
                            method="POST"
                            action="{{ route('branches.destroy', ['branch' => $branch->id]) }}"
                            onsubmit="return confirm('Delete this branch?');"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="br-btn br-btn-light"
                                style="color:#dc2626"
                            >
                                <i class="fa-solid fa-trash"></i>
                                Delete
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                <div class="br-empty">

                    <div class="br-empty-icon">
                        <i class="fa-solid fa-building"></i>
                    </div>

                    <h3>No branches found</h3>

                    <p>Add your first company branch to get started.</p>

                    <a
                        href="{{ route('branches.create') }}"
                        class="br-btn br-btn-primary"
                    >
                        <i class="fa-solid fa-plus"></i>
                        Add First Branch
                    </a>

                </div>

            @endforelse

        </div>

        {{-- Pagination --}}
        @if($branches->hasPages())
            <div class="br-pagination">
                {{ $branches->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection