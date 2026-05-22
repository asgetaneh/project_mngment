<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
         if (!\Schema::hasTable('project_team')) {
        $teams = \App\Models\Team::orderBy('name')->paginate(5);
    } else {
        $teams = \App\Models\Team::withCount('projects')->orderBy('name')->paginate(5);
    }

    return view('teams.index', compact('teams'));
    }

    public function create()
    {
          return view('teams.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'leader_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
        ]);

        $data['slug'] = \Str::slug($data['name']);
        Team::create($data);

        return redirect()->route('teams.index')->with('success', 'Team created.');
    }

    public function show(Team $team)
    {
        $team->load(['leader', 'projects', 'members']);
        return view('teams.show', compact('team'));
    }

    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'leader_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
        ]);

        $data['slug'] = \Str::slug($data['name']);
        $team->update($data);

        return redirect()->route('teams.show', $team)->with('success', 'Team updated.');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return redirect()->route('teams.index')->with('success', 'Team deleted.');
    }
}
