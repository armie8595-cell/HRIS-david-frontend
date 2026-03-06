{{-- resources/views/employees/pds.blade.php --}}
@extends('layouts.app')
@section('title', $employee->full_name . ' — Personal Data Sheet')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('employees.show', $employee) }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>201 File</a>
        <h1 class="page-title">Personal Data Sheet</h1>
        <p class="page-subtitle">CS Form No. 212 (Revised 2017) · {{ $employee->full_name }} · {{ $employee->employee_id }}</p>
    </div>
    <div class="page-header-right">
        @if($pds->exists)
        <a href="{{ route('employees.pds.print', $employee) }}" target="_blank" class="hcm-btn hcm-btn-ghost me-2">
            <i class="fas fa-print me-1"></i>Print / View PDF
        </a>
        @endif
        <button form="pds-form" type="submit" class="hcm-btn hcm-btn-primary">
            <i class="fas fa-save me-1"></i>Save PDS
        </button>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show mb-3"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif
@if(session('info'))
<div class="alert alert-info alert-dismissible fade show mb-3">{{ session('info') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
@endif

<form id="pds-form" action="{{ route('employees.pds.save', $employee) }}" method="POST">
@csrf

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
            <label class="form-label">Surname</label>
            <input type="text" name="surname" value="{{ old('surname', $pds->surname) }}" class="form-control hcm-input" placeholder="DELA CRUZ">
        </div>
        <div class="col-md-3">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name_pds" value="{{ old('first_name_pds', $pds->first_name_pds) }}" class="form-control hcm-input" placeholder="JUAN">
        </div>
        <div class="col-md-3">
            <label class="form-label">Middle Name</label>
            <input type="text" name="middle_name" value="{{ old('middle_name', $pds->middle_name) }}" class="form-control hcm-input" placeholder="SANTOS">
        </div>
        <div class="col-md-3">
            <label class="form-label">Name Extension</label>
            <input type="text" name="name_extension" value="{{ old('name_extension', $pds->name_extension) }}" class="form-control hcm-input" placeholder="Jr. / Sr. / III">
        </div>
        <div class="col-md-3">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $pds->date_of_birth?->format('Y-m-d')) }}" class="form-control hcm-input">
        </div>
        <div class="col-md-5">
            <label class="form-label">Place of Birth</label>
            <input type="text" name="place_of_birth" value="{{ old('place_of_birth', $pds->place_of_birth) }}" class="form-control hcm-input" placeholder="City / Municipality, Province">
        </div>
        <div class="col-md-2">
            <label class="form-label">Sex</label>
            <select name="sex" class="form-select hcm-input">
                <option value="">—</option>
                <option value="Male"   {{ ($pds->sex ?? old('sex'))=='Male'   ? 'selected':'' }}>Male</option>
                <option value="Female" {{ ($pds->sex ?? old('sex'))=='Female' ? 'selected':'' }}>Female</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Civil Status</label>
            <select name="civil_status" id="civilStatusSelect" class="form-select hcm-input">
                @foreach(['Single','Married','Widowed','Separated','Others'] as $cs)
                <option value="{{ $cs }}" {{ ($pds->civil_status ?? old('civil_status'))==$cs ? 'selected':'' }}>{{ $cs }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">If Others, specify</label>
            <input type="text" name="civil_status_other" value="{{ old('civil_status_other', $pds->civil_status_other) }}" class="form-control hcm-input">
        </div>
        <div class="col-md-2">
            <label class="form-label">Height (m)</label>
            <input type="text" name="height" value="{{ old('height', $pds->height) }}" class="form-control hcm-input" placeholder="1.65">
        </div>
        <div class="col-md-2">
            <label class="form-label">Weight (kg)</label>
            <input type="text" name="weight" value="{{ old('weight', $pds->weight) }}" class="form-control hcm-input" placeholder="60">
        </div>
        <div class="col-md-2">
            <label class="form-label">Blood Type</label>
            <select name="blood_type" class="form-select hcm-input">
                <option value="">—</option>
                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                <option value="{{ $bt }}" {{ ($pds->blood_type ?? old('blood_type'))==$bt ? 'selected':'' }}>{{ $bt }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Citizenship</label>
            <select name="citizenship" id="citizenshipSelect" class="form-select hcm-input" onchange="toggleDual(this.value)">
                <option value="Filipino" {{ ($pds->citizenship ?? 'Filipino')=='Filipino'?'selected':'' }}>Filipino</option>
                <option value="Dual Citizenship" {{ ($pds->citizenship)=='Dual Citizenship'?'selected':'' }}>Dual Citizenship</option>
            </select>
        </div>
        <div class="col-md-2" id="dualType" style="{{ ($pds->citizenship ?? '')=='Dual Citizenship'?'':'display:none' }}">
            <label class="form-label">Type</label>
            <select name="dual_citizenship_type" class="form-select hcm-input">
                <option value="">—</option>
                <option value="by birth"         {{ ($pds->dual_citizenship_type)=='by birth'?'selected':'' }}>By Birth</option>
                <option value="by naturalization" {{ ($pds->dual_citizenship_type)=='by naturalization'?'selected':'' }}>By Naturalization</option>
            </select>
        </div>
        <div class="col-md-2" id="dualCountry" style="{{ ($pds->citizenship ?? '')=='Dual Citizenship'?'':'display:none' }}">
            <label class="form-label">Country</label>
            <input type="text" name="dual_citizenship_country" value="{{ old('dual_citizenship_country', $pds->dual_citizenship_country) }}" class="form-control hcm-input">
        </div>
    </div>
    <hr class="my-3">
    <div class="row g-3">
        {{-- Government IDs --}}
        <div class="col-12"><label class="form-label fw-600">Government IDs / Numbers</label></div>
        @foreach([['gsis_id_no','GSIS ID No.'],['pagibig_id_no','Pag-IBIG ID No.'],['philhealth_no','PhilHealth No.'],['sss_no','SSS No.'],['tin_no','TIN'],['agency_employee_no','Agency Employee No.']] as [$field,$label])
        <div class="col-md-2">
            <label class="form-label">{{ $label }}</label>
            <input type="text" name="{{ $field }}" value="{{ old($field, $pds->$field) }}" class="form-control hcm-input">
        </div>
        @endforeach
    </div>
    <hr class="my-3">
    <div class="row g-3">
        <div class="col-12"><label class="form-label fw-600">Contact Details</label></div>
        <div class="col-md-3">
            <label class="form-label">Telephone No.</label>
            <input type="text" name="telephone_no" value="{{ old('telephone_no', $pds->telephone_no) }}" class="form-control hcm-input" placeholder="02-XXXX-XXXX">
        </div>
        <div class="col-md-3">
            <label class="form-label">Mobile No.</label>
            <input type="text" name="mobile_no" value="{{ old('mobile_no', $pds->mobile_no) }}" class="form-control hcm-input" placeholder="09XX-XXX-XXXX">
        </div>
        <div class="col-md-4">
            <label class="form-label">Email Address</label>
            <input type="email" name="email_pds" value="{{ old('email_pds', $pds->email_pds) }}" class="form-control hcm-input">
        </div>
    </div>
    <hr class="my-3">
    {{-- Residential Address --}}
    <div class="row g-3">
        <div class="col-12"><label class="form-label fw-600">Residential Address</label></div>
        <div class="col-md-2">
            <label class="form-label">House/Block/Lot No.</label>
            <input type="text" name="res_house_no" value="{{ old('res_house_no', $pds->res_house_no) }}" class="form-control hcm-input">
        </div>
        <div class="col-md-3">
            <label class="form-label">Street</label>
            <input type="text" name="res_street" value="{{ old('res_street', $pds->res_street) }}" class="form-control hcm-input">
        </div>
        <div class="col-md-3">
            <label class="form-label">Subdivision/Village</label>
            <input type="text" name="res_subdivision" value="{{ old('res_subdivision', $pds->res_subdivision) }}" class="form-control hcm-input">
        </div>
        <div class="col-md-2">
            <label class="form-label">Barangay</label>
            <input type="text" name="res_barangay" value="{{ old('res_barangay', $pds->res_barangay) }}" class="form-control hcm-input">
        </div>
        <div class="col-md-3">
            <label class="form-label">City/Municipality</label>
            <input type="text" name="res_city" value="{{ old('res_city', $pds->res_city) }}" class="form-control hcm-input">
        </div>
        <div class="col-md-3">
            <label class="form-label">Province</label>
            <input type="text" name="res_province" value="{{ old('res_province', $pds->res_province) }}" class="form-control hcm-input">
        </div>
        <div class="col-md-2">
            <label class="form-label">ZIP Code</label>
            <input type="text" name="res_zip" value="{{ old('res_zip', $pds->res_zip) }}" class="form-control hcm-input">
        </div>
    </div>
    <hr class="my-3">
    {{-- Permanent Address --}}
    <div class="row g-3">
        <div class="col-12 d-flex align-items-center gap-3">
            <label class="form-label fw-600 mb-0">Permanent Address</label>
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="perm_same_as_residential" id="sameAddr" value="1"
                    {{ old('perm_same_as_residential', $pds->perm_same_as_residential) ? 'checked':'' }}
                    onchange="togglePermAddr(this.checked)">
                <label class="form-check-label" for="sameAddr">Same as Residential</label>
            </div>
        </div>
        <div id="permAddrFields" style="{{ old('perm_same_as_residential', $pds->perm_same_as_residential) ? 'display:none':'' }}">
            <div class="row g-3">
            <div class="col-md-2">
                <label class="form-label">House/Block/Lot No.</label>
                <input type="text" name="perm_house_no" value="{{ old('perm_house_no', $pds->perm_house_no) }}" class="form-control hcm-input">
            </div>
            <div class="col-md-3">
                <label class="form-label">Street</label>
                <input type="text" name="perm_street" value="{{ old('perm_street', $pds->perm_street) }}" class="form-control hcm-input">
            </div>
            <div class="col-md-3">
                <label class="form-label">Subdivision/Village</label>
                <input type="text" name="perm_subdivision" value="{{ old('perm_subdivision', $pds->perm_subdivision) }}" class="form-control hcm-input">
            </div>
            <div class="col-md-2">
                <label class="form-label">Barangay</label>
                <input type="text" name="perm_barangay" value="{{ old('perm_barangay', $pds->perm_barangay) }}" class="form-control hcm-input">
            </div>
            <div class="col-md-3">
                <label class="form-label">City/Municipality</label>
                <input type="text" name="perm_city" value="{{ old('perm_city', $pds->perm_city) }}" class="form-control hcm-input">
            </div>
            <div class="col-md-3">
                <label class="form-label">Province</label>
                <input type="text" name="perm_province" value="{{ old('perm_province', $pds->perm_province) }}" class="form-control hcm-input">
            </div>
            <div class="col-md-2">
                <label class="form-label">ZIP Code</label>
                <input type="text" name="perm_zip" value="{{ old('perm_zip', $pds->perm_zip) }}" class="form-control hcm-input">
            </div>
            </div>
        </div>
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
    <p class="fw-600 mb-2">Spouse (if married)</p>
    @php $sp = $pds->spouse ?? []; @endphp
    <div class="row g-3 mb-4">
        <div class="col-md-3"><label class="form-label">Surname</label><input type="text" name="spouse[surname]" value="{{ $sp['surname'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-3"><label class="form-label">First Name</label><input type="text" name="spouse[first_name]" value="{{ $sp['first_name'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-2"><label class="form-label">Middle Name</label><input type="text" name="spouse[middle_name]" value="{{ $sp['middle_name'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-1"><label class="form-label">Ext.</label><input type="text" name="spouse[name_ext]" value="{{ $sp['name_ext'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-3"><label class="form-label">Occupation</label><input type="text" name="spouse[occupation]" value="{{ $sp['occupation'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-5"><label class="form-label">Employer / Business Name</label><input type="text" name="spouse[employer]" value="{{ $sp['employer'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-4"><label class="form-label">Business Address</label><input type="text" name="spouse[business_address]" value="{{ $sp['business_address'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-3"><label class="form-label">Telephone</label><input type="text" name="spouse[telephone]" value="{{ $sp['telephone'] ?? '' }}" class="form-control hcm-input"></div>
    </div>
    {{-- Father --}}
    @php $fa = $pds->father ?? []; @endphp
    <p class="fw-600 mb-2">Father</p>
    <div class="row g-3 mb-4">
        <div class="col-md-3"><label class="form-label">Surname</label><input type="text" name="father[surname]" value="{{ $fa['surname'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-3"><label class="form-label">First Name</label><input type="text" name="father[first_name]" value="{{ $fa['first_name'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-3"><label class="form-label">Middle Name</label><input type="text" name="father[middle_name]" value="{{ $fa['middle_name'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-2"><label class="form-label">Name Ext.</label><input type="text" name="father[name_ext]" value="{{ $fa['name_ext'] ?? '' }}" class="form-control hcm-input"></div>
    </div>
    {{-- Mother --}}
    @php $mo = $pds->mother ?? []; @endphp
    <p class="fw-600 mb-2">Mother's Maiden Name</p>
    <div class="row g-3 mb-4">
        <div class="col-md-3"><label class="form-label">Maiden Surname</label><input type="text" name="mother[maiden_surname]" value="{{ $mo['maiden_surname'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-3"><label class="form-label">First Name</label><input type="text" name="mother[first_name]" value="{{ $mo['first_name'] ?? '' }}" class="form-control hcm-input"></div>
        <div class="col-md-3"><label class="form-label">Middle Name</label><input type="text" name="mother[middle_name]" value="{{ $mo['middle_name'] ?? '' }}" class="form-control hcm-input"></div>
    </div>
    {{-- Children --}}
    <div class="d-flex justify-content-between align-items-center mb-2">
        <p class="fw-600 mb-0">Children</p>
        <button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost" onclick="addRow('children-tbody','children')">
            <i class="fas fa-plus me-1"></i> Add Child
        </button>
    </div>
    <table class="hcm-table">
        <thead><tr><th>Name of Child</th><th>Date of Birth</th><th></th></tr></thead>
        <tbody id="children-tbody">
        @forelse($pds->children ?? [] as $i => $child)
        <tr>
            <td><input type="text" name="children[{{ $i }}][name]" value="{{ $child['name'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="date" name="children[{{ $i }}][date_of_birth]" value="{{ $child['date_of_birth'] ?? '' }}" class="form-control hcm-input"></td>
            <td><button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
        </tr>
        @empty
        <tr>
            <td><input type="text" name="children[0][name]" class="form-control hcm-input"></td>
            <td><input type="date" name="children[0][date_of_birth]" class="form-control hcm-input"></td>
            <td><button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     III. EDUCATIONAL BACKGROUND
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-iii">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">III. Educational Background</h6>
    <div class="d-flex justify-content-end mb-2">
        <button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost" onclick="addRow('edu-tbody','education')">
            <i class="fas fa-plus me-1"></i> Add Row
        </button>
    </div>
    <div class="table-responsive">
    <table class="hcm-table">
        <thead>
            <tr>
                <th>Level</th>
                <th>Name of School (Write in Full)</th>
                <th>Degree/Course</th>
                <th>Period (From)</th>
                <th>Period (To)</th>
                <th>Highest Grade/Level/Units Earned</th>
                <th>Year Graduated</th>
                <th>Scholarship / Academic Honors</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="edu-tbody">
        @php
            $levels = ['Elementary','Secondary','Vocational/Trade Course','College','Graduate Studies'];
            $eduRows = $pds->education ?? array_map(fn($l)=>['level'=>$l], $levels);
        @endphp
        @foreach($eduRows as $i => $edu)
        <tr>
            <td style="min-width:160px;">
                <select name="education[{{ $i }}][level]" class="form-select hcm-input">
                    @foreach($levels as $lv)
                    <option value="{{ $lv }}" {{ ($edu['level'] ?? '')==$lv ? 'selected':'' }}>{{ $lv }}</option>
                    @endforeach
                </select>
            </td>
            <td style="min-width:200px;"><input type="text" name="education[{{ $i }}][school]" value="{{ $edu['school'] ?? '' }}" class="form-control hcm-input"></td>
            <td style="min-width:180px;"><input type="text" name="education[{{ $i }}][degree]" value="{{ $edu['degree'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="text" name="education[{{ $i }}][period_from]" value="{{ $edu['period_from'] ?? '' }}" class="form-control hcm-input" placeholder="e.g. 2010"></td>
            <td><input type="text" name="education[{{ $i }}][period_to]" value="{{ $edu['period_to'] ?? '' }}" class="form-control hcm-input" placeholder="e.g. 2014"></td>
            <td><input type="text" name="education[{{ $i }}][highest_grade]" value="{{ $edu['highest_grade'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="text" name="education[{{ $i }}][year_graduated]" value="{{ $edu['year_graduated'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="text" name="education[{{ $i }}][scholarship]" value="{{ $edu['scholarship'] ?? '' }}" class="form-control hcm-input"></td>
            <td><button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     IV. CIVIL SERVICE ELIGIBILITY
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-iv">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">IV. Civil Service Eligibility</h6>
    <p class="text-muted mb-3" style="font-size:12px;">(Career Service/RA 1080 (Board/Bar) Under Special Laws/CES/CSEE/Barangay Official/Driver's License)</p>
    <div class="d-flex justify-content-end mb-2">
        <button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost" onclick="addRow('elig-tbody','eligibility')">
            <i class="fas fa-plus me-1"></i> Add Row
        </button>
    </div>
    <div class="table-responsive">
    <table class="hcm-table">
        <thead>
            <tr>
                <th>Career Service / RA 1080 / Others</th>
                <th>Rating (If applicable)</th>
                <th>Date of Examination</th>
                <th>Place of Examination</th>
                <th>License No. (If applicable)</th>
                <th>Date of Validity (If applicable)</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="elig-tbody">
        @forelse($pds->eligibility ?? [] as $i => $elig)
        <tr>
            <td style="min-width:220px;"><input type="text" name="eligibility[{{ $i }}][name]" value="{{ $elig['name'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="text" name="eligibility[{{ $i }}][rating]" value="{{ $elig['rating'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="date" name="eligibility[{{ $i }}][date_exam]" value="{{ $elig['date_exam'] ?? '' }}" class="form-control hcm-input"></td>
            <td style="min-width:180px;"><input type="text" name="eligibility[{{ $i }}][place_exam]" value="{{ $elig['place_exam'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="text" name="eligibility[{{ $i }}][license_no]" value="{{ $elig['license_no'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="date" name="eligibility[{{ $i }}][date_validity]" value="{{ $elig['date_validity'] ?? '' }}" class="form-control hcm-input"></td>
            <td><button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
        </tr>
        @empty
        <tr>
            <td><input type="text" name="eligibility[0][name]" class="form-control hcm-input"></td>
            <td><input type="text" name="eligibility[0][rating]" class="form-control hcm-input"></td>
            <td><input type="date" name="eligibility[0][date_exam]" class="form-control hcm-input"></td>
            <td><input type="text" name="eligibility[0][place_exam]" class="form-control hcm-input"></td>
            <td><input type="text" name="eligibility[0][license_no]" class="form-control hcm-input"></td>
            <td><input type="date" name="eligibility[0][date_validity]" class="form-control hcm-input"></td>
            <td><button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
        </tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     V. WORK EXPERIENCE
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-v">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">V. Work Experience</h6>
    <p class="text-muted mb-3" style="font-size:12px;">(Include private employment. Start from your recent work.) <em>Description of duties should be indicated in the attached Work Experience Sheet.</em></p>
    <div class="d-flex justify-content-end mb-2">
        <button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost" onclick="addRow('work-tbody','work_experience')">
            <i class="fas fa-plus me-1"></i> Add Row
        </button>
    </div>
    <div class="table-responsive">
    <table class="hcm-table">
        <thead>
            <tr>
                <th>From</th><th>To</th>
                <th>Position Title (Write in Full, Do not abbreviate)</th>
                <th>Department/Agency/Office/Company</th>
                <th>Monthly Salary</th>
                <th>Salary Grade & Step</th>
                <th>Status of Appointment</th>
                <th>Govt Service</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="work-tbody">
        @forelse($pds->work_experience ?? [] as $i => $w)
        <tr>
            <td><input type="date" name="work_experience[{{ $i }}][date_from]" value="{{ $w['date_from'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="date" name="work_experience[{{ $i }}][date_to]" value="{{ $w['date_to'] ?? '' }}" class="form-control hcm-input"></td>
            <td style="min-width:200px;"><input type="text" name="work_experience[{{ $i }}][position_title]" value="{{ $w['position_title'] ?? '' }}" class="form-control hcm-input"></td>
            <td style="min-width:200px;"><input type="text" name="work_experience[{{ $i }}][company]" value="{{ $w['company'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="text" name="work_experience[{{ $i }}][monthly_salary]" value="{{ $w['monthly_salary'] ?? '' }}" class="form-control hcm-input" placeholder="₱"></td>
            <td><input type="text" name="work_experience[{{ $i }}][salary_grade_step]" value="{{ $w['salary_grade_step'] ?? '' }}" class="form-control hcm-input" placeholder="SG-Step"></td>
            <td>
                <select name="work_experience[{{ $i }}][status]" class="form-select hcm-input">
                    @foreach(['Permanent','Temporary','Contractual','Casual','Consultant'] as $s)
                    <option value="{{ $s }}" {{ ($w['status'] ?? '')===$s ? 'selected':'' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </td>
            <td class="text-center">
                <select name="work_experience[{{ $i }}][govt_service]" class="form-select hcm-input">
                    <option value="Yes" {{ ($w['govt_service'] ?? '')==='Yes' ? 'selected':'' }}>Yes</option>
                    <option value="No"  {{ ($w['govt_service'] ?? '')==='No'  ? 'selected':'' }}>No</option>
                </select>
            </td>
            <td><button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
        </tr>
        @empty
        <tr>
            <td><input type="date" name="work_experience[0][date_from]" class="form-control hcm-input"></td>
            <td><input type="date" name="work_experience[0][date_to]" class="form-control hcm-input"></td>
            <td><input type="text" name="work_experience[0][position_title]" class="form-control hcm-input"></td>
            <td><input type="text" name="work_experience[0][company]" class="form-control hcm-input"></td>
            <td><input type="text" name="work_experience[0][monthly_salary]" class="form-control hcm-input"></td>
            <td><input type="text" name="work_experience[0][salary_grade_step]" class="form-control hcm-input"></td>
            <td><select name="work_experience[0][status]" class="form-select hcm-input"><option>Permanent</option><option>Temporary</option><option>Contractual</option><option>Casual</option><option>Consultant</option></select></td>
            <td><select name="work_experience[0][govt_service]" class="form-select hcm-input"><option value="Yes">Yes</option><option value="No">No</option></select></td>
            <td><button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
        </tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     VI. VOLUNTARY WORK
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-vi">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">VI. Voluntary Work or Involvement in Civic/Non-Government/People/Voluntary Organization(s)</h6>
    <div class="d-flex justify-content-end mb-2">
        <button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost" onclick="addRow('vol-tbody','voluntary_work')">
            <i class="fas fa-plus me-1"></i> Add Row
        </button>
    </div>
    <div class="table-responsive">
    <table class="hcm-table">
        <thead>
            <tr>
                <th>Name & Address of Organization</th>
                <th>From</th><th>To</th>
                <th>No. of Hours</th>
                <th>Position/Nature of Work</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="vol-tbody">
        @forelse($pds->voluntary_work ?? [] as $i => $v)
        <tr>
            <td style="min-width:220px;"><input type="text" name="voluntary_work[{{ $i }}][org_name]" value="{{ $v['org_name'] ?? '' }}" class="form-control hcm-input" placeholder="Name, Address"></td>
            <td><input type="date" name="voluntary_work[{{ $i }}][date_from]" value="{{ $v['date_from'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="date" name="voluntary_work[{{ $i }}][date_to]" value="{{ $v['date_to'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="number" name="voluntary_work[{{ $i }}][hours]" value="{{ $v['hours'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="text" name="voluntary_work[{{ $i }}][position_nature]" value="{{ $v['position_nature'] ?? '' }}" class="form-control hcm-input"></td>
            <td><button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
        </tr>
        @empty
        <tr>
            <td><input type="text" name="voluntary_work[0][org_name]" class="form-control hcm-input"></td>
            <td><input type="date" name="voluntary_work[0][date_from]" class="form-control hcm-input"></td>
            <td><input type="date" name="voluntary_work[0][date_to]" class="form-control hcm-input"></td>
            <td><input type="number" name="voluntary_work[0][hours]" class="form-control hcm-input"></td>
            <td><input type="text" name="voluntary_work[0][position_nature]" class="form-control hcm-input"></td>
            <td><button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
        </tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════════
     VII. LEARNING & DEVELOPMENT INTERVENTIONS
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="tab-pane fade" id="pds-vii">
<div class="hcm-card p-4">
    <h6 class="fw-700 mb-3 text-uppercase text-primary" style="font-size:11px;letter-spacing:1px;">VII. Learning and Development (L&D) Interventions/Training Programs Attended</h6>
    <p class="text-muted mb-3" style="font-size:12px;">(Start from the most recent L&D/training program and include only the relevant L&D/training taken for the last five (5) years for Division Chief/Executive/Managerial positions)</p>
    <div class="d-flex justify-content-end mb-2">
        <button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost" onclick="addRow('ld-tbody','learning_development')">
            <i class="fas fa-plus me-1"></i> Add Row
        </button>
    </div>
    <div class="table-responsive">
    <table class="hcm-table">
        <thead>
            <tr>
                <th>Title of Learning and Development Interventions/Training Programs</th>
                <th>From</th><th>To</th>
                <th>No. of Hours</th>
                <th>Type of LD</th>
                <th>Conducted/Sponsored by</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="ld-tbody">
        @forelse($pds->learning_development ?? [] as $i => $ld)
        <tr>
            <td style="min-width:240px;"><input type="text" name="learning_development[{{ $i }}][title]" value="{{ $ld['title'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="date" name="learning_development[{{ $i }}][date_from]" value="{{ $ld['date_from'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="date" name="learning_development[{{ $i }}][date_to]" value="{{ $ld['date_to'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="number" name="learning_development[{{ $i }}][hours]" value="{{ $ld['hours'] ?? '' }}" class="form-control hcm-input"></td>
            <td>
                <select name="learning_development[{{ $i }}][type]" class="form-select hcm-input">
                    @foreach(['Managerial','Supervisory','Technical/Functional','Foundation','Self-Development','Other'] as $t)
                    <option value="{{ $t }}" {{ ($ld['type'] ?? '')===$t ? 'selected':'' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </td>
            <td style="min-width:180px;"><input type="text" name="learning_development[{{ $i }}][conducted_by]" value="{{ $ld['conducted_by'] ?? '' }}" class="form-control hcm-input"></td>
            <td><button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
        </tr>
        @empty
        <tr>
            <td><input type="text" name="learning_development[0][title]" class="form-control hcm-input"></td>
            <td><input type="date" name="learning_development[0][date_from]" class="form-control hcm-input"></td>
            <td><input type="date" name="learning_development[0][date_to]" class="form-control hcm-input"></td>
            <td><input type="number" name="learning_development[0][hours]" class="form-control hcm-input"></td>
            <td><select name="learning_development[0][type]" class="form-select hcm-input"><option>Managerial</option><option>Supervisory</option><option>Technical/Functional</option><option>Foundation</option><option>Self-Development</option><option>Other</option></select></td>
            <td><input type="text" name="learning_development[0][conducted_by]" class="form-control hcm-input"></td>
            <td><button type="button" class="hcm-btn hcm-btn-sm hcm-btn-ghost text-danger" onclick="this.closest('tr').remove()"><i class="fas fa-trash"></i></button></td>
        </tr>
        @endforelse
        </tbody>
    </table>
    </div>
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
            <label class="form-label fw-600">Special Skills and Hobbies</label>
            <p class="text-muted" style="font-size:11px;">One per line</p>
            <textarea name="special_skills" class="form-control hcm-input" rows="6" placeholder="Swimming&#10;Cooking&#10;Public Speaking">{{ implode("\n", $pds->special_skills ?? []) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-600">Non-Academic Distinctions / Recognition</label>
            <p class="text-muted" style="font-size:11px;">One per line</p>
            <textarea name="distinctions" class="form-control hcm-input" rows="6" placeholder="Best Employee Award 2023&#10;Community Service Award">{{ implode("\n", $pds->distinctions ?? []) }}</textarea>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-600">Membership in Association(s)/Organization(s)</label>
            <p class="text-muted" style="font-size:11px;">One per line</p>
            <textarea name="associations" class="form-control hcm-input" rows="6" placeholder="Philippine Nurses Association">{{ implode("\n", $pds->associations ?? []) }}</textarea>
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
    @php $qa = $pds->yes_no_answers ?? []; @endphp
    @php
    $questions = [
        '34'  => 'Are you related within the third degree of consanguinity or of affinity to the appointing or recommending authority, or to the chief of bureau or office or to the person who has immediate supervision over you in the Office, Bureau or Department where you will be appointed?',
        '35a' => 'Have you ever been found guilty of any administrative offense?',
        '35b' => 'Have you been criminally charged before any court?',
        '36'  => 'Have you ever been convicted of any crime or violation of any law, decree, ordinance or regulation by any court or tribunal?',
        '37'  => 'Have you ever been separated from the service in any of the following modes: resignation, retirement, dropped from the rolls, dismissal, termination, end of term, finished contract or phased out (abolition) in the public or private sector?',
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
        <thead><tr><th style="width:60px;">#</th><th>Question</th><th style="width:80px;" class="text-center">Yes</th><th style="width:80px;" class="text-center">No</th><th>If YES, give details</th></tr></thead>
        <tbody>
        @foreach($questions as $qKey => $qText)
        <tr>
            <td class="fw-600">{{ $qKey }}</td>
            <td style="font-size:12px;">{{ $qText }}</td>
            <td class="text-center">
                <input type="radio" name="yes_no_answers[{{ $qKey }}][answer]" value="Yes"
                    {{ ($qa[$qKey]['answer'] ?? 'No')==='Yes' ? 'checked':'' }}>
            </td>
            <td class="text-center">
                <input type="radio" name="yes_no_answers[{{ $qKey }}][answer]" value="No"
                    {{ ($qa[$qKey]['answer'] ?? 'No')==='No' ? 'checked':'' }}>
            </td>
            <td><input type="text" name="yes_no_answers[{{ $qKey }}][details]" value="{{ $qa[$qKey]['details'] ?? '' }}" class="form-control hcm-input" placeholder="Details if Yes…"></td>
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
    <p class="text-muted mb-3" style="font-size:12px;">(Do not include your relatives. Limit to three (3))</p>
    <table class="hcm-table">
        <thead><tr><th>Surname</th><th>First Name</th><th>Middle Name</th><th>Address</th><th>Tel. No.</th></tr></thead>
        <tbody>
        @for($i=0; $i<3; $i++)
        @php $ref = ($pds->references ?? [])[$i] ?? []; @endphp
        <tr>
            <td><input type="text" name="references[{{ $i }}][surname]" value="{{ $ref['surname'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="text" name="references[{{ $i }}][first_name]" value="{{ $ref['first_name'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="text" name="references[{{ $i }}][middle_name]" value="{{ $ref['middle_name'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="text" name="references[{{ $i }}][address]" value="{{ $ref['address'] ?? '' }}" class="form-control hcm-input"></td>
            <td><input type="text" name="references[{{ $i }}][telephone]" value="{{ $ref['telephone'] ?? '' }}" class="form-control hcm-input"></td>
        </tr>
        @endfor
        </tbody>
    </table>

    <div class="mt-4 p-3 rounded" style="background:var(--hcm-bg-light,#f8f9fa);font-size:11px;line-height:1.8;">
        <p class="fw-600 mb-1">Declaration</p>
        <p>I declare under oath that I have personally accomplished this Personal Data Sheet which is a true, correct and complete statement pursuant to the provisions of pertinent laws, rules and regulations of the Republic of the Philippines. I authorize the agency to verify/validate the contents stated herein. I agree that any misrepresentation made in this document and its attachments shall cause the filing of administrative/criminal case/s against me.</p>
    </div>
    <div class="mt-3 text-end">
        <button form="pds-form" type="submit" class="hcm-btn hcm-btn-primary hcm-btn-lg">
            <i class="fas fa-save me-1"></i> Save PDS
        </button>
    </div>
</div>
</div>

</div>{{-- tab-content --}}
</form>

<script>
function toggleDual(val) {
    const show = val === 'Dual Citizenship';
    document.getElementById('dualType').style.display    = show ? '' : 'none';
    document.getElementById('dualCountry').style.display = show ? '' : 'none';
}
function togglePermAddr(checked) {
    document.getElementById('permAddrFields').style.display = checked ? 'none' : '';
}

// Generic add-row for dynamic tables
function addRow(tbodyId, prefix) {
    const tbody = document.getElementById(tbodyId);
    const rows  = tbody.querySelectorAll('tr');
    const idx   = rows.length;
    // Clone last row and clear values
    const template = rows[rows.length - 1].cloneNode(true);
    template.querySelectorAll('input,select,textarea').forEach(el => {
        const name = el.getAttribute('name') || '';
        el.setAttribute('name', name.replace(/\[\d+\]/, `[${idx}]`));
        if (el.tagName === 'INPUT') el.value = '';
        else if (el.tagName === 'SELECT') el.selectedIndex = 0;
        else el.textContent = '';
    });
    tbody.appendChild(template);
}
</script>
@endsection
