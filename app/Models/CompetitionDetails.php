<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetitionDetails extends Model
{
    use HasFactory;
    
    protected $table = 't_competition_details';

    protected $fillable = [
        'competition_id',
        'title',
        'description',
        'points',
        'flag',
        'is_hidden',
        'file_url',
        'order'
    ];
}
