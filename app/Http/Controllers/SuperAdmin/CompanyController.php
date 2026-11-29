<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Tenant;
use App\Services\CompanyProvisioner;
use App\Services\CompanyStats;
use App\Services\WebhookDispatcher;
use App\Support\Fmt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Permission\PermissionRegistrar;
use Throwable;

class CompanyController extends Controller
{
    private const PLANS = ['free', 'basic', 'pro'];

    private const STAFF_ROLES = [
        'Company Owner',
        'Admin',
        'Manager',
        'Accountant',
        'Cashier',
        'Storekeeper',
    ];

    /**
     * Display all companies.
     */
    public function index(Request $request, CompanyStats $stats)
    {
        $tenants = Tenant::with('domains')->get();
        $all = $stats->all($tenants);

        $q = strtolower(trim((string) $request->query('q', '')));
        $status = $request->query('status', 'all');
        $sort = $request->query('sort', 'newest');

        $rows = $tenants->filter(function ($tenant) use ($q, $status) {
            if ($q !== '') {
                $haystack = strtolower(
                    $tenant->id . ' ' .
                    $tenant->name . ' ' .
                    $tenant->contact_email . ' ' .
                    $tenant->domains->pluck('domain')->implode(' ')
                );

                if (!str_contains($haystack, $q)) {
                    return false;
                }
            }

            if ($status === 'active' && $tenant->suspended) {
                return false;
            }

            if ($status === 'suspended' && !$tenant->suspended) {
                return false;
            }

            return true;
        })->map(fn ($tenant) => [
            'tenant' => $tenant,
            'stats' => $all[$tenant->getTenantKey()] ?? [],
        ]);

        $rows = match ($sort) {
            'name' => $rows->sortBy(
                fn ($row) => strtolower(
                    $row['tenant']->name ?: $row['tenant']->id
                )
            ),
            'revenue' => $rows->sortByDesc(
                fn ($row) => $row['stats']['revenue'] ?? 0
            ),
            'orders' => $rows->sortByDesc(
                fn ($row) => $row['stats']['orders'] ?? 0
            ),
            default => $rows->sortByDesc(
                fn ($row) => $row['tenant']->created_at
            ),
        };

        return view('super.companies.index', [
            'rows' => $rows->values(),
            'total' => $tenants->count(),
            'q' => $q,
            'status' => $status,
            'sort' => $sort,
        ]);
    }

    /**
     * Show company creation form.
     */
    public function create()
    {
        return view('super.companies.create', [
            'plans' => self::PLANS,
        ]);
    }

    /**
     * Create a company and its Company Owner account.
     */
    public function store(
        Request $request,
        CompanyProvisioner $provisioner
    ) {
        $request->merge([
            'id' => strtolower(trim((string) $request->input('id'))),
            'domain' => strtolower(trim((string) $request->input('domain'))),
            'admin_email' => strtolower(trim((string) $request->input('admin_email'))),
        ]);

        $data = $request->validate([
            'id' => [
                'required',
                'string',
                'regex:/^[a-z][a-z0-9-]{2,39}$/',
                'unique:tenants,id',
            ],
            'name' => ['required', 'string', 'max:255'],
            'domain' => [
                'required',
                'string',
                'regex:/^[a-z0-9]([a-z0-9.-]*[a-z0-9])?$/',
                'max:255',
                'unique:domains,domain',
            ],
            'plan' => ['required', Rule::in(self::PLANS)],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255'],
            'admin_password' => ['required', 'string', 'min:8'],
        ]);

        try {
            $company = $provisioner->create(
                [
                    'id' => $data['id'],
                    'name' => $data['name'],
                    'domain' => $data['domain'],
                    'plan' => $data['plan'],
                    'contact_email' => $data['contact_email'] ?? null,
                    'contact_phone' => $data['contact_phone'] ?? null,
                ],
                [
                    'name' => $data['admin_name'],
                    'email' => $data['admin_email'],
                    'password' => $data['admin_password'],
                ]
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'id' => 'Company creation failed: ' . $e->getMessage(),
                ]);
        }

