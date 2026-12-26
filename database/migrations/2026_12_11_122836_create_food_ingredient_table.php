<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('food_ingredient', function (Blueprint $table) {
            $table->id();
            // constrained('foods'): 'food' kata tak terhitung, jadi tabel tujuan ditulis manual
$table->foreignId('food_id')->constrained('foods')->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity')->default(0);
            $table->timestamps();

            $table->unique(['food_id', 'ingredient_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('food_ingredient');
    }
};