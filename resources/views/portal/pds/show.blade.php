{{-- File: resources/views/portal/pds/show.blade.php --}}
@extends('layouts.portal')

@section('title', 'Personal Data Sheet (PDS)')

@push('styles')
<style>
.pds-section {
    background: #fff; border-radius: 12px; border: 1px solid #e3e8f0;
    padding: 1.5rem; margin-bottom: 1.2rem;
}
.pds-section-title {
    font-family: 'Sora', sans-serif; font-size: .95rem; font-weight: 700;
    color: #1a2340; border-bottom: 2px solid #edf2ff; padding-bottom: .5rem;
    margin-bottom: 1.2rem; display: flex; align-items: center; gap: .5rem;
}
.hcm-label { font-size: .8rem; font-weight: 600; color: #374151; display: block; margin-bottom: .25rem; }
.form-control, .form-select { border-radius: 8px; font-size: .85rem; border-color: #d1d9e6; }
.form-control:focus, .form-select:focus { border-color: #3b5bdb; box-shadow: 0 0 0 3px rgba(59,91,219,.1); }
.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; }
.grid-4 { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 1rem; }
.req { color: #dc2626; font-weight: 700; }
</style>
@endpush

@section('content')
<div class="portal-page-header">
    <h1><i class="fas fa-id-card me-2" style="color:#3b5bdb;"></i>Personal Data Sheet (CS Form 212)</h1>
    <p>Complete your PDS to strengthen your job applications. Data is auto-saved as a draft.</p>
</div>

{{-- Redirect-back-to-apply tracking --}}
@if(session('apply_after'))
    <input type="hidden" id="applyAfterJob" value="{{ session('apply_after') }}">
@endif

@if(session('pds_required'))
<div style="background:#fffbeb;border:1.5px solid #fbbf24;border-radius:10px;padding:.85rem 1.25rem;margin-bottom:1.2rem;font-size:.85rem;color:#78350f;display:flex;align-items:center;gap:.75rem;">
    <i class="fas fa-triangle-exclamation" style="font-size:1.1rem;"></i>
    <span>
        <strong>Complete all required fields</strong> before submitting a job application.
        Required fields are marked with a red asterisk (<span style="color:#dc2626;font-weight:700;">*</span>).
        @if(session('apply_after'))
        After saving, you will be redirected back to your application.
        @endif
    </span>
</div>
@endif

@if($pds->is_submitted ?? false)
<div style="background:#dcfce7;border-radius:10px;padding:1rem;margin-bottom:1.2rem;font-size:.88rem;color:#166534;display:flex;align-items:center;gap:.75rem;">
    <i class="fas fa-circle-check" style="font-size:1.1rem;"></i>
    <div>
        PDS submitted on <strong>{{ $pds->submitted_at?->format('F d, Y') }}</strong>.
        You can still update and re-submit at any time.
    </div>
</div>
@endif

<form action="{{ route('portal.pds.save') }}" method="POST" id="pdsForm">
@csrf

{{-- ===================== I. PERSONAL INFORMATION ===================== --}}
<div class="pds-section">
    <div class="pds-section-title"><i class="fas fa-user"></i> I. Personal Information</div>

    <div class="grid-4" style="margin-bottom:1rem;">
        <div><label class="hcm-label">Surname <span class="req">*</span></label>
            <input type="text" name="surname" class="form-control" value="{{ old('surname', $pds->surname) }}" placeholder="DELA CRUZ" required></div>
        <div><label class="hcm-label">First Name <span class="req">*</span></label>
            <input type="text" name="first_name_pds" class="form-control" value="{{ old('first_name_pds', $pds->first_name_pds) }}" placeholder="JUAN" required></div>
        <div><label class="hcm-label">Middle Name</label>
            <input type="text" name="middle_name" class="form-control" value="{{ old('middle_name', $pds->middle_name) }}" placeholder="SANTOS"></div>
        <div><label class="hcm-label">Name Extension</label>
            <input type="text" name="name_extension" class="form-control" value="{{ old('name_extension', $pds->name_extension) }}" placeholder="Jr., Sr., II"></div>
    </div>

    <div class="grid-3" style="margin-bottom:1rem;">
        <div><label class="hcm-label">Date of Birth <span class="req">*</span></label>
            <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $pds->date_of_birth?->format('Y-m-d')) }}" required></div>
        <div><label class="hcm-label">Place of Birth <span class="req">*</span></label>
            <input type="text" name="place_of_birth" class="form-control" value="{{ old('place_of_birth', $pds->place_of_birth) }}" required></div>
        <div><label class="hcm-label">Sex <span class="req">*</span></label>
            <select name="sex" class="form-select" required>
                <option value="">— Select —</option>
                <option value="male"   {{ old('sex', $pds->sex) === 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('sex', $pds->sex) === 'female' ? 'selected' : '' }}>Female</option>
            </select></div>
    </div>

    <div class="grid-4" style="margin-bottom:1rem;">
        <div><label class="hcm-label">Civil Status <span class="req">*</span></label>
            <select name="civil_status" class="form-select" required>
                <option value="">— Select —</option>
                @foreach(['Single','Married','Widowed','Separated','Others'] as $cs)
                <option value="{{ strtolower($cs) }}" {{ old('civil_status', $pds->civil_status) === strtolower($cs) ? 'selected' : '' }}>{{ $cs }}</option>
                @endforeach
            </select></div>
        <div><label class="hcm-label">Height (m) <span class="req">*</span></label>
            <input type="text" name="height" class="form-control" value="{{ old('height', $pds->height) }}" placeholder="1.70" required></div>
        <div><label class="hcm-label">Weight (kg) <span class="req">*</span></label>
            <input type="text" name="weight" class="form-control" value="{{ old('weight', $pds->weight) }}" placeholder="65" required></div>
        <div><label class="hcm-label">Blood Type <span class="req">*</span></label>
            <select name="blood_type" class="form-select" required>
                <option value="">—</option>
                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt)
                <option value="{{ $bt }}" {{ old('blood_type', $pds->blood_type) === $bt ? 'selected' : '' }}>{{ $bt }}</option>
                @endforeach
            </select></div>
    </div>

    <div class="grid-3" style="margin-bottom:1rem;">
        <div><label class="hcm-label">Citizenship <span class="req">*</span></label>
            <input type="text" name="citizenship" class="form-control" value="{{ old('citizenship', $pds->citizenship) }}" placeholder="Filipino" required></div>
        <div><label class="hcm-label">Mobile No. <span class="req">*</span></label>
            <input type="text" name="mobile_no" class="form-control" value="{{ old('mobile_no', $pds->mobile_no) }}" placeholder="09XX-XXX-XXXX" required></div>
        <div><label class="hcm-label">Email Address <span class="req">*</span></label>
            <input type="email" name="email_pds" class="form-control" value="{{ old('email_pds', $pds->email_pds ?? auth('applicant')->user()->email) }}" required></div>
    </div>

    <div style="margin-bottom:.4rem;font-size:.78rem;font-weight:600;color:#374151;">
        Government IDs <span style="font-weight:400;color:#6b7280;">(provide at least one)</span>
        <span id="govtIdError" style="color:#dc2626;font-size:.78rem;display:none;"> — At least one ID is required</span>
    </div>
    <div class="grid-3" style="margin-bottom:1rem;">
        <div><label class="hcm-label">GSIS ID No.</label>
            <input type="text" name="gsis_id_no" class="form-control govt-id" value="{{ old('gsis_id_no', $pds->gsis_id_no) }}"></div>
        <div><label class="hcm-label">Pag-IBIG ID No.</label>
            <input type="text" name="pagibig_id_no" class="form-control govt-id" value="{{ old('pagibig_id_no', $pds->pagibig_id_no) }}"></div>
        <div><label class="hcm-label">PhilHealth No.</label>
            <input type="text" name="philhealth_no" class="form-control govt-id" value="{{ old('philhealth_no', $pds->philhealth_no) }}"></div>
    </div>
    <div class="grid-2">
        <div><label class="hcm-label">SSS No.</label>
            <input type="text" name="sss_no" class="form-control govt-id" value="{{ old('sss_no', $pds->sss_no) }}"></div>
        <div><label class="hcm-label">TIN No.</label>
            <input type="text" name="tin_no" class="form-control govt-id" value="{{ old('tin_no', $pds->tin_no) }}"></div>
    </div>
