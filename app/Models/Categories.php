<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;

    // table_name = m_categories

    protected $table = 'm_categories';

    // attribute category_name, description
    protected $fillable = [
        'category_name',
        'description',
    ];
}
