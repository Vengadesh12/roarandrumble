<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use RuntimeException;
use Tests\TestCase;

class AttendanceServiceTest extends TestCase
{
    use RefreshDatabase;

    private function service(): AttendanceService
    {
        return new AttendanceService;
    }

    private function employee(): User
    {
        return User::create([
            'name' => 'Emp One',
            'email' => 'emp1@test.com',
            'password' => 'secret',
            'role' => User::ROLE_EMPLOYEE,
            'status' => 'active',
        ]);
    }

    public function test_check_in_creates_open_attendance(): void
    {
        $user = $this->employee();

        $attendance = $this->service()->checkIn($user, Carbon::parse('2026-01-01 09:00:00'));

        $this->assertNotNull($attendance->check_in);
        $this->assertNull($attendance->check_out);
        $this->assertTrue(
            Attendance::where('user_id', $user->id)->whereDate('work_date', '2026-01-01')->exists()
        );
    }

    public function test_double_check_in_is_rejected(): void
    {
        $user = $this->employee();
        $service = $this->service();
        $service->checkIn($user, Carbon::parse('2026-01-01 09:00:00'));

        $this->expectException(RuntimeException::class);
        $service->checkIn($user, Carbon::parse('2026-01-01 10:00:00'));
    }

    public function test_check_out_records_worked_hours(): void
    {
        $user = $this->employee();
        $service = $this->service();
        $service->checkIn($user, Carbon::parse('2026-01-01 09:00:00'));

        $attendance = $service->checkOut($user, Carbon::parse('2026-01-01 17:00:00'));

        $this->assertSame('8.00', (string) $attendance->worked_hours);
    }

    public function test_check_out_without_check_in_is_rejected(): void
    {
        $this->expectException(RuntimeException::class);

        $this->service()->checkOut($this->employee(), Carbon::parse('2026-01-01 17:00:00'));
    }
}
