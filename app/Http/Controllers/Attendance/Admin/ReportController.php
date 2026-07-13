<?php

namespace App\Http\Controllers\Attendance\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Attendance report filtered by date range and optional employee.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'user_id' => ['nullable', 'exists:users,id'],
        ]);

        $from = $validated['from'] ?? now()->startOfMonth()->toDateString();
        $to = $validated['to'] ?? now()->toDateString();

        $records = Attendance::with('user')
            ->whereBetween('work_date', [$from, $to])
            ->when(
                ! empty($validated['user_id']),
                fn ($query) => $query->where('user_id', $validated['user_id'])
            )
            ->orderByDesc('work_date')
            ->get();

        return view('attendance.admin.reports', [
            'records' => $records,
            'from' => $from,
            'to' => $to,
            'selectedUser' => $validated['user_id'] ?? null,
            'employees' => User::where('role', User::ROLE_EMPLOYEE)->orderBy('name')->get(),
            'totalHours' => (float) $records->sum('worked_hours'),
        ]);
    }
}
