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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // Link order to a user (Delete order if user is deleted)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Unique Order ID (e.g., ORD-2024-X92)
            $table->string('order_number')->unique();
            
            // Order Status
            $table->enum('status', ['pending', 'processed', 'shipped', 'completed', 'cancelled'])->default('pending');
            
            // Money & Details
            $table->decimal('total_amount', 10, 2);
            $table->string('payment_method')->default('Cash on Delivery');
            $table->text('shipping_address');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};