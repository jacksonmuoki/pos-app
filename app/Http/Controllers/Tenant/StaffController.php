<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\TenantActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Staff directory
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $selectedRole = trim((string) $request->query('role', ''));
        $status = trim((string) $request->query('status', ''));

        $staffQuery = User::query()
            ->with(['roles', 'branches'])
            ->orderByDesc('created_at');

        if ($search !== '') {
            $staffQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($selectedRole !== '') {
            $staffQuery->whereHas('roles', function ($roleQuery) use ($selectedRole) {
                $roleQuery->where('name', $selectedRole)
                    ->where('guard_name', 'web');
            });
        }

        if ($status === 'active') {
            $staffQuery->where('active', true);
        } elseif ($status === 'inactive') {
            $staffQuery->where('active', false);
        }

        $staff = $staffQuery->paginate(15)->withQueryString();

        $roles = $this->allowedRolesFor($request->user())
            ->get(['id', 'name']);

        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('tenant.staff.index', [
            'user' => $request->user(),
            'staff' => $staff,
            'roles' => $roles,
            'permissions' => $permissions,
            'canManageIndividualPermissions' => $request->user()->isCompanyOwner(),
            'search' => $search,
            'selectedRole' => $selectedRole,
            'status' => $status,
            'totalStaff' => User::count(),
            'activeStaff' => User::where('active', true)->count(),
            'inactiveStaff' => User::where('active', false)->count(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Create employee
    |--------------------------------------------------------------------------
    */

    public function store(Request $request): RedirectResponse
    {
        $actor = $request->user();

        abort_unless($actor && $actor->isActive(), 403);

        $hasPermissionOverrides = $request->exists('permission_overrides');

        if ($hasPermissionOverrides) {
            $this->authorizeEmployeePermissionManagement($actor);
        }

        $allowedRoleNames = $this->allowedRolesFor($actor)
            ->pluck('name')
            ->all();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],

            'role' => [
                'required',
                'string',
                Rule::in($allowedRoleNames),
            ],

            'pin' => [
                'required',
                'string',
                'regex:/^[0-9]{4,6}$/',
                'confirmed',
            ],

            'permission_overrides' => [
                'nullable',
                'array',
            ],

            'permission_overrides.*' => [
                'required',
                Rule::in(['inherit', 'allow', 'deny']),
            ],
        ], [
            'pin.regex' => 'The PIN must contain 4 to 6 digits.',
            'pin.confirmed' => 'The PIN confirmation does not match.',
        ]);

        $this->ensurePinIsUnique($validated['pin']);

        $employee = DB::transaction(function () use (
            $validated,
            $hasPermissionOverrides
        ) {
            $selectedRole = Role::findByName(
                $validated['role'],
                'web'
            );

            $employee = User::create([
                'name' => $validated['name'],
                'email' => strtolower($validated['email']),
                'password' => $validated['pin'],
                'role' => $this->legacyRole($selectedRole->name),
                'active' => true,
            ]);

            $employee->syncRoles([$selectedRole]);

            if ($hasPermissionOverrides) {
                $this->syncPermissionOverridesFromForm(
                    $employee,
                    $validated['permission_overrides'] ?? []
                );
            }

            return $employee;
        });

        $this->logActivity(
            'staff.created',
            "Created staff account for {$employee->name}.",
            $employee
        );

        if ($hasPermissionOverrides) {
            $this->logActivity(
                'staff.permissions_updated',
                "Set individual permission overrides for new employee {$employee->name}.",
                $employee
            );
        }

        return redirect()
            ->route('staff.index')
            ->with('success', 'Employee account created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit employee
    |--------------------------------------------------------------------------
    */

    public function edit(Request $request, User $employee): View
    {
        $actor = $request->user();

        abort_unless($actor && $actor->isActive(), 403);

        $this->authorizeStaffTarget($actor, $employee);

        $employee->load([
            'roles',
            'branches',
            'staffPermissionOverrides',
        ]);

        $roles = $this->allowedRolesFor($actor)
            ->get(['id', 'name']);

        $branches = Branch::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        $permissionOverrides = $employee->staffPermissionOverrides
            ->mapWithKeys(function (Permission $permission) {
                return [
                    $permission->id => $permission->pivot->allowed
                        ? 'allow'
                        : 'deny',
                ];
            })
            ->all();

        return view('tenant.staff.edit', [
            'employee' => $employee,
            'roles' => $roles,
            'branches' => $branches,
            'permissions' => $permissions,
            'permissionOverrides' => $permissionOverrides,
            'canManageIndividualPermissions' => $actor->isCompanyOwner(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update employee details, role, overrides and optionally reset PIN
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        User $employee
    ): RedirectResponse {
        $actor = $request->user();

        abort_unless($actor && $actor->isActive(), 403);

        $this->authorizeStaffTarget($actor, $employee);

        $hasPermissionOverrides = $request->exists('permission_overrides');

        if ($hasPermissionOverrides) {
            $this->authorizeEmployeePermissionManagement($actor);
        }

        $allowedRoleNames = $this->allowedRolesFor($actor)
            ->pluck('name')
            ->all();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($employee->id),
            ],

            'role' => [
                'required',
                'string',
                Rule::in($allowedRoleNames),
            ],

            'pin' => [
                'nullable',
                'string',
                'regex:/^[0-9]{4,6}$/',
                'confirmed',
            ],

            'permission_overrides' => [
                'nullable',
                'array',
            ],

            'permission_overrides.*' => [
                'required',
                Rule::in(['inherit', 'allow', 'deny']),
            ],
        ], [
            'pin.regex' => 'The new PIN must contain 4 to 6 digits.',
            'pin.confirmed' => 'The PIN confirmation does not match.',
        ]);

        $resetPin = ! empty($validated['pin']);

        if ($resetPin) {
            $this->ensurePinIsUnique(
                $validated['pin'],
                $employee->id
            );
        }

        DB::transaction(function () use (
            $employee,
            $validated,
            $resetPin,
            $hasPermissionOverrides
        ) {
            $selectedRole = Role::findByName(
                $validated['role'],
                'web'
            );

            $updates = [
                'name' => $validated['name'],
                'email' => strtolower($validated['email']),
                'role' => $this->legacyRole($selectedRole->name),
            ];

            if ($resetPin) {
                $updates['password'] = $validated['pin'];
            }

            $employee->update($updates);

            $employee->syncRoles([$selectedRole]);

            if ($hasPermissionOverrides) {
                $this->syncPermissionOverridesFromForm(
                    $employee,
                    $validated['permission_overrides'] ?? []
                );
            }
        });

        $this->logActivity(
            'staff.updated',
            "Updated staff account for {$employee->name}.",
            $employee
        );

        if ($resetPin) {
            $this->logActivity(
                'staff.pin_reset',
                "Reset the sign-in PIN for {$employee->name}.",
                $employee
            );
        }

        if ($hasPermissionOverrides) {
            $this->logActivity(
                'staff.permissions_updated',
                "Updated individual permission overrides for {$employee->name}.",
                $employee
            );
        }

        return redirect()
            ->route('staff.edit', $employee)
            ->with(
                'success',
                $resetPin
                    ? 'Employee details, permissions and sign-in PIN updated successfully.'
                    : 'Employee details and permissions updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Activate / deactivate employee
    |--------------------------------------------------------------------------
    */

    public function toggleStatus(
        Request $request,
        User $employee
    ): RedirectResponse {
        $actor = $request->user();

        abort_unless($actor && $actor->isActive(), 403);

        $this->authorizeStaffTarget($actor, $employee);

        $employee->update([
            'active' => ! $employee->active,
        ]);

        $action = $employee->active
            ? 'staff.activated'
            : 'staff.deactivated';

        $this->logActivity(
            $action,
            "{$employee->name}'s staff account was " .
                ($employee->active ? 'activated.' : 'deactivated.'),
            $employee
        );

        $message = $employee->active
            ? 'Employee account activated successfully.'
            : 'Employee account deactivated successfully.';

        return redirect()
            ->route('staff.index')
            ->with('success', $message);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete employee
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Request $request,
        User $employee
    ): RedirectResponse {
        $actor = $request->user();

        abort_unless($actor && $actor->isActive(), 403);

        $this->authorizeStaffTarget($actor, $employee);

        $hasOrders = DB::table('orders')
            ->where('user_id', $employee->id)
            ->exists();

        if ($hasOrders) {
            return redirect()
                ->route('staff.index')
                ->with(
                    'error',
                    'This employee cannot be permanently deleted because existing orders are linked to their account. Deactivate the account instead.'
                );
        }

        $this->logActivity(
            'staff.deleted',
            "Deleted staff account for {$employee->name}."
        );

        DB::transaction(function () use ($employee) {
            $employee->syncRoles([]);
            $employee->branches()->detach();
            $employee->staffPermissionOverrides()->detach();
            $employee->delete();
        });

        return redirect()
            ->route('staff.index')
            ->with('success', 'Employee account deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | Role definitions
    |--------------------------------------------------------------------------
    | Only the Company Owner can create, edit or delete role definitions.
    */

    public function rolesIndex(Request $request): View
    {
        $this->authorizeRoleDefinitionManagement($request->user());

        $roles = Role::query()
            ->where('guard_name', 'web')
            ->where('name', '!=', 'Company Owner')
            ->with('permissions')
            ->orderBy('name')
            ->get();

        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        return view('tenant.staff.roles', compact(
            'roles',
            'permissions'
        ));
    }

    public function storeRole(Request $request): RedirectResponse
    {
        $this->authorizeRoleDefinitionManagement(
            $request->user()
        );

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web'),
                Rule::notIn(['Company Owner']),
            ],

            'permissions' => ['nullable', 'array'],

            'permissions.*' => [
                'integer',
                Rule::exists('permissions', 'id')
                    ->where('guard_name', 'web'),
            ],
        ]);

        $role = DB::transaction(function () use ($validated) {
            $role = Role::create([
                'name' => $validated['name'],
                'guard_name' => 'web',
            ]);

            $permissions = Permission::query()
                ->where('guard_name', 'web')
                ->whereIn(
                    'id',
                    $validated['permissions'] ?? []
                )
                ->get();

            $role->syncPermissions($permissions);

            return $role;
        });

        $this->logActivity(
            'role.created',
            "Created staff role {$role->name}."
        );

        return back()->with(
            'success',
            'Role created successfully.'
        );
    }

    public function updateRole(
        Request $request,
        Role $role
    ): RedirectResponse {
        $this->authorizeRoleDefinitionManagement(
            $request->user()
        );

        $this->authorizeRoleManagement($role);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($role->id),
                Rule::notIn(['Company Owner']),
            ],

            'permissions' => ['nullable', 'array'],

            'permissions.*' => [
                'integer',
                Rule::exists('permissions', 'id')
                    ->where('guard_name', 'web'),
            ],
        ]);

        DB::transaction(function () use ($role, $validated) {
            $role->update([
                'name' => $validated['name'],
            ]);

            $permissions = Permission::query()
                ->where('guard_name', 'web')
                ->whereIn(
                    'id',
                    $validated['permissions'] ?? []
                )
                ->get();

            $role->syncPermissions($permissions);
        });

        $this->logActivity(
            'role.updated',
            "Updated staff role {$role->name}."
        );

        return back()->with(
            'success',
            'Role permissions updated successfully.'
        );
    }

    public function destroyRole(
        Request $request,
        Role $role
    ): RedirectResponse {
        $this->authorizeRoleDefinitionManagement(
            $request->user()
        );

        $this->authorizeRoleManagement($role);

        $isAssigned = DB::table('model_has_roles')
            ->where('role_id', $role->id)
            ->exists();

        if ($isAssigned) {
            return back()->with(
                'error',
                'This role is assigned to staff. Reassign those staff members before deleting it.'
            );
        }

        $roleName = $role->name;

        DB::transaction(function () use ($role) {
            $role->syncPermissions([]);
            $role->delete();
        });

        $this->logActivity(
            'role.deleted',
            "Deleted staff role {$roleName}."
        );

        return back()->with(
            'success',
            'Role deleted successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Assign an existing role to an employee
    |--------------------------------------------------------------------------
    */

    public function assignStaffRole(
        Request $request,
        User $user
    ): RedirectResponse {
        $actor = $request->user();

        abort_unless($actor && $actor->isActive(), 403);

        $this->authorizeStaffTarget($actor, $user);

        $allowedRoleNames = $this->allowedRolesFor($actor)
            ->pluck('name')
            ->all();

        $validated = $request->validate([
            'role' => [
                'required',
                'string',
                Rule::in($allowedRoleNames),
            ],
        ]);

        $role = Role::findByName(
            $validated['role'],
            'web'
        );

        DB::transaction(function () use ($user, $role) {
            $user->syncRoles([$role]);

            $user->update([
                'role' => $this->legacyRole($role->name),
            ]);
        });

        $this->logActivity(
            'staff.role_changed',
            "Changed {$user->name}'s role to {$role->name}.",
            $user
        );

        return back()->with(
            'success',
            'Staff role updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Branch assignment
    |--------------------------------------------------------------------------
    */

    public function updateBranches(
        Request $request,
        User $employee
    ): RedirectResponse {
        $actor = $request->user();

        abort_unless($actor && $actor->isActive(), 403);

        $this->authorizeStaffTarget($actor, $employee);

        $validated = $request->validate([
            'branches' => ['nullable', 'array'],

            'branches.*' => [
                'integer',
                Rule::exists('branches', 'id'),
            ],
        ]);

        $selectedBranchIds = $validated['branches'] ?? [];

        $branchIds = Branch::query()
            ->where('is_active', true)
            ->whereIn('id', $selectedBranchIds)
            ->pluck('id')
            ->all();

        if (count($branchIds) !== count($selectedBranchIds)) {
            throw ValidationException::withMessages([
                'branches' => 'One or more selected branches are invalid or inactive.',
            ]);
        }

        $employee->branches()->sync($branchIds);

        $this->logActivity(
            'staff.branches_updated',
            "Updated branch access for {$employee->name}.",
            $employee
        );

        return back()->with(
            'success',
            'Staff branch assignments updated.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Individual permission overrides
    |--------------------------------------------------------------------------
    | Only the Company Owner can grant, deny or reset individual
    | employee permission overrides.
    */

    public function updatePermissionOverrides(
        Request $request,
        User $employee
    ): RedirectResponse {
        $actor = $request->user();

        abort_unless($actor && $actor->isActive(), 403);

        $this->authorizeEmployeePermissionManagement($actor);
        $this->authorizeStaffTarget($actor, $employee);

        $validated = $request->validate([
            'overrides' => ['nullable', 'array'],

            'overrides.*.permission_id' => [
                'required',
                'integer',
                Rule::exists('permissions', 'id')
                    ->where('guard_name', 'web'),
            ],

            'overrides.*.allowed' => [
                'required',
                'boolean',
            ],
        ]);

        $sync = [];

        foreach ($validated['overrides'] ?? [] as $override) {
            $sync[(int) $override['permission_id']] = [
                'allowed' => (bool) $override['allowed'],
            ];
        }

        DB::transaction(function () use ($employee, $sync) {
            $employee->staffPermissionOverrides()->sync($sync);
        });

        $this->logActivity(
            'staff.permissions_updated',
            "Updated individual permission overrides for {$employee->name}.",
            $employee
        );

        return back()->with(
            'success',
            'Individual staff permissions updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Staff activity
    |--------------------------------------------------------------------------
    */

    public function activityIndex(): View
    {
        $activities = TenantActivityLog::query()
            ->with('user')
            ->where(function ($query) {
                $query->where('action', 'like', 'staff.%')
                    ->orWhere('action', 'like', 'role.%');
            })
            ->latest()
            ->paginate(25);

        return view('tenant.staff.activity', compact('activities'));
    }

    /*
    |--------------------------------------------------------------------------
    | Private authorization helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Return roles that may be assigned to employees.
     * Company Owner is never assignable through staff management.
     */
    private function allowedRolesFor(?User $actor)
    {
        abort_unless($actor && $actor->isActive(), 403);

        return Role::query()
            ->where('guard_name', 'web')
            ->where('name', '!=', 'Company Owner')
            ->orderBy('name');
    }

    /**
     * Only Company Owner may create, edit or delete role definitions.
     */
    private function authorizeRoleDefinitionManagement(
        ?User $actor
    ): void {
        abort_unless(
            $actor &&
            $actor->isActive() &&
            $actor->isCompanyOwner(),
            403,
            'Only the Company Owner can manage role definitions.'
        );
    }

    /**
     * Protect the Company Owner role from modification or deletion.
     */
    private function authorizeRoleManagement(Role $role): void
    {
        abort_if(
            $role->guard_name !== 'web' ||
            $role->name === 'Company Owner',
            403,
            'The Company Owner role cannot be modified or deleted.'
        );
    }

    /**
     * Prevent employees from managing their own account here
     * or managing the Company Owner account.
     */
    private function authorizeStaffTarget(
        User $actor,
        User $employee
    ): void {
        abort_if(
            $actor->is($employee),
            403,
            'You cannot manage your own account here.'
        );

        abort_if(
            $employee->isCompanyOwner(),
            403,
            'The Company Owner account cannot be managed from staff management.'
        );
    }

    /**
     * Only the Company Owner can manage individual permission overrides.
     */
    private function authorizeEmployeePermissionManagement(
        ?User $actor
    ): void {
        abort_unless(
            $actor &&
            $actor->isActive() &&
            $actor->isCompanyOwner(),
            403,
            'Only the Company Owner can manage individual employee permissions.'
        );
    }

    /**
     * Save the permission checklist submitted by the Add/Edit Staff forms.
     *
     * Supported values:
     * - inherit: remove the individual override and use the role permission.
     * - allow: explicitly allow the permission.
     * - deny: explicitly deny the permission.
     *
     * Input format:
     * permission_overrides[PERMISSION_ID] = inherit|allow|deny
     */
    private function syncPermissionOverridesFromForm(
        User $employee,
        array $selections
    ): void {
        $permissionIds = [];

        foreach ($selections as $permissionId => $selection) {
            if (! is_numeric($permissionId) || (int) $permissionId < 1) {
                throw ValidationException::withMessages([
                    'permission_overrides' => 'An invalid permission was submitted.',
                ]);
            }

            $permissionIds[] = (int) $permissionId;
        }

        $permissionIds = array_values(array_unique($permissionIds));

        $validPermissionIds = Permission::query()
            ->where('guard_name', 'web')
            ->whereIn('id', $permissionIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count($validPermissionIds) !== count($permissionIds)) {
            throw ValidationException::withMessages([
                'permission_overrides' => 'One or more selected permissions are invalid.',
            ]);
        }

        $sync = [];

        foreach ($selections as $permissionId => $selection) {
            if ($selection === 'inherit') {
                continue;
            }

            $sync[(int) $permissionId] = [
                'allowed' => $selection === 'allow',
            ];
        }

        $employee->staffPermissionOverrides()->sync($sync);
    }

    /*
    |--------------------------------------------------------------------------
    | PIN helpers
    |--------------------------------------------------------------------------
    */

    private function ensurePinIsUnique(
        string $pin,
        ?int $exceptUserId = null
    ): void {
        $users = User::query()
            ->when(
                $exceptUserId !== null,
                fn ($query) => $query->where('id', '!=', $exceptUserId)
            )
            ->get(['id', 'password']);

        foreach ($users as $existingUser) {
            if (
                $existingUser->password &&
                Hash::check($pin, $existingUser->password)
            ) {
                throw ValidationException::withMessages([
                    'pin' => 'This PIN is already assigned to another account. Choose a different PIN.',
                ]);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Legacy role compatibility
    |--------------------------------------------------------------------------
    | The existing users.role enum only supports admin, manager and cashier.
    */

    private function legacyRole(string $role): string
    {
        return match ($role) {
            'Admin', 'Company Owner' => 'admin',
            'Cashier' => 'cashier',
            default => 'manager',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Activity logging
    |--------------------------------------------------------------------------
    */

    private function logActivity(
        string $action,
        string $description,
        ?User $subject = null
    ): void {
        TenantActivityLog::record(
            $action,
            $description,
            $subject
        );
    }
}
