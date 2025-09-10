<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Models\AttendanceLog;
use App\Models\Announcement;
use App\Services\ProjectSummaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerController extends Controller
{
    protected $projectSummaryService;

    public function __construct(ProjectSummaryService $projectSummaryService)
    {
        $this->projectSummaryService = $projectSummaryService;
    }

    public function dashboard()
    {
        // Fetch projects managed by the authenticated manager
        $projects = Project::with('architects')
            ->where('manager_id', Auth::id())
            ->get();

        // Generate summaries for projects using ProjectSummaryService
        $summaries = $projects->mapWithKeys(function ($project) {
            return [$project->id => $this->projectSummaryService->summary($project)];
        })->all();

        // Fetch only active announcements created by the manager
        $announcements = Announcement::where('created_by', Auth::id())
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('end_at')
                      ->orWhere('end_at', '>=', now());
            })
            ->get();

        return view('manager.dashboard', compact('projects', 'summaries', 'announcements'));
    }

    public function createAnnouncement()
    {
        return view('manager.announcement.create');
    }

    public function storeAnnouncement(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date|after:start_at',
            'is_active' => 'boolean',
        ]);

        $validated['created_by'] = Auth::id();
        $validated['is_active'] = $validated['is_active'] ?? true;

        Announcement::create($validated);

        return redirect()->route('manager.dashboard')->with('success', 'Announcement created successfully!');
    }

    public function createProject()
    {
        $users = User::where('role', 'architect')->get();
        return view('manager.projects.create', compact('users'));
    }

    public function viewAttendance()
    {
        $attendance = AttendanceLog::whereHas('user', function ($query) {
            $query->where('role', 'architect');
        })->with('user')->paginate(20);
        return view('manager.attendance.index', compact('attendance'));
    }

    public function attendanceIndex()
    {
        $attendanceLogs = AttendanceLog::whereHas('user', function ($query) {
            $query->where('role', 'architect');
        })->with('user')->paginate(20);
        return view('manager.attendance.index', compact('attendanceLogs'));
    }

    public function storeProject(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'architect_ids' => 'required|array',
            'architect_ids.*' => 'exists:users,id,role,architect',
        ]);

        $project = Project::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'manager_id' => auth()->id(),
        ]);

        $project->architects()->attach($validated['architect_ids']);

        return redirect()->route('manager.dashboard')->with('success', 'Project created successfully.');
    }

    public function viewProjects()
    {
        $projects = Project::with(['architects', 'summaries'])
            ->where('manager_id', Auth::id())
            ->get();

        return view('manager.projects.index', compact('projects'));
    }
}