@extends('layouts.app')

@section('title', 'Create Position')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Create Position</h1>
        <p class="hcm-page-subtitle">Add a new job position</p>
    </div>
    <a href="{{ route('organization.positions.index') }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('organization.positions.store') }}">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Position Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control hcm-input @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" placeholder="e.g. Senior Software Engineer">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Job Level</label>
                        <select name="level" class="form-select hcm-input @error('level') is-invalid @enderror">
                            <option value="">Select Level</option>
                            @foreach(['entry'=>'Entry','mid'=>'Mid','senior'=>'Senior','managerial'=>'Managerial','executive'=>'Executive'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old('level') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-select hcm-input @error('department_id') is-invalid @enderror">
                            <option value="">— Select Department —</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Min Salary (₱)</label>
                        <input type="number" name="min_salary" class="form-control hcm-input @error('min_salary') is-invalid @enderror"
                               value="{{ old('min_salary') }}" min="0">
                        @error('min_salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Max Salary (₱)</label>
                        <input type="number" name="max_salary" class="form-control hcm-input @error('max_salary') is-invalid @enderror"
                               value="{{ old('max_salary') }}" min="0">
                        @error('max_salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="4" class="form-control hcm-input @error('description') is-invalid @enderror"
                                  placeholder="Job description and responsibilities...">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="hcm-card p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-hcm-primary">
                        <i class="fas fa-save me-1"></i> Create Position
                    </button>
                    <a href="{{ route('organization.positions.index') }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
