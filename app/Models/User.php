<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role',
        'bio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }

    // submissions relationship
    public function submissions()
    {
        return $this->hasMany(Submissions::class, 'user_id');
    }

    // user stats relationship
    public function userStats()
    {
        return $this->hasOne(UserStats::class, 'user_id');
    }

    // competition submissions relationship
    public function competitionSubmissions()
    {
        return $this->hasMany(CompetitionSubmissions::class, 'user_id');
    }

    // Check if user has solved a competition challenge
    public function hasSolved($competitionDetailId)
    {
        return $this->competitionSubmissions()
            ->where('competition_detail_id', $competitionDetailId)
            ->exists();
    }

    // Relationship to competitions created by this user
    public function createdCompetitions()
    {
        return $this->hasMany(Competitions::class, 'user_id');
    }

    public function hasCompetitionSubmission($competitionId)
{
    return $this->competitionSubmissions()
                ->where('competition_id', $competitionId)
                ->exists();
}


}