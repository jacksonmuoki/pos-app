```blade
@extends('layouts.app')

@section('title', 'Roles & Permissions')
@section('page-heading', 'Roles & Permissions')

@section('content')

<div class="staff-roles">

    <div class="page-intro">
        <div>
            <h2>Roles & Permissions</h2>
            <p>Control what each staff role can access and manage.</p>
        </div>

        <a href="{{ route('staff.index') }}" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Staff
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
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

    {{-- CREATE ROLE --}}
    <section class="create-panel">

        <div class="section-heading">
            <div>
                <h3>Create Staff Role</h3>
                <p>Create a role and select the permissions it should receive.</p>
            </div>

            <span class="section-icon">
                <i class="fa-solid fa-user-plus"></i>
            </span>
        </div>

        <form method="POST" action="{{ route('staff.roles.store') }}">
            @csrf

            <div class="form-group">
                <label for="role-name">Role Name</label>

                <input
                    id="role-name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="e.g. Supervisor"
                    maxlength="100"
                    required
                >
            </div>

            <div class="permission-heading">
                <strong>Available Permissions</strong>
                <span>{{ $permissions->count() }} permissions</span>
            </div>

            <div class="permission-grid">
                @forelse($permissions as $permission)
                    <label class="permission-item">
                        <input
                            type="checkbox"
                            name="permissions[]"
                            value="{{ $permission->id }}"
                            {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}
                        >

                        <span>
                            <strong>
                                {{ ucwords(str_replace(['.', '_', '-'], ' ', $permission->name)) }}
                            </strong>
                            <small>{{ $permission->name }}</small>
                        </span>
                    </label>
                @empty
                    <p class="no-permissions">
                        No permissions have been created yet.
                    </p>
                @endforelse
            </div>

            <button type="submit" class="primary-btn">
                <i class="fa-solid fa-plus"></i>
                Create Role
            </button>
        </form>

    </section>

    {{-- EXISTING ROLES --}}
    <div class="roles-heading">
        <div>
            <h3>Existing Roles</h3>
            <p>Manage the permissions assigned to each role.</p>
        </div>

        <span class="role-count">
            {{ $roles->count() }} roles
        </span>
    </div>

    @forelse($roles as $role)

        <section class="role-card">

            <div class="role-card-heading">

                <div class="role-avatar">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div class="role-info">
                    <h3>{{ $role->name }}</h3>
                    <p>
                        {{ $role->permissions->count() }} assigned permissions
                    </p>
                </div>

                <span class="role-guard">
                    {{ $role->guard_name }}
                </span>

            </div>

            <form
                method="POST"
                action="{{ route('staff.roles.update', $role) }}"
            >
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Role Name</label>

                    <input
                        type="text"
                        name="name"
                        value="{{ $role->name }}"
                        maxlength="100"
                        required
                    >
                </div>

                <div class="permission-heading">
                    <strong>Role Permissions</strong>
                    <span>Select all permissions this role should have.</span>
                </div>

                <div class="permission-grid">

                    @foreach($permissions as $permission)

                        <label class="permission-item">

                            <input
                                type="checkbox"
                                name="permissions[]"
                                value="{{ $permission->id }}"
                                {{ $role->permissions->contains('id', $permission->id) ? 'checked' : '' }}
                            >

                            <span>
                                <strong>
                                    {{ ucwords(str_replace(['.', '_', '-'], ' ', $permission->name)) }}
                                </strong>

                                <small>{{ $permission->name }}</small>
                            </span>

                        </label>

                    @endforeach

                </div>

                <div class="role-actions">
                    <button type="submit" class="primary-btn">
                        <i class="fa-solid fa-save"></i>
                        Save Changes
                    </button>
                </div>

            </form>

            <div class="delete-role">

                <form
                    method="POST"
                    action="{{ route('staff.roles.destroy', $role) }}"
                    onsubmit="return confirm('Are you sure you want to delete this role?');"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="delete-btn">
                        <i class="fa-solid fa-trash"></i>
                        Delete Role
                    </button>
                </form>

            </div>

        </section>

    @empty

        <div class="empty-state">
            <div class="empty-icon">
                <i class="fa-solid fa-user-shield"></i>
            </div>

            <h3>No staff roles found</h3>
            <p>Create your first staff role above.</p>
        </div>

    @endforelse

</div>

<style>
/* =========================================================
   STAFF ROLES — PAGE FOUNDATION
========================================================= */

.staff-roles {
    width: calc(100% + 16px);
    margin: 0 0 0 -8px !important;
    padding: 0 !important;
    max-width: none;
    min-width: 0;

    color: var(--text, #172b24);
    font-family: Inter, "Segoe UI", Arial, sans-serif;
    font-size: 13px;
}

.staff-roles *,
.staff-roles *::before,
.staff-roles *::after {
    box-sizing: border-box;
}

/* =========================================================
   PAGE HEADINGS
========================================================= */

.staff-roles .page-intro,
.staff-roles .roles-heading,
.staff-roles .section-heading,
.staff-roles .role-card-heading,
.staff-roles .role-actions,
.staff-roles .permission-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.staff-roles .page-intro {
    margin-bottom: 20px;
}

.staff-roles .page-intro h2 {
    margin: 0 0 5px;
    font-size: 20px;
    font-weight: 750;
    letter-spacing: -0.4px;
    color: var(--text, #172b24);
}

.staff-roles .roles-heading h3,
.staff-roles .section-heading h3 {
    margin: 0 0 5px;
    font-size: 16px;
    font-weight: 750;
    color: var(--text, #172b24);
}

.staff-roles .page-intro p,
.staff-roles .roles-heading p,
.staff-roles .section-heading p {
    margin: 0;
    color: var(--muted, #64748b);
    font-size: 12px;
    line-height: 1.5;
}

/* =========================================================
   BUTTONS
========================================================= */

.staff-roles .back-btn,
.staff-roles .primary-btn,
.staff-roles .delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    min-height: 38px;
    padding: 9px 14px;

    border-radius: 7px;
    text-decoration: none;
    font-family: inherit;
    font-size: 12px;
    font-weight: 650;

    cursor: pointer;
    border: 1px solid transparent;

    transition:
        background-color 0.18s ease,
        border-color 0.18s ease,
        color 0.18s ease;
}

.staff-roles .back-btn {
    background: var(--soft, #f1f5f9);
    border-color: var(--border, #e2e8f0);
    color: var(--text, #334155);
    white-space: nowrap;
}

.staff-roles .back-btn:hover {
    background: var(--hover-bg, #e8f3eb);
    border-color: var(--green, #15803d);
    color: var(--green, #15803d);
}

.staff-roles .primary-btn {
    background: #15803d;
    color: #fff;
    border-color: #15803d;
}

.staff-roles .primary-btn:hover {
    background: #166534;
    border-color: #166534;
}

.staff-roles .delete-btn {
    background: #fff1f2;
    color: #be123c;
    border-color: #ffe4e6;
}

.staff-roles .delete-btn:hover {
    background: #ffe4e6;
    border-color: #fecdd3;
    color: #9f1239;
}

.staff-roles button:focus-visible,
.staff-roles a:focus-visible {
    outline: 2px solid #15803d;
    outline-offset: 2px;
}

/* =========================================================
   PANELS AND CARDS
========================================================= */

.staff-roles .create-panel,
.staff-roles .role-card,
.staff-roles .empty-state {
    background: var(--card, #fff);
    border: 1px solid var(--border, #e5e7eb);
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 18px;
}

.staff-roles .section-heading {
    margin-bottom: 20px;
}

.staff-roles .section-icon,
.staff-roles .role-avatar,
.staff-roles .empty-icon {
    width: 42px;
    height: 42px;
    flex-shrink: 0;

    display: grid;
    place-items: center;

    background: #e9f8ee;
    color: #15803d;
    border-radius: 9px;
    font-size: 16px;
}

/* =========================================================
   FORM FIELDS
========================================================= */

.staff-roles .form-group {
    margin-bottom: 17px;
}

.staff-roles .form-group label {
    display: block;
    margin-bottom: 7px;

    color: var(--text, #263b30);
    font-size: 12px;
    font-weight: 650;
}

.staff-roles .form-group input {
    display: block;
    width: 100%;
    min-height: 40px;
    padding: 9px 11px;

    background: var(--input-bg, var(--card, #fff));
    color: var(--text, #172b24);

    border: 1px solid var(--strong-border, #d1d9d3);
    border-radius: 7px;

    outline: none;
    box-shadow: none;

    font-family: inherit;
    font-size: 13px;

    transition: border-color 0.15s ease;
}

.staff-roles .form-group input::placeholder {
    color: var(--muted, #94a3a8);
}

.staff-roles .form-group input:hover {
    border-color: var(--strong-border, #aab8ae);
}

.staff-roles .form-group input:focus {
    border: 1px solid #15803d;
    outline: none;
    box-shadow: none;
}

/* =========================================================
   PERMISSIONS
========================================================= */

.staff-roles .permission-heading {
    margin: 19px 0 11px;
    font-size: 12px;
}

.staff-roles .permission-heading strong {
    color: var(--text, #263b30);
    font-weight: 700;
}

.staff-roles .permission-heading span {
    color: var(--muted, #64748b);
    font-size: 11px;
    font-weight: 400;
}

.staff-roles .permission-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 9px;
    margin-bottom: 18px;
}

.staff-roles .permission-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;

    min-width: 0;
    padding: 11px;

    background: var(--soft-card, #f8fafc);
    border: 1px solid var(--border, #e2e8f0);
    border-radius: 8px;

    cursor: pointer;

    transition:
        background-color 0.15s ease,
        border-color 0.15s ease;
}

.staff-roles .permission-item:hover {
    background: var(--hover-bg, #f0fdf4);
    border-color: #a7d8b5;
}

.staff-roles .permission-item:has(input:checked) {
    background: #f0fdf4;
    border-color: #86c99d;
}

.staff-roles .permission-item input {
    width: 15px;
    height: 15px;
    flex-shrink: 0;
    margin: 2px 0 0;

    accent-color: #15803d;
    cursor: pointer;
}

.staff-roles .permission-item span {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.staff-roles .permission-item strong {
    color: var(--text, #263b30);
    font-size: 12px;
    font-weight: 650;
    line-height: 1.4;
}

.staff-roles .permission-item small {
    color: var(--muted, #64748b);
    font-size: 10px;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.staff-roles .no-permissions {
    color: var(--muted, #64748b);
    font-size: 12px;
}

/* =========================================================
   EXISTING ROLES
========================================================= */

.staff-roles .roles-heading {
    margin: 26px 0 14px;
}

.staff-roles .role-count,
.staff-roles .role-guard {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 6px 10px;
    border-radius: 20px;

    background: var(--soft, #f1f5f9);
    border: 1px solid var(--border, #e2e8f0);

    color: var(--muted, #475569);
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.staff-roles .role-card {
    margin-bottom: 14px;
}

.staff-roles .role-card-heading {
    justify-content: flex-start;
    margin-bottom: 18px;
}

.staff-roles .role-avatar {
    width: 42px;
    height: 42px;
}

.staff-roles .role-info {
    flex: 1;
    min-width: 0;
}

.staff-roles .role-info h3 {
    margin: 0 0 4px;
    color: var(--text, #172b24);
    font-size: 14px;
    font-weight: 750;
}

.staff-roles .role-info p {
    margin: 0;
    color: var(--muted, #64748b);
    font-size: 11px;
}

.staff-roles .role-actions {
    justify-content: flex-end;
    margin-top: 5px;
}

/* =========================================================
   DELETE ROLE
========================================================= */

.staff-roles .delete-role {
    display: flex;
    justify-content: flex-end;

    border-top: 1px solid var(--border, #f1f5f9);
    padding-top: 13px;
    margin-top: 17px;
}

/* =========================================================
   ALERTS
========================================================= */

.staff-roles .alert {
    display: flex;
    align-items: flex-start;
    gap: 9px;

    padding: 12px 14px;
    border-radius: 8px;
    margin-bottom: 15px;

    font-size: 12px;
    line-height: 1.5;
}

.staff-roles .alert.success {
    background: #ecfdf3;
    border: 1px solid #bbf7d0;
    color: #166534;
}

.staff-roles .alert.error {
    background: #fff1f2;
    border: 1px solid #fecdd3;
    color: #be123c;
}

.staff-roles .alert ul {
    margin: 6px 0 0;
    padding-left: 18px;
}

/* =========================================================
   EMPTY STATE
========================================================= */

.staff-roles .empty-state {
    padding: 35px 20px;
    text-align: center;
}

.staff-roles .empty-icon {
    margin: 0 auto 12px;
    width: 48px;
    height: 48px;
    font-size: 20px;
}

.staff-roles .empty-state h3 {
    margin: 0 0 6px;
    color: var(--text, #172b24);
    font-size: 15px;
    font-weight: 750;
}

.staff-roles .empty-state p {
    margin: 0;
    color: var(--muted, #64748b);
    font-size: 12px;
}

/* =========================================================
   DARK MODE
========================================================= */

.dark .staff-roles,
[data-theme="dark"] .staff-roles {
    color: #e5eee8;
}

.dark .staff-roles .page-intro h2,
.dark .staff-roles .roles-heading h3,
.dark .staff-roles .section-heading h3,
.dark .staff-roles .role-info h3,
.dark .staff-roles .empty-state h3,
.dark .staff-roles .form-group label,
.dark .staff-roles .permission-heading strong,
.dark .staff-roles .permission-item strong,
[data-theme="dark"] .staff-roles .page-intro h2,
[data-theme="dark"] .staff-roles .roles-heading h3,
[data-theme="dark"] .staff-roles .section-heading h3,
[data-theme="dark"] .staff-roles .role-info h3,
[data-theme="dark"] .staff-roles .empty-state h3,
[data-theme="dark"] .staff-roles .form-group label,
[data-theme="dark"] .staff-roles .permission-heading strong,
[data-theme="dark"] .staff-roles .permission-item strong {
    color: #e5eee8;
}

.dark .staff-roles .create-panel,
.dark .staff-roles .role-card,
.dark .staff-roles .empty-state,
[data-theme="dark"] .staff-roles .create-panel,
[data-theme="dark"] .staff-roles .role-card,
[data-theme="dark"] .staff-roles .empty-state {
    background: #17231b;
    border-color: #2b3b30;
}

.dark .staff-roles .form-group input,
[data-theme="dark"] .staff-roles .form-group input {
    background: #111a14;
    color: #e5eee8;
    border-color: #405346;
}

.dark .staff-roles .form-group input:focus,
[data-theme="dark"] .staff-roles .form-group input:focus {
    border-color: #4ade80;
    box-shadow: none;
}

.dark .staff-roles .permission-item,
[data-theme="dark"] .staff-roles .permission-item {
    background: #111a14;
    border-color: #2b3b30;
}

.dark .staff-roles .permission-item:hover,
[data-theme="dark"] .staff-roles .permission-item:hover {
    background: #1c3023;
    border-color: #4ade80;
}

.dark .staff-roles .permission-item:has(input:checked),
[data-theme="dark"] .staff-roles .permission-item:has(input:checked) {
    background: #1c3023;
    border-color: #4ade80;
}

.dark .staff-roles .section-icon,
.dark .staff-roles .role-avatar,
.dark .staff-roles .empty-icon,
[data-theme="dark"] .staff-roles .section-icon,
[data-theme="dark"] .staff-roles .role-avatar,
[data-theme="dark"] .staff-roles .empty-icon {
    background: #1c3023;
    color: #4ade80;
}

.dark .staff-roles .back-btn,
.dark .staff-roles .role-count,
.dark .staff-roles .role-guard,
[data-theme="dark"] .staff-roles .back-btn,
[data-theme="dark"] .staff-roles .role-count,
[data-theme="dark"] .staff-roles .role-guard {
    background: #1c3023;
    border-color: #2b3b30;
    color: #c5d5ca;
}

.dark .staff-roles .back-btn:hover,
[data-theme="dark"] .staff-roles .back-btn:hover {
    border-color: #4ade80;
    color: #4ade80;
}

.dark .staff-roles .delete-role,
[data-theme="dark"] .staff-roles .delete-role {
    border-top-color: #2b3b30;
}

.dark .staff-roles .delete-btn,
[data-theme="dark"] .staff-roles .delete-btn {
    background: #351b22;
    border-color: #59303a;
    color: #fda4af;
}

.dark .staff-roles .delete-btn:hover,
[data-theme="dark"] .staff-roles .delete-btn:hover {
    background: #48212a;
    border-color: #a34b5c;
}

.dark .staff-roles .alert.success,
[data-theme="dark"] .staff-roles .alert.success {
    background: #142d1d;
    border-color: #285b39;
    color: #86efac;
}

.dark .staff-roles .alert.error,
[data-theme="dark"] .staff-roles .alert.error {
    background: #351b22;
    border-color: #65313c;
    color: #fda4af;
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 700px) {
    .staff-roles .permission-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .staff-roles {
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
    }

    .staff-roles .page-intro,
    .staff-roles .roles-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
    }

    .staff-roles .page-intro {
        margin-bottom: 16px;
    }

    .staff-roles .create-panel,
    .staff-roles .role-card {
        padding: 14px;
        margin-bottom: 14px;
    }

    .staff-roles .permission-grid {
        grid-template-columns: 1fr;
    }

    .staff-roles .permission-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 4px;
    }

    .staff-roles .role-card-heading {
        flex-wrap: wrap;
    }

    .staff-roles .role-guard {
        margin-left: auto;
    }

    .staff-roles .role-actions {
        justify-content: stretch;
    }

    .staff-roles .role-actions .primary-btn {
        width: 100%;
    }

    .staff-roles .delete-role form,
    .staff-roles .delete-btn {
        width: 100%;
    }
}

@media (max-width: 380px) {
    .staff-roles .page-intro h2 {
        font-size: 18px;
    }

    .staff-roles .back-btn {
        width: 100%;
    }

    .staff-roles .role-guard {
        margin-left: 0;
    }
}
</style>

@endsection
```