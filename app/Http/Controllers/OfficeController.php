<?php

namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    public function index()
    {
        $offices = Office::whereNull('parent_id')
            ->with('descendants')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('offices.index', compact('offices'));
    }

    public function create()
    {
        $parents = Office::orderBy('sort_order')->orderBy('name')->get();
        return view('offices.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'parent_id'   => 'nullable|exists:offices,id',
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active'   => 'sometimes|boolean',
            'sort_order'  => 'nullable|integer',
        ]);

        $data['is_active'] = $request->has('is_active') ? (bool) $request->is_active : true;
        Office::create($data);

        return redirect()->route('offices.index')->with('success', 'Office created.');
    }

    public function edit(Office $office)
    {
        $parents = Office::where('id', '!=', $office->id)->orderBy('sort_order')->orderBy('name')->get();
        return view('offices.edit', compact('office', 'parents'));
    }

    public function update(Request $request, Office $office)
    {
        $data = $request->validate([
            'parent_id'   => 'nullable|exists:offices,id|not_in:'.$office->id,
            'name'        => 'required|string|max:255',
            'code'        => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'is_active'   => 'sometimes|boolean',
            'sort_order'  => 'nullable|integer',
        ]);

        if (!empty($data['parent_id'])) {
            $newParent = Office::find($data['parent_id']);
            if ($this->isDescendant($office, $newParent)) {
                return redirect()->back()->withErrors(['parent_id' => 'Invalid parent: cannot assign a descendant as parent.'])->withInput();
            }
        }

        $data['is_active'] = $request->has('is_active') ? (bool) $request->is_active : true;
        $office->update($data);

        return redirect()->route('offices.index')->with('success', 'Office updated.');
    }

    public function destroy(Office $office)
    {
        if ($office->children()->count() > 0) {
            return redirect()->route('offices.index')->with('error', 'Cannot delete an office that has child offices.');
        }

        $office->delete();
        return redirect()->route('offices.index')->with('success', 'Office deleted.');
    }

    protected function isDescendant(Office $office, ?Office $candidate): bool
    {
        if (!$candidate) {
            return false;
        }

        $current = $candidate;
        while ($current) {
            if ($current->id === $office->id) {
                return true;
            }
            $current = $current->parent;
        }

        return false;
    }
}
