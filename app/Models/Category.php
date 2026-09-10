<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // La tabla no se llama 'categories', hay que decírselo a Eloquent.
    protected $table = 'table_categories';

    protected $fillable = ['name', 'description'];

    // Una categoría agrupa muchos productos.
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
