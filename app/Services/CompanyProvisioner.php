<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\Tenant\RolesAndPermissionsSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Throwable;

class CompanyProvisioner
{
    /**
     * Required roles for every company.
     */
    private const REQUIRED_ROLES = [
        'Company Owner',
        'Admin',
        'Manager',
        'Accountant',
        'Cashier',
        'Storekeeper',
    ];

    /**
     * Create a company, provision its database, roles,
     * permissions and first Company Owner account.
     */
    public function create(array $tenant, array $admin): Tenant
    {
        $id = strtolower(trim($tenant['id']));
        $domain = strtolower(trim($tenant['domain']));
        $email = strtolower(trim($admin['email']));
        $dbName = 'tenant' . $id;

        if (! preg_match('/^[a-z][a-z0-9-]{2,39}$/', $id)) {
            throw new \InvalidArgumentException(
                'Company ID must start with a letter and contain 3 to 40 lowercase letters, numbers or hyphens.'
            );
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException(
                'The owner email address is invalid.'
            );
        }

        if (empty(trim($admin['name'] ?? ''))) {
            throw new \InvalidArgumentException(
                'The Company Owner name is required.'
            );
        }

        if (empty($admin['password'])) {
            throw new \InvalidArgumentException(
                'The Company Owner password is required.'
            );
        }

        $tenantModel = new Tenant();

        if (
            $tenantModel->getKeyType() !== 'string' ||
            $tenantModel->getIncrementing()
        ) {
            throw new \RuntimeException(
                'The Tenant model must use a non-incrementing string primary key.'
            );
        }

        if (Tenant::query()->whereKey($id)->exists()) {
            throw new \RuntimeException(
                "Company '{$id}' already exists."
            );
        }

        if ($this->databaseExists($dbName)) {
            throw new \RuntimeException(
                "Database '{$dbName}' already exists. Resolve the previous incomplete setup before reusing this company ID."
            );
        }

        $created = null;
        $initialized = false;
        $completed = false;

        try {
            /*
             * 1. Create the central tenant record.
             */
            $created = Tenant::forceCreate([
                'id' => $id,
            ]);

            /*
             * 2. Register the company's domain.
             */
            $created->domains()->create([
                'domain' => $domain,
            ]);

            /*
             * 3. Run tenant database migrations.
             */
            $exitCode = Artisan::call('tenants:migrate', [
                '--tenants' => [$id],
                '--force' => true,
            ]);

            if ($exitCode !== 0) {
                throw new \RuntimeException(
                    'Tenant migrations failed: ' . Artisan::output()
                );
            }

            /*
             * 4. Initialize the tenant database context.
             */
            tenancy()->initialize($created);
            $initialized = true;

            $registrar = app(PermissionRegistrar::class);

            $registrar->forgetCachedPermissions();

            /*
             * 5. Seed all default tenant roles and permissions.
             *
             * The seeder uses firstOrCreate(), so running it
             * repeatedly will not create duplicate roles.
             */
            app(RolesAndPermissionsSeeder::class)->run();

            $registrar->forgetCachedPermissions();

            /*
             * 6. Verify that all six required roles exist.
             */
            $existingRoles = Role::query()
                ->where('guard_name', 'web')
                ->whereIn('name', self::REQUIRED_ROLES)
                ->pluck('name')
                ->all();

            $missingRoles = array_diff(
                self::REQUIRED_ROLES,
                $existingRoles
            );

            if (! empty($missingRoles)) {
                throw new \RuntimeException(
                    'Company role provisioning failed. Missing roles: ' .
                    implode(', ', $missingRoles)
                );
            }

            /*
             * 7. Retrieve the Company Owner role.
             */
            $ownerRole = Role::findByName(
                'Company Owner',
                'web'
            );

            /*
             * 8. Prevent duplicate owner email addresses
             *    within this tenant.
             */
            if (User::where('email', $email)->exists()) {
                throw new \RuntimeException(
                    "The email address '{$email}' already exists in this company."
                );
            }

            /*
             * 9. Create the first company user.
             *
             * The legacy role column only accepts:
             * admin, manager or cashier.
             *
             * Keep it as admin for compatibility.
             * The actual Company Owner role is assigned
             * through Spatie below.
             *
             * The User model's hashed password cast
             * handles password hashing.
             */
            $owner = User::create([
                'name' => trim($admin['name']),
                'email' => $email,
                'password' => $admin['password'],
                'role' => 'admin',
                'active' => true,
            ]);

            /*
             * 10. Assign the actual Company Owner role.
             */
            $owner->assignRole($ownerRole);

            $registrar->forgetCachedPermissions();

            /*
             * 11. Mark provisioning as successful.
             */
            $completed = true;

            return $created;

        } catch (Throwable $e) {
            report($e);

            throw $e;

        } finally {
            /*
             * End tenant context before central cleanup.
             */
            if ($initialized) {
                tenancy()->end();
            }

            /*
             * Remove incomplete tenant records and database.
             * Successfully provisioned companies are preserved.
             */
            if (! $completed && $created !== null) {
                try {
                    Tenant::withoutEvents(function () use ($created) {
                        $created->domains()->delete();
                        $created->delete();
                    });

                    $this->dropDatabaseIfExists($dbName);

                } catch (Throwable $cleanupException) {
                    report($cleanupException);
                }
            }
        }
    }

    /**
     * Check whether a tenant database already exists.
     */
    private function databaseExists(string $name): bool
    {
        $connection = DB::connection(
            config('tenancy.database.central_connection')
        );

        return (bool) $connection->selectOne(
            'SELECT 1 FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = ?',
            [$name]
        );
    }

    /**
     * Drop an incomplete tenant database.
     */
    private function dropDatabaseIfExists(string $name): void
    {
        $connection = DB::connection(
            config('tenancy.database.central_connection')
        );

        if ($this->databaseExists($name)) {
            $connection->statement(
                'DROP DATABASE IF EXISTS `' .
                str_replace('`', '``', $name) .
                '`'
            );
        }
    }
}
