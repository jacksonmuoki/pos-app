```blade
@extends('layouts.app')

@section('title', 'Edit Employee')
@section('page-heading', 'Edit Employee')

@section('content')

@php
    $user = auth()->user();

    $branches = $branches ?? collect();
    $employeeBranches = $employee->branches ?? collect();

    $currentBranchId = old(
        'branch_id',
        $employeeBranches->first()?->id ?? ''
    );

    $isCompanyOwner = $user->isCompanyOwner();

    $currentRole = old(
        'role',
        $employee->roles->first()?->name ?? $employee->role
    );
@endphp

<div class="edit-staff-page">

    <div class="edit-header">
        <div>
            <div class="eyebrow">COMPANY MANAGEMENT / STAFF</div>
            <h1>Edit Employee</h1>
        </div>

        <a href="{{ route('staff.index') }}" class="back-button">
            Back to staff
        </a>
    </div>

    @if($errors->any())
        <div class="edit-alert">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="edit-success">{{ session('success') }}</div>
    @endif

    <div class="edit-layout">

        <div class="edit-main">
            <div class="edit-card">

                <div class="section-heading">
                    <h2>Employee information</h2>
                    <p>Update employee details, branch assignment and access permissions.</p>
                </div>

                <form method="POST"
                      action="{{ route('staff.update', $employee) }}"
                      class="edit-form">

                    @csrf
                    @method('PUT')

                    <div class="edit-form-grid">

                        <div class="edit-field">
                            <label for="name">Full name <span>*</span></label>

                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $employee->name) }}"
                                   maxlength="255"
                                   placeholder="Enter employee's full name"
                                   required>

                            @error('name')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="edit-field">
                            <label for="email">Email address <span>*</span></label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $employee->email) }}"
                                   maxlength="255"
                                   placeholder="employee@example.com"
                                   required>

                            @error('email')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="edit-field">
                            <label for="role">Employee role <span>*</span></label>

                            <select id="role"
                                    name="role"
                                    class="custom-select-source"
                                    required>

                                <option value="">Select employee role</option>

                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}"
                                        @selected($currentRole === $role->name)>
                                        {{ $role->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('role')
                                <small>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="edit-field">
                            <label for="branch_id">
                                Assigned branch <span>*</span>
                            </label>

                            @if($branches->isNotEmpty())

                                <select id="branch_id"
                                        name="branch_id"
                                        class="custom-select-source"
                                        required>

                                    <option value="">Select branch</option>

                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}"
                                            @selected((string) $currentBranchId === (string) $branch->id)>
                                            {{ $branch->name }}
                                            @if($branch->is_main)
                                                (Main Branch)
                                            @endif
                                        </option>
                                    @endforeach

                                </select>

                                @error('branch_id')
                                    <small>{{ $message }}</small>
                                @enderror

                                <span class="field-hint">
                                    @if($isCompanyOwner)
                                        You can transfer this employee to another active branch.
                                    @else
                                        Employees are assigned within your accessible branch.
                                    @endif
                                </span>

                            @else

                                <div class="branch-unavailable">
                                    <strong>No active branch available.</strong>
                                    <span>
                                        Ask the Company Owner to create or assign an active branch.
                                    </span>
                                </div>

                            @endif
                        </div>

                    </div>

                    @if($canManageIndividualPermissions)

                        <div class="permission-panel">

                            <div class="permission-panel-header">
                                <div>
                                    <h3>Individual Permission Overrides</h3>
                                    <p>
                                        Customize this employee's access independently
                                        of their assigned role.
                                    </p>
                                </div>

                                <span class="permission-owner-label">
                                    OWNER ACCESS
                                </span>
                            </div>

                            <div class="permission-legend">
                                <div>
                                    <span class="legend-dot inherit-dot"></span>
                                    <span>Inherit role permission</span>
                                </div>

                                <div>
                                    <span class="legend-dot allow-dot"></span>
                                    <span>Allow permission</span>
                                </div>

                                <div>
                                    <span class="legend-dot deny-dot"></span>
                                    <span>Deny permission</span>
                                </div>
                            </div>

                            @if($permissions->isNotEmpty())

                                <div class="permission-list">

                                    @foreach($permissions as $permission)

                                        @php
                                            $savedOverride = $permissionOverrides[$permission->id] ?? null;

                                            $defaultOverride = $savedOverride === null
                                                ? 'inherit'
                                                : ($savedOverride ? 'allow' : 'deny');

                                            $selectedOverride = old(
                                                'permission_overrides.' . $permission->id,
                                                $defaultOverride
                                            );
                                        @endphp

                                        <div class="permission-row">

                                            <div class="permission-details">
                                                <span class="permission-name">
                                                    {{ ucwords(str_replace(['.', '_', '-'], ' ', $permission->name)) }}
                                                </span>
                                            </div>

                                            <div class="permission-control">

                                                <label for="permission_{{ $permission->id }}"
                                                       class="visually-hidden">
                                                    Permission setting for {{ $permission->name }}
                                                </label>

                                                <select
                                                    id="permission_{{ $permission->id }}"
                                                    name="permission_overrides[{{ $permission->id }}]"
                                                    class="custom-select-source permission-select {{ $selectedOverride }}"
                                                >

                                                    <option value="inherit"
                                                        @selected($selectedOverride === 'inherit')>
                                                        Inherit role
                                                    </option>

                                                    <option value="allow"
                                                        @selected($selectedOverride === 'allow')>
                                                        Allow
                                                    </option>

                                                    <option value="deny"
                                                        @selected($selectedOverride === 'deny')>
                                                        Deny
                                                    </option>

                                                </select>

                                                @error('permission_overrides.' . $permission->id)
                                                    <small>{{ $message }}</small>
                                                @enderror

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            @else

                                <div class="no-permissions">
                                    No permissions are currently available.
                                </div>

                            @endif

                        </div>

                    @endif

                    <div class="pin-notice">
                        <div class="pin-notice-title">
                            Existing sign-in PIN
                        </div>

                        <p>
                            This employee's current PIN will remain unchanged.
                            Saving these details will not reset their login credentials.
                        </p>
                    </div>

                    <div class="form-footer">

                        <a href="{{ route('staff.index') }}" class="cancel-button">
                            Cancel
                        </a>

                        <button type="submit"
                                class="save-button"
                                @disabled($branches->isEmpty())>
                            Save changes
                        </button>

                    </div>

                </form>
            </div>
        </div>

        <aside class="edit-sidebar">

            <div class="profile-card">

                <div class="profile-avatar">
                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                </div>

                <h3>{{ $employee->name }}</h3>

                <p>{{ $employee->email }}</p>

                <div class="profile-status">
                    @if($employee->active)
                        <span class="status-dot active"></span>
                        Active account
                    @else
                        <span class="status-dot inactive"></span>
                        Inactive account
                    @endif
                </div>

            </div>

            <div class="information-card">

                <h3>Account information</h3>

                <div class="information-row">
                    <span>Account ID</span>
                    <strong>#{{ $employee->id }}</strong>
                </div>

                <div class="information-row">
                    <span>Date created</span>
                    <strong>{{ $employee->created_at?->format('d M Y') ?? '—' }}</strong>
                </div>

                <div class="information-row">
                    <span>Last updated</span>
                    <strong>{{ $employee->updated_at?->format('d M Y') ?? '—' }}</strong>
                </div>

                <div class="information-row">
                    <span>Account status</span>
                    <strong>{{ $employee->active ? 'Active' : 'Inactive' }}</strong>
                </div>

                <div class="information-row">
                    <span>Assigned branch</span>
                    <strong>
                        {{ $employeeBranches->first()?->name ?? 'Not assigned' }}
                    </strong>
                </div>

            </div>

            <div class="branch-info-card">
                <div class="branch-info-icon">⌖</div>

                <div>
                    <h3>Branch assignment</h3>
                    <p>
                        Employee access and reporting should follow the branch
                        assigned to this account.
                    </p>
                </div>
            </div>

        </aside>

    </div>
</div>
@endsection

@push('styles')
<style>
.edit-staff-page {
    width:calc(100% + 16px);
    margin:0 0 0 -8px !important;
    padding:0 !important;
    max-width:none;
    min-width:0;
    color:var(--text, #172b24);
    font-family:Inter, "Segoe UI", Arial, sans-serif;
    font-size:13px;
}

.edit-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    margin-bottom:20px;
}

.eyebrow {
    color:#15803d;
    font-size:10px;
    font-weight:800;
    letter-spacing:1.2px;
    margin-bottom:7px;
}

.edit-header h1 {
    font-size:22px;
    line-height:1.2;
    font-weight:780;
    letter-spacing:-.5px;
    margin:0;
}

.back-button {
    display:inline-flex;
    align-items:center;
    padding:9px 13px;
    border:1px solid var(--border, #e5eee8);
    border-radius:7px;
    color:var(--text, #34483c);
    background:var(--surface, #fff);
    font-size:11px;
    font-weight:700;
    text-decoration:none;
    white-space:nowrap;
    transition:background .2s ease, color .2s ease, border-color .2s ease;
}

.back-button:hover {
    background:var(--surface-2, #f8faf9);
    border-color:#15803d;
    color:#166534;
}

.edit-layout {
    display:grid;
    grid-template-columns:minmax(0,1fr) 270px;
    gap:16px;
    align-items:start;
}

.edit-main {
    min-width:0;
}

.edit-card,
.profile-card,
.information-card,
.branch-info-card {
    background:var(--surface, #fff);
    border:1px solid var(--border, #e5eee8);
    border-radius:10px;
    box-shadow:none;
}

.edit-card {
    overflow:visible;
}

.section-heading {
    padding:17px 19px;
    border-bottom:1px solid var(--border, #edf2ee);
}

.section-heading h2 {
    font-size:13px;
    font-weight:750;
    margin:0;
    color:var(--text, #172b24);
}

.section-heading p {
    margin:5px 0 0;
    color:var(--text-2, #718078);
    font-size:10px;
    line-height:1.5;
}

.edit-form {
    padding:19px;
}

.edit-form-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:18px;
}

.edit-field {
    display:flex;
    flex-direction:column;
    gap:7px;
    min-width:0;
}

.edit-field > label {
    color:var(--text, #34483c);
    font-size:11px;
    font-weight:750;
}

.edit-field label span {
    color:#dc2626;
}

.edit-field input {
    width:100%;
    height:40px;
    border:1px solid var(--border, #dfe8e2);
    border-radius:7px;
    padding:0 11px;
    background:var(--surface, #fff);
    color:var(--text, #172b24);
    font-family:inherit;
    font-size:11px;
    outline:none;
    box-shadow:none;
    transition:border-color .18s ease;
}

.edit-field input:hover {
    border-color:var(--border-strong, #b8c9bd);
}

.edit-field input:focus {
    border:1px solid #15803d;
    outline:none;
    box-shadow:none;
}

.edit-field input::placeholder {
    color:#9aa69e;
}

.edit-field small,
.permission-control small {
    color:#dc2626;
    font-size:10px;
}

.field-hint {
    color:var(--text-2, #718078);
    font-size:10px;
    line-height:1.5;
}

.branch-unavailable {
    display:flex;
    flex-direction:column;
    gap:5px;
    padding:11px;
    border:1px solid #fecaca;
    border-radius:7px;
    background:#fff7f7;
    color:#991b1b;
    font-size:10px;
}

.branch-unavailable span {
    line-height:1.5;
}

/* CUSTOM SELECTS */

.custom-select-source {
    position:absolute!important;
    width:1px!important;
    height:1px!important;
    padding:0!important;
    margin:-1px!important;
    overflow:hidden!important;
    clip:rect(0,0,0,0)!important;
    clip-path:inset(50%)!important;
    white-space:nowrap!important;
    border:0!important;
}

.custom-dropdown {
    position:relative;
    width:100%;
    min-width:0;
}

.custom-dropdown-trigger {
    width:100%;
    height:40px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:0 11px;
    border:1px solid var(--border, #dfe8e2);
    border-radius:7px;
    background:var(--surface, #fff);
    color:var(--text, #172b24);
    font-family:inherit;
    font-size:11px;
    font-weight:600;
    text-align:left;
    cursor:pointer;
    outline:none;
    box-shadow:none;
    transition:border-color .18s ease;
}

.custom-dropdown-trigger:hover {
    border-color:var(--border-strong, #b8c9bd);
}

.custom-dropdown.open .custom-dropdown-trigger,
.custom-dropdown-trigger:focus-visible {
    border:1px solid #15803d;
    outline:none;
    box-shadow:none;
}

.dropdown-placeholder {
    color:#9aa69e;
}

.dropdown-value {
    color:var(--text, #172b24);
}

.dropdown-arrow {
    width:15px;
    height:15px;
    flex-shrink:0;
    color:#87938c;
    transition:transform .2s ease;
}

.custom-dropdown.open .dropdown-arrow {
    transform:rotate(180deg);
    color:#15803d;
}

.dropdown-menu {
    position:absolute;
    top:calc(100% + 6px);
    left:0;
    right:0;
    z-index:1000;
    padding:5px;
    background:var(--surface, #fff);
    border:1px solid var(--border, #e1eae4);
    border-radius:8px;
    box-shadow:none;
    max-height:235px;
    overflow-y:auto;
    opacity:0;
    visibility:hidden;
    pointer-events:none;
    transform:translateY(-4px);
    transition:opacity .16s ease, transform .16s ease, visibility .16s ease;
}

.custom-dropdown.open .dropdown-menu {
    opacity:1;
    visibility:visible;
    pointer-events:auto;
    transform:translateY(0);
}

.dropdown-option {
    width:100%;
    min-height:34px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    padding:7px 9px;
    border:0;
    border-radius:6px;
    background:transparent;
    color:var(--text, #34483c);
    text-align:left;
    font-family:inherit;
    font-size:10px;
    font-weight:600;
    cursor:pointer;
    transition:background .15s ease, color .15s ease;
}

.dropdown-option:hover,
.dropdown-option.highlighted {
    background:#f0fdf4;
    color:#166534;
}

.dropdown-option.selected {
    background:#ecfdf3;
    color:#166534;
    font-weight:800;
}

.dropdown-option svg {
    width:14px;
    height:14px;
    flex-shrink:0;
    color:#15803d;
}

.dropdown-option:focus-visible {
    outline:1px solid #15803d;
    outline-offset:-1px;
}

.dropdown-empty {
    padding:12px;
    text-align:center;
    color:var(--text-3, #87938c);
    font-size:10px;
}

/* PERMISSION OVERRIDES */

.permission-panel {
    margin-top:22px;
    border:1px solid var(--border, #e5eee8);
    border-radius:9px;
    overflow:visible;
    background:var(--surface, #fff);
}

.permission-panel-header {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:15px;
    padding:15px 16px;
    background:var(--surface-2, #f8faf9);
    border-bottom:1px solid var(--border, #e5eee8);
    border-radius:9px 9px 0 0;
}

.permission-panel-header h3 {
    margin:0;
    color:var(--text, #172b24);
    font-size:12px;
    font-weight:800;
}

.permission-panel-header p {
    margin:5px 0 0;
    color:var(--text-2, #718078);
    font-size:10px;
    line-height:1.6;
}

.permission-owner-label {
    flex-shrink:0;
    padding:5px 8px;
    border-radius:20px;
    background:#dcfce7;
    color:#166534;
    font-size:9px;
    font-weight:800;
}

.permission-legend {
    display:flex;
    flex-wrap:wrap;
    gap:13px;
    padding:11px 16px;
    border-bottom:1px solid var(--border, #edf2ee);
}

.permission-legend > div {
    display:flex;
    align-items:center;
    gap:6px;
    color:var(--text-2, #718078);
    font-size:9px;
    font-weight:650;
}

.legend-dot {
    width:7px;
    height:7px;
    border-radius:50%;
}

.inherit-dot { background:#94a3b8; }
.allow-dot { background:#16a34a; }
.deny-dot { background:#dc2626; }

.permission-list {
    padding:0 16px;
}

.permission-row {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    padding:11px 0;
    border-bottom:1px solid var(--border, #edf2ee);
}

.permission-row:last-child {
    border-bottom:0;
}

.permission-details {
    min-width:0;
}

.permission-name {
    color:var(--text, #34483c);
    font-size:10px;
    font-weight:750;
}

.permission-control {
    width:150px;
    flex-shrink:0;
}

.permission-control small {
    display:block;
    margin-top:5px;
}

.no-permissions {
    padding:18px 16px;
    color:var(--text-2, #718078);
    font-size:10px;
}

.visually-hidden {
    position:absolute;
    width:1px;
    height:1px;
    padding:0;
    margin:-1px;
    overflow:hidden;
    clip:rect(0,0,0,0);
    white-space:nowrap;
    border:0;
}

/* PIN NOTICE */

.pin-notice {
    margin-top:20px;
    padding:13px 14px;
    border:1px solid #bbf7d0;
    border-radius:8px;
    background:#f0fdf4;
}

.pin-notice-title {
    font-size:10px;
    color:#166534;
    font-weight:800;
}

.pin-notice p {
    color:#53715d;
    font-size:10px;
    line-height:1.6;
    margin:5px 0 0;
}

/* FORM ACTIONS */

.form-footer {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:9px;
    border-top:1px solid var(--border, #edf2ee);
    margin-top:21px;
    padding-top:16px;
}

.cancel-button,
.save-button {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:36px;
    padding:0 15px;
    border-radius:7px;
    font-family:inherit;
    font-size:10px;
    font-weight:750;
    text-decoration:none;
    cursor:pointer;
    transition:background .2s ease, color .2s ease, border-color .2s ease;
}

.cancel-button {
    background:var(--surface, #fff);
    color:var(--text-2, #64756b);
    border:1px solid var(--border, #dfe8e2);
}

.cancel-button:hover {
    border-color:#15803d;
    color:#166534;
    background:var(--surface-2, #f8faf9);
}

.save-button {
    border:1px solid #15803d;
    background:#15803d;
    color:#fff;
}

.save-button:hover:not(:disabled) {
    background:#166534;
    border-color:#166534;
}

.save-button:disabled {
    opacity:.5;
    cursor:not-allowed;
}

/* SIDEBAR */

.edit-sidebar {
    display:flex;
    flex-direction:column;
    gap:13px;
    min-width:0;
}

.profile-card {
    padding:20px 15px;
    text-align:center;
}

.profile-avatar {
    width:52px;
    height:52px;
    margin:0 auto 11px;
    display:grid;
    place-items:center;
    border-radius:12px;
    background:#dcfce7;
    color:#166534;
    font-size:21px;
    font-weight:800;
}

.profile-card h3 {
    color:var(--text, #172b24);
    font-size:13px;
    font-weight:750;
    margin:0;
}

.profile-card > p {
    color:var(--text-2, #849188);
    font-size:10px;
    margin:5px 0 13px;
    overflow-wrap:anywhere;
}

.profile-status {
    display:inline-flex;
    align-items:center;
    gap:7px;
    padding:6px 10px;
    border-radius:20px;
    background:var(--surface-2, #f8faf9);
    color:var(--text-2, #64756b);
    font-size:9px;
    font-weight:700;
}

.status-dot {
    width:7px;
    height:7px;
    border-radius:50%;
}

.status-dot.active { background:#16a34a; }
.status-dot.inactive { background:#94a3a8; }

.information-card {
    padding:16px;
}

.information-card h3 {
    font-size:11px;
    font-weight:800;
    margin:0 0 12px;
    color:var(--text, #172b24);
}

.information-row {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:10px;
    padding:9px 0;
    border-bottom:1px solid var(--border, #edf2ee);
}

.information-row:last-child {
    border-bottom:0;
    padding-bottom:0;
}

.information-row span {
    color:var(--text-2, #849188);
    font-size:9px;
}

.information-row strong {
    color:var(--text, #34483c);
    font-size:9px;
    font-weight:700;
    text-align:right;
    overflow-wrap:anywhere;
}

.branch-info-card {
    display:flex;
    align-items:flex-start;
    gap:10px;
    padding:14px;
}

.branch-info-icon {
    width:32px;
    height:32px;
    flex-shrink:0;
    display:grid;
    place-items:center;
    border-radius:8px;
    background:#dcfce7;
    color:#166534;
    font-size:19px;
}

.branch-info-card h3 {
    margin:0 0 5px;
    color:var(--text, #172b24);
    font-size:10px;
    font-weight:800;
}

.branch-info-card p {
    margin:0;
    color:var(--text-2, #718078);
    font-size:9px;
    line-height:1.6;
}

/* ALERTS */

.edit-alert,
.edit-success {
    padding:11px 14px;
    border-radius:8px;
    margin-bottom:14px;
    font-size:11px;
}

.edit-alert {
    color:#b42318;
    background:#fff7f7;
    border:1px solid #fecaca;
}

.edit-alert ul {
    padding-left:18px;
    margin:7px 0 0;
}

.edit-success {
    color:#166534;
    background:#f0fdf4;
    border:1px solid #bbf7d0;
}

/* DARK MODE */

.dark .edit-staff-page,
[data-theme="dark"] .edit-staff-page {
    color:#e5eee8;
}

.dark .edit-staff-page .edit-card,
.dark .edit-staff-page .profile-card,
.dark .edit-staff-page .information-card,
.dark .edit-staff-page .branch-info-card,
.dark .edit-staff-page .custom-dropdown-trigger,
.dark .edit-staff-page .dropdown-menu,
[data-theme="dark"] .edit-staff-page .edit-card,
[data-theme="dark"] .edit-staff-page .profile-card,
[data-theme="dark"] .edit-staff-page .information-card,
[data-theme="dark"] .edit-staff-page .branch-info-card,
[data-theme="dark"] .edit-staff-page .custom-dropdown-trigger,
[data-theme="dark"] .edit-staff-page .dropdown-menu {
    background:#17231b;
    border-color:#2b3b30;
    color:#e5eee8;
}

.dark .edit-staff-page .edit-field input,
[data-theme="dark"] .edit-staff-page .edit-field input {
    background:#17231b;
    border-color:#405346;
    color:#e5eee8;
}

.dark .edit-staff-page .edit-field input:focus,
[data-theme="dark"] .edit-staff-page .edit-field input:focus {
    border-color:#4ade80;
}

.dark .edit-staff-page .custom-dropdown.open .custom-dropdown-trigger,
.dark .edit-staff-page .custom-dropdown-trigger:focus-visible,
[data-theme="dark"] .edit-staff-page .custom-dropdown.open .custom-dropdown-trigger,
[data-theme="dark"] .edit-staff-page .custom-dropdown-trigger:focus-visible {
    border-color:#4ade80;
}

.dark .edit-staff-page .dropdown-option,
[data-theme="dark"] .edit-staff-page .dropdown-option {
    color:#e5eee8;
}

.dark .edit-staff-page .dropdown-option:hover,
.dark .edit-staff-page .dropdown-option.highlighted,
.dark .edit-staff-page .dropdown-option.selected,
[data-theme="dark"] .edit-staff-page .dropdown-option:hover,
[data-theme="dark"] .edit-staff-page .dropdown-option.highlighted,
[data-theme="dark"] .edit-staff-page .dropdown-option.selected {
    background:#1c3023;
    color:#4ade80;
}

.dark .edit-staff-page .section-heading,
.dark .edit-staff-page .permission-panel,
.dark .edit-staff-page .permission-panel-header,
.dark .edit-staff-page .permission-row,
.dark .edit-staff-page .information-row,
[data-theme="dark"] .edit-staff-page .section-heading,
[data-theme="dark"] .edit-staff-page .permission-panel,
[data-theme="dark"] .edit-staff-page .permission-panel-header,
[data-theme="dark"] .edit-staff-page .permission-row,
[data-theme="dark"] .edit-staff-page .information-row {
    border-color:#2b3b30;
}

.dark .edit-staff-page .permission-panel,
.dark .edit-staff-page .permission-panel-header,
[data-theme="dark"] .edit-staff-page .permission-panel,
[data-theme="dark"] .edit-staff-page .permission-panel-header {
    background:#17231b;
}

.dark .edit-staff-page .permission-owner-label,
.dark .edit-staff-page .profile-avatar,
.dark .edit-staff-page .branch-info-icon,
[data-theme="dark"] .edit-staff-page .permission-owner-label,
[data-theme="dark"] .edit-staff-page .profile-avatar,
[data-theme="dark"] .edit-staff-page .branch-info-icon {
    background:#1c3023;
    color:#4ade80;
}

.dark .edit-staff-page .pin-notice,
[data-theme="dark"] .edit-staff-page .pin-notice {
    background:#1c3023;
    border-color:#31583b;
}

.dark .edit-staff-page .pin-notice-title,
[data-theme="dark"] .edit-staff-page .pin-notice-title {
    color:#4ade80;
}

.dark .edit-staff-page .pin-notice p,
[data-theme="dark"] .edit-staff-page .pin-notice p {
    color:#b7d7c0;
}

.dark .edit-staff-page .back-button,
.dark .edit-staff-page .cancel-button,
[data-theme="dark"] .edit-staff-page .back-button,
[data-theme="dark"] .edit-staff-page .cancel-button {
    background:#17231b;
    border-color:#405346;
    color:#e5eee8;
}

.dark .edit-staff-page .profile-status,
[data-theme="dark"] .edit-staff-page .profile-status {
    background:#1c3023;
    color:#b7d7c0;
}

.dark .edit-staff-page .edit-alert,
[data-theme="dark"] .edit-staff-page .edit-alert {
    background:#321d1d;
    border-color:#713333;
    color:#fecaca;
}

.dark .edit-staff-page .edit-success,
[data-theme="dark"] .edit-staff-page .edit-success {
    background:#1c3023;
    border-color:#31583b;
    color:#4ade80;
}

.dark .edit-staff-page .branch-unavailable,
[data-theme="dark"] .edit-staff-page .branch-unavailable {
    background:#321d1d;
    border-color:#713333;
    color:#fecaca;
}

/* RESPONSIVE */

@media(max-width:900px) {
    .edit-layout {
        grid-template-columns:minmax(0,1fr);
    }

    .edit-sidebar {
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
    }
}

@media(max-width:600px) {
    .edit-staff-page {
        width:100%;
        margin:0 !important;
        padding:0 !important;
    }

    .edit-header {
        align-items:flex-start;
        flex-direction:column;
        gap:12px;
        margin-bottom:16px;
    }

    .edit-header h1 {
        font-size:20px;
    }

    .edit-form-grid {
        grid-template-columns:1fr;
        gap:15px;
    }

    .edit-form,
    .section-heading {
        padding:15px;
    }

    .edit-sidebar {
        grid-template-columns:1fr;
    }

    .form-footer {
        flex-direction:column-reverse;
    }

    .cancel-button,
    .save-button {
        width:100%;
    }

    .permission-panel-header {
        flex-direction:column;
    }

    .permission-row {
        align-items:flex-start;
        flex-direction:column;
        gap:9px;
    }

    .permission-control {
        width:100%;
    }

    .permission-legend {
        gap:9px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const selects = document.querySelectorAll('.custom-select-source');
    const dropdowns = [];

    const arrowIcon = `
        <svg class="dropdown-arrow" viewBox="0 0 24 24"
             fill="none" aria-hidden="true">
            <path d="M6 9L12 15L18 9"
                  stroke="currentColor"
                  stroke-width="1.8"
                  stroke-linecap="round"
                  stroke-linejoin="round"/>
        </svg>
    `;

    const checkIcon = `
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M5 12L10 17L19 7"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"/>
        </svg>
    `;

    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function closeAll(except = null) {
        dropdowns.forEach(item => {
            if (item.wrapper !== except) {
                item.wrapper.classList.remove('open');
                item.trigger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    selects.forEach((select, dropdownNumber) => {

        if (select.dataset.customDropdownInitialized === 'true') {
            return;
        }

        select.dataset.customDropdownInitialized = 'true';

        const wrapper = document.createElement('div');
        wrapper.className = 'custom-dropdown';

        if (select.classList.contains('permission-select')) {
            wrapper.classList.add('permission-select-wrap');
        }

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'custom-dropdown-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-controls', 'edit-dropdown-menu-' + dropdownNumber);
        trigger.setAttribute(
            'aria-label',
            select.getAttribute('aria-label') || select.id || 'Select an option'
        );

        const menu = document.createElement('div');
        menu.className = 'dropdown-menu';
        menu.id = 'edit-dropdown-menu-' + dropdownNumber;
        menu.setAttribute('role', 'listbox');

        const originalParent = select.parentNode;

        originalParent.insertBefore(wrapper, select);

        wrapper.appendChild(select);
        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);

        const state = {
            wrapper,
            trigger,
            menu,
            select,
            options: [],
            highlighted: -1
        };

        dropdowns.push(state);

        function getEnabledOptions() {
            return Array.from(select.options)
                .map((option, index) => ({ option, index }))
                .filter(item => !item.option.disabled);
        }

        function updateTrigger() {
            const selected = select.options[select.selectedIndex];

            if (!selected) {
                trigger.innerHTML = `
                    <span class="dropdown-placeholder">Select an option</span>
                    ${arrowIcon}
                `;
                return;
            }

            const isPlaceholder = selected.value === '';

            trigger.innerHTML = `
                <span class="${isPlaceholder ? 'dropdown-placeholder' : 'dropdown-value'}">
                    ${escapeHTML(selected.textContent.trim())}
                </span>
                ${arrowIcon}
            `;
        }

        function updateHighlight() {
            state.options.forEach((item, index) => {
                item.button.classList.toggle(
                    'highlighted',
                    index === state.highlighted
                );
            });

            const highlighted = state.options[state.highlighted];

            if (highlighted) {
                highlighted.button.scrollIntoView({
                    block: 'nearest'
                });
            }
        }

        function renderOptions() {
            menu.innerHTML = '';
            state.options = [];

            const enabledOptions = getEnabledOptions();

            if (enabledOptions.length === 0) {
                const empty = document.createElement('div');
                empty.className = 'dropdown-empty';
                empty.textContent = 'No options available';
                menu.appendChild(empty);
                updateTrigger();
                return;
            }

            enabledOptions.forEach(({ option, index }) => {

                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'dropdown-option';
                button.setAttribute('role', 'option');
                button.setAttribute(
                    'aria-selected',
                    option.selected ? 'true' : 'false'
                );

                button.dataset.optionIndex = String(index);

                button.innerHTML = `
                    <span>${escapeHTML(option.textContent.trim())}</span>
                    ${option.selected ? checkIcon : ''}
                `;

                if (option.selected) {
                    button.classList.add('selected');
                }

                button.addEventListener('click', function () {
                    selectOption(index);
                });

                button.addEventListener('mouseenter', function () {
                    state.highlighted = state.options.findIndex(
                        item => item.index === index
                    );

                    updateHighlight();
                });

                menu.appendChild(button);

                state.options.push({
                    button,
                    index,
                    option
                });
            });

            updateTrigger();
        }

        function selectOption(originalIndex) {
            const option = select.options[originalIndex];

            if (!option || option.disabled) {
                return;
            }

            select.selectedIndex = originalIndex;

            select.dispatchEvent(new Event('change', {
                bubbles: true
            }));

            renderOptions();

            wrapper.classList.remove('open');
            trigger.setAttribute('aria-expanded', 'false');
            trigger.focus();
        }

        function openDropdown() {
            closeAll(wrapper);

            wrapper.classList.add('open');
            trigger.setAttribute('aria-expanded', 'true');

            const selectedIndex = select.selectedIndex;

            state.highlighted = state.options.findIndex(
                item => item.index === selectedIndex
            );

            if (state.highlighted < 0) {
                state.highlighted = 0;
            }

            updateHighlight();
        }

        function moveHighlight(direction) {
            const total = state.options.length;

            if (total === 0) {
                state.highlighted = -1;
                return;
            }

            if (state.highlighted < 0) {
                state.highlighted = direction > 0 ? 0 : total - 1;
            } else {
                state.highlighted =
                    (state.highlighted + direction + total) % total;
            }

            updateHighlight();
        }

        trigger.addEventListener('click', function () {
            if (wrapper.classList.contains('open')) {
                wrapper.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            } else {
                openDropdown();
            }
        });

        trigger.addEventListener('keydown', function (event) {

            if (event.key === 'ArrowDown') {
                event.preventDefault();

                if (!wrapper.classList.contains('open')) {
                    openDropdown();
                } else {
                    moveHighlight(1);
                }

                return;
            }

            if (event.key === 'ArrowUp') {
                event.preventDefault();

                if (!wrapper.classList.contains('open')) {
                    openDropdown();
                    moveHighlight(-1);
                } else {
                    moveHighlight(-1);
                }

                return;
            }

            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();

                if (!wrapper.classList.contains('open')) {
                    openDropdown();
                    return;
                }

                const highlighted = state.options[state.highlighted];

                if (highlighted) {
                    selectOption(highlighted.index);
                }

                return;
            }

            if (event.key === 'Escape') {
                if (wrapper.classList.contains('open')) {
                    event.preventDefault();
                    wrapper.classList.remove('open');
                    trigger.setAttribute('aria-expanded', 'false');
                }

                return;
            }

            if (event.key === 'Tab') {
                wrapper.classList.remove('open');
                trigger.setAttribute('aria-expanded', 'false');
            }
        });

        select.addEventListener('change', renderOptions);

        renderOptions();
    });

    document.addEventListener('click', function (event) {
        dropdowns.forEach(item => {
            if (!item.wrapper.contains(event.target)) {
                item.wrapper.classList.remove('open');
                item.trigger.setAttribute('aria-expanded', 'false');
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAll();
        }
    });

    document.querySelectorAll('.edit-form').forEach(form => {
        form.addEventListener('submit', function () {
            closeAll();
        });
    });

});
</script>
@endpush
```