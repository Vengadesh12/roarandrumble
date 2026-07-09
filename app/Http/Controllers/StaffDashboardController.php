<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PlayBill;
use App\Models\Session;
use Illuminate\View\View;

class StaffDashboardController extends Controller
{
    public function index(): View
    {
        $staff = auth('staff')->user();

        $stats = [
            'customers' => Customer::where('created_by', $staff->id)->count(),
            'bills' => PlayBill::where('created_by', $staff->id)->count(),
            'sessions' => Session::where('created_by', $staff->id)->count(),
        ];

        return view('staff.dashboard', compact('stats', 'staff'));
    }
}
