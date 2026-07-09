@extends('layouts.app')

@section('title', 'Play Time Packages')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600">Package Management</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Play Time Packages</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">Create one hour, two hour, or custom play packages with price, duration, optional grace time, and availability.</p>
        </div>
        <a href="{{ route('package.create') }}" class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">
            Add Package
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Packages</p>
            <p class="mt-2 text-3xl font-bold text-slate-950">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Enabled</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['active'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Disabled</p>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ $stats['disabled'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Average Price</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">Rs. {{ number_format($stats['avg_price'], 2) }}</p>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif

    <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4">
            <h3 class="text-lg font-semibold text-slate-950">Package List</h3>
            <p class="text-sm text-slate-500">Only enabled packages are available while starting a session.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">S.No</th>
                        <th class="px-4 py-3 text-left">Package</th>
                        <th class="px-4 py-3 text-left">Duration</th>
                        <th class="px-4 py-3 text-left">Grace</th>
                        <th class="px-4 py-3 text-left">Price</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($packages as $p)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $loop->iteration }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $p->name }}</div>
                                <div class="text-xs text-slate-500">{{ $p->duration >= 120 ? 'Long play' : ($p->duration >= 60 ? 'Standard play' : 'Short/custom play') }}</div>
                            </td>
                            <td class="px-4 py-4 font-medium text-slate-800">{{ $p->duration }} min</td>
                            <td class="px-4 py-4">{{ $p->grace_time ?? 0 }} min</td>
                            <td class="px-4 py-4 font-semibold text-slate-950">Rs. {{ number_format($p->price, 2) }}</td>
                            <td class="px-4 py-4">
                                @if($p->is_active)
                                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Enabled</span>
                                @else
                                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">Disabled</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('package.edit', $p->id) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                    <form method="POST" action="{{ route('package.destroy', $p->id) }}" data-confirm-title="Delete this package?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">No packages found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
