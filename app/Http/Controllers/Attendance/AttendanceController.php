<?php

namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class AttendanceController extends Controller
{
    public function __construct(private readonly AttendanceService $attendanceService) {}

    /**
     * Employee dashboard: today's status plus recent attendance history.
     */
    public function index(): View
    {
        $user = Auth::user();

        $today = $this->attendanceService->todayAttendance($user);

        $history = Attendance::where('user_id', $user->id)
            ->orderByDesc('work_date')
            ->limit(30)
            ->get();

        $monthlyHours = Attendance::where('user_id', $user->id)
            ->whereMonth('work_date', now()->month)
            ->whereYear('work_date', now()->year)
            ->sum('worked_hours');

        return view('attendance.employee.dashboard', [
            'today' => $today,
            'history' => $history,
            'monthlyHours' => (float) $monthlyHours,
        ]);
    }

    public function checkIn(Request $request): JsonResponse
    {
        try {
            $attendance = $this->attendanceService->checkIn(Auth::user());
        } catch (RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Checked in successfully.',
            'check_in' => $attendance->check_in->format('h:i A'),
        ]);
    }

    public function checkOut(Request $request): JsonResponse
    {
        try {
            $attendance = $this->attendanceService->checkOut(Auth::user());
        } catch (RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Checked out successfully.',
            'check_out' => $attendance->check_out->format('h:i A'),
            'worked_hours' => number_format((float) $attendance->worked_hours, 2),
        ]);
    }
}
