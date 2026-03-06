@extends('layouts.app')

@section('title', $jobPosting->title)

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">{{ $jobPosting->title }}</h1>
        <p class="hcm-page-subtitle">{{ $jobPosting->code }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('recruitment.job-postings.edit', $jobPosting) }}" class="btn btn-hcm-primary">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('recruitment.job-postings.index') }}" class="btn btn-hcm-outline">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Details Card --}}
    <div class="col-lg-8">
        <div class="hcm-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h5 class="fw-bold mb-0">Job Details</h5>
                @php
                    $statusColors = ['open'=>'badge-success','draft'=>'badge-warning','closed'=>'badge-secondary','on-hold'=>'badge-danger'];
                @endphp
                <span class="hcm-badge {{ $statusColors[$jobPosting->status] ?? 'badge-secondary' }} badge-lg">
                    {{ ucfirst($jobPosting->status) }}
                </span>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="detail-label">Department</div>
                    <div class="detail-value">{{ $jobPosting->department->name ?? '—' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Position</div>
                    <div class="detail-value">{{ $jobPosting->position->title ?? '—' }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="detail-label">Employment Type</div>
                    <div class="detail-value">{{ ucfirst($jobPosting->employment_type) }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="detail-label">Level</div>
                    <div class="detail-value">{{ ucfirst($jobPosting->level) }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="detail-label">Slots Available</div>
                    <div class="detail-value">
                        <span class="hcm-badge {{ $jobPosting->slots_remaining > 0 ? 'badge-success' : 'badge-danger' }}">
                            {{ $jobPosting->slots_remaining }}/{{ $jobPosting->slots }}
                        </span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Salary Range</div>
                    <div class="detail-value">
                        @if($jobPosting->salary_min || $jobPosting->salary_max)
                            ₱{{ number_format($jobPosting->salary_min) }} – ₱{{ number_format($jobPosting->salary_max) }}
                        @else
                            <span class="text-muted">Negotiable</span>
                        @endif
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Application Deadline</div>
                    <div class="detail-value {{ $jobPosting->deadline && $jobPosting->deadline < now() ? 'text-danger' : '' }}">
                        {{ $jobPosting->deadline?->format('F d, Y') ?? '—' }}
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Posted By</div>
                    <div class="detail-value">{{ $jobPosting->postedBy->full_name ?? '—' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Posted On</div>
                    <div class="detail-value">{{ $jobPosting->created_at->format('F d, Y') }}</div>
                </div>
            </div>

            <h6 class="fw-bold mb-2 border-top pt-3">Job Description</h6>
            <div class="text-dark" style="white-space: pre-line">{{ $jobPosting->description }}</div>

            <h6 class="fw-bold mb-2 border-top pt-3 mt-3">Requirements</h6>
            <div class="text-dark" style="white-space: pre-line">{{ $jobPosting->requirements }}</div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
        <div class="hcm-card p-4 mb-4">
            <h6 class="fw-bold mb-3">Quick Stats</h6>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Total Applicants</span>
                <strong>{{ $jobPosting->applicants->count() }}</strong>
            </div>
            @php
                $stages = ['applied','screening','exam','interview','job-offer','hired','rejected'];
                $stageCounts = $jobPosting->applicants->groupBy('stage');
            @endphp
            @foreach($stages as $stage)
            <div class="d-flex justify-content-between mb-1">
                <span class="small text-muted">{{ ucfirst($stage) }}</span>
                <span class="hcm-badge badge-info">{{ $stageCounts->get($stage, collect())->count() }}</span>
            </div>
            @endforeach
        </div>

        <div class="hcm-card p-4 mb-4">
            <h6 class="fw-bold mb-3">Change Status</h6>
            <form method="POST" action="{{ route('recruitment.job-postings.status', $jobPosting->id) }}">
                @csrf @method('PATCH')
                <div class="mb-2">
                    <select name="status" class="form-select hcm-input">
                        @foreach(['draft','open','closed','on-hold'] as $s)
                            <option value="{{ $s }}" {{ $jobPosting->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-hcm-primary w-100">Update Status</button>
            </form>
        </div>

        <div class="d-grid gap-2">
            <a href="{{ route('recruitment.applicants.create') }}?job_posting_id={{ $jobPosting->id }}" class="btn btn-hcm-gold">
                <i class="fas fa-user-plus me-1"></i> Add Applicant
            </a>
        </div>
    </div>
</div>

{{-- Applicants Table --}}
@if($jobPosting->applicants->count())
<div class="hcm-card">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Applicants ({{ $jobPosting->applicants->count() }})</h6>
        <a href="{{ route('recruitment.applicants.index') }}?job_posting_id={{ $jobPosting->id }}"
           class="btn btn-sm btn-hcm-outline">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table hcm-table mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Stage</th>
                    <th>Applied</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobPosting->applicants->take(10) as $applicant)
                <tr>
                    <td>{{ $applicant->full_name }}</td>
                    <td>
                        <span class="hcm-badge {{ $applicant->stage_color }}">{{ ucfirst($applicant->stage) }}</span>
                    </td>
                    <td>{{ $applicant->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('recruitment.applicants.show', $applicant) }}"
                           class="btn btn-sm btn-outline-secondary">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection

@push('styles')
<style>
.detail-label { font-size: 0.75rem; color: var(--hcm-text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2px; }
.detail-value { font-weight: 500; color: var(--hcm-text-dark); }
.badge-lg { font-size: 0.85rem; padding: 0.4em 0.75em; }
</style>
@endpush
