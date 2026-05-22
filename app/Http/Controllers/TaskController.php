<?php
namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Show all tasks for a project
    public function index(Project $project)
    {
        $tasks = $project->tasks()->with('assignee')->get();
        return view('tasks.index', compact('project','tasks'));
    }

    // Show create form
    public function create(Project $project)
    {
        $users = User::all(); // for assignee dropdown
        return view('tasks.create', compact('project','users'));
    }

    // Store new task
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:Low,Medium,High',
            'due_date'    => 'nullable|date',
            'assignee_id' => 'nullable|exists:users,id',
            'status'      => 'required|in:To Do,In Progress,Completed',
        ]);

        $project->tasks()->create($request->only(
            'title','description','priority','due_date','assignee_id','status'
        ));

        return redirect()->route('projects.tasks.index', $project->id)
                         ->with('success','Task created successfully!');
    }

    // Show edit form
    public function edit(Project $project, Task $task)
    {
        $users = User::all();
        return view('tasks.edit', compact('project','task','users'));
    }

    // Update existing task
    public function update(Request $request, Project $project, Task $task)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority'    => 'required|in:Low,Medium,High',
            'due_date'    => 'nullable|date',
            'assignee_id' => 'nullable|exists:users,id',
            'status'      => 'required|in:To Do,In Progress,Completed',
        ]);

        $task->update($request->only(
            'title','description','priority','due_date','assignee_id','status'
        ));

        return redirect()->route('projects.tasks.index', $project->id)
                         ->with('success','Task updated successfully!');
    }

    // Delete task
    public function destroy(Project $project, Task $task)
    {
        $task->delete();

        return redirect()->route('projects.tasks.index', $project->id)
                         ->with('success','Task deleted successfully!');
    }
}
