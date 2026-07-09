@extends('layouts.app')

@section('title','Sales Report')

@section('content')

<div class="mx-auto max-w-7xl space-y-6">

    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">
            Pantry Management
        </p>

        <h2 class="mt-1 text-3xl font-bold text-slate-950">
            Sales Report
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            View sales and order performance.
        </p>
    </div>

    <!-- Filter -->

    <div class="bg-white border rounded-xl p-4">

        <form method="GET">

            <div class="grid md:grid-cols-4 gap-4">

                <input
                    type="date"
                    name="from_date"
                    value="{{ request('from_date') }}"
                    class="rounded-lg border p-3">

                <input
                    type="date"
                    name="to_date"
                    value="{{ request('to_date') }}"
                    class="rounded-lg border p-3">

                <button
                    class="bg-blue-600 text-white rounded-lg">

                    Filter

                </button>

                <a href="{{ route('sales.index') }}"
                    class="bg-slate-200 rounded-lg flex items-center justify-center">

                    Reset

                </a>

            </div>

        </form>

    </div>

    <!-- Summary -->

    <div class="grid md:grid-cols-4 gap-4">

        <div class="bg-white border rounded-xl p-5">
            <p class="text-slate-500 text-sm">
                Total Orders
            </p>

            <h3 class="text-3xl font-bold mt-2">
                {{ $totalOrders }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-5">
            <p class="text-slate-500 text-sm">
                Total Sales
            </p>

            <h3 class="text-3xl font-bold text-green-600 mt-2">
                ₹{{ number_format($totalSales,2) }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-5">
            <p class="text-slate-500 text-sm">
                Completed
            </p>

            <h3 class="text-3xl font-bold text-green-600 mt-2">
                {{ $completedOrders }}
            </h3>
        </div>

        <div class="bg-white border rounded-xl p-5">
            <p class="text-slate-500 text-sm">
                Pending
            </p>

            <h3 class="text-3xl font-bold text-yellow-500 mt-2">
                {{ $pendingOrders }}
            </h3>
        </div>

    </div>

    <!-- Product Sales -->

    <div class="bg-white border rounded-xl">

        <div class="p-4 border-b">
            <h3 class="font-bold">
                Product Wise Sales
            </h3>
        </div>

        <table class="w-full">

            <thead class="bg-slate-50">

                <tr>

                    <th class="p-3 text-left">
                        Product
                    </th>

                    <th class="p-3 text-center">
                        Qty Sold
                    </th>

                    <th class="p-3 text-right">
                        Sales
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($productSales as $item)

                <tr class="border-t">

                    <td class="p-3">
                        {{ $item->product->product_name ?? '-' }}
                    </td>

                    <td class="p-3 text-center">
                        {{ $item->total_qty }}
                    </td>

                    <td class="p-3 text-right text-green-600 font-semibold">
                        ₹{{ number_format($item->total_sales,2) }}
                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <!-- Orders -->

    <div class="bg-white border rounded-xl">

        <div class="p-4 border-b">
            <h3 class="font-bold">
                Order History
            </h3>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="p-3 text-left">
                            Order No
                        </th>

                        <th class="p-3 text-left">
                            Customer
                        </th>

                        <th class="p-3 text-right">
                            Amount
                        </th>

                        <th class="p-3 text-center">
                            Status
                        </th>

                        <th class="p-3 text-center">
                            Date
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($salesOrders as $order)

                    <tr class="border-t">

                        <td class="p-3">
                            {{ $order->order_no }}
                        </td>

                        <td class="p-3">
                            {{ $order->customer->name ?? '-' }}
                        </td>

                        <td class="p-3 text-right font-semibold text-green-600">
                            ₹{{ number_format($order->total_amount,2) }}
                        </td>

                        <td class="p-3 text-center">
                            {{ $order->order_status }}
                        </td>

                        <td class="p-3 text-center">
                            {{ $order->created_at->format('d-m-Y') }}
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>
        <div class="p-4 border-t">
            {{ $salesOrders->links() }}
        </div>
    </div>
</div>

@endsection