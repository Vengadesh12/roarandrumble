<?php

namespace Tests\Unit;

use App\Models\Attendance;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AttendanceHoursTest extends TestCase
{
    public function test_worked_hours_are_calculated_between_check_in_and_check_out(): void
    {
        $attendance = new Attendance([
            'check_in' => Carbon::parse('2026-01-01 09:00:00'),
            'check_out' => Carbon::parse('2026-01-01 17:30:00'),
        ]);

        $this->assertSame(8.5, $attendance->calculateWorkedHours());
    }

    public function test_worked_hours_are_zero_when_check_out_missing(): void
    {
        $attendance = new Attendance([
            'check_in' => Carbon::parse('2026-01-01 09:00:00'),
        ]);

        $this->assertSame(0.0, $attendance->calculateWorkedHours());
    }

    public function test_worked_hours_are_zero_when_check_out_before_check_in(): void
    {
        $attendance = new Attendance([
            'check_in' => Carbon::parse('2026-01-01 17:00:00'),
            'check_out' => Carbon::parse('2026-01-01 09:00:00'),
        ]);

        $this->assertSame(0.0, $attendance->calculateWorkedHours());
    }

    public function test_is_checked_in_reflects_open_session(): void
    {
        $open = new Attendance([
            'check_in' => Carbon::parse('2026-01-01 09:00:00'),
        ]);
        $closed = new Attendance([
            'check_in' => Carbon::parse('2026-01-01 09:00:00'),
            'check_out' => Carbon::parse('2026-01-01 17:00:00'),
        ]);

        $this->assertTrue($open->isCheckedIn());
        $this->assertFalse($closed->isCheckedIn());
    }
}
