<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id',
        'user_id',
        'role',
    ];

    /**
     * The team this membership belongs to
     */
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * The user who is the member
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
