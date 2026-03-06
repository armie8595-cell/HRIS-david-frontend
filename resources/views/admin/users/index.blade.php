@extends('layouts.app')

@section('title', 'Users')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Users</h1>
        <p class="hcm-page-subtitle">Manage system users and roles</p>
    </div>
    @can('create users')
    <a href="{{ route('admin.users.create') }}" class="btn btn-hcm-primary">
        <i class="fas fa-plus me-1"></i> New User
    </a>
    @endcan
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="hcm-card">
    <div class="p-3 filter-bar border-bottom">
        <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="text" name="search" class="form-control hcm-input" style="max-width:260px"
                   placeholder="Search name or email..." value="{{ request('search') }}">
            <select name="department" class="form-select hcm-input" style="max-width:200px">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select hcm-input" style="max-width:150px">
                <option value="">All Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" class="btn btn-hcm-primary"><i class="fas fa-search me-1"></i> Filter</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-hcm-outline">Reset</a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="hcm-table table mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:36px;height:36px;background:#1565C0;color:#fff;font-weight:700;font-size:13px">
                                {{ strtoupper(substr($user->first_name,0,1).substr($user->last_name,0,1)) }}
                            </div>
                            <span class="fw-semibold">{{ $user->full_name }}</span>
                        </div>
                    </td>
                    <td class="text-muted">{{ $user->email }}</td>
                    <td>{{ $user->department->name ?? '—' }}</td>
                    <td>
                        @foreach($user->roles as $role)
                            <span class="hcm-badge badge-info">{{ ucfirst($role->name) }}</span>
                        @endforeach
                    </td>
                    <td>
                        <span class="hcm-badge {{ $user->status === 'active' ? 'badge-success' : 'badge-secondary' }}">
                            {{ ucfirst($user->status) }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('admin.users.show', $user) }}"
                               class="btn btn-sm btn-outline-secondary" title="View"><i class="fas fa-eye"></i></a>
                            @can('edit users')
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm {{ $user->status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                        title="{{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas fa-{{ $user->status === 'active' ? 'ban' : 'check' }}"></i>
                                </button>
                            </form>
                            @endcan
                            @can('delete users')
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                  onsubmit="return confirm('Delete {{ $user->full_name }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fas fa-trash"></i></button>
                            </form>
                            @endif
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="p-3 border-top d-flex justify-content-between align-items-center">
        <small class="text-muted">Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }}</small>
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
