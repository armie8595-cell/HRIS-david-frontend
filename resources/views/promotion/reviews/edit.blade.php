@extends('layouts.app')

@section('title', 'Edit Performance Review')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Edit Performance Review</h1>
        <p class="hcm-page-subtitle">{{ $review->employee->full_name ?? '—' }}</p>
    </div>
    <a href="{{ route('promotion.reviews.show', $review) }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('promotion.reviews.update', $review) }}">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4 mb-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-select hcm-input @error('employee_id') is-invalid @enderror">
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ old('employee_id', $review->employee_id) == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                        @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Reviewer <span class="text-danger">*</span></label>
                        <select name="reviewer_id" class="form-select hcm-input @error('reviewer_id') is-invalid @enderror">
                            @foreach($reviewers as $reviewer)
                                <option value="{{ $reviewer->id }}" {{ old('reviewer_id', $review->reviewer_id) == $reviewer->id ? 'selected' : '' }}>{{ $reviewer->full_name }}</option>
                            @endforeach
                        </select>
                        @error('reviewer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Review Period <span class="text-danger">*</span></label>
                        <select name="review_period" class="form-select hcm-input @error('review_period') is-invalid @enderror">
                            @foreach(['Q1','Q2','Q3','Q4','Annual'] as $p)
                                <option value="{{ $p }}" {{ old('review_period', $review->review_period) === $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                        @error('review_period')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Review Date <span class="text-danger">*</span></label>
                        <input type="date" name="review_date" class="form-control hcm-input @error('review_date') is-invalid @enderror"
                               value="{{ old('review_date', $review->review_date?->format('Y-m-d')) }}">
                        @error('review_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @php $criteria = ['kpi_score'=>'KPI','attitude_score'=>'Attitude','skills_score'=>'Skills','attendance_score'=>'Attendance']; @endphp
                    @foreach($criteria as $field => $label)
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">{{ $label }} Score <span class="text-danger">*</span></label>
                        <input type="number" name="{{ $field }}" class="form-control hcm-input @error($field) is-invalid @enderror"
                               value="{{ old($field, $review->$field) }}" min="1" max="5" step="0.1">
                        @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    @endforeach
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Overall Rating <span class="text-danger">*</span></label>
                        <input type="number" name="overall_rating" class="form-control hcm-input @error('overall_rating') is-invalid @enderror"
                               value="{{ old('overall_rating', $review->overall_rating) }}" min="1" max="5" step="0.1">
                        @error('overall_rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Comments</label>
                        <textarea name="comments" rows="3" class="form-control hcm-input">{{ old('comments', $review->comments) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Goals for Next Period</label>
                        <textarea name="goals" rows="3" class="form-control hcm-input">{{ old('goals', $review->goals) }}</textarea>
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
                    <a href="{{ route('promotion.reviews.show', $review) }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
