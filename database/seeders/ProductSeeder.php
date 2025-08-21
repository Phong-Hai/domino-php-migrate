<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            // Existing Pizzas (25)
            [
                'product_name' => 'Margherita',
                'price' => 9.99,
                'description' => 'Classic pizza with tomato sauce, mozzarella, and fresh basil.',
                'image' => 'images/margherita.jpg',
                'category_id' => 1, // Bestsellers
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Pepperoni',
                'price' => 11.99,
                'description' => 'Tomato sauce, mozzarella, and double pepperoni.',
                'image' => 'images/pepperoni.jpg',
                'category_id' => 3, // Carnivores
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Veg Extravaganza',
                'price' => 10.99,
                'description' => 'Tomato sauce, mozzarella, mushrooms, bell peppers, onions, and olives.',
                'image' => 'images/veg_extravaganza.jpg',
                'category_id' => 2, // Vegetarian
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Philly Cheese Steak Pizza',
                'price' => 12.99,
                'description' => 'Steak, mozzarella, onions, peppers, and mushrooms with a creamy cheese sauce.',
                'image' => 'images/philly_cheese_steak.jpg',
                'category_id' => 4, // Specialty Pizzas
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Brooklyn Style Pizza',
                'price' => 11.49,
                'description' => 'Thin crust with tomato sauce, mozzarella, pepperoni, and provolone, foldable New York style.',
                'image' => 'images/brooklyn_style.jpg',
                'category_id' => 4, // Specialty Pizzas
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Non-Veg Supreme',
                'price' => 12.49,
                'description' => 'Tomato sauce, mozzarella, pepperoni, sausage, ham, and bell peppers.',
                'image' => 'images/non_veg_supreme.jpg',
                'category_id' => 3, // Carnivores
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Chicken Fiesta',
                'price' => 11.99,
                'description' => 'Grilled chicken, onions, green peppers, and mozzarella with tomato sauce.',
                'image' => 'images/chicken_fiesta.jpg',
                'category_id' => 3, // Carnivores
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Indi Chicken Tikka',
                'price' => 12.99,
                'description' => 'Spicy tikka sauce, chicken tikka, onions, and mozzarella.',
                'image' => 'images/chicken_tikka.jpg',
                'category_id' => 4, // Specialty Pizzas
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Farmhouse',
                'price' => 10.49,
                'description' => 'Tomato sauce, mozzarella, mushrooms, onions, tomatoes, and green peppers.',
                'image' => 'images/farmhouse.jpg',
                'category_id' => 2, // Vegetarian
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Cheese Burst Margherita',
                'price' => 10.99,
                'description' => 'Cheese burst crust with tomato sauce and extra mozzarella.',
                'image' => 'images/cheese_burst_margherita.jpg',
                'category_id' => 1, // Bestsellers
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Hawaiian',
                'price' => 11.49,
                'description' => 'Tomato sauce, mozzarella, ham, and pineapple.',
                'image' => 'images/hawaiian.jpg',
                'category_id' => 3, // Carnivores
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Mexican Green Wave',
                'price' => 10.99,
                'description' => 'Tomato sauce, mozzarella, onions, bell peppers, jalapeños, and tomatoes.',
                'image' => 'images/mexican_green_wave.jpg',
                'category_id' => 2, // Vegetarian
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Parmesan Stuffed Crust Pizza',
                'price' => 13.49,
                'description' => 'Buttery-flavored crust stuffed with parmesan and mozzarella, topped with pepperoni.',
                'image' => 'images/parmesan_stuffed_crust.jpg',
                'category_id' => 4, // Specialty Pizzas
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Chicken Dominator',
                'price' => 12.49,
                'description' => 'Tomato sauce, mozzarella, grilled chicken, and pepper barbecue chicken.',
                'image' => 'images/chicken_dominator.jpg',
                'category_id' => 3, // Carnivores
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Peppy Paneer',
                'price' => 10.99,
                'description' => 'Spicy tomato sauce, mozzarella, paneer, red paprika, and bell peppers.',
                'image' => 'images/peppy_paneer.jpg',
                'category_id' => 2, // Vegetarian
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Rachel’s Sweet Buffalo',
                'price' => 12.99,
                'description' => 'New York style crust with tomato sauce, pepperoni, bacon, pineapple, and hot buffalo sauce.',
                'image' => 'images/sweet_buffalo.jpg',
                'category_id' => 4, // Specialty Pizzas
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Hannah’s Alfredo Veggie Melt',
                'price' => 11.49,
                'description' => 'Thin crust with alfredo sauce, spinach, feta, green peppers, onions, and mushrooms.',
                'image' => 'images/alfredo_veggie_melt.jpg',
                'category_id' => 2, // Vegetarian
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'MeatZZa',
                'price' => 12.99,
                'description' => 'Tomato sauce, mozzarella, pepperoni, sausage, ham, and beef.',
                'image' => 'images/meatzza.jpg',
                'category_id' => 3, // Carnivores
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Double Cheese Margherita',
                'price' => 10.49,
                'description' => 'Tomato sauce with extra mozzarella and cheddar cheese.',
                'image' => 'images/double_cheese_margherita.jpg',
                'category_id' => 1, // Bestsellers
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Chicken Sausage',
                'price' => 11.99,
                'description' => 'Tomato sauce, mozzarella, and chicken sausage.',
                'image' => 'images/chicken_sausage.jpg',
                'category_id' => 3, // Carnivores
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Veggie Paradise',
                'price' => 10.49,
                'description' => 'Tomato sauce, mozzarella, baby corn, black olives, and bell peppers.',
                'image' => 'images/veggie_paradise.jpg',
                'category_id' => 2, // Vegetarian
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Buffalo Chicken Pizza',
                'price' => 12.49,
                'description' => 'Buffalo sauce, mozzarella, grilled chicken, and onions.',
                'image' => 'images/buffalo_chicken.jpg',
                'category_id' => 4, // Specialty Pizzas
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Indi Tandoori Paneer',
                'price' => 11.99,
                'description' => 'Tandoori sauce, mozzarella, paneer, onions, and bell peppers.',
                'image' => 'images/tandoori_paneer.jpg',
                'category_id' => 2, // Vegetarian
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Pepper Barbecue & Onion',
                'price' => 11.49,
                'description' => 'Barbecue sauce, mozzarella, pepper barbecue chicken, and onions.',
                'image' => 'images/pepper_barbecue_onion.jpg',
                'category_id' => 3, // Carnivores
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Cheese & Corn',
                'price' => 10.49,
                'description' => 'Tomato sauce, mozzarella, sweet corn, and extra cheese.',
                'image' => 'images/cheese_corn.jpg',
                'category_id' => 2, // Vegetarian
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // New Side Dishes (5)
            [
                'product_name' => 'Fried Chicken Thigh',
                'price' => 0.99,
                'description' => 'Crispy fried chicken thigh, perfect as a side.',
                'image' => 'images/side_dishes/fried_chicken_thigh.jpg',
                'category_id' => 5, // Sides
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Fried Chicken Wing',
                'price' => 0.99,
                'description' => 'Juicy fried chicken wing with a crispy coating.',
                'image' => 'images/side_dishes/fried_chicken_wing.jpg',
                'category_id' => 5, // Sides
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Chicken Nugget',
                'price' => 2.99,
                'description' => '6 pieces of tender, crispy chicken nuggets.',
                'image' => 'images/side_dishes/nugget.png',
                'category_id' => 5, // Sides
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Korean Fried Chicken',
                'price' => 1.49,
                'description' => 'Spicy Korean-style fried chicken thigh.',
                'image' => 'images/side_dishes/korean_chicken_thigh.png',
                'category_id' => 5, // Sides
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Garlic Bread',
                'price' => 1.99,
                'description' => 'Warm garlic bread with a buttery spread.',
                'image' => 'images/side_dishes/garlic_bread.jpg',
                'category_id' => 5, // Sides
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // New Drinks (3)
            [
                'product_name' => 'Dasani',
                'price' => 0.59,
                'description' => 'Refreshing purified water, 500ml bottle.',
                'image' => 'images/drink/dasani.png',
                'category_id' => 6, // Drinks
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Fanta',
                'price' => 0.99,
                'description' => 'Orange-flavored soda, 500ml bottle.',
                'image' => 'images/drink/fanta.png',
                'category_id' => 6, // Drinks
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'Pepsi Cola',
                'price' => 0.99,
                'description' => 'Classic cola, 500ml bottle.',
                'image' => 'images/drink/pepsi.png',
                'category_id' => 6, // Drinks
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
