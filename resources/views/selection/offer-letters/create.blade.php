@extends('layouts.app')

@section('title', 'Create Offer Letter')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Create Offer Letter</h1>
        <p class="hcm-page-subtitle">Extend a job offer to a candidate</p>
    </div>
    <a href="{{ route('selection.offer-letters.index') }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('selection.offer-letters.store') }}">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <h5 class="mb-4 fw-bold">Offer Details</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Applicant <span class="text-danger">*</span></label>
                        <select name="applicant_id" class="form-select hcm-input @error('applicant_id') is-invalid @enderror">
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
                        <select name="job_posting_id" class="form-select hcm-input @error('job_posting_id') is-invalid @enderror" id="jobPostingSelect">
                            <option value="">Select Job Posting</option>
                            @foreach($jobPostings as $job)
                                <option value="{{ $job->id }}" {{ old('job_posting_id') == $job->id ? 'selected' : '' }}>
                                    {{ $job->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('job_posting_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Salary Offered (PHP) <span class="text-danger">*</span></label>
                        <input type="number" name="salary_offered" class="form-control hcm-input @error('salary_offered') is-invalid @enderror"
                               value="{{ old('salary_offered') }}" min="0" placeholder="e.g. 35000">
                        @error('salary_offered')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control hcm-input @error('start_date') is-invalid @enderror"
                               value="{{ old('start_date') }}">
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Response Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="response_deadline" class="form-control hcm-input @error('response_deadline') is-invalid @enderror"
                               value="{{ old('response_deadline') }}" min="{{ date('Y-m-d') }}">
                        @error('response_deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Benefits Included</label>
                        <div class="row">
                            @php
                                $benefitOptions = ['HMO', 'Life Insurance', 'Rice Allowance', 'Transportation Allowance',
                                    'Meal Allowance', 'Government Mandated Benefits', 'Performance Bonus', 'Leave Credits',
                                    '13th Month Pay', 'Uniform Allowance'];
                            @endphp
                            @foreach($benefitOptions as $benefit)
                            <div class="col-md-6 mb-1">
                                <div class="form-check">
                                    <input type="checkbox" name="benefits[]" value="{{ $benefit }}"
                                           class="form-check-input hcm-toggle"
                                           id="benefit_{{ $loop->index }}"
                                           {{ in_array($benefit, old('benefits', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="benefit_{{ $loop->index }}">
                                        {{ $benefit }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Additional Notes</label>
                        <textarea name="notes" rows="3" class="form-control hcm-input @error('notes') is-invalid @enderror"
                                  placeholder="Special conditions, probationary period, etc.">{{ old('notes') }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="hcm-card p-4">
                <h6 class="fw-bold mb-3">About Offer Letters</h6>
                <p class="text-muted small">The offer letter will capture all compensation and employment details. You can download it as a PDF after creation.</p>
                <hr>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-hcm-primary">
                        <i class="fas fa-file-contract me-1"></i> Create Offer Letter
                    </button>
                    <a href="{{ route('selection.offer-letters.index') }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
document.querySelector('select[name="applicant_id"]').addEventListener('change', function () {
    const jobId = this.options[this.selectedIndex]?.dataset?.job;
    if (jobId) {
        const sel = document.getElementById('jobPostingSelect');
        for (let opt of sel.options) {
            if (opt.value == jobId) { opt.selected = true; break; }
        }
    }
});
</script>
@endpush
@endsection
