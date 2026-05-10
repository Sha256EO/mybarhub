<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->text('description');
            $table->string('status', 20)->default('draft');
            $table->integer('limit_max_branches')->default(1);
            $table->integer('limit_max_employees')->default(5);
            $table->integer('limit_max_menu_items')->default(50);
            $table->integer('limit_max_tables_per_branch')->default(10);
            $table->integer('limit_max_monthly_orders')->default(500);
            $table->integer('limit_storage_gb')->default(1);
            $table->timestamps();

            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
