<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function profile(): View
    {
        $user = auth()->user();
        $admins = User::query()
            ->where('role', 'admin')
            ->latest()
            ->get();

        return view('admin.profile', compact('user', 'admins'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'mobile' => ['required', 'digits_between:1,15', Rule::unique('users', 'mobile')->ignore($user->id)],
            'status' => ['required', Rule::in(['1', '0'])],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $this->storeProfileImage($request->file('profile_image'));
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return back()->with('status', 'Profile updated successfully.');
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'mobile' => ['required', 'digits_between:1,15', 'unique:users,mobile'],
            'status' => ['required', Rule::in(['1', '0'])],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['role'] = 'admin';

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $this->storeProfileImage($request->file('profile_image'));
        }

        User::create($validated);

        return back()->with('status', 'New admin added successfully.');
    }

    private function storeProfileImage(UploadedFile $file): string
    {
        $directory = public_path('uploads/admins');

        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = $file->hashName();
        $file->move($directory, $filename);

        return 'uploads/admins/'.$filename;
    }
}
