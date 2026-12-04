<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (
            Schema::hasTable('stock_adjustments') &&
            !Schema::hasColumn('stock_adjustments', 'notes')
        ) {
            Schema::table('stock_adjustments', function (Blueprint $table) {
                $table->text('notes')->nullable()->after('reason');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('stock_adjustments') &&
            Schema::hasColumn('stock_adjustments', 'notes')
        ) {
            Schema::table('stock_adjustments', function (Blueprint $table) {
                $table->dropColumn('notes');
            });
        }
    }
};