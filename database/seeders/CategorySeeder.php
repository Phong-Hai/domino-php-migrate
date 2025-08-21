<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'category_name' => 'Bestsellers',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_name' => 'Vegetarian',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_name' => 'Meat Lovers',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_name' => 'Specialty Pizzas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_name' => 'Sides',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category_name' => 'Drinks',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
