@extends('layouts.app')

@section('title', isset($package) ? 'Edit Package' : 'Create Package')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-600">Package Setup</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">{{ isset($package) ? 'Edit Package' : 'Create Package' }}</h2>
            <p class="mt-2 text-sm text-slate-500">Define duration, price, optional grace time, and whether this package can be selected at entry.</p>
        </div>
        <a href="{{ route('package.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Back
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-800">{{ $errors->first() }}</div>
    @endif

    <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-5 grid gap-3 sm:grid-cols-3">
            <button type="button" class="preset rounded-lg border border-slate-300 px-4 py-3 text-left hover:border-emerald-500 hover:bg-emerald-50" data-name="1 Hour" data-duration="60">
                <span class="block font-semibold text-slate-950">1 Hour</span>
                <span class="text-sm text-slate-500">60 minutes</span>
            </button>
            <button type="button" class="preset rounded-lg border border-slate-300 px-4 py-3 text-left hover:border-emerald-500 hover:bg-emerald-50" data-name="2 Hours" data-duration="120">
                <span class="block font-semibold text-slate-950">2 Hours</span>
                <span class="text-sm text-slate-500">120 minutes</span>
            </button>
            <button type="button" class="preset rounded-lg border border-slate-300 px-4 py-3 text-left hover:border-emerald-500 hover:bg-emerald-50" data-name="Custom Package" data-duration="">
                <span class="block font-semibold text-slate-950">Custom</span>
                <span class="text-sm text-slate-500">Set your own duration</span>
            </button>
        </div>

        <form method="POST" action="{{ isset($package) ? route('package.update', $package->id) : route('package.store') }}">
            @csrf
            @if(isset($package))
                @method('PUT')
            @endif

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Package Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $package->name ?? '') }}" class="w-full rounded-lg border border-slate-300 p-3 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" placeholder="1 Hour / 2 Hours / Custom" required>
                </div>
                <div>
                    <label for="duration" class="mb-1 block text-sm font-medium text-slate-700">Duration (Minutes)</label>
                    <input id="duration" type="number" min="1" name="duration" value="{{ old('duration', $package->duration ?? '') }}" class="w-full rounded-lg border border-slate-300 p-3 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" placeholder="60, 120" required>
                </div>
                <div>
                    <label for="price" class="mb-1 block text-sm font-medium text-slate-700">Price</label>
                    <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $package->price ?? '') }}" class="w-full rounded-lg border border-slate-300 p-3 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" required>
                </div>
                <div>
                    <label for="grace_time" class="mb-1 block text-sm font-medium text-slate-700">Grace Time (Minutes)</label>
                    <input id="grace_time" type="number" min="0" name="grace_time" value="{{ old('grace_time', $package->grace_time ?? '') }}" class="w-full rounded-lg border border-slate-300 p-3 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" placeholder="Optional">
                </div>
                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-3 rounded-lg border border-slate-200 px-4 py-3">
                        <input type="checkbox" name="is_active" class="h-4 w-4 rounded border-slate-300 text-emerald-600" {{ old('is_active', isset($package) ? $package->is_active : true) ? 'checked' : '' }}>
                        <span>
                            <span class="block text-sm font-semibold text-slate-800">Enable Package</span>
                            <span class="text-xs text-slate-500">Enabled packages appear during session start.</span>
                        </span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button class="rounded-lg bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700">
                    Save Package
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.preset').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('name').value = this.dataset.name;
            document.getElementById('duration').value = this.dataset.duration;
            if (!this.dataset.duration) {
                document.getElementById('duration').focus();
            }
        });
    });
});
</script>
@endpush
