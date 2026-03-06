{{-- File: resources/views/employees/show.blade.php — 201 File / Profile --}}
@extends('layouts.app')
@section('title', $employee->full_name . ' — 201 File')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('employees.index') }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>Directory</a>
        <h1 class="page-title">{{ $employee->full_name }}</h1>
        <p class="page-subtitle">{{ $employee->employee_id }} · {{ $employee->position->title ?? 'No Position' }} · {{ $employee->department->name ?? 'No Department' }}</p>
    </div>
    <div class="page-header-right">
        <a href="{{ route('employees.pds', $employee) }}" class="hcm-btn hcm-btn-ghost me-1">
            <i class="fas fa-id-card me-1"></i> PDS Form
        </a>
        @if($employee->pds)
        <a href="{{ route('employees.pds.print', $employee) }}" target="_blank" class="hcm-btn hcm-btn-ghost me-1">
            <i class="fas fa-print me-1"></i> Print PDS
        </a>
        @endif
        <a href="{{ route('employees.edit', $employee) }}" class="hcm-btn hcm-btn-primary">
            <i class="fas fa-pen me-1"></i> Edit Profile
        </a>
    </div>
</div>

{{-- Profile header card --}}
<div class="hcm-card mb-4 p-4">
    <div class="d-flex align-items-center gap-4 flex-wrap">
        <img src="{{ $employee->profile_photo_url }}" class="rounded-circle border" width="80" height="80" alt="">
        <div class="flex-fill">
            <h4 class="mb-0 fw-700">{{ $employee->full_name }}</h4>
            <div class="text-muted">{{ $employee->email }}</div>
            <div class="d-flex gap-3 mt-2 flex-wrap">
                <span class="hcm-badge hcm-badge-blue">{{ $employee->employee_id }}</span>
                @php $statusMap = ['active'=>'green','inactive'=>'gray','on_leave'=>'gold','terminated'=>'red']; @endphp
                <span class="hcm-badge hcm-badge-{{ $statusMap[$employee->status] ?? 'gray' }}">{{ ucfirst(str_replace('_',' ',$employee->status)) }}</span>
                @if($employee->phone)<span class="text-muted"><i class="fas fa-phone me-1"></i>{{ $employee->phone }}</span>@endif
            </div>
        </div>
    </div>
</div>

{{-- Tabs --}}
<ul class="nav nav-tabs hcm-tabs mb-4" id="empTabs">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-documents"><i class="fas fa-folder-open me-1"></i>Documents</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-contracts"><i class="fas fa-file-contract me-1"></i>Contracts</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-dependents"><i class="fas fa-people-roof me-1"></i>Dependents</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-emergency"><i class="fas fa-phone-volume me-1"></i>Emergency Contacts</a></li>
</ul>

<div class="tab-content">
    {{-- 201 Documents --}}
    <div class="tab-pane fade show active" id="tab-documents">
        <div class="hcm-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0">Documents</h6>
                <button class="hcm-btn hcm-btn-sm hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#addDocModal">
                    <i class="fas fa-plus me-1"></i> Add Document
                </button>
            </div>
            <div class="table-responsive">
                <table class="hcm-table">
                    <thead><tr><th>Type</th><th>Document Name</th><th>Date Submitted</th><th>Expiry</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($employee->documents201 as $doc)
                        <tr>
                            <td><span class="hcm-badge hcm-badge-blue">{{ $doc->document_type }}</span></td>
                            <td>
                                {{ $doc->document_name }}
                                @if($doc->file_path)
                                    <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" class="ms-1 text-muted" title="View file"><i class="fas fa-external-link-alt"></i></a>
                                @endif
                            </td>
                            <td>{{ $doc->date_submitted?->format('M d, Y') ?? '—' }}</td>
                            <td>{{ $doc->expiry_date?->format('M d, Y') ?? '—' }}</td>
                            <td><span class="hcm-badge hcm-badge-{{ $doc->status=='verified'?'green':($doc->status=='expired'?'red':'gold') }}">{{ ucfirst($doc->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">No documents on file.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Contracts --}}
    <div class="tab-pane fade" id="tab-contracts">
        <div class="hcm-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0">Employment Contracts</h6>
                <button class="hcm-btn hcm-btn-sm hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#addContractModal">
                    <i class="fas fa-plus me-1"></i> Add Contract
                </button>
            </div>
            <div class="table-responsive">
                <table class="hcm-table">
                    <thead><tr><th>Type</th><th>Start Date</th><th>End Date</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($employee->contracts as $c)
                        <tr>
                            <td>{{ ucfirst($c->contract_type) }}</td>
                            <td>{{ $c->start_date->format('M d, Y') }}</td>
                            <td>{{ $c->end_date?->format('M d, Y') ?? 'Open-ended' }}</td>
                            <td><span class="hcm-badge hcm-badge-{{ $c->status=='active'?'green':($c->status=='expired'?'red':'gray') }}">{{ ucfirst($c->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No contracts on file.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Dependents --}}
    <div class="tab-pane fade" id="tab-dependents">
        <div class="hcm-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0">Dependents &amp; Beneficiaries</h6>
                <button class="hcm-btn hcm-btn-sm hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#addDependentModal">
                    <i class="fas fa-plus me-1"></i> Add Dependent
                </button>
            </div>
            <div class="table-responsive">
                <table class="hcm-table">
                    <thead><tr><th>Name</th><th>Relationship</th><th>Birthdate</th><th>Beneficiary</th><th>Contact</th><th></th></tr></thead>
                    <tbody>
                        @forelse($employee->dependents as $dep)
                        <tr>
                            <td class="fw-600">{{ $dep->name }}</td>
                            <td>{{ ucfirst($dep->relationship) }}</td>
                            <td>{{ $dep->birthdate?->format('M d, Y') ?? '—' }}</td>
                            <td>
                                @if($dep->is_beneficiary)
                                    <span class="hcm-badge hcm-badge-green"><i class="fas fa-check me-1"></i>Yes</span>
                                @else
                                    <span class="text-muted">No</span>
                                @endif
                            </td>
                            <td>{{ $dep->contact_number ?? '—' }}</td>
                            <td>
                                <form action="{{ route('employees.dependents.destroy', $dep) }}" method="POST"
                                      onsubmit="return confirm('Remove this dependent?')">
                                    @csrf @method('DELETE')
                                    <button class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" type="submit" title="Remove">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">No dependents added.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Emergency Contacts --}}
    <div class="tab-pane fade" id="tab-emergency">
        <div class="hcm-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0">Emergency Contacts</h6>
                <button class="hcm-btn hcm-btn-sm hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#addEmergencyModal">
                    <i class="fas fa-plus me-1"></i> Add Contact
                </button>
            </div>
            <div class="table-responsive">
                <table class="hcm-table">
                    <thead><tr><th>Name</th><th>Relationship</th><th>Primary Phone</th><th>Alt Phone</th><th>Address</th><th></th></tr></thead>
                    <tbody>
                        @forelse($employee->emergencyContacts as $ec)
                        <tr>
                            <td class="fw-600">{{ $ec->name }}</td>
                            <td>{{ ucfirst($ec->relationship) }}</td>
                            <td>{{ $ec->phone }}</td>
                            <td>{{ $ec->phone_alt ?? '—' }}</td>
                            <td>{{ $ec->address ?? '—' }}</td>
                            <td>
                                <form action="{{ route('employees.emergency-contacts.destroy', $ec) }}" method="POST"
                                      onsubmit="return confirm('Remove this contact?')">
                                    @csrf @method('DELETE')
                                    <button class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" type="submit">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">No emergency contacts added.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ── Modals ──────────────────────────────────────────────────────── --}}

