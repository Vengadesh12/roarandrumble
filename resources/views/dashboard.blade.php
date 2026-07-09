@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Operations Overview</p>
            <h1 class="mt-1 text-3xl font-bold text-slate-950">Roar & Rumble Dashboard</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">Live play-area status, customer credits, loyalty balances, package availability, and finance snapshots in one place.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="{{ route('session.create') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Start Session</a>
            <a href="{{ route('customer.create') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Add Customer</a>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active Sessions</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">{{ $playStats['active_sessions'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Overtime Now</p>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ $playStats['overtime'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Today Visits</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $playStats['today_visits'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active Packages</p>
            <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $playStats['active_packages'] }}</p>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Customers</p>
            <p class="mt-2 text-2xl font-bold text-slate-950">{{ $playStats['customers'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Carry Forward</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">{{ $playStats['credit_minutes'] }} min</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Loyalty Points</p>
            <p class="mt-2 text-2xl font-bold text-indigo-600">{{ $playStats['loyalty_points'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cash</p>
            <p class="mt-2 text-2xl font-bold text-slate-950">Rs. {{ number_format($cashAmount, 2) }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Card Payments</p>
            <p class="mt-2 text-2xl font-bold text-slate-950">Rs. {{ number_format($cardAmount, 2) }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">UPI Payments</p>
            <p class="mt-2 text-2xl font-bold text-slate-950">Rs. {{ number_format($upiAmount, 2) }}</p>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
        <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-200 p-4">
                <div>
                    <h2 class="text-lg font-semibold text-slate-950">Live Session Watch</h2>
                    <p class="text-sm text-slate-500">Currently active sessions that may need attention.</p>
                </div>
                <a href="{{ route('session.engine') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Open Engine</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-left">Customer</th>
                            <th class="px-4 py-3 text-left">Package</th>
                            <th class="px-4 py-3 text-left">End Time</th>
                            <th class="px-4 py-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($activeSessions->take(6) as $session)
                            @php $isOvertime = now()->gt($session->end_time); @endphp
                            <tr class="{{ $isOvertime ? 'bg-red-50' : '' }}">
                                <td class="px-4 py-4">
                                    <div class="font-semibold text-slate-950">{{ $session->customer->name ?? '-' }}</div>
                                    <div class="text-xs text-slate-500">{{ $session->customer->contact ?? '' }}</div>
                                </td>
                                <td class="px-4 py-4">{{ $session->package->name ?? '-' }}</td>
                                <td class="px-4 py-4">{{ \Carbon\Carbon::parse($session->end_time)->format('h:i A') }}</td>
                                <td class="px-4 py-4">
                                    @if($session->is_paused)
                                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">Paused</span>
                                    @elseif($isOvertime)
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Overtime</span>
                                    @else
                                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">Running</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-slate-500">No active sessions.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <div class="mb-4">
                <h2 class="text-lg font-semibold text-slate-950">Top Customers</h2>
                <p class="text-sm text-slate-500">Ranked by visit frequency.</p>
            </div>
            <div class="space-y-3">
                @forelse($topCustomers as $customer)
                    <div class="flex items-center justify-between rounded-lg border border-slate-200 p-3">
                        <div>
                            <p class="font-semibold text-slate-950">{{ $customer->name }}</p>
                            <p class="text-xs text-slate-500">{{ $customer->contact }}</p>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">{{ $customer->visits_count }} visits</span>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-slate-500">No customers yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <!-- <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Outstanding</p>
            <p class="mt-2 text-2xl font-bold text-amber-600">Rs. {{ number_format($totalOutstanding, 2) }}</p>
        </div> -->
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Income</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">Rs. {{ number_format($totalIncome, 2) }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Expense</p>
            <p class="mt-2 text-2xl font-bold text-red-600">Rs. {{ number_format($totalExpense, 2) }}</p>
        </div>
        <!-- <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Net</p>
            <p class="mt-2 text-2xl font-bold text-slate-950">Rs. {{ number_format($totalIncome - $totalExpense, 2) }}</p>
        </div> -->
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <h3 class="mb-4 text-lg font-semibold text-slate-950">Monthly Income vs Expense</h3>
            <div class="h-72"><canvas id="incomeExpenseChart"></canvas></div>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <h3 class="mb-4 text-lg font-semibold text-slate-950">Visit Frequency</h3>
            <div class="h-72"><canvas id="customerChart"></canvas></div>
        </div>
    </div>

    <!-- <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-950">Recent Invoices</h2>
                <p class="text-sm text-slate-500">Latest invoice activity.</p>
            </div>
            <a href="{{ route('invoice.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Invoice</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Invoice</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Date</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Balance</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($recentInvoices as $invoice)
                        <tr>
                            <td class="px-4 py-4 font-semibold text-slate-950">{{ $invoice->invoice_no }}</td>
                            <td class="px-4 py-4">{{ $invoice->customer?->name ?: '-' }}</td>
                            <td class="px-4 py-4">{{ \Illuminate\Support\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</td>
                            <td class="px-4 py-4">Rs. {{ number_format($invoice->grand_total, 2) }}</td>
                            <td class="px-4 py-4">Rs. {{ number_format($invoice->balance, 2) }}</td>
                            <td class="px-4 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    @if($invoice->status === 'paid') bg-emerald-50 text-emerald-700
                                    @elseif($invoice->status === 'partial') bg-amber-50 text-amber-700
                                    @elseif($invoice->status === 'dropped') bg-red-50 text-red-700
                                    @else bg-slate-100 text-slate-700
                                    @endif">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div> -->
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const months = @json($months);
    const income = @json($incomeData);
    const expense = @json($expenseData);
    const customerNames = @json($customerRevenue->pluck('name'));
    const customerValues = @json($customerRevenue->pluck('total'));

    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    };

    new Chart(document.getElementById('incomeExpenseChart'), {
        type: 'bar',
        data: {
            labels: months,
            datasets: [
                { label: 'Income', data: income, backgroundColor: '#10b981' },
                { label: 'Expense', data: expense, backgroundColor: '#ef4444' }
            ]
        },
        options: chartOptions
    });

    new Chart(document.getElementById('customerChart'), {
        type: 'bar',
        data: {
            labels: customerNames,
            datasets: [{ label: 'Visits', data: customerValues, backgroundColor: '#2563eb' }]
        },
        options: chartOptions
    });
});
</script>
@endpush
