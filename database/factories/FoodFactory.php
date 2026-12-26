<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FoodFactory extends Factory
{
    public function definition()
    {
        $bahan     = ['Ayam', 'Sapi', 'Ikan', 'Tahu', 'Tempe', 'Sayur', 'Udang', 'Telur'];
        $caraMasak = ['Goreng', 'Bakar', 'Kuah', 'Kukus', 'Tumis'];

        return [
            'name'        => $this->faker->randomElement($bahan) . ' ' .
                             $this->faker->randomElement($caraMasak) . ' ' .
                             $this->faker->numberBetween(1, 99),
            'category'    => $this->faker->randomElement(['Makanan', 'Minuman', 'Snack', 'Dessert']),
            'price'       => $this->faker->numberBetween(10, 150) * 500,
            'stock'       => $this->faker->boolean(20) ? 0 : $this->faker->numberBetween(1, 100),
            'description' => $this->faker->sentence(12),
        ];
    }
}