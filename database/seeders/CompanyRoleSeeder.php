<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class CompanyRoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view dashboard',

            // Company administration
            'manage company',
            'manage staff',
            'manage roles',
            'manage permissions',
            'manage settings',
            'manage branches',
            'view activity logs',

            // Sales and POS
            'view sales',
            'create sales',
            'edit sales',
            'cancel sales',
            'void sales',
            'apply discounts',

            // Transactions and receipts
            'view transactions',
            'view receipts',
            'manage receipts',

            // Products and catalogue
            'view products',
            'manage products',
            'create products',
            'edit products',
            'delete products',
            'view categories',
            'manage categories',

            // Inventory and suppliers
            'view inventory',
            'manage inventory',
            'adjust stock',
            'manage suppliers',
            'manage purchases',

            // Customers and credit
            'view customers',
            'manage customers',
            'view credit',
            'manage credit',

            // Payments and finance
            'view payments',
            'manage payments',
            'manage expenses',

            // Reports
            'view reports',
            'export reports',

            // Shifts
            'manage shifts',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $roles = [

            'Company Owner' => $permissions,

            'Admin' => [
                'view dashboard',

                'manage staff',
                'manage settings',
                'manage branches',
                'view activity logs',

                'view sales',
                'create sales',
                'edit sales',
                'cancel sales',
                'void sales',
                'apply discounts',

                'view transactions',
                'view receipts',
                'manage receipts',

                'view products',
                'manage products',
                'create products',
                'edit products',
                'delete products',
                'view categories',
                'manage categories',

                'view inventory',
                'manage inventory',
                'adjust stock',
                'manage suppliers',
                'manage purchases',

                'view customers',
                'manage customers',
                'view credit',
                'manage credit',

                'view payments',
                'manage payments',
                'manage expenses',

                'view reports',
                'export reports',

                'manage shifts',
            ],

            'Manager' => [
                'view dashboard',

                'view sales',
                'create sales',
                'edit sales',
                'cancel sales',

                'view transactions',
                'view receipts',

                'view products',
                'manage products',
                'create products',
                'edit products',
                'view categories',

                'view inventory',
                'manage inventory',
                'adjust stock',
                'manage suppliers',
                'manage purchases',

                'view customers',
                'manage customers',
                'view credit',
                'manage credit',

                'view payments',

                'view reports',
                'export reports',

                'manage shifts',
            ],

            'Accountant' => [
                'view dashboard',
                'view sales',
                'view transactions',
                'view receipts',
                'view customers',
                'view credit',
                'view payments',
                'view reports',
                'export reports',
            ],

            'Supervisor' => [
                'view dashboard',
                'view sales',
                'create sales',
                'edit sales',
                'view transactions',
                'view receipts',
                'view products',
                'view categories',
                'view inventory',
                'view customers',
                'view credit',
                'view payments',
                'view reports',
                'manage shifts',
            ],

            'Cashier' => [
                'view dashboard',
                'view sales',
                'create sales',
                'view receipts',
                'view customers',
            ],

            'Storekeeper' => [
                'view dashboard',
                'view products',
                'manage products',
                'create products',
                'edit products',
                'view categories',
                'manage categories',
                'view inventory',
                'manage inventory',
                'adjust stock',
                'manage suppliers',
                'manage purchases',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::findOrCreate($roleName, 'web');

            $permissionModels = Permission::query()
                ->where('guard_name', 'web')
                ->whereIn('name', $rolePermissions)
                ->get();

            $role->syncPermissions($permissionModels);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