        ActivityLog::record('company.created', $data['id'], [
            'name' => $data['name'],
            'domain' => $data['domain'],
            'plan' => $data['plan'],
            'owner_email' => $data['admin_email'],
        ]);

        try {
            WebhookDispatcher::dispatch('company.created', [
                'id' => $data['id'],
                'domain' => $data['domain'],
            ]);
        } catch (Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('super.companies.show', $company->id)
            ->with(
                'status',
                "{$data['name']} is ready. The Company Owner account has been created."
            );
    }

    /**
     * Display company details.
     *
     * Retrieves the actual Company Owner role from Spatie's
     * model_has_roles and roles tables.
     */
    public function show(string $id, CompanyStats $stats)
    {
        $tenant = Tenant::with('domains')->findOrFail($id);
        $s = $stats->forTenant($tenant);

        $users = collect();
        $orders = collect();
        $topProducts = collect();

        if ($s['ok']) {
            try {
                [$users, $orders, $topProducts] = $tenant->run(function () {
                    $usersQuery = DB::table('users')->select([
                        'id',
                        'name',
                        'email',
                        'role',
                        'active',
                        'created_at',
                    ]);

                    /*
                     * Identify Company Owner using the actual
                     * Spatie role assignment.
                     */
                    if (
                        Schema::hasTable('model_has_roles') &&
                        Schema::hasTable('roles')
                    ) {
                        $morphType = (new \App\Models\User())->getMorphClass();

                        $usersQuery->addSelect([
                            'is_company_owner' => DB::table('model_has_roles as mhr')
                                ->join('roles as r', 'r.id', '=', 'mhr.role_id')
                                ->selectRaw('1')
                                ->whereColumn('mhr.model_id', 'users.id')
                                ->where('mhr.model_type', $morphType)
                                ->where('r.name', 'Company Owner')
                                ->where('r.guard_name', 'web')
                                ->limit(1),
                        ]);
                    } else {
                        $usersQuery->addSelect(
                            DB::raw('0 as is_company_owner')
                        );
                    }

                    $users = $usersQuery
                        ->orderBy('id')
                        ->get();

                    $orders = DB::table('orders')
                        ->orderByDesc('id')
                        ->limit(8)
                        ->get([
                            'receipt_no',
                            'total',
                            'status',
                            'created_at',
                        ]);

                    $topProducts = DB::table('order_items')
                        ->select(
                            'product_name',
                            DB::raw('SUM(quantity) as qty'),
                            DB::raw('SUM(line_total) as amount')
                        )
                        ->groupBy('product_name')
                        ->orderByDesc('amount')
                        ->limit(5)
                        ->get();

                    return [$users, $orders, $topProducts];
                });
            } catch (Throwable $e) {
                report($e);
            }
        }

        return view('super.companies.show', [
            'tenant' => $tenant,
            's' => $s,
            'users' => $users,
            'orders' => $orders,
            'topProducts' => $topProducts,
            'plans' => self::PLANS,
            'log' => ActivityLog::where('tenant_id', $id)
                ->latest('id')
                ->limit(10)
                ->get(),
        ]);
    }

