<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEntryRequest;
use App\Http\Requests\UpdateEntryRequest;
use App\Models\Entry;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EntryController extends Controller
{
    public function index(Request $request)
    {
        $entries = Entry::where('architect_id', Auth::id())
            ->when($request->project_id, fn($q) => $q->where('project_id', $request->project_id))
            ->paginate(20);
        return view('entries.index', compact('entries'));
    }

    public function create()
    {
        // Ensure user is authenticated (middleware should handle this)
        if (!Auth::check()) {
            return redirect()->route('architect.login')->with('error', 'Please log in to create an entry.');
        }

        $projects = Auth::user()->projects()->get(); // Fetch assigned projects
        return view('entries.create', compact('projects'));
    }

    public function store(StoreEntryRequest $request)
    {
        $data = $request->validated();
        $data['architect_id'] = Auth::id();
        Entry::create($data);
        return redirect()->route('architect.entries.index');
    }

    public function edit(Entry $entry)
    {
        $this->authorize('update', $entry);
        $projects = Auth::user()->projects;
        return view('entries.edit', compact('entry', 'projects'));
    }

    public function update(UpdateEntryRequest $request, Entry $entry)
    {
        $this->authorize('update', $entry);
        $entry->update($request->validated());
        return redirect()->route('architect.entries.index');
    }

    public function destroy(Entry $entry)
    {
        $this->authorize('delete', $entry);
        $entry->delete();
        return redirect()->route('architect.entries.index');
    }
}