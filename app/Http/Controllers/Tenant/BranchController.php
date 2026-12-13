<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('branches')
            ->whereNull('deleted_at');

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('county', 'like', "%{$search}%");
            });
        }

        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $branches = $query
            ->orderByDesc('is_main')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalBranches = DB::table('branches')
            ->whereNull('deleted_at')
            ->count();

        $activeBranches = DB::table('branches')
            ->whereNull('deleted_at')
            ->where('is_active', true)
            ->count();

        $inactiveBranches = DB::table('branches')
            ->whereNull('deleted_at')
            ->where('is_active', false)
            ->count();

        $mainBranch = DB::table('branches')
            ->whereNull('deleted_at')
            ->where('is_main', true)
            ->first();

        return view('tenant.branches.index', compact(
            'branches',
            'totalBranches',
            'activeBranches',
            'inactiveBranches',
            'mainBranch'
        ));
    }

    /**
     * Return active branches for assignment dropdowns.
     *
     * This method can also be reused by other controllers
     * where active branch selection is required.
     */
    private function activeBranches()
    {
        return DB::table('branches')
            ->whereNull('deleted_at')
            ->where('is_active', true)
            ->orderByDesc('is_main')
            ->orderBy('name')
            ->get();
    }

    public function create()
    {
        return view('tenant.branches.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('branches', 'code')
                    ->where(fn ($query) => $query->whereNull('deleted_at')),
            ],

            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'county' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'is_main' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated) {

            $makeMain = (bool) ($validated['is_main'] ?? false);

            $hasMain = DB::table('branches')
                ->whereNull('deleted_at')
                ->where('is_main', true)
                ->exists();

            // The first branch must be the main branch.
            if (!$hasMain) {
                $makeMain = true;
            }

            if ($makeMain) {
                DB::table('branches')
                    ->whereNull('deleted_at')
                    ->update(['is_main' => false]);
            }

            DB::table('branches')->insert([
                'name' => $validated['name'],
                'code' => $validated['code'],
                'is_main' => $makeMain,

                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? null,

                'country' => $validated['country'],
                'county' => $validated['county'] ?? null,
                'city' => $validated['city'] ?? null,
                'address' => $validated['address'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,

                'description' => $validated['description'] ?? null,

                'is_active' => $makeMain
                    ? true
                    : (bool) ($validated['is_active'] ?? true),

                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('branches.index')
            ->with('success', 'Branch created successfully.');
    }

    public function show(int $branch)
    {
        $branch = $this->findBranch($branch);

        $staffCount = DB::table('branch_user')
            ->where('branch_id', $branch->id)
            ->count();

        return view('tenant.branches.show', compact(
            'branch',
            'staffCount'
        ));
    }

    public function edit(int $branch)
    {
        $branch = $this->findBranch($branch);

        return view('tenant.branches.edit', compact('branch'));
    }

    public function update(Request $request, int $branch)
    {
        $existing = $this->findBranch($branch);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('branches', 'code')
                    ->where(fn ($query) => $query->whereNull('deleted_at'))
                    ->ignore($branch),
            ],

            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'county' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'is_main' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $makeMain = (bool) ($validated['is_main'] ?? false);
        $isActive = (bool) ($validated['is_active'] ?? false);

        if ($makeMain && !$isActive) {
            return back()->withInput()
                ->withErrors([
                    'is_active' => 'The main branch must remain active.',
                ]);
        }

        // Do not deactivate a branch while employees are assigned.
        if ($existing->is_active && !$isActive) {
            if ($this->hasAssignedStaff($branch)) {
                return back()->withInput()
                    ->withErrors([
                        'is_active' => 'This branch has assigned staff. Reassign the staff before deactivating it.',
                    ]);
            }
        }

        DB::transaction(function () use (
            $validated,
            $branch,
            $makeMain,
            $isActive
        ) {

            if ($makeMain) {
                DB::table('branches')
                    ->whereNull('deleted_at')
                    ->where('id', '!=', $branch)
                    ->update(['is_main' => false]);
            }

            DB::table('branches')
                ->where('id', $branch)
                ->whereNull('deleted_at')
                ->update([
                    'name' => $validated['name'],
                    'code' => $validated['code'],
                    'is_main' => $makeMain,

                    'phone' => $validated['phone'] ?? null,
                    'email' => $validated['email'] ?? null,

                    'country' => $validated['country'],
                    'county' => $validated['county'] ?? null,
                    'city' => $validated['city'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'postal_code' => $validated['postal_code'] ?? null,

                    'description' => $validated['description'] ?? null,

                    'is_active' => $isActive,
                    'updated_at' => now(),
                ]);
        });

        return redirect()->route('branches.index')
            ->with('success', 'Branch updated successfully.');
    }

    public function toggleStatus(int $branch)
    {
        $record = $this->findBranch($branch);

        if ($record->is_main && $record->is_active) {
            return back()->with(
                'error',
                'Assign another branch as the main branch before deactivating this one.'
            );
        }

        if ($record->is_active && $this->hasAssignedStaff($branch)) {
            return back()->with(
                'error',
                'This branch has assigned staff. Reassign them before deactivating the branch.'
            );
        }

        DB::table('branches')
            ->where('id', $branch)
            ->whereNull('deleted_at')
            ->update([
                'is_active' => !$record->is_active,
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Branch status updated successfully.'
        );
    }

    public function makeMain(int $branch)
    {
        $record = $this->findBranch($branch);

        if (!$record->is_active) {
            return back()->with(
                'error',
                'An inactive branch cannot be the main branch.'
            );
        }

        DB::transaction(function () use ($branch) {

            DB::table('branches')
                ->whereNull('deleted_at')
                ->update(['is_main' => false]);

            DB::table('branches')
                ->where('id', $branch)
                ->whereNull('deleted_at')
                ->update([
                    'is_main' => true,
                    'updated_at' => now(),
                ]);
        });

        return back()->with(
            'success',
            'Main branch updated successfully.'
        );
    }

    public function destroy(int $branch)
    {
        $record = $this->findBranch($branch);

        if ($record->is_main) {
            return back()->with(
                'error',
                'You cannot delete the main branch. Assign another main branch first.'
            );
        }

        if ($this->hasAssignedStaff($branch)) {
            return back()->with(
                'error',
                'This branch has assigned staff. Reassign them before deleting the branch.'
            );
        }

        DB::table('branches')
            ->where('id', $branch)
            ->whereNull('deleted_at')
            ->update([
                'deleted_at' => now(),
                'updated_at' => now(),
            ]);

        return redirect()->route('branches.index')
            ->with('success', 'Branch deleted successfully.');
    }

    /**
     * Check whether a branch has assigned staff.
     */
    private function hasAssignedStaff(int $branchId): bool
    {
        return DB::table('branch_user')
            ->where('branch_id', $branchId)
            ->exists();
    }

    /**
     * Find a branch belonging to the current tenant.
     */
    private function findBranch(int $id): object
    {
        $branch = DB::table('branches')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();

        abort_unless($branch, 404, 'Branch not found.');

        return $branch;
    }
}
