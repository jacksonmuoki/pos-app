<?php

declare(strict_types=1);

use App\Http\Controllers\Tenant\BranchController;
use App\Http\Controllers\Tenant\BranchContextController;
use App\Http\Middleware\EnsureBranchContext;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\Tenant\CustomerController;
use App\Http\Controllers\Tenant\CreditController;
use App\Http\Controllers\CompanySettingsController;
use App\Http\Controllers\Tenant\StaffController;
use App\Http\Controllers\Tenant\SettingsController;
use App\Http\Controllers\Tenant\ProductController;
use App\Http\Controllers\Tenant\CategoryController;
use App\Http\Controllers\Tenant\BrandController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\PayHeroCallbackController;
use App\Http\Middleware\EnsureCompanyPermission;
use App\Http\Middleware\BlockSuspendedCompany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
    BlockSuspendedCompany::class,
    'maintenance',
    'company.tz',
])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Tenant Product Images
    |--------------------------------------------------------------------------
    */

    Route::get('/tenant-product-images/{filename}', function (string $filename) {

        abort_unless(
            preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]*\z/', $filename) === 1,
            404
        );

        $path = 'products/' . $filename;
        $disk = Storage::disk('public');

        abort_unless($disk->exists($path), 404);

        $contents = $disk->get($path);

        $jpegPosition = strpos($contents, "\xFF\xD8\xFF");

        if ($jpegPosition !== false && $jpegPosition <= 4) {
            $contents = substr($contents, $jpegPosition);
        }

        $mimeType = $disk->mimeType($path) ?: 'application/octet-stream';

        if (ob_get_level() > 0) {
            $bufferedOutput = ob_get_contents();

            if (
                is_string($bufferedOutput) &&
                trim($bufferedOutput) === ''
            ) {
                ob_clean();
            } elseif (
                is_string($bufferedOutput) &&
                $bufferedOutput !== ''
            ) {
                Log::warning('Unexpected output before tenant image response.', [
                    'filename' => $filename,
                    'buffer_length' => strlen($bufferedOutput),
                    'buffer_hex' => bin2hex(substr($bufferedOutput, 0, 32)),
                ]);
            }
        }

        return response($contents, 200, [
            'Content-Type' => $mimeType,
            'Content-Length' => (string) strlen($contents),
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);

    })->name('tenant.product-image');


    /*
    |--------------------------------------------------------------------------
    | Company Homepage
    |--------------------------------------------------------------------------
    */

    Route::get('/', function () {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isActive()) {
            abort(403, 'Your account is inactive.');
        }

        if ($user->hasStaffPermission('view dashboard')) {
            return redirect()->route('dashboard');
        }

        if ($user->hasStaffPermission('view sales')) {
            return redirect()->route('cashier.index');
        }

        abort(403, 'You do not have permission to access the company workspace.');

    });


    /*
    |--------------------------------------------------------------------------
    | PayHero M-Pesa Callback
    |--------------------------------------------------------------------------
    */

    Route::post('/payhero/callback', [PayHeroCallbackController::class, 'handle'])
        ->name('payhero.callback');


    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    */

    Route::get('/login', [LoginController::class, 'show'])
        ->name('login')
        ->middleware('guest');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware(['guest', 'throttle:5,1']);

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout')
        ->middleware('auth');


    /*
    |--------------------------------------------------------------------------
    | Authenticated Company Workspace
    |--------------------------------------------------------------------------
    */

    Route::middleware([
    'auth',
    EnsureBranchContext::class,
])->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Global Branch Context Switcher
        |--------------------------------------------------------------------------
        |
        | Company Owner and Admin can select All Branches or any active branch.
        | Other employees can select only branches assigned to them.
        | The selected branch affects operational views and new operations.
        | Historical transactions remain attached to their original branch.
        |
        */

        Route::post('/branch/switch', [
            BranchContextController::class,
            'switch',
        ])->name('branch.switch');


        /*
        |--------------------------------------------------------------------------
        | Company Settings
        |--------------------------------------------------------------------------
        */

        Route::middleware(EnsureCompanyPermission::class . ':manage settings')
            ->group(function () {

                Route::get('/settings', [CompanySettingsController::class, 'edit'])
                    ->name('settings.edit');

                Route::put('/settings', [CompanySettingsController::class, 'update'])
                    ->name('settings.update');

            });


        /*
        |--------------------------------------------------------------------------
        | Credit & Debtors
        |--------------------------------------------------------------------------
        */

        Route::prefix('business/credit')
            ->name('credit.')
            ->controller(CreditController::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->middleware(EnsureCompanyPermission::class . ':view credit')
                    ->name('index');

                Route::get('/create', 'create')
                    ->middleware(EnsureCompanyPermission::class . ':manage credit')
                    ->name('create');

                Route::post('/', 'store')
                    ->middleware(EnsureCompanyPermission::class . ':manage credit')
                    ->name('store');

                Route::get('/{id}', 'show')
                    ->whereNumber('id')
                    ->middleware(EnsureCompanyPermission::class . ':view credit')
                    ->name('show');

                Route::post('/{id}/charge', 'charge')
                    ->whereNumber('id')
                    ->middleware(EnsureCompanyPermission::class . ':manage credit')
                    ->name('charge');

                Route::post('/{id}/repayment', 'repayment')
                    ->whereNumber('id')
                    ->middleware(EnsureCompanyPermission::class . ':manage credit')
                    ->name('repayment');

                Route::post('/{id}/toggle-status', 'toggleStatus')
                    ->whereNumber('id')
                    ->middleware(EnsureCompanyPermission::class . ':manage credit')
                    ->name('toggle-status');

            });


        /*
        |--------------------------------------------------------------------------
        | Customer Management
        |--------------------------------------------------------------------------
        */

        Route::prefix('business/customers')
            ->name('customers.')
            ->controller(CustomerController::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->middleware(EnsureCompanyPermission::class . ':view customers')
                    ->name('index');

                Route::get('/create', 'create')
                    ->middleware(EnsureCompanyPermission::class . ':manage customers')
                    ->name('create');

                Route::post('/', 'store')
                    ->middleware(EnsureCompanyPermission::class . ':manage customers')
                    ->name('store');

            });


        /*
        |--------------------------------------------------------------------------
        | Trade - Sales
        |--------------------------------------------------------------------------
        */

        Route::middleware(EnsureCompanyPermission::class . ':view sales')
            ->prefix('trade')
            ->group(function () {

                Route::get('/sales', [SalesController::class, 'index'])
                    ->name('sales.index');

                Route::get('/sales/export', [SalesController::class, 'export'])
                    ->name('sales.export');

                Route::get('/sales/export/pdf', [SalesController::class, 'exportPdf'])
                    ->name('sales.export.pdf');

                Route::get('/sales/{order}', [SalesController::class, 'show'])
                    ->name('sales.show');

            });


        /*
        |--------------------------------------------------------------------------
        | Transactions
        |--------------------------------------------------------------------------
        */

        Route::middleware(EnsureCompanyPermission::class . ':view transactions')
            ->prefix('trade')
            ->group(function () {

                Route::get('/transactions', [TransactionController::class, 'index'])
                    ->name('transactions.index');

                Route::get('/transactions/export', [TransactionController::class, 'export'])
                    ->name('transactions.export');

                Route::get('/transactions/export/pdf', [TransactionController::class, 'exportPdf'])
                    ->name('transactions.export.pdf');

            });


        /*
        |--------------------------------------------------------------------------
        | Receipts
        |--------------------------------------------------------------------------
        */

        Route::middleware(EnsureCompanyPermission::class . ':view receipts')
            ->prefix('trade')
            ->group(function () {

                Route::get('/receipts', [ReceiptController::class, 'index'])
                    ->name('receipts.index');

                Route::get('/receipts/{order}', [ReceiptController::class, 'show'])
                    ->name('receipts.show');

                Route::get('/receipts/{order}/download', [ReceiptController::class, 'download'])
                    ->name('receipts.download');

            });


        /*
        |--------------------------------------------------------------------------
        | Business Intelligence
        |--------------------------------------------------------------------------
        */

        Route::prefix('business')->group(function () {

            Route::middleware(EnsureCompanyPermission::class . ':view reports')
                ->group(function () {

                    Route::get('/reports', [ReportController::class, 'index'])
                        ->name('reports.index');

                    Route::get('/reports/{section}', [ReportController::class, 'show'])
                        ->where(
                            'section',
                            'business-overview|sales-performance|business-insights|sales-breakdown|payment-analysis|inventory-alerts|profitability-analysis|customer-analytics|purchases-suppliers|inventory-stock-movement|transaction-status|period-comparison'
                        )
                        ->name('reports.show');

                });

            Route::middleware(EnsureCompanyPermission::class . ':export reports')
                ->group(function () {

                    Route::get('/reports/{section}/export/csv', [ReportController::class, 'exportCsv'])
                        ->where(
                            'section',
                            'business-overview|sales-performance|business-insights|sales-breakdown|payment-analysis|inventory-alerts|profitability-analysis|customer-analytics|purchases-suppliers|inventory-stock-movement|transaction-status|period-comparison'
                        )
                        ->name('reports.export.csv');

                    Route::get('/reports/{section}/export/pdf', [ReportController::class, 'exportPdf'])
                        ->where(
                            'section',
                            'business-overview|sales-performance|business-insights|sales-breakdown|payment-analysis|inventory-alerts|profitability-analysis|customer-analytics|purchases-suppliers|inventory-stock-movement|transaction-status|period-comparison'
                        )
                        ->name('reports.export.pdf');

                });

        });


        /*
        |--------------------------------------------------------------------------
        | Company Activity Logs
        |--------------------------------------------------------------------------
        */

        Route::middleware(EnsureCompanyPermission::class . ':view activity logs')
            ->prefix('business')
            ->group(function () {

                Route::get('/activity', [ActivityLogController::class, 'index'])
                    ->name('activity.index');

            });


        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [HomeController::class, 'index'])
            ->middleware(EnsureCompanyPermission::class . ':view dashboard')
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Cashier POS Workspace
        |--------------------------------------------------------------------------
        */

        Route::middleware(EnsureCompanyPermission::class . ':view sales')
            ->prefix('cashier')
            ->name('cashier.')
            ->group(function () {

                Route::get('/', [CashierController::class, 'index'])
                    ->name('index');

                Route::post('/', [CashierController::class, 'act'])
                    ->name('act');

                Route::get('/payment-status', [CashierController::class, 'paymentStatus'])
                    ->name('payment-status');

            });


        /*
        |--------------------------------------------------------------------------
        | Inventory - Stock
        |--------------------------------------------------------------------------
        */

        Route::prefix('inventory')->group(function () {

            Route::middleware(EnsureCompanyPermission::class . ':view inventory')
                ->group(function () {

                    Route::get('/stock', [StockController::class, 'index'])
                        ->name('stock.index');

                    Route::get('/adjustments', [StockAdjustmentController::class, 'index'])
                        ->name('adjustments.index');

                });

            Route::middleware(EnsureCompanyPermission::class . ':adjust stock')
                ->group(function () {

                    Route::get('/adjustments/create', [StockAdjustmentController::class, 'create'])
                        ->name('adjustments.create');

                    Route::post('/adjustments', [StockAdjustmentController::class, 'store'])
                        ->name('adjustments.store');

                });


            /*
            |--------------------------------------------------------------------------
            | Suppliers
            |--------------------------------------------------------------------------
            */

            Route::middleware(EnsureCompanyPermission::class . ':manage suppliers')
                ->group(function () {

                    Route::get('/suppliers', [SupplierController::class, 'index'])
                        ->name('suppliers.index');

                    Route::post('/suppliers', [SupplierController::class, 'store'])
                        ->name('suppliers.store');

                    Route::patch('/suppliers/{supplier}/toggle', [SupplierController::class, 'toggle'])
                        ->name('suppliers.toggle');

                });


            /*
            |--------------------------------------------------------------------------
            | Purchases
            |--------------------------------------------------------------------------
            */

            Route::middleware(EnsureCompanyPermission::class . ':manage purchases')
                ->group(function () {

                    Route::get('/purchases', [PurchaseController::class, 'index'])
                        ->name('purchases.index');

                    Route::get('/purchases/create', [PurchaseController::class, 'create'])
                        ->name('purchases.create');

                    Route::post('/purchases', [PurchaseController::class, 'store'])
                        ->name('purchases.store');

                    Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])
                        ->name('purchases.show');

                });

        });


        /*
        |--------------------------------------------------------------------------
        | Staff Management
        |--------------------------------------------------------------------------
        */

        Route::prefix('staff')
            ->name('staff.')
            ->middleware(EnsureCompanyPermission::class . ':manage staff')
            ->controller(StaffController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/activity', 'activityIndex')->name('activity');

                Route::get('/roles', 'rolesIndex')->name('roles.index');
                Route::post('/roles', 'storeRole')->name('roles.store');
                Route::put('/roles/{role}', 'updateRole')->name('roles.update');
                Route::delete('/roles/{role}', 'destroyRole')->name('roles.destroy');

                Route::post('/', 'store')->name('store');

                Route::get('/{employee}/edit', 'edit')->name('edit');
                Route::put('/{employee}', 'update')->name('update');
                Route::patch('/{employee}/status', 'toggleStatus')->name('status');
                Route::delete('/{employee}', 'destroy')->name('destroy');

                Route::put('/{user}/role', 'assignStaffRole')
                    ->name('role');

                Route::put('/{employee}/branches', 'updateBranches')
                    ->name('branches.update');

                Route::put('/{employee}/permissions', 'updatePermissionOverrides')
                    ->name('permissions.update');

            });


        /*
        |--------------------------------------------------------------------------
        | Product, Category and Brand Management
        |--------------------------------------------------------------------------
        */

        Route::middleware(EnsureCompanyPermission::class . ':manage products')
            ->group(function () {

                Route::resource('products', ProductController::class);
                Route::resource('categories', CategoryController::class);
                Route::resource('brands', BrandController::class);

                Route::prefix('catalogue')
                    ->name('catalogue.')
                    ->group(function () {

                        Route::resource('products', ProductController::class);
                        Route::resource('categories', CategoryController::class);
                        Route::resource('brands', BrandController::class);

                    });

            });


        /*
        |--------------------------------------------------------------------------
        | Additional Company Settings - Roles and Permissions
        |--------------------------------------------------------------------------
        */

        Route::prefix('settings')
            ->name('settings.')
            ->controller(SettingsController::class)
            ->middleware(EnsureCompanyPermission::class . ':manage settings')
            ->group(function () {

                Route::get('/roles', 'index')->name('roles.index');

                Route::post('/roles', 'storeRole')->name('roles.store');

                Route::put('/roles/{role}', 'updateRole')->name('roles.update');

                Route::delete('/roles/{role}', 'destroyRole')->name('roles.destroy');

                Route::put('/staff/{user}/role', 'assignStaffRole')
                    ->name('staff.role');

            });
                /*
        |--------------------------------------------------------------------------
        | Branch Management
        |--------------------------------------------------------------------------
        */

        Route::prefix('business/branches')
            ->name('branches.')
            ->middleware(EnsureCompanyPermission::class . ':manage branches')
            ->controller(BranchController::class)
            ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | Branch Management
        |--------------------------------------------------------------------------
        */

        Route::prefix('business/branches')
            ->name('branches.')
            ->middleware(EnsureCompanyPermission::class . ':manage branches')
            ->controller(BranchController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::get('/{branch}', 'show')
                    ->whereNumber('branch')
                    ->name('show');

                Route::get('/{branch}/edit', 'edit')
                    ->whereNumber('branch')
                    ->name('edit');

                Route::put('/{branch}', 'update')
                    ->whereNumber('branch')
                    ->name('update');

                Route::patch('/{branch}/toggle-status', 'toggleStatus')
                    ->whereNumber('branch')
                    ->name('toggle-status');

                Route::patch('/{branch}/make-main', 'makeMain')
                    ->whereNumber('branch')
                    ->name('make-main');

                Route::delete('/{branch}', 'destroy')
                    ->whereNumber('branch')
                    ->name('destroy');

            });


        /*
        |--------------------------------------------------------------------------
        | Admin Area
        |--------------------------------------------------------------------------
        */

        Route::get('/admin', function () {
            return 'Admin area';
        })->middleware(EnsureCompanyPermission::class . ':manage company');

    });

});
