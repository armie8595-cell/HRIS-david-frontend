@extends('layouts.app')

@section('title', 'Edit Onboarding')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Edit Onboarding</h1>
        <p class="hcm-page-subtitle">Update onboarding record</p>
    </div>
    <a href="{{ route('hiring.onboarding.show', $newHire) }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('hiring.onboarding.update', $newHire) }}">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-select hcm-input @error('department_id') is-invalid @enderror">
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id', $newHire->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Position <span class="text-danger">*</span></label>
                        <select name="position_id" class="form-select hcm-input @error('position_id') is-invalid @enderror">
                            <option value="">Select Position</option>
                            @foreach($positions as $pos)
                                <option value="{{ $pos->id }}" {{ old('position_id', $newHire->position_id) == $pos->id ? 'selected' : '' }}>{{ $pos->title }}</option>
                            @endforeach
                        </select>
                        @error('position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Onboarding Checklist</label>
                        <select name="onboarding_checklist_id" class="form-select hcm-input">
                            <option value="">No Checklist</option>
                            @foreach($checklists as $checklist)
                                <option value="{{ $checklist->id }}" {{ old('onboarding_checklist_id', $newHire->onboarding_checklist_id) == $checklist->id ? 'selected' : '' }}>{{ $checklist->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control hcm-input @error('start_date') is-invalid @enderror"
                               value="{{ old('start_date', $newHire->start_date?->format('Y-m-d')) }}">
                        @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">End of Probation</label>
                        <input type="date" name="end_of_probation" class="form-control hcm-input @error('end_of_probation') is-invalid @enderror"
                               value="{{ old('end_of_probation', $newHire->end_of_probation?->format('Y-m-d')) }}">
                        @error('end_of_probation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select hcm-input @error('status') is-invalid @enderror">
                            @foreach(['pre-boarding','onboarding','probationary','regularized'] as $s)
                                <option value="{{ $s }}" {{ old('status', $newHire->status) === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('-',' ',$s)) }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                    <a href="{{ route('hiring.onboarding.show', $newHire) }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
