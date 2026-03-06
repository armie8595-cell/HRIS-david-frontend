{{-- resources/views/discipline/cases/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Disciplinary Case')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('discipline.cases.index') }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>Cases</a>
        <h1 class="page-title">Case: {{ $case->case_number }}</h1>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#noticeModal">
            <i class="fas fa-file-alt me-1"></i> Issue Notice
        </button>
        <button class="hcm-btn hcm-btn-secondary ms-1" data-bs-toggle="modal" data-bs-target="#statusModal">
            <i class="fas fa-pen me-1"></i> Update Status
        </button>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="hcm-card">
            <div class="mb-3"><span class="text-muted d-block">Employee</span><strong class="fs-6">{{ $case->employee->full_name }}</strong></div>
            <div class="mb-3"><span class="text-muted d-block">Offense</span><strong>{{ $case->offense }}</strong></div>
            <div class="row g-2">
                <div class="col-6"><span class="text-muted d-block">Severity</span>
                    @php $sc = ['minor'=>'gold','moderate'=>'blue','major'=>'red','grave'=>'red'][$case->severity] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $sc }}">{{ ucfirst($case->severity) }}</span>
                </div>
                <div class="col-6"><span class="text-muted d-block">Status</span>
                    @php $st = ['open'=>'gold','under_review'=>'blue','resolved'=>'green','closed'=>'gray'][$case->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $st }}">{{ ucwords(str_replace('_',' ',$case->status)) }}</span>
                </div>
                <div class="col-6"><span class="text-muted d-block">Incident Date</span>{{ $case->incident_date?->format('M d, Y') }}</div>
                <div class="col-6"><span class="text-muted d-block">Filed By</span>{{ $case->filedBy->full_name ?? '—' }}</div>
            </div>
            @if($case->description)
            <div class="mt-3 pt-3 border-top"><span class="text-muted d-block mb-1">Facts / Description</span><p>{{ $case->description }}</p></div>
            @endif
            @if($case->resolution)
            <div class="mt-2"><span class="text-muted d-block mb-1">Resolution</span><p>{{ $case->resolution }}</p></div>
            @endif
        </div>
    </div>
    <div class="col-md-7">
        <div class="hcm-card">
            <h6 class="fw-700 mb-3">Notices Issued</h6>
            <div class="table-responsive">
                <table class="hcm-table">
                    <thead><tr><th>Type</th><th>Issued Date</th><th>Response Deadline</th><th>Responded</th></tr></thead>
                    <tbody>
                    @forelse($case->notices as $notice)
                    <tr>
                        <td><span class="hcm-badge hcm-badge-blue">{{ $notice->notice_type }}</span></td>
                        <td>{{ $notice->issued_date?->format('M d, Y') }}</td>
                        <td>{{ $notice->response_deadline?->format('M d, Y') ?? '—' }}</td>
                        <td>@if($notice->responded_at)<i class="fas fa-check text-success"></i> {{ $notice->responded_at->format('M d') }}@else<span class="text-muted">—</span>@endif</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">No notices issued.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Issue Notice Modal --}}
<div class="modal fade" id="noticeModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('discipline.cases.notices.store', $case) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Issue Notice</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Notice Type</label>
                        <select name="notice_type" class="form-select hcm-input">
                            <option value="NTE">Notice to Explain (NTE)</option>
                            <option value="NOD">Notice of Decision (NOD)</option>
                            <option value="Show Cause">Show Cause</option>
                            <option value="Preventive Suspension">Preventive Suspension</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Issued Date</label>
                        <input type="date" name="issued_date" value="{{ now()->toDateString() }}" class="form-control hcm-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Response Deadline</label>
                        <input type="date" name="response_deadline" class="form-control hcm-input">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Notice Content</label>
                        <textarea name="content" class="form-control hcm-input" rows="4"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Issue Notice</button></div>
            </div>
        </form>
    </div>
</div>

{{-- Update Status Modal --}}
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <form action="{{ route('discipline.cases.status', $case) }}" method="POST">
            @csrf @method('PATCH')
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Update Status</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label class="form-label">New Status</label>
                        <select name="status" class="form-select hcm-input">
                            <option value="open">Open</option>
                            <option value="under_review">Under Review</option>
                            <option value="resolved">Resolved</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Penalty / Resolution</label>
                        <select name="penalty" class="form-select hcm-input">
                            <option value="">— None / Pending —</option>
                            <option value="verbal_warning">Verbal Warning</option>
                            <option value="written_warning">Written Warning</option>
                            <option value="suspension">Suspension</option>
                            <option value="demotion">Demotion</option>
                            <option value="dismissal">Dismissal</option>
                            <option value="exonerated">Exonerated</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Resolution Notes</label>
                        <textarea name="resolution" class="form-control hcm-input" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Update</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
