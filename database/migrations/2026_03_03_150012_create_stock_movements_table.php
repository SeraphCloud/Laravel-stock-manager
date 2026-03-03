<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->enum('type', ['in', 'out', 'adjustment']);
            $table->morphs('item'); // product ou raw_material
            $table->decimal('quantity', 15, 4);
            $table->decimal('balance_after', 15, 4);
            $table->string('reason');
            $table->nullableMorphs('reference'); // purchase_order, sale_order, production_order
            $table->foreignId('user_id')->constrained();
            $table->text('notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
