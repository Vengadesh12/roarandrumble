<?php
namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StaffLoginLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StaffAuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('staff.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $staff = Staff::where('email', $credentials['login'])
            ->orWhere('username', $credentials['login'])
            ->first();

        if (! $staff || ! Hash::check($credentials['password'], $staff->password) || ! $staff->isActive()) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Invalid credentials or inactive staff account.']);
        }

        // Auth::guard('staff')->login($staff, $request->boolean('remember'));
        // $staff->forceFill(['last_login_at' => now()])->save();

        Auth::guard('staff')->login($staff, $request->boolean('remember'));

        $staff->forceFill([
            'last_login_at' => now(),
        ])->save();

        StaffLoginLog::create([
            'staff_id'   => $staff->id,
            'login_at'   => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $request->session()->regenerate();

        return redirect()->intended(route('staff.dashboard'));
    }

    // public function logout(Request $request): RedirectResponse
    // {
    //     Auth::guard('staff')->logout();

    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     return redirect()->route('staff.login');
    // }

    public function logout(Request $request): RedirectResponse
    {
        $staff = Auth::guard('staff')->user();

        if ($staff) {

            StaffLoginLog::where('staff_id', $staff->id)
                ->whereNull('logout_at')
                ->latest()
                ->first()?->update([
                'logout_at' => now(),
            ]);
        }

        Auth::guard('staff')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('staff.login');
    }
}
