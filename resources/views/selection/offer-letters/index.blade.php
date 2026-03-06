@extends('layouts.app')

@section('title', 'Offer Letters')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Offer Letters</h1>
        <p class="hcm-page-subtitle">Job offers extended to candidates</p>
    </div>
    <a href="{{ route('selection.offer-letters.create') }}" class="btn btn-hcm-gold">
        <i class="fas fa-file-contract me-1"></i> Create Offer Letter
    </a>
</div>

<div class="filter-bar mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <select name="status" class="form-select hcm-input">
                <option value="">All Status</option>
                @foreach(['draft','sent','accepted','declined','expired'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-hcm-primary flex-grow-1"><i class="fas fa-search me-1"></i> Filter</button>
            @if(request('status'))
                <a href="{{ route('selection.offer-letters.index') }}" class="btn btn-hcm-outline">Clear</a>
            @endif
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="table hcm-table">
            <thead>
                <tr>
                    <th>Applicant</th>
                    <th>Position</th>
                    <th>Salary Offered</th>
                    <th>Start Date</th>
                    <th>Response Deadline</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($offerLetters as $offer)
                @php
                    $statusColors = ['draft'=>'badge-secondary','sent'=>'badge-info','accepted'=>'badge-success','declined'=>'badge-danger','expired'=>'badge-warning'];
                @endphp
                <tr>
                    <td>
                        <a href="{{ route('selection.offer-letters.show', $offer) }}" class="text-decoration-none fw-semibold">
                            {{ $offer->applicant->full_name }}
                        </a>
                    </td>
                    <td>{{ $offer->jobPosting->title ?? '—' }}</td>
                    <td>₱{{ number_format($offer->salary_offered) }}</td>
                    <td>{{ $offer->start_date?->format('M d, Y') }}</td>
                    <td class="{{ $offer->expiry_date && $offer->expiry_date < now() && !in_array($offer->status, ['accepted','declined']) ? 'text-danger' : '' }}">
                        {{ $offer->response_deadline?->format('M d, Y') }}
                    </td>
                    <td>
                        <span class="hcm-badge {{ $statusColors[$offer->status] ?? 'badge-secondary' }}">
                            {{ ucfirst($offer->status) }}
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('selection.offer-letters.show', $offer) }}"
                               class="btn btn-sm btn-outline-secondary" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('selection.offer-letters.pdf', $offer) }}"
                               class="btn btn-sm btn-outline-danger" title="Download PDF"><i class="fas fa-file-pdf"></i></a>
                            <a href="{{ route('selection.offer-letters.edit', $offer) }}"
                               class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('selection.offer-letters.destroy', $offer) }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirmDelete()"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="hcm-empty-state">
                            <i class="fas fa-file-contract hcm-empty-icon"></i>
                            <p class="hcm-empty-title">No offer letters yet</p>
                            <p class="hcm-empty-desc">Create offer letters for successful candidates.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($offerLetters->hasPages())
        <div class="p-3">{{ $offerLetters->links() }}</div>
    @endif
</div>
@endsection
