@extends('layouts.app')
@section('title','Order Details')
@section('content')

<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">
                Pantry Management
            </p>

            <h2 class="text-3xl font-bold text-slate-900">
                Order Details
            </h2>
        </div>

        <div class="flex gap-2">
            <button onclick="window.print()" class="bg-green-600 text-white px-4 py-2 rounded-lg">
                Print
            </button>

            <a href="{{ route('order.index') }}" class="border border-slate-300 px-4 py-2 rounded-lg">
                Back
            </a>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border p-5">
            <h3 class="font-bold text-lg mb-4">
                Order Information
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span>Order No</span>
                    <strong>{{ $order->order_no }}</strong>
                </div>
                <div class="flex justify-between">
                    <span>Date</span>
                    <strong>
                        {{ \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') }}
                    </strong>
                </div>

                <div class="flex justify-between">
                    <span>Status</span>

                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">
                        {{ $order->order_status }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border p-5">
            <h3 class="font-bold text-lg mb-4">
                Customer Information
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span>Name</span>
                    <strong>
                        {{ $order->customer->name ?? '-' }}
                    </strong>
                </div>

                <div class="flex justify-between">
                    <span>Mobile</span>
                    <strong>
                        {{ $order->customer->mobile ?? $order->customer->contact ?? '-' }}
                    </strong>
                </div>

                <div class="flex justify-between">
                    <span>Email</span>
                    <strong>
                        {{ $order->customer->email ?? '-' }}
                    </strong>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border p-5">
            <h3 class="font-bold text-lg mb-4">
                Payment Summary
            </h3>

            <div class="space-y-3">
                <div class="flex justify-between">
                    <span>Total Amount</span>
                    <strong class="text-green-600 text-xl">
                        ₹ {{ number_format($order->total_amount,2) }}
                    </strong>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border overflow-hidden">
        <div class="p-5 border-b">
            <h3 class="font-bold text-lg">
                Ordered Products
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="text-left px-5 py-3">
                            Product
                        </th>

                        <th class="text-center px-5 py-3">
                            Qty
                        </th>

                        <th class="text-right px-5 py-3">
                            Price
                        </th>

                        <th class="text-right px-5 py-3">
                            Subtotal
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($order->items as $item)
                    <tr class="border-t">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                @if($item->product->image)

                                <img src="{{ asset('uploads/pantry-products/'.$item->product->image) }}"
                                    class="h-12 w-12 rounded-lg object-cover border">

                                @endif
                                <span>
                                    {{ $item->product->product_name }}
                                </span>
                            </div>
                        </td>

                        <td class="text-center px-5 py-4">
                            {{ $item->qty }}
                        </td>

                        <td class="text-right px-5 py-4">
                            ₹ {{ number_format($item->price,2) }}
                        </td>
                        <td class="text-right px-5 py-4 font-semibold">
                            ₹ {{ number_format($item->subtotal,2) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr class="bg-slate-50 border-t">
                        <td colspan="3" class="text-right px-5 py-4 font-bold">
                            Grand Total
                        </td>

                        <td class="text-right px-5 py-4 font-bold text-green-600">
                            ₹ {{ number_format($order->total_amount,2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

@endsection