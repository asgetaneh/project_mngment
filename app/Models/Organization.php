<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'leader_id',
    ];

    // Relationships
    public function leader()
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}