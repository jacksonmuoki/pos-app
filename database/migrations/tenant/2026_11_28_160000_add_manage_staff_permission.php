
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        $permission = Permission::firstOrCreate([
            'name' => 'manage staff',
            'guard_name' => 'web',
        ]);

        $adminRole = Role::where('name', 'Admin')
            ->where('guard_name', 'web')
            ->first();

        if ($adminRole) {
            $adminRole->givePermissionTo($permission);
        }
    }

    public function down(): void
    {
        $permission = Permission::where('name', 'manage staff')
            ->where('guard_name', 'web')
            ->first();

        if (! $permission) {
            return;
        }

        DB::table('role_has_permissions')
            ->where('permission_id', $permission->id)
            ->delete();

        DB::table('model_has_permissions')
            ->where('permission_id', $permission->id)
            ->delete();

        $permission->delete();
    }
};
