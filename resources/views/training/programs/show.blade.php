{{-- resources/views/training/programs/show.blade.php --}}
@extends('layouts.app')
@section('title', 'Training Program')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('training.programs.index') }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>Programs</a>
        <h1 class="page-title">{{ $program->title }}</h1>
        @php $cls = ['planned'=>'gold','ongoing'=>'blue','completed'=>'green','cancelled'=>'red'][$program->status] ?? 'gray'; @endphp
        <span class="hcm-badge hcm-badge-{{ $cls }}">{{ ucfirst($program->status) }}</span>
    </div>
    <div class="page-header-right">
        <button class="hcm-btn hcm-btn-primary" data-bs-toggle="modal" data-bs-target="#enrollModal">
            <i class="fas fa-user-plus me-1"></i> Enroll Participant
        </button>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="hcm-card">
            <div class="mb-2"><span class="text-muted">Type</span><div class="fw-600">{{ ucfirst($program->type) }}</div></div>
            <div class="mb-2"><span class="text-muted">Dates</span><div class="fw-600">{{ $program->start_date?->format('M d') }} – {{ $program->end_date?->format('M d, Y') }}</div></div>
            <div class="mb-2"><span class="text-muted">Venue</span><div>{{ $program->venue }}</div></div>
            <div class="mb-2"><span class="text-muted">Provider</span><div>{{ $program->provider ?? '—' }}</div></div>
            <div class="mb-2"><span class="text-muted">Budget</span><div>₱ {{ number_format($program->budget ?? 0, 2) }}</div></div>
            <div class="mb-2"><span class="text-muted">Participants</span><div>{{ $program->participants->count() }} / {{ $program->max_participants ?? '∞' }}</div></div>
            @if($program->description)
            <div class="mt-3 pt-3 border-top"><span class="text-muted d-block mb-1">Description</span><p class="mb-0">{{ $program->description }}</p></div>
            @endif
        </div>
    </div>
    <div class="col-md-8">
        <div class="hcm-card">
            <h6 class="fw-700 mb-3">Participants</h6>
            <div class="table-responsive">
                <table class="hcm-table">
                    <thead><tr><th>Employee</th><th>Status</th><th>Score</th><th>Certificate</th></tr></thead>
                    <tbody>
                    @forelse($program->participants as $p)
                    <tr>
                        <td class="fw-600">{{ $p->employee->full_name }}</td>
                        <td>
                            @php $sc = ['enrolled'=>'blue','completed'=>'green','failed'=>'red','withdrawn'=>'gray'][$p->status] ?? 'gray'; @endphp
                            <span class="hcm-badge hcm-badge-{{ $sc }}">{{ ucfirst($p->status) }}</span>
                        </td>
                        <td>{{ $p->score ?? '—' }}</td>
                        <td>@if($p->certificate_issued)<i class="fas fa-check text-success"></i>@else<span class="text-muted">—</span>@endif</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">No participants enrolled.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Enroll Modal --}}
<div class="modal fade" id="enrollModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('training.programs.enroll', $program) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Enroll Participant</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <label class="form-label">Select Employee(s)</label>
                    <select name="user_ids[]" class="form-select hcm-input" multiple size="8">
                        @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->full_name }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl/Cmd to select multiple.</small>
                </div>
                <div class="modal-footer"><button type="submit" class="hcm-btn hcm-btn-primary">Enroll</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
