<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = ['name', 'unit'];

    public function foods()
    {
        return $this->belongsToMany(Food::class)->withPivot('quantity')->withTimestamps();
    }
}