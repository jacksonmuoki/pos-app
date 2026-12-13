<?php

namespace App\Support;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class BranchContext
{
    /**
     * Get the currently authenticated user.
     */
    public function user()
    {
        return auth()->user();
    }

    /**
     * Check whether the user is allowed to access every branch.
     */
    public function canAccessAll(): bool
    {
        $user = $this->user();

        if (!$user || !$user->isActive()) {
            return false;
        }

        return $user->isCompanyOwner()
            || $user->hasRole('admin', 'web');
    }

    /**
     * Get active branches available to the current user.
     */
    public function availableBranches()
    {
        $user = $this->user();

        if (!$user || !$user->isActive()) {
            return collect();
        }

        if (
            !DB::getSchemaBuilder()->hasTable('branches')
            || !DB::getSchemaBuilder()->hasTable('branch_user')
        ) {
            return collect();
        }

        $query = Branch::query()
            ->where('is_active', true)
            ->orderByDesc('is_main')
            ->orderBy('name');

        if (!$this->canAccessAll()) {
            $query->whereIn('id', function ($subquery) use ($user) {
                $subquery->select('branch_id')
                    ->from('branch_user')
                    ->where('user_id', $user->getKey());
            });
        }

        return $query->get();
    }

    /**
     * Check whether the current context represents All Branches.
     */
    public function isAll(): bool
    {
        return $this->canAccessAll()
            && (string) Session::get('current_branch_id') === 'all';
    }

    /**
     * Get the selected branch ID.
     *
     * Returns null when All Branches is selected.
     */
    public function id(): ?int
    {
        $user = $this->user();

        if (!$user || !$user->isActive()) {
            return null;
        }

        $branches = $this->availableBranches();

        if ($branches->isEmpty()) {
            Session::forget('current_branch_id');
            return null;
        }

        if ($this->isAll()) {
            return null;
        }

        $selectedId = Session::get('current_branch_id');

        $selectedBranch = $branches->first(
            fn ($branch) =>
                (string) $branch->id === (string) $selectedId
        );

        if (!$selectedBranch) {
            $selectedBranch = $branches->first(
                fn ($branch) => (bool) $branch->is_main
            ) ?: $branches->first();

            Session::put(
                'current_branch_id',
                $selectedBranch->id
            );
        }

        return (int) $selectedBranch->id;
    }

    /**
     * Get the selected branch model.
     *
     * Returns null for All Branches.
     */
    public function branch(): ?Branch
    {
        $branchId = $this->id();

        if ($branchId === null) {
            return null;
        }

        return Branch::query()->find($branchId);
    }

    /**
     * Get the current branch name.
     */
    public function name(): string
    {
        if ($this->isAll()) {
            return 'All Branches';
        }

        return $this->branch()?->name ?? 'No Branch Selected';
    }

    /**
     * Apply the current branch filter to an Eloquent query.
     *
     * All Branches means no branch restriction.
     */
    public function apply(
        Builder $query,
        string $column = 'branch_id'
    ): Builder {
        $this->validateColumn($column);

        $branchId = $this->id();

        if ($branchId !== null) {
            $query->where($column, $branchId);
        }

        return $query;
    }

    /**
     * Apply the current branch filter to a query builder.
     */
    public function applyQuery(
        $query,
        string $column = 'branch_id'
    ) {
        $this->validateColumn($column);

        $branchId = $this->id();

        if ($branchId !== null) {
            $query->where($column, $branchId);
        }

        return $query;
    }

    /**
     * Add the current branch to new transaction data.
     *
     * A transaction cannot be created without a selected branch.
     */
    public function assign(array $data): array
    {
        $branchId = $this->id();

        if ($branchId === null) {
            if ($this->isAll()) {
                throw ValidationException::withMessages([
                    'branch_id' => 'Select an individual branch before recording a transaction.',
                ]);
            }

            throw ValidationException::withMessages([
                'branch_id' => 'No active branch is available for this account.',
            ]);
        }

        $data['branch_id'] = $branchId;

        return $data;
    }

    /**
     * Require a specific branch for operations that cannot run
     * against the consolidated All Branches context.
     */
    public function requireBranchId(): int
    {
        $branchId = $this->id();

        if ($branchId === null) {
            throw ValidationException::withMessages([
                'branch_id' => 'Please select an individual branch before continuing.',
            ]);
        }

        return $branchId;
    }

    /**
     * Validate a database column identifier.
     *
     * This prevents arbitrary SQL column names from being supplied.
     */
    private function validateColumn(string $column): void
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $column)) {
            throw new \InvalidArgumentException(
                'Invalid branch filter column.'
            );
        }
    }
}
