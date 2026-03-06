{{-- resources/views/training/calendar/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Training Calendar')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Training Calendar</h1>
    </div>
    <div class="page-header-right">
        <a href="{{ route('training.programs.create') }}" class="hcm-btn hcm-btn-primary">
            <i class="fas fa-plus me-1"></i> Schedule Training
        </a>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead><tr><th>Program</th><th>Type</th><th>Start</th><th>End</th><th>Venue</th><th>Enrolled</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($upcoming as $prog)
            <tr>
                <td class="fw-600"><a href="{{ route('training.programs.show', $prog) }}" class="text-decoration-none">{{ $prog->title }}</a></td>
                <td><span class="hcm-badge hcm-badge-blue">{{ ucfirst($prog->type) }}</span></td>
                <td>{{ $prog->start_date?->format('M d, Y') }}</td>
                <td>{{ $prog->end_date?->format('M d, Y') }}</td>
                <td>{{ $prog->venue }}</td>
                <td>{{ $prog->participants_count ?? 0 }}</td>
                <td>
                    @php $cls = ['planned'=>'gold','ongoing'=>'blue','completed'=>'green','cancelled'=>'red'][$prog->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $cls }}">{{ ucfirst($prog->status) }}</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No upcoming training programs.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
