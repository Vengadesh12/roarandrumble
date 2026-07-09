@extends(auth('staff')->check() ? 'layouts.staff' : 'layouts.app')

@section('title', 'Sessions')

@section('content')
@php
    $isStaff = auth('staff')->check();
@endphp
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Entry & Session Management</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Live Sessions</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">Start play at entry, auto-run timers, and track remaining, extra, used, credit, and billing time.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            @unless($isStaff)
                <a href="{{ route('session.engine') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Time Engine</a>
                <a href="{{ route('session.extra') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Extra Time</a>
            @endunless
            <!--<a href="{{ route($isStaff ? 'staff.session.create' : 'session.create') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Create Session</a>-->
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">{{ $stats['active'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pending Sessions</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Overtime</p>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ $stats['overtime'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
           
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                Remaining Minutes
            </p>

            <p class="mt-2 text-3xl font-bold text-emerald-600">
                {{ $stats['remaining_mins'] }}m
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-800">{{ session('error') }}</div>
    @endif

    <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-200 p-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-950">Session Board</h3>
                <p class="text-sm text-slate-500">Rows update every second for active sessions.</p>
            </div>
            
            <input id="sessionSearch" type="search" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100 lg:w-80" placeholder="Search by Customer, Mobile, Child Name">
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">S.No</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Package</th>
                        <th class="px-4 py-3 text-left">Start</th>
                        <th class="px-4 py-3 text-left">End</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Remaining</th>
                        <th class="px-4 py-3 text-left">Extra</th>
                        <th class="px-4 py-3 text-left">Session Type</th>
                        <th class="px-4 py-3 text-left">Created By</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($sessions as $s)
                        @php
                            $start = \Carbon\Carbon::parse($s->start_time);
                            $end = \Carbon\Carbon::parse($s->end_time);
                            $actual = $s->actual_end_time ? \Carbon\Carbon::parse($s->actual_end_time) : null;
                        @endphp
                        <tr class="session-row hover:bg-slate-50"
                            data-start="{{ $start->toIso8601String() }}"
                            data-end="{{ $end->toIso8601String() }}"
                            data-active="{{ $s->is_active ? '1' : '0' }}"
                            data-paused="{{ $s->is_paused ? '1' : '0' }}"
                            data-paused-at="{{ $s->paused_at ? \Carbon\Carbon::parse($s->paused_at)->toIso8601String() : '' }}"
                            data-search="{{ strtolower(
                                    ($s->customer->name ?? '') . ' ' .
                                    ($s->customer->contact ?? '') . ' ' .
                                    ($s->customer->child_name ?? '') . ' ' .
                                    ($s->customer?->children?->pluck('name')->implode(' ') ?? '') . ' ' .
                                    ($s->package->name ?? '') . ' ' .
                                    ($s->creator->name ?? '') . ' ' .
                                    ($s->is_remaining_package ? 'remaining time' : 'paid package')
                                ) }}">
                            
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $loop->iteration }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $s->customer->name ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $s->customer ? $s->customer->children->pluck('name')->implode(', ') : '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $s->customer->contact ?? '' }}</div>
                            </td>
                            <!-- <td class="px-4 py-4">
                                <div class="font-medium text-slate-800">{{ $s->package->name ?? '-' }}</div>
                                <div class="text-xs text-slate-500">Rs. {{ number_format($s->package->price ?? 0, 2) }}</div>
                            </td> -->

                            <td class="px-4 py-4">
                                @if($s->is_remaining_package)
                                    <div class="font-medium text-emerald-700">Remaining Time Package</div>
                                    <div class="text-xs text-slate-500">{{ $s->remaining_minutes_used }} Minutes</div>
                                @else
                                    <div class="font-medium text-slate-800">
                                        {{ $s->package_name ?? $s->package->name ?? '-' }}
                                    </div>

                                    @if($s->package_price)
                                        <div class="text-xs text-slate-500">Rs. {{ number_format($s->package_price, 2) }}</div>
                                    @elseif($s->package)
                                        <div class="text-xs text-slate-500">Rs. {{ number_format($s->package->price ?? 0, 2) }}</div>
                                    @endif

                                    @if($s->package_name_above_2)
                                        <div class="text-xs text-slate-500">Above 2 yrs: {{ $s->package_name_above_2 }} - Rs. {{ number_format($s->package_price_above_2 ?? 0, 2) }}</div>
                                    @endif
                                    @if($s->package_name_below_2)
                                        <div class="text-xs text-slate-500">Below 2 yrs: {{ $s->package_name_below_2 }} - Rs. {{ number_format($s->package_price_below_2 ?? 0, 2) }}</div>
                                    @endif
                                    @if($s->package_name_adult)
                                        <div class="text-xs text-slate-500">Adult: {{ $s->package_name_adult }} - Rs. {{ number_format($s->package_price_adult ?? 0, 2) }}</div>
                                    @endif
                                @endif
                            </td>

                            <!-- <td class="px-4 py-4">{{ $s->isQrPending() ? 'Pending scan' : $start->format('d M, h:i A') }}</td>
                            <td class="px-4 py-4">{{ $s->isQrPending() ? '-' : $end->format('d M, h:i A') }}</td> -->
                            <td class="px-4 py-4">{{ $s->start_time ? \Carbon\Carbon::parse($s->start_time)->format('d M, h:i A') : '-' }}</td>
                            <td class="px-4 py-4">{{ $s->end_time ? \Carbon\Carbon::parse($s->end_time)->format('d M, h:i A') : '-' }}</td>
                            <td class="total px-4 py-4 font-medium text-slate-800"></td>
                            <td class="px-4 py-4">
                                @if($s->is_active)
                                    <span class="timer font-semibold text-blue-600"></span>
                                @elseif($s->actual_end_time)
                                    <span class="font-semibold text-slate-500">Completed</span>
                                @else
                                    <span class="font-semibold text-amber-600">Pending</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @if($actual && $actual->gt($end))
                                    <span class="font-semibold text-red-600">+{{ $actual->diffInMinutes($end) }} min</span>
                                @else
                                    <span class="extra text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @if($s->is_remaining_package)
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Remaining Time
                                    </span>
                                @else
                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        Paid Package
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-medium text-slate-800">{{ $s->creator->name ?? 'Admin' }}</div>
                                <div class="text-xs text-slate-500">{{ optional($s->created_at)->format('d M Y, h:i A') }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if($s->is_active)
                                        @if($s->is_paused)
                                            <form method="POST" action="{{ route($isStaff ? 'staff.session.resume' : 'session.resume', $s->id) }}">
                                                @csrf
                                                <button class="rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50">
                                                    Resume
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route($isStaff ? 'staff.session.pause' : 'session.pause', $s->id) }}">
                                                @csrf
                                                <button class="rounded-lg border border-amber-200 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-50">
                                                    Pause
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route($isStaff ? 'staff.session.end' : 'session.end', $s->id) }}">
                                            @csrf
                                            <button class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">
                                                End
                                            </button>
                                        </form>
                                    @elseif(!$s->actual_end_time)
                                        <form action="{{ route($isStaff ? 'staff.session.start' : 'session.start', $s->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">
                                                Start
                                            </button>
                                        </form>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                            Ended
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-10 text-center text-slate-500">No sessions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="sessionQrModal" class="fixed inset-0 z-[9999] hidden bg-slate-950/60 p-4">
    <div class="flex min-h-full items-center justify-center">
        <div class="w-full max-w-sm rounded-lg bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <div>
                    <h3 id="sessionQrTitle" class="text-lg font-semibold text-slate-950">Session QR</h3>
                    <p id="sessionQrMeta" class="text-sm text-slate-500"></p>
                </div>
                <button type="button" id="closeSessionQrModal" class="rounded-lg px-3 py-2 text-slate-500 hover:bg-slate-100">Close</button>
            </div>
            <div class="p-5 text-center">
                <img id="sessionQrImage" src="" alt="Single-use session QR code" class="mx-auto h-64 w-64 rounded-lg border border-slate-200 bg-white p-3">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function formatTime(totalSeconds) {
    totalSeconds = Math.max(0, Math.floor(totalSeconds));
    const hrs = Math.floor(totalSeconds / 3600);
    const mins = Math.floor((totalSeconds % 3600) / 60);
    const secs = totalSeconds % 60;
    return `${hrs}h ${mins}m ${secs}s`;
}

