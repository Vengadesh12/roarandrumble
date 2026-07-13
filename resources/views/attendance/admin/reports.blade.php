@extends('attendance.layout')

@section('title', 'Attendance Reports')

@section('content')
<h3 class="mb-4">Attendance Reports</h3>

<div class="card content-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('attendance.admin.reports') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">From</label>
                <input type="date" name="from" value="{{ $from }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">To</label>
                <input type="date" name="to" value="{{ $to }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Employee</label>
                <select name="user_id" class="form-select">
                    <option value="">All employees</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ (string) $selectedUser === (string) $employee->id ? 'selected' : '' }}>
                            {{ $employee->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card content-card">
    <div class="card-header bg-white fw-semibold d-flex justify-content-between">
        <span>Results ({{ $records->count() }})</span>
        <span>Total hours: <strong>{{ number_format($totalHours, 2) }}</strong></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Employee</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th class="text-end">Worked Hours</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $row)
                        <tr>
                            <td>{{ $row->work_date->format('d M Y') }}</td>
                            <td>{{ $row->user->name ?? '—' }}</td>
                            <td>{{ $row->check_in ? $row->check_in->format('h:i A') : '—' }}</td>
                            <td>{{ $row->check_out ? $row->check_out->format('h:i A') : '—' }}</td>
                            <td class="text-end">{{ number_format((float) $row->worked_hours, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No records for the selected filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