    /**
     * Update company details.
     */
    public function update(Request $request, string $id)
    {
        $tenant = Tenant::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'plan' => ['required', Rule::in(self::PLANS)],
            'contact_email' => ['nullable', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $tenant->update($data);

        ActivityLog::record('company.updated', $id, [
            'plan' => $data['plan'],
        ]);

        return back()->with('status', 'Company details saved.');
    }

    /**
     * Suspend a company.
     */
    public function suspend(Request $request, string $id)
    {
        $tenant = Tenant::findOrFail($id);

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $tenant->update([
            'suspended' => true,
            'suspended_reason' => $data['reason'] ?? null,
            'suspended_at' => now()->toDateTimeString(),
        ]);

        ActivityLog::record('company.suspended', $id, [
            'reason' => $data['reason'] ?? null,
        ]);

        return back()->with(
            'status',
            "{$tenant->name} is suspended. Its staff can no longer sign in."
        );
    }

    /**
     * Reactivate a company.
     */
    public function activate(string $id)
    {
        $tenant = Tenant::findOrFail($id);

        $tenant->update([
            'suspended' => false,
            'suspended_reason' => null,
            'suspended_at' => null,
        ]);

        ActivityLog::record('company.reactivated', $id);

        return back()->with(
            'status',
            "{$tenant->name} is active again."
        );
    }

    /**
     * Delete a company and its tenant database.
     */
    public function destroy(Request $request, string $id)
    {
        $tenant = Tenant::findOrFail($id);

        $request->validate([
            'confirm' => ['required', Rule::in([$tenant->id])],
        ], [
            'confirm.in' => 'Type the company ID exactly to confirm deletion.',
        ]);

        try {
            $databaseName = $tenant->database()->getName();
            $name = $tenant->name;

            Tenant::withoutEvents(function () use ($tenant) {
                $tenant->domains()->delete();
                $tenant->delete();
            });

            DB::connection(config('tenancy.database.central_connection'))
                ->statement(
                    'DROP DATABASE IF EXISTS `' .
                    str_replace('`', '``', $databaseName) . '`'
                );

            ActivityLog::record('company.deleted', $id, [
                'name' => $name,
            ]);
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'delete' => 'Company deletion failed: ' . $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('super.companies.index')
            ->with('status', "{$id} and its database were deleted.");
    }

    /**
     * Run tenant migrations.
     */
    public function migrate(string $id)
    {
        $tenant = Tenant::findOrFail($id);

        Artisan::call('tenants:migrate', [
            '--tenants' => [$tenant->getTenantKey()],
            '--force' => true,
        ]);

        ActivityLog::record('migrations.run', $id);

        return back()->with(
            'status',
            'Migrations ran for ' . $tenant->id . '.'
        );
    }

    /**
     * Add another domain to a company.
     */
    public function addDomain(Request $request, string $id)
    {
        $tenant = Tenant::findOrFail($id);

        $request->merge([
            'domain' => strtolower(trim((string) $request->input('domain'))),
        ]);

        $data = $request->validate([
            'domain' => [
                'required',
                'regex:/^[a-z0-9]([a-z0-9.-]*[a-z0-9])?$/',
                'max:255',
                'unique:domains,domain',
            ],
        ]);

        $tenant->domains()->create([
            'domain' => $data['domain'],
        ]);

        ActivityLog::record('domain.added', $id, [
            'domain' => $data['domain'],
        ]);

        return back()->with('status', 'Domain added.');
    }

    /**
     * Remove a company domain.
     */
    public function removeDomain(string $id, int $domain)
    {
        $tenant = Tenant::with('domains')->findOrFail($id);

        $row = $tenant->domains->firstWhere('id', $domain);

        abort_unless($row, 404);

        if ($tenant->domains->count() < 2) {
            return back()->withErrors([
                'domain' => 'A company needs at least one domain.',
            ]);
        }

        $domainName = $row->domain;

        $row->delete();

        ActivityLog::record('domain.removed', $id, [
            'domain' => $domainName,
        ]);

        return back()->with('status', 'Domain removed.');
    }

    /**
     * Add a user to a company with the selected Spatie role.
     */
    public function addUser(Request $request, string $id)
    {
        $tenant = Tenant::findOrFail($id);

        $data = $request->validate([
            'user_name' => ['required', 'string', 'max:255'],
            'user_email' => ['required', 'email', 'max:255'],
            'user_password' => ['required', 'string', 'min:8'],
            'user_role' => [
                'required',
                Rule::in(self::STAFF_ROLES),
            ],
        ]);

        $data['user_email'] = strtolower(trim($data['user_email']));

        /*
         * The legacy users.role column is an ENUM containing only:
         * admin, manager, cashier.
         *
         * The actual staff role is assigned through Spatie below.
         */
        $legacyRoles = [
            'Company Owner' => 'admin',
            'Admin' => 'admin',
            'Manager' => 'manager',
            'Accountant' => 'cashier',
            'Cashier' => 'cashier',
            'Storekeeper' => 'cashier',
        ];

        try {
            $created = $tenant->run(function () use ($data, $legacyRoles) {
                return DB::transaction(function () use ($data, $legacyRoles) {
                    if (
                        DB::table('users')
                            ->where('email', $data['user_email'])
                            ->exists()
                    ) {
                        return false;
                    }

                    $user = \App\Models\User::create([
                        'name' => $data['user_name'],
                        'email' => $data['user_email'],
                        'password' => $data['user_password'],
                        'role' => $legacyRoles[$data['user_role']],
                        'active' => true,
                    ]);

                    app(PermissionRegistrar::class)
                        ->forgetCachedPermissions();

                    $user->assignRole($data['user_role']);

                    return true;
                });
            });
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'user_role' => 'Staff account creation failed: ' . $e->getMessage(),
                ]);
        }

        if (!$created) {
            return back()->withInput()->withErrors([
                'user_email' => 'That email already exists in this company.',
            ]);
        }

        ActivityLog::record('user.added', $id, [
            'email' => $data['user_email'],
            'role' => $data['user_role'],
        ]);

        return back()->with(
            'status',
            $data['user_role'] . ' account created successfully.'
        );
    }

