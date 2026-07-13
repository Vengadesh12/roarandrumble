@extends('attendance.layout')

@section('title', 'Leave Requests')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Leave Requests</h3>
    <div class="btn-group">
        @php $filters = ['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected']; @endphp
        @foreach($filters as $val => $label)
            <a href="{{ route('attendance.admin.leaves.index', array_filter(['status' => $val])) }}"
               class="btn btn-sm btn-outline-primary {{ ($activeStatus ?? '') === $val ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>

<div class="card content-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Employee</th>
                        <th>Type</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveRequests as $leave)
                        <tr>
                            <td class="fw-semibold">{{ $leave->user->name ?? '—' }}</td>
                            <td class="text-capitalize">{{ $leave->type }}</td>
                            <td>{{ $leave->start_date->format('d M Y') }}</td>
                            <td>{{ $leave->end_date->format('d M Y') }}</td>
                            <td>{{ $leave->totalDays() }}</td>
                            <td style="max-width: 220px;">{{ $leave->reason }}</td>
                            <td>
                                @php $map = ['pending' => 'warning text-dark', 'approved' => 'success', 'rejected' => 'danger']; @endphp
                                <span class="badge bg-{{ $map[$leave->status] ?? 'secondary' }} text-capitalize">{{ $leave->status }}</span>
                            </td>
                            <td class="text-end">
                                @if($leave->isPending())
                                    <button class="btn btn-sm btn-success" data-bs-toggle="modal"
                                            data-bs-target="#reviewModal"
                                            data-action="{{ route('attendance.admin.leaves.approve', $leave) }}"
                                            data-mode="approve" data-name="{{ $leave->user->name ?? '' }}">Approve</button>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#reviewModal"
                                            data-action="{{ route('attendance.admin.leaves.reject', $leave) }}"
                                            data-mode="reject" data-name="{{ $leave->user->name ?? '' }}">Reject</button>
                                @else
                                    <span class="text-muted small">Reviewed{{ $leave->reviewer ? ' by '.$leave->reviewer->name : '' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No leave requests found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" id="reviewForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reviewTitle">Review Leave</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="reviewText" class="text-muted"></p>
                    <label class="form-label">Remarks (optional)</label>
                    <textarea name="admin_remarks" rows="2" class="form-control" maxlength="500"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="reviewSubmit" class="btn btn-primary">Confirm</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const reviewModal = document.getElementById('reviewModal');
    reviewModal.addEventListener('show.bs.modal', (event) => {
        const btn = event.relatedTarget;
        const mode = btn.getAttribute('data-mode');
        document.getElementById('reviewForm').action = btn.getAttribute('data-action');
        document.getElementById('reviewTitle').textContent = (mode === 'approve' ? 'Approve' : 'Reject') + ' Leave';
        document.getElementById('reviewText').textContent =
            `You are about to ${mode} the leave request for ${btn.getAttribute('data-name')}.`;
        const submit = document.getElementById('reviewSubmit');
        submit.className = 'btn ' + (mode === 'approve' ? 'btn-success' : 'btn-danger');
        submit.textContent = mode === 'approve' ? 'Approve' : 'Reject';
    });
</script>
@endpush
