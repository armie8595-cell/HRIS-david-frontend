@extends('layouts.app')

@section('title', 'Edit Applicant')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Edit Applicant</h1>
        <p class="hcm-page-subtitle">{{ $applicant->full_name }}</p>
    </div>
    <a href="{{ route('recruitment.applicants.show', $applicant) }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('recruitment.applicants.update', $applicant) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <h5 class="mb-4 fw-bold">Personal Information</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                        <input type="text" name="first_name" class="form-control hcm-input @error('first_name') is-invalid @enderror"
                               value="{{ old('first_name', $applicant->first_name) }}">
                        @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Last Name <span class="text-danger">*</span></label>
                        <input type="text" name="last_name" class="form-control hcm-input @error('last_name') is-invalid @enderror"
                               value="{{ old('last_name', $applicant->last_name) }}">
                        @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control hcm-input @error('email') is-invalid @enderror"
                               value="{{ old('email', $applicant->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="text" name="phone" class="form-control hcm-input @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $applicant->phone) }}">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" rows="2" class="form-control hcm-input @error('address') is-invalid @enderror">{{ old('address', $applicant->address) }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Replace Resume / CV</label>
                        <input type="file" name="resume_path" class="form-control hcm-input @error('resume_path') is-invalid @enderror"
                               accept=".pdf,.doc,.docx">
                        @if($applicant->resume_path)
                            <div class="form-text">Current file uploaded. Upload new to replace.</div>
                        @endif
                        @error('resume_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="3" class="form-control hcm-input @error('notes') is-invalid @enderror">{{ old('notes', $applicant->notes) }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="hcm-card p-4 mb-4">
                <h5 class="mb-4 fw-bold">Application Details</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Job Posting <span class="text-danger">*</span></label>
                        <select name="job_posting_id" class="form-select hcm-input @error('job_posting_id') is-invalid @enderror">
                            <option value="">Select Job Posting</option>
                            @foreach($jobPostings as $job)
                                <option value="{{ $job->id }}"
                                    {{ old('job_posting_id', $applicant->job_posting_id) == $job->id ? 'selected' : '' }}>
                                    {{ $job->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('job_posting_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Source</label>
                        <select name="source" class="form-select hcm-input @error('source') is-invalid @enderror">
                            <option value="">Select Source</option>
                            @foreach(['walk-in'=>'Walk-In','referral'=>'Referral','job-portal'=>'Job Portal','social-media'=>'Social Media','agency'=>'Agency'] as $src => $lbl)
                                <option value="{{ $src }}" {{ old('source', $applicant->source) === $src ? 'selected' : '' }}>
                                    {{ $lbl }}
                                </option>
                            @endforeach
                        </select>
                        @error('source')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Current Stage</label>
                        <select name="stage" class="form-select hcm-input @error('stage') is-invalid @enderror">
                            @foreach(['applied','screening','exam','interview','job-offer','hired','rejected'] as $stage)
                                <option value="{{ $stage }}" {{ old('stage', $applicant->stage) === $stage ? 'selected' : '' }}>
                                    {{ ucfirst($stage) }}
                                </option>
                            @endforeach
                        </select>
                        @error('stage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-hcm-primary">
                    <i class="fas fa-save me-1"></i> Save Changes
                </button>
                <a href="{{ route('recruitment.applicants.show', $applicant) }}" class="btn btn-hcm-outline">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection
