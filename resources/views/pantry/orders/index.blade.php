@extends('layouts.app')
@section('title','Food Orders')
@section('content')

<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-orange-600">
                Pantry Management
            </p>

            <h2 class="mt-1 text-3xl font-bold text-slate-950">
                Food Orders
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Manage customer food orders.
            </p>
        </div>

        <a href="{{ route('order.create') }}" class="inline-flex items-center rounded-lg bg-orange-600 px-5 py-3 text-sm font-semibold text-white hover:bg-orange-700">
            + Create
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="p-4 border-b border-slate-200">
            <!--<form method="GET">-->
            <!--    <div class="flex gap-3">-->
            <!--        <input type="text" name="search"  value="{{ request('search') }}" placeholder="Search Order No, Customer, Mobile..." class="flex-1 rounded-lg border border-slate-300 px-4 py-2">-->
            <!--        <button class="rounded-lg bg-blue-600 px-4 py-2 text-white">-->
            <!--            Search-->
            <!--        </button>-->
            <!--    </div>-->
            <!--</form>-->
            
            <form method="GET" id="searchForm">
    <div class="flex gap-3">
        <input
            type="text"
            name="search"
            id="search"
            value="{{ request('search') }}"
            placeholder="Search Order No, Customer, Mobile..."
            class="flex-1 rounded-lg border border-slate-300 px-4 py-2">

        <button class="rounded-lg bg-blue-600 px-4 py-2 text-white">
            Search
        </button>
    </div>
</form>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase">
                            Order No
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-bold uppercase">
                            Customer
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-bold uppercase">
                            Mobile
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-bold uppercase">
                            Amount
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-bold uppercase">
                            Status
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-bold uppercase">
                            Date
                        </th>

                        <th class="px-6 py-3 text-center text-xs font-bold uppercase">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 font-semibold text-orange-600">
                            {{ $order->order_no }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $order->customer->name ?? '-' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $order->customer->contact ?? '-' }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-green-600">
                            ₹ {{ number_format($order->total_amount,2) }}
                        </td>

                        <td class="px-3 py-2">
                            @if(in_array($order->order_status, ['Completed', 'Cancelled']))
                                @if($order->order_status == 'Completed')
                                    <span class="inline-flex rounded-lg bg-green-100 px-3 py-2 text-sm font-semibold text-green-700">
                                        Delivered
                                    </span>
                                @else
                                    <span class="inline-flex rounded-lg bg-red-100 px-3 py-2 text-sm font-semibold text-red-700">
                                        Cancelled
                                    </span>
                                @endif

                            @else
                                <form method="POST" action="{{ route('order.status.update',$order->id) }}">
                                    @csrf
                                    <select name="order_status" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium">
                                        <option value="Pending"
                                            {{ $order->order_status == 'Pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>

                                        <option value="Preparing"
                                            {{ $order->order_status == 'Preparing' ? 'selected' : '' }}>
                                            Preparing
                                        </option>

                                        <option value="Completed">
                                            Delivered
                                        </option>

                                        <option value="Cancelled">
                                            Cancelled
                                        </option>
                                    </select>
                                </form>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            {{ $order->created_at->format('d-m-Y h:i A') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('order.show',$order->id) }}" class="bg-blue-100 text-blue-700 px-3 py-1.5 text-xs rounded-lg hover:bg-blue-200">
                                    View
                                </a>
                                <form method="POST" action="{{ route('order.destroy',$order->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-100 text-red-700 px-3 py-1.5 text-xs rounded-lg hover:bg-red-200">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty

                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                            No Orders Found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let timer;
        
            document.getElementById('search').addEventListener('keyup', function () {
                clearTimeout(timer);
                timer = setTimeout(function () {
                    document.getElementById('searchForm').submit();
                }, 500);
            });
        });
    </script>
@endpush
