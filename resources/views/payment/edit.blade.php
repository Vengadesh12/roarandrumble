@extends('layouts.app')

@section('title', 'Edit Payment')

@section('content')
<div class="mx-auto max-w-4xl rounded-2xl bg-white p-6 shadow">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Edit Payment</h2>
            <p class="text-sm text-slate-500">Update an existing payment entry.</p>
        </div>
        <a href="{{ route('payment.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
            Back
        </a>
    </div>

    @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-800">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('payment.update', $payment->id) }}">
        @csrf
        @method('PUT')

        <div class="grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-700">Invoice</label>
                <input type="text" value="{{ $payment->invoice->invoice_no }}" class="w-full rounded-lg border border-slate-300 bg-slate-100 p-3 text-slate-700" readonly>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Amount</label>
                <input type="number" name="amount" step="0.01" min="0" value="{{ old('amount', $payment->amount) }}" class="w-full rounded-lg border border-slate-300 p-3" required>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Payment Date</label>
                <input type="date" name="payment_date" value="{{ old('payment_date', $payment->payment_date) }}" class="w-full rounded-lg border border-slate-300 p-3" required>
            </div>

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-700">Payment Mode</label>
                <select name="mode" class="w-full rounded-lg border border-slate-300 p-3">
                    <option value="Cash" @selected(old('mode', $payment->mode) === 'Cash')>Cash</option>
                    <option value="Bank" @selected(old('mode', $payment->mode) === 'Bank')>Bank</option>
                    <option value="UPI" @selected(old('mode', $payment->mode) === 'UPI')>UPI</option>
                </select>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button class="rounded-lg bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-700">
                Update Payment
            </button>
        </div>
    </form>
</div>
@endsection
