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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            // Link to the User who wrote the review
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Link to the Product being reviewed
            $table->foreignId('product_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Star rating (e.g., 1 to 5)
            // We use unsignedTinyInteger because the number is small (0-255)
            $table->unsignedTinyInteger('rating'); 

            // The actual written feedback
            $table->text('comment')->nullable();

            // Helps you approve reviews before showing them (optional but recommended)
            $table->boolean('is_approved')->default(true); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};