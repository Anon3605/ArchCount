<?php

namespace App\Listeners;

use App\Models\AttendanceLog;
use Illuminate\Auth\Events\Logout;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogSuccessfulLogout
{
    public function handle(Logout $event): void
    {
        $log = AttendanceLog::where('user_id', $event->user->id)
            ->whereNull('logout_at')
            ->latest('login_at')
            ->first();

        if ($log) {
            $log->update(['logout_at' => now()]);
        }
    }
}