@extends('layouts.app')

@section('title', 'Loyalty Points')

@section('content')
@php
    $totalBalance = $customers->sum('loyalty_points');
    $totalEarned = $customers->sum('total_earned_points');
    $totalRedeemed = $customers->sum('total_redeemed_points');
@endphp

<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-600">Loyalty & Rewards</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Reward Points</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">Track earned points, redeemed points, balance points, and manual redemptions for discounts or time extensions.</p>
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Balance Points</p>
            <p class="mt-2 text-3xl font-bold text-indigo-600">{{ $totalBalance }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Earned</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $totalEarned }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Redeemed</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $totalRedeemed }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error') || $errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-800">{{ session('error') ?? $errors->first() }}</div>
    @endif

    <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4">
            <h3 class="text-lg font-semibold text-slate-950">Customer Point Ledger</h3>
            <p class="text-sm text-slate-500">Visits earn points automatically when sessions are completed.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">S.No</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Balance</th>
                        <th class="px-4 py-3 text-left">Earned</th>
                        <th class="px-4 py-3 text-left">Redeemed</th>
                        <th class="px-4 py-3 text-right">Redeem</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($customers as $c)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $loop->iteration }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $c->name }}</div>
                                <div class="text-xs text-slate-500">{{ $c->contact }}</div>
                            </td>
                            <td class="px-4 py-4"><span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">{{ $c->loyalty_points }} pts</span></td>
                            <td class="px-4 py-4 text-emerald-700">{{ $c->total_earned_points }}</td>
                            <td class="px-4 py-4 text-amber-700">{{ $c->total_redeemed_points }}</td>
                            <td class="px-4 py-4">
                                <form method="POST" action="{{ route('loyalty.redeem', $c->id) }}" class="flex justify-end gap-2">
                                    @csrf
                                    <input type="number" min="1" max="{{ $c->loyalty_points }}" name="points" class="w-24 rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Points">
                                    <button class="rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700">Redeem</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">No customers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
