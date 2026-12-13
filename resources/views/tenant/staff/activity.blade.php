```blade
@extends('layouts.app')

@section('title', 'Staff Activity')
@section('page-heading', 'Staff Activity')

@section('content')

<div class="staff-activity">

    <div class="activity-header">
        <div>
            <h2>Staff Activity Log</h2>
            <p>Monitor staff account changes and role management activities.</p>
        </div>

        <a href="{{ route('staff.index') }}" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Staff
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    <div class="activity-summary">
        <div class="summary-card">
            <span class="summary-icon">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </span>
            <div>
                <strong>{{ $activities->total() }}</strong>
                <span>Recorded activities</span>
            </div>
        </div>

        <div class="summary-card">
            <span class="summary-icon">
                <i class="fa-solid fa-shield-halved"></i>
            </span>
            <div>
                <strong>Staff audit</strong>
                <span>Company activity records</span>
            </div>
        </div>
    </div>

    <section class="activity-panel">

        <div class="panel-heading">
            <div>
                <h3>Recent Activities</h3>
                <p>Latest recorded staff and role changes.</p>
            </div>
            <span class="record-count">
                {{ $activities->total() }} records
            </span>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Activity</th>
                        <th>Description</th>
                        <th>Staff Member</th>
                        <th>IP Address</th>
                        <th>Date &amp; Time</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($activities as $activity)
                        <tr>
                            <td>
                                <span class="activity-badge">
                                    {{ ucwords(str_replace(['.', '_', '-'], ' ', $activity->action)) }}
                                </span>
                            </td>

                            <td class="description">
                                {{ $activity->description }}
                            </td>

                            <td>
                                <span class="staff-name">
                                    {{ $activity->user?->name ?? 'Deleted account / System' }}
                                </span>
                            </td>

                            <td>
                                <span class="ip-address">
                                    {{ $activity->ip ?? 'Not recorded' }}
                                </span>
                            </td>

                            <td>
                                <span class="date">
                                    {{ $activity->created_at?->format('d M Y') }}
                                </span>
                                <small>
                                    {{ $activity->created_at?->format('h:i A') }}
                                </small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                                <strong>No staff activities recorded yet.</strong>
                                <span>Staff account and role changes will appear here.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activities->hasPages())
            <div class="pagination">
                {{ $activities->links() }}
            </div>
        @endif

    </section>

</div>

<style>
.staff-activity {
    --activity-green: #15803d;
    --activity-green-dark: #166534;
    --activity-text: #1f2937;
    --activity-muted: #64748b;
    --activity-border: #e5e7eb;
    --activity-soft: #f8fafc;
    --activity-card: #ffffff;

    width: calc(100% + 16px);
    margin: 0 0 0 -8px !important;
    padding: 0 !important;
    max-width: none;
    min-width: 0;
    color: var(--activity-text);
}

.staff-activity,
.staff-activity * {
    box-sizing: border-box;
}

/* Header */
.staff-activity .activity-header,
.staff-activity .panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.staff-activity .activity-header {
    margin-bottom: 17px;
}

.staff-activity .activity-header h2 {
    margin: 0 0 5px;
    font-size: 19px;
    font-weight: 750;
    letter-spacing: -.35px;
    color: var(--activity-text);
}

.staff-activity .activity-header p,
.staff-activity .panel-heading p {
    margin: 0;
    color: var(--activity-muted);
    font-size: 12px;
    line-height: 1.5;
}

/* Back button */
.staff-activity .back-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 9px 13px;
    border: 1px solid var(--activity-border);
    border-radius: 8px;
    background: var(--activity-card);
    color: var(--activity-text);
    text-decoration: none;
    font-size: 12px;
    font-weight: 650;
    white-space: nowrap;
    transition: background .2s ease, border-color .2s ease, color .2s ease;
}

.staff-activity .back-btn:hover {
    background: #ecfdf3;
    border-color: var(--activity-green);
    color: var(--activity-green-dark);
}

/* Summary cards */
.staff-activity .activity-summary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}

.staff-activity .summary-card {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    padding: 15px;
    background: var(--activity-card);
    border: 1px solid var(--activity-border);
    border-radius: 10px;
}

.staff-activity .summary-icon {
    width: 39px;
    height: 39px;
    flex: 0 0 39px;
    display: grid;
    place-items: center;
    background: #e9f8ee;
    color: var(--activity-green);
    border-radius: 9px;
    font-size: 15px;
}

.staff-activity .summary-card strong,
.staff-activity .summary-card div span {
    display: block;
}

.staff-activity .summary-card strong {
    color: var(--activity-text);
    font-size: 16px;
    font-weight: 750;
    line-height: 1.3;
}

.staff-activity .summary-card div span {
    color: var(--activity-muted);
    font-size: 11px;
    margin-top: 3px;
}

/* Main panel */
.staff-activity .activity-panel {
    background: var(--activity-card);
    border: 1px solid var(--activity-border);
    border-radius: 10px;
    overflow: hidden;
}

.staff-activity .panel-heading {
    padding: 15px 17px;
    border-bottom: 1px solid var(--activity-border);
}

.staff-activity .panel-heading h3 {
    margin: 0 0 4px;
    color: var(--activity-text);
    font-size: 14px;
    font-weight: 750;
}

.staff-activity .record-count {
    display: inline-flex;
    align-items: center;
    padding: 5px 9px;
    border: 1px solid var(--activity-border);
    border-radius: 6px;
    color: var(--activity-muted);
    font-size: 10px;
    font-weight: 650;
    white-space: nowrap;
}

/* Table */
.staff-activity .table-responsive {
    width: 100%;
    overflow-x: auto;
}

.staff-activity table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
}

.staff-activity thead {
    background: var(--activity-soft);
}

.staff-activity th {
    color: var(--activity-muted);
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .045em;
    font-weight: 750;
    white-space: nowrap;
}

.staff-activity th,
.staff-activity td {
    text-align: left;
    padding: 12px 15px;
    border-bottom: 1px solid var(--activity-border);
    font-size: 11px;
    vertical-align: middle;
}

.staff-activity tbody tr:last-child td {
    border-bottom: none;
}

.staff-activity td {
    color: var(--activity-text);
}

.staff-activity tbody tr {
    transition: background .18s ease;
}

.staff-activity tbody tr:hover {
    background: #f8fcf9;
}

.staff-activity .activity-badge {
    display: inline-flex;
    align-items: center;
    background: #ecfdf3;
    color: var(--activity-green-dark);
    border: 1px solid #d1fae0;
    border-radius: 6px;
    padding: 5px 8px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.staff-activity .description {
    max-width: 280px;
    line-height: 1.5;
}

.staff-activity .staff-name {
    font-weight: 650;
}

.staff-activity .ip-address {
    color: var(--activity-muted);
    font-size: 11px;
    white-space: nowrap;
}

.staff-activity td small,
.staff-activity td .date {
    display: block;
}

.staff-activity td .date {
    font-weight: 650;
}

.staff-activity td small {
    color: var(--activity-muted);
    margin-top: 3px;
    font-size: 10px;
}

/* Empty state */
.staff-activity .empty-state {
    text-align: center;
    padding: 42px 20px;
}

.staff-activity .empty-state i,
.staff-activity .empty-state strong,
.staff-activity .empty-state span {
    display: block;
}

.staff-activity .empty-state i {
    font-size: 25px;
    color: var(--activity-green);
    margin-bottom: 11px;
}

.staff-activity .empty-state strong {
    color: var(--activity-text);
    font-size: 12px;
}

.staff-activity .empty-state span {
    color: var(--activity-muted);
    margin-top: 5px;
    font-size: 11px;
}

/* Pagination */
.staff-activity .pagination {
    padding: 13px 16px;
    border-top: 1px solid var(--activity-border);
}

/* Success alert */
.staff-activity .alert {
    padding: 11px 14px;
    border: 1px solid #bbf7d0;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 12px;
}

.staff-activity .alert.success {
    background: #ecfdf3;
    color: #166534;
}

/* Dark mode */
.dark .staff-activity,
[data-theme="dark"] .staff-activity {
    --activity-text: #e5eee8;
    --activity-muted: #9aaba0;
    --activity-border: #2b3b30;
    --activity-soft: #1c3023;
    --activity-card: #17231b;
    --activity-green: #4ade80;
    --activity-green-dark: #4ade80;
}

.dark .staff-activity .summary-icon,
[data-theme="dark"] .staff-activity .summary-icon {
    background: #1c3827;
    color: #4ade80;
}

.dark .staff-activity .back-btn:hover,
[data-theme="dark"] .staff-activity .back-btn:hover {
    background: #1c3827;
    border-color: #4ade80;
    color: #4ade80;
}

.dark .staff-activity .activity-badge,
[data-theme="dark"] .staff-activity .activity-badge {
    background: #1c3827;
    border-color: #285438;
    color: #4ade80;
}

.dark .staff-activity tbody tr:hover,
[data-theme="dark"] .staff-activity tbody tr:hover {
    background: #1c3023;
}

.dark .staff-activity .alert.success,
[data-theme="dark"] .staff-activity .alert.success {
    background: #1c3827;
    border-color: #285438;
    color: #4ade80;
}

.dark .staff-activity .alert,
[data-theme="dark"] .staff-activity .alert {
    border-color: #285438;
}

/* Responsive */
@media (max-width: 650px) {
    .staff-activity {
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
    }

    .staff-activity .activity-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .staff-activity .activity-header h2 {
        font-size: 17px;
    }

    .staff-activity .activity-summary {
        grid-template-columns: 1fr;
        gap: 9px;
    }

    .staff-activity .panel-heading {
        padding: 13px;
    }
}
</style>

@endsection
```