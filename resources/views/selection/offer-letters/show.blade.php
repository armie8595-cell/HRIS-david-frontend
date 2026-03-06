@extends('layouts.app')

@section('title', 'Offer Letter')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Offer Letter</h1>
        <p class="hcm-page-subtitle">{{ $offerLetter->applicant->full_name }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('selection.offer-letters.pdf', $offerLetter) }}"
           class="btn btn-hcm-gold" target="_blank">
            <i class="fas fa-file-pdf me-1"></i> Download PDF
        </a>
        <a href="{{ route('selection.offer-letters.edit', $offerLetter) }}" class="btn btn-hcm-primary">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('selection.offer-letters.index') }}" class="btn btn-hcm-outline">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Offer Preview --}}
        <div class="hcm-card p-4 mb-4">
            <div class="d-flex justify-content-between mb-4">
                <div>
                    <h6 class="text-muted small text-uppercase mb-1">Issued On</h6>
                    <strong>{{ $offerLetter->issued_at?->format('F d, Y') ?? $offerLetter->created_at->format('F d, Y') }}</strong>
                </div>
                @php
                    $statusColors = ['draft'=>'badge-secondary','sent'=>'badge-info','accepted'=>'badge-success','declined'=>'badge-danger','expired'=>'badge-warning'];
                @endphp
                <span class="hcm-badge {{ $statusColors[$offerLetter->status] ?? 'badge-secondary' }} badge-lg">
                    {{ ucfirst($offerLetter->status) }}
                </span>
            </div>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="detail-label">Candidate</div>
                    <div class="detail-value">{{ $offerLetter->applicant->full_name }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Position Offered</div>
                    <div class="detail-value">{{ $offerLetter->jobPosting->title ?? '—' }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="detail-label">Monthly Salary</div>
                    <div class="detail-value fw-bold text-primary">₱{{ number_format($offerLetter->salary_offered) }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="detail-label">Start Date</div>
                    <div class="detail-value">{{ $offerLetter->start_date?->format('F d, Y') }}</div>
                </div>
                <div class="col-sm-4">
                    <div class="detail-label">Response Deadline</div>
                    <div class="detail-value {{ $offerLetter->response_deadline && $offerLetter->response_deadline < now() && $offerLetter->status === 'pending' ? 'text-danger' : '' }}">
                        {{ $offerLetter->response_deadline?->format('F d, Y') }}
                    </div>
                </div>
                @if($offerLetter->benefits && count($offerLetter->benefits))
                <div class="col-12">
                    <div class="detail-label mb-1">Benefits</div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($offerLetter->benefits as $benefit)
                            <span class="hcm-badge badge-info">{{ $benefit }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
                @if($offerLetter->notes)
                <div class="col-12">
                    <div class="detail-label mb-1">Additional Notes</div>
                    <div class="text-dark" style="white-space: pre-line">{{ $offerLetter->notes }}</div>
                </div>
                @endif
                <div class="col-sm-6">
                    <div class="detail-label">Issued By</div>
                    <div class="detail-value">{{ $offerLetter->issuedBy->full_name ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="hcm-card p-4 mb-4">
            <h6 class="fw-bold mb-3">Update Status</h6>
            <form method="POST" action="{{ route('selection.offer-letters.status', $offerLetter) }}">
                @csrf @method('PATCH')
                <div class="mb-2">
                                    <select name="status" class="form-select hcm-input">
                        @foreach(['draft','sent','accepted','declined','expired'] as $s)
                            <option value="{{ $s }}" {{ $offerLetter->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-hcm-primary w-100">Update Status</button>
            </form>
        </div>

        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3">Applicant</h6>
            <div class="fw-semibold">{{ $offerLetter->applicant->full_name }}</div>
            <div class="small text-muted">{{ $offerLetter->applicant->email }}</div>
            @if($offerLetter->applicant->phone)
            <div class="small text-muted">{{ $offerLetter->applicant->phone }}</div>
            @endif
            <div class="mt-3 d-grid">
                <a href="{{ route('recruitment.applicants.show', $offerLetter->applicant) }}"
                   class="btn btn-hcm-outline btn-sm">View Profile</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.detail-label{font-size:.7rem;color:var(--hcm-text-muted);text-transform:uppercase;letter-spacing:.05em;margin-bottom:2px;}
.detail-value{font-weight:500;}
.badge-lg{font-size:.85rem;padding:.4em .75em;}
</style>
@endpush