</div>

{{-- ===================== II. ADDRESS ===================== --}}
<div class="pds-section">
    <div class="pds-section-title"><i class="fas fa-location-dot"></i> II. Address</div>

    <p style="font-size:.82rem;font-weight:600;color:#718096;margin-bottom:.75rem;">RESIDENTIAL ADDRESS</p>
    <div class="grid-4" style="margin-bottom:1rem;">
        <div><label class="hcm-label">House/Block/Lot No.</label>
            <input type="text" name="res_house_no" class="form-control" value="{{ old('res_house_no', $pds->res_house_no) }}"></div>
        <div><label class="hcm-label">Street</label>
            <input type="text" name="res_street" class="form-control" value="{{ old('res_street', $pds->res_street) }}"></div>
        <div><label class="hcm-label">Subdivision/Village</label>
            <input type="text" name="res_subdivision" class="form-control" value="{{ old('res_subdivision', $pds->res_subdivision) }}"></div>
        <div><label class="hcm-label">Barangay <span class="req">*</span></label>
            <input type="text" name="res_barangay" class="form-control" value="{{ old('res_barangay', $pds->res_barangay) }}" required></div>
    </div>
    <div class="grid-3" style="margin-bottom:1.5rem;">
        <div><label class="hcm-label">City/Municipality <span class="req">*</span></label>
            <input type="text" name="res_city" class="form-control" value="{{ old('res_city', $pds->res_city) }}" required></div>
        <div><label class="hcm-label">Province <span class="req">*</span></label>
            <input type="text" name="res_province" class="form-control" value="{{ old('res_province', $pds->res_province) }}" required></div>
        <div><label class="hcm-label">ZIP Code <span class="req">*</span></label>
            <input type="text" name="res_zip" class="form-control" value="{{ old('res_zip', $pds->res_zip) }}" required></div>
    </div>

    <div style="margin-bottom:1rem;">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="perm_same_as_residential" id="sameAddr" value="1"
                {{ old('perm_same_as_residential', $pds->perm_same_as_residential) ? 'checked' : '' }}>
            <label class="form-check-label" for="sameAddr" style="font-size:.85rem;font-weight:600;color:#374151;">
                Permanent address is same as residential
            </label>
        </div>
    </div>

    <div id="permAddr" style="{{ old('perm_same_as_residential', $pds->perm_same_as_residential) ? 'display:none;' : '' }}">
        <p style="font-size:.82rem;font-weight:600;color:#718096;margin-bottom:.75rem;">PERMANENT ADDRESS</p>
        <div class="grid-4" style="margin-bottom:1rem;">
            <div><label class="hcm-label">House/Block/Lot No.</label>
                <input type="text" name="perm_house_no" class="form-control" value="{{ old('perm_house_no', $pds->perm_house_no) }}"></div>
            <div><label class="hcm-label">Street</label>
                <input type="text" name="perm_street" class="form-control" value="{{ old('perm_street', $pds->perm_street) }}"></div>
            <div><label class="hcm-label">Subdivision/Village</label>
                <input type="text" name="perm_subdivision" class="form-control" value="{{ old('perm_subdivision', $pds->perm_subdivision) }}"></div>
            <div><label class="hcm-label">Barangay</label>
                <input type="text" name="perm_barangay" class="form-control" value="{{ old('perm_barangay', $pds->perm_barangay) }}"></div>
        </div>
        <div class="grid-3">
            <div><label class="hcm-label">City/Municipality</label>
                <input type="text" name="perm_city" class="form-control" value="{{ old('perm_city', $pds->perm_city) }}"></div>
            <div><label class="hcm-label">Province</label>
                <input type="text" name="perm_province" class="form-control" value="{{ old('perm_province', $pds->perm_province) }}"></div>
            <div><label class="hcm-label">ZIP Code</label>
                <input type="text" name="perm_zip" class="form-control" value="{{ old('perm_zip', $pds->perm_zip) }}"></div>
        </div>
    </div>
