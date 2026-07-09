@extends(auth('staff')->check() ? 'layouts.staff' : 'layouts.app')

@section('title', 'Billing & Payments')

@section('content')
@php
    $isStaff = auth('staff')->check();
@endphp
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600">Billing & Payments</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Cashier Desk</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">Create play-session bills, apply discounts, collect payment, and share invoice details on WhatsApp.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="{{ route($isStaff ? 'staff.customer.create' : 'customer.create') }}" class="inline-flex items-center justify-center rounded-lg border bg-green-600 border-slate-300 px-4 py-2.5 text-sm font-semibold text-white hover:text-slate-700 hover:bg-slate-50">Add Customer</a>
            <a href="{{ route($isStaff ? 'staff.session.index' : 'session.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Sessions</a>
            <a href="{{ route($isStaff ? 'staff.session.create' : 'session.create') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Start Session</a>
        </div>
    </div>

    <!-- <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Bills Generated</p>
            <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['total_bills'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Collection</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">Rs. {{ number_format($stats['collection'], 2) }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cash</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">Rs. {{ number_format($stats['cash'], 2) }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">UPI / Card</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">Rs. {{ number_format($stats['digital'], 2) }}</p>
        </div>
    </div> -->

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error') || $errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-800">{{ session('error') ?? $errors->first() }}</div>
    @endif

    <!-- <div class="grid gap-6 xl:grid-cols-[1fr_420px]">
        <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-5">
                <h3 class="text-lg font-semibold text-slate-950">New Bill</h3>
                <p class="text-sm text-slate-500">Select a session and the bill will calculate automatically.</p>
            </div>

            <form method="POST" action="{{ route($isStaff ? 'staff.billing.store' : 'billing.store') }}" class="p-5">
                @csrf
                <div class="grid gap-5 lg:grid-cols-2">
                    <div class="lg:col-span-2">
                        <label for="session_id" class="mb-1 block text-sm font-medium text-slate-700">Session</label>
                        <select id="session_id" name="session_id" class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" required>
                            <option value="">Select session to bill</option>
                            @foreach($sessions as $session)
                                @php
                                    $end = \Carbon\Carbon::parse($session->end_time);
                                    $actual = $session->actual_end_time ? \Carbon\Carbon::parse($session->actual_end_time) : now();
                                    $extraMinutes = $actual->gt($end) ? (int) ceil($end->diffInSeconds($actual) / 60) : 0;
                                    $rate = ($session->package && $session->package->duration > 0) ? ($session->package->price / $session->package->duration) : 0;
                                    $extraAmount = round($extraMinutes * $rate, 2);
                                @endphp
                                <option value="{{ $session->id }}"
                                    data-customer="{{ $session->customer->name ?? '-' }}"
                                    data-mobile="{{ $session->customer->contact ?? '' }}"
                                    data-package="{{ $session->package->name ?? '-' }}"
                                    data-package-cost="{{ $session->package->price ?? 0 }}"
                                    data-extra-minutes="{{ $extraMinutes }}"
                                    data-extra-amount="{{ $extraAmount }}"
                                    data-start="{{ \Carbon\Carbon::parse($session->start_time)->format('d M, h:i A') }}"
                                    data-end="{{ \Carbon\Carbon::parse($session->end_time)->format('d M, h:i A') }}"
                                    {{ $session->playBill ? 'disabled' : '' }}>
                                    #{{ $session->id }} - {{ $session->customer->name ?? '-' }} - {{ $session->package->name ?? '-' }} {{ $session->playBill ? '(Billed)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="discount_percent" class="mb-1 block text-sm font-medium text-slate-700">Discount (%)</label>
                        <input id="discount_percent" name="discount_percent" type="number" min="0" max="100" step="0.01" value="0" class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Payment Mode</label>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="payment-option cursor-pointer rounded-lg border border-slate-300 px-3 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                <input type="radio" name="payment_mode" value="cash" class="sr-only" checked>
                                Cash
                            </label>
                            <label class="payment-option cursor-pointer rounded-lg border border-slate-300 px-3 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                <input type="radio" name="payment_mode" value="upi" class="sr-only">
                                UPI
                            </label>
                            <label class="payment-option cursor-pointer rounded-lg border border-slate-300 px-3 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                <input type="radio" name="payment_mode" value="card" class="sr-only">
                                Card
                            </label>
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="notes" class="mb-1 block text-sm font-medium text-slate-700">Notes</label>
                        <textarea id="notes" name="notes" rows="3" class="w-full rounded-lg border border-slate-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"></textarea>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 md:grid-cols-3">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Package Cost</p>
                        <p id="previewPackage" class="mt-2 text-xl font-bold text-slate-950">Rs. 0.00</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Extra Time</p>
                        <p id="previewExtra" class="mt-2 text-xl font-bold text-red-600">0 min / Rs. 0.00</p>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Discount</p>
                        <p id="previewDiscount" class="mt-2 text-xl font-bold text-amber-600">Rs. 0.00</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col gap-3 rounded-lg border border-emerald-200 bg-emerald-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Payable Amount</p>
                        <p id="previewTotal" class="mt-1 text-3xl font-bold text-emerald-700">Rs. 0.00</p>
                    </div>
                    <button class="rounded-lg bg-emerald-600 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-700">
                        Generate Bill
                    </button>
                </div>
            </form>
        </section>

        <aside class="rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 p-5">
                <h3 class="text-lg font-semibold text-slate-950">Invoice Preview</h3>
                <p class="text-sm text-slate-500">Live preview before bill generation.</p>
            </div>
            <div class="p-5">
                <div class="rounded-lg border border-slate-200 p-4">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Roar & Rumble</p>
                            <h4 class="mt-1 text-xl font-bold text-slate-950">Play Invoice</h4>
                        </div>
                        <span id="previewMode" class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">CASH</span>
                    </div>

                    <div class="mt-5 space-y-3 text-sm">
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Customer</span><span id="previewCustomer" class="font-semibold text-slate-900">-</span></div>
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Mobile</span><span id="previewMobile" class="font-semibold text-slate-900">-</span></div>
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Package</span><span id="previewPackageName" class="font-semibold text-slate-900">-</span></div>
                        <div class="flex justify-between gap-4"><span class="text-slate-500">Start</span><span id="previewStart" class="font-semibold text-slate-900">-</span></div>
                        <div class="flex justify-between gap-4"><span class="text-slate-500">End</span><span id="previewEnd" class="font-semibold text-slate-900">-</span></div>
                    </div>

                    <div class="mt-5 border-t border-slate-200 pt-4 text-sm">
                        <div class="flex justify-between py-1"><span class="text-slate-500">Package</span><span id="receiptPackage">Rs. 0.00</span></div>
                        <div class="flex justify-between py-1"><span class="text-slate-500">Extra</span><span id="receiptExtra">Rs. 0.00</span></div>
                        <div class="flex justify-between py-1"><span class="text-slate-500">Discount</span><span id="receiptDiscount">- Rs. 0.00</span></div>
                        <div class="mt-3 flex justify-between border-t border-slate-200 pt-3 text-base font-bold"><span>Total</span><span id="receiptTotal" class="text-emerald-600">Rs. 0.00</span></div>
                    </div>
                </div>
            </div>
        </aside>
    </div> -->

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-950">Recent Bills</h3>
                <p class="text-sm text-slate-500">Generated invoices and WhatsApp sharing.</p>
            </div>
        </div>

        <div class="grid gap-4 p-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse($bills as $bill)
                @php
                    $message = "Roar & Rumble Invoice\n";
                    $message .= "Bill: {$bill->bill_no}\n";
                    $message .= "Customer: ".($bill->customer->name ?? '-')."\n";
                    $message .= "Package: ".($bill->session->package->name ?? '-')."\n";
                    $message .= "Package Cost: Rs. ".number_format($bill->package_cost, 2)."\n";
                    $message .= "Extra Time: {$bill->extra_minutes} min (Rs. ".number_format($bill->extra_amount, 2).")\n";
                    $message .= "Discount: {$bill->discount_percent}% (Rs. ".number_format($bill->discount_amount, 2).")\n";
                    $message .= "Total Paid: Rs. ".number_format($bill->total_amount, 2)."\n";
                    $message .= "Payment Mode: ".strtoupper($bill->payment_mode);
                    $phone = preg_replace('/\D+/', '', $bill->customer->contact ?? '');
                    $waUrl = 'https://wa.me/'.($phone ?: '').'?text='.rawurlencode($message);
                @endphp
                <article class="rounded-lg border border-slate-200 p-4 hover:border-slate-300">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold text-slate-950">{{ $bill->bill_no }}</p>
                            <p class="text-xs text-slate-500">{{ optional($bill->paid_at)->format('d M Y, h:i A') }}</p>
                        </div>
                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">{{ strtoupper($bill->payment_mode) }}</span>
                    </div>

                    <div class="mt-4">
                        <p class="font-medium text-slate-900">{{ $bill->customer->name ?? '-' }}</p>
                        <p class="text-xs text-slate-500">{{ $bill->customer->contact ?? '' }}</p>
                        <p class="mt-1 text-xs text-slate-500">Created by: {{ $bill->creator->name ?? 'Admin' }}</p>
                    </div>

                    <div class="mt-4 grid gap-2 text-sm">
                        <div class="flex justify-between"><span class="text-slate-500">Package</span><span>Rs. {{ number_format($bill->package_cost, 2) }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Extra</span><span>{{ $bill->extra_minutes }} min / Rs. {{ number_format($bill->extra_amount, 2) }}</span></div>
                        <div class="flex justify-between"><span class="text-slate-500">Discount</span><span>{{ $bill->discount_percent }}%</span></div>
                        <div class="flex justify-between border-t border-slate-200 pt-2 font-bold"><span>Total</span><span class="text-emerald-600">Rs. {{ number_format($bill->total_amount, 2) }}</span></div>
                    </div>

                    <div class="mt-4 grid gap-2 sm:grid-cols-2">
                        @if($bill->invoice_id && ! $isStaff)
                            <a href="{{ route('invoice.show', $bill->invoice_id) }}" class="inline-flex items-center justify-center rounded-lg border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-50">View Invoice</a>
                        @endif
                        <a href="{{ $waUrl }}" target="_blank" class="inline-flex items-center justify-center rounded-lg border border-emerald-200 px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-50">Share on WhatsApp</a>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-lg border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">
                    No bills generated yet.
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const sessionSelect = document.getElementById('session_id');
    const discountInput = document.getElementById('discount_percent');
    const paymentInputs = document.querySelectorAll('[name="payment_mode"]');
    const paymentOptions = document.querySelectorAll('.payment-option');

    function money(value) {
        return 'Rs. ' + Number(value || 0).toFixed(2);
    }

    function selectedPaymentMode() {
        return document.querySelector('[name="payment_mode"]:checked')?.value || 'cash';
    }

    function paintPaymentOptions() {
        paymentOptions.forEach(label => {
            const input = label.querySelector('input');
            const active = input.checked;
            label.classList.toggle('border-blue-500', active);
            label.classList.toggle('bg-blue-50', active);
            label.classList.toggle('text-blue-700', active);
        });
    }

    function updatePreview() {
        const selected = sessionSelect.options[sessionSelect.selectedIndex];
        const packageCost = Number(selected?.dataset.packageCost || 0);
        const extraMinutes = Number(selected?.dataset.extraMinutes || 0);
        const extraAmount = Number(selected?.dataset.extraAmount || 0);
        const discountPercent = Number(discountInput.value || 0);
        const subtotal = packageCost + extraAmount;
        const discount = subtotal * (discountPercent / 100);
        const total = Math.max(0, subtotal - discount);
        const mode = selectedPaymentMode().toUpperCase();

        document.getElementById('previewPackage').textContent = money(packageCost);
        document.getElementById('previewExtra').textContent = `${extraMinutes} min / ${money(extraAmount)}`;
        document.getElementById('previewDiscount').textContent = money(discount);
        document.getElementById('previewTotal').textContent = money(total);
        document.getElementById('previewMode').textContent = mode;

        document.getElementById('previewCustomer').textContent = selected?.dataset.customer || '-';
        document.getElementById('previewMobile').textContent = selected?.dataset.mobile || '-';
        document.getElementById('previewPackageName').textContent = selected?.dataset.package || '-';
        document.getElementById('previewStart').textContent = selected?.dataset.start || '-';
        document.getElementById('previewEnd').textContent = selected?.dataset.end || '-';

        document.getElementById('receiptPackage').textContent = money(packageCost);
        document.getElementById('receiptExtra').textContent = money(extraAmount);
        document.getElementById('receiptDiscount').textContent = '- ' + money(discount);
        document.getElementById('receiptTotal').textContent = money(total);
        paintPaymentOptions();
    }

    sessionSelect.addEventListener('change', updatePreview);
    discountInput.addEventListener('input', updatePreview);
    paymentInputs.forEach(input => input.addEventListener('change', updatePreview));
    updatePreview();
});
</script>
@endpush
