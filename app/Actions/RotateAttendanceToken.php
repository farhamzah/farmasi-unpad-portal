<?php

namespace App\Actions;

use App\Models\AttendanceSession;
use Illuminate\Support\Str;

class RotateAttendanceToken
{
    public function handle(AttendanceSession $session): AttendanceSession
    {
        $session->forceFill([
            'token' => Str::upper(Str::random(12)),
            'token_rotated_at' => now(),
            'token_expires_at' => now()->addMinutes(30),
        ])->save();

        return $session->refresh();
    }
}
