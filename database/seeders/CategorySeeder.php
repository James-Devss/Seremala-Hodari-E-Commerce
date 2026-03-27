<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category; // Import the Model

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create the Categories
        $categories = [
            ['name' => 'Living Room', 'slug' => 'living-room'],
            ['name' => 'Bedroom', 'slug' => 'bedroom'],
            ['name' => 'Office', 'slug' => 'office'],
            ['name' => 'Dining', 'slug' => 'dining'],
            ['name' => 'Outdoor', 'slug' => 'outdoor'],
            ['name' => 'Kitchen', 'slug' => 'kitchen'],
        ];

        // 2. Loop through them and save to database
        foreach ($categories as $category) {
            // "firstOrCreate" prevents duplicates if you run this twice
            Category::firstOrCreate(
                ['slug' => $category['slug']], // Check if this slug exists
                ['name' => $category['name']]  // If not, create it with this name
            );
        }
    }
}