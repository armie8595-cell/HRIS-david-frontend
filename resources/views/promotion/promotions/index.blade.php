@extends('layouts.app')

@section('title', 'Promotion Requests')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Promotion Requests</h1>
        <p class="hcm-page-subtitle">Track employee promotion and advancement requests</p>
    </div>
    <a href="{{ route('promotion.promotions.create') }}" class="btn btn-hcm-gold">
        <i class="fas fa-arrow-up me-1"></i> New Request
    </a>
</div>

<div class="filter-bar mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <select name="status" class="form-select hcm-input">
                <option value="">All Status</option>
                @foreach(['draft','for_review','approved','disapproved','implemented'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-hcm-primary flex-grow-1"><i class="fas fa-search me-1"></i> Filter</button>
            @if(request('status'))
                <a href="{{ route('promotion.promotions.index') }}" class="btn btn-hcm-outline">Clear</a>
            @endif
        </div>
    </form>
</div>

{{-- Kanban by status --}}
<div class="kanban-board">
    @php
        $statusColors = ['draft'=>'#6c757d','for_review'=>'#F4A900','approved'=>'#2E7D32','disapproved'=>'#c62828','implemented'=>'#1565C0'];
        $grouped = $promotions->groupBy('status');
    @endphp
    @foreach(['draft','for_review','approved','disapproved','implemented'] as $status)
    <div class="kanban-column">
        <div class="kanban-column-header" style="border-top: 3px solid {{ $statusColors[$status] }}">
            <span class="fw-bold">{{ ucfirst(str_replace('_',' ',$status)) }}</span>
            <span class="hcm-badge badge-info">{{ $grouped->get($status, collect())->count() }}</span>
        </div>
        <div class="kanban-cards">
            @forelse($grouped->get($status, collect()) as $promo)
            <div class="kanban-card">
                <div class="fw-semibold mb-1">{{ $promo->employee->full_name ?? '—' }}</div>
                <div class="small text-muted mb-1">→ {{ $promo->newPosition->title ?? '—' }}</div>
                @if($promo->new_salary)
                <div class="small text-muted mb-2">₱{{ number_format($promo->new_salary) }}/mo</div>
                @endif
                <div class="small text-muted mb-2">{{ $promo->effective_date?->format('M d, Y') }}</div>
                <a href="{{ route('promotion.promotions.show', $promo) }}"
                   class="btn btn-sm btn-hcm-outline w-100">View</a>
            </div>
            @empty
            <div class="kanban-empty">No requests</div>
            @endforelse
        </div>
    </div>
    @endforeach
</div>
@endsection
