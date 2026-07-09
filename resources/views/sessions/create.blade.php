@extends(auth('staff')->check() ? 'layouts.staff' : 'layouts.app')

@section('title', 'Start Session')

@section('content')
@php
    $isStaff = auth('staff')->check();
@endphp
<div class="mx-auto max-w-6xl space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Customer Entry</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Create Session</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">Select the customer and package, then create a session. The timer starts when the QR is scanned.</p>
        </div>
        <a href="{{ route($isStaff ? 'staff.session.index' : 'session.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Back
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-800">{{ $errors->first() }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <form method="POST" action="{{ route($isStaff ? 'staff.session.store' : 'session.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="customer_id" class="mb-1 block text-sm font-medium text-slate-700">Customer</label>
                    <select id="customer_id" name="customer_id" class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" required>
                        <option value="">Select Customer</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}"
                                data-name="{{ $c->name }}"
                                data-mobile="{{ $c->contact }}"
                                data-child="{{ $c->child_name }}"
                                data-age="{{ $c->age }}"
                                data-points="{{ $c->loyalty_points ?? 0 }}"
                                data-credit="{{ floor(($c->credit_seconds ?? 0) / 60) }}">
                                {{ $c->name }} ({{ $c->contact }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="package_id" class="mb-1 block text-sm font-medium text-slate-700">Package</label>
                    <select id="package_id" name="package_id" class="w-full rounded-lg border border-slate-300 p-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" required>
                        <option value="">Select Package</option>
                        @foreach($packages as $p)
                            <option value="{{ $p->id }}"
                                data-name="{{ $p->name }}"
                                data-duration="{{ $p->duration }}"
                                data-grace="{{ $p->grace_time ?? 0 }}"
                                data-price="{{ $p->price }}">
                                {{ $p->name }} - {{ $p->duration }} mins - Rs. {{ number_format($p->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Duration</p>
                            <p id="durationPreview" class="mt-1 text-lg font-bold text-slate-950">-</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Grace</p>
                            <p id="gracePreview" class="mt-1 text-lg font-bold text-slate-950">-</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Price</p>
                            <p id="pricePreview" class="mt-1 text-lg font-bold text-slate-950">-</p>
                        </div>
                    </div>
                </div>

                <button class="w-full rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                    Create
                </button>
            </form>
        </div>

        <div class="space-y-4">
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-950">Customer Snapshot</h3>
                <div class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-4"><span class="text-slate-500">Name</span><span id="customerName" class="font-semibold text-slate-900">-</span></div>
                    <div class="flex justify-between gap-4"><span class="text-slate-500">Mobile</span><span id="customerMobile" class="font-semibold text-slate-900">-</span></div>
                    <div class="flex justify-between gap-4"><span class="text-slate-500">Child</span><span id="customerChild" class="font-semibold text-slate-900">-</span></div>
                    <div class="flex justify-between gap-4"><span class="text-slate-500">Carry Forward</span><span id="customerCredit" class="font-semibold text-amber-600">0 min</span></div>
                    <div class="flex justify-between gap-4"><span class="text-slate-500">Loyalty Points</span><span id="customerPoints" class="font-semibold text-indigo-600">0 pts</span></div>
                </div>
            </div>

            <div class="rounded-lg border border-blue-200 bg-blue-50 p-5">
                <h3 class="text-sm font-semibold text-blue-900">Session Rule</h3>
                <p class="mt-2 text-sm text-blue-800">Any carry-forward credit is added when the QR is checked in, then reset. Grace time is included in the planned end time.</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const customerSelect = document.getElementById('customer_id');
    const packageSelect = document.getElementById('package_id');

    customerSelect.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        document.getElementById('customerName').textContent = selected.dataset.name || '-';
        document.getElementById('customerMobile').textContent = selected.dataset.mobile || '-';
        document.getElementById('customerChild').textContent = selected.dataset.child ? `${selected.dataset.child}${selected.dataset.age ? ' (' + selected.dataset.age + ' yrs)' : ''}` : '-';
        document.getElementById('customerCredit').textContent = `${selected.dataset.credit || 0} min`;
        document.getElementById('customerPoints').textContent = `${selected.dataset.points || 0} pts`;
    });

    packageSelect.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        document.getElementById('durationPreview').textContent = selected.dataset.duration ? `${selected.dataset.duration} min` : '-';
        document.getElementById('gracePreview').textContent = selected.dataset.grace ? `${selected.dataset.grace} min` : '-';
        document.getElementById('pricePreview').textContent = selected.dataset.price ? `Rs. ${Number(selected.dataset.price).toFixed(2)}` : '-';
    });
});
</script>
@endpush
