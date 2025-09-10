<?php

namespace App\Listeners;

use App\Models\AttendanceLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogSuccessfulLogin
{
    public function handle(Login $event): void
    {
        AttendanceLog::create([
            'user_id' => $event->user->id,
            'login_at' => now(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}