<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $table = 'table_cart_items';

    protected $fillable = ['quantity', 'user_id', 'product_id'];

    // Cada línea del carrito pertenece a un usuario.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Y apunta a un producto.
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
