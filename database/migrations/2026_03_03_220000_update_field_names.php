<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Products table
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'is_active')) {
                $table->renameColumn('is_active', 'active');
            }
            if (Schema::hasColumn('products', 'min_stock_level')) {
                $table->renameColumn('min_stock_level', 'minimum_stock');
            }
        });

        // Raw materials table
        Schema::table('raw_materials', function (Blueprint $table) {
            if (Schema::hasColumn('raw_materials', 'is_active')) {
                $table->renameColumn('is_active', 'active');
            }
            if (Schema::hasColumn('raw_materials', 'min_stock_level')) {
                $table->renameColumn('min_stock_level', 'minimum_stock');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'active')) {
                $table->renameColumn('active', 'is_active');
            }
            if (Schema::hasColumn('products', 'minimum_stock')) {
                $table->renameColumn('minimum_stock', 'min_stock_level');
            }
        });

        Schema::table('raw_materials', function (Blueprint $table) {
            if (Schema::hasColumn('raw_materials', 'active')) {
                $table->renameColumn('active', 'is_active');
            }
            if (Schema::hasColumn('raw_materials', 'minimum_stock')) {
                $table->renameColumn('minimum_stock', 'min_stock_level');
            }
        });
    }
};
