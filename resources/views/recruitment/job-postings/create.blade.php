@extends('layouts.app')

@section('title', 'Post New Job')

@section('content')
<div class="hcm-page-header">
    <div>
        <h1 class="hcm-page-title">Post New Job</h1>
        <p class="hcm-page-subtitle">Create a new job opening</p>
    </div>
    <a href="{{ route('recruitment.job-postings.index') }}" class="btn btn-hcm-outline">
        <i class="fas fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<form method="POST" action="{{ route('recruitment.job-postings.store') }}">
    @csrf
    <div class="row g-4">
        {{-- ── Left Column ───────────────────────────────────────────────── --}}
        <div class="col-lg-8">
            <div class="hcm-card p-4">
                <h5 class="mb-4 fw-bold">Position Details</h5>
                <div class="row g-3">

                    {{-- Step 1: Department --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <span class="badge bg-warning text-dark me-1">1</span>
                            Department <span class="text-danger">*</span>
                        </label>
                        <select name="department_id" id="department_id"
                                class="form-select hcm-input @error('department_id') is-invalid @enderror">
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Step 2: Position (filtered by dept) --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            <span class="badge bg-warning text-dark me-1">2</span>
                            Position <span class="text-danger">*</span>
                        </label>
                        <select name="position_id" id="position_id"
                                class="form-select hcm-input @error('position_id') is-invalid @enderror">
                            <option value="">Select Department first</option>
                            @foreach($positions as $pos)
                                <option value="{{ $pos->id }}" {{ old('position_id') == $pos->id ? 'selected' : '' }}>
                                    {{ $pos->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Step 3: Job Title (auto-filled, editable) --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            <span class="badge bg-warning text-dark me-1">3</span>
                            Job Title <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="title" id="job_title"
                               class="form-control hcm-input @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               >
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Employment Type + Level + Slots --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Employment Type <span class="text-danger">*</span></label>
                        <select name="employment_type" id="employment_type"
                                class="form-select hcm-input @error('employment_type') is-invalid @enderror">
                            <option value="">Select Type</option>
                            <option value="full-time"     {{ old('employment_type') === 'full-time'     ? 'selected' : '' }}>Full-Time</option>
                            <option value="part-time"     {{ old('employment_type') === 'part-time'     ? 'selected' : '' }}>Part-Time</option>
                            <option value="contractual"   {{ old('employment_type') === 'contractual'   ? 'selected' : '' }}>Contractual</option>
                            <option value="project-based" {{ old('employment_type') === 'project-based' ? 'selected' : '' }}>Project-Based</option>
                        </select>
                        @error('employment_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Level <span class="text-danger">*</span></label>
                        <select name="level" id="level"
                                class="form-select hcm-input @error('level') is-invalid @enderror">
                            <option value="">Select Level</option>
                            @foreach(['entry','mid','senior','lead','manager','managerial','executive'] as $lvl)
                                <option value="{{ $lvl }}" {{ old('level') === $lvl ? 'selected' : '' }}>{{ ucfirst($lvl) }}</option>
                            @endforeach
                        </select>
                        @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">No. of Slots <span class="text-danger">*</span></label>
                        <input type="number" name="slots"
                               class="form-control hcm-input @error('slots') is-invalid @enderror"
                               value="{{ old('slots', 1) }}" min="1">
                        @error('slots')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Job Description --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Job Description <span class="text-danger">*</span>
                        </label>
                        <textarea name="description" id="description" rows="7"
                                  class="form-control hcm-input @error('description') is-invalid @enderror"
                                  placeholder=>{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Requirements --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold">
                            Requirements <span class="text-danger">*</span>
                        </label>
                        <textarea name="requirements" id="requirements" rows="6"
                                  class="form-control hcm-input @error('requirements') is-invalid @enderror"
                                  placeholder=>{{ old('requirements') }}</textarea>
                        @error('requirements')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- ── Right Column ──────────────────────────────────────────────── --}}
        <div class="col-lg-4">
            <div class="hcm-card p-4 mb-4">
                <h5 class="mb-4 fw-bold">Posting Settings</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Application Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="deadline"
                               class="form-control hcm-input @error('deadline') is-invalid @enderror"
                               value="{{ old('deadline') }}" min="{{ date('Y-m-d') }}">
                        @error('deadline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select hcm-input @error('status') is-invalid @enderror">
                            <option value="draft"   {{ old('status', 'draft') === 'draft'   ? 'selected' : '' }}>Draft</option>
                            <option value="open"    {{ old('status') === 'open'    ? 'selected' : '' }}>Open</option>
                            <option value="on-hold" {{ old('status') === 'on-hold' ? 'selected' : '' }}>On Hold</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="hcm-card p-4 mb-4">
                <h5 class="mb-3 fw-bold">Salary Range</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">Minimum (PHP)</label>
                        <input type="number" name="salary_min"
                               class="form-control hcm-input @error('salary_min') is-invalid @enderror"
                               value="{{ old('salary_min') }}" placeholder="e.g. 25000" min="0">
                        @error('salary_min')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Maximum (PHP)</label>
                        <input type="number" name="salary_max"
                               class="form-control hcm-input @error('salary_max') is-invalid @enderror"
                               value="{{ old('salary_max') }}" placeholder="e.g. 45000" min="0">
                        @error('salary_max')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-hcm-primary">
                    <i class="fas fa-paper-plane me-1"></i> Create Job Posting
                </button>
                <a href="{{ route('recruitment.job-postings.index') }}" class="btn btn-hcm-outline">Cancel</a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
(function () {
    const deptSelect    = document.getElementById('department_id');
    const posSelect     = document.getElementById('position_id');
    const titleInput    = document.getElementById('job_title');
    const levelSelect   = document.getElementById('level');
    const empTypeSelect = document.getElementById('employment_type');
    const descTA        = document.getElementById('description');
    const reqTA         = document.getElementById('requirements');

    let baseDescription  = '';
    let baseRequirements = '';

    const LEVEL_LABELS = {
        entry: 'Entry-Level', mid: 'Mid-Level', senior: 'Senior',
        lead: 'Lead', manager: 'Manager', managerial: 'Managerial', executive: 'Executive'
    };
    const TYPE_LABELS = {
        'full-time': 'Full-Time', 'part-time': 'Part-Time',
        'contractual': 'Contractual', 'project-based': 'Project-Based'
    };

    function flashField(el) {
        el.style.transition  = 'background 0.4s ease';
        el.style.background  = '#fffbe6';
        setTimeout(() => { el.style.background = ''; }, 1400);
    }

    function buildDescription() {
        if (!baseDescription) return;
        const level   = levelSelect.value   ? (LEVEL_LABELS[levelSelect.value]   || levelSelect.value)   : null;
        const empType = empTypeSelect.value ? (TYPE_LABELS[empTypeSelect.value]  || empTypeSelect.value) : null;
        const title   = titleInput.value?.trim() || posSelect.options[posSelect.selectedIndex]?.text?.trim() || '';

        let lines = baseDescription.split('\n');
        const intro = `We are looking for a ${[level, title, empType ? '(' + empType + ')' : null].filter(Boolean).join(' ')}.`;

        if (lines[0] && lines[0].startsWith('We are looking for')) {
            lines[0] = intro;
        } else {
            lines.unshift(intro);
        }
        descTA.value = lines.join('\n');
        flashField(descTA);
    }

    // ── Department change → fetch & populate positions ──────────────────────
    deptSelect.addEventListener('change', function () {
        const deptId = this.value;
        // Reset dependent fields
        posSelect.innerHTML   = '<option value="">Loading positions…</option>';
        posSelect.disabled    = true;
        titleInput.value      = '';
        levelSelect.value     = '';
        descTA.value          = '';
        reqTA.value           = '';
        baseDescription       = '';
        baseRequirements      = '';

        if (!deptId) {
            posSelect.innerHTML = '<option value="">— Select Department first —</option>';
            posSelect.disabled  = false;
            return;
        }

        fetch(`{{ route('recruitment.positions-by-dept') }}?department_id=${deptId}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            posSelect.disabled = false;
            posSelect.innerHTML = data.length
                ? '<option value="">— Select Position —</option>'
                : '<option value="">No positions found — add one first</option>';
            data.forEach(pos => {
                const opt = document.createElement('option');
                opt.value               = pos.id;
                opt.text                = pos.title;
                opt.dataset.level       = pos.level        || '';
                opt.dataset.description = pos.description  || '';
                opt.dataset.requirements= pos.requirements || '';
                posSelect.appendChild(opt);
            });
        })
        .catch(() => {
            posSelect.innerHTML = '<option value="">Error loading positions</option>';
            posSelect.disabled  = false;
        });
    });

    // ── Position change → auto-fill title, level, description, requirements ─
    posSelect.addEventListener('change', function () {
        if (!this.value) return;
        const sel = this.options[this.selectedIndex];

        // Title
        if (sel.text) {
            titleInput.value = sel.text;
            flashField(titleInput);
        }

        // Level
        if (sel.dataset.level) {
            levelSelect.value = sel.dataset.level;
            flashField(levelSelect);
        }

        // Store base templates
        baseDescription  = sel.dataset.description  || '';
        baseRequirements = sel.dataset.requirements  || '';

        // Build description with intro line
        buildDescription();

        // Requirements
        if (baseRequirements) {
            reqTA.value = baseRequirements;
            flashField(reqTA);
        }
    });

    // ── Level / Employment Type change → refresh description intro ──────────
    levelSelect.addEventListener('change',   buildDescription);
    empTypeSelect.addEventListener('change', buildDescription);
})();
</script>
@endpush
@endsection
