{{-- resources/views/training/tna/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Training Needs Analysis')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Training Needs Analysis (TNA)</h1>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>Department</th><th>Position</th><th>Identified Need</th><th>Priority</th><th>Status</th></tr>
            </thead>
            <tbody>
            @forelse($tna as $item)
            <tr>
                <td class="fw-600">{{ $item->employee->full_name }}</td>
                <td>{{ $item->employee->department->name ?? '—' }}</td>
                <td>{{ $item->employee->position->title ?? '—' }}</td>
                <td>{{ $item->training_need }}</td>
                <td>
                    @php $pc = ['high'=>'red','medium'=>'gold','low'=>'gray'][$item->priority] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $pc }}">{{ ucfirst($item->priority) }}</span>
                </td>
                <td>
                    @php $sc = ['identified'=>'blue','scheduled'=>'gold','completed'=>'green'][$item->status] ?? 'gray'; @endphp
                    <span class="hcm-badge hcm-badge-{{ $sc }}">{{ ucfirst($item->status) }}</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No TNA records.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $tna->links() }}</div>
</div>
@endsection
