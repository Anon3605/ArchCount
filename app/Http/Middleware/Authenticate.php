<?php

namespace App\Http\Middleware;

use App\Models\AttendanceLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogAttendance
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'architect') {
            $log = AttendanceLog::firstOrCreate(
                ['user_id' => Auth::id(), 'logout_at' => null],
                ['ip' => $request->ip(), 'user_agent' => $request->userAgent()]
            );

            if (!$log->login_at) {
                $log->update(['login_at' => now()]);
            }
        }

        $response = $next($request);

        if (Auth::check() && Auth::user()->role === 'architect' && session()->has('logged_out')) {
            AttendanceLog::where('user_id', Auth::id())->whereNull('logout_at')->update(['logout_at' => now()]);
            session()->forget('logged_out');
        }

        return $response;
    }
}