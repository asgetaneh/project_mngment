<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Phase extends Model
{
    protected $fillable = [
        'project_id',
        'name',
        'description',
        'start_date',
        'end_date',
        'status',
        'order',
        'progress',
        'owner_id'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    // Each phase belongs to a project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    // ✅ Add this: each phase has many tasks
    public function tasks()
    {
        return $this->hasMany(Task::class, 'phase_id');
    }
}
