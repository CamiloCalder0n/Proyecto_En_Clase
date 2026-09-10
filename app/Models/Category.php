<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // La tabla no se llama 'categories', hay que decírselo a Eloquent.
    protected $table = 'table_categories';
    protected $primaryKey = 'id';

}
