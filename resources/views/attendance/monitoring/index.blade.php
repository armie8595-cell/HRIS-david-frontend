{{-- resources/views/attendance/monitoring/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Attendance Monitoring')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Attendance Monitoring</h1>
        <p class="page-subtitle">Daily attendance log</p>
    </div>
</div>

<div class="hcm-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <input type="date" name="date" value="{{ request('date', now()->toDateString()) }}" class="form-control hcm-input">
        </div>
        <div class="col-md-3">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control hcm-input" placeholder="Search employee…">
        </div>
        <div class="col-auto">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="{{ route('attendance.index') }}" class="hcm-btn hcm-btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>Date</th><th>Time In</th><th>Time Out</th><th>Hours</th><th>Status</th><th>Source</th></tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
            <tr>
                <td class="fw-600">{{ $log->employee->full_name }}</td>
                <td>{{ $log->date->format('M d, Y') }}</td>
                <td>{{ $log->time_in ? \Carbon\Carbon::parse($log->time_in)->format('h:i A') : '—' }}</td>
                <td>{{ $log->time_out ? \Carbon\Carbon::parse($log->time_out)->format('h:i A') : '—' }}</td>
                <td>{{ $log->hours_worked ?? '—' }}</td>
                <td>
                    @php $st = ['present'=>'green','absent'=>'red','late'=>'gold','half_day'=>'blue'][$log->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $st }}">{{ ucwords(str_replace('_',' ',$log->status)) }}</span>
                </td>
                <td class="text-muted">{{ ucfirst($log->source ?? 'manual') }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No attendance records for selected date.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $logs->links() }}</div>
</div>
@endsection
