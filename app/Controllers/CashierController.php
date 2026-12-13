<?php

namespace App\Controllers;

class CashierController extends Controller
{
    private const PAGES = [
        'dashboard',
        'pos',
        'sales',
        'receipts',
        'products',
        'shifts',
    ];

    /**
     * Start or resume the PHP session.
     */
    private function startSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    /**
     * Get the authenticated employee ID.
     */
    private function authenticatedUserId(): ?int
    {
        $userId = $_SESSION['user']['id'] ?? null;

        return $userId ? (int) $userId : null;
    }

    /**
     * Get the authenticated employee role.
     */
    private function authenticatedRole(): string
    {
        $user = $_SESSION['user'] ?? [];

        return trim((string) (
            $user['role']
            ?? $user['role_name']
            ?? ''
        ));
    }

    /**
     * Determine whether the authenticated employee is the Company Owner.
     */
    private function isCompanyOwner(): bool
    {
        return strcasecmp(
            $this->authenticatedRole(),
            'Company Owner'
        ) === 0;
    }

    /**
     * Determine whether the authenticated employee is an Admin.
     */
    private function isAdmin(): bool
    {
        return strcasecmp(
            $this->authenticatedRole(),
            'admin'
        ) === 0;
    }

    /**
     * Determine whether the employee can access all company branches.
     */
    private function canAccessAllBranches(): bool
    {
        return $this->isCompanyOwner() || $this->isAdmin();
    }

    /**
     * Get the active Main branch.
     */
    private function getActiveMainBranchId(): ?int
    {
        $pdo = db();

        $stmt = $pdo->prepare(
            "SELECT id
             FROM branches
             WHERE is_main = 1
               AND is_active = 1
             ORDER BY id ASC
             LIMIT 1"
        );

        $stmt->execute();

        $branchId = $stmt->fetchColumn();

        return $branchId ? (int) $branchId : null;
    }

    /**
     * Get an active branch by ID.
     */
    private function getActiveBranch(int $branchId): ?array
    {
        if ($branchId <= 0) {
            return null;
        }

        $stmt = db()->prepare(
            "SELECT id, name, is_main
             FROM branches
             WHERE id = ?
               AND is_active = 1
             LIMIT 1"
        );

        $stmt->execute([$branchId]);

        $branch = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $branch ?: null;
    }

