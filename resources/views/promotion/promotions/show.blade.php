@extends('layouts.app')

@section('title', 'Promotion Request')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Promotion Request</h1>
        <p class="hcm-page-subtitle">{{ $promotion->employee->full_name ?? '—' }} → {{ $promotion->newPosition->title ?? '—' }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('promotion.promotions.edit', $promotion) }}" class="btn btn-hcm-primary">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('promotion.promotions.index') }}" class="btn btn-hcm-outline">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="hcm-card p-4 mb-4">
            <div class="d-flex justify-content-between mb-4">
                <h6 class="fw-bold mb-0">Request Details</h6>
                @php $statusColors = ['draft'=>'badge-secondary','for_review'=>'badge-warning','approved'=>'badge-success','disapproved'=>'badge-danger','implemented'=>'badge-info']; @endphp
                <span class="hcm-badge {{ $statusColors[$promotion->status] ?? 'badge-secondary' }}">
                        {{ ucfirst(str_replace('_',' ',$promotion->status)) }}
                </span>
            </div>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="detail-label">Employee</div>
                    <div class="detail-value">{{ $promotion->employee->full_name ?? '—' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Current Position</div>
                    <div class="detail-value">{{ $promotion->employee->position->title ?? '—' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">New Position</div>
                    <div class="detail-value fw-bold text-primary">{{ $promotion->newPosition->title ?? '—' }}</div>
                </div>
                <div class="col-sm-3">
                    <div class="detail-label">Effective Date</div>
                    <div class="detail-value">{{ $promotion->effective_date?->format('M d, Y') }}</div>
                </div>
                @if($promotion->new_salary)
                <div class="col-sm-3">
                    <div class="detail-label">New Salary</div>
                    <div class="detail-value">₱{{ number_format($promotion->new_salary) }}</div>
                </div>
                @endif
                @if($promotion->recommendedBy)
                <div class="col-sm-6">
                    <div class="detail-label">Recommended By</div>
                    <div class="detail-value">{{ $promotion->recommendedBy->full_name }}</div>
                </div>
                @endif
                @if($promotion->approvedBy)
                <div class="col-sm-6">
                    <div class="detail-label">Approved By</div>
                    <div class="detail-value">{{ $promotion->approvedBy->full_name }}
                        <span class="text-muted small">({{ $promotion->approved_at?->format('M d, Y') }})</span>
                    </div>
                </div>
                @endif
            </div>
            @if($promotion->reason)
            <div class="mt-4 border-top pt-3">
                <div class="detail-label mb-1">Justification</div>
                <div style="white-space: pre-line">{{ $promotion->reason }}</div>
            </div>
            @endif
            @if($promotion->remarks)
            <div class="mt-3 border-top pt-3">
                <div class="detail-label mb-1">Remarks</div>
                <div style="white-space: pre-line">{{ $promotion->remarks }}</div>
            </div>
            @endif
        </div>
    </div>
    <div class="col-lg-4">
        <div class="hcm-card p-4 mb-4">
            <h6 class="fw-bold mb-3">Update Status</h6>
            <form method="POST" action="{{ route('promotion.promotions.update-status', $promotion) }}">
                @csrf @method('PATCH')
                <div class="mb-2">
                    <select name="status" class="form-select hcm-input">
                        @foreach(['draft','for_review','approved','disapproved','implemented'] as $s)
                            <option value="{{ $s }}" {{ $promotion->status === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-2">
                    <textarea name="remarks" rows="2" class="form-control hcm-input"
                              placeholder="Optional remarks...">{{ $promotion->remarks }}</textarea>
                </div>
                <button class="btn btn-hcm-primary w-100">Update Status</button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.detail-label{font-size:.7rem;color:var(--hcm-text-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:2px;}
.detail-value{font-weight:500;}
</style>
@endpush
