<!DOCTYPE html>
{{-- File: resources/views/layouts/app.blade.php --}}
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — i360 HCM</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700;800&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome 6 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- i360 HCM Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/i360-hcm.css') }}">

    @stack('styles')
</head>
<body>

    {{-- ==================== TOP NAVBAR ==================== --}}
    <nav class="hcm-navbar" id="topNavbar">
        <div class="navbar-brand-area">
            <button class="sidebar-toggle-btn" id="sidebarToggle" title="Toggle Sidebar">
                <i class="fas fa-bars"></i>
            </button>
            <a href="{{ route('dashboard') }}" class="hcm-logo">
                <img src="{{ asset('assets/i360HCM.svg') }}" alt="i360 HCM" class="hcm-logo-img">
            </a>
        </div>

        <div class="navbar-actions">
            {{-- Notification Bell --}}
            <div class="dropdown nav-action-item" id="notifDropdown">
                <button class="nav-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                    <i class="fas fa-bell"></i>
                    @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="notif-badge">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end notif-dropdown">
                    <div class="notif-header">
                        <span>Notifications</span>
                        @if($unreadCount > 0)
                            <a href="{{ route('notifications.mark-all-read') }}" class="notif-mark-all">Mark all read</a>
                        @endif
                    </div>
                    <div class="notif-list">
                        @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                            <a href="{{ route('notifications.read', $notification->id) }}" class="notif-item unread">
                                <div class="notif-icon"><i class="fas fa-bell"></i></div>
                                <div class="notif-content">
                                    <p>{{ $notification->data['message'] ?? 'New notification' }}</p>
                                    <span>{{ $notification->created_at->diffForHumans() }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="notif-empty">
                                <i class="fas fa-check-circle"></i>
                                <p>All caught up!</p>
                            </div>
                        @endforelse
                    </div>
                    <div class="notif-footer">
                        <a href="{{ route('notifications.index') }}">View all notifications</a>
                    </div>
                </div>
            </div>

            {{-- User Dropdown --}}
            <div class="dropdown nav-action-item">
                <button class="user-menu-btn" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->full_name }}" class="user-avatar">
                    <div class="user-info d-none d-md-block">
                        <span class="user-name">{{ auth()->user()->full_name }}</span>
                        <span class="user-role">{{ auth()->user()->getRoleNames()->first() ?? auth()->user()->role }}</span>
                    </div>
                    <i class="fas fa-chevron-down ms-2 d-none d-md-block"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end user-dropdown">
                    <li class="user-dropdown-header">
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="">
                        <div>
                            <strong>{{ auth()->user()->full_name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="fas fa-user-circle me-2"></i> My Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="fas fa-cog me-2"></i> Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i> Sign Out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- ==================== SIDEBAR ==================== --}}
    <aside class="hcm-sidebar" id="mainSidebar">
        <div class="sidebar-inner">
            {{-- =====================================================
                 SIDEBAR NAVIGATION
                 - Collapsible groups with localStorage persistence
                 - Active state: blue left border + light bg
                 - Collapsed mode: icons + tooltips only
                 - Coming-soon items: route('dashboard') placeholder
                 ===================================================== --}}
            <nav class="sidebar-nav" id="sidebarNav">

                {{-- ── Dashboard (standalone) ───────────────────────── --}}
                <div class="snav-standalone">
                    <a href="{{ route('dashboard') }}"
                       class="snav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       title="Dashboard">
                        <span class="snav-icon"><i class="fas fa-gauge-high"></i></span>
                        <span class="snav-label">Dashboard</span>
                    </a>
                </div>

                {{-- ── 2. EMPLOYEE MANAGEMENT ───────────────────────── --}}
                <div class="snav-group" data-group="employee-management">
                    <button class="snav-group-toggle" data-target="snav-employee" title="EMPLOYEE MANAGEMENT">
                        <span class="snav-group-label">EMPLOYEE MANAGEMENT</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-employee">
                        <li>
                            <a href="{{ route('employees.index') }}"
                               class="snav-item {{ request()->routeIs('employees.index') ? 'active' : '' }}"
                               title="Employee Directory">
                                <span class="snav-icon"><i class="fas fa-address-book"></i></span>
                                <span class="snav-label">Employee Directory</span>
                            </a>
                        </li>

                    </ul>
                </div>

                {{-- ── 3. RECRUITMENT ───────────────────────────────── --}}
                <div class="snav-group" data-group="recruitment">
                    <button class="snav-group-toggle" data-target="snav-recruitment" title="RECRUITMENT">
                        <span class="snav-group-label">RECRUITMENT</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-recruitment">
                        <li>
                            <a href="{{ route('recruitment.job-postings.index') }}"
                               class="snav-item {{ request()->routeIs('recruitment.job-postings*') ? 'active' : '' }}"
                               title="Job Postings">
                                <span class="snav-icon"><i class="fas fa-briefcase"></i></span>
                                <span class="snav-label">Job Postings</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('recruitment.applicants.index') }}"
                               class="snav-item {{ request()->routeIs('recruitment.applicants*') ? 'active' : '' }}"
                               title="Applicants">
                                <span class="snav-icon"><i class="fas fa-users"></i></span>
                                <span class="snav-label">Applicants</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('selection.interviews.index') }}"
                               class="snav-item {{ request()->routeIs('selection.interviews*') ? 'active' : '' }}"
                               title="Interviews">
                                <span class="snav-icon"><i class="fas fa-calendar-check"></i></span>
                                <span class="snav-label">Interviews</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('recruitment.exam-assessments.index') }}"
                               class="snav-item {{ request()->routeIs('recruitment.exam-assessments.*') ? 'active' : '' }}"
                               title="Exam / Assessment">
                                <span class="snav-icon"><i class="fas fa-clipboard-list"></i></span>
                                <span class="snav-label">Exam / Assessment</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 4. SELECTION ─────────────────────────────────── --}}
                <div class="snav-group" data-group="selection">
                    <button class="snav-group-toggle" data-target="snav-selection" title="SELECTION">
                        <span class="snav-group-label">SELECTION</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-selection">
                        <li>
                            <a href="{{ route('recruitment.applicants.index') }}"
                               class="snav-item"
                               title="Shortlisting">
                                <span class="snav-icon"><i class="fas fa-list-check"></i></span>
                                <span class="snav-label">Shortlisting</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('selection.offer-letters.index') }}"
                               class="snav-item {{ request()->routeIs('selection.offer-letters*') ? 'active' : '' }}"
                               title="Offer Letters">
                                <span class="snav-icon"><i class="fas fa-envelope-open-text"></i></span>
                                <span class="snav-label">Offer Letters</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('hiring.onboarding.index') }}"
                               class="snav-item"
                               title="Pre-Employment Requirements">
                                <span class="snav-icon"><i class="fas fa-file-circle-check"></i></span>
                                <span class="snav-label">Pre-Employment Requirements</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 5. HIRING & ONBOARDING ───────────────────────── --}}
                <div class="snav-group" data-group="hiring">
                    <button class="snav-group-toggle" data-target="snav-hiring" title="HIRING &amp; ONBOARDING">
                        <span class="snav-group-label">HIRING &amp; ONBOARDING</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-hiring">
                        <li>
                            <a href="{{ route('hiring.onboarding.index') }}"
                               class="snav-item {{ request()->routeIs('hiring*') ? 'active' : '' }}"
                               title="New Hire Processing">
                                <span class="snav-icon"><i class="fas fa-user-plus"></i></span>
                                <span class="snav-label">New Hire Processing</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('hiring.onboarding.index') }}"
                               class="snav-item"
                               title="Onboarding Checklist">
                                <span class="snav-icon"><i class="fas fa-square-check"></i></span>
                                <span class="snav-label">Onboarding Checklist</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('hiring.onboarding.index') }}"
                               class="snav-item"
                               title="New Hire Documents">
                                <span class="snav-icon"><i class="fas fa-file-arrow-up"></i></span>
                                <span class="snav-label">New Hire Documents</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('hiring.onboarding.index') }}"
                               class="snav-item"
                               title="Probationary Monitoring">
                                <span class="snav-icon"><i class="fas fa-clock-rotate-left"></i></span>
                                <span class="snav-label">Probationary Monitoring</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 6. PERFORMANCE MANAGEMENT ────────────────────── --}}
                <div class="snav-group" data-group="performance">
                    <button class="snav-group-toggle" data-target="snav-performance" title="PERFORMANCE MANAGEMENT">
                        <span class="snav-group-label">PERFORMANCE MANAGEMENT</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-performance">
                        <li>
                            <a href="{{ route('promotion.reviews.index') }}"
                               class="snav-item"
                               title="KPI Setup">
                                <span class="snav-icon"><i class="fas fa-bullseye"></i></span>
                                <span class="snav-label">KPI Setup</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('promotion.reviews.index') }}"
                               class="snav-item {{ request()->routeIs('promotion.reviews*') ? 'active' : '' }}"
                               title="Performance Reviews">
                                <span class="snav-icon"><i class="fas fa-star-half-stroke"></i></span>
                                <span class="snav-label">Performance Reviews</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('promotion.reviews.index') }}"
                               class="snav-item"
                               title="Performance Improvement Plan">
                                <span class="snav-icon"><i class="fas fa-arrow-trend-up"></i></span>
                                <span class="snav-label">Performance Improvement Plan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('promotion.reviews.index') }}"
                               class="snav-item"
                               title="Rating Calibration">
                                <span class="snav-icon"><i class="fas fa-sliders"></i></span>
                                <span class="snav-label">Rating Calibration</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 7. PROMOTION & CAREER ────────────────────────── --}}
                <div class="snav-group" data-group="promotion">
                    <button class="snav-group-toggle" data-target="snav-promotion" title="PROMOTION &amp; CAREER">
                        <span class="snav-group-label">PROMOTION &amp; CAREER</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-promotion">
                        <li>
                            <a href="{{ route('promotion.promotions.index') }}"
                               class="snav-item {{ request()->routeIs('promotion.promotions*') ? 'active' : '' }}"
                               title="Promotion Requests">
                                <span class="snav-icon"><i class="fas fa-medal"></i></span>
                                <span class="snav-label">Promotion Requests</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('promotion.promotions.index') }}"
                               class="snav-item"
                               title="Promotion Approval">
                                <span class="snav-icon"><i class="fas fa-badge-check"></i></span>
                                <span class="snav-label">Promotion Approval</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('promotion.promotions.index') }}"
                               class="snav-item"
                               title="Career Development Plan">
                                <span class="snav-icon"><i class="fas fa-road"></i></span>
                                <span class="snav-label">Career Development Plan</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('promotion.promotions.index') }}"
                               class="snav-item"
                               title="Succession Planning">
                                <span class="snav-icon"><i class="fas fa-sitemap"></i></span>
                                <span class="snav-label">Succession Planning</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 8. LEAVE MANAGEMENT ──────────────────────────── --}}
                <div class="snav-group" data-group="leave">
                    <button class="snav-group-toggle" data-target="snav-leave" title="LEAVE MANAGEMENT">
                        <span class="snav-group-label">LEAVE MANAGEMENT</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-leave">
                        <li>
                            <a href="{{ route('leave.types.index') }}"
                               class="snav-item {{ request()->routeIs('leave.types*') ? 'active' : '' }}"
                               title="Leave Types Setup">
                                <span class="snav-icon"><i class="fas fa-tags"></i></span>
                                <span class="snav-label">Leave Types Setup</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('leave.applications.create') }}"
                               class="snav-item {{ request()->routeIs('leave.applications.create') ? 'active' : '' }}"
                               title="File Leave Application">
                                <span class="snav-icon"><i class="fas fa-paper-plane"></i></span>
                                <span class="snav-label">File Leave Application</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('leave.applications.index') }}"
                               class="snav-item {{ request()->routeIs('leave.applications*') ? 'active' : '' }}"
                               title="Leave Approval">
                                <span class="snav-icon"><i class="fas fa-thumbs-up"></i></span>
                                <span class="snav-label">Leave Approval</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('leave.balances.index') }}"
                               class="snav-item {{ request()->routeIs('leave.balances*') ? 'active' : '' }}"
                               title="Leave Balance &amp; Ledger">
                                <span class="snav-icon"><i class="fas fa-scale-balanced"></i></span>
                                <span class="snav-label">Leave Balance &amp; Ledger</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('leave.calendar.index') }}"
                               class="snav-item {{ request()->routeIs('leave.calendar*') ? 'active' : '' }}"
                               title="Leave Calendar">
                                <span class="snav-icon"><i class="fas fa-calendar-days"></i></span>
                                <span class="snav-label">Leave Calendar</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 9. TIME & ATTENDANCE ─────────────────────────── --}}
                <div class="snav-group" data-group="time-attendance">
                    <button class="snav-group-toggle" data-target="snav-time" title="TIME &amp; ATTENDANCE">
                        <span class="snav-group-label">TIME &amp; ATTENDANCE</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-time">
                        <li>
                            <a href="{{ route('attendance.index') }}"
                               class="snav-item {{ request()->routeIs('attendance.index') ? 'active' : '' }}"
                               title="Attendance Monitoring">
                                <span class="snav-icon"><i class="fas fa-table-list"></i></span>
                                <span class="snav-label">Attendance Monitoring</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('attendance.dtr.index') }}"
                               class="snav-item {{ request()->routeIs('attendance.dtr*') ? 'active' : '' }}"
                               title="Daily Time Records (DTR)">
                                <span class="snav-icon"><i class="fas fa-fingerprint"></i></span>
                                <span class="snav-label">Daily Time Records (DTR)</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('attendance.overtime.index') }}"
                               class="snav-item {{ request()->routeIs('attendance.overtime*') ? 'active' : '' }}"
                               title="Overtime Requests">
                                <span class="snav-icon"><i class="fas fa-hourglass-half"></i></span>
                                <span class="snav-label">Overtime Requests</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('attendance.adjustments.index') }}"
                               class="snav-item {{ request()->routeIs('attendance.adjustments*') ? 'active' : '' }}"
                               title="Attendance Adjustments">
                                <span class="snav-icon"><i class="fas fa-pen-to-square"></i></span>
                                <span class="snav-label">Attendance Adjustments</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('attendance.shifts.index') }}"
                               class="snav-item {{ request()->routeIs('attendance.shifts*') ? 'active' : '' }}"
                               title="Shift Scheduling">
                                <span class="snav-icon"><i class="fas fa-calendar-week"></i></span>
                                <span class="snav-label">Shift Scheduling</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 10. PAYROLL ──────────────────────────────────── --}}
                <div class="snav-group" data-group="payroll">
                    <button class="snav-group-toggle" data-target="snav-payroll" title="PAYROLL">
                        <span class="snav-group-label">PAYROLL</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-payroll">
                        <li>
                            <a href="{{ route('payroll.setup.index') }}"
                               class="snav-item {{ request()->routeIs('payroll.setup*') ? 'active' : '' }}"
                               title="Payroll Setup">
                                <span class="snav-icon"><i class="fas fa-gear"></i></span>
                                <span class="snav-label">Payroll Setup</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('payroll.salary.index') }}"
                               class="snav-item {{ request()->routeIs('payroll.salary*') ? 'active' : '' }}"
                               title="Salary Structure">
                                <span class="snav-icon"><i class="fas fa-money-bill-trend-up"></i></span>
                                <span class="snav-label">Salary Structure</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('payroll.periods.index') }}"
                               class="snav-item {{ request()->routeIs('payroll.periods*') ? 'active' : '' }}"
                               title="Payroll Processing">
                                <span class="snav-icon"><i class="fas fa-calculator"></i></span>
                                <span class="snav-label">Payroll Processing</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('payroll.periods.index') }}"
                               class="snav-item"
                               title="Payslip Generation">
                                <span class="snav-icon"><i class="fas fa-receipt"></i></span>
                                <span class="snav-label">Payslip Generation</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('payroll.thirteenth.index') }}"
                               class="snav-item {{ request()->routeIs('payroll.thirteenth*') ? 'active' : '' }}"
                               title="13th Month Pay">
                                <span class="snav-icon"><i class="fas fa-gift"></i></span>
                                <span class="snav-label">13th Month Pay</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('payroll.remittances.index') }}"
                               class="snav-item {{ request()->routeIs('payroll.remittances*') ? 'active' : '' }}"
                               title="Government Remittances">
                                <span class="snav-icon"><i class="fas fa-building-columns"></i></span>
                                <span class="snav-label">Government Remittances</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 11. TRAINING & DEVELOPMENT ───────────────────── --}}
                <div class="snav-group" data-group="training">
                    <button class="snav-group-toggle" data-target="snav-training" title="TRAINING &amp; DEVELOPMENT">
                        <span class="snav-group-label">TRAINING &amp; DEVELOPMENT</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-training">
                        <li>
                            <a href="{{ route('training.programs.index') }}"
                               class="snav-item {{ request()->routeIs('training.programs*') ? 'active' : '' }}"
                               title="Training Programs">
                                <span class="snav-icon"><i class="fas fa-chalkboard-user"></i></span>
                                <span class="snav-label">Training Programs</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('training.calendar.index') }}"
                               class="snav-item {{ request()->routeIs('training.calendar*') ? 'active' : '' }}"
                               title="Training Calendar">
                                <span class="snav-icon"><i class="fas fa-calendar-plus"></i></span>
                                <span class="snav-label">Training Calendar</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('training.programs.index') }}"
                               class="snav-item"
                               title="Training Attendance">
                                <span class="snav-icon"><i class="fas fa-clipboard-user"></i></span>
                                <span class="snav-label">Training Attendance</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('training.tna.index') }}"
                               class="snav-item {{ request()->routeIs('training.tna*') ? 'active' : '' }}"
                               title="Training Needs Analysis">
                                <span class="snav-icon"><i class="fas fa-magnifying-glass-chart"></i></span>
                                <span class="snav-label">Training Needs Analysis</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('training.certifications.index') }}"
                               class="snav-item {{ request()->routeIs('training.certifications*') ? 'active' : '' }}"
                               title="Certifications Tracker">
                                <span class="snav-icon"><i class="fas fa-certificate"></i></span>
                                <span class="snav-label">Certifications Tracker</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 12. HEALTH & WELFARE ─────────────────────────── --}}
                <div class="snav-group" data-group="health">
                    <button class="snav-group-toggle" data-target="snav-health" title="HEALTH &amp; WELFARE">
                        <span class="snav-group-label">HEALTH &amp; WELFARE</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-health">
                        <li>
                            <a href="{{ route('health.medical.index') }}"
                               class="snav-item {{ request()->routeIs('health.medical*') ? 'active' : '' }}"
                               title="Medical Records">
                                <span class="snav-icon"><i class="fas fa-notes-medical"></i></span>
                                <span class="snav-label">Medical Records</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('health.hmo.index') }}"
                               class="snav-item {{ request()->routeIs('health.hmo*') ? 'active' : '' }}"
                               title="HMO Enrollment">
                                <span class="snav-icon"><i class="fas fa-heart-pulse"></i></span>
                                <span class="snav-label">HMO Enrollment</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('health.incidents.index') }}"
                               class="snav-item {{ request()->routeIs('health.incidents*') ? 'active' : '' }}"
                               title="Incident Reports">
                                <span class="snav-icon"><i class="fas fa-triangle-exclamation"></i></span>
                                <span class="snav-label">Incident Reports</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('health.wellness.index') }}"
                               class="snav-item {{ request()->routeIs('health.wellness*') ? 'active' : '' }}"
                               title="Employee Wellness">
                                <span class="snav-icon"><i class="fas fa-spa"></i></span>
                                <span class="snav-label">Employee Wellness</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 13. DISCIPLINE & COMPLIANCE ─────────────────── --}}
                <div class="snav-group" data-group="discipline">
                    <button class="snav-group-toggle" data-target="snav-discipline" title="DISCIPLINE &amp; COMPLIANCE">
                        <span class="snav-group-label">DISCIPLINE &amp; COMPLIANCE</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-discipline">
                        <li>
                            <a href="{{ route('discipline.cases.index') }}"
                               class="snav-item {{ request()->routeIs('discipline.cases*') ? 'active' : '' }}"
                               title="Disciplinary Cases">
                                <span class="snav-icon"><i class="fas fa-circle-exclamation"></i></span>
                                <span class="snav-label">Disciplinary Cases</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('discipline.notices.index') }}"
                               class="snav-item {{ request()->routeIs('discipline.notices*') ? 'active' : '' }}"
                               title="Notices (NTE / NOD)">
                                <span class="snav-icon"><i class="fas fa-file-pen"></i></span>
                                <span class="snav-label">Notices (NTE / NOD)</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('discipline.monitoring.index') }}"
                               class="snav-item {{ request()->routeIs('discipline.monitoring*') ? 'active' : '' }}"
                               title="Case Monitoring">
                                <span class="snav-icon"><i class="fas fa-eye"></i></span>
                                <span class="snav-label">Case Monitoring</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 14. ORGANIZATION STRUCTURE ───────────────────── --}}
                <div class="snav-group" data-group="organization">
                    <button class="snav-group-toggle" data-target="snav-organization" title="ORGANIZATION STRUCTURE">
                        <span class="snav-group-label">ORGANIZATION STRUCTURE</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-organization">
                        <li>
                            <a href="{{ route('organization.departments.index') }}"
                               class="snav-item {{ request()->routeIs('organization.departments*') ? 'active' : '' }}"
                               title="Departments">
                                <span class="snav-icon"><i class="fas fa-building"></i></span>
                                <span class="snav-label">Departments</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('organization.positions.index') }}"
                               class="snav-item {{ request()->routeIs('organization.positions*') ? 'active' : '' }}"
                               title="Positions / Job Levels">
                                <span class="snav-icon"><i class="fas fa-layer-group"></i></span>
                                <span class="snav-label">Positions / Job Levels</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('organization.departments.index') }}"
                               class="snav-item"
                               title="Organizational Chart">
                                <span class="snav-icon"><i class="fas fa-diagram-project"></i></span>
                                <span class="snav-label">Organizational Chart</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('organization.positions.index') }}"
                               class="snav-item"
                               title="Job Descriptions">
                                <span class="snav-icon"><i class="fas fa-file-signature"></i></span>
                                <span class="snav-label">Job Descriptions</span>
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- ── 15. REPORTS ──────────────────────────────────── --}}
                @can('view reports')
                <div class="snav-group" data-group="reports">
                    <button class="snav-group-toggle" data-target="snav-reports" title="REPORTS">
                        <span class="snav-group-label">REPORTS</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-reports">
                        <li>
                            <a href="{{ route('reports.headcount') }}"
                               class="snav-item {{ request()->routeIs('reports.headcount') ? 'active' : '' }}"
                               title="Headcount Report">
                                <span class="snav-icon"><i class="fas fa-users-viewfinder"></i></span>
                                <span class="snav-label">Headcount Report</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.headcount') }}"
                               class="snav-item"
                               title="Turnover Report">
                                <span class="snav-icon"><i class="fas fa-arrow-right-arrow-left"></i></span>
                                <span class="snav-label">Turnover Report</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.recruitment') }}"
                               class="snav-item {{ request()->routeIs('reports.recruitment') ? 'active' : '' }}"
                               title="Recruitment Report">
                                <span class="snav-icon"><i class="fas fa-chart-bar"></i></span>
                                <span class="snav-label">Recruitment Report</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.headcount') }}"
                               class="snav-item"
                               title="Attendance Report">
                                <span class="snav-icon"><i class="fas fa-calendar-xmark"></i></span>
                                <span class="snav-label">Attendance Report</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.headcount') }}"
                               class="snav-item"
                               title="Leave Report">
                                <span class="snav-icon"><i class="fas fa-umbrella-beach"></i></span>
                                <span class="snav-label">Leave Report</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.headcount') }}"
                               class="snav-item"
                               title="Payroll Report">
                                <span class="snav-icon"><i class="fas fa-file-invoice-dollar"></i></span>
                                <span class="snav-label">Payroll Report</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.headcount') }}"
                               class="snav-item"
                               title="Training Report">
                                <span class="snav-icon"><i class="fas fa-graduation-cap"></i></span>
                                <span class="snav-label">Training Report</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.headcount') }}"
                               class="snav-item"
                               title="Government Compliance">
                                <span class="snav-icon"><i class="fas fa-landmark-flag"></i></span>
                                <span class="snav-label">Government Compliance</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('reports.headcount') }}"
                               class="snav-item"
                               title="PDS Report">
                                <span class="snav-icon"><i class="fas fa-print"></i></span>
                                <span class="snav-label">PDS Report</span>
                            </a>
                        </li>
                    </ul>
                </div>
                @endcan

                {{-- ── 16. ADMINISTRATION ───────────────────────────── --}}
                @hasanyrole('Super Admin|HR Manager')
                <div class="snav-group" data-group="administration">
                    <button class="snav-group-toggle" data-target="snav-admin" title="ADMINISTRATION">
                        <span class="snav-group-label">ADMINISTRATION</span>
                        <i class="fas fa-chevron-down snav-arrow"></i>
                    </button>
                    <ul class="snav-list" id="snav-admin">
                        <li>
                            <a href="{{ route('admin.users.index') }}"
                               class="snav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}"
                               title="Users &amp; Access">
                                <span class="snav-icon"><i class="fas fa-user-shield"></i></span>
                                <span class="snav-label">Users &amp; Access</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.users.index') }}"
                               class="snav-item"
                               title="Roles &amp; Permissions">
                                <span class="snav-icon"><i class="fas fa-key"></i></span>
                                <span class="snav-label">Roles &amp; Permissions</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.users.index') }}"
                               class="snav-item"
                               title="Audit Logs">
                                <span class="snav-icon"><i class="fas fa-clock-rotate-left"></i></span>
                                <span class="snav-label">Audit Logs</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('settings.index') }}"
                               class="snav-item {{ request()->routeIs('settings*') ? 'active' : '' }}"
                               title="System Settings">
                                <span class="snav-icon"><i class="fas fa-sliders"></i></span>
                                <span class="snav-label">System Settings</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('settings.index') }}"
                               class="snav-item"
                               title="Company Profile">
                                <span class="snav-icon"><i class="fas fa-building-user"></i></span>
                                <span class="snav-label">Company Profile</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('dashboard') }}"
                               class="snav-item snav-coming-soon"
                               title="Announcement Board — Coming Soon">
                                <span class="snav-icon"><i class="fas fa-bullhorn"></i></span>
                                <span class="snav-label">Announcement Board <span class="snav-badge">Soon</span></span>
                            </a>
                        </li>
                    </ul>
                </div>
                @endhasanyrole

            </nav>

            {{-- ── SIDEBAR COLLAPSE / EXPAND JAVASCRIPT ──────────────
                 Persists each group's open/closed state in localStorage.
                 Key format: snav_<group-id>  → "open" | "closed"
                 Coming-soon tooltip via title attribute (native).
            ────────────────────────────────────────────────────────── --}}
            <script>
            (function () {
                'use strict';

                const STORAGE_PREFIX = 'snav_';

                function initSidebarNav() {
                    const toggles = document.querySelectorAll('.snav-group-toggle');

                    toggles.forEach(function (btn) {
                        const targetId = btn.getAttribute('data-target');
                        const list     = document.getElementById(targetId);
                        const group    = btn.closest('.snav-group');
                        const key      = STORAGE_PREFIX + (group ? group.dataset.group : targetId);

                        if (!list) return;

                        // ── Restore persisted state ──────────────────
                        const saved = localStorage.getItem(key);

                        // Default: open unless explicitly saved as 'closed'
                        const isOpen = saved !== 'closed';

                        applyState(btn, list, isOpen, false);

                        // ── Toggle on click ──────────────────────────
                        btn.addEventListener('click', function () {
                            const currentlyOpen = list.classList.contains('snav-list--open');
                            applyState(btn, list, !currentlyOpen, true);
                            localStorage.setItem(key, !currentlyOpen ? 'open' : 'closed');
                        });
                    });

                    // ── Auto-expand group containing the active item ──
                    const activeItem = document.querySelector('.snav-item.active');
                    if (activeItem) {
                        const parentList = activeItem.closest('.snav-list');
                        if (parentList && !parentList.classList.contains('snav-list--open')) {
                            const parentGroup  = parentList.closest('.snav-group');
                            const parentToggle = parentGroup ? parentGroup.querySelector('.snav-group-toggle') : null;
                            if (parentToggle) {
                                applyState(parentToggle, parentList, true, false);
                                if (parentGroup) {
                                    localStorage.setItem(STORAGE_PREFIX + parentGroup.dataset.group, 'open');
                                }
                            }
                        }
                    }
                }

                function applyState(btn, list, open, animate) {
                    if (open) {
                        list.classList.add('snav-list--open');
                        btn.classList.add('snav-group-toggle--open');
                        if (animate) {
                            list.style.maxHeight = list.scrollHeight + 'px';
                        } else {
                            list.style.maxHeight = 'none';
                        }
                    } else {
                        list.classList.remove('snav-list--open');
                        btn.classList.remove('snav-group-toggle--open');
                        if (animate) {
                            // Collapse: set explicit px first so transition fires
                            list.style.maxHeight = list.scrollHeight + 'px';
                            // Force reflow
                            list.offsetHeight; // eslint-disable-line no-unused-expressions
                        }
                        list.style.maxHeight = open ? list.scrollHeight + 'px' : '0';
                    }
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initSidebarNav);
                } else {
                    initSidebarNav();
                }
            }());
            </script>
        </div>

        <div class="sidebar-footer">
            <img src="{{ asset('assets/i360HCM.svg') }}" alt="i360 HCM" class="hcm-logo-img" style="max-width:100px;opacity:.7;">
        </div>
    </aside>

    {{-- ==================== MAIN CONTENT ==================== --}}
    <main class="hcm-main" id="mainContent">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="flash-message flash-success" id="flashMsg">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button class="flash-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
            </div>
        @endif
        @if(session('error'))
            <div class="flash-message flash-error" id="flashMsg">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button class="flash-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
            </div>
        @endif
        @if(session('warning'))
            <div class="flash-message flash-warning" id="flashMsg">
                <i class="fas fa-exclamation-triangle me-2"></i>{{ session('warning') }}
                <button class="flash-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
            </div>
        @endif
        @if($errors->any())
            <div class="flash-message flash-error" id="flashMsg">
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button class="flash-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
            </div>
        @endif

        {{-- Page Content --}}
        @yield('content')

    </main>

    {{-- ==================== FOOTER ==================== --}}
    <footer class="hcm-footer" id="mainFooter">
        <span style="margin-left:.5rem;">© {{ date('Y') }} i360 HCM. All rights reserved.</span>
    </footer>

    {{-- Sidebar Overlay (mobile) --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/i360-hcm.js') }}"></script>

    @stack('scripts')

</body>
</html>
