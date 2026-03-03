<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_order_materials', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('production_order_id')->constrained()->onDelete('cascade');
            $table->foreignId('raw_material_id')->constrained();
            $table->decimal('quantity_required', 15, 4);
            $table->decimal('quantity_used', 15, 4)->default(0);
            $table->decimal('quantity_wasted', 15, 4)->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_order_materials');
    }
};
