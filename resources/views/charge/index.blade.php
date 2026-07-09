@extends('layouts.app')

@section('title', 'Charges')

@section('content')
<div class="rounded-2xl bg-white p-6 shadow">
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Charges</h2>
            <p class="text-sm text-slate-500">Manage invoice and logistics charge definitions.</p>
        </div>

        <a href="{{ route('charge.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            + Add Charge
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-slate-100 text-sm text-slate-600">
                <tr>
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Charge Name</th>
                    <th class="p-3 text-left">Type</th>
                </tr>
            </thead>

            <tbody class="text-sm">
                @forelse($charges as $charge)
                    <tr class="border-t border-slate-200">
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3 font-medium text-slate-900">{{ $charge->name }}</td>
                        <td class="p-3">{{ ucfirst($charge->type) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-6 text-center text-slate-500">No charges found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