</div>

{{-- ===================== III. FAMILY BACKGROUND ===================== --}}
<div class="pds-section">
    <div class="pds-section-title"><i class="fas fa-people-roof"></i> III. Family Background</div>

    @php
        $spouse = $pds->spouse ?? [];
        $father = $pds->father ?? [];
        $mother = $pds->mother ?? [];
    @endphp

    <p style="font-size:.82rem;font-weight:600;color:#718096;margin-bottom:.75rem;">SPOUSE</p>
    <div class="grid-4" style="margin-bottom:1.5rem;">
        <div><label class="hcm-label">Surname</label><input type="text" name="spouse[surname]" class="form-control" value="{{ $spouse['surname'] ?? '' }}"></div>
        <div><label class="hcm-label">First Name</label><input type="text" name="spouse[first_name]" class="form-control" value="{{ $spouse['first_name'] ?? '' }}"></div>
        <div><label class="hcm-label">Middle Name</label><input type="text" name="spouse[middle_name]" class="form-control" value="{{ $spouse['middle_name'] ?? '' }}"></div>
        <div><label class="hcm-label">Occupation</label><input type="text" name="spouse[occupation]" class="form-control" value="{{ $spouse['occupation'] ?? '' }}"></div>
    </div>

    <p style="font-size:.82rem;font-weight:600;color:#718096;margin-bottom:.75rem;">FATHER</p>
    <div class="grid-3" style="margin-bottom:1.5rem;">
        <div><label class="hcm-label">Surname <span class="req">*</span></label><input type="text" name="father[surname]" class="form-control" value="{{ $father['surname'] ?? '' }}" required></div>
        <div><label class="hcm-label">First Name</label><input type="text" name="father[first_name]" class="form-control" value="{{ $father['first_name'] ?? '' }}"></div>
        <div><label class="hcm-label">Middle Name</label><input type="text" name="father[middle_name]" class="form-control" value="{{ $father['middle_name'] ?? '' }}"></div>
    </div>

    <p style="font-size:.82rem;font-weight:600;color:#718096;margin-bottom:.75rem;">MOTHER (Maiden Name)</p>
    <div class="grid-3">
        <div><label class="hcm-label">Maiden Surname <span class="req">*</span></label><input type="text" name="mother[surname]" class="form-control" value="{{ $mother['surname'] ?? '' }}" required></div>
        <div><label class="hcm-label">First Name</label><input type="text" name="mother[first_name]" class="form-control" value="{{ $mother['first_name'] ?? '' }}"></div>
        <div><label class="hcm-label">Middle Name</label><input type="text" name="mother[middle_name]" class="form-control" value="{{ $mother['middle_name'] ?? '' }}"></div>
    </div>
