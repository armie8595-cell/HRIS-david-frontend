{{-- File: resources/views/portal/applications/create.blade.php --}}
@extends('layouts.portal')

@section('title', 'Apply — ' . $job->title)

@push('styles')
<style>
.section-title {
    font-family: 'Sora', sans-serif;
    font-size: .95rem; font-weight: 700; color: #1a2340;
    padding-bottom: .5rem; margin-bottom: 1.2rem;
    border-bottom: 2px solid #edf2ff;
}
.form-label { font-size: .82rem; font-weight: 600; color: #374151; margin-bottom: .3rem; }
.form-control, .form-select { border-radius: 8px; font-size: .88rem; border-color: #d1d9e6; }
.form-control:focus, .form-select:focus { border-color: #3b5bdb; box-shadow: 0 0 0 3px rgba(59,91,219,.12); }
.tab-btn {
    padding: .5rem 1.2rem; border-radius: 8px; border: 2px solid #e3e8f0;
    background: #fff; font-size: .85rem; font-weight: 600; color: #718096; cursor: pointer;
}
.tab-btn.active { border-color: #3b5bdb; background: #edf2ff; color: #3b5bdb; }
.form-tab { display: none; }
.form-tab.active { display: block; }
</style>
@endpush

@section('content')
<div style="margin-bottom:1rem;">
    <a href="{{ route('portal.jobs.show', $job->id) }}" style="color:#3b5bdb;font-size:.88rem;">
        <i class="fas fa-arrow-left me-1"></i> Back to {{ $job->title }}
    </a>
</div>

<div class="portal-page-header">
    <h1>Apply — {{ $job->title }}</h1>
    <p>{{ $job->department?->name }} · {{ ucfirst(str_replace('-',' ',$job->employment_type)) }}</p>
</div>

<form action="{{ route('portal.applications.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="hidden" name="job_posting_id" value="{{ $job->id }}">

    {{-- Tab Nav --}}
    <div style="display:flex;gap:.5rem;margin-bottom:1.5rem;flex-wrap:wrap;" id="tabNav">
        <button type="button" class="tab-btn active" data-tab="personal">
            <i class="fas fa-user me-1"></i> Personal Info
        </button>
        <button type="button" class="tab-btn" data-tab="education">
            <i class="fas fa-graduation-cap me-1"></i> Education & Experience
        </button>
        <button type="button" class="tab-btn" data-tab="documents">
            <i class="fas fa-file-arrow-up me-1"></i> Documents
        </button>
    </div>

    {{-- TAB 1: Personal --}}
    <div class="form-tab portal-card active" id="tab-personal">
        <div class="section-title"><i class="fas fa-user me-2"></i>Personal Information</div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div>
                <label class="form-label">First Name <span class="text-danger">*</span></label>
                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                    value="{{ old('first_name', $pds?->first_name_pds ?? auth('applicant')->user()->first_name) }}" required>
                @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                    value="{{ old('last_name', $pds?->surname ?? auth('applicant')->user()->last_name) }}" required>
                @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1rem;">
            <div>
                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email', auth('applicant')->user()->email) }}" required>
            </div>
            <div>
                <label class="form-label">Mobile Number</label>
                <input type="text" name="phone" class="form-control"
                    value="{{ old('phone', $pds?->mobile_no ?? auth('applicant')->user()->phone) }}" placeholder="09XX XXX XXXX">
            </div>
        </div>

        <div style="margin-top:1rem;">
            <label class="form-label">Current Address</label>
            <textarea name="address" class="form-control" rows="2" placeholder="House No., Street, Barangay, City, Province">{{ old('address') }}</textarea>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin-top:1rem;">
            <div>
                <label class="form-label">Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control"
                    value="{{ old('date_of_birth', $pds?->date_of_birth?->format('Y-m-d')) }}">
            </div>
            <div>
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                    <option value="">— Select —</option>
                    <option value="male"   {{ old('gender', $pds?->sex) === 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $pds?->sex) === 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other"  {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div>
                <label class="form-label">Civil Status</label>
                <select name="civil_status" class="form-select">
                    <option value="">— Select —</option>
                    <option value="single"    {{ old('civil_status', $pds?->civil_status) === 'single' ? 'selected' : '' }}>Single</option>
                    <option value="married"   {{ old('civil_status', $pds?->civil_status) === 'married' ? 'selected' : '' }}>Married</option>
                    <option value="widowed"   {{ old('civil_status', $pds?->civil_status) === 'widowed' ? 'selected' : '' }}>Widowed</option>
                    <option value="separated" {{ old('civil_status', $pds?->civil_status) === 'separated' ? 'selected' : '' }}>Separated</option>
                </select>
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;margin-top:1.5rem;">
            <button type="button" class="btn btn-primary" onclick="switchTab('education')" style="border-radius:8px;">
                Next: Education & Experience <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </div>
    </div>

    {{-- TAB 2: Education & Experience --}}
    <div class="form-tab portal-card" id="tab-education">
        <div class="section-title"><i class="fas fa-graduation-cap me-2"></i>Education & Work Experience</div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
            <div>
                <label class="form-label">Highest Educational Attainment</label>
                <select name="highest_education" class="form-select">
                    <option value="">— Select —</option>
                    @foreach(['Elementary', 'High School', 'Senior High School', 'Vocational / Technical', 'College (Bachelor\'s Degree)', 'Post-Graduate (Master\'s Degree)', 'Post-Graduate (Doctorate)'] as $edu)
                    <option value="{{ $edu }}" {{ old('highest_education') === $edu ? 'selected' : '' }}>{{ $edu }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Years of Work Experience</label>
                <input type="number" name="years_of_experience" class="form-control"
                    value="{{ old('years_of_experience', 0) }}" min="0" placeholder="0">
            </div>
        </div>

        <div style="background:#edf2ff;border-radius:10px;padding:1rem;margin-top:1.5rem;font-size:.85rem;color:#3730a3;">
            <i class="fas fa-circle-info me-2"></i>
            You can fill in the detailed PDS (Personal Data Sheet) separately which includes full education background, work history, and more.
            <a href="{{ route('portal.pds.show') }}" style="color:#3b5bdb;font-weight:600;">Go to PDS →</a>
        </div>

        <div style="display:flex;justify-content:space-between;margin-top:1.5rem;">
            <button type="button" class="btn btn-outline-secondary" onclick="switchTab('personal')" style="border-radius:8px;">
                <i class="fas fa-arrow-left me-2"></i> Back
            </button>
            <button type="button" class="btn btn-primary" onclick="switchTab('documents')" style="border-radius:8px;">
                Next: Documents <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </div>
    </div>

    {{-- TAB 3: Documents --}}
    <div class="form-tab portal-card" id="tab-documents">
        <div class="section-title"><i class="fas fa-file-arrow-up me-2"></i>Upload Documents</div>

        <div style="margin-bottom:1.5rem;">
            <label class="form-label">Resume / CV <span class="text-danger">*</span></label>
            <input type="file" name="resume" class="form-control @error('resume') is-invalid @enderror"
                accept=".pdf,.doc,.docx" required>
            <div style="font-size:.78rem;color:#718096;margin-top:.3rem;">
                Accepted: PDF, DOC, DOCX · Max: 5MB
            </div>
            @error('resume')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div style="margin-bottom:1.5rem;">
            <label class="form-label">Cover Letter <span style="color:#aaa;font-weight:400;">(optional)</span></label>
            <input type="file" name="cover_letter" class="form-control" accept=".pdf,.doc,.docx">
            <div style="font-size:.78rem;color:#718096;margin-top:.3rem;">
                Accepted: PDF, DOC, DOCX · Max: 5MB
            </div>
        </div>

        <div style="background:#f0fdf4;border-radius:10px;padding:1rem;font-size:.85rem;color:#166534;margin-bottom:1.5rem;">
            <i class="fas fa-circle-check me-2"></i>
            By submitting, you confirm that all information provided is true and accurate.
        </div>

        <div style="display:flex;justify-content:space-between;">
            <button type="button" class="btn btn-outline-secondary" onclick="switchTab('education')" style="border-radius:8px;">
                <i class="fas fa-arrow-left me-2"></i> Back
            </button>
            <button type="submit" class="btn btn-primary px-4" style="border-radius:8px;font-weight:600;">
                <i class="fas fa-paper-plane me-2"></i> Submit Application
            </button>
        </div>
    </div>

</form>
@endsection

@push('scripts')
<script>
function switchTab(name) {
    document.querySelectorAll('.form-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    document.querySelector('[data-tab="' + name + '"]').classList.add('active');
}
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => switchTab(btn.dataset.tab));
});
</script>
@endpush
