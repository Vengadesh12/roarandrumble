<?php

namespace App\Http\Controllers\Attendance\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * List all employees with their attendance/leave counts.
     */
    public function index(): View
    {
        $employees = User::where('role', User::ROLE_EMPLOYEE)
            ->withCount([
                'attendances',
                'leaveRequests',
                'leaveRequests as pending_leaves_count' => function ($query) {
                    $query->where('status', 'pending');
                },
            ])
            ->orderBy('name')
            ->get();

        return view('attendance.admin.employees', [
            'employees' => $employees,
        ]);
    }
}
