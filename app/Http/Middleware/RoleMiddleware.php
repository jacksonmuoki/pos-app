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

        // Support both pipe-separated and comma-separated role names.
        $allowedRoles = collect($roles)
            ->flatMap(fn ($role) => preg_split('/[|,]/', $role))
            ->map(fn ($role) => strtolower(trim($role)))
            ->filter()
            ->unique()
            ->values()
            ->all();

        // Legacy database role.
        $legacyRole = strtolower(trim((string) $user->role));

        // Spatie roles.
        $assignedRoles = $user->getRoleNames()
            ->map(fn ($role) => strtolower(trim($role)))
            ->all();

        if (
            in_array($legacyRole, $allowedRoles, true)
            || ! empty(array_intersect($assignedRoles, $allowedRoles))
        ) {
            return $next($request);
        }

        abort(403, 'You do not have permission to access this page.');
    }
}