    /**
     * Activate or deactivate a company user.
     */
    public function toggleUser(string $id, int $user)
    {
        $tenant = Tenant::findOrFail($id);

        $active = $tenant->run(function () use ($user) {
            $row = DB::table('users')->where('id', $user)->first();

            if (!$row) {
                return null;
            }

            DB::table('users')->where('id', $user)->update([
                'active' => !$row->active,
            ]);

            return !$row->active;
        });

        abort_if($active === null, 404);

        ActivityLog::record(
            $active ? 'user.activated' : 'user.deactivated',
            $id,
            ['user_id' => $user]
        );

        return back()->with(
            'status',
            $active ? 'Account activated.' : 'Account deactivated.'
        );
    }

    /**
     * Reset a company user's password.
     */
    public function resetPassword(string $id, int $user)
    {
        $tenant = Tenant::findOrFail($id);

        $password = Str::password(12, symbols: false);

        $email = $tenant->run(function () use ($user, $password) {
            $row = DB::table('users')->where('id', $user)->first();

            if (!$row) {
                return null;
            }

            DB::table('users')->where('id', $user)->update([
                'password' => bcrypt($password),
                'remember_token' => null,
            ]);

            return $row->email;
        });

        abort_if($email === null, 404);

        ActivityLog::record('user.password_reset', $id, [
            'email' => $email,
        ]);

        return back()->with('secret', [
            'for' => $email,
            'password' => $password,
        ]);
    }

    /**
     * Sign in as a company user.
     */
    public function impersonate(string $id, int $user)
    {
        $tenant = Tenant::with('domains')->findOrFail($id);

        $domain = $tenant->domains->first()?->domain;

        abort_unless($domain, 404);

        if ($tenant->suspended) {
            return back()->withErrors([
                'domain' => 'Reactivate the company before signing in as one of its users.',
            ]);
        }

        $ok = $tenant->run(fn () =>
            DB::table('users')
                ->where('id', $user)
                ->where('active', true)
                ->exists()
        );

        abort_unless($ok, 404);

        URL::forceRootUrl(Fmt::url($domain));

        try {
            $link = URL::temporarySignedRoute(
                'tenant.impersonate',
                now()->addMinutes(2),
                ['user' => $user]
            );
        } finally {
            URL::forceRootUrl(null);
        }

        ActivityLog::record('user.impersonated', $id, [
            'user_id' => $user,
        ]);

        return redirect()->away($link);
    }
}
