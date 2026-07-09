@extends('layouts.app')
@section('title', 'Staff Login Logs')

@section('content')
<div class="space-y-6">
<div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">
            Admin
        </p>

        <h2 class="mt-1 text-3xl font-bold text-slate-950">
            Staff Login Logs
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Monitor staff login activity, logout history, IP address and current online status.
        </p>
    </div>
</div>

<div class="grid gap-4 md:grid-cols-4">
    <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
            Total Logs
        </p>
        <p class="mt-2 text-3xl font-bold text-slate-950">
            {{ $logs->total() }}
        </p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
            Online Staff
        </p>
        <p class="mt-2 text-3xl font-bold text-emerald-600">
            {{ $onlineCount ?? 0 }}
        </p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
            Logged Out
        </p>

        <p class="mt-2 text-3xl font-bold text-red-600">
            {{ $offlineCount ?? 0 }}
        </p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
            Today's Logins
        </p>

        <p class="mt-2 text-3xl font-bold text-blue-600">
            {{ $todayCount ?? 0 }}
        </p>
    </div>
</div>

<!-- Login Logs Table -->

<div class="rounded-lg border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-200 p-4">
        <h3 class="text-lg font-semibold text-slate-950">
            Login Activity
        </h3>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3 text-left">#</th>
                    <th class="px-4 py-3 text-left">Staff</th>
                    <th class="px-4 py-3 text-left">Role</th>
                    <th class="px-4 py-3 text-left">Login Time</th>
                    <th class="px-4 py-3 text-left">Logout Time</th>
                    <th class="px-4 py-3 text-left">Session Duration</th>
                    <th class="px-4 py-3 text-left">IP Address</th>
                    <th class="px-4 py-3 text-left">Status</th>
                </tr>

            </thead>

            <tbody class="divide-y divide-slate-200">
                @forelse($logs as $log)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-4">
                        {{ $loop->iteration }}
                    </td>
                    <td class="px-4 py-4">
                        <div class="font-semibold text-slate-950">
                            {{ $log->staff->name ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ $log->staff->username ?? '-' }}
                        </div>
                    </td>

                    <td class="px-4 py-4">
                        {{ $log->staff->role ?? '-' }}
                    </td>

                    <td class="px-4 py-4">
                        <div class="font-medium">
                            {{ optional($log->login_at)->format('d M Y') }}
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ optional($log->login_at)->format('h:i:s A') }}
                        </div>
                    </td>

                    <td class="px-4 py-4">
                        @if($log->logout_at)
                            <div class="font-medium">{{ $log->logout_at->format('d M Y') }}</div>
                            <div class="text-xs text-slate-500">{{ $log->logout_at->format('h:i:s A') }}</div>
                        @else
                            <span class="text-slate-400">Still Logged In</span>
                        @endif

                    </td>

                    <td class="px-4 py-4">
                        @if($log->logout_at)
                            @php
                                $minutes = $log->login_at->diffInMinutes($log->logout_at);
                            @endphp
                            <span class="font-medium">{{ $minutes }} mins</span>
                        @else
                            <span class="text-emerald-600 font-semibold">Active Session</span>
                        @endif
                    </td>

                    <td class="px-4 py-4">{{ $log->ip_address }}</td>
                    <td class="px-4 py-4">
                        @if($log->logout_at)
                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                Logged Out
                            </span>
                        @else
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                Online
                            </span>
                        @endif
                    </td>
                </tr>
                @empty

                <tr>
                    <td colspan="8" class="px-4 py-10 text-center text-slate-500">
                        <div class="flex flex-col items-center">
                            <i class="ri-history-line text-4xl mb-2"></i>
                            <p>No login logs found.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="border-t border-slate-200 p-4">
        {{ $logs->links() }}
    </div>
</div>

</div>
@endsection
