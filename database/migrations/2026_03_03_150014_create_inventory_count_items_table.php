<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_count_items', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('inventory_count_id')->constrained()->onDelete('cascade');
            $table->morphs('item'); // product ou raw_material
            $table->decimal('expected_quantity', 15, 4);
            $table->decimal('actual_quantity', 15, 4)->nullable();
            $table->decimal('difference', 15, 4)->nullable();
            $table->boolean('is_counted')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_count_items');
    }
};
