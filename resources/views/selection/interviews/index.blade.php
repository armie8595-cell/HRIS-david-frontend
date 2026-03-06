@extends('layouts.app')

@section('title', 'Interviews')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Interviews</h1>
        <p class="hcm-page-subtitle">All scheduled candidate interviews</p>
    </div>
    <a href="{{ route('selection.interviews.create') }}" class="btn btn-hcm-gold">
        <i class="fas fa-calendar-plus me-1"></i> Schedule Interview
    </a>
</div>

{{-- Filters --}}
<div class="filter-bar mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-2">
            <select name="type" class="form-select hcm-input">
                <option value="">All Types</option>
                @foreach(['initial','panel','technical','hr','final'] as $type)
                    <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="result" class="form-select hcm-input">
                <option value="">All Results</option>
                <option value="passed" {{ request('result') === 'passed' ? 'selected' : '' }}>Passed</option>
                <option value="failed" {{ request('result') === 'failed' ? 'selected' : '' }}>Failed</option>
                <option value="pending" {{ request('result') === 'pending' ? 'selected' : '' }}>Pending</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="date_from" class="form-control hcm-input"
                   value="{{ request('date_from') }}" placeholder="From">
        </div>
        <div class="col-md-2">
            <input type="date" name="date_to" class="form-control hcm-input"
                   value="{{ request('date_to') }}" placeholder="To">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-hcm-primary flex-grow-1">
                <i class="fas fa-search me-1"></i> Filter
            </button>
            @if(request()->hasAny(['type','result','date_from','date_to']))
                <a href="{{ route('selection.interviews.index') }}" class="btn btn-hcm-outline">Clear</a>
            @endif
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="table hcm-table">
            <thead>
                <tr>
                    <th>Applicant</th>
                    <th>Position</th>
                    <th>Type</th>
                    <th>Date & Time</th>
                    <th>Location</th>
                    <th>Result</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($interviews as $interview)
                @php
                    $isPast = $interview->interview_date && $interview->interview_date < now();
                    $resultColors = ['passed'=>'badge-success','failed'=>'badge-danger','pending'=>'badge-warning'];
                @endphp
                <tr>
                    <td>
                        <a href="{{ route('recruitment.applicants.show', $interview->applicant) }}"
                           class="text-decoration-none fw-semibold">
                            {{ $interview->applicant->full_name }}
                        </a>
                    </td>
                    <td>{{ $interview->jobPosting->title ?? $interview->applicant->jobPosting->title ?? '—' }}</td>
                    <td>
                        <span class="hcm-badge badge-info">{{ ucfirst($interview->type) }}</span>
                    </td>
                    <td>
                        <div class="{{ $isPast && !$interview->result ? 'text-warning' : '' }}">
                            {{ $interview->interview_date?->format('M d, Y') }}
                        </div>
                        <div class="small text-muted">{{ $interview->interview_date?->format('h:i A') }}</div>
                    </td>
                    <td>{{ $interview->location ?? '—' }}</td>
                    <td>
                        <span class="hcm-badge {{ $resultColors[$interview->result ?? 'pending'] ?? 'badge-secondary' }}">
                            {{ ucfirst($interview->result ?? 'pending') }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('selection.interviews.show', $interview) }}"
                               class="btn btn-sm btn-outline-secondary" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('selection.interviews.edit', $interview) }}"
                               class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('selection.interviews.destroy', $interview) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirmDelete()"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="hcm-empty-state">
                            <i class="fas fa-calendar-alt hcm-empty-icon"></i>
                            <p class="hcm-empty-title">No interviews scheduled</p>
                            <p class="hcm-empty-desc">Schedule an interview to get started.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($interviews->hasPages())
        <div class="p-3">{{ $interviews->links() }}</div>
    @endif
</div>
@endsection
