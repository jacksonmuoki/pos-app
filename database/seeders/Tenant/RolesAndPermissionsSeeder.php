<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $registrar = app(PermissionRegistrar::class);

        $registrar->forgetCachedPermissions();

        $permissionGroups = [
            'Admin' => [
                'view sales',
                'create sales',
                'edit sales',
                'void sales',
                'apply discounts',
                'view products',
                'manage products',
                'view customers',
                'manage customers',
                'manage inventory',
                'adjust stock',
                'view reports',
                'export reports',
                'manage expenses',
                'manage payments',
                'manage staff',
                'manage branches',
                'manage settings',
            ],

            'Manager' => [
                'view sales',
                'create sales',
                'edit sales',
                'apply discounts',
                'view products',
                'manage products',
                'view customers',
                'manage customers',
                'manage inventory',
                'adjust stock',
                'view reports',
            ],

            'Accountant' => [
                'view sales',
                'view customers',
                'view reports',
                'export reports',
                'manage expenses',
                'manage payments',
            ],

            'Cashier' => [
                'view sales',
                'create sales',
                'view products',
                'view customers',
                'apply discounts',
            ],

            'Storekeeper' => [
                'view products',
                'manage products',
                'manage inventory',
                'adjust stock',
            ],

            'Company Owner' => [],
        ];

        try {
            // Create missing permissions without deleting existing ones.
            $allPermissions = collect($permissionGroups)
                ->flatten()
                ->unique()
                ->values();

            foreach ($allPermissions as $permissionName) {
                Permission::firstOrCreate([
                    'name' => $permissionName,
                    'guard_name' => 'web',
                ]);
            }

            // Create roles and synchronize their permissions.
            foreach ($permissionGroups as $roleName => $permissionNames) {
                $role = Role::firstOrCreate([
                    'name' => $roleName,
                    'guard_name' => 'web',
                ]);

                $permissions = Permission::where('guard_name', 'web')
                    ->whereIn('name', $permissionNames)
                    ->get();

                // Company Owner receives access through the owner bypass.
                $role->syncPermissions($permissions);
            }
        } finally {
            $registrar->forgetCachedPermissions();
        }
    }
}
