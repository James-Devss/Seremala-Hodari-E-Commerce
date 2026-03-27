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
        Schema::create('payments', function (Blueprint $table) {
            $table->id(); // Primary Key

            // Link to the Order being paid for
            $table->foreignId('order_id')
                  ->constrained()
                  ->cascadeOnDelete(); //

            // e.g., 'mpesa', 'paypal', 'credit_card'
            $table->string('payment_method'); //

            // The unique code from the payment provider (e.g., M-Pesa Transaction ID)
            // We mark it 'unique' to prevent double-counting payments
            $table->string('transaction_reference')->unique(); //

            // The amount paid
            $table->decimal('amount', 10, 2); //

            // Payment status
            $table->enum('status', ['pending', 'success', 'failed'])
                  ->default('pending'); //

            $table->timestamps(); // created_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};