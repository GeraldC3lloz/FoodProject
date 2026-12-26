<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('foods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('category', 50);
            $table->integer('price');
            $table->integer('stock')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('category');
        });
    }

    public function down()
    {
        Schema::dropIfExists('foods');
    }
};