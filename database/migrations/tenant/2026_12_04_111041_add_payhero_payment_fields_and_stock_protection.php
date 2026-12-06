<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (! Schema::hasColumn('payments', 'phone_number')) {
                $table->string('phone_number', 30)->nullable();
            }

            if (! Schema::hasColumn('payments', 'payhero_reference')) {
                $table->string('payhero_reference', 100)->nullable();
            }

            if (! Schema::hasColumn('payments', 'checkout_request_id')) {
                $table->string('checkout_request_id', 150)->nullable();
            }

            if (! Schema::hasColumn('payments', 'raw_callback')) {
                $table->json('raw_callback')->nullable();
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'stock_deducted_at')) {
                $table->timestamp('stock_deducted_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            foreach ([
                'phone_number',
                'payhero_reference',
                'checkout_request_id',
                'raw_callback',
            ] as $column) {
                if (Schema::hasColumn('payments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'stock_deducted_at')) {
                $table->dropColumn('stock_deducted_at');
            }
        });
    }
};