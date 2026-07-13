<?php

namespace App\Http\Controllers\Attendance\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Admin dashboard with headline attendance/leave statistics.
     */
    public function index(): View
    {
        $today = now()->toDateString();

        $stats = [
            'total_employees' => User::where('role', User::ROLE_EMPLOYEE)->count(),
            'present_today' => Attendance::whereDate('work_date', $today)
                ->whereNotNull('check_in')
                ->count(),
            'checked_out_today' => Attendance::whereDate('work_date', $today)
                ->whereNotNull('check_out')
                ->count(),
            'pending_leaves' => LeaveRequest::where('status', LeaveRequest::STATUS_PENDING)->count(),
        ];

        $recentLeaves = LeaveRequest::with('user')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $todayAttendance = Attendance::with('user')
            ->whereDate('work_date', $today)
            ->orderByDesc('check_in')
            ->limit(10)
            ->get();

        return view('attendance.admin.dashboard', [
            'stats' => $stats,
            'recentLeaves' => $recentLeaves,
            'todayAttendance' => $todayAttendance,
        ]);
    }
}
