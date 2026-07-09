@extends('layouts.app')

@section('title', 'Time Engine')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-600">Time Calculation Engine</p>
            <h2 class="mt-1 text-3xl font-bold text-slate-950">Live Time Engine</h2>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">Real-time used, remaining, and extra time calculation with pause, resume, overtime alerts, and session close actions.</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row">
            <a href="{{ route('session.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Sessions</a>
            <!--<a href="{{ route('session.create') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Start Session</a>-->
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Running</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">{{ $stats['running'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Paused</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $stats['paused'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Overtime</p>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ $stats['overtime'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Completed</p>
            <p class="mt-2 text-3xl font-bold text-slate-700">{{ $stats['completed'] }}</p>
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
                <h3 class="text-lg font-semibold text-slate-950">Timer Board</h3>
                <p class="text-sm text-slate-500">Timers refresh every second. Overtime sessions remain active until staff ends them.</p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold">
                <input id="engineSearch" type="search" placeholder="Search by Customer, Mobile or Child Name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100 lg:w-80">
                <span class="rounded-full bg-blue-50 px-3 py-1 text-blue-700">Running</span>
                <span class="rounded-full bg-amber-50 px-3 py-1 text-amber-700">Ending Soon</span>
                <span class="rounded-full bg-red-50 px-3 py-1 text-red-700">Overtime</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">S.No</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Package</th>
                        <th class="px-4 py-3 text-left">Start / End</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Used</th>
                        <th class="px-4 py-3 text-left">Remaining</th>
                        <th class="px-4 py-3 text-left">Extra</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($sessions as $s)
                        @php
                            $start = \Carbon\Carbon::parse($s->start_time);
                            $end = \Carbon\Carbon::parse($s->end_time);
                            $actual = $s->actual_end_time ? \Carbon\Carbon::parse($s->actual_end_time) : null;
                            $usedSeconds = $actual ? max(0, $start->diffInSeconds($actual) - ($s->total_paused_seconds ?? 0)) : ($s->used_seconds ?? 0);
                            $extraSeconds = $s->extra_seconds ?? 0;
                        @endphp
                        <tr class="engine-row hover:bg-slate-50"
                            data-start="{{ $start->toIso8601String() }}"
                            data-end="{{ $end->toIso8601String() }}"
                            data-active="{{ $s->is_active ? '1' : '0' }}"
                            data-paused="{{ $s->is_paused ? '1' : '0' }}"
                            data-paused-at="{{ $s->paused_at ? \Carbon\Carbon::parse($s->paused_at)->toIso8601String() : '' }}"
                            data-total-paused="{{ $s->total_paused_seconds ?? 0 }}"
                            data-used="{{ $usedSeconds }}"
                            data-extra="{{ $extraSeconds }}"
                            data-search="{{ strtolower(($s->customer->name ?? '') . ' ' . ($s->customer->contact ?? '') . ' ' . ($s->customer->child_name ?? '') . ' ' . ($s->customer?->children?->pluck('name')->implode(' ') ?? '')) }}">
                            
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $loop->iteration }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-slate-950">{{ $s->customer->name ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $s->customer->contact ?? '' }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-medium text-slate-800">{{ $s->package->name ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $s->package->duration ?? 0 }} min + {{ $s->package->grace_time ?? 0 }} min grace</div>
                            </td>
                            <td class="px-4 py-4">
                                <div>{{ $start->format('d M, h:i A') }}</div>
                                <div class="text-xs text-slate-500">{{ $end->format('d M, h:i A') }}</div>
                            </td>
                            <td class="total px-4 py-4 font-semibold text-slate-800"></td>
                            <td class="used px-4 py-4 font-semibold text-blue-600"></td>
                            <td class="remaining px-4 py-4 font-semibold text-emerald-600"></td>
                            <td class="extra px-4 py-4 font-semibold text-red-600"></td>
                            <td class="px-4 py-4"><span class="status rounded-full px-3 py-1 text-xs font-semibold"></span></td>
                            <td class="px-4 py-4">
                                <div class="flex justify-end gap-2">
                                    @if($s->is_active)
                                        @if(!$s->is_paused)
                                            <form method="POST" action="{{ route('session.pause', $s->id) }}">
                                                @csrf
                                                <button class="rounded-lg border border-amber-200 px-3 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-50">Pause</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('session.resume', $s->id) }}">
                                                @csrf
                                                <button class="rounded-lg border border-blue-200 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-50">Resume</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('session.end', $s->id) }}">
                                            @csrf
                                            <button class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">End</button>
                                        </form>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">Closed</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-10 text-center text-slate-500">No sessions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function formatDuration(seconds) {
        seconds = Math.max(0, Math.floor(seconds));
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const secs = seconds % 60;
        return `${hours}h ${minutes}m ${secs}s`;
    }
    
    function setStatus(element, label, className) {
        element.textContent = label;
        element.className = `status rounded-full px-3 py-1 text-xs font-semibold ${className}`;
    }
    
    function updateEngine() {
        const now = Date.now();
    
        document.querySelectorAll('.engine-row').forEach(row => {
            const start = new Date(row.dataset.start).getTime();
            const end = new Date(row.dataset.end).getTime();
            const active = row.dataset.active === '1';
            const paused = row.dataset.paused === '1';
            const totalPaused = Number(row.dataset.totalPaused || 0);
            const pausedAt = row.dataset.pausedAt ? new Date(row.dataset.pausedAt).getTime() : null;
            const fixedUsed = Number(row.dataset.used || 0);
            const fixedExtra = Number(row.dataset.extra || 0);
    
            const totalSeconds = Math.floor((end - start) / 1000);
            let effectiveNow = now;
            let livePaused = totalPaused;
    
            if (paused && pausedAt) {
                effectiveNow = pausedAt;
            }
    
            const used = active
                ? Math.max(0, Math.floor((effectiveNow - start) / 1000) - livePaused)
                : fixedUsed;
            const remaining = active ? Math.floor((end - effectiveNow) / 1000) : Math.max(0, totalSeconds - fixedUsed);
            const extra = active ? Math.max(0, Math.floor((effectiveNow - end) / 1000)) : fixedExtra;
    
            row.querySelector('.total').textContent = formatDuration(totalSeconds);
            row.querySelector('.used').textContent = formatDuration(used);
            row.querySelector('.remaining').textContent = remaining > 0 ? formatDuration(remaining) : '0h 0m 0s';
            row.querySelector('.extra').textContent = extra > 0 ? '+' + formatDuration(extra) : '-';
    
            const status = row.querySelector('.status');
            row.classList.remove('bg-amber-50', 'bg-red-50');
    
            if (!active) {
                setStatus(status, 'Closed', 'bg-slate-100 text-slate-600');
                return;
            }
    
            if (paused) {
                setStatus(status, 'Paused', 'bg-amber-50 text-amber-700');
                row.classList.add('bg-amber-50');
                return;
            }
    
            if (extra > 0) {
                setStatus(status, 'Overtime', 'bg-red-50 text-red-700');
                row.classList.add('bg-red-50');
                return;
            }
    
            if (remaining <= 300) {
                setStatus(status, 'Ending Soon', 'bg-amber-50 text-amber-700');
                row.classList.add('bg-amber-50');
                return;
            }
    
            setStatus(status, 'Running', 'bg-blue-50 text-blue-700');
        });
    }
    
    const engineSearch = document.getElementById('engineSearch');
    engineSearch?.addEventListener('input', function () {
        const keyword = this.value.trim().toLowerCase();
        document.querySelectorAll('.engine-row').forEach(function(row){
            const searchText = row.dataset.search || '';
            row.classList.toggle(
                'hidden',
                keyword && !searchText.includes(keyword)
            );
        });
    });
    
    setInterval(updateEngine, 1000);
    updateEngine();
</script>
@endpush
