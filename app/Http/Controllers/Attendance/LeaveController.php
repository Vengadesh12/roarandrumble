<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LeaveController extends Controller
{
    /**
     * List the authenticated employee's leave requests and their status.
     */
    public function index(): View
    {
        $leaveRequests = LeaveRequest::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('attendance.employee.leaves', [
            'leaveRequests' => $leaveRequests,
        ]);
    }

    public function create(): View
    {
        return view('attendance.employee.apply-leave');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'type' => ['required', 'in:casual,sick,earned,unpaid'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        LeaveRequest::create([
            'user_id' => Auth::id(),
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'type' => $validated['type'],
            'reason' => $validated['reason'],
            'status' => LeaveRequest::STATUS_PENDING,
        ]);

        return redirect()
            ->route('attendance.leaves.index')
            ->with('success', 'Leave request submitted successfully.');
    }
}
