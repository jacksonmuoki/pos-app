```blade
@extends('layouts.app')

@section('title', 'Staff Management')
@section('page-heading', 'Staff Management')

@php
    $user = auth()->user();
    $branches = $branches ?? collect();
    $selectedBranch = $selectedBranch ?? request('branch_id', '');
    $isCompanyOwner = $user->isCompanyOwner();
@endphp

@section('content')

<div class="staff-page">

    <div class="staff-header">
        <a href="#add-employee" class="primary-button">Add employee
        </a>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-top"><span>Total employees</span></div>
            <div class="stat-value">{{ number_format($totalStaff) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top"><span>Active employees</span></div>
            <div class="stat-value">{{ number_format($activeStaff) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-top"><span>Inactive employees</span></div>
            <div class="stat-value">{{ number_format($inactiveStaff) }}</div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <span class="alert-symbol">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <span class="alert-symbol">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <div>
                <strong>Please correct the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- EMPLOYEE DIRECTORY --}}
    <div class="content-card staff-panel" id="employee-directory">

        <div class="card-heading directory-heading">
            <div>
                <h2>Employee Directory</h2>
                <p>View and manage your registered team members.</p>
            </div>

            <span class="record-count">
                {{ number_format($staff->total()) }} records
            </span>
        </div>

        <form method="GET"
              action="{{ route('staff.index') }}#employee-directory"
              class="filter-bar"
              id="staff-filter-form"
              autocomplete="off">

            <div class="search-field">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="11" cy="11" r="7"
                            stroke="currentColor" stroke-width="1.7"/>
                    <path d="M16 16L21 21"
                          stroke="currentColor"
                          stroke-width="1.7"
                          stroke-linecap="round"/>
                </svg>

                <input type="search"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Search by name or email...">
            </div>

            <select name="role"
                    aria-label="Filter by role"
                    class="custom-select-source">
                <option value="">All roles</option>

                @foreach($roles as $role)
                    <option value="{{ $role->name }}"
                        @selected($selectedRole === $role->name)>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>

            @if($isCompanyOwner)
                <select name="branch_id"
                        aria-label="Filter by branch"
                        class="custom-select-source">
                    <option value="">All branches</option>

                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}"
                            @selected((string) $selectedBranch === (string) $branch->id)>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
            @endif

            <select name="status"
                    aria-label="Filter by status"
                    class="custom-select-source">
                <option value="">All statuses</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="inactive" @selected($status === 'inactive')>Inactive</option>
            </select>

            <button type="submit" class="filter-button"><i class="fa-solid fa-filter"></i>  Apply filters</button>

            <a href="{{ route('staff.index') }}#employee-directory"
               class="reset-button"><span><i class="fa-solid fa-rotate-left"></i>  </span>Reset</a>
        </form>

        <div class="table-scroll">
            <table class="staff-table">
                <thead>
                    <tr>
                        <th>EMPLOYEE</th>
                        <th>ACCOUNT ROLE</th>
                        <th>BRANCH</th>
                        <th>ACCESS ROLES</th>
                        <th>STATUS</th>
                        <th>DATE ADDED</th>
                        <th class="actions-heading">ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($staff as $member)
                        <tr>
                            <td>
                                <div class="employee-cell">
                                    <div class="employee-avatar">
                                        {{ strtoupper(substr($member->name, 0, 1)) }}
                                    </div>

                                    <div class="employee-details">
                                        <div class="employee-name">{{ $member->name }}</div>
                                        <div class="employee-email">{{ $member->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="account-role">
                                    {{ ucfirst($member->role ?? 'N/A') }}
                                </span>
                            </td>

                            <td>
                                @forelse($member->branches as $branch)
                                    <span class="branch-chip">{{ $branch->name }}</span>
                                @empty
                                    <span class="not-assigned">No branch assigned</span>
                                @endforelse
                            </td>

                            <td>
                                @forelse($member->roles as $assignedRole)
                                    <span class="role-chip">{{ $assignedRole->name }}</span>
                                @empty
                                    <span class="not-assigned">No role assigned</span>
                                @endforelse
                            </td>

                            <td>
                                @if($member->active)
                                    <span class="status-pill active"><span></span> Active</span>
                                @else
                                    <span class="status-pill inactive"><span></span> Inactive</span>
                                @endif
                            </td>

                            <td class="date-cell">
                                {{ $member->created_at?->format('d M Y') ?? '—' }}
                            </td>

                            <td>
                                <div class="staff-actions">
                                    @if(!$member->is($user) && !$member->isCompanyOwner())
                                        <a href="{{ route('staff.edit', $member) }}"
                                           class="action-button action-edit">Edit</a>

                                        <form method="POST"
                                              action="{{ route('staff.status', $member) }}"
                                              onsubmit="return confirm('Are you sure you want to {{ $member->active ? 'deactivate' : 'activate' }} this employee?');">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit" class="action-button action-status">
                                                {{ $member->active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>

                                        <form method="POST"
                                              action="{{ route('staff.destroy', $member) }}"
                                              onsubmit="return confirm('Permanently delete this employee account? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-button action-delete">
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <span class="protected-label">Protected account</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <h3>No employees found</h3>
                                    <p>Try changing your search or filter criteria.</p>

                                    <a href="{{ route('staff.index') }}#employee-directory"
                                       class="reset-button">Clear filters</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($staff->hasPages())
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Showing {{ $staff->firstItem() }}–{{ $staff->lastItem() }}
                    of {{ $staff->total() }} employees
                </div>

                {{ $staff->appends(request()->query())->links() }}
            </div>
        @endif

    </div>

    {{-- ADD EMPLOYEE --}}
    <div class="content-card add-employee-panel" id="add-employee">

        <div class="card-heading">
            <div class="heading-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 5V19M5 12H19"
                          stroke="currentColor"
                          stroke-width="1.8"
                          stroke-linecap="round"/>
                </svg>
            </div>

            <div class="heading-copy">
                <h2>Add a New Employee</h2>
                <p>Register a new member of your team and assign their branch.</p>
            </div>
        </div>

        <form method="POST"
              action="{{ route('staff.store') }}"
              class="employee-form"
              id="add-employee-form">

            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label for="name">Full name <span>*</span></label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Enter employee's full name"
                           maxlength="255"
                           required>
                    @error('name')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email address <span>*</span></label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="employee@example.com"
                           maxlength="255"
                           required>
                    @error('email')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="role">Employee role <span>*</span></label>
                    <select id="role" name="role" class="custom-select-source" required>
                        <option value="">Select employee role</option>

                        @foreach($roles as $role)
                            @if($role->name !== 'Company Owner' && ($role->name !== 'Admin' || $isCompanyOwner))
                                <option value="{{ $role->name }}"
                                    @selected(old('role') === $role->name)>
                                    {{ $role->name }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    @error('role')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="branch_id">Assigned branch <span>*</span></label>
                    <select id="branch_id"
                            name="branch_id"
                            class="custom-select-source"
                            required>
                        <option value="">Select employee branch</option>

                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}"
                                @selected((string) old('branch_id') === (string) $branch->id)>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('branch_id')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                    @if($branches->isEmpty())
                        <small class="field-error">
                            No available branches. Create or activate a branch first.
                        </small>
                    @endif
                </div>

                <div class="form-group">
                    <label for="pin">Employee PIN <span>*</span></label>
                    <input type="password"
                           id="pin"
                           name="pin"
                           placeholder="Create a 4–6 digit PIN"
                           inputmode="numeric"
                           pattern="[0-9]{4,6}"
                           minlength="4"
                           maxlength="6"
                           required
                           autocomplete="new-password">
                    @error('pin')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="pin_confirmation">Confirm PIN <span>*</span></label>
                    <input type="password"
                           id="pin_confirmation"
                           name="pin_confirmation"
                           placeholder="Enter the PIN again"
                           inputmode="numeric"
                           pattern="[0-9]{4,6}"
                           minlength="4"
                           maxlength="6"
                           required
                           autocomplete="new-password">
                    @error('pin_confirmation')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            @if($canManageIndividualPermissions)
                <div class="permission-panel">

                    <div class="permission-panel-heading">
                        <div>
                            <h3>Individual Permissions</h3>
                            <p>
                                Customize this employee's access independently
                                of their assigned role.
                            </p>
                        </div>

                        <span class="permission-owner-label">OWNER CONTROL</span>
                    </div>

                    <div class="permission-legend">
                        <span><strong>Inherit:</strong> Use role permissions</span>
                        <span><strong>Allow:</strong> Grant access</span>
                        <span><strong>Deny:</strong> Block access</span>
                    </div>

                    <div class="permission-grid">
                        @foreach($permissions as $permission)
                            <div class="permission-item">
                                <div class="permission-item-copy">
                                    <span class="permission-name">
                                        {{ ucwords(str_replace(['.', '_', '-'], ' ', $permission->name)) }}
                                    </span>
                                </div>

                                <select
                                    name="permission_overrides[{{ $permission->id }}]"
                                    class="custom-select-source permission-select"
                                    aria-label="Permission setting for {{ $permission->name }}">

                                    <option value="inherit"
                                        @selected(old('permission_overrides.'.$permission->id, 'inherit') === 'inherit')>
                                        Inherit
                                    </option>

                                    <option value="allow"
                                        @selected(old('permission_overrides.'.$permission->id) === 'allow')>
                                        Allow
                                    </option>

                                    <option value="deny"
                                        @selected(old('permission_overrides.'.$permission->id) === 'deny')>
                                        Deny
                                    </option>
                                </select>
                            </div>
                        @endforeach
                    </div>

                    @error('permission_overrides')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                    @error('permission_overrides.*')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                </div>
            @endif

            <div class="form-footer">
                <div class="form-note">
                    <span class="note-dot"></span>
                    Required fields must be completed.
                </div>

                <button type="submit"
                        class="submit-button"
                        @disabled($branches->isEmpty())>
                    Create employee <span>→</span>
                </button>
            </div>

        </form>
    </div>

</div>

@endsection

@push('styles')
<style>
.staff-page {
    width:calc(100% + 16px);
    margin:0 0 0 -8px !important;
    padding:0 !important;
    max-width:none;
    min-width:0;
    color:var(--text, #172b24);
    font-family:Inter, "Segoe UI", Arial, sans-serif;
    font-size:13px;
}

#employee-directory,
#add-employee {
    scroll-margin-top:24px;
}

.staff-header {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:16px;
    margin-bottom:18px;
}

.primary-button {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:9px;
    min-height:38px;
    padding:9px 15px;
    border-radius:7px;
    background:#15803d;
    color:#fff;
    text-decoration:none;
    font-size:11px;
    font-weight:750;
    transition:background .2s ease;
    white-space:nowrap;
}

.primary-button:hover {
    background:#166534;
    color:#fff;
}

.primary-button span {
    font-size:18px;
    line-height:12px;
}

.stats-grid {
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:13px;
    margin-bottom:17px;
}

.stat-card,
.content-card {
    background:var(--surface, #fff);
    border:1px solid var(--border, #e5eee8);
    border-radius:9px;
    box-shadow:none;
}

.stat-card {
    padding:15px 17px;
}

.stat-top {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    font-size:11px;
    color:var(--text-2, #718078);
    font-weight:650;
}

.stat-value {
    color:var(--text, #172b24);
    font-size:25px;
    font-weight:800;
    letter-spacing:-.7px;
    margin-top:9px;
}

.alert {
    display:flex;
    align-items:flex-start;
    gap:10px;
    padding:11px 13px;
    border-radius:7px;
    margin-bottom:14px;
    font-size:11px;
}

.alert-success {
    color:#166534;
    background:#f0fdf4;
    border:1px solid #bbf7d0;
}

.alert-error {
    color:#b42318;
    background:#fff7f7;
    border:1px solid #fecaca;
}

.alert-symbol {
    font-weight:800;
    font-size:14px;
}

.alert ul {
    margin:6px 0 0;
    padding-left:18px;
}

.content-card {
    overflow:visible;
    margin-bottom:17px;
}

.staff-panel {
    overflow:visible;
}

.card-heading {
    display:flex;
    align-items:center;
    gap:12px;
    padding:16px 18px;
    border-bottom:1px solid var(--border, #edf2ee);
}

.heading-icon {
    width:34px;
    height:34px;
    display:grid;
    place-items:center;
    flex-shrink:0;
    color:#166534;
    background:#dcfce7;
    border-radius:8px;
}

.heading-icon svg {
    width:18px;
    height:18px;
}

.heading-copy h2,
.directory-heading h2 {
    font-size:14px;
    font-weight:800;
    margin:0;
    color:var(--text, #172b24);
}

.heading-copy p,
.directory-heading p {
    font-size:10px;
    color:var(--text-2, #849188);
    margin:4px 0 0;
}

.employee-form {
    padding:18px;
}

.form-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:16px;
}

.form-group {
    display:flex;
    flex-direction:column;
    gap:7px;
    min-width:0;
}

.form-group label {
    font-size:11px;
    color:var(--text, #34483c);
    font-weight:750;
}

.form-group label span {
    color:#dc2626;
}

.form-group input {
    width:100%;
    height:38px;
    border:1px solid var(--border, #dfe8e2);
    border-radius:6px;
    padding:0 11px;
    background:var(--surface, #fff);
    color:var(--text, #172b24);
    font-family:inherit;
    font-size:11px;
    outline:none;
    transition:border-color .18s ease;
}

.form-group input:hover {
    border-color:var(--border-strong, #b8c9bd);
}

.form-group input:focus {
    border:1px solid #15803d;
    outline:none;
    box-shadow:none;
}

.form-group input::placeholder {
    color:#a0aaa3;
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

/* CUSTOM DROPDOWNS */
.custom-dropdown {
    position:relative;
    width:100%;
    min-width:0;
}

.custom-dropdown-trigger {
    width:100%;
    height:38px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:0 11px;
    border:1px solid var(--border, #dfe8e2);
    border-radius:6px;
    background:var(--surface, #fff);
    color:var(--text, #172b24);
    font-family:inherit;
    font-size:11px;
    font-weight:600;
    text-align:left;
    cursor:pointer;
    outline:none;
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
    font-weight:500;
}

.dropdown-value {
    color:var(--text, #172b24);
}

.dropdown-arrow {
    width:14px;
    height:14px;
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
    border-radius:7px;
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
    border-radius:5px;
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
    font-size:11px;
}

.field-error {
    color:#dc2626;
    font-size:10px;
}

/* PERMISSIONS */
.permission-panel {
    margin-top:19px;
    padding:15px;
    border:1px solid var(--border, #e5eee8);
    border-radius:8px;
    background:var(--surface-2, #f8faf9);
}

.permission-panel-heading {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:15px;
    margin-bottom:13px;
}

.permission-panel-heading h3 {
    margin:0;
    color:var(--text, #172b24);
    font-size:13px;
    font-weight:800;
}

.permission-panel-heading p {
    margin:4px 0 0;
    color:var(--text-2, #718078);
    font-size:10px;
    line-height:1.6;
}

.permission-owner-label {
    flex-shrink:0;
    padding:5px 7px;
    border-radius:5px;
    background:#dcfce7;
    color:#166534;
    font-size:9px;
    font-weight:800;
    letter-spacing:.4px;
}

.permission-legend {
    display:flex;
    flex-wrap:wrap;
    gap:8px 16px;
    padding:10px 0;
    margin-bottom:10px;
    border-top:1px solid var(--border, #e5eee8);
    border-bottom:1px solid var(--border, #e5eee8);
    color:var(--text-2, #718078);
    font-size:10px;
}

.permission-legend strong {
    color:var(--text, #34483c);
}

.permission-grid {
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:8px;
}

.permission-item {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    min-width:0;
    padding:9px;
    border:1px solid var(--border, #e5eee8);
    border-radius:7px;
    background:var(--surface, #fff);
}

.permission-item-copy {
    min-width:0;
}

.permission-name {
    color:var(--text, #34483c);
    font-size:10px;
    font-weight:750;
}

.permission-select {
    width:100px;
    flex-shrink:0;
}

.permission-item .custom-dropdown-trigger {
    height:32px;
    padding:0 8px;
    font-size:10px;
}

.permission-item .dropdown-menu {
    min-width:120px;
}

/* FORM FOOTER */
.form-footer {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
    border-top:1px solid var(--border, #edf2ee);
    margin-top:19px;
    padding-top:15px;
}

.form-note {
    display:flex;
    align-items:center;
    gap:8px;
    color:var(--text-2, #87938c);
    font-size:10px;
}

.note-dot {
    width:7px;
    height:7px;
    border-radius:50%;
    background:#16a34a;
    flex-shrink:0;
}

.submit-button {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:12px;
    border:0;
    border-radius:6px;
    padding:10px 15px;
    background:#15803d;
    color:#fff;
    font-family:inherit;
    font-size:11px;
    font-weight:800;
    cursor:pointer;
    transition:background .2s ease;
}

.submit-button:hover {
    background:#14532d;
}

.submit-button:disabled {
    opacity:.5;
    cursor:not-allowed;
}

/* DIRECTORY */
.directory-heading {
    justify-content:space-between;
    border-bottom:0;
}

.record-count {
    font-size:10px;
    color:#166534;
    background:#f0fdf4;
    border:1px solid #dcfce7;
    padding:6px 9px;
    border-radius:6px;
    white-space:nowrap;
    font-weight:800;
}

/* FILTER BAR */
.filter-bar {
    display:flex;
    align-items:center;
    gap:8px;
    padding:0 18px 13px;
    flex-wrap:nowrap;
    width:100%;
}

.search-field {
    height:36px;
    display:flex;
    align-items:center;
    gap:8px;
    border:1px solid var(--border, #dfe8e2);
    border-radius:6px;
    padding:0 10px;
    flex:1;
    min-width:190px;
    background:var(--surface, #fff);
    transition:border-color .18s ease;
}

.search-field:focus-within {
    border:1px solid #15803d;
}

.search-field svg {
    width:15px;
    height:15px;
    color:var(--text-3, #87938c);
    flex-shrink:0;
}

.search-field input {
    width:100%;
    border:0;
    outline:0;
    box-shadow:none;
    font-family:inherit;
    font-size:11px;
    color:var(--text, #172b24);
    background:transparent;
}

.search-field input:focus {
    border:0;
    outline:0;
    box-shadow:none;
}

.filter-bar .custom-dropdown {
    width:auto;
    min-width:120px;
    flex-shrink:0;
}

.filter-bar .custom-dropdown-trigger {
    height:36px;
    font-size:10px;
}

.filter-button {
    height:36px;
    flex-shrink:0;
    background:#15803d;
    color:#fff;
    border:0;
    border-radius:6px;
    padding:0 12px;
    font-family:inherit;
    font-size:10px;
    font-weight:800;
    cursor:pointer;
    white-space:nowrap;
    transition:background .2s ease;
}

.filter-button:hover {
    background:#14532d;
}

.staff-page .reset-button {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    height:36px;
    min-width:75px;
    flex-shrink:0;
    padding:0 11px;
    border:1px solid var(--border, #dce5df);
    border-radius:6px;
    background:var(--surface, #fff);
    color:var(--text-2, #64756b);
    font-family:inherit;
    font-size:10px;
    font-weight:800;
    text-decoration:none;
    white-space:nowrap;
    transition:border-color .2s ease, background .2s ease, color .2s ease;
}

.staff-page .reset-button:hover {
    background:#f0fdf4;
    border-color:#15803d;
    color:#166534;
}

/* TABLE */
.table-scroll {
    width:100%;
    overflow-x:auto;
}

.staff-table {
    width:100%;
    border-collapse:collapse;
    min-width:1100px;
}

.staff-table thead {
    background:var(--surface-2, #f8faf9);
}

.staff-table th {
    padding:11px 13px;
    text-align:left;
    font-size:9px;
    letter-spacing:.5px;
    color:var(--text-3, #849188);
    font-weight:800;
    border-top:1px solid var(--border, #edf2ee);
    border-bottom:1px solid var(--border, #edf2ee);
    white-space:nowrap;
}

.staff-table td {
    padding:12px 13px;
    border-bottom:1px solid var(--border, #edf2ee);
    font-size:11px;
    color:var(--text-2, #46564d);
    vertical-align:middle;
}

.staff-table tbody tr:last-child td {
    border-bottom:0;
}

.staff-table tbody tr:hover {
    background:var(--surface-2, #f8faf9);
}

.employee-cell {
    display:flex;
    align-items:center;
    gap:10px;
}

.employee-avatar {
    width:33px;
    height:33px;
    border-radius:8px;
    background:#dcfce7;
    color:#166534;
    display:grid;
    place-items:center;
    font-weight:800;
    font-size:12px;
    flex-shrink:0;
}

.employee-name {
    font-size:11px;
    font-weight:800;
    color:var(--text, #172b24);
}

.employee-email {
    font-size:10px;
    color:var(--text-3, #849188);
    margin-top:3px;
}

.account-role {
    font-weight:700;
    color:var(--text, #34483c);
}

.role-chip,
.branch-chip {
    display:inline-block;
    padding:4px 7px;
    border-radius:5px;
    font-size:9px;
    font-weight:700;
    margin:2px 3px 2px 0;
}

.role-chip {
    background:#f0fdf4;
    color:#166534;
    border:1px solid #dcfce7;
}

.branch-chip {
    background:#eff6ff;
    color:#1d4ed8;
    border:1px solid #dbeafe;
}

.not-assigned {
    color:var(--text-3, #9aa69e);
    font-size:10px;
}

.status-pill {
    display:inline-flex;
    align-items:center;
    gap:6px;
    border-radius:20px;
    padding:4px 8px;
    font-size:9px;
    font-weight:800;
    white-space:nowrap;
}

.status-pill span {
    width:6px;
    height:6px;
    border-radius:50%;
    background:currentColor;
}

.status-pill.active {
    background:#dcfce7;
    color:#166534;
}

.status-pill.inactive {
    background:#f1f5f3;
    color:#64756b;
}

.date-cell {
    color:var(--text-2, #718078)!important;
    white-space:nowrap;
}

.actions-heading {
    min-width:225px;
}

.staff-actions {
    display:flex;
    align-items:center;
    gap:5px;
    white-space:nowrap;
}

.staff-actions form {
    margin:0;
}

.action-button {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:6px 8px;
    border-radius:5px;
    font-family:inherit;
    font-size:9px;
    font-weight:800;
    text-decoration:none;
    border:1px solid transparent;
    cursor:pointer;
    transition:background .18s ease, border-color .18s ease;
}

.action-edit {
    background:#eff6ff;
    color:#1d4ed8;
    border-color:#dbeafe;
}

.action-edit:hover {
    background:#dbeafe;
}

.action-status {
    background:#f0fdf4;
    color:#166534;
    border-color:#dcfce7;
}

.action-status:hover {
    background:#dcfce7;
}

.action-delete {
    background:#fff1f2;
    color:#be123c;
    border-color:#ffe4e6;
}

.action-delete:hover {
    background:#ffe4e6;
}

.protected-label {
    color:var(--text-3, #849188);
    font-size:10px;
    font-weight:700;
}

.empty-state {
    text-align:center;
    padding:38px 15px;
}

.empty-state h3 {
    font-size:13px;
    margin:0;
    color:var(--text, #172b24);
}

.empty-state p {
    font-size:10px;
    color:var(--text-2, #849188);
    margin:6px 0 12px;
}

.pagination-wrap {
    padding:13px 18px;
    border-top:1px solid var(--border, #edf2ee);
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:15px;
}

.pagination-info {
    font-size:10px;
    color:var(--text-2, #849188);
}

/* RESPONSIVE */
@media(max-width:1100px) {
    .filter-bar {
        flex-wrap:wrap;
    }

    .search-field {
        flex-basis:100%;
    }

    .filter-bar .custom-dropdown {
        flex:1 1 140px;
    }
}

@media(max-width:600px) {
    .staff-page {
        width:100%;
        margin:0!important;
        padding:0!important;
    }

    .stats-grid {
        grid-template-columns:1fr;
        gap:9px;
    }

    .stat-card {
        padding:13px 15px;
    }

    .form-grid {
        grid-template-columns:1fr;
    }

    .employee-form {
        padding:15px 13px;
    }

    .form-footer {
        align-items:flex-start;
        flex-direction:column;
    }

    .submit-button {
        width:100%;
    }

    .filter-bar {
        padding:0 13px 13px;
        flex-wrap:wrap;
    }

    .search-field {
        flex:1 1 100%;
        min-width:100%;
    }

    .filter-bar .custom-dropdown {
        flex:1 1 calc(50% - 5px);
        min-width:0;
    }

    .filter-button {
        flex:1 1 auto;
    }

    .card-heading {
        padding:14px 13px;
    }

    .pagination-wrap {
        align-items:flex-start;
        flex-direction:column;
    }

    .permission-panel {
        padding:12px;
    }

    .permission-grid {
        grid-template-columns:1fr;
    }

    .permission-panel-heading {
        flex-direction:column;
    }

    .directory-heading {
        align-items:flex-start;
    }
}

/* DARK MODE */
.dark .staff-page .stat-card,
.dark .staff-page .content-card,
.dark .staff-page .permission-item,
.dark .staff-page .custom-dropdown-trigger,
.dark .staff-page .dropdown-menu,
.dark .staff-page .search-field,
.dark .staff-page .form-group input {
    background:#17231b;
    border-color:#2b3b30;
    color:#e5eee8;
}

.dark .staff-page .stat-value,
.dark .staff-page .heading-copy h2,
.dark .staff-page .directory-heading h2,
.dark .staff-page .permission-panel-heading h3,
.dark .staff-page .permission-name,
.dark .staff-page .employee-name,
.dark .staff-page .account-role,
.dark .staff-page .form-group label {
    color:#e5eee8;
}

.dark .staff-page .staff-table thead,
.dark .staff-page .permission-panel {
    background:#111a14;
}

.dark .staff-page .staff-table th,
.dark .staff-page .staff-table td,
.dark .staff-page .card-heading,
.dark .staff-page .form-footer,
.dark .staff-page .pagination-wrap,
.dark .staff-page .permission-legend {
    border-color:#2b3b30;
}

.dark .staff-page .staff-table tbody tr:hover {
    background:#1c3023;
}

.dark .staff-page .dropdown-option {
    color:#e5eee8;
}

.dark .staff-page .dropdown-option:hover,
.dark .staff-page .dropdown-option.highlighted,
.dark .staff-page .dropdown-option.selected {
    background:#1c3023;
    color:#4ade80;
}

.dark .staff-page .branch-chip {
    background:#1e3a5f;
    border-color:#1d4ed8;
    color:#bfdbfe;
}

.dark .staff-page .role-chip {
    background:#1c3023;
    border-color:#2b6240;
    color:#4ade80;
}

.dark .staff-page .record-count {
    background:#1c3023;
    border-color:#2b6240;
    color:#4ade80;
}

.dark .staff-page .staff-page .reset-button,
.dark .staff-page .reset-button {
    background:#17231b;
    border-color:#405346;
    color:#cbd5ce;
}

.dark .staff-page .reset-button:hover {
    background:#1c3023;
    border-color:#4ade80;
    color:#4ade80;
}

.dark .staff-page .permission-legend strong {
    color:#e5eee8;
}

.dark .staff-page .dropdown-placeholder {
    color:#9aaba0;
}

.dark .staff-page .dropdown-value,
.dark .staff-page .search-field input {
    color:#e5eee8;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterForm = document.getElementById('staff-filter-form');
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
        trigger.setAttribute('aria-controls', 'staff-dropdown-menu-' + dropdownNumber);
        trigger.setAttribute('aria-label', select.getAttribute('aria-label') || 'Select an option');

        const menu = document.createElement('div');
        menu.className = 'dropdown-menu';
        menu.id = 'staff-dropdown-menu-' + dropdownNumber;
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

            highlighted?.button.scrollIntoView({
                block: 'nearest'
            });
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
                button.setAttribute('aria-selected', option.selected ? 'true' : 'false');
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

    if (filterForm) {
        filterForm.addEventListener('submit', function () {
            closeAll();
        });
    }

    function scrollToEmployeeDirectory() {
        if (window.location.hash !== '#employee-directory') {
            return;
        }

        document.getElementById('employee-directory')?.scrollIntoView({
            behavior: 'auto',
            block: 'start'
        });
    }

    if (window.location.hash === '#employee-directory') {
        window.addEventListener('load', function () {
            requestAnimationFrame(function () {
                requestAnimationFrame(scrollToEmployeeDirectory);
            });
        });

        if (document.readyState === 'complete') {
            requestAnimationFrame(scrollToEmployeeDirectory);
        }
    }

    document.querySelector('.primary-button[href="#add-employee"]')
        ?.addEventListener('click', function () {
            document.getElementById('add-employee')?.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });

});
</script>
@endpush
```