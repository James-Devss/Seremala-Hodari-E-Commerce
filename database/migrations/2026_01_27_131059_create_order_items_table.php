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

            // Link to the specific Order
            $table->foreignId('order_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Link to the Product being bought
            $table->foreignId('product_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // How many of this item?
            $table->integer('quantity');

            // IMPORTANT: We store the price HERE again.
            // Why? If the product price changes next week, 
            // this historical order record must keep the OLD price the user actually paid.
            $table->decimal('price', 10, 2);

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