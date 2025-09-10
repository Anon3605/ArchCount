<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Services\ProjectSummaryService;  // We'll create this later
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('creator')->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $architects = \App\Models\User::where('role', 'architect')->get();
        return view('projects.create', compact('architects'));
    }

    public function store(StoreProjectRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = Auth::id();
        $project = Project::create($data);
        if ($request->architect_ids) {
            $project->architects()->attach($request->architect_ids);
        }
        return redirect()->route('manager.projects.index');
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);
        return view('projects.show', compact('project'));
    }

    public function summary(Project $project, ProjectSummaryService $service)
    {
        $this->authorize('view', $project);
        $summary = $service->summary($project);
        return view('projects.summary', compact('project', 'summary'));
    }

    // Add update (similar to store, with sync for architects), destroy
}