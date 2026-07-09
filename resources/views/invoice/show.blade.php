@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">
    <div class="bg-slate-900 px-6 py-5 text-white">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-sky-200">Invoice</p>
                <h2 class="mt-2 text-3xl font-bold">TAS Global Solutions</h2>
            </div>
            <div class="text-left md:text-right">
                <p class="text-sm text-slate-300">Invoice No</p>
                <p class="text-2xl font-semibold">{{ $invoice->invoice_no }}</p>
                <p class="mt-2 text-sm text-slate-300">Invoice Date</p>
                <p class="text-base font-medium">{{ \Illuminate\Support\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</p>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="mb-6 flex justify-end">
            <a href="{{ route('invoice.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Back
            </a>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">From</p>
                <h3 class="mt-2 text-xl font-bold text-slate-900">TAS Global Solutions</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Logistics Export Company<br>
                    Freight, forwarding and export support services
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 lg:col-span-2">
                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Bill To</p>
                        <h3 class="mt-2 text-xl font-bold text-slate-900">{{ $invoice->customer->name }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $invoice->customer->address ?: 'Customer address not available' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Invoice Summary</p>
                        <div class="mt-2 space-y-2 text-sm text-slate-600">
                            <p><span class="font-semibold text-slate-900">Customer Contact:</span> {{ $invoice->customer->contact ?: 'N/A' }}</p>
                            <p><span class="font-semibold text-slate-900">Customer GST:</span> {{ $invoice->customer->gst_number ?: 'N/A' }}</p>
                            <p>
                                <span class="font-semibold text-slate-900">Status:</span>
                                <span class="ml-2 inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                    @if($invoice->status == 'paid') bg-emerald-100 text-emerald-700
                                    @elseif($invoice->status == 'partial') bg-amber-100 text-amber-700
                                    @else bg-rose-100 text-rose-700
                                    @endif">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 overflow-hidden rounded-xl border border-slate-200">
            <table class="w-full">
                <thead class="bg-slate-100 text-sm uppercase tracking-wide text-slate-600">
                    <tr>
                        <th class="p-4 text-left">Service Description</th>
                        <th class="p-4 text-center">Qty</th>
                        <th class="p-4 text-right">Rate</th>
                        <th class="p-4 text-right">Amount</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    @foreach($invoice->items as $item)
                        <tr>
                            <td class="p-4 text-slate-800">{{ $item->description }}</td>
                            <td class="p-4 text-center text-slate-600">{{ number_format($item->qty, 2) }}</td>
                            <td class="p-4 text-right text-slate-600">INR {{ number_format($item->rate, 2) }}</td>
                            <td class="p-4 text-right font-semibold text-slate-900">INR {{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <!-- <div class="rounded-xl border border-slate-200 bg-slate-50 p-5 lg:col-span-2">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Notes</p>
                <p class="mt-2 text-sm leading-6 text-slate-600">
                    Thank you for choosing TAS Global Solutions for your export logistics requirements. This invoice covers logistics and export service charges raised against the customer account shown above.
                </p>
            </div> -->

            <div class="rounded-xl border border-slate-200 bg-slate-900 p-5 text-white">
                <div class="flex items-center justify-between py-2 text-sm text-slate-300">
                    <span>Subtotal</span>
                    <span>INR {{ number_format($invoice->subtotal, 2) }}</span>
                </div>
                <div class="flex items-center justify-between py-2 text-sm text-slate-300">
                    <span>Total Tax</span>
                    <span>INR {{ number_format($invoice->total_tax, 2) }}</span>
                </div>
                <div class="mt-3 flex items-center justify-between border-t border-slate-700 pt-3 text-lg font-bold">
                    <span>Grand Total</span>
                    <span>INR {{ number_format($invoice->grand_total, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="mt-8 border-t border-slate-200 pt-6">
            <h3 class="text-lg font-bold text-slate-900">Payments</h3>

            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm text-slate-600"><strong class="text-slate-900">Paid:</strong> INR {{ number_format($invoice->paid_amount, 2) }}</p>
                    <p class="mt-2 text-sm text-slate-600"><strong class="text-slate-900">Balance:</strong> INR {{ number_format($invoice->balance, 2) }}</p>
                </div>

                <!-- @if($invoice->status != 'paid')
                <form method="POST" action="{{ route('payment.store') }}" class="rounded-xl border border-slate-200 bg-white p-4">
                    @csrf

                    <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">

                    <div class="grid gap-3 md:grid-cols-3">
                        <input type="number" name="amount" placeholder="Amount" class="rounded-lg border border-slate-300 p-2" required>
                        <input type="date" name="payment_date" class="rounded-lg border border-slate-300 p-2" required>
                        <select name="mode" class="rounded-lg border border-slate-300 p-2">
                            <option>Cash</option>
                            <option>Bank</option>
                            <option>UPI</option>
                        </select>
                    </div>

                    <button class="mt-3 rounded-lg bg-sky-600 px-4 py-2 text-white hover:bg-sky-700">
                        Add Payment
                    </button>
                </form>
                @endif -->
            </div>

            <!-- <div class="mt-4 overflow-hidden rounded-xl border border-slate-200">
                <table class="w-full">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="p-3 text-left text-sm font-semibold text-slate-600">Date</th>
                            <th class="p-3 text-left text-sm font-semibold text-slate-600">Paid Amount</th>
                            <th class="p-3 text-left text-sm font-semibold text-slate-600">Balance Amount</th>
                            <th class="p-3 text-left text-sm font-semibold text-slate-600">Mode</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        @forelse($invoice->payments as $p)
                            <tr>
                                <td class="p-3 text-slate-600">{{ $p->payment_date }}</td>
                                <td class="p-3 text-slate-900">INR {{ number_format($p->amount, 2) }}</td>
                                <td class="p-3 text-slate-900">INR {{ number_format($p->balance, 2) }}</td>
                                <td class="p-3 text-slate-600">{{ $p->mode }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-4 text-center text-slate-500">No payments yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div> -->
            <a href="{{ route('invoice.download', $invoice->id) }}"
   class="bg-green-600 text-white px-4 py-2">
    Download PDF
</a>

<button onclick="window.print()"
    class="bg-gray-600 text-white px-4 py-2 ml-2">
    Print
</button>
        </div>
    </div>
</div>

@endsection
