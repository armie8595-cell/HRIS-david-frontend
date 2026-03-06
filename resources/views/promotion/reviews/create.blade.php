@extends('layouts.app')

@section('title', 'New Performance Review')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">New Performance Review</h1>
        <p class="hcm-page-subtitle">Submit an employee performance evaluation</p>
    </div>
    <a href="{{ route('promotion.reviews.index') }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>

<form method="POST" action="{{ route('promotion.reviews.store') }}">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="hcm-card p-4 mb-4">
                <h5 class="mb-4 fw-bold">Review Information</h5>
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
                        <label class="form-label fw-semibold">Reviewer <span class="text-danger">*</span></label>
                        <select name="reviewer_id" class="form-select hcm-input @error('reviewer_id') is-invalid @enderror">
                            <option value="">Select Reviewer</option>
                            @foreach($reviewers as $reviewer)
                                <option value="{{ $reviewer->id }}" {{ old('reviewer_id', auth()->id()) == $reviewer->id ? 'selected' : '' }}>{{ $reviewer->full_name }}</option>
                            @endforeach
                        </select>
                        @error('reviewer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Review Period <span class="text-danger">*</span></label>
                        <select name="review_period" class="form-select hcm-input @error('review_period') is-invalid @enderror">
                            <option value="">Select Period</option>
                            @foreach(['Q1','Q2','Q3','Q4','Annual'] as $p)
                                <option value="{{ $p }}" {{ old('review_period') === $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                        @error('review_period')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Review Date <span class="text-danger">*</span></label>
                        <input type="date" name="review_date" class="form-control hcm-input @error('review_date') is-invalid @enderror"
                               value="{{ old('review_date', date('Y-m-d')) }}">
                        @error('review_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="hcm-card p-4 mb-4">
                <h5 class="mb-4 fw-bold">Scoring (1–5)</h5>
                @php
                    $criteria = [
                        'kpi_score'        => 'KPI / Goal Achievement',
                        'attitude_score'   => 'Attitude & Behavior',
                        'skills_score'     => 'Skills & Competency',
                        'attendance_score' => 'Attendance & Punctuality',
                    ];
                @endphp
                @foreach($criteria as $field => $label)
                <div class="mb-4">
                    <label class="form-label fw-semibold">{{ $label }} <span class="text-danger">*</span></label>
                    <div class="d-flex gap-3" id="{{ $field }}_row">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="star-label d-flex flex-column align-items-center gap-1" style="cursor:pointer">
                            <input type="radio" name="{{ $field }}" value="{{ $i }}"
                                   {{ old($field) == $i ? 'checked' : '' }}
                                   style="display:none" class="score-radio" data-field="{{ $field }}">
                            <i class="fas fa-star star-icon text-muted" data-value="{{ $i }}" style="font-size:1.5rem"></i>
                            <span class="small text-muted">{{ $i }}</span>
                        </label>
                        @endfor
                    </div>
                    @error($field)<div class="small text-danger">{{ $message }}</div>@enderror
                </div>
                @endforeach
            </div>

            <div class="hcm-card p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Overall Rating <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="overall_rating" id="overall_rating"
                                   class="form-control hcm-input @error('overall_rating') is-invalid @enderror"
                                   value="{{ old('overall_rating') }}" min="1" max="5" step="0.1"
                                   placeholder="1.0 – 5.0">
                            <span class="input-group-text" id="rating_label">—</span>
                        </div>
                        @error('overall_rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Comments / Observations</label>
                        <textarea name="comments" rows="3" class="form-control hcm-input @error('comments') is-invalid @enderror"
                                  placeholder="Overall performance observations...">{{ old('comments') }}</textarea>
                        @error('comments')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Goals for Next Period</label>
                        <textarea name="goals" rows="3" class="form-control hcm-input @error('goals') is-invalid @enderror"
                                  placeholder="Set goals for the next review period...">{{ old('goals') }}</textarea>
                        @error('goals')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="hcm-card p-4">
                <h6 class="fw-bold mb-3">Rating Scale</h6>
                <div class="small">
                    <div class="d-flex justify-content-between mb-1">
                        <span>5 Stars</span><span class="fw-semibold text-success">Outstanding</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>4 Stars</span><span class="fw-semibold text-primary">Exceeds Expectations</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>3 Stars</span><span class="fw-semibold text-info">Meets Expectations</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>2 Stars</span><span class="fw-semibold text-warning">Needs Improvement</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>1 Star</span><span class="fw-semibold text-danger">Unsatisfactory</span>
                    </div>
                </div>
                <hr>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-hcm-primary">
                        <i class="fas fa-star me-1"></i> Submit Review
                    </button>
                    <a href="{{ route('promotion.reviews.index') }}" class="btn btn-hcm-outline">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
document.querySelectorAll('.score-radio').forEach(radio => {
    radio.addEventListener('change', function () {
        const field = this.dataset.field;
        const val   = parseInt(this.value);
        document.querySelectorAll(`[data-field="${field}"]`)
            .forEach((r, idx) => {
                const icon = r.closest('.star-label').querySelector('.star-icon');
                icon.classList.toggle('text-warning', idx < val);
                icon.classList.toggle('text-muted', idx >= val);
            });
        autoCalcOverall();
    });
});

document.querySelectorAll('.star-icon').forEach(icon => {
    icon.addEventListener('click', function () {
        const label = this.closest('.star-label');
        const radio = label.querySelector('input[type=radio]');
        radio.checked = true;
        radio.dispatchEvent(new Event('change'));
    });
});

function autoCalcOverall() {
    const fields = ['kpi_score','attitude_score','skills_score','attendance_score'];
    const values = fields.map(f => {
        const checked = document.querySelector(`input[name="${f}"]:checked`);
        return checked ? parseFloat(checked.value) : 0;
    });
    const filled = values.filter(v => v > 0);
    if (filled.length === fields.length) {
        const avg = (filled.reduce((a, b) => a + b, 0) / filled.length).toFixed(1);
        document.getElementById('overall_rating').value = avg;
        updateRatingLabel(avg);
    }
}

function updateRatingLabel(val) {
    const labels = {5:'Outstanding', 4:'Exceeds Expectations', 3:'Meets Expectations', 2:'Needs Improvement', 1:'Unsatisfactory'};
    document.getElementById('rating_label').textContent = labels[Math.round(val)] || '—';
}

document.getElementById('overall_rating').addEventListener('input', function () {
    updateRatingLabel(this.value);
});
</script>
@endpush
@endsection
