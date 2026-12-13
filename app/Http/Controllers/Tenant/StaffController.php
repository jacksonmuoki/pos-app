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
        $actor = $request->user();

        abort_unless($actor && $actor->isActive(), 403);

        $isOwner = $actor->isCompanyOwner();

        $search = trim((string) $request->query('search', ''));
        $selectedRole = trim((string) $request->query('role', ''));
        $status = trim((string) $request->query('status', ''));

        $actorBranchId = $isOwner
            ? null
            : $this->actorBranchId($actor);

        $branches = $this->accessibleBranches($actor);

        $selectedBranchId = $isOwner
            ? $request->query('branch_id')
            : $actorBranchId;

        if (
            $isOwner &&
            $selectedBranchId !== null &&
            $selectedBranchId !== ''
        ) {
            $selectedBranchId = (int) $selectedBranchId;

            abort_unless(
                $branches->contains('id', $selectedBranchId),
                403,
                'You cannot view staff from an inactive or unavailable branch.'
            );
        }

        $staffQuery = User::query()
            ->with(['roles', 'branches'])
            ->whereDoesntHave('roles', function ($query) {
                $query->where('name', 'Company Owner')
                    ->where('guard_name', 'web');
            })
            ->orderByDesc('created_at');

        $this->applyBranchScope(
            $staffQuery,
            $isOwner,
            $selectedBranchId,
            $actorBranchId
        );

        if ($search !== '') {
            $staffQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($selectedRole !== '') {
            $staffQuery->whereHas('roles', function ($query) use ($selectedRole) {
                $query->where('name', $selectedRole)
                    ->where('guard_name', 'web');
            });
        }

        if ($status === 'active') {
            $staffQuery->where('active', true);
        } elseif ($status === 'inactive') {
            $staffQuery->where('active', false);
        }

        $staff = $staffQuery->paginate(15)->withQueryString();

        $roles = $this->allowedRolesFor($actor)
            ->get(['id', 'name']);

        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        $statisticsQuery = User::query()
            ->whereDoesntHave('roles', function ($query) {
                $query->where('name', 'Company Owner')
                    ->where('guard_name', 'web');
            });

        $this->applyBranchScope(
            $statisticsQuery,
            $isOwner,
            $selectedBranchId,
            $actorBranchId
        );

        return view('tenant.staff.index', [
            'user' => $actor,
            'staff' => $staff,
            'roles' => $roles,
            'permissions' => $permissions,
            'branches' => $branches,
            'selectedBranchId' => $selectedBranchId,
            'canManageIndividualPermissions' => $isOwner,
            'search' => $search,
            'selectedRole' => $selectedRole,
            'status' => $status,
            'totalStaff' => (clone $statisticsQuery)->count(),
            'activeStaff' => (clone $statisticsQuery)
                ->where('active', true)
                ->count(),
            'inactiveStaff' => (clone $statisticsQuery)
                ->where('active', false)
                ->count(),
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
            'name' => [
                'required',
                'string',
                'max:255',
            ],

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

            'branch_id' => [
                'required',
                'integer',
                Rule::exists('branches', 'id')
                    ->where(fn ($query) => $query
                        ->where('is_active', true)
                        ->whereNull('deleted_at')),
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
            'branch_id.required' => 'Please assign this employee to a branch.',
            'branch_id.exists' => 'The selected branch is invalid or inactive.',
        ]);

        $branch = $this->validateBranchAccess(
            $actor,
            (int) $validated['branch_id']
        );

        $this->ensurePinIsUnique($validated['pin']);

        $employee = DB::transaction(function () use (
            $validated,
            $hasPermissionOverrides,
            $branch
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

            // Every employee is assigned to exactly one branch.
            $employee->branches()->sync([$branch->id]);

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
            "Created staff account for {$employee->name} at {$branch->name}.",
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

        $branches = $this->accessibleBranches($actor);

        $selectedBranchId = $employee->branches->first()?->id;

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
            'selectedBranchId' => $selectedBranchId,
            'permissions' => $permissions,
            'permissionOverrides' => $permissionOverrides,
            'canManageIndividualPermissions' => $actor->isCompanyOwner(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update employee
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
            'name' => [
                'required',
                'string',
                'max:255',
            ],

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

            'branch_id' => [
                'required',
                'integer',
                Rule::exists('branches', 'id')
                    ->where(fn ($query) => $query
                        ->where('is_active', true)
                        ->whereNull('deleted_at')),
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
            'branch_id.required' => 'Please select an employee branch.',
            'branch_id.exists' => 'The selected branch is invalid or inactive.',
        ]);

        $branch = $this->validateBranchAccess(
            $actor,
            (int) $validated['branch_id']
        );

        $resetPin = !empty($validated['pin']);

        if ($resetPin) {
            $this->ensurePinIsUnique(
                $validated['pin'],
                $employee->id
            );
        }

        $oldBranchName = $employee->branches()->first()?->name;

        DB::transaction(function () use (
            $employee,
            $validated,
            $resetPin,
            $hasPermissionOverrides,
            $branch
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

            // Transfer employee to the selected branch.
            $employee->branches()->sync([$branch->id]);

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

        if ($oldBranchName !== $branch->name) {
            $this->logActivity(
                'staff.branch_transferred',
                "Transferred {$employee->name} from " .
                ($oldBranchName ?? 'an unassigned branch') .
                " to {$branch->name}.",
                $employee
            );
        }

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
                    ? 'Employee details, branch, permissions and sign-in PIN updated successfully.'
                    : 'Employee details, branch and permissions updated successfully.'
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
            'active' => !$employee->active,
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

        return redirect()
            ->route('staff.index')
            ->with(
                'success',
                $employee->active
                    ? 'Employee account activated successfully.'
                    : 'Employee account deactivated successfully.'
            );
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

            'permissions' => [
                'nullable',
                'array',
            ],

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

            'permissions' => [
                'nullable',
                'array',
            ],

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
    | Each employee is assigned exactly one branch.
    |--------------------------------------------------------------------------
    */

    public function updateBranches(
        Request $request,
        User $employee
    ): RedirectResponse {
        $actor = $request->user();

        abort_unless($actor && $actor->isActive(), 403);

        $this->authorizeStaffTarget($actor, $employee);

        if ($request->has('branch_id')) {
            $validated = $request->validate([
                'branch_id' => [
                    'required',
                    'integer',
                    Rule::exists('branches', 'id')
                        ->where(fn ($query) => $query
                            ->where('is_active', true)
                            ->whereNull('deleted_at')),
                ],
            ]);

            $branchId = (int) $validated['branch_id'];
        } else {
            $validated = $request->validate([
                'branches' => [
                    'required',
                    'array',
                    'size:1',
                ],

                'branches.*' => [
                    'integer',
                    Rule::exists('branches', 'id')
                        ->where(fn ($query) => $query
                            ->where('is_active', true)
                            ->whereNull('deleted_at')),
                ],
            ]);

            $branchId = (int) $validated['branches'][0];
        }

        $branch = $this->validateBranchAccess(
            $actor,
            $branchId
        );

        $oldBranchName = $employee->branches()->first()?->name;

        DB::transaction(function () use ($employee, $branch) {
            $employee->branches()->sync([$branch->id]);
        });

        $this->logActivity(
            'staff.branches_updated',
            "Updated branch assignment for {$employee->name} to {$branch->name}.",
            $employee
        );

        if ($oldBranchName !== $branch->name) {
            $this->logActivity(
                'staff.branch_transferred',
                "Transferred {$employee->name} from " .
                ($oldBranchName ?? 'an unassigned branch') .
                " to {$branch->name}.",
                $employee
            );
        }

        return back()->with(
            'success',
            'Staff branch assignment updated.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Individual permission overrides
    |--------------------------------------------------------------------------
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
            'overrides' => [
                'nullable',
                'array',
            ],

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

    public function activityIndex(Request $request): View
    {
        $actor = $request->user();

        abort_unless($actor && $actor->isActive(), 403);

        $activities = TenantActivityLog::query()
            ->with('user')
            ->where(function ($query) {
                $query->where('action', 'like', 'staff.%')
                    ->orWhere('action', 'like', 'role.%');
            });

        // Non-owners only see activity belonging to their branch staff.
        if (!$actor->isCompanyOwner()) {
            $branchId = $this->actorBranchId($actor);

            $activities->whereHas('user.branches', function ($query) use ($branchId) {
                $query->where('branches.id', $branchId)
                    ->where('branches.is_active', true)
                    ->whereNull('branches.deleted_at');
            });
        }

        $activities = $activities
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('tenant.staff.activity', compact('activities'));
    }

    /*
    |--------------------------------------------------------------------------
    | Branch access helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Get the employee's assigned branch.
     *
     * Company Owners do not need an assigned branch.
     * Every other employee must have exactly one active branch.
     */
    private function actorBranchId(User $actor): int
    {
        $branchIds = $actor->branches()
            ->where('branches.is_active', true)
            ->whereNull('branches.deleted_at')
            ->pluck('branches.id')
            ->map(fn ($id) => (int) $id)
            ->all();

        abort_unless(
            count($branchIds) === 1,
            403,
            'Your account must be assigned to exactly one active branch.'
        );

        return $branchIds[0];
    }

    /**
     * Return active branches accessible to the current employee.
     */
    private function accessibleBranches(User $actor)
    {
        $query = Branch::query()
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->orderByDesc('is_main')
            ->orderBy('name');

        if (!$actor->isCompanyOwner()) {
            $branchId = $this->actorBranchId($actor);

            $query->where('id', $branchId);
        }

        return $query->get();
    }

    /**
     * Apply the appropriate branch filter to a staff query.
     */
    private function applyBranchScope(
        $query,
        bool $isOwner,
        $selectedBranchId,
        ?int $actorBranchId
    ): void {
        if (!$isOwner) {
            $query->whereHas('branches', function ($branchQuery) use ($actorBranchId) {
                $branchQuery
                    ->where('branches.id', $actorBranchId)
                    ->where('branches.is_active', true)
                    ->whereNull('branches.deleted_at');
            });

            return;
        }

        if ($selectedBranchId !== null && $selectedBranchId !== '') {
            $query->whereHas('branches', function ($branchQuery) use ($selectedBranchId) {
                $branchQuery
                    ->where('branches.id', $selectedBranchId)
                    ->where('branches.is_active', true)
                    ->whereNull('branches.deleted_at');
            });
        }
    }

    /**
     * Verify that a branch exists, is active and belongs to the
     * current employee's permitted branch scope.
     */
    private function validateBranchAccess(
        User $actor,
        int $branchId
    ): Branch {
        $branch = Branch::query()
            ->where('id', $branchId)
            ->where('is_active', true)
            ->whereNull('deleted_at')
            ->first();

        if (!$branch) {
            throw ValidationException::withMessages([
                'branch_id' => 'The selected branch does not exist or is inactive.',
            ]);
        }

        if (!$actor->isCompanyOwner()) {
            $actorBranchId = $this->actorBranchId($actor);

            abort_unless(
                (int) $branch->id === $actorBranchId,
                403,
                'You cannot assign staff to another branch.'
            );
        }

        return $branch;
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization helpers
    |--------------------------------------------------------------------------
    */

    /**
     * Return roles the current user is allowed to assign.
     *
     * Only the Company Owner can assign the Admin role.
     * The Company Owner role itself is never assignable here.
     */
    private function allowedRolesFor(?User $actor)
    {
        abort_unless($actor && $actor->isActive(), 403);

        $query = Role::query()
            ->where('guard_name', 'web')
            ->where('name', '!=', 'Company Owner');

        if (!$actor->isCompanyOwner()) {
            $query->where('name', '!=', 'Admin');
        }

        return $query->orderBy('name');
    }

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
     * Restrict non-owners to staff in their own branch.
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

        if (!$actor->isCompanyOwner()) {
            $branchId = $this->actorBranchId($actor);

            $belongsToBranch = $employee->branches()
                ->where('branches.id', $branchId)
                ->where('branches.is_active', true)
                ->whereNull('branches.deleted_at')
                ->exists();

            abort_unless(
                $belongsToBranch,
                403,
                'You cannot manage staff assigned to another branch.'
            );
        }
    }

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

    /*
    |--------------------------------------------------------------------------
    | Individual permission overrides
    |--------------------------------------------------------------------------
    */

    private function syncPermissionOverridesFromForm(
        User $employee,
        array $selections
    ): void {
        $permissionIds = [];

        foreach ($selections as $permissionId => $selection) {
            if (!is_numeric($permissionId) || (int) $permissionId < 1) {
                throw ValidationException::withMessages([
                    'permission_overrides' => 'An invalid permission was submitted.',
                ]);
            }

            if (!in_array($selection, ['inherit', 'allow', 'deny'], true)) {
                throw ValidationException::withMessages([
                    'permission_overrides' => 'An invalid permission setting was submitted.',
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
    */

    private function legacyRole(string $role): string
    {
        return match (strtolower($role)) {
            'admin' => 'admin',
            'cashier' => 'cashier',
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
