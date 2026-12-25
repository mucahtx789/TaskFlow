<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = $request->user()
            ->projects()
            ->latest()
            ->get();

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $request->user()->projects()->create($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proje başarıyla oluşturuldu.');
    }

    public function edit(Request $request, Project $project)
    {
        $project = $request->user()
            ->projects()
            ->findOrFail($project->id);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $project = $request->user()
            ->projects()
            ->findOrFail($project->id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project->update($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proje güncellendi.');
    }

    public function destroy(Request $request, Project $project)
    {
        $project = $request->user()
            ->projects()
            ->findOrFail($project->id);

        $project->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Proje silindi.');
    }
}