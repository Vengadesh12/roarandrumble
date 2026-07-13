<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Support\Carbon;
use RuntimeException;

class AttendanceService
{
    /**
     * Record a check-in for the given user on the given day.
     *
     * @throws RuntimeException when the user has already checked in for the day.
     */
    public function checkIn(User $user, ?Carbon $now = null): Attendance
    {
        $now ??= Carbon::now();

        $attendance = $this->todayAttendance($user, $now);

        if ($attendance && $attendance->check_in) {
            throw new RuntimeException('You have already checked in today.');
        }

        $attendance ??= new Attendance([
            'user_id' => $user->id,
            'work_date' => $now->toDateString(),
        ]);

        $attendance->user_id = $user->id;
        $attendance->work_date = $now->toDateString();
        $attendance->check_in = $now;
        $attendance->check_out = null;
        $attendance->worked_hours = 0;
        $attendance->save();

        return $attendance;
    }

    /**
     * Record a check-out for the given user and auto-calculate worked hours.
     *
     * @throws RuntimeException when there is no open check-in to close.
     */
    public function checkOut(User $user, ?Carbon $now = null): Attendance
    {
        $now ??= Carbon::now();

        $attendance = $this->todayAttendance($user, $now);

        if (! $attendance || ! $attendance->check_in) {
            throw new RuntimeException('You need to check in before checking out.');
        }

        if ($attendance->check_out) {
            throw new RuntimeException('You have already checked out today.');
        }

        $attendance->check_out = $now;
        $attendance->worked_hours = $attendance->calculateWorkedHours();
        $attendance->save();

        return $attendance;
    }

    public function todayAttendance(User $user, ?Carbon $now = null): ?Attendance
    {
        $now ??= Carbon::now();

        return Attendance::where('user_id', $user->id)
            ->whereDate('work_date', $now->toDateString())
            ->first();
    }
}
