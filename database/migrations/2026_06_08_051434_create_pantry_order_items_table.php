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
        Schema::create('pantry_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('pantry_orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('pantry_products')->cascadeOnDelete();
            $table->integer('qty');
            $table->decimal('price', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pantry_order_items');
    }
};