</div>

{{-- ===================== IV. EDUCATIONAL BACKGROUND ===================== --}}
<div class="pds-section">
    <div class="pds-section-title"><i class="fas fa-graduation-cap"></i> IV. Educational Background</div>

    @php
        $eduLevels = ['Elementary','Secondary','Vocational / Trade Course','College','Graduate Studies'];
        $education = $pds->education ?? [];
        $eduByLevel = [];
        foreach ($education as $e) {
            $eduByLevel[$e['level'] ?? ''] = $e;
        }
    @endphp

    <div style="overflow-x:auto;">
        <table style="width:100%;font-size:.83rem;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8f9fc;border-bottom:2px solid #e3e8f0;">
                    <th style="padding:.6rem;text-align:left;color:#374151;font-weight:700;">Level</th>
                    <th style="padding:.6rem;text-align:left;color:#374151;font-weight:700;">School Name</th>
                    <th style="padding:.6rem;text-align:left;color:#374151;font-weight:700;">Degree / Course</th>
                    <th style="padding:.6rem;text-align:left;color:#374151;font-weight:700;">From</th>
                    <th style="padding:.6rem;text-align:left;color:#374151;font-weight:700;">To</th>
                    <th style="padding:.6rem;text-align:left;color:#374151;font-weight:700;">Year Grad</th>
                    <th style="padding:.6rem;text-align:left;color:#374151;font-weight:700;">Highest Attained</th>
                </tr>
            </thead>
            <tbody>
                @foreach($eduLevels as $idx => $level)
                @php $row = $eduByLevel[$level] ?? []; @endphp
                <tr style="border-bottom:1px solid #f0f4f8;">
                    <td style="padding:.5rem;font-weight:600;color:#374151;white-space:nowrap;">
                        {{ $level }}
                        <input type="hidden" name="education[{{ $idx }}][level]" value="{{ $level }}">
                    </td>
                    <td style="padding:.5rem;"><input type="text" name="education[{{ $idx }}][school]" class="form-control" value="{{ $row['school'] ?? '' }}" style="min-width:180px;"{{ $level === 'College' ? ' required' : '' }}></td>
                    <td style="padding:.5rem;"><input type="text" name="education[{{ $idx }}][degree]" class="form-control" value="{{ $row['degree'] ?? '' }}" style="min-width:150px;"></td>
                    <td style="padding:.5rem;"><input type="number" name="education[{{ $idx }}][from]" class="form-control" value="{{ $row['from'] ?? '' }}" style="width:80px;" placeholder="YYYY"></td>
                    <td style="padding:.5rem;"><input type="number" name="education[{{ $idx }}][to]" class="form-control" value="{{ $row['to'] ?? '' }}" style="width:80px;" placeholder="YYYY"></td>
                    <td style="padding:.5rem;"><input type="number" name="education[{{ $idx }}][year_grad]" class="form-control" value="{{ $row['year_grad'] ?? '' }}" style="width:80px;" placeholder="YYYY"></td>
                    <td style="padding:.5rem;"><input type="text" name="education[{{ $idx }}][highest]" class="form-control" value="{{ $row['highest'] ?? '' }}" style="min-width:120px;"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ===================== V. WORK EXPERIENCE ===================== --}}
