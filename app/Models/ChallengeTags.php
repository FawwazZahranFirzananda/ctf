<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChallengeTags extends Model
{
    use HasFactory;

    // table_name = t_challenge_tags
    protected $table = 't_challenge_tags';

    // attribute challenge_id, tags_id

    protected $fillable = [
        'challenge_id',
        'tags_id',
    ];

    // relationship with challenges
    public function challenges()
    {
        return $this->belongsTo(Challenges::class, 'challenge_id');
    }

    // relationship with tags
    public function tags()
    {
        return $this->belongsTo(Tags::class, 'tags_id');
    }
    

}
