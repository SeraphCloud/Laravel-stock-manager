<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_order_items', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('sale_order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained();
            $table->decimal('quantity', 15, 4);
            $table->decimal('quantity_shipped', 15, 4)->default(0);
            $table->decimal('unit_price', 15, 4);
            $table->decimal('total_price', 15, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_order_items');
    }
};
