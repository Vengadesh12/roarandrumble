<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class AttendanceSeeder extends Seeder
{
    /**
     * Seed default admin + employee logins and a few sample records.
     * Idempotent: safe to run repeatedly (uses updateOrCreate on email).
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@attendance.test'],
            [
                'name' => 'System Admin',
                'mobile' => '9000000001',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $employees = collect([
            ['name' => 'Ravi Kumar', 'email' => 'employee@attendance.test', 'mobile' => '9000000002'],
            ['name' => 'Priya Sharma', 'email' => 'priya@attendance.test', 'mobile' => '9000000003'],
        ])->map(function (array $data) {
            return User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'mobile' => $data['mobile'],
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_EMPLOYEE,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
        });

        foreach ($employees as $employee) {
            for ($i = 1; $i <= 5; $i++) {
                $date = Carbon::today()->subDays($i);
                $checkIn = $date->copy()->setTime(9, 0);
                $checkOut = $date->copy()->setTime(17, 30);

                Attendance::updateOrCreate(
                    ['user_id' => $employee->id, 'work_date' => $date->toDateString()],
                    [
                        'check_in' => $checkIn,
                        'check_out' => $checkOut,
                        'worked_hours' => round($checkIn->diffInMinutes($checkOut) / 60, 2),
                    ]
                );
            }
        }

        LeaveRequest::firstOrCreate(
            [
                'user_id' => $employees->first()->id,
                'start_date' => Carbon::today()->addDays(3)->toDateString(),
                'end_date' => Carbon::today()->addDays(4)->toDateString(),
            ],
            [
                'type' => 'casual',
                'reason' => 'Family function.',
                'status' => LeaveRequest::STATUS_PENDING,
            ]
        );

        LeaveRequest::firstOrCreate(
            [
                'user_id' => $employees->last()->id,
                'start_date' => Carbon::today()->subDays(2)->toDateString(),
                'end_date' => Carbon::today()->subDays(2)->toDateString(),
            ],
            [
                'type' => 'sick',
                'reason' => 'Fever and rest advised.',
                'status' => LeaveRequest::STATUS_APPROVED,
                'reviewed_by' => $admin->id,
                'admin_remarks' => 'Get well soon.',
                'reviewed_at' => now(),
            ]
        );
    }
}
