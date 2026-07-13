@extends('attendance.layout')

@section('title', 'Admin Dashboard')

@section('content')
<h3 class="mb-4">Admin Dashboard</h3>

<div class="row g-4 mb-4">
    @php
        $cards = [
            ['label' => 'Employees', 'value' => $stats['total_employees'], 'icon' => 'people-fill', 'bg' => 'primary'],
            ['label' => 'Present Today', 'value' => $stats['present_today'], 'icon' => 'person-check-fill', 'bg' => 'success'],
            ['label' => 'Checked Out', 'value' => $stats['checked_out_today'], 'icon' => 'box-arrow-right', 'bg' => 'secondary'],
            ['label' => 'Pending Leaves', 'value' => $stats['pending_leaves'], 'icon' => 'hourglass-split', 'bg' => 'warning'],
        ];
    @endphp
    @foreach($cards as $card)
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon bg-{{ $card['bg'] }} bg-opacity-10 text-{{ $card['bg'] }}">
                        <i class="bi bi-{{ $card['icon'] }}"></i>
                    </div>
                    <div>
                        <div class="fs-3 fw-bold">{{ $card['value'] }}</div>
                        <div class="text-muted small">{{ $card['label'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card content-card">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between">
                <span>Today's Attendance</span>
                <a href="{{ route('attendance.admin.reports') }}" class="small">View reports</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr><th>Employee</th><th>Check In</th><th>Check Out</th><th class="text-end">Hours</th></tr>
                        </thead>
                        <tbody>
                            @forelse($todayAttendance as $row)
                                <tr>
                                    <td>{{ $row->user->name ?? '—' }}</td>
                                    <td>{{ $row->check_in ? $row->check_in->format('h:i A') : '—' }}</td>
                                    <td>{{ $row->check_out ? $row->check_out->format('h:i A') : '—' }}</td>
                                    <td class="text-end">{{ number_format((float) $row->worked_hours, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No check-ins today.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card content-card">
            <div class="card-header bg-white fw-semibold d-flex justify-content-between">
                <span>Recent Leave Requests</span>
                <a href="{{ route('attendance.admin.leaves.index') }}" class="small">Manage</a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @forelse($recentLeaves as $leave)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $leave->user->name ?? '—' }}</div>
                                <small class="text-muted">{{ $leave->start_date->format('d M') }} – {{ $leave->end_date->format('d M') }}</small>
                            </div>
                            @php $map = ['pending' => 'warning text-dark', 'approved' => 'success', 'rejected' => 'danger']; @endphp
                            <span class="badge bg-{{ $map[$leave->status] ?? 'secondary' }} text-capitalize">{{ $leave->status }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-4">No leave requests yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
