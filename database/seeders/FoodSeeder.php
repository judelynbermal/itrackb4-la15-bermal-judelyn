<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Database\Seeder;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        $burger = Category::create(['name' => 'Burger']);
        $breakfast = Category::create(['name' => 'Breakfast']);
        $pasta = Category::create(['name' => 'Pasta']);
        $seafood = Category::create(['name' => 'Seafood']);
        $noodles = Category::create(['name' => 'Noodles']);

        $foods = [
            ['name' => 'Chicken Burger', 'restaurant' => 'Jollibee', 'price' => 149, 'category_id' => $burger->id, 'is_available' => true],
            ['name' => 'Cheeseburger', 'restaurant' => 'McDonalds', 'price' => 120, 'category_id' => $burger->id, 'is_available' => true],
            ['name' => 'Classic Burger', 'restaurant' => 'Burger King', 'price' => 135, 'category_id' => $burger->id, 'is_available' => false],
            ['name' => 'Bacon Burger', 'restaurant' => 'Wendys', 'price' => 175, 'category_id' => $burger->id, 'is_available' => true],

            ['name' => 'Beef Tapa', 'restaurant' => 'Tapsi ni Vivian', 'price' => 189, 'category_id' => $breakfast->id, 'is_available' => true],
            ['name' => 'Pancakes', 'restaurant' => 'McDonalds', 'price' => 99, 'category_id' => $breakfast->id, 'is_available' => false],
            ['name' => 'Longganisa', 'restaurant' => 'Jollibee', 'price' => 125, 'category_id' => $breakfast->id, 'is_available' => true],
            ['name' => 'Tocino Meal', 'restaurant' => 'Goldilocks', 'price' => 145, 'category_id' => $breakfast->id, 'is_available' => true],

            ['name' => 'Spaghetti', 'restaurant' => 'Jollibee', 'price' => 99, 'category_id' => $pasta->id, 'is_available' => true],
            ['name' => 'Carbonara', 'restaurant' => 'Greenwich', 'price' => 165, 'category_id' => $pasta->id, 'is_available' => true],
            ['name' => 'Baked Macaroni', 'restaurant' => 'Shakeys', 'price' => 180, 'category_id' => $pasta->id, 'is_available' => false],
            ['name' => 'Lasagna', 'restaurant' => 'Pizza Hut', 'price' => 195, 'category_id' => $pasta->id, 'is_available' => true],

            ['name' => 'Fish Fillet', 'restaurant' => 'McDonalds', 'price' => 179, 'category_id' => $seafood->id, 'is_available' => true],
            ['name' => 'Shrimp Tempura', 'restaurant' => 'Tokyo Tokyo', 'price' => 210, 'category_id' => $seafood->id, 'is_available' => false],
            ['name' => 'Grilled Bangus', 'restaurant' => 'Seafood Island', 'price' => 220, 'category_id' => $seafood->id, 'is_available' => true],
            ['name' => 'Calamares', 'restaurant' => 'Dampa', 'price' => 190, 'category_id' => $seafood->id, 'is_available' => true],

            ['name' => 'Pancit Canton', 'restaurant' => 'Lucky Me', 'price' => 25, 'category_id' => $noodles->id, 'is_available' => true],
            ['name' => 'Ramen', 'restaurant' => 'Ramen Nagi', 'price' => 250, 'category_id' => $noodles->id, 'is_available' => true],
            ['name' => 'Sotanghon', 'restaurant' => 'Goldilocks', 'price' => 130, 'category_id' => $noodles->id, 'is_available' => false],
            ['name' => 'Beef Noodles', 'restaurant' => 'Chowking', 'price' => 155, 'category_id' => $noodles->id, 'is_available' => true],
        ];

        foreach ($foods as $food) {
            Food::create($food);
        }
    }
}
