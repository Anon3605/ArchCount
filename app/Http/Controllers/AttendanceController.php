<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AttendanceLog;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $architects = User::where('role', 'architect')->get();
        $logs = AttendanceLog::with('user')
            ->when($request->architect_id, fn($q) => $q->where('user_id', $request->architect_id))
            ->when($request->start_date, fn($q) => $q->whereDate('login_at', '>=', $request->start_date))
            ->when($request->end_date, fn($q) => $q->whereDate('login_at', '<=', $request->end_date))
            ->paginate(20);

        return view('manager.attendance.index', compact('logs', 'architects'));
    }
}