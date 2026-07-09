@extends('layouts.app')

@section('title', 'Outstanding Amounts')

@section('content')
<div class="rounded-2xl bg-white p-6 shadow">
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Outstanding Amounts</h2>
            <p class="text-sm text-slate-500">Manage customer outstanding amounts.</p>
        </div>
        <a href="{{ route('customer.index') }}" class="inline-flex rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            Back
        </a>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-800">{{ $errors->first() }}</div>
    @endif

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-slate-100 text-sm text-slate-600">
                <tr>
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Customer</th>
                    <th class="p-3 text-left">Outstanding</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach($customers as $customer)
                    <tr class="border-t border-slate-200">
                        <td class="p-3 align-top">{{ $loop->iteration }}</td>
                        <td class="p-3 align-top">{{ $customer->name }}</td>
                        <td class="px-4 py-4 align-top">
                            {{ $customer->ledger ? number_format($customer->ledger->balance, 2) : 0 }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

