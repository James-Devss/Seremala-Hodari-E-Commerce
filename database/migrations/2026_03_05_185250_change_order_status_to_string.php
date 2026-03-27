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
        // Force the column to be a flexible string instead of a strict ENUM
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE orders MODIFY status VARCHAR(255) DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back if needed
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE orders MODIFY status ENUM('pending', 'completed', 'failed') DEFAULT 'pending'");
    }
};