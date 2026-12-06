
@extends('layouts.app')

@section('title', 'Edit Employee')
@section('page-heading', 'Edit Employee')

@section('content')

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

                        @php
                            $currentRole = old(
                                'role',
                                $employee->roles->first()?->name ?? $employee->role
                            );
                        @endphp

                        <div class="edit-field full-width">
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

                    </div>

                    @if($canManageIndividualPermissions)

                        <div class="permission-panel">

                            <div class="permission-panel-header">
                                <div>
                                    <h3>Individual Permission Overrides</h3>
                                    <p>Customize this employee's access independently of their assigned role.</p>
                                </div>

                                <span class="permission-owner-label">OWNER ACCESS</span>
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
                        <div class="pin-notice-title">Existing sign-in PIN</div>
                        <p>
                            This employee's current PIN will remain unchanged.
                            Saving these details will not reset their login credentials.
                        </p>
                    </div>

                    <div class="form-footer">
                        <a href="{{ route('staff.index') }}" class="cancel-button">
                            Cancel
                        </a>

                        <button type="submit" class="save-button">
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
            </div>

        </aside>

    </div>
</div>
@endsection

@push('styles')
<style>
.edit-staff-page {
    width:100%;
    color:var(--text, #172b24);
    font-family:Inter, "Segoe UI", Arial, sans-serif;
    font-size:13px;
}

.edit-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    margin-bottom:25px;
}

.eyebrow {
    color:#15803d;
    font-size:10px;
    font-weight:800;
    letter-spacing:1.2px;
    margin-bottom:8px;
}

.edit-header h1 {
    font-size:26px;
    line-height:1.2;
    font-weight:780;
    letter-spacing:-.6px;
    margin:0;
}

