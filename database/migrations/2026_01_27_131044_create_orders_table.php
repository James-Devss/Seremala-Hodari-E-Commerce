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
            $table->id(); // Primary Key [cite: 49]

            // Link to the Users table
            // This tracks which customer placed the order 
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Total cost of the order 
            $table->decimal('total_amount', 10, 2);

            // Order lifecycle management [cite: 52, 56]
            // We use an 'enum' to restrict values to your specific list
            $table->enum('status', ['pending', 'paid', 'delivered', 'cancelled'])
                  ->default('pending');

            $table->timestamps(); // created_at and updated_at [cite: 53, 54]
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