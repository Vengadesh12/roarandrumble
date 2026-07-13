@extends('attendance.layout')

@section('title', 'Employees')

@section('content')
<h3 class="mb-4">All Employees</h3>

<div class="card content-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Status</th>
                        <th class="text-end">Attendance Days</th>
                        <th class="text-end">Total Leaves</th>
                        <th class="text-end">Pending</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $index => $employee)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $employee->name }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->mobile ?: '—' }}</td>
                            <td>
                                <span class="badge bg-{{ $employee->isActive() ? 'success' : 'secondary' }}">
                                    {{ $employee->isActive() ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-end">{{ $employee->attendances_count }}</td>
                            <td class="text-end">{{ $employee->leave_requests_count }}</td>
                            <td class="text-end">{{ $employee->pending_leaves_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">No employees found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
