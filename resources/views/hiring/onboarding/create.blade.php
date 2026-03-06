@extends('layouts.app')

@section('title', 'New Onboarding Record')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">New Onboarding Record</h1>
        <p class="hcm-page-subtitle">Set up onboarding for a new hire</p>
    </div>
    <a href="{{ route('hiring.onboarding.index') }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('hiring.onboarding.store') }}">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <h5 class="mb-4 fw-bold">Onboarding Details</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Applicant (Hired)</label>
                        <select name="applicant_id" class="form-select hcm-input @error('applicant_id') is-invalid @enderror">
                            <option value="">Select Applicant (optional)</option>
                            @foreach($applicants as $applicant)
                                <option value="{{ $applicant->id }}" {{ old('applicant_id') == $applicant->id ? 'selected' : '' }}>
                                    {{ $applicant->full_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('applicant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-select hcm-input @error('department_id') is-invalid @enderror">
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Position <span class="text-danger">*</span></label>
                        <select name="position_id" class="form-select hcm-input @error('position_id') is-invalid @enderror">
                            <option value="">Select Position</option>
                            @foreach($positions as $pos)
                                <option value="{{ $pos->id }}" {{ old('position_id') == $pos->id ? 'selected' : '' }}>{{ $pos->title }}</option>
                            @endforeach
                        </select>
                        @error('position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Onboarding Checklist</label>
                        <select name="onboarding_checklist_id" class="form-select hcm-input @error('onboarding_checklist_id') is-invalid @enderror">
                            <option value="">Select Checklist (optional)</option>
                            @foreach($checklists as $checklist)
                                <option value="{{ $checklist->id }}" {{ old('onboarding_checklist_id') == $checklist->id ? 'selected' : '' }}>{{ $checklist->name }}</option>
                            @endforeach
                        </select>
                        @error('onboarding_checklist_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control hcm-input @error('start_date') is-invalid @enderror"
                               value="{{ old('start_date') }}">
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">End of Probation</label>
                        <input type="date" name="end_of_probation" class="form-control hcm-input @error('end_of_probation') is-invalid @enderror"
                               value="{{ old('end_of_probation') }}">
                        @error('end_of_probation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select hcm-input @error('status') is-invalid @enderror">
                            <option value="pre-boarding" {{ old('status','pre-boarding') === 'pre-boarding' ? 'selected' : '' }}>Pre-boarding</option>
                            <option value="onboarding" {{ old('status') === 'onboarding' ? 'selected' : '' }}>Onboarding</option>
                            <option value="probationary" {{ old('status') === 'probationary' ? 'selected' : '' }}>Probationary</option>
                            <option value="regularized" {{ old('status') === 'regularized' ? 'selected' : '' }}>Regularized</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="hcm-card p-4">
                <h6 class="fw-bold mb-3">About Onboarding</h6>
                <p class="text-muted small">Create an onboarding record to track the new hire's setup process, document submissions, and checklist completion.</p>
                <hr>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-hcm-primary">
                        <i class="fas fa-user-check me-1"></i> Create Onboarding Record
                    </button>
                    <a href="{{ route('hiring.onboarding.index') }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
