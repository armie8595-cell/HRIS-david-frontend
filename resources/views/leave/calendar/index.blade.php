{{-- resources/views/leave/calendar/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Leave Calendar')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Leave Calendar</h1>
        <p class="page-subtitle">Approved leaves for {{ now()->year }}</p>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead><tr><th>Employee</th><th>Leave Type</th><th>From</th><th>To</th><th>Days</th></tr></thead>
            <tbody>
            @forelse($approved as $app)
            <tr>
                <td class="fw-600">{{ $app->employee->full_name }}</td>
                <td>{{ $app->leaveType->name }}</td>
                <td>{{ $app->date_from->format('M d, Y') }}</td>
                <td>{{ $app->date_to->format('M d, Y') }}</td>
                <td>{{ $app->days_applied }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No approved leaves.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
