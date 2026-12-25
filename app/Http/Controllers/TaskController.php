<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Project $project)
    {
        $project = auth()->user()->projects()->findOrFail($project->id);

        $tasks = $project->tasks()->latest()->get();

        return view('tasks.index', compact('project', 'tasks'));
    }

    public function store(Request $request, Project $project)
    {
        $project = auth()->user()->projects()->findOrFail($project->id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        $project->tasks()->create($validated);

        return back()->with('success', 'Görev oluşturuldu.');
    }

    public function update(Request $request, Project $project, Task $task)
    {
        $project = auth()->user()->projects()->findOrFail($project->id);
        $task = $project->tasks()->findOrFail($task->id);

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $task->update($validated);

        return back()->with('success', 'Görev durumu güncellendi.');
    }

    public function destroy(Project $project, Task $task)
    {
        $project = auth()->user()->projects()->findOrFail($project->id);
        $task = $project->tasks()->findOrFail($task->id);

        $task->delete();

        return back()->with('success', 'Görev silindi.');
    }
}