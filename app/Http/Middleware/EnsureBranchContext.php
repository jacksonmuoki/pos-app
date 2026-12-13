<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class EnsureBranchContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user && $user->isActive(), 403, 'Your account is inactive.');

        // Allow users to recover from an invalid branch selection.
        if ($request->routeIs('branch.switch')) {
            return $next($request);
        }

        // Branch management may be used before branches are configured.
        if (
            !Schema::hasTable('branches')
            || !Schema::hasTable('branch_user')
        ) {
            return $next($request);
        }

        $isOwner = $user->isCompanyOwner();
        $isAdmin = $user->hasRole('admin', 'web');
        $canAccessAll = $isOwner || $isAdmin;

        $branches = Branch::query()
            ->where('is_active', true)
            ->when(!$canAccessAll, function ($query) use ($user) {
                $query->whereIn('id', function ($subQuery) use ($user) {
                    $subQuery->select('branch_id')
                        ->from('branch_user')
                        ->where('user_id', $user->getKey());
                });
            })
            ->orderByDesc('is_main')
            ->orderBy('name')
            ->get();

        $sessionBranchId = $request->session()->get('current_branch_id');

        $selectedBranch = null;
        $isAllBranches = false;

        if ($canAccessAll && (string) $sessionBranchId === 'all') {
            $isAllBranches = true;
        } else {
            $selectedBranch = $branches->first(
                fn ($branch) =>
                    (string) $branch->id === (string) $sessionBranchId
            );

            // Default to the main branch, then the first accessible branch.
            if (!$selectedBranch) {
                $selectedBranch = $branches->first(
                    fn ($branch) => (bool) $branch->is_main
                ) ?: $branches->first();
            }

            if (!$selectedBranch && !$canAccessAll) {
                abort(
                    403,
                    'You have not been assigned to an active branch. Contact your administrator.'
                );
            }

            if ($selectedBranch) {
                $request->session()->put(
                    'current_branch_id',
                    (int) $selectedBranch->id
                );
            } else {
                $request->session()->forget('current_branch_id');
            }
        }

        $selectedBranchId = $isAllBranches
            ? 'all'
            : $selectedBranch?->id;

        // Make the context available to controllers.
        $request->attributes->set('currentBranch', $selectedBranch);
        $request->attributes->set('currentBranchId', $selectedBranchId);
        $request->attributes->set('isAllBranches', $isAllBranches);

        // Make the context available to Blade views.
        view()->share('currentBranch', $selectedBranch);
        view()->share('currentBranchId', $selectedBranchId);
        view()->share('isAllBranches', $isAllBranches);

        return $next($request);
    }
}
