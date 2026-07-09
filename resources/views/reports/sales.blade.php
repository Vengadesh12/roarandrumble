@extends('layouts.app')

@section('title', 'Sales Reports')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600">Reports Module</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Sales Reports</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">Daily, weekly, monthly, and package-wise sales performance.</p>
        </div>
        <form method="GET" action="{{ route('report.sales') }}" class="grid gap-2 rounded-lg border border-slate-200 bg-white p-3 shadow-sm sm:grid-cols-[1fr_1fr_auto]">
            <input type="date" name="from" value="{{ $from }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input type="date" name="to" value="{{ $to }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Apply</button>
        </form>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Sales</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">Rs. {{ number_format($stats['sales'], 2) }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Bills</p>
            <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['bills'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Extra Revenue</p>
            <p class="mt-2 text-3xl font-bold text-red-600">Rs. {{ number_format($stats['extra_revenue'], 2) }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Discounts</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">Rs. {{ number_format($stats['discounts'], 2) }}</p>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-4">
                <h3 class="text-lg font-semibold text-slate-950">Daily Sales</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr><th class="px-4 py-3 text-left">Date</th><th class="px-4 py-3 text-left">Bills</th><th class="px-4 py-3 text-left">Sales</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($dailySales as $row)
                            <tr>
                                <td class="px-4 py-4">{{ \Carbon\Carbon::parse($row->report_date)->format('d M Y') }}</td>
                                <td class="px-4 py-4">{{ $row->bills_count }}</td>
                                <td class="px-4 py-4 font-semibold text-emerald-600">Rs. {{ number_format($row->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-10 text-center text-slate-500">No sales in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-4">
                <h3 class="text-lg font-semibold text-slate-950">Package-Wise Revenue</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr><th class="px-4 py-3 text-left">Package</th><th class="px-4 py-3 text-left">Bills</th><th class="px-4 py-3 text-left">Extra</th><th class="px-4 py-3 text-left">Revenue</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($packageRevenue as $row)
                            <tr>
                                <td class="px-4 py-4 font-semibold text-slate-950">{{ $row->name }}</td>
                                <td class="px-4 py-4">{{ $row->bills_count }}</td>
                                <td class="px-4 py-4">Rs. {{ number_format($row->extra_revenue, 2) }}</td>
                                <td class="px-4 py-4 font-semibold text-emerald-600">Rs. {{ number_format($row->total_revenue, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">No package revenue in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
