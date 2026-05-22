<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Budget::with('project')->latest()->get();
        return view('budgets.index', compact('budgets'));
    }

    public function create()
    {
        $projects = \App\Models\Project::all();
        return view('budgets.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'total_budget' => 'required|numeric|min:0',
        ]);

        Budget::create($request->all());

        return redirect()->route('budgets.index')
                         ->with('success', 'Budget created successfully!');
    }
}