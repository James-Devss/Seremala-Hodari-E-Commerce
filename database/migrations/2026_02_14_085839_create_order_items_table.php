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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Link to the main Order
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            
            // Link to the Product (Furniture)
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            
            // Details
            $table->integer('quantity');
            $table->decimal('price', 10, 2); // Price at the moment of purchase
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};