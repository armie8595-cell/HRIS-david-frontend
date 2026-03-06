@extends('layouts.app')

@section('title', 'Edit Offer Letter')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Edit Offer Letter</h1>
        <p class="hcm-page-subtitle">{{ $offerLetter->applicant->full_name }}</p>
    </div>
    <a href="{{ route('selection.offer-letters.show', $offerLetter) }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('selection.offer-letters.update', $offerLetter) }}">
    @csrf @method('PUT')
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
                                    {{ old('applicant_id', $offerLetter->applicant_id) == $applicant->id ? 'selected' : '' }}>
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
                                <option value="{{ $job->id }}" {{ old('job_posting_id', $offerLetter->job_posting_id) == $job->id ? 'selected' : '' }}>
                                    {{ $job->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('job_posting_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Salary Offered (PHP) <span class="text-danger">*</span></label>
                        <input type="number" name="salary_offered" class="form-control hcm-input @error('salary_offered') is-invalid @enderror"
                               value="{{ old('salary_offered', $offerLetter->salary_offered) }}" min="0">
                        @error('salary_offered')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control hcm-input @error('start_date') is-invalid @enderror"
                               value="{{ old('start_date', $offerLetter->start_date?->format('Y-m-d')) }}">
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Response Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="response_deadline" class="form-control hcm-input @error('response_deadline') is-invalid @enderror"
                               value="{{ old('response_deadline', $offerLetter->response_deadline?->format('Y-m-d')) }}">
                        @error('response_deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select hcm-input @error('status') is-invalid @enderror">
                            @foreach(['draft','sent','accepted','declined','expired'] as $s)
                                <option value="{{ $s }}" {{ old('status', $offerLetter->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Benefits</label>
                        <div class="row">
                            @php
                                $benefitOptions = ['HMO','Life Insurance','Rice Allowance','Transportation Allowance',
                                    'Meal Allowance','Government Mandated Benefits','Performance Bonus','Leave Credits',
                                    '13th Month Pay','Uniform Allowance'];
                                $currentBenefits = old('benefits', $offerLetter->benefits ?? []);
                            @endphp
                            @foreach($benefitOptions as $benefit)
                            <div class="col-md-6 mb-1">
                                <div class="form-check">
                                    <input type="checkbox" name="benefits[]" value="{{ $benefit }}"
                                           class="form-check-input" id="eb_{{ $loop->index }}"
                                           {{ in_array($benefit, $currentBenefits) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="eb_{{ $loop->index }}">{{ $benefit }}</label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Additional Notes</label>
                        <textarea name="notes" rows="3" class="form-control hcm-input">{{ old('notes', $offerLetter->notes) }}</textarea>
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
                    <a href="{{ route('selection.offer-letters.show', $offerLetter) }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
