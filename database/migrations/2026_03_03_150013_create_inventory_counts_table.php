<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_counts', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('count_number')->unique();
            $table->enum('status', ['draft', 'in_progress', 'completed', 'adjusted'])->default('draft');
            $table->date('count_date');
            $table->foreignId('user_id')->constrained();
            $table->enum('type', ['full', 'partial', 'product', 'raw_material'])->default('full');
            $table->text('notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_counts');
    }
};
