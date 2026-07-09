@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="p-4 border-b font-semibold">
        Invoices
    </div>
    <div class="p-4 flex justify-end">
        <a href="{{ route('invoice.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">
            + Create Invoice
        </a>
    </div>

    <table class="w-full text-sm">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 text-left">#</th>
                <th class="p-3 text-left">Invoice</th>
                <th class="p-3 text-left">Customer</th>
                <th class="p-3 text-left">Date</th>
                <th class="p-3 text-left">Total</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($invoices as $invoice)
            <tr class="border-t hover:bg-gray-50">
                <td class="p-3">{{ $loop->iteration }}</td>
                <td class="p-3">{{ $invoice->invoice_no }}</td>
                <td class="p-3">{{ $invoice->customer->name }}</td>
                <td class="p-3">{{ $invoice->invoice_date }}</td>
                <td class="p-3 font-semibold">₹ {{ $invoice->grand_total }}</td>
                <td class="p-3">
                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded">
                        {{ $invoice->status }}
                    </span>
                </td>
                <td class="p-3">
                    <a href="{{ route('invoice.show', $invoice->id) }}"
                       class="text-blue-600 hover:underline">
                        View
                    </a>

                    <a href="{{ route('invoice.edit', $invoice->id) }}"
                       class="text-green-600 hover:underline">
                        Edit
                    </a>

                    <form method="POST" action="{{ route('invoice.destroy', $invoice->id) }}" class="inline" data-confirm-title="Delete this invoice?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">
                            Delete
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
