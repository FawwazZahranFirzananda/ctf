<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetitionSubmissions extends Model
{
    use HasFactory;

    protected $table = 't_competition_submissions';

    protected $fillable = [
        'competition_id',
        'competition_detail_id',
        'user_id',
        'flag',
        'submitted_at',
        'is_correct',
    ];

    // Cast attributes ke tipe data yang tepat
    protected $casts = [
        'submitted_at' => 'datetime',
        'is_correct' => 'integer',
    ];

    // Set timestamps otomatis Laravel
    public $timestamps = true;

    // relationship with competitions
    public function competition()
    {
        return $this->belongsTo(Competitions::class, 'competition_id');
    }

    // relationship with competition details
    public function competitionDetail()
    {
        return $this->belongsTo(CompetitionDetails::class, 'competition_detail_id');
    }

    // relationship with users
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}