@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl rounded-2xl bg-white p-6 shadow">

    <!-- HEADER -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Extra Time & Credits</h2>
            <p class="text-sm text-slate-500">
                View overtime charges, used time, and earned credits.
            </p>
        </div>

        <a href="{{ route('session.index') }}"
           class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
            Back
        </a>
    </div>

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full">

            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-left">S.No</th>
                    <th class="p-3 text-left">Customer</th>
                    <th class="p-3 text-left">Package</th>
                    <th class="p-3 text-left">Used</th>
                    <th class="p-3 text-left">Extra Time</th>
                    <th class="p-3 text-left">Extra Charge</th>
                    <th class="p-3 text-left">Credit Earned</th>
                </tr>
            </thead>

            <tbody>
            @forelse($sessions as $s)

            @php
                $times = $s->calculateTimes();
            @endphp

            <tr class="border-t hover:bg-slate-50">
                <td class="px-4 py-4">
                    <div class="font-semibold text-slate-950">{{ $loop->iteration }}</div>
                </td>

                <!-- CUSTOMER -->
                <td class="p-3 font-medium text-slate-800">
                    {{ $s->customer->name }}
                </td>

                <!-- PACKAGE -->
                <td class="p-3 text-slate-600">
                    {{ $s->package->name }}
                </td>

                <!-- USED -->
                <td class="p-3 text-blue-600 font-semibold">
                    {{ floor($times['used'] / 60) }} mins
                </td>

                <!-- EXTRA TIME -->
                <td class="p-3">
                    @if($times['extra'] > 0)
                        <span class="text-red-600 font-semibold">
                            +{{ ceil($times['extra'] / 60) }} mins
                        </span>
                    @else
                        <span class="text-slate-400">-</span>
                    @endif
                </td>

                <!-- EXTRA CHARGE -->
                <td class="p-3">
                    @if($s->extra_amount > 0)
                        <span class="font-semibold text-red-500">
                            ₹{{ number_format($s->extra_amount, 2) }}
                        </span>
                    @else
                        <span class="text-green-600 font-medium">₹0</span>
                    @endif
                </td>

                <!-- CREDIT -->
                <td class="p-3">
                    @if($times['remaining'] > 0)
                        <span class="text-green-600 font-semibold">
                            +{{ floor($times['remaining'] / 60) }} mins
                        </span>
                    @else
                        <span class="text-slate-400">-</span>
                    @endif
                </td>

            </tr>

            @empty
            <tr>
                <td colspan="6" class="p-6 text-center text-slate-500">
                    No completed sessions found.
                </td>
            </tr>
            @endforelse

            </tbody>
        </table>
    </div>

</div>
@endsection