@extends('layouts.app')

@section('title', 'Accounts Reports')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Reports Module</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Accounts Reports</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">Payment summaries, cash flow, and outstanding balances.</p>
        </div>
        <form method="GET" action="{{ route('report.accounts') }}" class="grid gap-2 rounded-lg border border-slate-200 bg-white p-3 shadow-sm sm:grid-cols-[1fr_1fr_auto]">
            <input type="date" name="from" value="{{ $from }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <input type="date" name="to" value="{{ $to }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <button class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">Apply</button>
        </form>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cash Flow</p>
            <p class="mt-2 text-3xl font-bold text-slate-950">Rs. {{ number_format($stats['cash_flow'], 2) }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cash</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">Rs. {{ number_format($stats['cash'], 2) }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">UPI / Card</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">Rs. {{ number_format($stats['digital'], 2) }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Outstanding</p>
            <p class="mt-2 text-3xl font-bold text-red-600">Rs. {{ number_format($stats['outstanding'], 2) }}</p>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-4">
                <h3 class="text-lg font-semibold text-slate-950">Payment Summary</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr><th class="px-4 py-3 text-left">Mode</th><th class="px-4 py-3 text-left">Bills</th><th class="px-4 py-3 text-left">Amount</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($paymentSummary as $row)
                            <tr>
                                <td class="px-4 py-4"><span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ strtoupper($row->payment_mode) }}</span></td>
                                <td class="px-4 py-4">{{ $row->bills_count }}</td>
                                <td class="px-4 py-4 font-semibold text-emerald-600">Rs. {{ number_format($row->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-10 text-center text-slate-500">No payments in this period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-4">
                <h3 class="text-lg font-semibold text-slate-950">Outstanding Balances</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr><th class="px-4 py-3 text-left">Invoice</th><th class="px-4 py-3 text-left">Customer</th><th class="px-4 py-3 text-left">Balance</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($outstandingInvoices as $invoice)
                            <tr>
                                <td class="px-4 py-4 font-semibold text-slate-950">{{ $invoice->invoice_no }}</td>
                                <td class="px-4 py-4">{{ $invoice->customer?->name ?? '-' }}</td>
                                <td class="px-4 py-4 font-semibold text-red-600">Rs. {{ number_format($invoice->balance, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-10 text-center text-slate-500">No outstanding invoices.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
