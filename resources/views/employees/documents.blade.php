{{-- resources/views/employees/documents.blade.php --}}
@extends('layouts.app')
@section('title', 'Employee Documents')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Employee Documents</h1>
        <p class="page-subtitle">201 file documents across all employees</p>
    </div>
    <div class="page-header-right">
        <a href="{{ route('employees.index') }}" class="hcm-btn hcm-btn-ghost me-1"><i class="fas fa-users me-1"></i>Directory</a>
    </div>
</div>

<div class="hcm-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control hcm-input" placeholder="Search employee or document…">
        </div>
        <div class="col-md-3">
            <select name="document_type" class="form-select hcm-input">
                <option value="">All Types</option>
                @foreach(['NBI Clearance','Police Clearance','Birth Certificate','Marriage Certificate','SSS','PhilHealth','Pag-IBIG','TIN','Diploma','Transcript','Medical Certificate','Employment Certificate','BIR 2316','PRC License'] as $t)
                    <option value="{{ $t }}" {{ request('document_type')==$t ? 'selected':'' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select hcm-input">
                <option value="">All Status</option>
                <option value="submitted" {{ request('status')=='submitted' ? 'selected':'' }}>Submitted</option>
                <option value="verified"  {{ request('status')=='verified'  ? 'selected':'' }}>Verified</option>
                <option value="expired"   {{ request('status')=='expired'   ? 'selected':'' }}>Expired</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="{{ route('employees.documents.index') }}" class="hcm-btn hcm-btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Document Type</th>
                    <th>Document Name</th>
                    <th>Date Submitted</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($documents as $doc)
            <tr>
                <td>
                    <a href="{{ route('employees.show', $doc->employee) }}" class="text-decoration-none fw-600">
                        {{ $doc->employee->full_name }}
                    </a>
                    <div class="text-muted" style="font-size:11px;">{{ $doc->employee->employee_id }}</div>
                </td>
                <td><span class="hcm-badge hcm-badge-blue">{{ $doc->document_type }}</span></td>
                <td>{{ $doc->document_name }}</td>
                <td>{{ $doc->date_submitted ? \Carbon\Carbon::parse($doc->date_submitted)->format('M d, Y') : '—' }}</td>
                <td>
                    @if($doc->expiry_date)
                        @php $exp = \Carbon\Carbon::parse($doc->expiry_date); @endphp
                        <span class="{{ $exp->isPast() ? 'text-danger fw-600' : '' }}">{{ $exp->format('M d, Y') }}</span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>
                    @php $cls = ['submitted'=>'gold','verified'=>'green','expired'=>'red'][$doc->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $cls }}">{{ ucfirst($doc->status) }}</span>
                </td>
                <td class="text-end">
                    <a href="{{ route('employees.show', $doc->employee) }}#tab-documents" class="hcm-btn hcm-btn-sm hcm-btn-ghost" title="View in 201 File">
                        <i class="fas fa-eye"></i>
                    </a>
                    @if($doc->file_path)
                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank" class="hcm-btn hcm-btn-sm hcm-btn-ghost" title="Download">
                        <i class="fas fa-download"></i>
                    </a>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-5">
                    <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                    No documents found.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $documents->links() }}</div>
</div>
@endsection
