<?php

namespace App\Http\Controllers;

use App\Models\Requirement;
use Illuminate\Http\Request;

class RequirementController extends Controller
{
    public function index()
    {
        $requirements = Requirement::with('project')->latest()->get();
        return view('requirements.index', compact('requirements'));
    }

    public function create()
    {
        $projects = \App\Models\Project::all();
        return view('requirements.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:Low,Medium,High,Critical',
        ]);

        Requirement::create($request->all());

        return redirect()->route('requirements.index')
                         ->with('success', 'Requirement created successfully!');
    }
}