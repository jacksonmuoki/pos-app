<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SettingsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Permission groups
    |--------------------------------------------------------------------------
    */

    private function permissionGroups(): array
    {
        return [
            'Sales and POS' => [
                'view sales' => 'View sales',
                'create sales' => 'Create sales',
                'edit sales' => 'Edit sales',
                'void sales' => 'Cancel or void sales',
                'apply discounts' => 'Apply discounts',
            ],

            'Products and customers' => [
                'view products' => 'View products',
                'manage products' => 'Add and edit products',
                'view customers' => 'View customers',
                'manage customers' => 'Manage customers',
            ],

            'Inventory' => [
                'manage inventory' => 'Manage inventory',
                'adjust stock' => 'Adjust stock quantities',
            ],

            'Finance and reports' => [
                'view reports' => 'View reports',
                'export reports' => 'Export reports',
                'manage expenses' => 'Manage expenses',
                'manage payments' => 'Manage payment settings',
            ],

            'Company administration' => [
                'manage staff' => 'Manage staff accounts',
                'manage settings' => 'Manage company settings',
                'manage branches' => 'Manage branches',
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Company settings authorization
    |--------------------------------------------------------------------------
    */

    private function authorizeSettings(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user && $user->isActive(),
            403,
            'Your account is inactive or you are not logged in.'
        );

        if ($user->isCompanyOwner()) {
            return;
        }

        abort_unless(
            $user->hasStaffPermission('manage settings'),
            403,
            'You do not have permission to manage company settings.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Role definition authorization
    |--------------------------------------------------------------------------
    | Only Company Owner can create, edit or delete role definitions.
    */

    private function authorizeRoleManagement(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user &&
            $user->isActive() &&
            $user->isCompanyOwner(),
            403,
            'Only the Company Owner can manage company roles and permissions.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Employee role assignment authorization
    |--------------------------------------------------------------------------
    | Company Owner can assign roles.
    | Admin can assign roles if their effective manage settings permission
    | allows it.
    */

    private function authorizeStaffRoleAssignment(
        Request $request,
        User $employee
    ): void {
        $actor = $request->user();

        abort_unless(
            $actor && $actor->isActive(),
            403,
            'Your account is inactive or you are not logged in.'
        );

        abort_if(
            $actor->is($employee),
            403,
            'You cannot change your own role.'
        );

        abort_if(
            $employee->isCompanyOwner(),
            403,
            'The Company Owner account cannot be managed.'
        );

        if ($actor->isCompanyOwner()) {
            return;
        }

        abort_unless(
            $actor->hasRole('Admin', 'web') &&
            $actor->hasStaffPermission('manage settings'),
            403,
            'You are not authorized to assign employee roles.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Company settings page
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $this->authorizeSettings($request);

        $settings = DB::table('company_settings')
            ->get()
            ->mapWithKeys(function ($setting) {
                return [
                    $setting->key => json_decode($setting->value, true)
                        ?? $setting->value,
                ];
            })
            ->all();

        $defaults = [
            'company_name' => tenant('id') ?? 'My Company',
            'company_email' => '',
            'company_phone' => '',
            'company_address' => '',

            'currency' => 'KES',
            'timezone' => 'Africa/Nairobi',
            'date_format' => 'd/m/Y',

            'receipt_size' => '80mm',
            'receipt_footer' => 'Thank you for shopping with us.',
            'receipt_auto_print' => true,

            'allow_cash' => true,
            'allow_mpesa' => true,
            'allow_card' => false,

            'tax_enabled' => false,
            'tax_name' => 'VAT',
            'tax_rate' => 16,

            'allow_negative_stock' => false,
            'low_stock_threshold' => 5,

            'allow_discounts' => true,
            'require_customer' => false,
            'require_manager_void' => true,

            'password_min_length' => 10,
            'session_timeout' => 60,
        ];

        $settings = array_merge($defaults, $settings);

        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->orderBy('name')
            ->get();

        $roles = Role::query()
            ->where('guard_name', 'web')
            ->with('permissions')
            ->orderBy('name')
            ->get();

        $staff = User::query()
            ->with('roles')
            ->orderBy('name')
            ->get()
            ->filter(fn (User $person) => ! $person->isCompanyOwner())
            ->values();

        return view('tenant.settings.index', [
            'settings' => $settings,
            'roles' => $roles,
            'permissions' => $permissions,
            'permissionGroups' => $this->permissionGroups(),
            'staff' => $staff,
            'isOwner' => $request->user()->isCompanyOwner(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Save company settings
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $this->authorizeSettings($request);

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'company_email' => ['nullable', 'email', 'max:150'],
            'company_phone' => ['nullable', 'string', 'max:30'],
            'company_address' => ['nullable', 'string', 'max:500'],

            'currency' => [
                'required',
                Rule::in(['KES', 'USD', 'UGX', 'TZS']),
            ],

            'timezone' => ['required', 'timezone'],

            'date_format' => [
                'required',
                Rule::in(['d/m/Y', 'm/d/Y', 'Y-m-d']),
            ],

            'receipt_size' => [
                'required',
                Rule::in(['58mm', '80mm']),
            ],

            'receipt_footer' => ['nullable', 'string', 'max:500'],

            'allow_cash' => ['required', 'boolean'],
            'allow_mpesa' => ['required', 'boolean'],
            'allow_card' => ['required', 'boolean'],
            'receipt_auto_print' => ['required', 'boolean'],

            'tax_enabled' => ['required', 'boolean'],
            'tax_name' => ['required', 'string', 'max:40'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],

            'allow_negative_stock' => ['required', 'boolean'],
            'low_stock_threshold' => [
                'required',
                'integer',
                'min:0',
                'max:100000',
            ],

            'allow_discounts' => ['required', 'boolean'],
            'require_customer' => ['required', 'boolean'],
            'require_manager_void' => ['required', 'boolean'],

            'password_min_length' => [
                'required',
                'integer',
                'min:8',
                'max:64',
            ],

            'session_timeout' => [
                'required',
                'integer',
                'min:5',
                'max:1440',
            ],
        ]);

        $groups = [
            'company_name' => 'company',
            'company_email' => 'company',
            'company_phone' => 'company',
            'company_address' => 'company',

            'currency' => 'general',
            'timezone' => 'general',
            'date_format' => 'general',

            'receipt_size' => 'pos',
            'receipt_footer' => 'pos',
            'receipt_auto_print' => 'pos',
            'allow_discounts' => 'pos',
            'require_customer' => 'pos',
            'require_manager_void' => 'pos',

            'allow_cash' => 'payments',
            'allow_mpesa' => 'payments',
            'allow_card' => 'payments',

            'tax_enabled' => 'tax',
            'tax_name' => 'tax',
            'tax_rate' => 'tax',

            'allow_negative_stock' => 'inventory',
            'low_stock_threshold' => 'inventory',

            'password_min_length' => 'security',
            'session_timeout' => 'security',
        ];

        DB::transaction(function () use ($validated, $groups) {
            foreach ($validated as $key => $value) {
                DB::table('company_settings')->updateOrInsert(
                    ['key' => $key],
                    [
                        'section' => $groups[$key],
                        'value' => json_encode($value),
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });

        return back()->with(
            'success',
            'Company settings saved successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Create role definition
    |--------------------------------------------------------------------------
    */

    public function storeRole(Request $request)
    {
        $this->authorizeRoleManagement($request);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[A-Za-z][A-Za-z0-9 _-]*$/',
                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web'),
                Rule::notIn(['Company Owner']),
            ],

            'permissions' => ['nullable', 'array'],

            'permissions.*' => [
                'string',
                Rule::exists('permissions', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        DB::transaction(function () use ($validated) {
            $role = Role::create([
                'name' => trim($validated['name']),
                'guard_name' => 'web',
            ]);

            $role->syncPermissions(
                $validated['permissions'] ?? []
            );
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return back()->with(
            'success',
            'New staff role created successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update role definition
    |--------------------------------------------------------------------------
    */

    public function updateRole(Request $request, Role $role)
    {
        $this->authorizeRoleManagement($request);

        abort_unless($role->guard_name === 'web', 404);

        abort_if(
            $role->name === 'Company Owner',
            403,
            'The Company Owner role cannot be modified.'
        );

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[A-Za-z][A-Za-z0-9 _-]*$/',

                Rule::unique('roles', 'name')
                    ->where('guard_name', 'web')
                    ->ignore($role->id),

                Rule::notIn(['Company Owner']),
            ],

            'permissions' => ['nullable', 'array'],

            'permissions.*' => [
                'string',
                Rule::exists('permissions', 'name')
                    ->where('guard_name', 'web'),
            ],
        ]);

        DB::transaction(function () use ($role, $validated) {
            $role->update([
                'name' => trim($validated['name']),
            ]);

            $role->syncPermissions(
                $validated['permissions'] ?? []
            );
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return back()->with(
            'success',
            'Role permissions updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete role definition
    |--------------------------------------------------------------------------
    */

    public function destroyRole(Request $request, Role $role)
    {
        $this->authorizeRoleManagement($request);

        abort_unless($role->guard_name === 'web', 404);

        if ($role->name === 'Company Owner') {
            return back()->with(
                'error',
                'The Company Owner role cannot be deleted.'
            );
        }

        $isAssigned = DB::table('model_has_roles')
            ->where('role_id', $role->id)
            ->exists();

        if ($isAssigned) {
            return back()->with(
                'error',
                'This role is assigned to staff. Reassign those staff members before deleting it.'
            );
        }

        DB::transaction(function () use ($role) {
            $role->syncPermissions([]);
            $role->delete();
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return back()->with(
            'success',
            'Role deleted successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Assign an existing role to an employee
    |--------------------------------------------------------------------------
    | Company Owner and authorized Admin can assign existing roles.
    | Neither can assign Company Owner to another employee.
    | Existing roles are replaced, never added.
    */

    public function assignStaffRole(Request $request, User $user)
    {
        $this->authorizeStaffRoleAssignment($request, $user);

        $validated = $request->validate([
            'role' => [
                'required',
                'string',

                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web'),

                Rule::notIn(['Company Owner']),
            ],
        ]);

        $role = Role::query()
            ->where('name', $validated['role'])
            ->where('guard_name', 'web')
            ->firstOrFail();

        DB::transaction(function () use ($user, $role) {
            // Enforce exactly one role.
            $user->syncRoles([$role]);

            // Maintain compatibility with the existing database enum.
            $user->update([
                'role' => $this->legacyRole($role->name),
            ]);
        });

        return back()->with(
            'success',
            'Staff role updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Legacy database role mapping
    |--------------------------------------------------------------------------
    | The current users.role enum supports only admin, manager and cashier.
    */

    private function legacyRole(string $role): string
    {
        return match ($role) {
            'Admin', 'Company Owner' => 'admin',
            'Cashier' => 'cashier',
            default => 'manager',
        };
    }
}
