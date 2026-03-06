{{-- resources/views/recruitment/applicants/pds.blade.php --}}
@extends('layouts.app')
@section('title', ($applicant->first_name . ' ' . $applicant->last_name) . ' — Personal Data Sheet')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('recruitment.applicants.show', $applicant) }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>Applicant Profile</a>
        <h1 class="page-title">Personal Data Sheet</h1>
        <p class="page-subtitle">CS Form No. 212 (Revised 2017) · {{ $applicant->first_name }} {{ $applicant->last_name }}</p>
    </div>
    <div class="page-header-right">
        @if($pds->exists)
        <span class="hcm-badge badge-success me-2"><i class="fas fa-check-circle me-1"></i>PDS Submitted</span>
        @else
        <span class="hcm-badge badge-warning me-2"><i class="fas fa-exclamation-circle me-1"></i>No PDS on File</span>
        @endif
        <a href="{{ route('recruitment.applicants.show', $applicant) }}" class="hcm-btn hcm-btn-ghost">
            <i class="fas fa-user me-1"></i>Back to Profile
        </a>
    </div>
</div>

@if(!$pds->exists)
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle me-2"></i>
    This applicant has not linked a portal account or has not submitted a Personal Data Sheet yet.
    The information below is empty.
</div>
@else
@if($pds->submitted_at)
<div class="alert alert-info mb-3">
    <i class="fas fa-info-circle me-2"></i>
    PDS submitted on <strong>{{ $pds->submitted_at->format('F d, Y \a\t h:i A') }}</strong>.
    This is the information as provided by the applicant.
</div>
@endif
@endif

{{-- Section Navigation Tabs --}}
<ul class="nav nav-tabs hcm-tabs mb-4" id="pdsTabs" role="tablist">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#pds-i">I. Personal Info</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pds-ii">II. Family</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pds-iii">III. Education</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pds-iv">IV. CS Eligibility</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pds-v">V. Work Experience</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pds-vi">VI. Voluntary Work</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pds-vii">VII. L&amp;D</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pds-viii">VIII. Other Info</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pds-qna">Questions</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#pds-ref">References</a></li>
</ul>

<div class="tab-content">