    /**
     * Get the employee's active branch assignments.
     */
    private function getAssignedActiveBranches(int $userId): array
    {
        $stmt = db()->prepare(
            "SELECT b.id, b.name, b.is_main
             FROM branch_user bu
             INNER JOIN branches b
                 ON b.id = bu.branch_id
             WHERE bu.user_id = ?
               AND b.is_active = 1
             ORDER BY b.is_main DESC, b.name ASC"
        );

        $stmt->execute([$userId]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Resolve the employee's active branch.
     *
     * Company Owner and Admin:
     * Can access every active branch and follow the global
     * current_branch_id selection.
     *
     * Branch Manager and Cashier:
     * Must have exactly one active branch assignment.
     *
     * Returns:
     * - An integer branch ID when a specific branch is selected.
     * - null when All Branches is selected.
     * - null when branch assignment is invalid.
     *
     * Use canAccessAllBranches() to distinguish these cases.
     */
    private function getActiveBranchId(int $userId): ?int
    {
        $pdo = db();

        /*
        |--------------------------------------------------------------------------
        | COMPANY OWNER / ADMIN
        |--------------------------------------------------------------------------
        */

        if ($this->canAccessAllBranches()) {
            $storedBranch = $_SESSION['current_branch_id'] ?? null;

            // All Branches is valid for viewing, not for creating orders.
            if (
                $storedBranch === 'all'
                || $storedBranch === null
                || $storedBranch === ''
            ) {
                unset($_SESSION['user']['branch_id']);

                return null;
            }

            $branchId = filter_var(
                $storedBranch,
                FILTER_VALIDATE_INT
            );

            if (!$branchId || $branchId <= 0) {
                unset(
                    $_SESSION['current_branch_id'],
                    $_SESSION['user']['branch_id']
                );

                return null;
            }

            $branch = $this->getActiveBranch((int) $branchId);

            if (!$branch) {
                unset(
                    $_SESSION['current_branch_id'],
                    $_SESSION['user']['branch_id']
                );

                return null;
            }

            $_SESSION['current_branch_id'] = (int) $branch['id'];

            return (int) $branch['id'];
        }

        /*
        |--------------------------------------------------------------------------
        | OTHER EMPLOYEES
        |--------------------------------------------------------------------------
        */

        $branches = $this->getAssignedActiveBranches($userId);

        // Staff must have exactly one active branch.
        if (count($branches) !== 1) {
            unset(
                $_SESSION['current_branch_id'],
                $_SESSION['user']['branch_id']
            );

            return null;
        }

        $branchId = (int) $branches[0]['id'];

        $_SESSION['current_branch_id'] = $branchId;

        return $branchId;
    }

    /**
     * Store the employee's active branch in the session.
     */
    private function setCurrentBranch(int $branchId): void
    {
        $_SESSION['current_branch_id'] = $branchId;
        $_SESSION['user']['branch_id'] = $branchId;
    }

    /**
     * Get the employee's current branch.
     *
     * The selected branch is checked against the database.
     */
    private function currentBranchId(int $userId): ?int
    {
        $branchId = $this->getActiveBranchId($userId);

        if (!$branchId) {
            unset($_SESSION['user']['branch_id']);

            return null;
        }

        $this->setCurrentBranch($branchId);

        return $branchId;
    }

    /**
     * Display the cashier dashboard.
     */
    public function dashboard(): void
    {
        $this->startSession();

        $userId = $this->authenticatedUserId();

        if (!$userId) {
            $this->redirect('login');
            return;
        }

        try {
            $branchId = $this->currentBranchId($userId);

            if (!$branchId) {
                if ($this->canAccessAllBranches()) {
                    $_SESSION['flash_error'] =
                        'Select a specific branch to use the cashier. All Branches is available for viewing dashboard information, but cashier transactions must belong to one branch.';
                } else {
                    $_SESSION['flash_error'] =
                        'Your account must be assigned to exactly one active branch. Please contact your administrator.';
                }

                $this->redirect('dashboard');
                return;
            }

            $_SESSION['user']['branch_id'] = $branchId;

            $this->legacy('cashier', self::PAGES);

        } catch (\Throwable $e) {
            error_log(
                'Cashier dashboard error: ' . $e->getMessage()
            );

            $_SESSION['flash_error'] =
                'Unable to load the cashier dashboard. Please try again.';

            $this->redirect('dashboard');
        }
    }

    /**
     * Create a new open cashier order.
     *
     * Every order is assigned to the currently selected active branch.
     */
    public function createOrder(): void
    {
        $this->startSession();

        $userId = $this->authenticatedUserId();

        if (!$userId) {
            $this->redirect('login');
            return;
        }

        $pdo = null;

        try {
            $pdo = db();

            $branchId = $this->currentBranchId($userId);

            if (!$branchId) {
                $_SESSION['flash_error'] = $this->canAccessAllBranches()
                    ? 'Select a specific active branch before creating an order.'
                    : 'Your account must be assigned to exactly one active branch before creating a sale.';

                $this->redirect('cashier');
                return;
            }

            $pdo->beginTransaction();

            /*
            |--------------------------------------------------------------------------
            | Verify branch status and staff assignment
            |--------------------------------------------------------------------------
            */

            $branch = $this->getActiveBranch($branchId);

            if (!$branch) {
                $pdo->rollBack();

                unset(
                    $_SESSION['current_branch_id'],
                    $_SESSION['user']['branch_id']
                );

                $_SESSION['flash_error'] =
                    'The selected branch is no longer active. Please select another branch.';

                $this->redirect('cashier');
                return;
            }

            // Only ordinary staff require a branch_user assignment.
            if (!$this->canAccessAllBranches()) {
                $checkBranch = $pdo->prepare(
                    "SELECT 1
                     FROM branch_user
                     WHERE user_id = ?
                       AND branch_id = ?
                     LIMIT 1
                     FOR UPDATE"
                );

                $checkBranch->execute([
                    $userId,
                    $branchId,
                ]);

                if (!$checkBranch->fetchColumn()) {
                    $pdo->rollBack();

                    unset(
                        $_SESSION['current_branch_id'],
                        $_SESSION['user']['branch_id']
                    );

                    $_SESSION['flash_error'] =
                        'Your branch assignment has changed. Please refresh your account.';

                    $this->redirect('cashier');
                    return;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Create order
            |--------------------------------------------------------------------------
            */

            $stmt = $pdo->prepare(
                "INSERT INTO orders
                    (user_id, branch_id, status, created_at)
                 VALUES
                    (?, ?, 'open', NOW())"
            );

            $stmt->execute([
                $userId,
                $branchId,
            ]);

            $orderId = (int) $pdo->lastInsertId();

            $pdo->commit();

            $this->setCurrentBranch($branchId);

            $_SESSION['current_order_id'] = $orderId;

            $_SESSION['flash_success'] =
                'New order created successfully in ' . $branch['name'] . '.';

            $this->redirect('cashier');
            return;

        } catch (\PDOException $e) {
            if (
                $pdo instanceof \PDO
                && $pdo->inTransaction()
            ) {
                $pdo->rollBack();
            }

            error_log(
                'Cashier order creation failed: ' . $e->getMessage()
            );

            $_SESSION['flash_error'] =
                'Unable to create a new order. Please try again.';

            $this->redirect('cashier');
            return;

        } catch (\Throwable $e) {
            if (
                $pdo instanceof \PDO
                && $pdo->inTransaction()
            ) {
                $pdo->rollBack();
            }

            error_log(
                'Cashier branch assignment error: ' . $e->getMessage()
            );

            $_SESSION['flash_error'] =
                'Unable to verify your branch selection. Please contact your administrator.';

            $this->redirect('cashier');
            return;
        }
    }

    /**
     * Clear the currently selected cashier order.
     *
     * This does not delete the order or alter historical sales.
     */
    public function clearCurrentOrder(): void
    {
        $this->startSession();

        $userId = $this->authenticatedUserId();

        if (!$userId) {
            $this->redirect('login');
            return;
        }

        unset($_SESSION['current_order_id']);

        $_SESSION['flash_success'] =
            'Current order selection cleared.';

        $this->redirect('cashier');
    }

    /**
     * Validate that an order belongs to the logged-in employee
     * and their currently selected branch.
     */
    public function ownsOrder(int $orderId): bool
    {
        $this->startSession();

        $userId = $this->authenticatedUserId();

        if (!$userId || $orderId <= 0) {
            return false;
        }

        try {
            $branchId = $this->currentBranchId($userId);

            if (!$branchId) {
                return false;
            }

            $stmt = db()->prepare(
                "SELECT id
                 FROM orders
                 WHERE id = ?
                   AND user_id = ?
                   AND branch_id = ?
                 LIMIT 1"
            );

            $stmt->execute([
                $orderId,
                $userId,
                $branchId,
            ]);

            return (bool) $stmt->fetchColumn();

        } catch (\Throwable $e) {
            error_log(
                'Cashier order ownership check failed: ' . $e->getMessage()
            );

            return false;
        }
    }

    /**
     * Get the authenticated employee's branch ID.
     */
    public function getCurrentBranchId(): ?int
    {
        $this->startSession();

        $userId = $this->authenticatedUserId();

        if (!$userId) {
            return null;
        }

        try {
            return $this->currentBranchId($userId);

        } catch (\Throwable $e) {
            error_log(
                'Cashier current branch lookup failed: ' . $e->getMessage()
            );

            return null;
        }
    }

    /**
     * Determine whether the current selection is All Branches.
     */
    public function isAllBranchesSelected(): bool
    {
        $this->startSession();

        if (!$this->canAccessAllBranches()) {
            return false;
        }

        return (string) (
            $_SESSION['current_branch_id'] ?? ''
        ) === 'all';
    }
}
