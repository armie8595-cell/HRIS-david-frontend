@extends('layouts.app')

@section('title', 'Exam / Assessment')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Exam / Assessment</h1>
        <p class="hcm-page-subtitle">Track applicant exam and assessment results</p>
    </div>
    <a href="{{ route('recruitment.exam-assessments.create') }}" class="btn btn-hcm-gold">
        <i class="fas fa-plus me-1"></i> Add Assessment
    </a>
</div>

{{-- Filters --}}
<div class="filter-bar mb-4">
    <form method="GET" action="{{ route('recruitment.exam-assessments.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control hcm-input"
                   placeholder="Search applicant or exam title..."
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="result" class="form-select hcm-input">
                <option value="">All Results</option>
                <option value="pending"  {{ request('result') === 'pending'  ? 'selected' : '' }}>Pending</option>
                <option value="passed"   {{ request('result') === 'passed'   ? 'selected' : '' }}>Passed</option>
                <option value="failed"   {{ request('result') === 'failed'   ? 'selected' : '' }}>Failed</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-hcm-primary">
                <i class="fas fa-search me-1"></i> Filter
            </button>
            <a href="{{ route('recruitment.exam-assessments.index') }}" class="btn btn-hcm-outline ms-1">
                <i class="fas fa-undo me-1"></i> Reset
            </a>
        </div>
    </form>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="hcm-card">
    <div class="table-responsive">
        <table class="table hcm-table mb-0">
            <thead>
                <tr>
                    <th>APPLICANT</th>
                    <th>POSITION APPLIED</th>
                    <th>EXAM TITLE</th>
                    <th>EXAM DATE</th>
                    <th>SCORE</th>
                    <th>RESULT</th>
                    <th>ADMINISTERED BY</th>
                    <th class="text-end">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assessments as $assessment)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $assessment->applicant->full_name }}</div>
                        <small class="text-muted">{{ $assessment->applicant->email }}</small>
                    </td>
                    <td>
                        @if($assessment->applicant->jobPosting)
                            <span class="text-hcm-gold fw-semibold">{{ $assessment->applicant->jobPosting->title }}</span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>{{ $assessment->title }}</td>
                    <td>{{ $assessment->exam_date ? $assessment->exam_date->format('M d, Y') : '—' }}</td>
                    <td>
                        @if($assessment->score !== null)
                            {{ $assessment->score }} / {{ $assessment->max_score }}
                            <small class="text-muted">({{ $assessment->percentage }}%)</small>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $badge = match($assessment->result) {
                                'passed'  => 'success',
                                'failed'  => 'danger',
                                default   => 'secondary',
                            };
                        @endphp
                        <span class="badge bg-{{ $badge }} text-capitalize">{{ $assessment->result }}</span>
                    </td>
                    <td>{{ $assessment->administered_by ?: '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('recruitment.exam-assessments.show', $assessment) }}"
                           class="btn btn-sm btn-hcm-outline" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('recruitment.exam-assessments.edit', $assessment) }}"
                           class="btn btn-sm btn-hcm-outline" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="{{ route('recruitment.exam-assessments.destroy', $assessment) }}"
                              class="d-inline"
                              onsubmit="return confirm('Delete this assessment record?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        <i class="fas fa-clipboard-list fa-2x mb-2 d-block opacity-50"></i>
                        No assessment records found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($assessments->hasPages())
        <div class="p-3 border-top">
            {{ $assessments->links() }}
        </div>
    @endif
</div>
@endsection
