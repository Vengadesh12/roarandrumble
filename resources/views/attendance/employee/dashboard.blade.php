@extends('attendance.layout')

@section('title', 'My Attendance')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-0">Welcome, {{ auth()->user()->name }}</h3>
        <small class="text-muted">{{ now()->format('l, d M Y') }}</small>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card content-card">
            <div class="card-body text-center py-4">
                <h5 class="text-muted mb-3">Today's Status</h5>
                <div id="statusBadge" class="mb-3">
                    @if($today && $today->check_in && ! $today->check_out)
                        <span class="badge bg-success fs-6">Checked in at {{ $today->check_in->format('h:i A') }}</span>
                    @elseif($today && $today->check_out)
                        <span class="badge bg-secondary fs-6">Checked out at {{ $today->check_out->format('h:i A') }}</span>
                    @else
                        <span class="badge bg-warning text-dark fs-6">Not checked in</span>
                    @endif
                </div>
                <div class="d-flex justify-content-center gap-2">
                    <button id="checkInBtn" class="btn btn-success"
                            {{ $today && $today->check_in ? 'disabled' : '' }}>
                        <i class="bi bi-box-arrow-in-right me-1"></i>Check In
                    </button>
                    <button id="checkOutBtn" class="btn btn-danger"
                            {{ ! $today || ! $today->check_in || $today->check_out ? 'disabled' : '' }}>
                        <i class="bi bi-box-arrow-right me-1"></i>Check Out
                    </button>
                </div>
                <p class="mt-3 mb-0 text-muted">
                    Today's worked hours: <strong id="todayHours">{{ number_format((float) ($today->worked_hours ?? 0), 2) }}</strong>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card content-card h-100">
            <div class="card-body d-flex flex-column justify-content-center align-items-center py-4">
                <h5 class="text-muted mb-2">This Month</h5>
                <div class="display-5 fw-bold text-primary">{{ number_format($monthlyHours, 2) }}</div>
                <div class="text-muted">total hours worked</div>
            </div>
        </div>
    </div>
</div>

<div class="card content-card">
    <div class="card-header bg-white fw-semibold">Recent Attendance</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th class="text-end">Worked Hours</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $row)
                        <tr>
                            <td>{{ $row->work_date->format('d M Y') }}</td>
                            <td>{{ $row->check_in ? $row->check_in->format('h:i A') : '—' }}</td>
                            <td>{{ $row->check_out ? $row->check_out->format('h:i A') : '—' }}</td>
                            <td class="text-end">{{ number_format((float) $row->worked_hours, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">No attendance records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    async function postAction(url) {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
        });
        const data = await res.json();
        return { ok: res.ok, data };
    }

    function toast(message, ok) {
        const el = document.createElement('div');
        el.className = `alert alert-${ok ? 'success' : 'danger'} position-fixed top-0 end-0 m-3 shadow`;
        el.style.zIndex = 1080;
        el.textContent = message;
        document.body.appendChild(el);
        setTimeout(() => el.remove(), 3000);
    }

    document.getElementById('checkInBtn')?.addEventListener('click', async (e) => {
        e.target.disabled = true;
        const { ok, data } = await postAction("{{ route('attendance.check-in') }}");
        toast(data.message, ok);
        if (ok) {
            document.getElementById('statusBadge').innerHTML =
                `<span class="badge bg-success fs-6">Checked in at ${data.check_in}</span>`;
            document.getElementById('checkOutBtn').disabled = false;
        } else {
            e.target.disabled = false;
        }
    });

    document.getElementById('checkOutBtn')?.addEventListener('click', async (e) => {
        e.target.disabled = true;
        const { ok, data } = await postAction("{{ route('attendance.check-out') }}");
        toast(data.message, ok);
        if (ok) {
            document.getElementById('statusBadge').innerHTML =
                `<span class="badge bg-secondary fs-6">Checked out at ${data.check_out}</span>`;
            document.getElementById('todayHours').textContent = data.worked_hours;
        } else {
            e.target.disabled = false;
        }
    });
</script>
@endpush
