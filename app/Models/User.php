<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'active',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    use HasRoles;

    protected string $guard_name = 'web';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active' => 'boolean',
        ];
    }

    /**
     * Determine whether the user is the Company Owner.
     */
    public function isCompanyOwner(): bool
    {
        return $this->hasRole('Company Owner', 'web');
    }

    /**
     * Determine whether the account is active.
     */
    public function isActive(): bool
    {
        return (bool) $this->active;
    }

    /**
     * Only an active Company Owner can manage company-level settings.
     */
    public function canManageCompany(): bool
    {
        return $this->isActive() && $this->isCompanyOwner();
    }

    /**
     * Determine whether the user can manage staff.
     */
    public function canManageStaff(): bool
    {
        return $this->isActive()
            && $this->hasStaffPermission('manage staff');
    }

    /**
     * User branch assignments.
     */
    public function branches(): BelongsToMany
    {
        return $this->belongsToMany(
            Branch::class,
            'branch_user'
        )->withTimestamps();
    }

    /**
     * Individual permission overrides.
     */
    public function staffPermissionOverrides(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'staff_permission_overrides',
            'user_id',
            'permission_id'
        )->withPivot('allowed')
            ->withTimestamps();
    }

    /**
     * Check a permission using this priority:
     *
     * 1. Account must be active.
     * 2. Company Owner has full company access.
     * 3. Individual allow/deny overrides take precedence.
     * 4. Otherwise, use assigned role permissions.
     *
     * Missing permission records safely return false.
     */
    public function hasStaffPermission(string $permission): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        if ($this->isCompanyOwner()) {
            return true;
        }

        if (
            Schema::hasTable('staff_permission_overrides')
            && Schema::hasTable('permissions')
        ) {
            $override = $this->staffPermissionOverrides()
                ->where('permissions.name', $permission)
                ->where('permissions.guard_name', 'web')
                ->first();

            if ($override !== null) {
                return (bool) $override->pivot->allowed;
            }
        }

        if (! Schema::hasTable('permissions')) {
            return false;
        }

        $permissionExists = Permission::query()
            ->where('name', $permission)
            ->where('guard_name', 'web')
            ->exists();

        if (! $permissionExists) {
            return false;
        }

        return $this->hasPermissionTo($permission, 'web');
    }
}
