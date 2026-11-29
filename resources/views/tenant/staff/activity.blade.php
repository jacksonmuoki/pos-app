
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
        <div>
            <span class="summary-icon">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </span>
            <div>
                <strong>{{ $activities->total() }}</strong>
                <span>Recorded activities</span>
            </div>
        </div>

        <div>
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
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Activity</th>
                        <th>Description</th>
                        <th>Staff Member</th>
                        <th>IP Address</th>
                        <th>Date & Time</th>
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
                                {{ $activity->user?->name ?? 'Deleted account / System' }}
                            </td>

                            <td>
                                {{ $activity->ip ?? 'Not recorded' }}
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

        <div class="pagination">
            {{ $activities->links() }}
        </div>

    </section>

</div>

<style>
.staff-activity {
    color: #1f2937;
}

.activity-header,
.panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.activity-header {
    margin-bottom: 22px;
}

.activity-header h2,
.panel-heading h3 {
    margin: 0 0 5px;
    font-weight: 750;
}

.activity-header p,
.panel-heading p {
    margin: 0;
    color: #64748b;
    font-size: 13px;
}

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 15px;
    border-radius: 8px;
    background: #f1f5f9;
    color: #334155;
    text-decoration: none;
    font-weight: 650;
}

.activity-summary {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 15px;
    margin-bottom: 20px;
}

.activity-summary > div {
    display: flex;
    align-items: center;
    gap: 14px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 18px;
}

.summary-icon {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    background: #e9f8ee;
    color: #16803c;
    border-radius: 10px;
}

.activity-summary strong,
.activity-summary div div span {
    display: block;
}

.activity-summary strong {
    font-size: 18px;
}

.activity-summary div div span {
    color: #64748b;
    font-size: 12px;
    margin-top: 3px;
}

.activity-panel {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    overflow: hidden;
}

.panel-heading {
    padding: 20px;
}

.table-responsive {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

thead {
    background: #f8fafc;
}

th {
    color: #64748b;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .04em;
    font-weight: 700;
}

th, td {
    text-align: left;
    padding: 14px 16px;
    border-top: 1px solid #edf0f3;
    font-size: 12px;
}

td {
    color: #334155;
}

.activity-badge {
    display: inline-block;
    background: #ecfdf3;
    color: #166534;
    border-radius: 20px;
    padding: 6px 9px;
    font-size: 11px;
    font-weight: 650;
}

.description {
    max-width: 280px;
}

td small,
td .date {
    display: block;
}

td small {
    color: #64748b;
    margin-top: 4px;
}

.empty-state {
    text-align: center;
    padding: 45px 20px;
}

.empty-state i,
.empty-state strong,
.empty-state span {
    display: block;
}

.empty-state i {
    font-size: 27px;
    color: #16803c;
    margin-bottom: 12px;
}

.empty-state span {
    color: #64748b;
    margin-top: 6px;
}

.pagination {
    padding: 18px;
}

.alert {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 18px;
}

.alert.success {
    background: #ecfdf3;
    color: #166534;
}

@media(max-width: 650px) {
    .activity-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .activity-summary {
        grid-template-columns: 1fr;
    }
}
</style>

@endsection
