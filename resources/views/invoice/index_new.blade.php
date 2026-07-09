@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
<div class="rounded-2xl bg-white p-6 shadow">
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Invoices</h2>
            <p class="text-sm text-slate-500">Manage TAS Global Solutions invoice records and statuses.</p>
        </div>
        <a href="{{ route('invoice.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            + Create Invoice
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
    <table class="min-w-full">
        <thead class="bg-slate-100 text-sm text-slate-600">
            <tr>
                <th class="p-3 text-left">#</th>
                <th class="p-3 text-left">Invoice</th>
                <th class="p-3 text-left">Customer</th>
                <th class="p-3 text-left">Date</th>
                <th class="p-3 text-left">Total</th>
                <th class="p-3 text-left">Balance</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>

        <tbody class="text-sm">
            @forelse($invoices as $invoice)
                <tr class="border-t border-slate-200">
                    <td class="p-3">{{ $loop->iteration }}</td>
                    <td class="p-3 font-medium text-slate-900">{{ $invoice->invoice_no }}</td>
                    <td class="p-3">{{ $invoice->customer->name }}</td>
                    <td class="p-3">{{ \Illuminate\Support\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</td>
                    <td class="p-3 font-semibold">Rs. {{ number_format($invoice->grand_total, 2) }}</td>
                    <td class="p-3">Rs. {{ number_format($invoice->balance, 2) }}</td>
                    <td class="p-3">
                        <span class="rounded-full px-2 py-1 text-xs font-semibold
                            @if($invoice->status === 'paid') bg-emerald-100 text-emerald-700
                            @elseif($invoice->status === 'partial') bg-amber-100 text-amber-700
                            @elseif($invoice->status === 'dropped') bg-rose-100 text-rose-700
                            @else bg-slate-200 text-slate-700
                            @endif">
                            {{ ucfirst($invoice->status) }}
                        </span>
                    </td>
                    <td class="p-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('invoice.show', $invoice->id) }}" class="text-blue-600 hover:underline">
                                View
                            </a>
                            <a href="{{ route('invoice.edit', $invoice->id) }}" class="text-green-600 hover:underline">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('invoice.destroy', $invoice->id) }}" data-confirm-title="Delete this invoice?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-6 text-center text-slate-500">
                        No invoices found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
