@extends('layouts.staff')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">
    
    <!-- Welcome Header -->
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Welcome back, {{ $staff->name }}</h1>
            <p class="mt-1 text-slate-500">Here's what's happening at Roar & Rumble today.</p>
        </div>
        <div class="text-sm text-slate-400">
            {{ \Carbon\Carbon::now()->format('l, F j, Y') }}
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid gap-6 md:grid-cols-3">
        <!-- Customer Stat -->
        <div class="flex items-center p-6 bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="p-3 bg-blue-50 rounded-lg text-blue-600 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Customers Today</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['customers'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Billing Stat -->
        <div class="flex items-center p-6 bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="p-3 bg-emerald-50 rounded-lg text-emerald-600 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Bills Generated</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['bills'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Sessions Stat -->
        <div class="flex items-center p-6 bg-white border border-slate-200 rounded-xl shadow-sm">
            <div class="p-3 bg-amber-50 rounded-lg text-amber-600 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Sessions Started</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['sessions'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-bold text-slate-900 mb-4">Quick Actions</h3>
        <div class="grid gap-4 md:grid-cols-3">
            
            <!-- Action: Create Customer -->
            <a href="{{ route('staff.customer.create') }}" class="group relative flex flex-col items-start p-5 bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md hover:border-blue-300 transition-all">
                <div class="mb-3 rounded-lg bg-blue-50 p-2.5 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                </div>
                <h4 class="text-base font-bold text-slate-900 group-hover:text-blue-700">New Customer</h4>
                <p class="mt-1 text-sm text-slate-500">Register a customer and create a new bill.</p>
            </a>

            <!-- Action: Billing -->
            <a href="{{ route('staff.billing.index') }}" class="group relative flex flex-col items-start p-5 bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md hover:border-emerald-300 transition-all">
                <div class="mb-3 rounded-lg bg-emerald-50 p-2.5 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
                <h4 class="text-base font-bold text-slate-900 group-hover:text-emerald-700">Billing Center</h4>
                <p class="mt-1 text-sm text-slate-500">View, print, or manage existing invoices.</p>
            </a>

            <!-- Action: Session -->
            <a href="{{ route('staff.session.create') }}" class="group relative flex flex-col items-start p-5 bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md hover:border-amber-300 transition-all">
                <div class="mb-3 rounded-lg bg-amber-50 p-2.5 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h4 class="text-base font-bold text-slate-900 group-hover:text-amber-700">Start Session</h4>
                <p class="mt-1 text-sm text-slate-500">Begin a timed play session for a customer.</p>
            </a>
        </div>
    </div>

    <!-- Placeholder for Recent Activity (Visual Completeness) -->
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wide">Recent Activity</h3>
            <span class="text-xs text-slate-400">Today</span>
        </div>
        <div class="p-6 text-center">
            <p class="text-sm text-slate-400">No recent activity to display right now.</p>
        </div>
        <!-- If you have data, you can replace the div above with a table like this:
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Action</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Time</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                ... rows ...
            </tbody>
        </table> 
        -->
    </div>

</div>
@endsection