function updateTimers() {
    const now = Date.now();
    document.querySelectorAll('.session-row').forEach(row => {
        const start = new Date(row.dataset.start).getTime();
        const end = new Date(row.dataset.end).getTime();
        const active = row.dataset.active === '1';
        const paused = row.dataset.paused === '1';
        const pausedAt = row.dataset.pausedAt ? new Date(row.dataset.pausedAt).getTime() : null;
        const total = Math.floor((end - start) / 1000);

        row.querySelector('.total').textContent = formatTime(total);

        const timer = row.querySelector('.timer');
        const extra = row.querySelector('.extra');
        if (!active || !timer) return;

        let effectiveNow = now;
        if (paused && pausedAt) {
            effectiveNow = pausedAt;
        }

        const remaining = Math.floor((end - effectiveNow) / 1000);

        if (remaining <= 0) {
            timer.textContent = '0h 0m 0s';
            timer.className = 'timer font-semibold text-red-600';
            if (extra) {
                extra.textContent = '+' + formatTime(Math.abs(Math.floor((effectiveNow - end) / 1000)));
                extra.className = 'extra font-semibold text-red-600';
            }
            row.classList.add('bg-red-50');
        } else {
            timer.textContent = formatTime(remaining);
            timer.className = remaining <= 300 ? 'timer font-semibold text-amber-600' : 'timer font-semibold text-blue-600';
            if (extra) {
                extra.textContent = '-';
                extra.className = 'extra text-slate-500';
            }
        }
    });
}

setInterval(updateTimers, 1000);
updateTimers();

document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('sessionQrModal');
    const image = document.getElementById('sessionQrImage');

    function closeModal() {
        modal.classList.add('hidden');
        image.src = '';
        document.body.classList.remove('overflow-hidden');
    }

    document.querySelectorAll('.session-qr-btn').forEach(button => {
        button.addEventListener('click', function () {
            document.getElementById('sessionQrTitle').textContent = this.dataset.customer || 'Session QR';
            document.getElementById('sessionQrMeta').textContent = `Session #${this.dataset.session}`;
            image.src = this.dataset.qrUrl;
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        });
    });

    document.getElementById('closeSessionQrModal').addEventListener('click', closeModal);
    modal.addEventListener('click', event => event.target === modal && closeModal());
    document.addEventListener('keydown', event => event.key === 'Escape' && closeModal());
    
    const sessionSearch = document.getElementById('sessionSearch');
    sessionSearch?.addEventListener('input', function () {
        const keyword = this.value.trim().toLowerCase();
        document.querySelectorAll('.session-row').forEach(function(row){
            const searchText = row.dataset.search || '';
            row.classList.toggle('hidden', keyword && !searchText.includes(keyword));
        });
    });
});
</script>
@endpush