.back-button {
    display:inline-flex;
    align-items:center;
    padding:10px 14px;
    border:1px solid var(--border, #e5eee8);
    border-radius:8px;
    color:var(--text, #34483c);
    background:var(--surface, #fff);
    font-size:11px;
    font-weight:700;
    text-decoration:none;
    white-space:nowrap;
}

.back-button:hover {
    background:var(--surface-2, #f8faf9);
    color:#166534;
}

.edit-layout {
    display:grid;
    grid-template-columns:minmax(0,1fr) 285px;
    gap:20px;
    align-items:start;
}

.edit-card,
.profile-card,
.information-card {
    background:var(--surface, #fff);
    border:1px solid var(--border, #e5eee8);
    border-radius:12px;
    box-shadow:0 2px 8px rgba(15,50,30,.025);
}

.edit-card {
    overflow:visible;
}

.section-heading {
    padding:21px 23px;
    border-bottom:1px solid var(--border, #edf2ee);
}

.section-heading h2 {
    font-size:14px;
    font-weight:750;
    margin:0;
}

.edit-form {
    padding:23px;
}

.edit-form-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:21px;
}

.edit-field {
    display:flex;
    flex-direction:column;
    gap:8px;
    min-width:0;
}

.edit-field.full-width {
    grid-column:1 / -1;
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
    height:43px;
    border:1px solid var(--border, #dfe8e2);
    border-radius:7px;
    padding:0 12px;
    background:var(--surface, #fff);
    color:var(--text, #172b24);
    font-family:inherit;
    font-size:12px;
    outline:none;
    transition:.2s ease;
}

.edit-field input:focus {
    border-color:#16a34a;
    box-shadow:0 0 0 3px rgba(22,163,74,.09);
}

.edit-field input::placeholder {
    color:#a0aaa3;
}

.edit-field small,
.permission-control small {
    color:#dc2626;
    font-size:10px;
}

/* HIDDEN ORIGINAL SELECTS */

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

/* SAME CUSTOM DROPDOWN AS STAFF INDEX */

.custom-dropdown {
    position:relative;
    width:100%;
    min-width:0;
}

.custom-dropdown-trigger {
    width:100%;
    height:43px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:0 12px;
    border:1px solid var(--border, #dfe8e2);
    border-radius:7px;
    background:var(--surface, #fff);
    color:var(--text, #172b24);
    font-family:inherit;
    font-size:12px;
    font-weight:600;
    text-align:left;
    cursor:pointer;
    outline:none;
    transition:border-color .2s, box-shadow .2s;
}

.custom-dropdown-trigger:hover,
.custom-dropdown.open .custom-dropdown-trigger {
    border-color:#16a34a;
}

.custom-dropdown.open .custom-dropdown-trigger,
.custom-dropdown-trigger:focus-visible {
    box-shadow:0 0 0 3px rgba(22,163,74,.09);
}

.dropdown-placeholder {
    color:#a0aaa3;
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
    top:calc(100% + 7px);
    left:0;
    right:0;
    z-index:1000;
    padding:5px;
    background:var(--surface, #fff);
    border:1px solid var(--border, #e1eae4);
    border-radius:9px;
    box-shadow:0 12px 30px rgba(15,50,30,.12);
    max-height:235px;
    overflow-y:auto;
    opacity:0;
    visibility:hidden;
    pointer-events:none;
    transform:translateY(-6px);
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
    min-height:36px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    padding:8px 10px;
    border:0;
    border-radius:6px;
    background:transparent;
    color:var(--text, #34483c);
    text-align:left;
    font-family:inherit;
    font-size:11px;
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
    width:15px;
    height:15px;
    flex-shrink:0;
    color:#15803d;
}

.dropdown-option:focus-visible {
    outline:2px solid #16a34a;
    outline-offset:-2px;
}

.dropdown-empty {
    padding:12px;
    text-align:center;
    color:var(--text-3, #87938c);
    font-size:11px;
}

.role-select-wrap .custom-dropdown-trigger {
    height:45px;
}

/* PERMISSION OVERRIDES */

.permission-panel {
    margin-top:25px;
    border:1px solid var(--border, #e5eee8);
    border-radius:10px;
    overflow:visible;
    background:var(--surface, #fff);
}

.permission-panel-header {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:15px;
    padding:18px;
    background:var(--surface-2, #f8faf9);
    border-bottom:1px solid var(--border, #e5eee8);
    border-radius:10px 10px 0 0;
}

.permission-panel-header h3 {
    margin:0;
    color:var(--text, #172b24);
    font-size:13px;
    font-weight:800;
}

.permission-panel-header p {
    margin:5px 0 0;
    color:var(--text-2, #718078);
    font-size:11px;
    line-height:1.6;
}

.permission-owner-label {
    flex-shrink:0;
    padding:6px 9px;
    border-radius:20px;
    background:#dcfce7;
    color:#166534;
    font-size:9px;
    font-weight:800;
}

.permission-legend {
    display:flex;
    flex-wrap:wrap;
    gap:14px;
    padding:13px 18px;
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
    padding:0 18px;
}

.permission-row {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    padding:13px 0;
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
    font-size:11px;
    font-weight:750;
}

.permission-control {
    width:155px;
    flex-shrink:0;
}

.permission-select-wrap .custom-dropdown-trigger {
    height:36px;
    padding:0 9px;
    font-size:10px;
}

.permission-select-wrap .dropdown-menu {
    min-width:130px;
}

.permission-select.allow + .custom-dropdown-trigger {
    color:#166534;
}

.permission-select.deny + .custom-dropdown-trigger {
    color:#b91c1c;
}

.permission-select.inherit + .custom-dropdown-trigger {
    color:#475569;
}

.permission-control small {
    display:block;
    margin-top:5px;
}

.no-permissions {
    padding:20px 18px;
    color:var(--text-2, #718078);
    font-size:11px;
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
    margin-top:24px;
    padding:15px 16px;
    border:1px solid #dcfce7;
    border-radius:8px;
    background:#f0fdf4;
}

.pin-notice-title {
    font-size:11px;
    color:#166534;
    font-weight:750;
}

.pin-notice p {
    color:#53715d;
    font-size:11px;
    line-height:1.6;
    margin:6px 0 0;
}

/* FORM ACTIONS */

.form-footer {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:10px;
    border-top:1px solid var(--border, #edf2ee);
    margin-top:25px;
    padding-top:19px;
}

.cancel-button,
.save-button {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:39px;
    padding:0 17px;
    border-radius:7px;
    font-family:inherit;
    font-size:11px;
    font-weight:750;
    text-decoration:none;
    cursor:pointer;
    transition:.2s ease;
}

.cancel-button {
    background:var(--surface, #fff);
    color:var(--text-2, #64756b);
    border:1px solid var(--border, #dfe8e2);
}

.save-button {
    border:1px solid #166534;
    background:#166534;
    color:#fff;
}

.save-button:hover {
    background:#14532d;
}

/* SIDEBAR */

.edit-sidebar {
    display:flex;
    flex-direction:column;
    gap:15px;
}

.profile-card {
    padding:24px 17px;
    text-align:center;
}

.profile-avatar {
    width:58px;
    height:58px;
    margin:0 auto 13px;
    display:grid;
    place-items:center;
    border-radius:15px;
    background:#dcfce7;
    color:#166534;
    font-size:23px;
    font-weight:800;
}

.profile-card h3 {
    color:var(--text, #172b24);
    font-size:14px;
    font-weight:750;
    margin:0;
}

.profile-card > p {
    color:var(--text-2, #849188);
    font-size:10px;
    margin:6px 0 15px;
    overflow-wrap:anywhere;
}

.profile-status {
    display:inline-flex;
    align-items:center;
    gap:7px;
    padding:7px 11px;
    border-radius:20px;
    background:var(--surface-2, #f8faf9);
    color:var(--text-2, #64756b);
    font-size:10px;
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
    padding:19px;
}

.information-card h3 {
    font-size:12px;
    font-weight:750;
    margin:0 0 15px;
    color:var(--text, #172b24);
}

.information-row {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:11px 0;
    border-bottom:1px solid var(--border, #edf2ee);
}

.information-row:last-child {
    border-bottom:0;
    padding-bottom:0;
}

.information-row span {
    color:var(--text-2, #849188);
    font-size:10px;
}

.information-row strong {
    color:var(--text, #34483c);
    font-size:10px;
    font-weight:700;
    text-align:right;
}

/* ALERTS */

.edit-alert,
.edit-success {
    padding:13px 16px;
    border-radius:8px;
    margin-bottom:17px;
    font-size:12px;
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

.dark .edit-staff-page .custom-dropdown-trigger,
.dark .edit-staff-page .dropdown-menu,
.dark .edit-staff-page .edit-card,
.dark .edit-staff-page .profile-card,
.dark .edit-staff-page .information-card,
[data-theme="dark"] .edit-staff-page .custom-dropdown-trigger,
[data-theme="dark"] .edit-staff-page .dropdown-menu {
    background:#1e293b;
    border-color:#334155;
    color:#e2e8f0;
}

.dark .edit-staff-page .dropdown-option,
[data-theme="dark"] .edit-staff-page .dropdown-option {
    color:#e2e8f0;
}

.dark .edit-staff-page .dropdown-option:hover,
.dark .edit-staff-page .dropdown-option.selected,
[data-theme="dark"] .edit-staff-page .dropdown-option:hover,
[data-theme="dark"] .edit-staff-page .dropdown-option.selected {
    background:#14532d;
    color:#dcfce7;
}

.dark .edit-staff-page .permission-panel,
.dark .edit-staff-page .permission-panel-header,
[data-theme="dark"] .edit-staff-page .permission-panel,
[data-theme="dark"] .edit-staff-page .permission-panel-header {
    background:#172033;
    border-color:#334155;
}

.dark .edit-staff-page .pin-notice,
[data-theme="dark"] .edit-staff-page .pin-notice {
    background:rgba(22,163,74,.10);
    border-color:#166534;
}

.dark .edit-staff-page .pin-notice-title,
[data-theme="dark"] .edit-staff-page .pin-notice-title {
    color:#86efac;
}

.dark .edit-staff-page .pin-notice p,
[data-theme="dark"] .edit-staff-page .pin-notice p {
    color:#bbd8c2;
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
    .edit-header {
        align-items:flex-start;
        flex-direction:column;
    }

    .edit-header h1 {
        font-size:23px;
    }

    .edit-form-grid {
        grid-template-columns:1fr;
    }

    .edit-field.full-width {
        grid-column:auto;
    }

    .edit-form,
    .section-heading {
        padding:17px;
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

        select.addEventListener('change', function () {
            renderOptions();

            if (select.classList.contains('permission-select')) {
                const triggerText = wrapper.querySelector('.dropdown-value');

                if (triggerText) {
                    triggerText.dataset.permission = select.value;
                }
            }
        });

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
