<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Announcement;
use App\Models\Message;
use App\Models\User;
use App\Services\ProjectSummaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected $projectSummaryService;

    public function __construct(ProjectSummaryService $projectSummaryService)
    {
        $this->projectSummaryService = $projectSummaryService;
    }

    public function index()
    {
        return view('admin.dashboard');
    }

    public function manager()
    {
        $projects = Project::where('manager_id', Auth::id())->get();
        $summaries = $projects->mapWithKeys(fn($project) => [$project->id => $this->projectSummaryService->summary($project)])->all();
        $announcements = Announcement::with('creator')->active()->get();
        return view('manager.dashboard', compact('projects', 'summaries', 'announcements'));
    }

    public function architect()
    {
        $user = auth()->user();
        $projects = $user->projects()->with('manager')->get();
        $summaries = $projects->mapWithKeys(fn($project) => [$project->id => $this->projectSummaryService->summary($project)])->all();
        $announcements = Announcement::with('creator')->active()->get();
        $architects = User::where('role', 'architect')->where('id', '!=', $user->id)->get();
        
        // Handle chat_with parameter
        $selectedArchitect = null;
        $messages = collect();
        if ($chatWith = request()->query('chat_with')) {
            $selectedArchitect = User::where('role', 'architect')->where('id', $chatWith)->first();
            if ($selectedArchitect) {
                $messages = Message::where(function ($q) use ($selectedArchitect) {
                    $q->where('sender_id', Auth::id())->where('receiver_id', $selectedArchitect->id);
                })->orWhere(function ($q) use ($selectedArchitect) {
                    $q->where('sender_id', $selectedArchitect->id)->where('receiver_id', Auth::id());
                })->orderBy('created_at')->get();
                // Mark messages as read
                $messages->where('receiver_id', Auth::id())->whereNull('read_at')->each(fn($m) => $m->update(['read_at' => now()]));
            }
        }

        return view('architect.dashboard', compact('projects', 'summaries', 'announcements', 'architects', 'selectedArchitect', 'messages'));
    }
}