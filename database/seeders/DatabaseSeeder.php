<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents; // You can leave this commented out
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create an ADMIN Account (So you can login to the dashboard)
        User::factory()->create([
            'name' => 'Seremala Admin',
            'email' => 'admin@seremalahodari.com',
            'password' => Hash::make('password'), // Sets a known password
            'role' => 'admin', //
        ]);

        // 2. Create a CUSTOMER Account (To test buying furniture)
        User::factory()->create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'role' => 'customer', //
        ]);
        
        // Optional: You can create 10 random customers too
        // User::factory(10)->create();
    }
}