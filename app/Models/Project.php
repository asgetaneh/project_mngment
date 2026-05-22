<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Models\Phase;
use App\Models\Task;
use App\Models\Team;
use App\Models\Office;
use App\Models\User;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_code',
        'name',
        'client_name',
        'project_type',
        'budget',
        'start_date',
        'end_date',
        'priority',
        'status',
        'office_id',
        'created_by',
        'director_id',
        // removed team_id because now projects can have many teams
    ];

    /**
     * Project has many phases.
     */
    public function phases()
    {
        return $this->hasMany(Phase::class);
    }

    /**
     * Direct tasks relation (if you keep tasks on project).
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Many-to-Many: one project can have multiple teams.
     * Pivot table: project_team
     */
    public function teams()
    {
        return $this->belongsToMany(Team::class, 'project_team')->withTimestamps();
    }

    /**
     * Alias for backward compatibility.
     * Some parts of the app may eager-load 'team' (singular).
     * Keep this so Project::with('team') works without changing callers.
     */
    public function team()
    {
        return $this->belongsToMany(Team::class, 'project_team')->withTimestamps();
    }

    /**
     * Project belongs to an office.
     */
    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    /**
     * Project director (user).
     */
    public function director()
    {
        return $this->belongsTo(User::class, 'director_id');
    }

    /**
     * Project creator (user).
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope to treat closure/closed as completed.
     *
     * Usage: Project::completedLike()->get();
     */
    public function scopeCompletedLike($query)
    {
        $variants = ['completed', 'complete', 'closure', 'closed'];
        $lowered = array_map('strtolower', $variants);

        // Compare normalized status (lowercase, trimmed)
        return $query->whereIn(DB::raw('LOWER(TRIM(status))'), $lowered);
    }

    /**
     * Normalized status attribute for views and exports.
     * Use $project->normalized_status to get 'completed' when status is closure/closed.
     */
    public function getNormalizedStatusAttribute()
    {
        $s = strtolower(trim((string) $this->status));
        if (in_array($s, ['completed', 'complete', 'closure', 'closed'], true)) {
            return 'completed';
        }

        if (in_array($s, ['inprogress', 'in-progress', 'in progress', 'execution', 'running'], true)) {
            return 'inprogress';
        }

        if (in_array($s, ['cancelled', 'canceled'], true)) {
            return 'cancelled';
        }

        return $s === '' ? 'other' : $s;
    }
}
