@extends('layouts.app')

@section('title', 'Edit Invoice')

@section('content')
<div class="mx-auto max-w-5xl overflow-hidden rounded-2xl bg-white shadow-lg">
    <div class="bg-slate-900 px-6 py-5 text-white">
        <div class="mt-2 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 class="text-2xl font-bold">Edit Invoice</h2>
            </div>
            <a href="{{ route('invoice.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-600 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                Back
            </a>
        </div>
    </div>

    <div class="p-6">
        @if(session('success'))
            <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-800">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('invoice.update', $invoice->id) }}">
            @csrf
            @method('PUT')

            <div class="grid gap-5 md:grid-cols-4">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Invoice No</label>
                    <input type="text" value="{{ $invoice->invoice_no }}" class="w-full rounded-lg border border-slate-300 bg-slate-100 p-3 text-slate-700" readonly>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Invoice Date</label>
                    <input type="date" name="invoice_date" value="{{ old('invoice_date', \Illuminate\Support\Carbon::parse($invoice->invoice_date)->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 p-3" required>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Customer</label>
                    <select name="customer_id" class="w-full rounded-lg border border-slate-300 p-3" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id', $invoice->customer_id) == $customer->id)>{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                    <select name="status" class="w-full rounded-lg border border-slate-300 p-3" required>
                        @foreach(['pending', 'partial', 'paid', 'dropped'] as $status)
                            <option value="{{ $status }}" @selected(old('status', $invoice->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-8">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-900">Invoice Items</h3>
                    <button type="button" id="add-item" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700">+ Add Item</button>
                </div>

                <div class="overflow-hidden rounded-xl border border-slate-200">
                    <div class="grid grid-cols-12 gap-3 bg-slate-100 px-4 py-3 text-sm font-semibold text-slate-600">
                        <div class="col-span-6">Description</div>
                        <div class="col-span-2 text-center">Qty</div>
                        <div class="col-span-2 text-center">Rate</div>
                        <div class="col-span-2 text-right">Line Total</div>
                    </div>

                    <div id="items" class="divide-y divide-slate-200">
                        @php
                            $items = old('items', $invoice->items->map(function ($item) {
                                return [
                                    'description' => $item->description,
                                    'qty' => $item->qty,
                                    'rate' => $item->rate,
                                ];
                            })->toArray());
                        @endphp

                        @foreach($items as $index => $item)
                            <div class="grid grid-cols-12 gap-3 px-4 py-3 invoice-item-row">
                                <input type="text" name="items[{{ $index }}][description]" value="{{ $item['description'] ?? '' }}" placeholder="Freight, handling, export documentation..." class="col-span-12 rounded-lg border border-slate-300 p-3 md:col-span-6" required>
                                <input type="number" step="0.01" min="0.01" name="items[{{ $index }}][qty]" value="{{ $item['qty'] ?? '' }}" placeholder="Qty" class="col-span-4 rounded-lg border border-slate-300 p-3 text-center md:col-span-2" required>
                                <input type="number" step="0.01" min="0" name="items[{{ $index }}][rate]" value="{{ $item['rate'] ?? '' }}" placeholder="Rate" class="col-span-4 rounded-lg border border-slate-300 p-3 text-center md:col-span-2" required>
                                <div class="col-span-4 flex items-center justify-end rounded-lg bg-slate-50 px-3 text-sm font-semibold text-slate-700 md:col-span-2 line-total">INR 0.00</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 md:col-start-3">
                    <div class="flex items-center justify-between py-1 text-sm text-slate-600">
                        <span>Subtotal</span>
                        <span id="subtotal">INR 0.00</span>
                    </div>
                    <div class="flex items-center justify-between py-1 text-sm text-slate-600">
                        <span>Tax (18%)</span>
                        <span id="tax-total">INR 0.00</span>
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-slate-200 pt-3 text-base font-bold text-slate-900">
                        <span>Grand Total</span>
                        <span id="grand-total">INR 0.00</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button class="rounded-lg bg-emerald-600 px-5 py-3 font-semibold text-white hover:bg-emerald-700">Update Invoice</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let i = {{ count($items) }};

    function addItem() {
        let html = `
        <div class="grid grid-cols-12 gap-3 px-4 py-3 invoice-item-row">
            <input type="text" name="items[${i}][description]" class="col-span-12 rounded-lg border border-slate-300 p-3 md:col-span-6" placeholder="Freight, handling, export documentation..." required>
            <input type="number" step="0.01" min="0.01" name="items[${i}][qty]" class="col-span-4 rounded-lg border border-slate-300 p-3 text-center md:col-span-2" placeholder="Qty" required>
            <input type="number" step="0.01" min="0" name="items[${i}][rate]" class="col-span-4 rounded-lg border border-slate-300 p-3 text-center md:col-span-2" placeholder="Rate" required>
            <div class="col-span-4 flex items-center justify-end rounded-lg bg-slate-50 px-3 text-sm font-semibold text-slate-700 md:col-span-2 line-total">INR 0.00</div>
        </div>`;

        document.getElementById('items').insertAdjacentHTML('beforeend', html);
        attachItemListeners();
        handleItemChange();
        i++;
    }

    function attachItemListeners() {
        document.querySelectorAll('#items input').forEach(function(input) {
            input.removeEventListener('input', handleItemChange);
            input.addEventListener('input', handleItemChange);
        });
    }

    function handleItemChange() {
        let subtotal = 0;

        document.querySelectorAll('.invoice-item-row').forEach(function(row) {
            let qtyInput = row.querySelector('input[name*="[qty]"]');
            let rateInput = row.querySelector('input[name*="[rate]"]');
            let lineTotalEl = row.querySelector('.line-total');

            let qty = qtyInput ? parseFloat(qtyInput.value) : 0;
            let rate = rateInput ? parseFloat(rateInput.value) : 0;
            let lineTotal = (!isNaN(qty) && !isNaN(rate)) ? qty * rate : 0;

            subtotal += lineTotal;
            lineTotalEl.textContent = `INR ${lineTotal.toFixed(2)}`;
        });

        let tax = subtotal * 0.18;
        let grandTotal = subtotal + tax;

        document.querySelector('#subtotal').textContent = `INR ${subtotal.toFixed(2)}`;
        document.querySelector('#tax-total').textContent = `INR ${tax.toFixed(2)}`;
        document.querySelector('#grand-total').textContent = `INR ${grandTotal.toFixed(2)}`;
    }

    function initInvoiceEditForm() {
        document.getElementById('add-item').addEventListener('click', addItem);
        attachItemListeners();
        handleItemChange();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initInvoiceEditForm);
    } else {
        initInvoiceEditForm();
    }
</script>
@endpush
