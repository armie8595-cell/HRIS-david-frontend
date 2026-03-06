@extends('layouts.app')

@section('title', 'Edit Interview')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Edit Interview</h1>
        <p class="hcm-page-subtitle">{{ $interview->applicant->full_name }}</p>
    </div>
    <a href="{{ route('selection.interviews.show', $interview) }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('selection.interviews.update', $interview) }}">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <h5 class="mb-4 fw-bold">Interview Details</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Applicant <span class="text-danger">*</span></label>
                        <select name="applicant_id" class="form-select hcm-input @error('applicant_id') is-invalid @enderror">
                            <option value="">Select Applicant</option>
                            @foreach($applicants as $applicant)
                                <option value="{{ $applicant->id }}"
                                    {{ old('applicant_id', $interview->applicant_id) == $applicant->id ? 'selected' : '' }}>
                                    {{ $applicant->full_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('applicant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Job Posting <span class="text-danger">*</span></label>
                        <select name="job_posting_id" class="form-select hcm-input @error('job_posting_id') is-invalid @enderror">
                            <option value="">Select Job Posting</option>
                            @foreach($jobPostings as $job)
                                <option value="{{ $job->id }}" {{ old('job_posting_id', $interview->job_posting_id) == $job->id ? 'selected' : '' }}>
                                    {{ $job->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('job_posting_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select hcm-input @error('type') is-invalid @enderror">
                            @foreach(['initial','panel','technical','final'] as $type)
                                <option value="{{ $type }}" {{ old('type', $interview->interview_type) === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                        <input type="date" name="scheduled_date"
                               class="form-control hcm-input @error('scheduled_date') is-invalid @enderror"
                               value="{{ old('scheduled_date', $interview->scheduled_date?->format('Y-m-d')) }}">
                        @error('scheduled_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Time <span class="text-danger">*</span></label>
                        <input type="time" name="scheduled_time"
                               class="form-control hcm-input @error('scheduled_time') is-invalid @enderror"
                               value="{{ old('scheduled_time', $interview->scheduled_time) }}">
                        @error('scheduled_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Mode</label>
                        <select name="interview_mode" class="form-select hcm-input">
                            <option value="face-to-face" {{ old('interview_mode', $interview->interview_mode) === 'face-to-face' ? 'selected' : '' }}>Face-to-Face</option>
                            <option value="online" {{ old('interview_mode', $interview->interview_mode) === 'online' ? 'selected' : '' }}>Online</option>
                            <option value="phone" {{ old('interview_mode', $interview->interview_mode) === 'phone' ? 'selected' : '' }}>Phone</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Location / Meeting Link</label>
                        <input type="text" name="location" class="form-control hcm-input @error('location') is-invalid @enderror"
                               value="{{ old('location', $interview->location_or_link) }}"></div>
                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Interviewers</label>
                        <select name="interviewer_ids[]" class="form-select hcm-input" multiple size="4">
                            @foreach($interviewers as $user)
                                <option value="{{ $user->id }}"
                                    {{ in_array($user->id, old('interviewer_ids', $interview->interviewer_ids ?? [])) ? 'selected' : '' }}>
                                    {{ $user->full_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="3" class="form-control hcm-input">{{ old('notes', $interview->notes) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Result</label>
                        <select name="result" class="form-select hcm-input @error('result') is-invalid @enderror">
                            <option value="">—</option>
                            <option value="pending" {{ old('result', $interview->result) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="passed" {{ old('result', $interview->result) === 'passed' ? 'selected' : '' }}>Passed</option>
                            <option value="failed" {{ old('result', $interview->result) === 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                        @error('result')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Feedback</label>
                        <textarea name="feedback" rows="2" class="form-control hcm-input">{{ old('feedback', $interview->feedback) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="hcm-card p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-hcm-primary">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                    <a href="{{ route('selection.interviews.show', $interview) }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
