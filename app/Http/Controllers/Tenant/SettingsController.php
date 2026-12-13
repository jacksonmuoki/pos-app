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
    /**
     * Permission labels displayed in the company settings interface.
     */
    private function permissionGroups(): array
    {
        return [
            'Dashboard' => [
                'view dashboard' => 'View dashboard',
            ],

            'Sales and POS' => [
                'view sales' => 'View sales',
                'create sales' => 'Create sales',
                'edit sales' => 'Edit sales',
                'cancel sales' => 'Cancel sales',
                'void sales' => 'Void sales',
                'apply discounts' => 'Apply discounts',
            ],

            'Transactions and receipts' => [
                'view transactions' => 'View transactions',
                'view receipts' => 'View receipts',
                'manage receipts' => 'Manage receipts',
            ],

            'Products and catalogue' => [
                'view products' => 'View products',
                'manage products' => 'Manage products',
                'create products' => 'Create products',
                'edit products' => 'Edit products',
                'delete products' => 'Delete products',
                'view categories' => 'View categories',
                'manage categories' => 'Manage categories',
            ],

            'Inventory and suppliers' => [
                'view inventory' => 'View inventory',
                'manage inventory' => 'Manage inventory',
                'adjust stock' => 'Adjust stock quantities',
                'manage suppliers' => 'Manage suppliers',
                'manage purchases' => 'Manage purchases',
            ],

            'Customers and credit' => [
                'view customers' => 'View customers',
                'manage customers' => 'Manage customers',
                'view credit' => 'View credit accounts',
                'manage credit' => 'Manage credit accounts',
            ],

            'Payments and finance' => [
                'view payments' => 'View payments',
                'manage payments' => 'Manage payments',
                'manage expenses' => 'Manage expenses',
            ],

            'Reports and analytics' => [
                'view reports' => 'View reports',
                'export reports' => 'Export reports',
                'view activity logs' => 'View activity logs',
            ],

            'Company administration' => [
                'manage company' => 'Manage company',
                'manage staff' => 'Manage staff accounts',
                'manage settings' => 'Manage company settings',
                'manage branches' => 'Manage branches',
                'manage shifts' => 'Manage shifts',
            ],
        ];
    }

    /**
     * Authorize access to company settings.
     */
    private function authorizeSettings(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user && $user->isActive(),
            403,
            'Your account is inactive or you are not logged in.'
        );

        abort_unless(
            $user->hasStaffPermission('manage settings'),
            403,
            'You do not have permission to manage company settings.'
        );
    }

    /**
     * Only the active Company Owner may create, edit or delete role definitions.
     */
    private function authorizeRoleManagement(Request $request): void
    {
        $user = $request->user();

        abort_unless(
            $user
                && $user->isActive()
                && $user->isCompanyOwner(),
            403,
            'Only the Company Owner can manage company roles and permissions.'
        );
    }

    /**
     * Authorize employee role assignment.
     *
     * Company Owner may assign roles.
     * An active Admin with manage settings permission may also assign roles.
     * Nobody may change their own role or manage the Company Owner account.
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
            $actor->hasRole('Admin', 'web')
                && $actor->hasStaffPermission('manage settings'),
            403,
            'You are not authorized to assign employee roles.'
        );
    }

    /**
     * Display company settings, roles, permissions and staff.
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

            // Payment methods
            'allow_cash' => true,
            'allow_mpesa' => true,
            'allow_card' => false,
            'allow_credit' => false,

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

    /**
     * Save company settings.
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

            // Payment method settings
            'allow_cash' => ['required', 'boolean'],
            'allow_mpesa' => ['required', 'boolean'],
            'allow_card' => ['required', 'boolean'],
            'allow_credit' => ['required', 'boolean'],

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

            // All four payment methods are saved in the payments section.
            'allow_cash' => 'payments',
            'allow_mpesa' => 'payments',
            'allow_card' => 'payments',
            'allow_credit' => 'payments',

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

    /**
     * Create a new role definition.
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
                'distinct',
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

    /**
     * Update an existing role definition.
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
                'distinct',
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

    /**
     * Delete an unused role definition.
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

    /**
     * Assign an existing role to an employee.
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
            $user->syncRoles([$role]);

            // Maintain compatibility with the existing users.role column.
            $user->update([
                'role' => $this->legacyRole($role->name),
            ]);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        return back()->with(
            'success',
            'Staff role updated successfully.'
        );
    }

    /**
     * Map Spatie roles to the existing users.role enum.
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
