<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LearningDetail extends Model
{
    use HasFactory;

    // table_name = t_learning_detail

    protected $table = 't_learning_detail';

    // attribute learning_id, title, description

    protected $fillable = [
        'learning_id',
        'title',
        'description',
    ];

    // relationship with learning
    public function learning()
    {
        return $this->belongsTo(Learning::class, 'learning_id');
    }
    
}
