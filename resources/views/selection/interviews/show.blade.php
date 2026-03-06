@extends('layouts.app')

@section('title', 'Interview Details')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Interview Details</h1>
        <p class="hcm-page-subtitle">{{ $interview->applicant->full_name }} — {{ ucfirst($interview->type) }} Interview</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('selection.interviews.edit', $interview) }}" class="btn btn-hcm-primary">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('selection.interviews.index') }}" class="btn btn-hcm-outline">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="hcm-card p-4 mb-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Interview Information</h6>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="detail-label">Applicant</div>
                    <div class="detail-value">
                        <a href="{{ route('recruitment.applicants.show', $interview->applicant) }}" class="text-decoration-none">
                            {{ $interview->applicant->full_name }}
                        </a>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Position</div>
                    <div class="detail-value">{{ $interview->jobPosting->title ?? $interview->applicant->jobPosting->title ?? '—' }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="detail-label">Interview Type</div>
                    <div class="detail-value">
                        <span class="hcm-badge badge-info">{{ ucfirst($interview->type) }}</span>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="detail-label">Date & Time</div>
                    <div class="detail-value">{{ $interview->interview_date?->format('M d, Y h:i A') ?? '—' }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="detail-label">Location</div>
                    <div class="detail-value">{{ $interview->location ?? '—' }}</div>
                </div>
                @if($interview->interviewer_ids)
                <div class="col-12">
                    <div class="detail-label">Interviewers</div>
                    <div class="detail-value">
                        @foreach(App\Models\User::whereIn('id', $interview->interviewer_ids)->get() as $iwr)
                            <span class="hcm-badge badge-secondary me-1">{{ $iwr->full_name }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
                @if($interview->notes)
                <div class="col-12">
                    <div class="detail-label">Notes</div>
                    <div class="detail-value" style="white-space: pre-line">{{ $interview->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Record Result --}}
        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Interview Result</h6>
            @php
                $resultColors = ['passed'=>'badge-success','failed'=>'badge-danger','pending'=>'badge-warning'];
            @endphp
            <div class="mb-3">
                <span class="hcm-badge {{ $resultColors[$interview->result ?? 'pending'] }}">
                    {{ ucfirst($interview->result ?? 'pending') }}
                </span>
            </div>
            @if($interview->feedback)
                <p class="text-dark mb-4" style="white-space: pre-line">{{ $interview->feedback }}</p>
            @endif

            <form method="POST" action="{{ route('selection.interviews.result', $interview) }}">
                @csrf
                <div class="row g-2">
                    <div class="col-md-4">
                        <select name="result" class="form-select hcm-input">
                            <option value="pending" {{ ($interview->result ?? 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="passed" {{ $interview->result === 'passed' ? 'selected' : '' }}>Passed</option>
                            <option value="failed" {{ $interview->result === 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <textarea name="feedback" rows="2" class="form-control hcm-input"
                                  placeholder="Feedback / remarks...">{{ $interview->feedback }}</textarea>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-hcm-primary">
                            <i class="fas fa-check-circle me-1"></i> Save Result
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3">Applicant Summary</h6>
            <div class="text-center mb-3">
                <div class="applicant-avatar mb-2" style="width:56px;height:56px;font-size:1.1rem">
                    {{ strtoupper(substr($interview->applicant->first_name,0,1).substr($interview->applicant->last_name,0,1)) }}
                </div>
                <div class="fw-semibold">{{ $interview->applicant->full_name }}</div>
                <div class="small text-muted">{{ $interview->applicant->email }}</div>
            </div>
            <div class="text-center">
                <span class="hcm-badge {{ $interview->applicant->stage_color }}">
                    {{ ucfirst($interview->applicant->stage) }}
                </span>
            </div>
            <div class="mt-3 d-grid">
                <a href="{{ route('recruitment.applicants.show', $interview->applicant) }}"
                   class="btn btn-hcm-outline btn-sm">View Full Profile</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.applicant-avatar {
    width:56px;height:56px;border-radius:50%;background:var(--hcm-gradient);
    display:flex;align-items:center;justify-content:center;
    font-size:1.1rem;font-weight:700;color:white;margin:0 auto;
}
.detail-label{font-size:.7rem;color:var(--hcm-text-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:2px;}
.detail-value{font-weight:500;}
</style>
@endpush
