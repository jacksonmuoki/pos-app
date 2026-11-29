<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('staff_permission_overrides')) {
            return;
        }

        Schema::create('staff_permission_overrides', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('permission_id')
                ->constrained('permissions')
                ->cascadeOnDelete();

            // true = explicitly granted; false = explicitly denied.
            $table->boolean('allowed')->default(true);

            $table->timestamps();

            $table->unique(['user_id', 'permission_id']);
            $table->index(['user_id', 'allowed']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_permission_overrides');
    }
};