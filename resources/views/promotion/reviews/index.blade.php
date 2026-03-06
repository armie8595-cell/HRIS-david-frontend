@extends('layouts.app')

@section('title', 'Performance Reviews')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Performance Reviews</h1>
        <p class="hcm-page-subtitle">Employee performance evaluations</p>
    </div>
    <a href="{{ route('promotion.reviews.create') }}" class="btn btn-hcm-gold">
        <i class="fas fa-plus me-1"></i> New Review
    </a>
</div>

<div class="filter-bar mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <select name="department_id" class="form-select hcm-input">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="text" name="period" class="form-control hcm-input"
                   placeholder="Period e.g. Q1 2025" value="{{ request('period') }}">
        </div>
        <div class="col-md-2">
            <select name="rating" class="form-select hcm-input">
                <option value="">All Ratings</option>
                @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                @endfor
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-hcm-primary flex-grow-1"><i class="fas fa-search me-1"></i> Filter</button>
            @if(request()->hasAny(['department_id','period','rating']))
                <a href="{{ route('promotion.reviews.index') }}" class="btn btn-hcm-outline">Clear</a>
            @endif
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="table hcm-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Reviewer</th>
                    <th>Period</th>
                    <th>Review Date</th>
                    <th class="text-center">Overall Rating</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $review->employee->full_name ?? '—' }}</div>
                        <div class="small text-muted">{{ $review->employee->department->name ?? '' }}</div>
                    </td>
                    <td>{{ $review->reviewer->full_name ?? '—' }}</td>
                    <td>{{ $review->review_period }}</td>
                    <td>{{ $review->review_date?->format('M d, Y') }}</td>
                    <td class="text-center">
                        <div class="star-rating-display">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $review->overall_rating ? 'text-warning' : 'text-muted' }} small"></i>
                            @endfor
                        </div>
                        <div class="small text-muted">{{ App\Models\PerformanceReview::computeRatingLabel($review->overall_rating) }}</div>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('promotion.reviews.show', $review) }}"
                               class="btn btn-sm btn-outline-secondary" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('promotion.reviews.edit', $review) }}"
                               class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('promotion.reviews.destroy', $review) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirmDelete()"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="hcm-empty-state">
                            <i class="fas fa-star hcm-empty-icon"></i>
                            <p class="hcm-empty-title">No performance reviews yet</p>
                            <p class="hcm-empty-desc">Start evaluating employees to track performance.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reviews->hasPages())
        <div class="p-3">{{ $reviews->links() }}</div>
    @endif
</div>
@endsection
