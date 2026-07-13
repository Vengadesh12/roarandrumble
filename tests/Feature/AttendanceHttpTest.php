<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceHttpTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role).' User',
            'email' => $role.'@test.com',
            'password' => 'secret',
            'role' => $role,
            'status' => 'active',
        ]);
    }

    public function test_employee_can_check_in_and_check_out_via_ajax(): void
    {
        $user = $this->makeUser(User::ROLE_EMPLOYEE);

        $this->actingAs($user)
            ->postJson(route('attendance.check-in'))
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertTrue(
            Attendance::where('user_id', $user->id)->whereDate('work_date', now()->toDateString())->exists()
        );

        $this->actingAs($user)
            ->postJson(route('attendance.check-out'))
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_double_check_in_returns_422(): void
    {
        $user = $this->makeUser(User::ROLE_EMPLOYEE);

        $this->actingAs($user)->postJson(route('attendance.check-in'))->assertOk();
        $this->actingAs($user)->postJson(route('attendance.check-in'))
            ->assertStatus(422)
            ->assertJson(['success' => false]);
    }

    public function test_employee_can_apply_for_leave(): void
    {
        $user = $this->makeUser(User::ROLE_EMPLOYEE);

        $this->actingAs($user)->post(route('attendance.leaves.store'), [
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'type' => 'casual',
            'reason' => 'Personal work to complete.',
        ])->assertRedirect(route('attendance.leaves.index'));

        $this->assertDatabaseHas('leave_requests', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }

    public function test_leave_application_validates_input(): void
    {
        $user = $this->makeUser(User::ROLE_EMPLOYEE);

        $this->actingAs($user)->post(route('attendance.leaves.store'), [
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->subDays(2)->toDateString(),
            'type' => 'invalid',
            'reason' => 'x',
        ])->assertSessionHasErrors(['start_date', 'end_date', 'type', 'reason']);
    }

    public function test_employee_cannot_access_admin_area(): void
    {
        $user = $this->makeUser(User::ROLE_EMPLOYEE);

        $this->actingAs($user)->get(route('attendance.admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_view_dashboard(): void
    {
        $admin = $this->makeUser(User::ROLE_ADMIN);

        $this->actingAs($admin)->get(route('attendance.admin.dashboard'))->assertOk();
    }

    public function test_admin_can_approve_leave_request(): void
    {
        $admin = $this->makeUser(User::ROLE_ADMIN);
        $employee = $this->makeUser(User::ROLE_EMPLOYEE);

        $leave = LeaveRequest::create([
            'user_id' => $employee->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'type' => 'casual',
            'reason' => 'Family event to attend.',
            'status' => LeaveRequest::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->post(route('attendance.admin.leaves.approve', $leave), ['admin_remarks' => 'Approved.'])
            ->assertRedirect();

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leave->id,
            'status' => LeaveRequest::STATUS_APPROVED,
            'reviewed_by' => $admin->id,
        ]);
    }

    public function test_admin_can_reject_leave_request(): void
    {
        $admin = $this->makeUser(User::ROLE_ADMIN);
        $employee = $this->makeUser(User::ROLE_EMPLOYEE);

        $leave = LeaveRequest::create([
            'user_id' => $employee->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'type' => 'sick',
            'reason' => 'Not feeling well.',
            'status' => LeaveRequest::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->post(route('attendance.admin.leaves.reject', $leave))
            ->assertRedirect();

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leave->id,
            'status' => LeaveRequest::STATUS_REJECTED,
        ]);
    }
}
