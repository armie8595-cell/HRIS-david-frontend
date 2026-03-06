@extends('layouts.app')

@section('title', 'Performance Review')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Performance Review</h1>
        <p class="hcm-page-subtitle">{{ $review->employee->full_name ?? '—' }} · {{ $review->review_period }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('promotion.reviews.edit', $review) }}" class="btn btn-hcm-primary">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('promotion.reviews.index') }}" class="btn btn-hcm-outline">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="hcm-card p-4 mb-4">
            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <div class="detail-label">Employee</div>
                    <div class="detail-value">{{ $review->employee->full_name ?? '—' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Department</div>
                    <div class="detail-value">{{ $review->employee->department->name ?? '—' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Reviewer</div>
                    <div class="detail-value">{{ $review->reviewer->full_name ?? '—' }}</div>
                </div>
                <div class="col-sm-3">
                    <div class="detail-label">Period</div>
                    <div class="detail-value">{{ $review->review_period }}</div>
                </div>
                <div class="col-sm-3">
                    <div class="detail-label">Review Date</div>
                    <div class="detail-value">{{ $review->review_date?->format('M d, Y') }}</div>
                </div>
            </div>

            <h6 class="fw-bold mb-3 border-top pt-3">Scores</h6>
            @php
                $criteria = [
                    'kpi_score'        => 'KPI / Goal Achievement',
                    'attitude_score'   => 'Attitude & Behavior',
                    'skills_score'     => 'Skills & Competency',
                    'attendance_score' => 'Attendance & Punctuality',
                ];
            @endphp
            @foreach($criteria as $field => $label)
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted">{{ $label }}</span>
                <div>
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star small {{ $i <= $review->$field ? 'text-warning' : 'text-muted' }}"></i>
                    @endfor
                    <span class="ms-1 fw-semibold">{{ $review->$field }}/5</span>
                </div>
            </div>
            @endforeach

            <div class="border-top pt-3 mt-3">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Overall Rating</span>
                    <div>
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $review->overall_rating ? 'text-warning' : 'text-muted' }}"></i>
                        @endfor
                        <span class="ms-2 fw-bold">{{ $review->overall_rating }}/5</span>
                        <span class="hcm-badge badge-info ms-2">{{ App\Models\PerformanceReview::computeRatingLabel($review->overall_rating) }}</span>
                    </div>
                </div>
            </div>

            @if($review->comments)
            <div class="mt-4 border-top pt-3">
                <div class="detail-label mb-1">Comments / Observations</div>
                <div style="white-space: pre-line">{{ $review->comments }}</div>
            </div>
            @endif

            @if($review->goals)
            <div class="mt-3 border-top pt-3">
                <div class="detail-label mb-1">Goals for Next Period</div>
                <div style="white-space: pre-line">{{ $review->goals }}</div>
            </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-4 text-center">Score Chart</h6>
            <canvas id="radarChart" width="280" height="280"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script>
const ctx = document.getElementById('radarChart').getContext('2d');
new Chart(ctx, {
    type: 'radar',
    data: {
        labels: ['KPI', 'Attitude', 'Skills', 'Attendance'],
        datasets: [{
            label: '{{ $review->employee->full_name ?? "Score" }}',
            data: [
                {{ $review->kpi_score }},
                {{ $review->attitude_score }},
                {{ $review->skills_score }},
                {{ $review->attendance_score }}
            ],
            borderColor: '#1565C0',
            backgroundColor: 'rgba(21,101,192,0.15)',
            pointBackgroundColor: '#1565C0',
            borderWidth: 2
        }]
    },
    options: {
        scales: { r: { min: 0, max: 5, ticks: { stepSize: 1 } } },
        plugins: { legend: { display: false } }
    }
});
</script>
@endpush
@endsection

@push('styles')
<style>
.detail-label{font-size:.7rem;color:var(--hcm-text-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:2px;}
.detail-value{font-weight:500;}
</style>
@endpush
