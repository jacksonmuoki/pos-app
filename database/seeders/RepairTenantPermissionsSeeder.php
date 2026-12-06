<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RepairTenantPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'view dashboard',

            'manage company',
            'manage staff',
            'manage roles',
            'manage permissions',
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
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->command?->info(
            'Missing tenant permissions have been created. Existing role assignments were not changed.'
        );
    }
}
