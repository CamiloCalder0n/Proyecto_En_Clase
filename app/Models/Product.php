<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $table = 'table_products';
    protected $primaryKey = 'id';

    // Cada producto pertenece a una categoria.
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
