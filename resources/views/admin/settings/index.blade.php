@extends('layouts.app')

@section('title', 'System Settings')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">System Settings</h1>
        <p class="hcm-page-subtitle">Configure application preferences</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" id="settingsTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general" type="button">
            <i class="fas fa-cog me-1"></i> General
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#security" type="button">
            <i class="fas fa-shield-alt me-1"></i> Security
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#notifications-tab" type="button">
            <i class="fas fa-bell me-1"></i> Notifications
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#roles-tab" type="button">
            <i class="fas fa-user-shield me-1"></i> Roles
        </button>
    </li>
</ul>

<div class="tab-content">
    <!-- General -->
    <div class="tab-pane fade show active" id="general">
        <form method="POST" action="{{ route('settings.update') }}">
            @csrf
            <div class="hcm-card p-4" style="max-width:680px">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Application Name</label>
                        <input type="text" name="app_name" class="form-control hcm-input"
                               value="{{ old('app_name', $settings['app_name']) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Timezone</label>
                        <select name="app_timezone" class="form-select hcm-input">
                            @foreach(['Asia/Manila','Asia/Singapore','Asia/Tokyo','Asia/Bangkok','America/New_York','America/Los_Angeles','Europe/London','UTC'] as $tz)
                                <option value="{{ $tz }}" {{ $settings['app_timezone'] === $tz ? 'selected' : '' }}>{{ $tz }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 pt-2">
                        <button type="submit" class="btn btn-hcm-primary">
                            <i class="fas fa-save me-1"></i> Save General Settings
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Security -->
    <div class="tab-pane fade" id="security">
        <div class="hcm-card p-4" style="max-width:680px">
            <h6 class="fw-bold mb-3" style="color:#1565C0">Password Policy</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Minimum Length</label>
                    <input type="number" class="form-control hcm-input" value="8" min="6" max="32">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Session Timeout (minutes)</label>
                    <input type="number" class="form-control hcm-input" value="120" min="15">
                </div>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="requireUppercase" checked>
                        <label class="form-check-label" for="requireUppercase">Require uppercase letters</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="requireNumbers" checked>
                        <label class="form-check-label" for="requireNumbers">Require numbers</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="requireSpecial">
                        <label class="form-check-label" for="requireSpecial">Require special characters</label>
                    </div>
                </div>
                <div class="col-12 pt-2">
                    <button type="button" class="btn btn-hcm-primary">
                        <i class="fas fa-save me-1"></i> Save Security Settings
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications -->
    <div class="tab-pane fade" id="notifications-tab">
        <div class="hcm-card p-4" style="max-width:680px">
            <h6 class="fw-bold mb-3" style="color:#1565C0">Email Notifications</h6>
            <div class="d-flex flex-column gap-3">
                @foreach(['New applicant received','Interview scheduled','Offer letter sent','Promotion approved','New hire onboarded'] as $event)
                <div class="d-flex justify-content-between align-items-center p-3 rounded" style="background:#F5F7FA">
                    <span class="fw-semibold small">{{ $event }}</span>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" checked>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-3">
                <button type="button" class="btn btn-hcm-primary">
                    <i class="fas fa-save me-1"></i> Save Notification Settings
                </button>
            </div>
        </div>
    </div>

    <!-- Roles -->
    <div class="tab-pane fade" id="roles-tab">
        <div class="hcm-card p-4">
            <h6 class="fw-bold mb-3" style="color:#1565C0">System Roles</h6>
            <div class="table-responsive">
                <table class="hcm-table table mb-0">
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Permissions</th>
                            <th>Users</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\Spatie\Permission\Models\Role::withCount(['permissions','users'])->get() as $role)
                        <tr>
                            <td class="fw-semibold">{{ ucfirst($role->name) }}</td>
                            <td>{{ $role->permissions_count }} permissions</td>
                            <td>{{ $role->users_count }} users</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
