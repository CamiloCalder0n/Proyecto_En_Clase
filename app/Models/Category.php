<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    // La tabla no se llama 'categories', hay que decírselo a Eloquent.
    use HasFactory;
    protected $table = 'table_categories';
    protected $primaryKey = 'id';

    protected $fillable = [
        'name',
        'description',
    ];

    // El lado opuesto de Product::category(): una categoria tiene muchos productos.
    public function products()
    {
        return $this->hasMany(Product::class);
    }

}
