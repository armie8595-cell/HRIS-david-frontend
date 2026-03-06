<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PDS – {{ $employee->full_name }}</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, sans-serif; font-size: 9pt; color: #000; background: #fff; }
    .page { width: 215.9mm; min-height: 279.4mm; margin: 0 auto; padding: 8mm 8mm; }
    @media print {
        body { background: #fff; }
        .page { margin: 0; padding: 8mm; }
        .no-print { display: none !important; }
        @page { size: letter; margin: 0; }
    }

    /* PDS Table Layout */
    table.pds { width: 100%; border-collapse: collapse; font-size: 8.5pt; }
    table.pds td, table.pds th {
        border: 1px solid #000;
        padding: 2px 4px;
        vertical-align: top;
    }
    .cell-label { font-size: 7pt; color: #444; line-height: 1.2; }
    .cell-value { font-size: 9pt; font-weight: bold; min-height: 14px; }
    .section-header td {
        background: #003366;
        color: #fff;
        font-weight: bold;
        font-size: 8pt;
        padding: 3px 6px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .form-title { text-align: center; margin-bottom: 4px; }
    .form-header { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 8px; }
    .form-header img { width: 60px; height: 60px; border: 1px solid #ccc; }
    .flag-bg { background: #ffe4c4; }

    td.label { font-size: 7pt; color: #333; }
    td.answer { font-size: 9pt; min-height: 15px; }

    /* Print button */
    .print-bar { background: #003366; color:#fff; padding: 8px 16px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:100; }
    .print-bar button { background:#fff; color:#003366; border:none; padding:6px 14px; border-radius:4px; font-weight:bold; cursor:pointer; font-size:10pt; }
    .print-bar button:hover { background:#e8f0fe; }

    .photo-box { width: 60px; height: 80px; border: 1px solid #000; float:right; margin-left: 4px; display:flex; align-items:center; justify-content:center; text-align:center; font-size:7pt; line-height:1.3; }
    .photo-box img { width:100%; height:100%; object-fit:cover; }
    hr.light { border: none; border-top: 0.5px solid #999; margin: 2px 0; }
    .yn-box { display:inline-block; width:12px; height:12px; border:1px solid #000; margin-right:2px; text-align:center; vertical-align:middle; font-size:8pt; }
</style>
</head>
<body>

<div class="no-print print-bar">
    <div>
        <strong>📄 Personal Data Sheet</strong> — {{ $employee->full_name }}
        <span style="opacity:.7;margin-left:10px;font-size:9pt;">CS Form No. 212 (Revised 2017)</span>
    </div>
    <div>
        <button onclick="window.print()">🖨️ Print / Save as PDF</button>
        <a href="{{ route('employees.pds', $employee) }}" style="color:#fff;margin-left:12px;font-size:9pt;">← Back to Form</a>
    </div>
</div>

@php
    use Carbon\Carbon;
    $qa = $pds->yes_no_answers ?? [];
    function ynbox($qa, $key, $val) {
        $checked = ($qa[$key]['answer'] ?? 'No') === $val;
        return '<span class="yn-box">' . ($checked ? '✓' : '') . '</span>' . $val;
    }
    $res_addr = implode(' ', array_filter([
        $pds->res_house_no, $pds->res_street, $pds->res_subdivision,
        'Brgy. ' . ($pds->res_barangay ?? ''), $pds->res_city, $pds->res_province, $pds->res_zip
    ]));
    $perm_addr = $pds->perm_same_as_residential ? $res_addr : implode(' ', array_filter([
        $pds->perm_house_no, $pds->perm_street, $pds->perm_subdivision,
        'Brgy. ' . ($pds->perm_barangay ?? ''), $pds->perm_city, $pds->perm_province, $pds->perm_zip
    ]));
    $sp = $pds->spouse ?? [];
    $fa = $pds->father ?? [];
    $mo = $pds->mother ?? [];
@endphp

<div class="page">
{{-- ── PAGE HEADER ─────────────────────────────────────────────────────────── --}}
<table style="width:100%;margin-bottom:4px;">
    <tr>
        <td style="width:14%;border:1px solid #000;text-align:center;padding:4px;">
            <img src="{{ $employee->profile_photo_url }}" style="width:60px;height:80px;object-fit:cover;">
        </td>
        <td style="border:1px solid #000;text-align:center;padding:4px 8px;">
            <div style="font-size:14pt;font-weight:bold;letter-spacing:1px;">PERSONAL DATA SHEET</div>
            <div style="font-size:8pt;margin-top:2px;">CS Form No. 212 (Revised 2017)</div>
            <div style="font-size:7.5pt;color:#333;margin-top:2px;">
                Print legibly. Tick appropriate boxes. Use separate sheet if necessary.
                Indicate N/A if not applicable.
                DO NOT ABBREVIATE except for the following: Brgy./San./Sto./St./Dr./Engr./Sr./Jr./
            </div>
        </td>
        <td style="width:20%;border:1px solid #000;padding:4px;vertical-align:top;">
            <div style="font-size:7pt;">Date accomplished:</div>
            <div style="font-size:9pt;font-weight:bold;margin-top:2px;">{{ now()->format('m/d/Y') }}</div>
            <div style="font-size:7pt;margin-top:4px;">Page No.:</div>
            <div style="font-size:9pt;font-weight:bold;">1 of 3</div>
        </td>
    </tr>
</table>

{{-- ── SECTION I: PERSONAL INFORMATION ────────────────────────────────────── --}}
<table class="pds">
    <tr class="section-header"><td colspan="8">I. Personal Information</td></tr>
    <tr>
        <td colspan="2"><div class="cell-label">1. Surname</div><div class="cell-value">{{ strtoupper($pds->surname ?? '') }}</div></td>
        <td colspan="2"><div class="cell-label">First Name</div><div class="cell-value">{{ strtoupper($pds->first_name_pds ?? '') }}</div></td>
        <td colspan="2"><div class="cell-label">Middle Name</div><div class="cell-value">{{ strtoupper($pds->middle_name ?? '') }}</div></td>
        <td colspan="2"><div class="cell-label">Name Extension (Jr., Sr.)</div><div class="cell-value">{{ $pds->name_extension ?? '' }}</div></td>
    </tr>
    <tr>
        <td colspan="2"><div class="cell-label">2. Date of Birth (mm/dd/yyyy)</div><div class="cell-value">{{ $pds->date_of_birth ? $pds->date_of_birth->format('m/d/Y') : '' }}</div></td>
        <td colspan="3"><div class="cell-label">Place of Birth</div><div class="cell-value">{{ $pds->place_of_birth ?? '' }}</div></td>
        <td><div class="cell-label">3. Sex</div>
            <div class="cell-value">
                <span class="yn-box">{{ $pds->sex==='Male'?'✓':'' }}</span>Male
                &nbsp;&nbsp;<span class="yn-box">{{ $pds->sex==='Female'?'✓':'' }}</span>Female
            </div>
        </td>
        <td colspan="2"><div class="cell-label">4. Civil Status</div><div class="cell-value">{{ $pds->civil_status ?? '' }}{{ $pds->civil_status==='Others' && $pds->civil_status_other ? ' ('.$pds->civil_status_other.')':'' }}</div></td>
    </tr>
    <tr>
        <td><div class="cell-label">5. Height (m)</div><div class="cell-value">{{ $pds->height ?? '' }}</div></td>
        <td><div class="cell-label">6. Weight (kg)</div><div class="cell-value">{{ $pds->weight ?? '' }}</div></td>
        <td><div class="cell-label">7. Blood Type</div><div class="cell-value">{{ $pds->blood_type ?? '' }}</div></td>
        <td><div class="cell-label">8. GSIS ID No.</div><div class="cell-value">{{ $pds->gsis_id_no ?? '' }}</div></td>
        <td><div class="cell-label">9. Pag-IBIG ID No.</div><div class="cell-value">{{ $pds->pagibig_id_no ?? '' }}</div></td>
        <td><div class="cell-label">10. PhilHealth No.</div><div class="cell-value">{{ $pds->philhealth_no ?? '' }}</div></td>
        <td><div class="cell-label">11. SSS No.</div><div class="cell-value">{{ $pds->sss_no ?? '' }}</div></td>
        <td><div class="cell-label">12. TIN No.</div><div class="cell-value">{{ $pds->tin_no ?? '' }}</div></td>
    </tr>
    <tr>
        <td colspan="3"><div class="cell-label">13. Agency Employee No.</div><div class="cell-value">{{ $pds->agency_employee_no ?? '' }}</div></td>
        <td colspan="5"><div class="cell-label">14. Citizenship (If holder of dual citizenship, please indicate the details)</div>
            <div class="cell-value">
                <span class="yn-box">{{ $pds->citizenship==='Filipino'?'✓':'' }}</span>Filipino
                &nbsp;&nbsp;<span class="yn-box">{{ $pds->citizenship==='Dual Citizenship'?'✓':'' }}</span>Dual Citizenship
                @if($pds->citizenship==='Dual Citizenship')
                    &nbsp;
                    <span class="yn-box">{{ $pds->dual_citizenship_type==='by birth'?'✓':'' }}</span>by birth
                    &nbsp;<span class="yn-box">{{ $pds->dual_citizenship_type==='by naturalization'?'✓':'' }}</span>by naturalization
                    &nbsp;Country: <strong>{{ $pds->dual_citizenship_country ?? '' }}</strong>
                @endif
            </div>
        </td>
    </tr>
    <tr>
        <td colspan="4">
            <div class="cell-label">15. Residential Address</div>
            <div class="cell-value" style="min-height:24px;">{{ $res_addr }}</div>
            <table style="width:100%;border:none;font-size:7pt;" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="border:none;padding:0 2px 0 0;width:25%;">House/Block/Lot No.: <strong>{{ $pds->res_house_no }}</strong></td>
                    <td style="border:none;padding:0 2px;width:25%;">Street: <strong>{{ $pds->res_street }}</strong></td>
                    <td style="border:none;padding:0 2px;width:25%;">Subdivision/Village: <strong>{{ $pds->res_subdivision }}</strong></td>
                    <td style="border:none;padding:0;width:25%;">Zip Code: <strong>{{ $pds->res_zip }}</strong></td>
                </tr>
                <tr>
                    <td style="border:none;padding:0 2px 0 0;">Barangay: <strong>{{ $pds->res_barangay }}</strong></td>
                    <td style="border:none;padding:0 2px;">City/Municipality: <strong>{{ $pds->res_city }}</strong></td>
                    <td style="border:none;padding:0 2px;" colspan="2">Province: <strong>{{ $pds->res_province }}</strong></td>
                </tr>
            </table>
        </td>
        <td colspan="4">
            <div class="cell-label">16. Permanent Address</div>
            <div class="cell-value" style="min-height:24px;">{{ $perm_addr }}</div>
            @if(!$pds->perm_same_as_residential)
            <table style="width:100%;border:none;font-size:7pt;" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="border:none;padding:0 2px 0 0;width:25%;">House/Block/Lot No.: <strong>{{ $pds->perm_house_no }}</strong></td>
                    <td style="border:none;padding:0 2px;width:25%;">Street: <strong>{{ $pds->perm_street }}</strong></td>
                    <td style="border:none;padding:0 2px;width:25%;">Subdivision/Village: <strong>{{ $pds->perm_subdivision }}</strong></td>
                    <td style="border:none;padding:0;width:25%;">Zip Code: <strong>{{ $pds->perm_zip }}</strong></td>
                </tr>
                <tr>
                    <td style="border:none;padding:0 2px 0 0;">Barangay: <strong>{{ $pds->perm_barangay }}</strong></td>
                    <td style="border:none;padding:0 2px;">City/Municipality: <strong>{{ $pds->perm_city }}</strong></td>
                    <td style="border:none;padding:0 2px;" colspan="2">Province: <strong>{{ $pds->perm_province }}</strong></td>
                </tr>
            </table>
            @else
                <div style="font-size:7pt;font-style:italic;">Same as Residential Address</div>
            @endif
        </td>
    </tr>
    <tr>
        <td colspan="2"><div class="cell-label">17. Telephone No.</div><div class="cell-value">{{ $pds->telephone_no ?? '' }}</div></td>
        <td colspan="3"><div class="cell-label">18. Mobile No.</div><div class="cell-value">{{ $pds->mobile_no ?? '' }}</div></td>
        <td colspan="3"><div class="cell-label">19. E-mail address (if any)</div><div class="cell-value">{{ $pds->email_pds ?? '' }}</div></td>
    </tr>

    {{-- SECTION II --}}
    <tr class="section-header"><td colspan="8">II. Family Background</td></tr>
    <tr>
        <td colspan="8" style="padding:0;">
            <table style="width:100%;border-collapse:collapse;border:none;">
                <tr>
                    <td style="border:none;border-right:1px solid #000;padding:2px 4px;width:50%;vertical-align:top;">
                        <div class="cell-label">20. Name of Spouse (if married): Surname, First Name, Middle Name, Name Ext.</div>
                        <div class="cell-value">{{ implode(' ', array_filter([$sp['surname']??'', $sp['first_name']??'', $sp['middle_name']??'', $sp['name_ext']??''])) }}</div>
                        <hr class="light">
                        <div class="cell-label">Occupation</div><div class="cell-value">{{ $sp['occupation'] ?? '' }}</div>
                        <hr class="light">
                        <div class="cell-label">Employer/Business Name</div><div class="cell-value">{{ $sp['employer'] ?? '' }}</div>
                        <hr class="light">
                        <div class="cell-label">Business Address</div><div class="cell-value">{{ $sp['business_address'] ?? '' }}</div>
                        <hr class="light">
                        <div class="cell-label">Telephone No.</div><div class="cell-value">{{ $sp['telephone'] ?? '' }}</div>
                    </td>
                    <td style="border:none;padding:2px 4px;width:50%;vertical-align:top;">
                        <div class="cell-label">21. Father's Name (Surname, First Name, Middle Name, Name Ext.)</div>
                        <div class="cell-value">{{ implode(' ', array_filter([$fa['surname']??'', $fa['first_name']??'', $fa['middle_name']??'', $fa['name_ext']??''])) }}</div>
                        <hr class="light">
                        <div class="cell-label">22. Mother's Maiden Name (Surname, First Name, Middle Name)</div>
                        <div class="cell-value">{{ implode(' ', array_filter([$mo['maiden_surname']??'', $mo['first_name']??'', $mo['middle_name']??''])) }}</div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td colspan="8">
            <div class="cell-label">23. Name of Children (Write full name and list all)</div>
            @php $children = $pds->children ?? []; @endphp
            <table style="width:100%;border-collapse:collapse;border:none;" cellpadding="0" cellspacing="0">
                <tr>
                    @foreach(array_chunk(array_pad($children,12,null),6) as $col)
                    <td style="border:none;width:50%;vertical-align:top;">
                        <table style="width:100%; border:none; border-collapse: collapse;" cellpadding="1">
                            <tr><th style="border-bottom:0.5px solid #ccc;font-size:7pt;font-weight:normal;padding:1px 2px;">Name of Child</th><th style="border-bottom:0.5px solid #ccc;font-size:7pt;font-weight:normal;padding:1px 2px;">Date of Birth</th></tr>
                            @foreach($col as $kid)
                            <tr>
                                <td style="border-bottom:0.5px solid #eee;min-height:12px;font-size:8.5pt;padding:1px 2px;">{{ $kid['name'] ?? '' }}</td>
                                <td style="border-bottom:0.5px solid #eee;font-size:8.5pt;padding:1px 2px;">{{ isset($kid['date_of_birth']) && $kid['date_of_birth'] ? Carbon::parse($kid['date_of_birth'])->format('m/d/Y') : '' }}</td>
                            </tr>
                            @endforeach
                        </table>
                    </td>
                    @endforeach
                </tr>
            </table>
        </td>
    </tr>

    {{-- SECTION III --}}
    <tr class="section-header"><td colspan="8">III. Educational Background</td></tr>
    <tr style="background:#f0f0f0;">
        <th colspan="2" style="font-size:7.5pt;text-align:center;">Level</th>
        <th style="font-size:7.5pt;text-align:center;">Name of School</th>
        <th style="font-size:7.5pt;text-align:center;">Degree/Course</th>
        <th style="font-size:7.5pt;text-align:center;">Period Attended From</th>
        <th style="font-size:7.5pt;text-align:center;">Period Attended To</th>
        <th style="font-size:7.5pt;text-align:center;">Highest Grade/Year/Units</th>
        <th style="font-size:7.5pt;text-align:center;">Year Graduated / Scholarship</th>
    </tr>
    @foreach($pds->education ?? [] as $edu)
    <tr>
        <td colspan="2" style="text-align:center;">{{ $edu['level'] ?? '' }}</td>
        <td>{{ $edu['school'] ?? '' }}</td>
        <td>{{ $edu['degree'] ?? '' }}</td>
        <td style="text-align:center;">{{ $edu['period_from'] ?? '' }}</td>
        <td style="text-align:center;">{{ $edu['period_to'] ?? '' }}</td>
        <td style="text-align:center;">{{ $edu['highest_grade'] ?? '' }}</td>
        <td style="font-size:7.5pt;">{{ $edu['year_graduated'] ?? '' }}{{ isset($edu['scholarship']) && $edu['scholarship'] ? ' / '.$edu['scholarship']:'' }}</td>
    </tr>
    @endforeach

    {{-- SECTION IV --}}
    <tr class="section-header"><td colspan="8">IV. Civil Service Eligibility</td></tr>
    <tr style="background:#f0f0f0;">
        <th colspan="3" style="font-size:7.5pt;text-align:center;">Career Service / RA 1080 / Other Eligibility</th>
        <th style="font-size:7.5pt;text-align:center;">Rating</th>
        <th style="font-size:7.5pt;text-align:center;">Date of Exam</th>
        <th style="font-size:7.5pt;text-align:center;">Place of Exam</th>
        <th style="font-size:7.5pt;text-align:center;">License No.</th>
        <th style="font-size:7.5pt;text-align:center;">Date of Validity</th>
    </tr>
    @forelse($pds->eligibility ?? [] as $elig)
    <tr>
        <td colspan="3">{{ $elig['name'] ?? '' }}</td>
        <td style="text-align:center;">{{ $elig['rating'] ?? '' }}</td>
        <td style="text-align:center;">{{ isset($elig['date_exam']) && $elig['date_exam'] ? Carbon::parse($elig['date_exam'])->format('m/d/Y'):'' }}</td>
        <td>{{ $elig['place_exam'] ?? '' }}</td>
        <td>{{ $elig['license_no'] ?? '' }}</td>
        <td style="text-align:center;">{{ isset($elig['date_validity']) && $elig['date_validity'] ? Carbon::parse($elig['date_validity'])->format('m/d/Y'):'' }}</td>
    </tr>
    @empty
    <tr><td colspan="8" style="text-align:center;color:#666;font-style:italic;">N/A</td></tr>
    @endforelse
</table>

<div style="text-align:right;font-size:7pt;margin-top:2px;">SIGNATURE: ___________________________ DATE: _________________ PAGE 1 OF 3</div>

{{-- ══ PAGE BREAK ═══════════════════════════════════════════════════════════ --}}
<div style="page-break-before:always;"></div>

{{-- ── PAGE 2: SECTIONS V, VI, VII ─────────────────────────────────────────── --}}
<table class="pds" style="margin-top:8px;">
    <tr class="section-header"><td colspan="8">V. Work Experience (Start from your recent work)</td></tr>
    <tr style="background:#f0f0f0;">
        <th style="font-size:7.5pt;text-align:center;width:8%;">From</th>
        <th style="font-size:7.5pt;text-align:center;width:8%;">To</th>
        <th style="font-size:7.5pt;text-align:center;width:22%;">Position Title</th>
        <th style="font-size:7.5pt;text-align:center;width:25%;">Department/Agency/Company</th>
        <th style="font-size:7.5pt;text-align:center;width:10%;">Monthly Salary</th>
        <th style="font-size:7.5pt;text-align:center;width:8%;">Salary Grade / Step</th>
        <th style="font-size:7.5pt;text-align:center;width:10%;">Status</th>
        <th style="font-size:7.5pt;text-align:center;width:9%;">Govt. Service</th>
    </tr>
    @forelse($pds->work_experience ?? [] as $w)
    <tr>
        <td style="text-align:center;">{{ isset($w['date_from']) && $w['date_from'] ? Carbon::parse($w['date_from'])->format('m/d/Y'):'' }}</td>
        <td style="text-align:center;">{{ isset($w['date_to']) && $w['date_to'] ? Carbon::parse($w['date_to'])->format('m/d/Y'):'Present' }}</td>
        <td>{{ $w['position_title'] ?? '' }}</td>
        <td>{{ $w['company'] ?? '' }}</td>
        <td style="text-align:right;">{{ $w['monthly_salary'] ?? '' }}</td>
        <td style="text-align:center;">{{ $w['salary_grade_step'] ?? '' }}</td>
        <td style="text-align:center;">{{ $w['status'] ?? '' }}</td>
        <td style="text-align:center;">{{ $w['govt_service'] ?? '' }}</td>
    </tr>
    @empty
    <tr><td colspan="8" style="text-align:center;color:#666;font-style:italic;">N/A</td></tr>
    @endforelse

    <tr class="section-header"><td colspan="8">VI. Voluntary Work or Involvement in Civic/Non-Government/People/Voluntary Organization(s)</td></tr>
    <tr style="background:#f0f0f0;">
        <th colspan="2" style="font-size:7.5pt;">Name & Address of Organization</th>
        <th style="font-size:7.5pt;text-align:center;width:8%;">From</th>
        <th style="font-size:7.5pt;text-align:center;width:8%;">To</th>
        <th style="font-size:7.5pt;text-align:center;width:8%;">No. of Hours</th>
        <th colspan="3" style="font-size:7.5pt;">Position/Nature of Work</th>
    </tr>
    @forelse($pds->voluntary_work ?? [] as $v)
    <tr>
        <td colspan="2">{{ $v['org_name'] ?? '' }}</td>
        <td style="text-align:center;">{{ isset($v['date_from']) && $v['date_from'] ? Carbon::parse($v['date_from'])->format('m/d/Y'):'' }}</td>
        <td style="text-align:center;">{{ isset($v['date_to']) && $v['date_to'] ? Carbon::parse($v['date_to'])->format('m/d/Y'):'' }}</td>
        <td style="text-align:center;">{{ $v['hours'] ?? '' }}</td>
        <td colspan="3">{{ $v['position_nature'] ?? '' }}</td>
    </tr>
    @empty
    <tr><td colspan="8" style="text-align:center;color:#666;font-style:italic;">N/A</td></tr>
    @endforelse

    <tr class="section-header"><td colspan="8">VII. Learning and Development (L&D) Interventions/Training Programs Attended</td></tr>
    <tr style="background:#f0f0f0;">
        <th colspan="3" style="font-size:7.5pt;">Title of L&D Interventions/Training Programs</th>
        <th style="font-size:7.5pt;text-align:center;width:8%;">From</th>
        <th style="font-size:7.5pt;text-align:center;width:8%;">To</th>
        <th style="font-size:7.5pt;text-align:center;width:7%;">No. of Hours</th>
        <th style="font-size:7.5pt;text-align:center;width:10%;">Type of LD</th>
        <th style="font-size:7.5pt;">Conducted/Sponsored by</th>
    </tr>
    @forelse($pds->learning_development ?? [] as $ld)
    <tr>
        <td colspan="3">{{ $ld['title'] ?? '' }}</td>
        <td style="text-align:center;">{{ isset($ld['date_from']) && $ld['date_from'] ? Carbon::parse($ld['date_from'])->format('m/d/Y'):'' }}</td>
        <td style="text-align:center;">{{ isset($ld['date_to']) && $ld['date_to'] ? Carbon::parse($ld['date_to'])->format('m/d/Y'):'' }}</td>
        <td style="text-align:center;">{{ $ld['hours'] ?? '' }}</td>
        <td style="text-align:center;">{{ $ld['type'] ?? '' }}</td>
        <td>{{ $ld['conducted_by'] ?? '' }}</td>
    </tr>
    @empty
    <tr><td colspan="8" style="text-align:center;color:#666;font-style:italic;">N/A</td></tr>
    @endforelse
</table>

<div style="text-align:right;font-size:7pt;margin-top:2px;">SIGNATURE: ___________________________ DATE: _________________ PAGE 2 OF 3</div>

{{-- ══ PAGE BREAK ═══════════════════════════════════════════════════════════ --}}
<div style="page-break-before:always;"></div>

{{-- ── PAGE 3: SECTIONS VIII + QUESTIONS + REFERENCES ─────────────────────── --}}
<table class="pds" style="margin-top:8px;">
    <tr class="section-header"><td colspan="2">VIII. Other Information</td></tr>
    <tr style="background:#f0f0f0;">
        <th style="width:33%;text-align:center;font-size:7.5pt;">34. Special Skills and Hobbies</th>
        <th style="width:33%;text-align:center;font-size:7.5pt;">35. Non-Academic Distinctions/Recognition</th>
        <th style="width:34%;text-align:center;font-size:7.5pt;">36. Membership in Association(s)/Organization(s)</th>
    </tr>
    <tr>
        @foreach([['special_skills','Special skills…'],['distinctions','Distinctions…'],['associations','Associations…']] as [$field,$ph])
        <td style="vertical-align:top;padding:3px 5px;font-size:8.5pt;">
            @foreach($pds->$field ?? [] as $item)
            <div>{{ $item }}</div>
            @endforeach
            @if(empty($pds->$field))
            <span style="color:#999;font-style:italic;">N/A</span>
            @endif
        </td>
        @endforeach
    </tr>
</table>

<table class="pds" style="margin-top:6px;">
    <tr class="section-header"><td colspan="5">Questions (34–40)</td></tr>
    @php
    $questionsList = [
        '34'  => [false,'Are you related within the third degree of consanguinity or of affinity to the appointing or recommending authority, or to the chief of bureau or office or to the person who has immediate supervision over you in the Office, Bureau or Department where you will be appointed?'],
        '35a' => [false,'Have you ever been found guilty of any administrative offense?'],
        '35b' => [false,'Have you been criminally charged before any court?'],
        '36'  => [false,'Have you ever been convicted of any crime or violation of any law, decree, ordinance or regulation by any court or tribunal?'],
        '37'  => [false,'Have you ever been separated from the service in any of the following modes: resignation, retirement, dropped from the rolls, dismissal, termination, end of term, finished contract or phased out (abolition) in the public or private sector?'],
        '38a' => [false,'Have you ever been a candidate in a national or local election held within the last year (except Barangay election)?'],
        '38b' => [false,'Have you resigned from the government service during the three (3)-month period before the last election to promote/actively campaign for a national or local candidate?'],
        '39'  => [false,'Have you acquired the status of an immigrant or permanent resident of another country?'],
        '40a' => [false,'Pursuant to RA 8371 (Indigenous People\'s Act): Are you a member of any indigenous group?'],
        '40b' => [false,'Pursuant to RA 7277 (Magna Carta for Disabled Persons): Are you a person with disability?'],
        '40c' => [false,'Pursuant to RA 8972 (Solo Parents\' Welfare Act): Are you a solo parent?'],
    ];
    @endphp
    <tr style="background:#f0f0f0;">
        <th style="width:4%;font-size:7.5pt;text-align:center;">#</th>
        <th style="font-size:7.5pt;">Question</th>
        <th style="width:5%;font-size:7.5pt;text-align:center;">Yes</th>
        <th style="width:5%;font-size:7.5pt;text-align:center;">No</th>
        <th style="width:30%;font-size:7.5pt;">If YES, give details</th>
    </tr>
    @foreach($questionsList as $k=>[$_,$qtxt])
    <tr>
        <td style="text-align:center;font-weight:bold;">{{ $k }}</td>
        <td style="font-size:8pt;">{{ $qtxt }}</td>
        <td style="text-align:center;"><span class="yn-box">{{ ($qa[$k]['answer']??'No')==='Yes'?'✓':'' }}</span></td>
        <td style="text-align:center;"><span class="yn-box">{{ ($qa[$k]['answer']??'No')==='No'?'✓':'' }}</span></td>
        <td style="font-size:8pt;">{{ $qa[$k]['details'] ?? '' }}</td>
    </tr>
    @endforeach
</table>

<table class="pds" style="margin-top:6px;">
    <tr class="section-header"><td colspan="5">References (Do not include your relatives. Limit to three (3))</td></tr>
    <tr style="background:#f0f0f0;">
        <th colspan="2" style="font-size:7.5pt;text-align:center;">Name (Surname, First Name, M.I.)</th>
        <th colspan="2" style="font-size:7.5pt;">Address</th>
        <th style="font-size:7.5pt;width:15%;">Tel. No.</th>
    </tr>
    @for($i=0;$i<3;$i++)
    @php $ref = ($pds->references ?? [])[$i] ?? []; @endphp
    <tr>
        <td colspan="2">{{ implode(', ', array_filter([$ref['surname']??'', $ref['first_name']??'', $ref['middle_name']??''])) }}</td>
        <td colspan="2">{{ $ref['address'] ?? '' }}</td>
        <td>{{ $ref['telephone'] ?? '' }}</td>
    </tr>
    @endfor
</table>

{{-- DECLARATION & SIGNATURE BLOCK --}}
<table class="pds" style="margin-top:8px;">
    <tr>
        <td colspan="3" style="font-size:7.5pt;padding:6px;line-height:1.7;">
            <em>I declare under oath that I have personally accomplished this Personal Data Sheet which is a true, correct and complete statement pursuant to the provisions of pertinent laws, rules and regulations of the Republic of the Philippines. I authorize the agency to verify/validate the contents stated herein. I agree that any misrepresentation made in this document and its attachments shall cause the filing of administrative/criminal case/s against me.</em>
        </td>
    </tr>
    <tr>
        <td style="width:50%;padding:20px 8px 4px;vertical-align:bottom;">
            <div style="border-top:1px solid #000;margin-top:30px;padding-top:3px;text-align:center;font-size:8pt;">
                Signature / Government-Issued ID / ID No.</div>
        </td>
        <td style="width:20%;padding:20px 8px 4px;vertical-align:bottom;">
            <div style="border-top:1px solid #000;margin-top:30px;padding-top:3px;text-align:center;font-size:8pt;">Date Signed</div>
        </td>
        <td style="width:30%;padding:4px 8px;vertical-align:top;font-size:8pt;">
            <strong>{{ strtoupper($pds->surname ?? $employee->last_name) }}, {{ strtoupper($pds->first_name_pds ?? $employee->first_name) }}</strong><br>
            <span style="font-size:7pt;">{{ $employee->employee_id }} — {{ $employee->position->title ?? '' }}</span><br>
            <span style="font-size:7pt;">Printed Name, Employee No., Position</span>
        </td>
    </tr>
</table>

<div style="margin-top:6px;font-size:7pt;color:#666;text-align:center;">
    CS Form No. 212 (Revised 2017) &mdash; Generated by i360-HCM on {{ now()->format('F d, Y \a\t h:i A') }}
</div>

</div>{{-- .page --}}
</body>
</html>
