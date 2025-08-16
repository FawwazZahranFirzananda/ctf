<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Learning extends Model
{
    use HasFactory;

    // table_name = m_learning

    protected $table = 'm_learning';

    // attribute name, overview, file_url, is_active

    protected $fillable = [
        'name',
        'overview',
        'file_url',
        'is_active',
    ];

    // relationship with learning details
    public function learningDetails()
    {
        return $this->hasMany(LearningDetail::class, 'learning_id');
    }
}
