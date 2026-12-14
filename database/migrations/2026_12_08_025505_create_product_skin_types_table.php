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
        Schema::create('product_skin_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id');
            $table->foreignId('skin_type_id');
            $table->unique(['product_id', 'skin_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_skin_types');
    }
};
