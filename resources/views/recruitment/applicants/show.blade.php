@extends('layouts.app')

@section('title', $applicant->full_name)

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">{{ $applicant->full_name }}</h1>
        <p class="hcm-page-subtitle">{{ $applicant->jobPosting->title ?? 'No Position' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('recruitment.applicants.pds', $applicant) }}" class="btn btn-hcm-outline">
            <i class="fas fa-file-alt me-1"></i> View PDS
        </a>
        <a href="{{ route('recruitment.applicants.edit', $applicant) }}" class="btn btn-hcm-primary">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('recruitment.applicants.index') }}" class="btn btn-hcm-outline">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Profile Card --}}
    <div class="col-lg-4">
        <div class="hcm-card p-4 text-center mb-4">
            <div class="applicant-avatar mb-3">
                {{ strtoupper(substr($applicant->first_name, 0, 1) . substr($applicant->last_name, 0, 1)) }}
            </div>
            <h5 class="fw-bold mb-1">{{ $applicant->full_name }}</h5>
            <p class="text-muted small mb-3">{{ $applicant->jobPosting->title ?? '—' }}</p>
            <span class="hcm-badge {{ $applicant->stage_color }} mb-3 d-inline-block">{{ ucfirst($applicant->stage) }}</span>

            <div class="text-start mt-3">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-envelope text-muted me-2" style="width:16px"></i>
                    <span class="small">{{ $applicant->email }}</span>
                </div>
                @if($applicant->phone)
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-phone text-muted me-2" style="width:16px"></i>
                    <span class="small">{{ $applicant->phone }}</span>
                </div>
                @endif
                @if($applicant->address)
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-map-marker-alt text-muted me-2" style="width:16px"></i>
                    <span class="small">{{ $applicant->address }}</span>
                </div>
                @endif
                @if($applicant->source)
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-share-alt text-muted me-2" style="width:16px"></i>
                    <span class="small">{{ ucfirst($applicant->source) }}</span>
                </div>
                @endif
                @if($applicant->resume_path)
                <div class="mt-3">
                    <a href="{{ Storage::url($applicant->resume_path) }}" target="_blank"
                       class="btn btn-hcm-outline w-100">
                        <i class="fas fa-file-pdf me-1"></i> View Resume
                    </a>
                </div>
                @endif
            </div>
        </div>

        {{-- Update Stage --}}
        <div class="hcm-card p-4 mb-4">
            <h6 class="fw-bold mb-3">Move to Stage</h6>
            <form method="POST" action="{{ route('recruitment.applicants.stage', $applicant) }}">
                @csrf @method('PATCH')
                <div class="mb-2">
                    <select name="stage" class="form-select hcm-input">
                        @foreach(['applied','screening','exam','interview','job-offer','hired','rejected'] as $stage)
                            <option value="{{ $stage }}" {{ $applicant->stage === $stage ? 'selected' : '' }}>
                                {{ ucfirst($stage) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-hcm-primary w-100">Update Stage</button>
            </form>
        </div>
    </div>

    {{-- Details --}}
    <div class="col-lg-8">
        {{-- Application Info --}}
        <div class="hcm-card p-4 mb-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Application Details</h6>
            <div class="row">
                <div class="col-sm-6 mb-3">
                    <div class="detail-label">Applied Position</div>
                    <div class="detail-value">{{ $applicant->jobPosting->title ?? '—' }}</div>
                </div>
                <div class="col-sm-6 mb-3">
                    <div class="detail-label">Department</div>
                    <div class="detail-value">{{ $applicant->jobPosting->department->name ?? '—' }}</div>
                </div>
                <div class="col-sm-6 mb-3">
                    <div class="detail-label">Applied On</div>
                    <div class="detail-value">{{ $applicant->created_at->format('F d, Y') }}</div>
                </div>
                <div class="col-sm-6 mb-3">
                    <div class="detail-label">Current Stage</div>
                    <div class="detail-value">
                        <span class="hcm-badge {{ $applicant->stage_color }}">{{ ucfirst($applicant->stage) }}</span>
                    </div>
                </div>
            </div>
            @if($applicant->notes)
            <div class="border-top pt-3 mt-2">
                <div class="detail-label mb-1">Notes</div>
                <div class="text-dark" style="white-space: pre-line">{{ $applicant->notes }}</div>
            </div>
            @endif
        </div>

        {{-- Interviews --}}
        @if($applicant->interviews->count())
        <div class="hcm-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                <h6 class="fw-bold mb-0">Interviews ({{ $applicant->interviews->count() }})</h6>
                <a href="{{ route('selection.interviews.create') }}?applicant_id={{ $applicant->id }}"
                   class="btn btn-sm btn-hcm-outline">+ Schedule</a>
            </div>
            @foreach($applicant->interviews as $interview)
            <div class="d-flex justify-content-between align-items-start p-2 border rounded mb-2">
                <div>
                    <div class="fw-semibold small">{{ $interview->interview_date?->format('M d, Y h:i A') }}</div>
                    <div class="small text-muted">{{ ucfirst($interview->type) }} · {{ $interview->location ?? 'N/A' }}</div>
                </div>
                <span class="hcm-badge {{ $interview->result === 'passed' ? 'badge-success' : ($interview->result === 'failed' ? 'badge-danger' : 'badge-warning') }}">
                    {{ ucfirst($interview->result ?? 'pending') }}
                </span>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Offer Letters --}}
        @if($applicant->offerLetters->count())
        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Offer Letters</h6>
            @foreach($applicant->offerLetters as $offer)
            <div class="d-flex justify-content-between align-items-center p-2 border rounded mb-2">
                <div>
                    <div class="fw-semibold small">₱{{ number_format($offer->salary_offered) }}/mo</div>
                    <div class="small text-muted">Start: {{ $offer->start_date?->format('M d, Y') }}</div>
                </div>
                <div class="d-flex gap-1 align-items-center">
                    <span class="hcm-badge {{ $offer->status === 'accepted' ? 'badge-success' : ($offer->status === 'declined' ? 'badge-danger' : 'badge-warning') }}">
                        {{ ucfirst($offer->status) }}
                    </span>
                    <a href="{{ route('selection.offer-letters.show', $offer) }}"
                       class="btn btn-sm btn-outline-secondary">View</a>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.applicant-avatar {
    width: 80px; height: 80px; border-radius: 50%;
    background: var(--hcm-gradient);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; font-weight: 700; color: white;
    margin: 0 auto;
}
.detail-label { font-size: 0.7rem; color: var(--hcm-text-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2px; }
.detail-value { font-weight: 500; }
</style>
@endpush
