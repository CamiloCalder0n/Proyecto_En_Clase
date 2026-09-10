<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'table_products';

    protected $fillable = ['name', 'description', 'price', 'stock', 'url', 'rating', 'category_id'];

    // Cada producto pertenece a una categoría.
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Un producto puede estar en muchos carritos.
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
