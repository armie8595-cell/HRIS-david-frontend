@extends('layouts.app')

@section('title', 'Edit Promotion Request')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Edit Promotion Request</h1>
        <p class="hcm-page-subtitle">{{ $promotion->employee->full_name ?? '—' }}</p>
    </div>
    <a href="{{ route('promotion.promotions.show', $promotion) }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('promotion.promotions.update', $promotion) }}">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-select hcm-input @error('employee_id') is-invalid @enderror">
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id', $promotion->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                        @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">New Position <span class="text-danger">*</span></label>
                        <select name="new_position_id" class="form-select hcm-input @error('new_position_id') is-invalid @enderror">
                            @foreach($positions as $pos)
                                <option value="{{ $pos->id }}" {{ old('new_position_id', $promotion->proposed_position_id) == $pos->id ? 'selected' : '' }}>{{ $pos->title }}</option>
                            @endforeach
                        </select>
                        @error('new_position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Effective Date <span class="text-danger">*</span></label>
                        <input type="date" name="effective_date" class="form-control hcm-input @error('effective_date') is-invalid @enderror"
                               value="{{ old('effective_date', $promotion->effective_date?->format('Y-m-d')) }}">
                        @error('effective_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">New Salary</label>
                        <input type="number" name="new_salary" class="form-control hcm-input @error('new_salary') is-invalid @enderror"
                               value="{{ old('new_salary', $promotion->new_salary) }}" min="0">
                        @error('new_salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select hcm-input @error('status') is-invalid @enderror">
                            @foreach(['draft','for_review','approved','disapproved','implemented'] as $s)
                                <option value="{{ $s }}" {{ old('status', $promotion->status) === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                            @endforeach
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Reason <span class="text-danger">*</span></label>
                        <textarea name="reason" rows="4" class="form-control hcm-input @error('reason') is-invalid @enderror">{{ old('reason', $promotion->reason) }}</textarea>
                        @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                    <a href="{{ route('promotion.promotions.show', $promotion) }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
