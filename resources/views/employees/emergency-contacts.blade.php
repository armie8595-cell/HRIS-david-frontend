{{-- resources/views/employees/emergency-contacts.blade.php --}}
@extends('layouts.app')
@section('title', 'Emergency Contacts')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Emergency Contacts</h1>
        <p class="page-subtitle">All declared emergency contacts across employees</p>
    </div>
    <div class="page-header-right">
        <a href="{{ route('employees.index') }}" class="hcm-btn hcm-btn-ghost"><i class="fas fa-users me-1"></i>Directory</a>
    </div>
</div>

<div class="hcm-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control hcm-input" placeholder="Search contact name or employee…">
        </div>
        <div class="col-auto">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>Search</button>
            <a href="{{ route('employees.emergency-contacts.index') }}" class="hcm-btn hcm-btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Contact Name</th>
                    <th>Relationship</th>
                    <th>Primary Phone</th>
                    <th>Alternate Phone</th>
                    <th>Address</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($contacts as $contact)
            <tr>
                <td>
                    <a href="{{ route('employees.show', $contact->employee) }}" class="text-decoration-none fw-600">
                        {{ $contact->employee->full_name }}
                    </a>
                    <div class="text-muted" style="font-size:11px;">{{ $contact->employee->employee_id }}</div>
                </td>
                <td class="fw-600">{{ $contact->name }}</td>
                <td><span class="hcm-badge hcm-badge-blue">{{ $contact->relationship }}</span></td>
                <td><a href="tel:{{ $contact->phone }}" class="text-decoration-none">{{ $contact->phone }}</a></td>
                <td>{{ $contact->phone_alt ?? '—' }}</td>
                <td class="text-muted" style="max-width:200px;white-space:normal;font-size:12px;">
                    {{ Str::limit($contact->address ?? '—', 60) }}
                </td>
                <td class="text-end">
                    <a href="{{ route('employees.show', $contact->employee) }}#tab-emergency" class="hcm-btn hcm-btn-sm hcm-btn-ghost" title="View in 201 File">
                        <i class="fas fa-eye"></i>
                    </a>
                    <form action="{{ route('employees.emergency-contacts.destroy', $contact) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Remove this contact?')">
                        @csrf @method('DELETE')
                        <button class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" title="Remove">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center text-muted py-5">
                    <i class="fas fa-phone-volume fa-2x mb-2 d-block"></i>
                    No emergency contacts recorded.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $contacts->links() }}</div>
</div>
@endsection