<div class="pds-section">
    <div class="pds-section-title"><i class="fas fa-briefcase"></i> V. Work Experience</div>

    @php $workExp = $pds->work_experience ?? [[]]; @endphp

    <div id="workExpContainer">
        @foreach($workExp as $wi => $we)
        <div class="work-row" style="border:1px solid #e3e8f0;border-radius:8px;padding:1rem;margin-bottom:.75rem;background:#fafbff;">
            <div class="grid-3" style="margin-bottom:.75rem;">
                <div>
                    <label class="hcm-label">Position / Title @if($wi === 0)<span class="req">*</span>@endif</label>
                    <input type="text" name="work_experience[{{ $wi }}][position]" class="form-control" value="{{ $we['position'] ?? '' }}"{{ $wi === 0 ? ' required placeholder="N/A if fresh graduate"' : '' }}>
                </div>
                <div>
                    <label class="hcm-label">Company / Agency</label>
                    <input type="text" name="work_experience[{{ $wi }}][company]" class="form-control" value="{{ $we['company'] ?? '' }}">
                </div>
                <div>
                    <label class="hcm-label">Employment Status</label>
                    <select name="work_experience[{{ $wi }}][status]" class="form-select">
                        <option value="">— Select —</option>
                        @foreach(['Permanent','Temporary','Casual','Contractual','Part-time','Self-employed'] as $es)
                        <option value="{{ $es }}" {{ ($we['status'] ?? '') === $es ? 'selected' : '' }}>{{ $es }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid-4">
                <div>
                    <label class="hcm-label">Date From</label>
                    <input type="date" name="work_experience[{{ $wi }}][from]" class="form-control" value="{{ $we['from'] ?? '' }}">
                </div>
                <div>
                    <label class="hcm-label">Date To</label>
                    <input type="date" name="work_experience[{{ $wi }}][to]" class="form-control" value="{{ $we['to'] ?? '' }}">
                </div>
                <div>
                    <label class="hcm-label">Monthly Salary</label>
                    <input type="number" name="work_experience[{{ $wi }}][salary]" class="form-control" value="{{ $we['salary'] ?? '' }}" placeholder="0.00">
                </div>
                <div style="display:flex;align-items:flex-end;">
                    @if($wi > 0)
                    <button type="button" class="btn btn-outline-danger btn-sm remove-work" style="border-radius:8px;">
                        <i class="fas fa-trash"></i>
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <button type="button" id="addWork" class="btn btn-outline-primary btn-sm" style="border-radius:8px;">
        <i class="fas fa-plus me-1"></i> Add Work Experience
    </button>
</div>

{{-- ===================== VI. REFERENCES ===================== --}}
<div class="pds-section">
    <div class="pds-section-title"><i class="fas fa-address-book"></i> VI. References <small style="font-weight:400;font-size:.8rem;color:#6b7280;">(Do not include relatives. Limit to 3)</small></div>
    @php $refs = $pds->references ?? [[], [], []]; while(count($refs) < 3) $refs[] = []; @endphp
    <div style="overflow-x:auto;">
        <table style="width:100%;font-size:.83rem;border-collapse:collapse;">
            <thead>
                <tr style="background:#f8f9fc;border-bottom:2px solid #e3e8f0;">
                    <th style="padding:.6rem;font-weight:700;color:#374151;">#</th>
                    <th style="padding:.6rem;font-weight:700;color:#374151;">Surname <span class="req">*</span></th>
                    <th style="padding:.6rem;font-weight:700;color:#374151;">First Name</th>
                    <th style="padding:.6rem;font-weight:700;color:#374151;">Middle Name</th>
                    <th style="padding:.6rem;font-weight:700;color:#374151;">Address</th>
                    <th style="padding:.6rem;font-weight:700;color:#374151;">Tel. / Mobile No.</th>
                </tr>
            </thead>
            <tbody>
                @foreach($refs as $ri => $ref)
                <tr style="border-bottom:1px solid #f0f4f8;">
                    <td style="padding:.5rem;font-weight:600;color:#6b7280;">{{ $ri + 1 }}</td>
                    <td style="padding:.5rem;"><input type="text" name="references[{{ $ri }}][surname]" class="form-control" value="{{ $ref['surname'] ?? '' }}" style="min-width:130px;"{{ $ri === 0 ? ' required' : '' }}></td>
                    <td style="padding:.5rem;"><input type="text" name="references[{{ $ri }}][first_name]" class="form-control" value="{{ $ref['first_name'] ?? '' }}" style="min-width:120px;"></td>
                    <td style="padding:.5rem;"><input type="text" name="references[{{ $ri }}][middle_name]" class="form-control" value="{{ $ref['middle_name'] ?? '' }}" style="min-width:110px;"></td>
                    <td style="padding:.5rem;"><input type="text" name="references[{{ $ri }}][address]" class="form-control" value="{{ $ref['address'] ?? '' }}" style="min-width:180px;"></td>
                    <td style="padding:.5rem;"><input type="text" name="references[{{ $ri }}][telephone]" class="form-control" value="{{ $ref['telephone'] ?? '' }}" style="min-width:130px;"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ===================== VII. SPECIAL SKILLS ===================== --}}
