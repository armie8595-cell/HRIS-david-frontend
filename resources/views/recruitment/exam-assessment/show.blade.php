@extends('layouts.app')

@section('title', 'Assessment Details')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Assessment Details</h1>
        <p class="hcm-page-subtitle">{{ $examAssessment->title }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('recruitment.exam-assessments.edit', $examAssessment) }}" class="btn btn-hcm-gold">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('recruitment.exam-assessments.index') }}" class="btn btn-hcm-outline">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="hcm-card p-4">
            <h5 class="mb-4 fw-bold">Exam Information</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <p class="text-muted mb-1 small">Exam Title</p>
                    <p class="fw-semibold">{{ $examAssessment->title }}</p>
                </div>
                <div class="col-md-6">
                    <p class="text-muted mb-1 small">Exam Date</p>
                    <p class="fw-semibold">{{ $examAssessment->exam_date ? $examAssessment->exam_date->format('F d, Y') : '—' }}</p>
                </div>
                <div class="col-md-4">
                    <p class="text-muted mb-1 small">Score</p>
                    <p class="fw-semibold">
                        {{ $examAssessment->score !== null ? $examAssessment->score : '—' }}
                        / {{ $examAssessment->max_score }}
                        @if($examAssessment->percentage !== null)
                            <span class="text-muted">({{ $examAssessment->percentage }}%)</span>
                        @endif
                    </p>
                </div>
                <div class="col-md-4">
                    <p class="text-muted mb-1 small">Result</p>
                    @php
                        $badge = match($examAssessment->result) {
                            'passed'  => 'success',
                            'failed'  => 'danger',
                            default   => 'secondary',
                        };
                    @endphp
                    <span class="badge bg-{{ $badge }} text-capitalize fs-6">{{ $examAssessment->result }}</span>
                </div>
                <div class="col-md-4">
                    <p class="text-muted mb-1 small">Administered By</p>
                    <p class="fw-semibold">{{ $examAssessment->administered_by ?: '—' }}</p>
                </div>
                @if($examAssessment->notes)
                <div class="col-12">
                    <p class="text-muted mb-1 small">Notes</p>
                    <p>{{ $examAssessment->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="hcm-card p-4">
            <h5 class="mb-3 fw-bold">Applicant</h5>
            <p class="fw-semibold mb-1">{{ $examAssessment->applicant->full_name }}</p>
            <p class="text-muted mb-1">{{ $examAssessment->applicant->email }}</p>
            <p class="text-muted mb-2">{{ $examAssessment->applicant->phone }}</p>
            @if($examAssessment->applicant->jobPosting)
                <p class="text-muted small mb-1">Applying for:</p>
                <p class="text-hcm-gold fw-semibold">{{ $examAssessment->applicant->jobPosting->title }}</p>
            @endif
            <hr>
            <a href="{{ route('recruitment.applicants.show', $examAssessment->applicant) }}"
               class="btn btn-hcm-outline btn-sm w-100">
                <i class="fas fa-user me-1"></i> View Full Profile
            </a>
        </div>
    </div>
</div>
@endsection
