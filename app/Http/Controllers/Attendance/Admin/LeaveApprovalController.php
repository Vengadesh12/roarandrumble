<?php

namespace App\Http\Controllers\Attendance\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LeaveApprovalController extends Controller
{
    /**
     * List every leave request, optionally filtered by status.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $leaveRequests = LeaveRequest::with(['user', 'reviewer'])
            ->when(
                in_array($status, ['pending', 'approved', 'rejected'], true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderByDesc('created_at')
            ->get();

        return view('attendance.admin.leaves', [
            'leaveRequests' => $leaveRequests,
            'activeStatus' => $status,
        ]);
    }

    public function approve(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        return $this->review($request, $leaveRequest, LeaveRequest::STATUS_APPROVED);
    }

    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        return $this->review($request, $leaveRequest, LeaveRequest::STATUS_REJECTED);
    }

    private function review(Request $request, LeaveRequest $leaveRequest, string $status): RedirectResponse
    {
        $validated = $request->validate([
            'admin_remarks' => ['nullable', 'string', 'max:500'],
        ]);

        if (! $leaveRequest->isPending()) {
            return back()->with('error', 'This leave request has already been reviewed.');
        }

        $leaveRequest->update([
            'status' => $status,
            'reviewed_by' => Auth::id(),
            'admin_remarks' => $validated['admin_remarks'] ?? null,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', "Leave request {$status} successfully.");
    }
}
