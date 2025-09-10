<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        // List other architects for threads
        $architects = User::where('role', 'architect')->where('id', '!=', Auth::id())->get();
        return view('messages.index', compact('architects'));
    }

    public function show(User $user)
    {
        if ($user->role !== 'architect' || Auth::user()->role !== 'architect') {
            abort(403);
        }
        $messages = Message::where(function ($q) use ($user) {
            $q->where('sender_id', Auth::id())->where('receiver_id', $user->id);
        })->orWhere(function ($q) use ($user) {
            $q->where('sender_id', $user->id)->where('receiver_id', Auth::id());
        })->orderBy('created_at')->get();

        // Mark as read
        $messages->where('receiver_id', Auth::id())->whereNull('read_at')->each(fn($m) => $m->update(['read_at' => now()]));

        return view('messages.show', compact('messages', 'user'));
    }

    public function store(Request $request, User $user)
    {
        $request->validate(['body' => 'required|string']);
        if ($user->role !== 'architect' || Auth::user()->role !== 'architect') {
            abort(403);
        }
        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'body' => $request->body,
        ]);
        return redirect()->route('architect.messages.show', $user);
    }
}