<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ) {
        $user = $request->user();

        if (! $user) {
            abort(403, 'You must be logged in.');
        }

        if (! $user->isActive()) {
            abort(403, 'Your account is inactive.');
        }

        // Company Owner always has full company access.
        if ($user->isCompanyOwner()) {
            return $next($request);
        }

        // Normalize allowed roles, supporting pipe and comma separators.
        $allowedRoles = collect($roles)
            ->flatMap(fn ($role) => preg_split('/[|,]/', $role))
            ->map(fn ($role) => strtolower(trim($role)))
            ->filter()
            ->unique()
            ->values()
            ->all();

        // Read Spatie roles and normalize their names.
        $assignedRoles = $user->getRoleNames()
            ->map(fn ($role) => strtolower(trim($role)))
            ->all();

        // Also support the legacy role column.
        $legacyRole = strtolower(trim((string) $user->role));

        $hasAllowedSpatieRole = ! empty(
            array_intersect($assignedRoles, $allowedRoles)
        );

        $hasAllowedLegacyRole = $legacyRole !== ''
            && in_array($legacyRole, $allowedRoles, true);

        if ($hasAllowedSpatieRole || $hasAllowedLegacyRole) {
            return $next($request);
        }

        abort(403, 'You do not have permission to access this page.');
    }
}
