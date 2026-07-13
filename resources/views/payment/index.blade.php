@extends('layouts.app')

@section('title', 'Payments')

@section('content')

<div class="rounded-2xl bg-white p-6 shadow">

    <div class="mb-4 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Payments</h2>
            <p class="text-sm text-slate-500">Track invoice collections and payment modes.</p>
        </div>

        <a href="{{ route('payment.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            + Add Payment
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full">
        <thead class="bg-slate-100 text-sm text-slate-600">
            <tr>
                <th class="p-3 text-left">#</th>
                <th class="p-3 text-left">Invoice No</th>
                <th class="p-3 text-left">Customer</th>
                <th class="p-3 text-left">Amount</th>
                <th class="p-3 text-left">Payment Date</th>
                <th class="p-3 text-left">Mode</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>

        <tbody class="text-sm">
            @forelse($payments as $payment)
                <tr class="border-t border-slate-200">
                    <td class="p-3">{{ $loop->iteration }}</td>

                    <td class="p-3 font-medium text-slate-900">
                        {{ $payment->invoice->invoice_no }}
                    </td>

                    <td class="p-3">
                        {{ $payment->invoice->customer->name }}
                    </td>

                    <td class="p-3">
                        ₹ {{ number_format($payment->amount, 2) }}
                    </td>

                    <td class="p-3">
                        {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}
                    </td>

                    <td class="p-3">
                        {{ $payment->mode ?: '-' }}
                    </td>
                    <td class="p-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('payment.edit', $payment->id) }}" class="text-blue-600 hover:underline">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('payment.destroy', $payment->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline"
                                    data-confirm="Delete this payment?" data-confirm-button="Yes, delete">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-6 text-center text-slate-500">No payments found.</td>
                </tr>
            @endforelse
        </tbody>
        </table>
    </div>

</div>

@endsection
