<?php

declare(strict_types=1);

namespace App\Models;

use Spatie\Permission\Models\Permission;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;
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
     * Determine whether this user is the Company Owner.
     */
    public function isCompanyOwner(): bool
    {
        return $this->hasRole('Company Owner', 'web');
    }

    /**
     * Determine whether this user account is active.
     */
    public function isActive(): bool
    {
        return (bool) $this->active;
    }

    /**
     * Company Owners and Admins can manage the company.
     */
    public function canManageCompany(): bool
    {
        return $this->hasAnyRole([
            'Company Owner',
            'Admin',
        ], 'web');
    }

    /**
     * Determine whether this user can manage staff.
     */
    public function canManageStaff(): bool
    {
        return $this->isActive()
            && (
                $this->isCompanyOwner()
                || $this->hasStaffPermission('manage staff')
            );
    }

    /**
     * User branches relationship.
     */
    public function branches(): BelongsToMany
    {
        return $this->belongsToMany(
            Branch::class,
            'branch_user'
        )->withTimestamps();
    }

    /**
     * Staff permission overrides relationship.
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
     * Check staff permission, including individual overrides.
     */
    public function hasStaffPermission(string $permission): bool
    {
        // Company Owner bypasses all individual permission restrictions.
        if ($this->isCompanyOwner()) {
            return true;
        }

        // Inactive users cannot use permissions.
        if (! $this->isActive()) {
            return false;
        }

        // Check individual permission overrides first.
        if (Schema::hasTable('staff_permission_overrides')) {
            $override = $this->staffPermissionOverrides()
                ->where('permissions.name', $permission)
                ->where('permissions.guard_name', 'web')
                ->first();

            if ($override !== null) {
                return (bool) $override->pivot->allowed;
            }
        }

        return $this->hasPermissionTo($permission, 'web');
    }
}
