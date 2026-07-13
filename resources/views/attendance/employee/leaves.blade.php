@extends('attendance.layout')

@section('title', 'My Leaves')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">My Leave Requests</h3>
    <a href="{{ route('attendance.leaves.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Apply Leave
    </a>
</div>

<div class="card content-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Applied On</th>
                        <th>Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveRequests as $leave)
                        <tr>
                            <td>{{ $leave->created_at->format('d M Y') }}</td>
                            <td class="text-capitalize">{{ $leave->type }}</td>
                            <td>{{ $leave->start_date->format('d M Y') }}</td>
                            <td>{{ $leave->end_date->format('d M Y') }}</td>
                            <td>{{ $leave->totalDays() }}</td>
                            <td>{{ $leave->reason }}</td>
                            <td>
                                @php $map = ['pending' => 'warning text-dark', 'approved' => 'success', 'rejected' => 'danger']; @endphp
                                <span class="badge bg-{{ $map[$leave->status] ?? 'secondary' }} text-capitalize">{{ $leave->status }}</span>
                            </td>
                            <td>{{ $leave->admin_remarks ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">You have not applied for any leave yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
