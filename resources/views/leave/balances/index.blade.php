{{-- resources/views/leave/balances/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Leave Balance & Ledger')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <h1 class="page-title">Leave Balance &amp; Ledger</h1>
        <p class="page-subtitle">{{ now()->year }} Leave Entitlements</p>
    </div>
</div>

<div class="hcm-card">
    <div class="table-responsive">
        <table class="hcm-table">
            <thead>
                <tr><th>Employee</th><th>Leave Type</th><th>Entitled</th><th>Used</th><th>Balance</th></tr>
            </thead>
            <tbody>
            @forelse($balances as $bal)
            <tr>
                <td class="fw-600">{{ $bal->employee->full_name }}</td>
                <td>{{ $bal->leaveType->name }}</td>
                <td>{{ $bal->entitled }}</td>
                <td><span class="hcm-badge hcm-badge-gold">{{ $bal->used }}</span></td>
                <td><span class="hcm-badge hcm-badge-green fw-700">{{ $bal->balance }}</span></td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No leave balance records.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $balances->links() }}</div>
</div>
@endsection
