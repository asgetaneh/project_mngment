<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Requirement extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'priority',
        'status',
        'project_id',
    ];

    // Relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}