<div class="pds-section">
    <div class="pds-section-title"><i class="fas fa-star"></i> VI. Special Skills & Hobbies</div>
    @php $skills = $pds->special_skills ?? ['']; @endphp
    <div id="skillsContainer">
        @foreach($skills as $si => $skill)
        <div class="skill-row" style="display:flex;gap:.5rem;margin-bottom:.5rem;">
            <input type="text" name="special_skills[{{ $si }}]" class="form-control" value="{{ $skill }}" placeholder="e.g. Python Programming, Public Speaking">
            @if($si > 0)
            <button type="button" class="btn btn-outline-danger btn-sm remove-skill" style="border-radius:8px;">
                <i class="fas fa-trash"></i>
            </button>
            @endif
        </div>
        @endforeach
    </div>
    <button type="button" id="addSkill" class="btn btn-outline-primary btn-sm" style="border-radius:8px;">
        <i class="fas fa-plus me-1"></i> Add Skill
    </button>
</div>

{{-- ===================== SAVE / SUBMIT ===================== --}}
<div class="portal-card" style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap;">
    <p style="margin:0;font-size:.85rem;color:#718096;">
        <i class="fas fa-info-circle me-1"></i>
        Save as draft to continue later, or Submit when ready.
    </p>
    <div style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;">
        <button type="submit" name="save_pds" class="btn btn-outline-primary px-4" style="border-radius:8px;" formnovalidate>
            <i class="fas fa-floppy-disk me-2"></i> Save Draft
        </button>
        <button type="submit" name="submit_pds" class="btn btn-primary px-4" style="border-radius:8px;font-weight:600;">
            <i class="fas fa-paper-plane me-2"></i> Submit PDS
        </button>
        @if(session('apply_after'))
        <span style="font-size:.8rem;color:#718096;">
            <i class="fas fa-arrow-right me-1"></i>
            After saving, you'll return to your job application.
        </span>
        @endif
    </div>
