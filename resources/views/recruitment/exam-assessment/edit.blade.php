@extends('layouts.app')

@section('title', 'Edit Exam / Assessment')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Edit Assessment</h1>
        <p class="hcm-page-subtitle">Update exam/assessment record</p>
    </div>
    <a href="{{ route('recruitment.exam-assessments.index') }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('recruitment.exam-assessments.update', $examAssessment) }}">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <h5 class="mb-4 fw-bold">Assessment Details</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Applicant <span class="text-danger">*</span></label>
                        <select name="applicant_id" class="form-select hcm-input @error('applicant_id') is-invalid @enderror">
                            <option value="">— Select Applicant —</option>
                            @foreach($applicants as $applicant)
                                <option value="{{ $applicant->id }}"
                                    {{ old('applicant_id', $examAssessment->applicant_id) == $applicant->id ? 'selected' : '' }}>
                                    {{ $applicant->full_name }} ({{ $applicant->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('applicant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Exam / Assessment Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control hcm-input @error('title') is-invalid @enderror"
                               value="{{ old('title', $examAssessment->title) }}">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Exam Date</label>
                        <input type="date" name="exam_date" class="form-control hcm-input @error('exam_date') is-invalid @enderror"
                               value="{{ old('exam_date', $examAssessment->exam_date?->format('Y-m-d')) }}">
                        @error('exam_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Score</label>
                        <input type="number" step="0.01" min="0" name="score"
                               class="form-control hcm-input @error('score') is-invalid @enderror"
                               value="{{ old('score', $examAssessment->score) }}">
                        @error('score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Max Score <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="1" name="max_score"
                               class="form-control hcm-input @error('max_score') is-invalid @enderror"
                               value="{{ old('max_score', $examAssessment->max_score) }}">
                        @error('max_score')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Result <span class="text-danger">*</span></label>
                        <select name="result" class="form-select hcm-input @error('result') is-invalid @enderror">
                            <option value="pending" {{ old('result', $examAssessment->result) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="passed"  {{ old('result', $examAssessment->result) === 'passed'  ? 'selected' : '' }}>Passed</option>
                            <option value="failed"  {{ old('result', $examAssessment->result) === 'failed'  ? 'selected' : '' }}>Failed</option>
                        </select>
                        @error('result')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Administered By</label>
                        <input type="text" name="administered_by"
                               class="form-control hcm-input @error('administered_by') is-invalid @enderror"
                               value="{{ old('administered_by', $examAssessment->administered_by) }}">
                        @error('administered_by')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="3"
                                  class="form-control hcm-input @error('notes') is-invalid @enderror">{{ old('notes', $examAssessment->notes) }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="hcm-card p-4">
                <h5 class="mb-3 fw-bold">Actions</h5>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-hcm-gold">
                        <i class="fas fa-save me-1"></i> Update Assessment
                    </button>
                    <a href="{{ route('recruitment.exam-assessments.index') }}" class="btn btn-hcm-outline">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
