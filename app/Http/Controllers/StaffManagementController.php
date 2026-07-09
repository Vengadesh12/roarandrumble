<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StaffLoginLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffManagementController extends Controller
{
    public function index(): View
    {
        $staff = Staff::latest()->get();

        $stats = [
            'total' => $staff->count(),
            'active' => $staff->where('status', 'active')->count(),
            'inactive' => $staff->where('status', 'inactive')->count(),
        ];

        return view('staff.index', compact('staff', 'stats'));
    }

    public function create(): View
    {
        return view('staff.form', ['staffMember' => new Staff()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        Staff::create($data);

        return redirect()->route('staff.index')->with('success', 'Staff created successfully.');
    }

    public function edit(Staff $staff): View
    {
        return view('staff.form', ['staffMember' => $staff]);
    }

    public function update(Request $request, Staff $staff): RedirectResponse
    {
        $data = $this->validatedData($request, $staff);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $staff->update($data);

        return redirect()->route('staff.index')->with('success', 'Staff updated successfully.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        $staff->update(['status' => 'inactive']);

        return back()->with('success', 'Staff deactivated successfully.');
    }

    private function validatedData(Request $request, ?Staff $staff = null): array
    {
        $staffId = $staff?->id;

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mobile' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255', Rule::unique('staffs', 'email')->ignore($staffId)],
            'username' => ['required', 'string', 'max:100', Rule::unique('staffs', 'username')->ignore($staffId)],
            'password' => [$staff ? 'nullable' : 'required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);
    }
    
    public function StaffLogindex()
    {
        $logs = StaffLoginLog::with('staff')->latest()->paginate(50);
        return view('staff.logs', compact('logs'));
    }
}
