@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Notifications</h1>
        <p class="hcm-page-subtitle">
            @if($unreadCount > 0)
                <span class="hcm-badge badge-warning">{{ $unreadCount }} unread</span>
            @endif
        </p>
    </div>
    @if($notifications->isNotEmpty())
    <form method="POST" action="{{ route('notifications.mark-all-read') }}">
        @csrf
        <button type="submit" class="btn btn-hcm-outline">
            <i class="fas fa-check-double me-1"></i> Mark All Read
        </button>
    </form>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($notifications->isEmpty())
    <div class="hcm-empty-state">
        <i class="fas fa-bell fa-3x mb-3 text-muted"></i>
        <h5>No notifications</h5>
        <p class="text-muted">You're all caught up!</p>
    </div>
@else
    <div class="d-flex flex-column gap-2">
        @foreach($notifications as $notif)
        @php $data = $notif->data; @endphp
        <div class="hcm-card p-0 {{ $notif->read_at ? '' : 'border-start border-4 border-primary' }}">
            <div class="d-flex align-items-start gap-3 p-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:44px;height:44px;background:{{ $notif->read_at ? '#F5F7FA' : 'linear-gradient(135deg,#1565C0,#0D1B2A)' }};color:{{ $notif->read_at ? '#6B7280' : '#fff' }}">
                    @switch($data['type'] ?? '')
                        @case('new_applicant') <i class="fas fa-user-plus"></i> @break
                        @case('interview_scheduled') <i class="fas fa-calendar-check"></i> @break
                        @case('promotion_approved') <i class="fas fa-trophy"></i> @break
                        @default <i class="fas fa-bell"></i>
                    @endswitch
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ $data['title'] ?? 'Notification' }}</div>
                    <div class="text-muted small">{{ $data['message'] ?? '' }}</div>
                    <div class="text-muted mt-1" style="font-size:11px">
                        {{ $notif->created_at->diffForHumans() }}
                        @if($notif->read_at)
                            · <span class="text-success">Read</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-2 flex-shrink-0">
                    @if(!$notif->read_at)
                    <form method="POST" action="{{ route('notifications.mark-read', $notif->id) }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-primary" title="Mark as read">
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                    @endif
                    @if(isset($data['url']))
                        <a href="{{ $data['url'] }}" class="btn btn-sm btn-hcm-outline">
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('notifications.destroy', $notif->id) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" title="Delete">
                            <i class="fas fa-times"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($notifications->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $notifications->links() }}
    </div>
    @endif
@endif
@endsection
