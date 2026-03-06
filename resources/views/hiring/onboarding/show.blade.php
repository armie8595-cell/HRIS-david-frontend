@extends('layouts.app')

@section('title', 'Onboarding Details')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Onboarding Details</h1>
        <p class="hcm-page-subtitle">
            {{ $newHire->applicant ? $newHire->applicant->full_name : ($newHire->user ? $newHire->user->full_name : 'New Hire #' . $newHire->id) }}
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('hiring.onboarding.edit', $newHire) }}" class="btn btn-hcm-primary">
            <i class="fas fa-edit me-1"></i> Edit
        </a>
        <a href="{{ route('hiring.onboarding.index') }}" class="btn btn-hcm-outline">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="row g-4">
    {{-- Main Info --}}
    <div class="col-lg-8">
        <div class="hcm-card p-4 mb-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Employee Information</h6>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="detail-label">Full Name</div>
                    <div class="detail-value">
                        {{ $newHire->applicant ? $newHire->applicant->full_name : ($newHire->user ? $newHire->user->full_name : '—') }}
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Department</div>
                    <div class="detail-value">{{ $newHire->department->name ?? '—' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="detail-label">Position</div>
                    <div class="detail-value">{{ $newHire->position->title ?? '—' }}</div>
                </div>
                <div class="col-sm-3">
                    <div class="detail-label">Start Date</div>
                    <div class="detail-value">{{ $newHire->start_date?->format('M d, Y') ?? '—' }}</div>
                </div>
                <div class="col-sm-3">
                    <div class="detail-label">Status</div>
                    @php $statusColors = ['pre-boarding'=>'badge-warning','onboarding'=>'badge-info','probationary'=>'badge-secondary','regularized'=>'badge-success']; @endphp
                    <div class="detail-value">
                        <span class="hcm-badge {{ $statusColors[$newHire->status] ?? 'badge-secondary' }}">
                            {{ ucfirst(str_replace('-',' ',$newHire->status)) }}
                        </span>
                    </div>
                </div>
                @if($newHire->notes)
                <div class="col-12">
                    <div class="detail-label">Notes</div>
                    <div class="detail-value" style="white-space: pre-line">{{ $newHire->notes }}</div>
                </div>
                @endif
            </div>
        </div>

        {{-- Checklist Progress --}}
        @if($newHire->onboardingChecklist)
        <div class="hcm-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                <h6 class="fw-bold mb-0">{{ $newHire->onboardingChecklist->name }}</h6>
                <span class="fw-bold text-primary">{{ $newHire->checklist_progress_percent }}%</span>
            </div>
            <div class="progress mb-4" style="height:8px">
                <div class="progress-bar bg-primary" style="width:{{ $newHire->checklist_progress_percent }}%"></div>
            </div>
            @if($newHire->onboardingChecklist->items)
            <div class="row g-2">
                @foreach($newHire->onboardingChecklist->items as $item)
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success small"></i>
                        <span class="small">{{ $item }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif

        {{-- Documents --}}
        <div class="hcm-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                <h6 class="fw-bold mb-0">Documents ({{ $newHire->documents->count() }})</h6>
            </div>

            {{-- Upload Form --}}
            <form method="POST" action="{{ route('hiring.onboarding.upload-document', $newHire) }}"
                  enctype="multipart/form-data" class="mb-4">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <input type="text" name="name" class="form-control hcm-input"
                               placeholder="Document Name" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="type" class="form-control hcm-input" placeholder="Type (optional)">
                    </div>
                    <div class="col-md-3">
                        <input type="file" name="file_path" class="form-control hcm-input" required
                               accept=".pdf,.doc,.docx,.jpg,.png">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-hcm-primary w-100">Upload</button>
                    </div>
                </div>
            </form>

            @if($newHire->documents->count())
            <div class="table-responsive">
                <table class="table hcm-table mb-0">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Type</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($newHire->documents as $doc)
                        <tr>
                            <td>{{ $doc->name }}</td>
                            <td>{{ $doc->type ?? '—' }}</td>
                            <td>{{ $doc->submitted_at?->format('M d, Y') }}</td>
                            <td>
                                <span class="hcm-badge {{ $doc->status_badge }}">{{ ucfirst($doc->status) }}</span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <form method="POST" action="{{ route('hiring.onboarding.document-status', $doc) }}">
                                        @csrf
                                        <select name="status" class="form-select form-select-sm hcm-input d-inline-block"
                                                style="width:auto" onchange="this.form.submit()">
                                            @foreach(['pending','submitted','verified','rejected'] as $s)
                                                <option value="{{ $s }}" {{ $doc->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted small text-center py-2">No documents uploaded yet.</p>
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3">Update Status</h6>
            <form method="POST" action="{{ route('hiring.onboarding.update', $newHire) }}">
                @csrf @method('PUT')
                <input type="hidden" name="department_id" value="{{ $newHire->department_id }}">
                <input type="hidden" name="position_id" value="{{ $newHire->position_id }}">
                <input type="hidden" name="start_date" value="{{ $newHire->start_date?->format('Y-m-d') }}">
                <div class="mb-2">
                    <select name="status" class="form-select hcm-input">
                        @foreach(['pre-boarding','onboarding','probationary','regularized'] as $s)
                            <option value="{{ $s }}" {{ $newHire->status === $s ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('-',' ',$s)) }}
                            </option>
                        @endforeach
                    </select>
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
