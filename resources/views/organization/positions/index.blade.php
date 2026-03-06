@extends('layouts.app')

@section('title', 'Positions')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Positions</h1>
        <p class="hcm-page-subtitle">Manage job positions across all departments</p>
    </div>
    @can('create positions')
    <a href="{{ route('organization.positions.create') }}" class="btn btn-hcm-primary">
        <i class="fas fa-plus me-1"></i> New Position
    </a>
    @endcan
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="hcm-card">
    <div class="p-3 filter-bar d-flex flex-wrap gap-2 align-items-center border-bottom">
        <input type="text" id="searchInput" class="form-control hcm-input" style="max-width:260px"
               placeholder="Search positions...">
    </div>
    <div class="table-responsive">
        <table class="hcm-table table mb-0" id="positionsTable">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Department</th>
                    <th>Level</th>
                    <th>Employees</th>
                    <th>Salary Range</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($positions as $pos)
                <tr>
                    <td class="fw-semibold">{{ $pos->title }}</td>
                    <td>{{ $pos->department->name ?? '—' }}</td>
                    <td>{{ $pos->job_level ?? '—' }}</td>
                    <td>{{ $pos->employees_count }}</td>
                    <td>
                        @if($pos->min_salary || $pos->max_salary)
                            ₱{{ number_format($pos->min_salary) }} – ₱{{ number_format($pos->max_salary) }}
                        @else <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('organization.positions.show', $pos) }}"
                               class="btn btn-sm btn-outline-secondary" title="View"><i class="fas fa-eye"></i></a>
                            @can('edit positions')
                            <a href="{{ route('organization.positions.edit', $pos) }}"
                               class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                            @endcan
                            @can('delete positions')
                            <form method="POST" action="{{ route('organization.positions.destroy', $pos) }}"
                                  onsubmit="return confirm('Delete {{ $pos->title }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No positions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('searchInput').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#positionsTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
@endpush
