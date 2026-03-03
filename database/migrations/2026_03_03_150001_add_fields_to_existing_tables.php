<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Atualizar tabela products
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('sale_price', 15, 2)->nullable()->after('unit_cost');
            $table->decimal('min_stock_level', 15, 3)->nullable()->after('sale_price');
            $table->foreignId('category_id')->nullable()->after('min_stock_level')->constrained();
            $table->boolean('is_active')->default(true)->after('category_id');
        });

        // Atualizar tabela raw_materials
        Schema::table('raw_materials', function (Blueprint $table) {
            $table->decimal('min_stock_level', 15, 3)->nullable()->after('unit_cost');
            $table->foreignId('category_id')->nullable()->after('min_stock_level')->constrained();
            $table->foreignId('supplier_id')->nullable()->after('category_id')->constrained();
            $table->boolean('is_active')->default(true)->after('supplier_id');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['sale_price', 'min_stock_level', 'category_id', 'is_active']);
        });

        Schema::table('raw_materials', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['supplier_id']);
            $table->dropColumn(['min_stock_level', 'category_id', 'supplier_id', 'is_active']);
        });
    }
};
