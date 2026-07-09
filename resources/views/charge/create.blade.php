@extends('layouts.app')

@section('title', 'Create Charge')

@section('content')
<div class="mx-auto max-w-3xl rounded-2xl bg-white p-6 shadow">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Create Charge</h2>
            <p class="text-sm text-slate-500">Add a new fixed or percentage-based charge.</p>
        </div>
        <a href="{{ route('charge.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
            Back
        </a>
    </div>

    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-800">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('charge.store') }}">
        @csrf
        <div class="grid gap-5">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Charge Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-lg border border-slate-300 p-3" required>
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Charge Type</label>
                <select name="type" class="w-full rounded-lg border border-slate-300 p-3" required>
                    <option value="">Select option</option>
                    <option value="fixed" @selected(old('type') === 'fixed')>Fixed</option>
                    <option value="percentage" @selected(old('type') === 'percentage')>Percentage</option>
                </select>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button class="rounded-lg bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-700">
                Save Charge
            </button>
        </div>
    </form>
</div>
@endsection
