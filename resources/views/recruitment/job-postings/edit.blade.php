@extends('layouts.app')

@section('title', 'Edit Job Posting')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Edit Job Posting</h1>
        <p class="hcm-page-subtitle">{{ $jobPosting->code }} — {{ $jobPosting->title }}</p>
    </div>
    <a href="{{ route('recruitment.job-postings.show', $jobPosting) }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('recruitment.job-postings.update', $jobPosting) }}">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <h5 class="mb-4 fw-bold">Position Details</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Job Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control hcm-input @error('title') is-invalid @enderror"
                               value="{{ old('title', $jobPosting->title) }}">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-select hcm-input @error('department_id') is-invalid @enderror">
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id', $jobPosting->department_id) == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Position <span class="text-danger">*</span></label>
                        <select name="position_id" class="form-select hcm-input @error('position_id') is-invalid @enderror">
                            <option value="">Select Position</option>
                            @foreach($positions as $pos)
                                <option value="{{ $pos->id }}" {{ old('position_id', $jobPosting->position_id) == $pos->id ? 'selected' : '' }}>
                                    {{ $pos->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Employment Type <span class="text-danger">*</span></label>
                        <select name="employment_type" class="form-select hcm-input @error('employment_type') is-invalid @enderror">
                            @foreach(['full-time','part-time','contractual','project-based'] as $type)
                                <option value="{{ $type }}" {{ old('employment_type', $jobPosting->employment_type) === $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('employment_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Level <span class="text-danger">*</span></label>
                        <select name="level" class="form-select hcm-input @error('level') is-invalid @enderror">
                            @foreach(['entry','mid','senior','lead','manager','executive'] as $lvl)
                                <option value="{{ $lvl }}" {{ old('level', $jobPosting->level) === $lvl ? 'selected' : '' }}>
                                    {{ ucfirst($lvl) }}
                                </option>
                            @endforeach
                        </select>
                        @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">No. of Slots <span class="text-danger">*</span></label>
                        <input type="number" name="slots" class="form-control hcm-input @error('slots') is-invalid @enderror"
                               value="{{ old('slots', $jobPosting->slots) }}" min="1">
                        @error('slots')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Job Description <span class="text-danger">*</span></label>
                        <textarea name="description" rows="5" class="form-control hcm-input @error('description') is-invalid @enderror">{{ old('description', $jobPosting->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Requirements <span class="text-danger">*</span></label>
                        <textarea name="requirements" rows="4" class="form-control hcm-input @error('requirements') is-invalid @enderror">{{ old('requirements', $jobPosting->requirements) }}</textarea>
                        @error('requirements')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="hcm-card p-4 mb-4">
                <h5 class="mb-4 fw-bold">Posting Settings</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Application Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="deadline" class="form-control hcm-input @error('deadline') is-invalid @enderror"
                               value="{{ old('deadline', $jobPosting->deadline?->format('Y-m-d')) }}">
                        @error('deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select hcm-input @error('status') is-invalid @enderror">
                            @foreach(['draft','open','closed','on-hold'] as $s)
                                <option value="{{ $s }}" {{ old('status', $jobPosting->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="hcm-card p-4 mb-4">
                <h5 class="mb-3 fw-bold">Salary Range</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Minimum (PHP)</label>
                        <input type="number" name="salary_min" class="form-control hcm-input @error('salary_min') is-invalid @enderror"
                               value="{{ old('salary_min', $jobPosting->salary_min) }}" min="0">
                        @error('salary_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Maximum (PHP)</label>
                        <input type="number" name="salary_max" class="form-control hcm-input @error('salary_max') is-invalid @enderror"
                               value="{{ old('salary_max', $jobPosting->salary_max) }}" min="0">
                        @error('salary_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-hcm-primary">
                    <i class="fas fa-save me-1"></i> Save Changes
                </button>
                <a href="{{ route('recruitment.job-postings.show', $jobPosting) }}" class="btn btn-hcm-outline">Cancel</a>
            </div>
        </div>
    </div>
</form>
@endsection