{{-- Add Document --}}
<div class="modal fade" id="addDocModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('employees.documents.store', $employee) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Upload 201 Document</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Document Type</label>
                        <select name="document_type" class="form-select hcm-input" required>
                            @foreach(['SSS','PhilHealth','Pag-IBIG','TIN','NBI Clearance','Police Clearance','Medical Certificate','Birth Certificate','Diploma','Transcript','Others'] as $t)
                                <option>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Document Name</label>
                        <input type="text" name="document_name" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date Submitted</label>
                        <input type="date" name="date_submitted" class="form-control hcm-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Expiry Date</label>
                        <input type="date" name="expiry_date" class="form-control hcm-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select hcm-input">
                            <option value="submitted">Submitted</option>
                            <option value="verified">Verified</option>
                            <option value="expired">Expired</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">File (optional)</label>
                        <input type="file" name="file" class="form-control hcm-input">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control hcm-input" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Upload</button></div>
            </div>
        </form>
    </div>
</div>

{{-- Add Contract --}}
<div class="modal fade" id="addContractModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('employees.contracts.store', $employee) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Contract</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Contract Type</label>
                        <select name="contract_type" class="form-select hcm-input" required>
                            <option value="regular">Regular</option>
                            <option value="probationary">Probationary</option>
                            <option value="contractual">Contractual</option>
                            <option value="project">Project-Based</option>
                            <option value="seasonal">Seasonal</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control hcm-input">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select hcm-input">
                            <option value="active">Active</option>
                            <option value="expired">Expired</option>
                            <option value="terminated">Terminated</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Contract File (optional)</label>
                        <input type="file" name="file" class="form-control hcm-input">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Terms / Notes</label>
                        <textarea name="terms" class="form-control hcm-input" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Save Contract</button></div>
            </div>
        </form>
    </div>
</div>

{{-- Add Dependent --}}
<div class="modal fade" id="addDependentModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('employees.dependents.store', $employee) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Dependent</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Relationship</label>
                        <select name="relationship" class="form-select hcm-input">
                            <option>Spouse</option><option>Child</option><option>Parent</option>
                            <option>Sibling</option><option>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Birthdate</label>
                        <input type="date" name="birthdate" class="form-control hcm-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Civil Status</label>
                        <input type="text" name="civil_status" class="form-control hcm-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Contact #</label>
                        <input type="text" name="contact_number" class="form-control hcm-input">
                    </div>
                    <div class="col-12 form-check ms-2">
                        <input class="form-check-input" type="checkbox" name="is_beneficiary" value="1" id="chkBen">
                        <label class="form-check-label" for="chkBen">Mark as Beneficiary</label>
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Add Dependent</button></div>
            </div>
        </form>
    </div>
</div>

{{-- Add Emergency Contact --}}
<div class="modal fade" id="addEmergencyModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('employees.emergency-contacts.store', $employee) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Add Emergency Contact</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Relationship</label>
                        <select name="relationship" class="form-select hcm-input">
                            <option>Spouse</option><option>Parent</option><option>Sibling</option>
                            <option>Friend</option><option>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Primary Phone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Alt Phone</label>
                        <input type="text" name="phone_alt" class="form-control hcm-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Address</label>
                        <input type="text" name="address" class="form-control hcm-input">
                    </div>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Add Contact</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
