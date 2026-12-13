<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Record the branch where each sale occurred.
        if (
            Schema::hasTable('orders') &&
            !Schema::hasColumn('orders', 'branch_id')
        ) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('branch_id')
                    ->nullable()
                    ->constrained('branches')
                    ->nullOnDelete();
            });
        }

        // 2. Record the branch receiving each purchase.
        if (
            Schema::hasTable('purchases') &&
            !Schema::hasColumn('purchases', 'branch_id')
        ) {
            Schema::table('purchases', function (Blueprint $table) {
                $table->foreignId('branch_id')
                    ->nullable()
                    ->constrained('branches')
                    ->nullOnDelete();
            });
        }

        // 3. Record the branch affected by each stock adjustment.
        if (
            Schema::hasTable('stock_adjustments') &&
            !Schema::hasColumn('stock_adjustments', 'branch_id')
        ) {
            Schema::table('stock_adjustments', function (Blueprint $table) {
                $table->foreignId('branch_id')
                    ->nullable()
                    ->constrained('branches')
                    ->nullOnDelete();
            });
        }

        // 4. Create branch-level inventory.
        if (!Schema::hasTable('branch_stocks')) {
            Schema::create('branch_stocks', function (Blueprint $table) {
                $table->id();

                $table->foreignId('branch_id')
                    ->constrained('branches')
                    ->cascadeOnDelete();

                $table->foreignId('product_id')
                    ->constrained('products')
                    ->cascadeOnDelete();

                $table->unsignedInteger('quantity')->default(0);

                $table->unsignedInteger('reorder_level')->nullable();

                $table->timestamps();

                $table->unique(
                    ['branch_id', 'product_id'],
                    'branch_stocks_branch_product_unique'
                );

                $table->index('product_id');
            });
        }

        // 5. Allocate existing stock equally across active branches.
        // Main branch receives any remainder.
        // Future branches will not automatically receive existing stock.

        if (
            Schema::hasTable('products') &&
            Schema::hasTable('branches') &&
            Schema::hasTable('branch_stocks')
        ) {
            $branches = DB::table('branches')
                ->where('is_active', true)
                ->whereNull('deleted_at')
                ->orderByDesc('is_main')
                ->orderBy('id')
                ->pluck('id')
                ->all();

            if (empty($branches)) {
                throw new RuntimeException(
                    'Cannot allocate inventory: no active branches exist.'
                );
            }

            $products = DB::table('products')
                ->orderBy('id')
                ->get(['id', 'stock', 'reorder_level']);

            $branchCount = count($branches);
            $now = now();

            foreach ($products as $product) {
                // Do not allocate the same product twice.
                $alreadyAllocated = DB::table('branch_stocks')
                    ->where('product_id', $product->id)
                    ->exists();

                if ($alreadyAllocated) {
                    continue;
                }

                $totalStock = max(0, (int) $product->stock);

                $baseQuantity = intdiv($totalStock, $branchCount);
                $remainder = $totalStock % $branchCount;

                foreach ($branches as $index => $branchId) {
                    $quantity = $baseQuantity
                        + ($index < $remainder ? 1 : 0);

                    DB::table('branch_stocks')->insert([
                        'branch_id' => $branchId,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'reorder_level' => $product->reorder_level,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('branch_stocks');

        foreach (['stock_adjustments', 'purchases', 'orders'] as $tableName) {
            if (
                Schema::hasTable($tableName) &&
                Schema::hasColumn($tableName, 'branch_id')
            ) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['branch_id']);
                    $table->dropColumn('branch_id');
                });
            }
        }
    }
};
