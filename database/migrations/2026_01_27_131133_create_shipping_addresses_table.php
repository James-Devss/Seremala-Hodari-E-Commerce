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
        // We create the 'deliveries' table to match your PDF Design (Table 7)
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id(); // Primary Key

            // Link to the Order being delivered
            $table->foreignId('order_id')
                  ->constrained()
                  ->cascadeOnDelete(); //

            // Where is it going?
            // We use 'text' in case the address is long (e.g., detailed street directions)
            $table->text('delivery_address'); //

            // Tracking the delivery
            // We use 'enum' to strictly control the status options
            $table->enum('status', ['processing', 'shipped', 'in_transit', 'delivered', 'failed'])
                  ->default('processing'); //

            // When will it arrive?
            $table->date('expected_date')->nullable(); //

            $table->timestamps(); // created_at (dispatch time) and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};