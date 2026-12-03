
@extends('layouts.app')

@section('title', 'Activity Logs')
@section('page-heading', 'Activity Logs')

@section('content')

@php
    $selectedUser = $users->firstWhere('id', request('user_id'));
    $selectedAction = request('action');

    $userLabel = $selectedUser?->name ?? 'All users';
    $actionLabel = $selectedAction ?: 'All actions';
@endphp

<style>
    .activity-page {
        --activity-green: #15803d;
        --activity-green-dark: #166534;
        --activity-border: #e5e7eb;
        --activity-muted: #64748b;
        font-family: Inter, "Segoe UI", Arial, sans-serif;
        font-size: 13px;
        color: #1f2937;
    }

    .activity-page,
    .activity-page * {
        box-sizing: border-box;
    }

    .activity-page .activity-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
    }

    .activity-page .activity-heading h2 {
        margin: 0;
        font-size: 21px;
        font-weight: 850;
        letter-spacing: -0.6px;
        color: #111827;
    }

    .activity-page .activity-heading p {
        margin: 5px 0 0;
        color: var(--activity-muted);
        font-size: 12px;
        font-weight: 500;
    }

    .activity-page .activity-card {
        background: #fff;
        border: 1px solid var(--activity-border);
        border-radius: 13px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
        margin-bottom: 18px;
        overflow: visible;
    }

    .activity-page .filter-card {
        padding: 17px;
        position: relative;
        z-index: 5;
    }

    .activity-page .filter-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(140px, 1fr)) auto;
        gap: 12px;
        align-items: end;
    }

    .activity-page .filter-field {
        min-width: 0;
        position: relative;
    }

    .activity-page .filter-field label {
        display: block;
        margin-bottom: 7px;
        color: #475569;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .2px;
    }

    .activity-page .filter-input,
    .activity-page .custom-select-trigger {
        width: 100%;
        height: 40px;
        border: 1px solid #dbe2e8;
        border-radius: 8px;
        background: #fff;
        color: #1f2937;
        padding: 0 12px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        outline: none;
        transition: border-color .15s, box-shadow .15s;
    }

    .activity-page .filter-input:focus,
    .activity-page .custom-select-trigger:focus {
        border-color: var(--activity-green);
        box-shadow: 0 0 0 3px rgba(21, 128, 61, .10);
    }

    .activity-page .custom-select {
        position: relative;
        width: 100%;
    }

    .activity-page .custom-select-trigger {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        text-align: left;
    }

    .activity-page .custom-select-trigger .selected-label {
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .activity-page .custom-select-trigger .select-arrow {
        flex: 0 0 auto;
        width: 8px;
        height: 8px;
        border-right: 2px solid #64748b;
        border-bottom: 2px solid #64748b;
        transform: rotate(45deg) translateY(-2px);
        transition: transform .15s;
    }

    .activity-page .custom-select.open .select-arrow {
        transform: rotate(225deg) translate(-2px, -1px);
    }

    .activity-page .custom-select-menu {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        min-width: 100%;
        max-height: 240px;
        overflow-y: auto;
        padding: 5px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, .13);
        z-index: 100;
    }

    .activity-page .custom-select.open .custom-select-menu {
        display: block;
    }

    .activity-page .custom-option {
        display: block;
        width: 100%;
        border: 0;
        border-radius: 6px;
        padding: 9px 10px;
        background: transparent;
        color: #334155;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-align: left;
        cursor: pointer;
    }

    .activity-page .custom-option:hover,
    .activity-page .custom-option:focus {
        background: #f0fdf4;
        color: var(--activity-green-dark);
        outline: none;
    }

    .activity-page .custom-option.selected {
        background: #dcfce7;
        color: var(--activity-green-dark);
        font-weight: 800;
    }

    .activity-page .filter-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .activity-page .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 0 16px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: .15s ease;
    }

    .activity-page .btn-primary {
        background: var(--activity-green);
        color: #fff;
    }

    .activity-page .btn-primary:hover {
        background: var(--activity-green-dark);
    }

    .activity-page .btn-light {
        background: #fff;
        color: #475569;
        border-color: #dbe2e8;
    }

    .activity-page .btn-light:hover {
        background: #f8fafc;
    }

    .activity-page .table-card {
        overflow: hidden;
        position: relative;
        z-index: 1;
    }

    .activity-page .table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 18px;
        border-bottom: 1px solid var(--activity-border);
    }

    .activity-page .table-header h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -.3px;
        color: #111827;
    }

    .activity-page .record-count {
        color: var(--activity-muted);
        font-size: 11px;
        font-weight: 700;
    }

    .activity-page .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .activity-page table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
    }

    .activity-page thead th {
        padding: 12px 15px;
        background: #f8fafc;
        border-bottom: 1px solid var(--activity-border);
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
    }

    .activity-page tbody td {
        padding: 13px 15px;
        border-bottom: 1px solid #eef2f6;
        color: #334155;
        font-size: 12px;
        font-weight: 550;
        vertical-align: middle;
    }

    .activity-page tbody tr:last-child td {
        border-bottom: 0;
    }

    .activity-page tbody tr:hover {
        background: #f9fcfa;
    }

    .activity-page .date-cell {
        color: #64748b;
        white-space: nowrap;
        font-weight: 600;
    }

    .activity-page .user-name {
        color: #1f2937;
        font-weight: 750;
    }

    .activity-page .action-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 20px;
        background: #dcfce7;
        color: #166534;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .activity-page .description-cell {
        max-width: 320px;
        color: #475569;
        overflow-wrap: anywhere;
    }

    .activity-page .ip-cell {
        color: #64748b;
        font-family: "Segoe UI", Arial, sans-serif;
        font-size: 11px;
        white-space: nowrap;
    }

    .activity-page .empty-state {
        padding: 45px 20px;
        text-align: center;
        color: #64748b;
    }

    .activity-page .empty-state strong {
        display: block;
        margin-bottom: 6px;
        color: #334155;
        font-size: 14px;
        font-weight: 800;
    }

    .activity-page .pagination-wrap {
        padding: 14px 18px;
        border-top: 1px solid var(--activity-border);
    }

    .activity-page .pagination-wrap nav {
        display: flex;
        justify-content: flex-end;
    }

    .activity-page .pagination-wrap p {
        font-size: 11px;
    }

    @media(max-width: 1050px) {
        .activity-page .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .activity-page .filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media(max-width: 600px) {
        .activity-page .activity-heading {
            align-items: flex-start;
        }

        .activity-page .activity-heading h2 {
            font-size: 19px;
        }

        .activity-page .filter-grid {
            grid-template-columns: 1fr;
        }

        .activity-page .filter-actions {
            grid-column: auto;
        }

        .activity-page .filter-actions .btn {
            flex: 1;
        }

        .activity-page .filter-card {
            padding: 13px;
        }

        .activity-page .table-header {
            padding: 14px;
        }
    }

    /* Dark mode */
    .dark .activity-page {
        color: #e5e7eb;
    }

    .dark .activity-page .activity-heading h2,
    .dark .activity-page .table-header h3,
    .dark .activity-page .user-name {
        color: #f1f5f9;
    }

    .dark .activity-page .activity-card,
    .dark .activity-page .custom-select-menu,
    .dark .activity-page .filter-input,
    .dark .activity-page .custom-select-trigger,
    .dark .activity-page .btn-light {
        background: #1e293b;
        border-color: #334155;
        color: #e2e8f0;
    }

    .dark .activity-page .filter-field label,
    .dark .activity-page tbody td {
        color: #cbd5e1;
    }

    .dark .activity-page thead th {
        background: #172033;
        border-color: #334155;
        color: #94a3b8;
    }

    .dark .activity-page tbody td,
    .dark .activity-page .table-header,
    .dark .activity-page .pagination-wrap {
        border-color: #334155;
    }

    .dark .activity-page tbody tr:hover {
        background: #263449;
    }

    .dark .activity-page .custom-option {
        color: #e2e8f0;
    }

    .dark .activity-page .custom-option:hover,
    .dark .activity-page .custom-option:focus,
    .dark .activity-page .custom-option.selected {
        background: #14532d;
        color: #dcfce7;
    }

    .dark .activity-page .description-cell,
    .dark .activity-page .date-cell,
    .dark .activity-page .ip-cell {
        color: #cbd5e1;
    }

    .dark .activity-page .empty-state strong {
        color: #e2e8f0;
    }
</style>

<div class="activity-page">

    {{-- Filters --}}
    <div class="activity-card filter-card">
        <form method="GET" action="{{ route('activity.index') }}" id="activityFilterForm">

            <div class="filter-grid">

                {{-- User filter --}}
                <div class="filter-field">
                    <label>USER</label>

                    <div class="custom-select" data-custom-select>
                        <input type="hidden" name="user_id" value="{{ request('user_id') }}">

                        <button type="button"
                                class="custom-select-trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false">
                            <span class="selected-label">{{ $userLabel }}</span>
                            <span class="select-arrow"></span>
                        </button>

                        <div class="custom-select-menu" role="listbox">
                            <button type="button"
                                    class="custom-option {{ !request('user_id') ? 'selected' : '' }}"
                                    data-value="">
                                All users
                            </button>

                            @foreach($users as $u)
                                <button type="button"
                                        class="custom-option {{ (string) request('user_id') === (string) $u->id ? 'selected' : '' }}"
                                        data-value="{{ $u->id }}">
                                    {{ $u->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Action filter --}}
                <div class="filter-field">
                    <label>ACTION</label>

                    <div class="custom-select" data-custom-select>
                        <input type="hidden" name="action" value="{{ request('action') }}">

                        <button type="button"
                                class="custom-select-trigger"
                                aria-haspopup="listbox"
                                aria-expanded="false">
                            <span class="selected-label">{{ $actionLabel }}</span>
                            <span class="select-arrow"></span>
                        </button>

                        <div class="custom-select-menu" role="listbox">
                            <button type="button"
                                    class="custom-option {{ !request('action') ? 'selected' : '' }}"
                                    data-value="">
                                All actions
                            </button>

                            @foreach($actions as $a)
                                <button type="button"
                                        class="custom-option {{ request('action') === $a ? 'selected' : '' }}"
                                        data-value="{{ $a }}">
                                    {{ $a }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- From date --}}
                <div class="filter-field">
                    <label>FROM DATE</label>
                    <input
                        type="date"
                        name="from"
                        class="filter-input"
                        value="{{ request('from') }}"
                    >
                </div>

                {{-- To date --}}
                <div class="filter-field">
                    <label>TO DATE</label>
                    <input
                        type="date"
                        name="to"
                        class="filter-input"
                        value="{{ request('to') }}"
                    >
                </div>

                {{-- Buttons --}}
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('activity.index') }}" class="btn btn-light">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Activity table --}}
    <div class="activity-card table-card">

        <div class="table-header">
            <h3>Recorded Activities</h3>

            <span class="record-count">
                {{ $logs->total() }} {{ $logs->total() === 1 ? 'record' : 'records' }}
            </span>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>DATE & TIME</th>
                        <th>USER</th>
                        <th>ACTION</th>
                        <th>DESCRIPTION</th>
                        <th>IP ADDRESS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="date-cell">
                                {{ $log->created_at?->format('d M Y, H:i') ?? '—' }}
                            </td>

                            <td>
                                <span class="user-name">
                                    {{ $log->user?->name ?? 'System' }}
                                </span>
                            </td>

                            <td>
                                <span class="action-badge">
                                    {{ $log->action ?: 'General activity' }}
                                </span>
                            </td>

                            <td class="description-cell">
                                {{ $log->description ?? '—' }}
                            </td>

                            <td class="ip-cell">
                                {{ $log->ip ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <strong>No activity found</strong>
                                    No tenant user activities match your current filters.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="pagination-wrap">
                {{ $logs->links() }}
            </div>
        @endif

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdowns = document.querySelectorAll('[data-custom-select]');

    function closeDropdown(dropdown) {
        dropdown.classList.remove('open');

        const trigger = dropdown.querySelector('.custom-select-trigger');
        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
        }
    }

    function closeAllDropdowns(except = null) {
        dropdowns.forEach(function (dropdown) {
            if (dropdown !== except) {
                closeDropdown(dropdown);
            }
        });
    }

    dropdowns.forEach(function (dropdown) {
        const trigger = dropdown.querySelector('.custom-select-trigger');
        const hiddenInput = dropdown.querySelector('input[type="hidden"]');
        const selectedLabel = dropdown.querySelector('.selected-label');
        const options = dropdown.querySelectorAll('.custom-option');

        trigger.addEventListener('click', function () {
            const isOpen = dropdown.classList.contains('open');

            closeAllDropdowns(dropdown);

            dropdown.classList.toggle('open', !isOpen);
            trigger.setAttribute('aria-expanded', String(!isOpen));
        });

        options.forEach(function (option) {
            option.addEventListener('click', function () {
                hiddenInput.value = option.dataset.value ?? '';
                selectedLabel.textContent = option.textContent.trim();

                options.forEach(function (item) {
                    item.classList.remove('selected');
                });

                option.classList.add('selected');
                closeDropdown(dropdown);
            });
        });

        trigger.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDropdown(dropdown);
            }

            if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                closeAllDropdowns(dropdown);
                dropdown.classList.add('open');
                trigger.setAttribute('aria-expanded', 'true');

                const firstOption = dropdown.querySelector('.custom-option');
                firstOption?.focus();
            }
        });

        options.forEach(function (option, index) {
            option.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeDropdown(dropdown);
                    trigger.focus();
                }

                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    options[(index + 1) % options.length]?.focus();
                }

                if (event.key === 'ArrowUp') {
                    event.preventDefault();

                    if (index === 0) {
                        trigger.focus();
                    } else {
                        options[index - 1]?.focus();
                    }
                }
            });
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('[data-custom-select]')) {
            closeAllDropdowns();
        }
    });
});
</script>

@endsection
