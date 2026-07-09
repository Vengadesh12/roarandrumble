@extends('layouts.app')

@section('content')

<style>
    /* Modern Font Import */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Inter', sans-serif;
    }

    @media print {
        body {
            background: #fff !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .no-print {
            display: none !important;
        }

        .print-shell {
            box-shadow: none !important;
            border-radius: 0 !important;
            max-width: 100% !important;
            border: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Hide decorative elements on print to save ink */
        .bg-pattern {
            display: none !important;
        }
    }
</style>

<!-- Main Container: Adds a light gray background to the page -->
<div class="min-h-screen bg-slate-50 py-8 sm:px-4 lg:px-8">

    <!-- The "Paper" -->
    <div class="print-shell mx-auto max-w-4xl bg-white shadow-xl rounded-xl overflow-hidden border border-slate-200">

        <!-- Header Section -->
        <div class="bg-white px-8 py-8 border-b border-slate-100 relative overflow-hidden">
            <!-- Decorative background element (hidden on print) -->
            <div class="bg-pattern absolute top-0 right-0 w-64 h-64 bg-indigo-50 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 opacity-50 pointer-events-none"></div>

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative z-10">
                <!-- Branding -->
                <div class="flex items-center gap-4">
                    <div class="h-14 w-14 bg-slate-900 rounded-xl flex items-center justify-center text-white shadow-lg">
                        <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Roar & Rumble</h1>
                        <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Tax Invoice</p>
                    </div>
                </div>

                <!-- Invoice Meta -->
                <div class="text-right">
                    <p class="text-sm text-slate-500 font-medium mb-1">Invoice No</p>
                    <p class="text-3xl font-bold text-slate-900 tracking-tight">{{ $invoice->invoice_no }}</p>

                    <div class="mt-3 flex items-center justify-end gap-2 text-sm text-slate-600">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span>{{ \Illuminate\Support\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Toolbar (Hidden on Print) -->
        <div class="no-print bg-slate-50 px-8 py-4 border-b border-slate-200 flex flex-wrap justify-end items-center gap-3">
            <a href="{{ route('invoice.download', $invoice->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-indigo-600 transition-colors shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Download PDF
            </a>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 border border-transparent rounded-lg text-sm font-semibold text-white hover:bg-indigo-700 transition-colors shadow-sm shadow-indigo-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Print Invoice
            </button>
            <a href="{{ route('billing.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-500 hover:text-slate-800 transition-colors">
                Back to List
            </a>
        </div>

        <div class="p-8 space-y-8">

            <!-- Info Grid -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <!-- From -->
                <div class="md:col-span-5 space-y-1">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">From</p>
                    <h3 class="text-lg font-bold text-slate-900">Roar & Rumble</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Indoor play area<br>
                        Play sessions, events, and family billing
                    </p>
                </div>

                <!-- Bill To & Summary -->
                <div class="md:col-span-7 bg-slate-50 rounded-xl p-5 border border-slate-100">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Bill To</p>
                            <h3 class="text-lg font-bold text-slate-900 leading-tight">{{ $invoice->customer->name }}</h3>
                            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                                {{ $invoice->customer->address ?: 'Customer address not available' }}
                            </p>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between border-b border-slate-200 pb-1">
                                <span class="text-slate-500">Contact</span>
                                <span class="font-medium text-slate-800">{{ $invoice->customer->contact ?: 'N/A' }}</span>
                            </div>
                            <div class="flex justify-between border-b border-slate-200 pb-1">
                                <span class="text-slate-500">Email</span>
                                <span class="font-medium text-slate-800 truncate max-w-[150px]" title="{{ $invoice->customer->email }}">{{ $invoice->customer->email ?: 'N/A' }}</span>
                            </div>
                            @if($invoice->playBill)
                            <div class="flex justify-between border-b border-slate-200 pb-1">
                                <span class="text-slate-500">Bill No</span>
                                <span class="font-medium text-slate-800">{{ $invoice->playBill->bill_no }}</span>
                            </div>
                            @endif
                            <div class="flex items-center justify-between pt-1">
                                <span class="text-slate-500">Status</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wide
                                    @if($invoice->status == 'paid') bg-emerald-100 text-emerald-700
                                    @elseif($invoice->status == 'partial') bg-amber-100 text-amber-700
                                    @else bg-rose-100 text-rose-700
                                    @endif">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Child Details Section -->
            @if($invoice->customer->children->isNotEmpty())
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <div class="bg-slate-50 px-5 py-3 border-b border-slate-200">
                    <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wide">Child Details & QR Access</h3>
                </div>
                <div class="p-5">
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($invoice->customer->children as $child)
                        <div class="group flex items-start gap-4 p-4 bg-white border border-slate-200 rounded-xl hover:shadow-md transition-shadow">
                            <div class="h-10 w-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-sm shrink-0">
                                {{ substr($child->name, 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-bold text-slate-900 truncate">{{ $child->name }}</h4>
                                <div class="mt-1 flex gap-3 text-xs text-slate-500">
                                    <span>Age: {{ $child->age !== null ? $child->age.' yrs' : '-' }}</span>
                                    <span>•</span>
                                    <span>DOB: {{ optional($child->date_of_birth)->format('d M Y') ?: '-' }}</span>
                                </div>
                                <div class="mt-3 text-[10px] text-slate-400 font-mono">
                                    ID: {{ $child->id }}
                                </div>
                            </div>
                            @if($child->qr_code_path)
                            <div class="shrink-0">
                                <a href="{{ asset('storage/' . $child->qr_code_path) }}" target="_blank" class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-indigo-600 hover:text-white transition-colors" title="View QR Code">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4h2v-4zM5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </a>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Invoice Table -->
            <div class="overflow-hidden border border-slate-200 rounded-xl">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500 tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Description</th>
                            <th class="px-6 py-4 text-center">Qty</th>
                            <th class="px-6 py-4 text-right">Rate</th>
                            <th class="px-6 py-4 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($invoice->items as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $item->description }}</td>
                            <td class="px-6 py-4 text-center">{{ number_format($item->qty, 2) }}</td>
                            <td class="px-6 py-4 text-right">INR {{ number_format($item->rate, 2) }}</td>
                            <td class="px-6 py-4 text-right font-bold text-slate-900">INR {{ number_format($item->total, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Totals & Payments Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                <!-- Left side (Empty for layout balance or future notes) -->
                <div class="lg:col-span-2">
                    @php
                        $totalPaid = $invoice->paid_amount ?? 0;
                        $balanceDue = max(0, ($invoice->grand_total ?? 0) - $totalPaid);
                    @endphp
                    <div class="bg-slate-900 rounded-xl p-6 text-white shadow-xl">
                        <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Payment Overview</h3>
                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <p class="text-xs text-slate-400 mb-1">Total Paid</p>
                                <!-- <p class="text-2xl font-bold text-emerald-400">INR {{ number_format($invoice->paid_amount, 2) }}</p> -->
                                <p class="text-2xl font-bold text-emerald-400">INR {{ number_format($totalPaid, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 mb-1">Balance Due</p>
                                <!-- <p class="text-2xl font-bold @if($invoice->balance > 0) text-white @else text-slate-500 @endif">INR {{ number_format($invoice->balance, 2) }}</p> -->
                                <p class="text-2xl font-bold {{ $balanceDue > 0 ? 'text-white' : 'text-slate-500' }}"> INR {{ number_format($balanceDue, 2) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Retaining commented form logic as per request -->
                    <!--
                    @if($invoice->status != 'paid')
                    <form method="POST" action="{{ route('payment.store') }}" class="mt-6 rounded-xl border border-dashed border-slate-300 p-6">
                        @csrf
                        <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
                        <h4 class="text-sm font-bold text-slate-700 mb-4">Record New Payment</h4>
                        <div class="grid gap-3 md:grid-cols-3">
                            <input type="number" name="amount" placeholder="Amount" class="rounded-lg border border-slate-300 p-2 text-sm" required>
                            <input type="date" name="payment_date" class="rounded-lg border border-slate-300 p-2 text-sm" required>
                            <select name="mode" class="rounded-lg border border-slate-300 p-2 text-sm">
                                <option>Cash</option>
                                <option>Bank</option>
                                <option>UPI</option>
                            </select>
                        </div>
                        <button class="mt-3 w-full rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700 transition-colors">
                            Add Payment
                        </button>
                    </form>
                    @endif
                    -->

                    <!-- Retaining commented payment history table -->
                    <!--
                    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200">
                        <table class="w-full text-sm">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="p-3 text-left font-semibold">Date</th>
                                    <th class="p-3 text-left font-semibold">Amount</th>
                                    <th class="p-3 text-left font-semibold">Mode</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($invoice->payments as $p)
                                    <tr>
                                        <td class="p-3 text-slate-600">{{ $p->payment_date }}</td>
                                        <td class="p-3 font-medium text-slate-900">INR {{ number_format($p->amount, 2) }}</td>
                                        <td class="p-3 text-slate-600">{{ $p->mode }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="p-4 text-center text-slate-400 italic">No payments yet</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    -->
                </div>

                <!-- Right Side: Financial Totals -->
                <div class="lg:col-span-1">

                    @php
                        $bill = $invoice->playBill;

                        $adultSocksTotal = $bill->adult_socks_total ?? 0;
                        $kidsSocksTotal  = $bill->kids_socks_total ?? 0;

                        $extraPackage1Total =
                            ($bill->extra_package_price_1 ?? 0)
                            *
                            ($bill->extra_package_qty_1 ?? 0);

                        $extraPackage2Total =
                            ($bill->extra_package_price_2 ?? 0)
                            *
                            ($bill->extra_package_qty_2 ?? 0);

                        $sessionAmount = $bill->package_cost ?? 0;
                    @endphp

                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="p-5 space-y-3">

                            <div class="flex justify-between">
                                <span>Children Count</span>
                                <span>{{ $invoice->customer->children_count }}</span>
                            </div>

                            <!-- <div class="flex justify-between">
                                <span>Package Price</span>
                                <span>
                                    INR {{ number_format(
                                        $invoice->subtotal / max(1,$invoice->customer->children_count),
                                        2
                                    ) }}
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span>Total</span>
                                <span>
                                    INR {{ number_format($invoice->subtotal, 2) }}
                                </span>
                            </div> -->

                            <div class="flex justify-between">
                                <span>Session Amount</span>
                                <span>
                                    INR {{ number_format($sessionAmount, 2) }}
                                </span>
                            </div>

                            @if($adultSocksTotal > 0)
                            <div class="flex justify-between">
                                <span>
                                    Adult Socks
                                    ({{ $bill->adult_socks_qty }})
                                </span>
                                <span>
                                    INR {{ number_format($adultSocksTotal, 2) }}
                                </span>
                            </div>
                            @endif

                            @if($kidsSocksTotal > 0)
                            <div class="flex justify-between">
                                <span>
                                    Kids Socks
                                    ({{ $bill->kids_socks_qty }})
                                </span>
                                <span>
                                    INR {{ number_format($kidsSocksTotal, 2) }}
                                </span>
                            </div>
                            @endif

                            @if(!empty($bill->extra_package_name_1))
                            <div class="flex justify-between">
                                <span>
                                    {{ $bill->extra_package_name_1 }}
                                    ({{ $bill->extra_package_qty_1 }})
                                </span>
                                <span>
                                    INR {{ number_format($extraPackage1Total, 2) }}
                                </span>
                            </div>
                            @endif

                                @if(!empty($bill->above2_total) && $bill->above2_total > 0)
                                <div class="flex justify-between">
                                    <span>Above 2 years Package</span>
                                    <span>INR {{ number_format($bill->above2_total, 2) }}</span>
                                </div>
                                @endif

                                @if(!empty($bill->below2_total) && $bill->below2_total > 0)
                                <div class="flex justify-between">
                                    <span>Below 2 years Package</span>
                                    <span>INR {{ number_format($bill->below2_total, 2) }}</span>
                                </div>
                                @endif

                                @if(!empty($bill->adults_total) && $bill->adults_total > 0)
                                <div class="flex justify-between">
                                    <span>Adults Package</span>
                                    <span>INR {{ number_format($bill->adults_total, 2) }}</span>
                                </div>
                                @endif

                            @if(!empty($bill->extra_package_name_2))
                            <div class="flex justify-between">
                                <span>
                                    {{ $bill->extra_package_name_2 }}
                                    ({{ $bill->extra_package_qty_2 }})
                                </span>
                                <span>
                                    INR {{ number_format($extraPackage2Total, 2) }}
                                </span>
                            </div>
                            @endif

                            <div class="flex justify-between font-semibold">
                                <span>Subtotal</span>
                                <span>
                                    INR {{ number_format($invoice->subtotal, 2) }}
                                </span>
                            </div>

                            @if($invoice->discount_amount > 0)
                            <div class="flex justify-between text-amber-600">
                                <span>
                                    Discount ({{ $invoice->discount_percent }}%)
                                </span>
                                <span>
                                    - INR {{ number_format($invoice->discount_amount, 2) }}
                                </span>
                            </div>
                            @endif

                            @if($invoice->redeemed_points > 0)
                            <div class="flex justify-between text-red-600">
                                <span>
                                    Redeemed Points
                                    ({{ $invoice->redeemed_points }})
                                </span>
                                <span>
                                    - INR {{ number_format($invoice->points_amount, 2) }}
                                </span>
                            </div>
                            @endif

                            <div class="flex justify-between text-blue-600">
                                <span>
                                    GST ({{ $invoice->gst_percentage }}%)
                                </span>
                                <span>
                                    INR {{ number_format($invoice->total_tax, 2) }}
                                </span>
                            </div>

                            <div class="border-t border-slate-200 pt-3"></div>

                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold">
                                    Grand Total
                                </span>

                                <span class="text-xl font-bold text-indigo-600">
                                    INR {{ number_format($invoice->grand_total, 2) }}
                                </span>
                            </div>
                        </div>
                        <!-- Visual decoration for total -->
                        <div class="h-1 w-full bg-indigo-600"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection