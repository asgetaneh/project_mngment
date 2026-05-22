<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'leader_id',
        'description',
    ];

    /**
     * Leader (user)
     */
    public function leader()
    {
        return $this->belongsTo(\App\Models\User::class, 'leader_id');
    }

    /**
     * Projects assigned to this team (many-to-many)
     */
    public function projects()
    {
        return $this->belongsToMany(\App\Models\Project::class, 'project_team');
    }
}
