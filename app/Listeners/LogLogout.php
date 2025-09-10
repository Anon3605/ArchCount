<?php

namespace App\Listeners;

use App\Models\AttendanceLog;
use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogLogout
{
    public function handle(Logout $event)
    {
        if ($event->user && $event->user->role === 'architect') {
            AttendanceLog::where('user_id', $event->user->id)
                ->whereNull('logout_at')
                ->update(['logout_at' => now()]);
        }
    }
}