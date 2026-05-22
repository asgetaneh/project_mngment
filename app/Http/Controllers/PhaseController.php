<?php

namespace App\Http\Controllers;

use App\Models\Phase;
use Illuminate\Http\Request;

class PhaseController extends Controller
{
    public function index()
    {
         $phases = Phase::orderBy('order')->get(); // or change ordering if 'order' column missing
    return view('phases', compact('phases')); 
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name'       => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'status'     => 'nullable|string',
            'order'      => 'nullable|integer',
        ]);

        Phase::create($data);

        return back()->with('success','Phase created.');
    }

    public function update(Request $request, Phase $phase)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name'       => 'required|string|max:255',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'status'     => 'nullable|string',
            'order'      => 'nullable|integer',
        ]);

        $phase->update($data);

        return back()->with('success','Phase updated.');
    }

    public function destroy(Phase $phase)
    {
        $phase->delete();
        return back()->with('success','Phase deleted.');
    }
}
