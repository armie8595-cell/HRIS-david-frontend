{{-- resources/views/training/programs/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Training Programs')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Training Programs</h1>
    </div>
    <div class="page-header-right">
        <a href="{{ route('training.programs.create') }}" class="hcm-btn hcm-btn-primary">
            <i class="fas fa-plus me-1"></i> New Program
        </a>
    </div>
</div>

<div class="hcm-card mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control hcm-input" placeholder="Search programs…">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select hcm-input">
                <option value="">All Status</option>
                <option value="planned"   {{ request('status')=='planned'   ? 'selected':'' }}>Planned</option>
                <option value="ongoing"   {{ request('status')=='ongoing'   ? 'selected':'' }}>Ongoing</option>
                <option value="completed" {{ request('status')=='completed' ? 'selected':'' }}>Completed</option>
                <option value="cancelled" {{ request('status')=='cancelled' ? 'selected':'' }}>Cancelled</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="hcm-btn hcm-btn-primary"><i class="fas fa-search me-1"></i>Filter</button>
            <a href="{{ route('training.programs.index') }}" class="hcm-btn hcm-btn-secondary ms-1">Reset</a>
        </div>
    </form>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Program Title</th><th>Type</th><th>Venue</th><th>Start</th><th>End</th><th>Slots</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            @forelse($programs as $prog)
            <tr>
                <td class="fw-600">{{ $prog->title }}</td>
                <td><span class="hcm-badge hcm-badge-blue">{{ ucfirst($prog->type) }}</span></td>
                <td>{{ Str::limit($prog->venue, 30) }}</td>
                <td>{{ $prog->start_date?->format('M d, Y') }}</td>
                <td>{{ $prog->end_date?->format('M d, Y') }}</td>
                <td>{{ $prog->participants_count ?? 0 }} / {{ $prog->max_participants ?? '∞' }}</td>
                <td>
                    @php $cls = ['planned'=>'gold','ongoing'=>'blue','completed'=>'green','cancelled'=>'red'][$prog->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $cls }}">{{ ucfirst($prog->status) }}</span>
                </td>
                <td class="text-end">
                    <a href="{{ route('training.programs.show', $prog) }}" class="hcm-btn hcm-btn-sm hcm-btn-ghost"><i class="fas fa-eye"></i></a>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center text-muted py-4"><i class="fas fa-graduation-cap fa-2x mb-2 d-block"></i>No training programs yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $programs->links() }}</div>
</div>
@endsection
