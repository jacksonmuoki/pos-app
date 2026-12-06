<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCompanyPermission
{
    public function handle(
        Request $request,
        Closure $next,
        string $permission
    ): Response {
        $user = $request->user();

        abort_unless(
            $user,
            403,
            'You must be logged in.'
        );

        abort_unless(
            $user->isActive(),
            403,
            'Your account is inactive.'
        );

        abort_unless(
            $user->hasStaffPermission($permission),
            403,
            'You do not have permission to perform this action.'
        );

        return $next($request);
    }
}
