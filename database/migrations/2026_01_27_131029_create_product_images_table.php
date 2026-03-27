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
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();

            // Link to the products table
            // cascadeOnDelete means if you delete a Sofa, its images are also deleted
            $table->foreignId('product_id')
                  ->constrained()
                  ->cascadeOnDelete(); 

            $table->string('image_path'); // Stores the file name (e.g., 'chairs/img1.jpg')
            
            // Optional: Helps you pick which image shows up first in the shop
            $table->boolean('is_primary')->default(false); 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};