{{-- ═══════════════════════════════════════════════════════════════════════════
     I. PERSONAL INFORMATION
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade show active" id="pds-i">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">I. Personal Information</h6>
    <div class="row g-3">
        <div class="col-md-3">
            <div class="pds-label">Surname</div>
            <div class="pds-value">{{ $pds->surname ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">First Name</div>
            <div class="pds-value">{{ $pds->first_name_pds ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">Middle Name</div>
            <div class="pds-value">{{ $pds->middle_name ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">Name Extension</div>
            <div class="pds-value">{{ $pds->name_extension ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">Date of Birth</div>
            <div class="pds-value">{{ $pds->date_of_birth?->format('F d, Y') ?: '—' }}</div>
        </div>
        <div class="col-md-5">
            <div class="pds-label">Place of Birth</div>
            <div class="pds-value">{{ $pds->place_of_birth ?: '—' }}</div>
        </div>
        <div class="col-md-2">
            <div class="pds-label">Sex</div>
            <div class="pds-value">{{ $pds->sex ?: '—' }}</div>
        </div>
        <div class="col-md-2">
            <div class="pds-label">Civil Status</div>
            <div class="pds-value">
                {{ $pds->civil_status ?: '—' }}
                @if($pds->civil_status === 'Others' && $pds->civil_status_other)
                    ({{ $pds->civil_status_other }})
                @endif
            </div>
        </div>
        <div class="col-md-2">
            <div class="pds-label">Height (m)</div>
            <div class="pds-value">{{ $pds->height ?: '—' }}</div>
        </div>
        <div class="col-md-2">
            <div class="pds-label">Weight (kg)</div>
            <div class="pds-value">{{ $pds->weight ?: '—' }}</div>
        </div>
        <div class="col-md-2">
            <div class="pds-label">Blood Type</div>
            <div class="pds-value">{{ $pds->blood_type ?: '—' }}</div>
        </div>
        <div class="col-md-2">
            <div class="pds-label">Citizenship</div>
            <div class="pds-value">
                {{ $pds->citizenship ?: '—' }}
                @if($pds->citizenship === 'Dual Citizenship')
                    @if($pds->dual_citizenship_type) &mdash; {{ ucfirst($pds->dual_citizenship_type) }}@endif
                    @if($pds->dual_citizenship_country) ({{ $pds->dual_citizenship_country }})@endif
                @endif
            </div>
        </div>
    </div>
    <hr class="my-3">
    <div class="row g-3">
        <div class="col-12"><div class="pds-section-label">Government IDs / Numbers</div></div>
        @foreach([['gsis_id_no','GSIS ID No.'],['pagibig_id_no','Pag-IBIG ID No.'],['philhealth_no','PhilHealth No.'],['sss_no','SSS No.'],['tin_no','TIN'],['agency_employee_no','Agency Employee No.']] as [$field,$label])
        <div class="col-md-2">
            <div class="pds-label">{{ $label }}</div>
            <div class="pds-value">{{ $pds->$field ?: '—' }}</div>
        </div>
        @endforeach
    </div>
    <hr class="my-3">
    <div class="row g-3">
        <div class="col-12"><div class="pds-section-label">Contact Details</div></div>
        <div class="col-md-3">
            <div class="pds-label">Telephone No.</div>
            <div class="pds-value">{{ $pds->telephone_no ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">Mobile No.</div>
            <div class="pds-value">{{ $pds->mobile_no ?: '—' }}</div>
        </div>
        <div class="col-md-4">
            <div class="pds-label">Email Address</div>
            <div class="pds-value">{{ $pds->email_pds ?: '—' }}</div>
        </div>
    </div>
    <hr class="my-3">
    <div class="row g-3">
        <div class="col-12"><div class="pds-section-label">Residential Address</div></div>
        <div class="col-md-2">
            <div class="pds-label">House/Block/Lot No.</div>
            <div class="pds-value">{{ $pds->res_house_no ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">Street</div>
            <div class="pds-value">{{ $pds->res_street ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">Subdivision/Village</div>
            <div class="pds-value">{{ $pds->res_subdivision ?: '—' }}</div>
        </div>
        <div class="col-md-2">
            <div class="pds-label">Barangay</div>
            <div class="pds-value">{{ $pds->res_barangay ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">City/Municipality</div>
            <div class="pds-value">{{ $pds->res_city ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">Province</div>
            <div class="pds-value">{{ $pds->res_province ?: '—' }}</div>
        </div>
        <div class="col-md-2">
            <div class="pds-label">ZIP Code</div>
            <div class="pds-value">{{ $pds->res_zip ?: '—' }}</div>
        </div>
    </div>
    <hr class="my-3">
    <div class="row g-3">
        <div class="col-12"><div class="pds-section-label">Permanent Address</div></div>
        @if($pds->perm_same_as_residential)
        <div class="col-12">
            <div class="pds-value text-muted"><em>Same as Residential Address</em></div>
        </div>
        @else
        <div class="col-md-2">
            <div class="pds-label">House/Block/Lot No.</div>
            <div class="pds-value">{{ $pds->perm_house_no ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">Street</div>
            <div class="pds-value">{{ $pds->perm_street ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">Subdivision/Village</div>
            <div class="pds-value">{{ $pds->perm_subdivision ?: '—' }}</div>
        </div>
        <div class="col-md-2">
            <div class="pds-label">Barangay</div>
            <div class="pds-value">{{ $pds->perm_barangay ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">City/Municipality</div>
            <div class="pds-value">{{ $pds->perm_city ?: '—' }}</div>
        </div>
        <div class="col-md-3">
            <div class="pds-label">Province</div>
            <div class="pds-value">{{ $pds->perm_province ?: '—' }}</div>
        </div>
        <div class="col-md-2">
            <div class="pds-label">ZIP Code</div>
            <div class="pds-value">{{ $pds->perm_zip ?: '—' }}</div>
        </div>
        @endif
    </div>
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     II. FAMILY BACKGROUND
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-ii">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">II. Family Background</h6>

    {{-- Spouse --}}
    @php $sp = $pds->spouse ?? []; @endphp
    <p class="fw-600 mb-2">Spouse (if married)</p>
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="pds-label">Surname</div><div class="pds-value">{{ $sp['surname'] ?? '—' }}</div></div>
        <div class="col-md-3"><div class="pds-label">First Name</div><div class="pds-value">{{ $sp['first_name'] ?? '—' }}</div></div>
        <div class="col-md-2"><div class="pds-label">Middle Name</div><div class="pds-value">{{ $sp['middle_name'] ?? '—' }}</div></div>
        <div class="col-md-1"><div class="pds-label">Ext.</div><div class="pds-value">{{ $sp['name_ext'] ?? '—' }}</div></div>
        <div class="col-md-3"><div class="pds-label">Occupation</div><div class="pds-value">{{ $sp['occupation'] ?? '—' }}</div></div>
        <div class="col-md-5"><div class="pds-label">Employer / Business Name</div><div class="pds-value">{{ $sp['employer'] ?? '—' }}</div></div>
        <div class="col-md-4"><div class="pds-label">Business Address</div><div class="pds-value">{{ $sp['business_address'] ?? '—' }}</div></div>
        <div class="col-md-3"><div class="pds-label">Telephone</div><div class="pds-value">{{ $sp['telephone'] ?? '—' }}</div></div>
    </div>

    {{-- Father --}}
    @php $fa = $pds->father ?? []; @endphp
    <p class="fw-600 mb-2">Father</p>
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="pds-label">Surname</div><div class="pds-value">{{ $fa['surname'] ?? '—' }}</div></div>
        <div class="col-md-3"><div class="pds-label">First Name</div><div class="pds-value">{{ $fa['first_name'] ?? '—' }}</div></div>
        <div class="col-md-3"><div class="pds-label">Middle Name</div><div class="pds-value">{{ $fa['middle_name'] ?? '—' }}</div></div>
        <div class="col-md-2"><div class="pds-label">Name Ext.</div><div class="pds-value">{{ $fa['name_ext'] ?? '—' }}</div></div>
    </div>

    {{-- Mother --}}
    @php $mo = $pds->mother ?? []; @endphp
    <p class="fw-600 mb-2">Mother's Maiden Name</p>
    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="pds-label">Maiden Surname</div><div class="pds-value">{{ $mo['maiden_surname'] ?? '—' }}</div></div>
        <div class="col-md-3"><div class="pds-label">First Name</div><div class="pds-value">{{ $mo['first_name'] ?? '—' }}</div></div>
        <div class="col-md-3"><div class="pds-label">Middle Name</div><div class="pds-value">{{ $mo['middle_name'] ?? '—' }}</div></div>
    </div>

    {{-- Children --}}
    <p class="fw-600 mb-2">Children</p>
    @php $children = $pds->children ?? []; @endphp
    @if(count(array_filter($children, fn($c) => !empty($c['name']))) > 0)
    <table class="hcm-table">
        <thead><tr><th>Name of Child</th><th>Date of Birth</th></tr></thead>
        <tbody>
        @foreach($children as $child)
        @if(!empty($child['name']))
        <tr>
            <td>{{ $child['name'] }}</td>
            <td>{{ isset($child['date_of_birth']) ? \Carbon\Carbon::parse($child['date_of_birth'])->format('F d, Y') : '—' }}</td>
        </tr>
        @endif
        @endforeach
        </tbody>
    </table>
    @else
    <p class="text-muted" style="font-size:13px;">— No children declared —</p>
    @endif
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     III. EDUCATIONAL BACKGROUND
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-iii">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">III. Educational Background</h6>
    @php $education = $pds->education ?? []; @endphp
    @if(count(array_filter($education, fn($e) => !empty($e['school']))) > 0)
    <div class="table-responsive">
    <table class="hcm-table">
        <thead>
            <tr>
                <th>Level</th>
                <th>Name of School</th>
                <th>Degree/Course</th>
                <th>Period From</th>
                <th>Period To</th>
                <th>Highest Grade/Units Earned</th>
                <th>Year Graduated</th>
                <th>Scholarship / Honors</th>
            </tr>
        </thead>
        <tbody>
        @foreach($education as $edu)
        @if(!empty($edu['school']))
        <tr>
            <td>{{ $edu['level'] ?? '—' }}</td>
            <td>{{ $edu['school'] ?? '—' }}</td>
            <td>{{ $edu['degree'] ?? '—' }}</td>
            <td>{{ $edu['period_from'] ?? '—' }}</td>
            <td>{{ $edu['period_to'] ?? '—' }}</td>
            <td>{{ $edu['highest_grade'] ?? '—' }}</td>
            <td>{{ $edu['year_graduated'] ?? '—' }}</td>
            <td>{{ $edu['scholarship'] ?? '—' }}</td>
        </tr>
        @endif
        @endforeach
        </tbody>
    </table>
    </div>
    @else
    <p class="text-muted" style="font-size:13px;">— No educational background declared —</p>
    @endif
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     IV. CIVIL SERVICE ELIGIBILITY
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-iv">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">IV. Civil Service Eligibility</h6>
    <p class="text-muted mb-3" style="font-size:12px;">(Career Service/RA 1080 (Board/Bar) Under Special Laws/CES/CSEE/Barangay Official/Driver's License)</p>
    @php $eligibility = $pds->eligibility ?? []; @endphp
    @if(count(array_filter($eligibility, fn($e) => !empty($e['name']))) > 0)
    <div class="table-responsive">
    <table class="hcm-table">
        <thead>
            <tr>
                <th>Career Service / RA 1080 / Others</th>
                <th>Rating</th>
                <th>Date of Examination</th>
                <th>Place of Examination</th>
                <th>License No.</th>
                <th>Date of Validity</th>
            </tr>
        </thead>
        <tbody>
        @foreach($eligibility as $elig)
        @if(!empty($elig['name']))
        <tr>
            <td>{{ $elig['name'] }}</td>
            <td>{{ $elig['rating'] ?? '—' }}</td>
            <td>{{ !empty($elig['date_exam']) ? \Carbon\Carbon::parse($elig['date_exam'])->format('M d, Y') : '—' }}</td>
            <td>{{ $elig['place_exam'] ?? '—' }}</td>
            <td>{{ $elig['license_no'] ?? '—' }}</td>
            <td>{{ !empty($elig['date_validity']) ? \Carbon\Carbon::parse($elig['date_validity'])->format('M d, Y') : '—' }}</td>
        </tr>
        @endif
        @endforeach
        </tbody>
    </table>
    </div>
    @else
    <p class="text-muted" style="font-size:13px;">— No civil service eligibility declared —</p>
    @endif
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     V. WORK EXPERIENCE
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-v">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">V. Work Experience</h6>
    <p class="text-muted mb-3" style="font-size:12px;">(Include private employment. Start from your recent work.)</p>
    @php $workExp = $pds->work_experience ?? []; @endphp
    @if(count(array_filter($workExp, fn($w) => !empty($w['position_title']))) > 0)
    <div class="table-responsive">
    <table class="hcm-table">
        <thead>
            <tr>
                <th>From</th><th>To</th>
                <th>Position Title</th>
                <th>Company / Agency / Office</th>
                <th>Monthly Salary</th>
                <th>Salary Grade & Step</th>
                <th>Status</th>
                <th>Govt Service</th>
            </tr>
        </thead>
        <tbody>
        @foreach($workExp as $w)
        @if(!empty($w['position_title']))
        <tr>
            <td>{{ !empty($w['date_from']) ? \Carbon\Carbon::parse($w['date_from'])->format('M d, Y') : '—' }}</td>
            <td>{{ !empty($w['date_to']) ? \Carbon\Carbon::parse($w['date_to'])->format('M d, Y') : 'Present' }}</td>
            <td>{{ $w['position_title'] }}</td>
            <td>{{ $w['company'] ?? '—' }}</td>
            <td>{{ !empty($w['monthly_salary']) ? '₱' . number_format($w['monthly_salary']) : '—' }}</td>
            <td>{{ $w['salary_grade_step'] ?? '—' }}</td>
            <td>{{ $w['status'] ?? '—' }}</td>
            <td>{{ $w['govt_service'] ?? '—' }}</td>
        </tr>
        @endif
        @endforeach
        </tbody>
    </table>
    </div>
    @else
    <p class="text-muted" style="font-size:13px;">— No work experience declared —</p>
    @endif
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     VI. VOLUNTARY WORK
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-vi">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">VI. Voluntary Work or Involvement in Civic/Non-Government/People/Voluntary Organization(s)</h6>
    @php $volWork = $pds->voluntary_work ?? []; @endphp
    @if(count(array_filter($volWork, fn($v) => !empty($v['org_name']))) > 0)
    <div class="table-responsive">
    <table class="hcm-table">
        <thead>
            <tr>
                <th>Name & Address of Organization</th>
                <th>From</th><th>To</th>
                <th>No. of Hours</th>
                <th>Position/Nature of Work</th>
            </tr>
        </thead>
        <tbody>
        @foreach($volWork as $v)
        @if(!empty($v['org_name']))
        <tr>
            <td>{{ $v['org_name'] }}</td>
            <td>{{ !empty($v['date_from']) ? \Carbon\Carbon::parse($v['date_from'])->format('M d, Y') : '—' }}</td>
            <td>{{ !empty($v['date_to']) ? \Carbon\Carbon::parse($v['date_to'])->format('M d, Y') : '—' }}</td>
            <td>{{ $v['hours'] ?? '—' }}</td>
            <td>{{ $v['position_nature'] ?? '—' }}</td>
        </tr>
        @endif
        @endforeach
        </tbody>
    </table>
    </div>
    @else
    <p class="text-muted" style="font-size:13px;">— No voluntary work declared —</p>
    @endif
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     VII. LEARNING & DEVELOPMENT INTERVENTIONS
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-vii">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">VII. Learning and Development (L&D) Interventions/Training Programs Attended</h6>
    @php $ld = $pds->learning_development ?? []; @endphp
    @if(count(array_filter($ld, fn($l) => !empty($l['title']))) > 0)
    <div class="table-responsive">
    <table class="hcm-table">
        <thead>
            <tr>
                <th>Title of L&D / Training Program</th>
                <th>From</th><th>To</th>
                <th>No. of Hours</th>
                <th>Type of LD</th>
                <th>Conducted/Sponsored by</th>
            </tr>
        </thead>
        <tbody>
        @foreach($ld as $item)
        @if(!empty($item['title']))
        <tr>
            <td>{{ $item['title'] }}</td>
            <td>{{ !empty($item['date_from']) ? \Carbon\Carbon::parse($item['date_from'])->format('M d, Y') : '—' }}</td>
            <td>{{ !empty($item['date_to']) ? \Carbon\Carbon::parse($item['date_to'])->format('M d, Y') : '—' }}</td>
            <td>{{ $item['hours'] ?? '—' }}</td>
            <td>{{ $item['type'] ?? '—' }}</td>
            <td>{{ $item['conducted_by'] ?? '—' }}</td>
        </tr>
        @endif
        @endforeach
        </tbody>
    </table>
    </div>
    @else
    <p class="text-muted" style="font-size:13px;">— No L&D interventions declared —</p>
    @endif
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     VIII. OTHER INFORMATION
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-viii">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">VIII. Other Information</h6>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="pds-section-label mb-1">Special Skills and Hobbies</div>
            @php $skills = $pds->special_skills ?? []; @endphp
            @if(count(array_filter($skills)) > 0)
            <ul class="mb-0 ps-3" style="font-size:14px;">
                @foreach(array_filter($skills) as $skill)
                <li>{{ $skill }}</li>
                @endforeach
            </ul>
            @else
            <span class="text-muted">—</span>
            @endif
        </div>
        <div class="col-md-4">
            <div class="pds-section-label mb-1">Non-Academic Distinctions / Recognitions</div>
            @php $distinctions = $pds->distinctions ?? []; @endphp
            @if(count(array_filter($distinctions)) > 0)
            <ul class="mb-0 ps-3" style="font-size:14px;">
                @foreach(array_filter($distinctions) as $dist)
                <li>{{ $dist }}</li>
                @endforeach
            </ul>
            @else
            <span class="text-muted">—</span>
            @endif
        </div>
        <div class="col-md-4">
            <div class="pds-section-label mb-1">Membership in Associations/Organizations</div>
            @php $associations = $pds->associations ?? []; @endphp
            @if(count(array_filter($associations)) > 0)
            <ul class="mb-0 ps-3" style="font-size:14px;">
                @foreach(array_filter($associations) as $assoc)
                <li>{{ $assoc }}</li>
                @endforeach
            </ul>
            @else
            <span class="text-muted">—</span>
            @endif
        </div>
    </div>
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     QUESTIONS (34-40)
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-qna">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">Questions (34–40)</h6>
    @php
    $qa = $pds->yes_no_answers ?? [];
    $questions = [
        '34'  => 'Are you related within the third degree of consanguinity or of affinity to the appointing or recommending authority, or to the chief of bureau or office or to the person who has immediate supervision over you?',
        '35a' => 'Have you ever been found guilty of any administrative offense?',
        '35b' => 'Have you been criminally charged before any court?',
        '36'  => 'Have you ever been convicted of any crime or violation of any law, decree, ordinance or regulation by any court or tribunal?',
        '37'  => 'Have you ever been separated from the service in any of the following modes: resignation, retirement, dropped from the rolls, dismissal, termination, end of term, finished contract or phased out?',
        '38a' => 'Have you ever been a candidate in a national or local election held within the last year (except Barangay election)?',
        '38b' => 'Have you resigned from the government service during the three (3)-month period before the last election to promote/actively campaign for a national or local candidate?',
        '39'  => 'Have you acquired the status of an immigrant or permanent resident of another country?',
        '40a' => 'Pursuant to RA 8371 (Indigenous People\'s Act): Are you a member of any indigenous group?',
        '40b' => 'Pursuant to RA 7277 (Magna Carta for Disabled Persons): Are you a person with disability?',
        '40c' => 'Pursuant to RA 8972 (Solo Parents\' Welfare Act): Are you a solo parent?',
    ];
    @endphp
    <div class="table-responsive">
    <table class="hcm-table">
        <thead><tr><th style="width:60px;">#</th><th>Question</th><th style="width:80px;" class="text-center">Answer</th><th>Details</th></tr></thead>
        <tbody>
        @foreach($questions as $qKey => $qText)
        @php $answer = $qa[$qKey]['answer'] ?? 'No'; $details = $qa[$qKey]['details'] ?? ''; @endphp
        <tr>
            <td class="fw-600">{{ $qKey }}</td>
            <td style="font-size:12px;">{{ $qText }}</td>
            <td class="text-center">
                <span class="hcm-badge {{ $answer === 'Yes' ? 'badge-danger' : 'badge-success' }}">{{ $answer }}</span>
            </td>
            <td style="font-size:13px;">{{ $details ?: ($answer === 'Yes' ? '<span class="text-danger">No details provided</span>' : '—') }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     REFERENCES
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-ref">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">References</h6>
    <p class="text-muted mb-3" style="font-size:12px;">(Do not include relatives. Limit to three (3))</p>
    @php $refs = $pds->references ?? []; @endphp
    @if(count(array_filter($refs, fn($r) => !empty($r['surname']))) > 0)
    <table class="hcm-table">
        <thead><tr><th>Surname</th><th>First Name</th><th>Middle Name</th><th>Address</th><th>Tel. No.</th></tr></thead>
        <tbody>
        @foreach($refs as $ref)
        @if(!empty($ref['surname']))
        <tr>
            <td>{{ $ref['surname'] }}</td>
            <td>{{ $ref['first_name'] ?? '—' }}</td>
            <td>{{ $ref['middle_name'] ?? '—' }}</td>
            <td>{{ $ref['address'] ?? '—' }}</td>
            <td>{{ $ref['telephone'] ?? '—' }}</td>
        </tr>
        @endif
        @endforeach
        </tbody>
    </table>
    @else
    <p class="text-muted" style="font-size:13px;">— No references declared —</p>
    @endif

    <div class="mt-4 p-3 rounded" style="background:var(--hcm-bg-light,#f8f9fa);font-size:11px;line-height:1.8;">
        <p class="fw-600 mb-1">Declaration</p>
        <p class="mb-0">I declare under oath that I have personally accomplished this Personal Data Sheet which is a true, correct and complete statement pursuant to the provisions of pertinent laws, rules and regulations of the Republic of the Philippines.</p>
    </div>
</div>
</div>

</div>{{-- tab-content --}}
@endsection

@push('styles')
<style>
.pds-label {
    font-size: 0.68rem;
    color: var(--hcm-text-muted, #6c757d);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    margin-bottom: 2px;
}
.pds-value {
    font-weight: 500;
    font-size: 0.92rem;
    color: var(--hcm-text-dark, #1a1a2e);
    padding-bottom: 6px;
    border-bottom: 1px dashed #e5e7eb;
    min-height: 28px;
}
.pds-section-label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: var(--hcm-primary, #4f46e5);
}
</style>
@endpush
