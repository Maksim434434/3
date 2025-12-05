<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        \App\Models\Product::truncate();
        \App\Models\Category::truncate();

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
