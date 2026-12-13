<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BranchContextController extends Controller
{
    public function switch(Request $request)
    {
        $user = $request->user();

        abort_unless($user && $user->isActive(), 403);

        $validated = $request->validate([
            'branch_id' => ['required'],
        ]);

        $branchId = (string) $validated['branch_id'];

        $isOwner = $user->isCompanyOwner();
        $isAdmin = $user->hasRole('admin', 'web');

        // All Branches is available only to Company Owners and Admins.
        if ($branchId === 'all') {
            abort_unless(
                $isOwner || $isAdmin,
                403,
                'You are not authorized to view all branches.'
            );

            $request->session()->put('current_branch_id', 'all');

            return redirect()->back()->with(
                'success',
                'Showing consolidated data for all branches.'
            );
        }

        if (!ctype_digit($branchId) || (int) $branchId < 1) {
            throw ValidationException::withMessages([
                'branch_id' => 'Please select a valid branch.',
            ]);
        }

        $branch = Branch::query()
            ->whereKey((int) $branchId)
            ->where('is_active', true)
            ->firstOrFail();

        // Owners and Admins can select any active branch.
        // Other staff must be assigned to the selected branch.
        if (!$isOwner && !$isAdmin) {
            $assigned = DB::table('branch_user')
                ->where('user_id', $user->getKey())
                ->where('branch_id', $branch->id)
                ->exists();

            abort_unless(
                $assigned,
                403,
                'You are not assigned to this branch.'
            );
        }

        $request->session()->put(
            'current_branch_id',
            (int) $branch->id
        );

        return redirect()->back()->with(
            'success',
            'Active branch changed to ' . $branch->name . '.'
        );
    }
}
