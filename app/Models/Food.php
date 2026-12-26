<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Food extends Model
{
    // Tabel ditulis eksplisit: 'food' dianggap kata tak terhitung oleh
    // inflector Laravel, sehingga tanpa baris ini Eloquent mencari tabel "food".
    protected $table = 'foods';

    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'category',
        'price',
        'stock',
        'description',
    ];

    protected $casts = [
        'price' => 'integer',
        'stock' => 'integer',
    ];

    // Satu menu memakai banyak bahan (many to many lewat tabel pivot)
    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class)->withPivot('quantity')->withTimestamps();
    }
}