</div>

{{-- Hidden field to carry applyAfter through the save --}}
@if(session('apply_after'))
<input type="hidden" name="apply_after" value="{{ session('apply_after') }}">
@endif

</form>
@endsection

@push('scripts')
<script>
// Permanent address toggle
document.getElementById('sameAddr').addEventListener('change', function() {
    document.getElementById('permAddr').style.display = this.checked ? 'none' : '';
});

// Add/remove work experience rows
let workCount = {{ count($pds->work_experience ?? [[]]) }};
document.getElementById('addWork').addEventListener('click', function() {
    const c = document.getElementById('workExpContainer');
    const html = `<div class="work-row" style="border:1px solid #e3e8f0;border-radius:8px;padding:1rem;margin-bottom:.75rem;background:#fafbff;">
        <div class="grid-3" style="margin-bottom:.75rem;">
            <div><label class="hcm-label">Position / Title</label>
                <input type="text" name="work_experience[${workCount}][position]" class="form-control"></div>
            <div><label class="hcm-label">Company / Agency</label>
                <input type="text" name="work_experience[${workCount}][company]" class="form-control"></div>
            <div><label class="hcm-label">Employment Status</label>
                <select name="work_experience[${workCount}][status]" class="form-select">
                    <option value="">— Select —</option>
                    <option>Permanent</option><option>Temporary</option><option>Casual</option>
                    <option>Contractual</option><option>Part-time</option><option>Self-employed</option>
                </select></div>
        </div>
        <div class="grid-4">
            <div><label class="hcm-label">Date From</label>
                <input type="date" name="work_experience[${workCount}][from]" class="form-control"></div>
            <div><label class="hcm-label">Date To</label>
                <input type="date" name="work_experience[${workCount}][to]" class="form-control"></div>
            <div><label class="hcm-label">Monthly Salary</label>
                <input type="number" name="work_experience[${workCount}][salary]" class="form-control" placeholder="0.00"></div>
            <div style="display:flex;align-items:flex-end;">
                <button type="button" class="btn btn-outline-danger btn-sm remove-work" style="border-radius:8px;"><i class="fas fa-trash"></i></button>
            </div>
        </div>
    </div>`;
    c.insertAdjacentHTML('beforeend', html);
    workCount++;
    bindRemove();
});

// Add/remove skills
let skillCount = {{ count($pds->special_skills ?? []) }};
document.getElementById('addSkill').addEventListener('click', function() {
    const c = document.getElementById('skillsContainer');
    c.insertAdjacentHTML('beforeend',
        `<div class="skill-row" style="display:flex;gap:.5rem;margin-bottom:.5rem;">
            <input type="text" name="special_skills[${skillCount}]" class="form-control" placeholder="e.g. Python Programming">
            <button type="button" class="btn btn-outline-danger btn-sm remove-skill" style="border-radius:8px;"><i class="fas fa-trash"></i></button>
        </div>`);
    skillCount++;
    bindRemove();
});

function bindRemove() {
    document.querySelectorAll('.remove-work').forEach(b => {
        b.onclick = () => b.closest('.work-row').remove();
    });
    document.querySelectorAll('.remove-skill').forEach(b => {
        b.onclick = () => b.closest('.skill-row').remove();
    });
}
bindRemove();

// Government ID — at least one required when submitting (not drafting)
document.querySelector('[name="submit_pds"]').addEventListener('click', function(e) {
    const ids = document.querySelectorAll('.govt-id');
    const anyFilled = Array.from(ids).some(el => el.value.trim() !== '');
    const errEl = document.getElementById('govtIdError');
    if (!anyFilled) {
        errEl.style.display = 'inline';
        ids.forEach(el => el.style.borderColor = '#dc2626');
        e.preventDefault();
        ids[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else {
        errEl.style.display = 'none';
        ids.forEach(el => el.style.borderColor = '');
    }
});
</script>
@endpush
