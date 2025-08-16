<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserStats extends Model
{
    use HasFactory;

    // table_name = t_user_stats

    protected $table = 't_user_stats';

    // user_id, score, rank, challenges_solved

    protected $fillable = [
        'user_id',
        'score',
        'rank',
        'challenges_solved',
    ];

    // relationship with users
    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
