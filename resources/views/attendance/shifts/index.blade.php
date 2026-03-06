{{-- resources/views/attendance/shifts/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Shift Schedules')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Shift Schedules</h1>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#shiftModal">
            <i class="fas fa-plus me-1"></i> Add Shift
        </button>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Shift Name</th><th>Start</th><th>End</th><th>Grace Period</th><th>Break (min)</th><th>Status</th><th class="text-end">Areas</th></tr>
            </thead>
            <tbody>
            @forelse($shifts as $shift)
            <tr>
                <td class="fw-600">{{ $shift->name }}</td>
                <td>{{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }}</td>
                <td>{{ \Carbon\Carbon::parse($shift->end_time)->format('h:i A') }}</td>
                <td>{{ $shift->grace_period_minutes ?? 0 }} min</td>
                <td>{{ $shift->break_minutes ?? 60 }}</td>
                <td>@if($shift->is_active)<span class="hcm-badge hcm-badge-green">Active</span>@else<span class="hcm-badge hcm-badge-gray">Inactive</span>@endif</td>
                <td class="text-end text-muted">{{ $shift->employees_count ?? 0 }} employees</td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No shifts configured.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Shift Modal --}}
<div class="modal fade" id="shiftModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('attendance.shifts.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Shift Schedule</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label">Shift Name</label>
                        <input type="text" name="name" class="form-control hcm-input" placeholder="e.g. Morning Shift" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Start Time</label>
                        <input type="time" name="start_time" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">End Time</label>
                        <input type="time" name="end_time" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Grace Period (min)</label>
                        <input type="number" name="grace_period_minutes" value="15" class="form-control hcm-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Break (min)</label>
                        <input type="number" name="break_minutes" value="60" class="form-control hcm-input">
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Save Shift</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
