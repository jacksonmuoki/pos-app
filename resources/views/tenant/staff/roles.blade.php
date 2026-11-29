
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
            <i class="fa-solid fa-arrow-left"></i> Back to Staff
        </a>
    </div>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert error">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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
                            <strong>{{ ucwords(str_replace(['.', '_', '-'], ' ', $permission->name)) }}</strong>
                            <small>{{ $permission->name }}</small>
                        </span>
                    </label>
                @empty
                    <p>No permissions have been created yet.</p>
                @endforelse
            </div>

            <button type="submit" class="primary-btn">
                <i class="fa-solid fa-plus"></i> Create Role
            </button>
        </form>
    </section>

    <div class="roles-heading">
        <div>
            <h3>Existing Roles</h3>
            <p>Manage the permissions assigned to each role.</p>
        </div>
        <span class="role-count">{{ $roles->count() }} roles</span>
    </div>

    @forelse($roles as $role)
        <section class="role-card">

            <div class="role-card-heading">
                <div class="role-avatar">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div class="role-info">
                    <h3>{{ $role->name }}</h3>
                    <p>{{ $role->permissions->count() }} assigned permissions</p>
                </div>

                <span class="role-guard">{{ $role->guard_name }}</span>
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
                                <strong>{{ ucwords(str_replace(['.', '_', '-'], ' ', $permission->name)) }}</strong>
                                <small>{{ $permission->name }}</small>
                            </span>
                        </label>
                    @endforeach
                </div>

                <div class="role-actions">
                    <button type="submit" class="primary-btn">
                        <i class="fa-solid fa-save"></i> Save Changes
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
                        <i class="fa-solid fa-trash"></i> Delete Role
                    </button>
                </form>
            </div>

        </section>
    @empty
        <div class="empty-state">
            <i class="fa-solid fa-user-shield"></i>
            <h3>No staff roles found</h3>
            <p>Create your first staff role above.</p>
        </div>
    @endforelse

</div>

<style>
.staff-roles {
    color: #1f2937;
}

.page-intro,
.roles-heading,
.section-heading,
.role-card-heading,
.role-actions,
.permission-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.page-intro {
    margin-bottom: 24px;
}

.page-intro h2,
.roles-heading h3,
.section-heading h3 {
    margin: 0 0 5px;
    font-weight: 750;
}

.page-intro p,
.roles-heading p,
.section-heading p {
    margin: 0;
    color: #64748b;
    font-size: 13px;
}

.back-btn,
.primary-btn,
.delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 650;
    cursor: pointer;
    border: 0;
}

.back-btn {
    background: #f1f5f9;
    color: #334155;
}

.primary-btn {
    background: #16803c;
    color: #fff;
}

.primary-btn:hover {
    background: #126b32;
}

.delete-btn {
    background: #fff1f2;
    color: #be123c;
}

.create-panel,
.role-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 13px;
    padding: 22px;
    margin-bottom: 22px;
}

.section-heading {
    margin-bottom: 22px;
}

.section-icon,
.role-avatar {
    width: 43px;
    height: 43px;
    display: grid;
    place-items: center;
    background: #e9f8ee;
    color: #16803c;
    border-radius: 11px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-weight: 650;
    font-size: 13px;
    margin-bottom: 8px;
}

.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #dbe1e8;
    border-radius: 8px;
    outline: none;
}

.form-group input:focus {
    border-color: #16803c;
    box-shadow: 0 0 0 3px #16803c18;
}

.permission-heading {
    margin: 20px 0 12px;
    font-size: 13px;
}

.permission-heading span {
    color: #64748b;
    font-weight: 400;
}

.permission-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 10px;
    margin-bottom: 20px;
}

.permission-item {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    padding: 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    cursor: pointer;
}

.permission-item:has(input:checked) {
    background: #f0fdf4;
    border-color: #86c99d;
}

.permission-item input {
    margin-top: 4px;
    accent-color: #16803c;
}

.permission-item span {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.permission-item strong {
    font-size: 12px;
}

.permission-item small {
    font-size: 11px;
    color: #64748b;
}

.roles-heading {
    margin: 28px 0 16px;
}

.role-count,
.role-guard {
    padding: 6px 10px;
    border-radius: 20px;
    background: #f1f5f9;
    font-size: 12px;
    color: #475569;
}

.role-card-heading {
    justify-content: flex-start;
    margin-bottom: 20px;
}

.role-info {
    flex: 1;
}

.role-info h3 {
    margin: 0 0 4px;
}

.role-info p {
    margin: 0;
    color: #64748b;
    font-size: 12px;
}

.delete-role {
    display: flex;
    justify-content: flex-end;
    border-top: 1px solid #f1f5f9;
    padding-top: 14px;
    margin-top: 18px;
}

.alert {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 18px;
    font-size: 13px;
}

.alert.success {
    background: #ecfdf3;
    color: #166534;
}

.alert.error {
    background: #fff1f2;
    color: #be123c;
}

.empty-state {
    padding: 45px 20px;
    text-align: center;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
}

.empty-state i {
    font-size: 30px;
    color: #16803c;
}

@media(max-width: 600px) {
    .page-intro,
    .roles-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .create-panel,
    .role-card {
        padding: 15px;
    }
}
</style>

@endsection
