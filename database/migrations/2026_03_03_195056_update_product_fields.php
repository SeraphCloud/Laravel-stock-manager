<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Renomear campos existentes
            $table->renameColumn('stock_quantity', 'current_quantity');
            $table->renameColumn('sale_price', 'selling_price');
            $table->renameColumn('min_stock_level', 'minimum_stock');

            // Adicionar campos faltantes se não existirem
            if (!Schema::hasColumn('products', 'code')) {
                $table->string('code')->unique()->nullable()->after('name');
            }
            if (!Schema::hasColumn('products', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('minimum_stock');
            }
        });

        Schema::table('suppliers', function (Blueprint $table) {
            // Adicionar campos faltantes se não existirem
            if (!Schema::hasColumn('suppliers', 'code')) {
                $table->string('code')->unique()->nullable()->after('name');
            }
        });

        Schema::table('customers', function (Blueprint $table) {
            // Adicionar campos faltantes se não existirem
            if (!Schema::hasColumn('customers', 'code')) {
                $table->string('code')->unique()->nullable()->after('name');
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            // Adicionar campos faltantes se não existirem
            if (!Schema::hasColumn('categories', 'code')) {
                $table->string('code')->unique()->nullable()->after('name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Reverter renomeações
            $table->renameColumn('current_quantity', 'stock_quantity');
            $table->renameColumn('selling_price', 'sale_price');
            $table->renameColumn('minimum_stock', 'min_stock_level');

            // Remover campos adicionados
            $table->dropColumn(['code', 'is_active']);
        });

        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn('code');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('code');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('code');
        });
    }
};
