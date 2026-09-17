<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $table = 'table_products';
    protected $primaryKey = 'id';

    // Campos que se pueden llenar de una sola vez con create() o update().
    // Sin esta lista Eloquent bloquea la asignacion masiva y lanza MassAssignmentException.
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'url',
        'rating',
        'category_id',
    ];

    // Cada producto pertenece a una categoria.
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
