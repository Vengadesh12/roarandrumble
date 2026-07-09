@extends('layouts.app')

@section('title', 'Customer Reports')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Reports Module</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Customer Reports</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">Visit history, usage patterns, credit balance, and loyalty point balances.</p>
        </div>
        <form method="GET" action="{{ route('report.customers') }}" class="grid gap-2 rounded-lg border border-slate-200 bg-white p-3 shadow-sm sm:grid-cols-[1fr_1fr_auto]">
            <input type="date" name="from" value="{{ $from }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input type="date" name="to" value="{{ $to }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Apply</button>
        </form>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Customers</p>
            <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['customers'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Visits</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">{{ $stats['visits'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Credit Balance</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $stats['credits_minutes'] }}m</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Loyalty Points</p>
            <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $stats['loyalty_points'] }}</p>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Sessions</p>
            <p class="mt-2 text-2xl font-bold text-slate-950">{{ $usagePatterns['total_sessions'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Average Usage</p>
            <p class="mt-2 text-2xl font-bold text-blue-600">{{ $usagePatterns['avg_minutes'] }}m</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Top Customer</p>
            <p class="mt-2 truncate text-2xl font-bold text-emerald-600">{{ $usagePatterns['top_customer'] }}</p>
        </div>
    </div>

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4">
            <h3 class="text-lg font-semibold text-slate-950">Customer Visit Report</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Visits</th>
                        <th class="px-4 py-3 text-left">Last Visit</th>
                        <th class="px-4 py-3 text-left">Credit</th>
                        <th class="px-4 py-3 text-left">Loyalty</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($customers as $customer)
                        <tr>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $customer->name }}</div>
                                <div class="text-xs text-slate-500">{{ $customer->contact }}</div>
                            </td>
                            <td class="px-4 py-4">{{ $customer->period_visits }}</td>
                            <td class="px-4 py-4">{{ optional($customer->visits->first()?->visited_at)->format('d M Y, h:i A') ?? '-' }}</td>
                            <td class="px-4 py-4">{{ floor(($customer->credit_seconds ?? 0) / 60) }} min</td>
                            <td class="px-4 py-4">{{ $customer->loyalty_points ?? 0 }} pts</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-500">No customer records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
