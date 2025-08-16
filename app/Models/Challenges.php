<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Challenges extends Model
{
    use HasFactory;

    // table_name = m_challenges

    protected $table = 'm_challenges';

    // attribute category_id, user_id, title, description, points, flag, is_hidden, difficulty
    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'description',
        'points',
        'flag',
        'is_hidden',
        'difficulty',
        'solved_count',
        'failed_count',
        'file_url'
    ];

    // relationship with user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // relationship with categories
    public function category()
    {
        return $this->belongsTo(Categories::class);
    }



    public function submissions()
    {
        return $this->hasMany(Submissions::class, 'challenge_id');
    }
    
}
