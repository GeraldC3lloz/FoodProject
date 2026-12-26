<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class FoodSeeder extends Seeder
{
    public function run()
    {
        $ingredientIds = Ingredient::pluck('id');

        Food::factory()->count(100)->create()->each(function ($food) use ($ingredientIds) {
            // Setiap menu memakai 2-5 bahan, dengan jumlah 50-300 gram
            $pilih = $ingredientIds->random(rand(2, 5))
                ->mapWithKeys(function ($id) {
                    return [$id => ['quantity' => rand(50, 300)]];
                });

            $food->ingredients()->attach($pilih->all());
        });
    }
}