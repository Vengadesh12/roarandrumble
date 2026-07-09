@extends('layouts.app')

@section('title', 'Staff Management')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Admin</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Staff Management</h2>
            <p class="mt-2 text-sm text-slate-500">Create and control staff access for customer, billing, and session workflows.</p>
        </div>
        <a href="{{ route('staff.create') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Add Staff</a>
    </div>

    <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Staff</p>
            <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['active'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Inactive</p>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ $stats['inactive'] }}</p>
        </div>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4">
            <h3 class="text-lg font-semibold text-slate-950">Staff List</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Login</th>
                        <th class="px-4 py-3 text-left">Role</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Last Login</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($staff as $member)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $member->name }}</div>
                                <div class="text-xs text-slate-500">{{ $member->mobile ?: '-' }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div>{{ $member->username }}</div>
                                <div class="text-xs text-slate-500">{{ $member->email }}</div>
                            </td>
                            <td class="px-4 py-4">{{ $member->role }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $member->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ ucfirst($member->status) }}</span>
                            </td>
                            <td class="px-4 py-4">{{ optional($member->last_login_at)->format('d M Y, h:i A') ?: '-' }}</td>
                            <td class="px-4 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('staff.edit', $member) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                    @if($member->status === 'active')
                                        <form method="POST" action="{{ route('staff.destroy', $member) }}" data-confirm-title="Deactivate this staff?">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Deactivate</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">No staff found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
