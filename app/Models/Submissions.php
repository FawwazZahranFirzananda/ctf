<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submissions extends Model
{
    use HasFactory;

    // table_name = t_submissions

    protected $table = 't_submissions';

    protected $fillable = [
        'challenge_id',
        'user_id',
        'flag',
        'submitted_at',
        'is_correct',
    ];

    // relationship with challenges
    public function challenges()
    {
        return $this->belongsTo(Challenges::class, 'challenge_id');
    }

    // relationship with users
    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
}
