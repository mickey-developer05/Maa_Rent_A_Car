<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::insert([
            ['title' => 'Economy', 'description' => 'Affordable and fuel-efficient cars'],
            ['title' => 'Compact', 'description' => 'Compact cars with better features'],
            ['title' => 'SUV', 'description' => 'Spacious and comfortable SUVs'],
            ['title' => 'Luxury', 'description' => 'High-end luxury cars'],
            ['title' => 'Sports', 'description' => 'High-performance sports cars'],
        ]);
    }
}