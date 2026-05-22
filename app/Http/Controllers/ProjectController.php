<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Office;
use App\Models\User;
use App\Models\Team;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // List projects
    public function index(Request $request)
    {
        $query = Project::query();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->sort) {
            $query->orderBy($request->sort, 'asc');
        }

        $projects = $query->paginate(10);

        return view('projects.index', compact('projects'));
    }

    // Show create form
    public function create()
    {
        $offices   = Office::all();
        $directors = User::where('role', 'director')->get();
        $teams     = Team::all();

        return view('projects.create', compact('offices', 'directors', 'teams'));
    }

    // Store new project
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'project_code' => 'required|string|max:50|unique:projects',
            'client_name'  => 'required|string|max:255',
            'project_type' => 'required|string',
            'budget'       => 'required|numeric|min:0',
            'priority'     => 'required|string',
            'status'       => 'required|string',
            'start_date'   => 'required|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'office_id'    => 'required|exists:offices,id',
            'director_id'  => 'required|exists:users,id',
            'teams'        => 'required|array',
            'teams.*'      => 'exists:teams,id',
        ]);

        // Automatically set creator to logged-in user
        $validated['created_by'] = auth()->id();

        $project = Project::create($validated);

        // Attach multiple teams
        $project->teams()->attach($validated['teams']);

        return redirect()->route('projects.index')
                         ->with('success', 'Project created successfully!');
    }

    // Show details
    public function show(Project $project)
    {
        $project->load('phases', 'tasks', 'teams', 'office', 'director');
        return view('projects.show', compact('project'));
    }

    // Show edit form
    public function edit(Project $project)
    {
        $offices   = Office::all();
        $directors = User::where('role', 'director')->get();
        $teams     = Team::all();

        $project->load('teams');

        return view('projects.edit', compact('project', 'offices', 'directors', 'teams'));
    }

    // Update project
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'project_code' => 'required|string|max:50|unique:projects,project_code,' . $project->id,
            'client_name'  => 'required|string|max:255',
            'project_type' => 'required|string',
            'budget'       => 'required|numeric|min:0',
            'priority'     => 'required|string',
            'status'       => 'required|string',
            'start_date'   => 'required|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'office_id'    => 'required|exists:offices,id',
            'director_id'  => 'required|exists:users,id',
            'teams'        => 'required|array',
            'teams.*'      => 'exists:teams,id',
        ]);

        // Preserve original creator
        $validated['created_by'] = $project->created_by ?? auth()->id();

        $project->update($validated);

        // Sync multiple teams
        $project->teams()->sync($validated['teams']);

        return redirect()->route('projects.index')
                         ->with('success', 'Project updated successfully!');
    }

    // Delete project
    public function destroy(Project $project)
    {
        $project->teams()->detach();
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully!');
    }
}
