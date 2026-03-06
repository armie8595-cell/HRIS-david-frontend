{{-- resources/views/discipline/notices/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Disciplinary Notices')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Notices (NTE / NOD)</h1>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Case No.</th><th>Employee</th><th>Notice Type</th><th>Issued</th><th>Deadline</th><th>Responded</th></tr>
            </thead>
            <tbody>
            @forelse($notices as $notice)
            <tr>
                <td><a href="{{ route('discipline.cases.show', $notice->case) }}" class="text-decoration-none"><code>{{ $notice->case->case_number }}</code></a></td>
                <td class="fw-600">{{ $notice->case->employee->full_name }}</td>
                <td><span class="hcm-badge hcm-badge-blue">{{ $notice->notice_type }}</span></td>
                <td>{{ $notice->issued_date?->format('M d, Y') }}</td>
                <td>
                    @if($notice->response_deadline)
                        @if(!$notice->responded_at && $notice->response_deadline->isPast())
                            <span class="text-danger fw-600">{{ $notice->response_deadline->format('M d, Y') }}</span>
                        @else
                            {{ $notice->response_deadline->format('M d, Y') }}
                        @endif
                    @else
                        —
                    @endif
                </td>
                <td>@if($notice->responded_at)<span class="hcm-badge hcm-badge-green">{{ $notice->responded_at->format('M d') }}</span>@else<span class="hcm-badge hcm-badge-gray">Pending</span>@endif</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No notices issued.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $notices->links() }}</div>
</div>
@endsection
