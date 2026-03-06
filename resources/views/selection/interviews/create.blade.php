@extends('layouts.app')

@section('title', 'Schedule Interview')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Schedule Interview</h1>
        <p class="hcm-page-subtitle">Set up a new candidate interview</p>
    </div>
    <a href="{{ route('selection.interviews.index') }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('selection.interviews.store') }}">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <h5 class="mb-4 fw-bold">Interview Details</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Applicant <span class="text-danger">*</span></label>
                        <select name="applicant_id" class="form-select hcm-input @error('applicant_id') is-invalid @enderror"
                                id="applicantSelect">
                            <option value="">Select Applicant</option>
                            @foreach($applicants as $applicant)
                                <option value="{{ $applicant->id }}"
                                    data-job="{{ $applicant->job_posting_id }}"
                                    {{ old('applicant_id', $selected) == $applicant->id ? 'selected' : '' }}>
                                    {{ $applicant->full_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('applicant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Job Posting <span class="text-danger">*</span></label>
                        <select name="job_posting_id" class="form-select hcm-input @error('job_posting_id') is-invalid @enderror"
                                id="jobPostingSelect">
                            <option value="">Select Job Posting</option>
                            @foreach($jobPostings as $job)
                                <option value="{{ $job->id }}" {{ old('job_posting_id') == $job->id ? 'selected' : '' }}>
                                    {{ $job->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('job_posting_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Interview Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select hcm-input @error('type') is-invalid @enderror">
                            <option value="">Select Type</option>
                            @foreach(['initial','panel','technical','final'] as $type)
                                <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                        <input type="date" name="scheduled_date"
                               class="form-control hcm-input @error('scheduled_date') is-invalid @enderror"
                               value="{{ old('scheduled_date') }}" min="{{ date('Y-m-d') }}">
                        @error('scheduled_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Time <span class="text-danger">*</span></label>
                        <input type="time" name="scheduled_time"
                               class="form-control hcm-input @error('scheduled_time') is-invalid @enderror"
                               value="{{ old('scheduled_time', '09:00') }}">
                        @error('scheduled_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mode</label>
                        <select name="interview_mode" class="form-select hcm-input">
                            <option value="face-to-face" {{ old('interview_mode') === 'face-to-face' ? 'selected' : '' }}>Face-to-Face</option>
                            <option value="online" {{ old('interview_mode') === 'online' ? 'selected' : '' }}>Online</option>
                            <option value="phone" {{ old('interview_mode') === 'phone' ? 'selected' : '' }}>Phone</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Location / Meeting Link</label>
                        <input type="text" name="location" class="form-control hcm-input @error('location') is-invalid @enderror"
                               value="{{ old('location') }}" placeholder="e.g. HR Office Room 201 or Zoom link">
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Interviewers</label>
                        <select name="interviewer_ids[]" class="form-select hcm-input @error('interviewer_ids') is-invalid @enderror" multiple size="4">
                            @foreach($interviewers as $user)
                                <option value="{{ $user->id }}"
                                    {{ in_array($user->id, old('interviewer_ids', [])) ? 'selected' : '' }}>
                                    {{ $user->full_name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Hold Ctrl/Cmd to select multiple interviewers.</div>
                        @error('interviewer_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Notes / Instructions</label>
                        <textarea name="notes" rows="3" class="form-control hcm-input @error('notes') is-invalid @enderror"
                                  placeholder="Any pre-interview instructions or notes...">{{ old('notes') }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="hcm-card p-4">
                <h6 class="fw-bold mb-3">Schedule Summary</h6>
                <p class="text-muted small">Fill in the form to schedule an interview session with the applicant.</p>
                <hr>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-hcm-primary">
                        <i class="fas fa-calendar-check me-1"></i> Schedule Interview
                    </button>
                    <a href="{{ route('selection.interviews.index') }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
// Auto-select job posting based on applicant selection
document.getElementById('applicantSelect').addEventListener('change', function () {
    const jobId = this.options[this.selectedIndex]?.dataset?.job;
    if (jobId) {
        const jobSelect = document.getElementById('jobPostingSelect');
        for (let opt of jobSelect.options) {
            if (opt.value == jobId) { opt.selected = true; break; }
        }
    }
});
</script>
@endpush
@endsection
