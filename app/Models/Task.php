<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'phase_id',      // ✅ make sure your tasks table has this column
        'title',
        'description',
        'priority',
        'due_date',
        'assignee_id',
        'status',
    ];

    // Each task belongs to a project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // ✅ Each task belongs to a phase
    public function phase()
    {
        return $this->belongsTo(Phase::class, 'phase_id');
    }

    // Each task may be assigned to a user
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }
}
