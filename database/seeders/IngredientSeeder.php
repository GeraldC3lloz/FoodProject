<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public function run()
    {
        $bahan = ['Ayam', 'Sapi', 'Ikan', 'Tahu', 'Tempe', 'Beras', 'Telur', 'Cabai', 'Bawang', 'Gula'];

        foreach ($bahan as $nama) {
            Ingredient::create(['name' => $nama, 'unit' => 'gram']);
        }
    }
}