@extends('layouts.app')

@section('title', $staffMember->exists ? 'Edit Staff' : 'Add Staff')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div class="flex items-end justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Staff Management</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">{{ $staffMember->exists ? 'Edit Staff' : 'Add Staff' }}</h2>
        </div>
        <a href="{{ route('staff.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Back</a>
    </div>

    <form method="POST" action="{{ $staffMember->exists ? route('staff.update', $staffMember) : route('staff.store') }}" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        @if($staffMember->exists)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Name</label>
                <input id="name" name="name" value="{{ old('name', $staffMember->name) }}" class="w-full rounded-lg border border-slate-300 p-3" required>
            </div>
            <div>
                <label for="mobile" class="mb-1 block text-sm font-medium text-slate-700">Mobile Number</label>
                <input id="mobile" name="mobile" value="{{ old('mobile', $staffMember->mobile) }}" class="w-full rounded-lg border border-slate-300 p-3">
            </div>
            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $staffMember->email) }}" class="w-full rounded-lg border border-slate-300 p-3" required>
            </div>
            <div>
                <label for="username" class="mb-1 block text-sm font-medium text-slate-700">Username</label>
                <input id="username" name="username" value="{{ old('username', $staffMember->username) }}" class="w-full rounded-lg border border-slate-300 p-3" required>
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
                <input id="password" name="password" type="password" class="w-full rounded-lg border border-slate-300 p-3" {{ $staffMember->exists ? '' : 'required' }}>
                @if($staffMember->exists)
                    <p class="mt-1 text-xs text-slate-500">Leave blank to keep current password.</p>
                @endif
            </div>
            <div>
                <label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-700">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded-lg border border-slate-300 p-3" {{ $staffMember->exists ? '' : 'required' }}>
            </div>
            <div>
                <label for="role" class="mb-1 block text-sm font-medium text-slate-700">Role</label>
                <input id="role" name="role" value="{{ old('role', $staffMember->role ?: 'staff') }}" class="w-full rounded-lg border border-slate-300 p-3" required>
            </div>
            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-slate-300 p-3" required>
                    <option value="active" @selected(old('status', $staffMember->status ?: 'active') === 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $staffMember->status) === 'inactive')>Inactive</option>
                </select>
            </div>
        </div>

        <button class="mt-6 w-full rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
            {{ $staffMember->exists ? 'Update Staff' : 'Create Staff' }}
        </button>
    </form>
</div>
@endsection
