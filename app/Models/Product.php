<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'category_id',
        'tagline',
        'description',
        'image',
        'price',
    ];

    // Relasi kebalikan: 1 produk MILIK 1 kategori (lewat kolom category_id)
    public function category(){
        return $this->belongsTo(Category::class);
    }
}
