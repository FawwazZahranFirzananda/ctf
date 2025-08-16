<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    // table_name = m_announcements
    protected $table = 'm_announcement';

    // attribute user_id, title, content, is_pinned

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'is_pinned',
    ];

    // relationship with user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
