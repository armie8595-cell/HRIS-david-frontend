@extends('layouts.app')

@section('title', 'New Promotion Request')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">New Promotion Request</h1>
        <p class="hcm-page-subtitle">Submit request for employee promotion</p>
    </div>
    <a href="{{ route('promotion.promotions.index') }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('promotion.promotions.store') }}">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-select hcm-input @error('employee_id') is-invalid @enderror">
                            <option value="">Select Employee</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                        @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">New Position <span class="text-danger">*</span></label>
                        <select name="new_position_id" class="form-select hcm-input @error('new_position_id') is-invalid @enderror">
                            <option value="">Select Position</option>
                            @foreach($positions as $pos)
                                <option value="{{ $pos->id }}" {{ old('new_position_id') == $pos->id ? 'selected' : '' }}>{{ $pos->title }}</option>
                            @endforeach
                        </select>
                        @error('new_position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Effective Date <span class="text-danger">*</span></label>
                        <input type="date" name="effective_date" class="form-control hcm-input @error('effective_date') is-invalid @enderror"
                               value="{{ old('effective_date') }}">
                        @error('effective_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">New Salary (PHP)</label>
                        <input type="number" name="new_salary" class="form-control hcm-input @error('new_salary') is-invalid @enderror"
                               value="{{ old('new_salary') }}" min="0" placeholder="e.g. 45000">
                        @error('new_salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Recommended By</label>
                        <select name="recommended_by" class="form-select hcm-input @error('recommended_by') is-invalid @enderror">
                            <option value="">Select Recommender (optional)</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('recommended_by') == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                        @error('recommended_by')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Justification / Reason <span class="text-danger">*</span></label>
                        <textarea name="reason" rows="4" class="form-control hcm-input @error('reason') is-invalid @enderror"
                                  placeholder="Describe why this employee merits a promotion...">{{ old('reason') }}</textarea>
                        @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="hcm-card p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-hcm-primary">
                        <i class="fas fa-arrow-up me-1"></i> Submit Request
                    </button>
                    <a href="{{ route('promotion.promotions.index') }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
