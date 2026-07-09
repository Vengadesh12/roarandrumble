@extends('layouts.app')

@section('title', 'Create Payment')

@section('content')

<div class="mx-auto max-w-4xl rounded-2xl bg-white p-6 shadow">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Create Payment</h2>
            <p class="text-sm text-slate-500">Add a payment entry against an invoice.</p>
        </div>

        <a href="{{ route('payment.index') }}"
           class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
            Back
        </a>
    </div>

    @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('payment.store') }}">
        @csrf

        <div class="grid gap-5 md:grid-cols-2">
        <div class="mb-3 md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-slate-700">Select Invoice</label>
            <select name="invoice_id" class="w-full rounded-lg border border-slate-300 p-3" required>
                <option value="">Select Invoice</option>
                @foreach($invoices as $invoice)
                    <option value="{{ $invoice->id }}" @selected(old('invoice_id') == $invoice->id)>
                        {{ $invoice->invoice_no }}
                        (Balance: ₹ {{ number_format($invoice->balance, 2) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="mb-2 block text-sm font-medium text-slate-700">Amount</label>
            <input type="number" name="amount" step="0.01" min="0" value="{{ old('amount') }}"
                class="w-full rounded-lg border border-slate-300 p-3" required>
        </div>

        <div class="mb-3">
            <label class="mb-2 block text-sm font-medium text-slate-700">Payment Date</label>
            <input type="date" name="payment_date" value="{{ old('payment_date') }}"
                class="w-full rounded-lg border border-slate-300 p-3" required>
        </div>

        <div class="mb-3 md:col-span-2">
            <label class="mb-2 block text-sm font-medium text-slate-700">Payment Mode</label>
            <select name="mode" class="w-full rounded-lg border border-slate-300 p-3">
                <option value="">Select Option</option>
                <option value="Cash" @selected(old('mode') === 'Cash')>Cash</option>
                <option value="Bank" @selected(old('mode') === 'Bank')>Bank</option>
                <option value="UPI" @selected(old('mode') === 'UPI')>UPI</option>
            </select>
        </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button class="rounded-lg bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-700">
                Save Payment
            </button>
        </div>

    </form>

</div>

@endsection
