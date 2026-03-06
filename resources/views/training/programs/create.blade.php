{{-- resources/views/training/programs/create.blade.php --}}
@extends('layouts.app')
@section('title', 'New Training Program')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('training.programs.index') }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>Training Programs</a>
        <h1 class="page-title">New Training Program</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-9">
        <div class="hcm-card">
            <form action="{{ route('training.programs.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Program Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select hcm-input">
                            <option value="internal">Internal</option>
                            <option value="external">External</option>
                            <option value="online">Online</option>
                            <option value="mandatory">Mandatory</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control hcm-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control hcm-input">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Venue / Platform</label>
                        <input type="text" name="venue" class="form-control hcm-input" placeholder="e.g. Training Room A or Zoom">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Max Participants</label>
                        <input type="number" name="max_participants" class="form-control hcm-input">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description / Objectives</label>
                        <textarea name="description" class="form-control hcm-input" rows="3"></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Training Provider / Facilitator</label>
                        <input type="text" name="provider" class="form-control hcm-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Budget</label>
                        <input type="number" step="0.01" name="budget" class="form-control hcm-input">
                    </div>
                </div>
                <hr class="my-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="hcm-btn hcm-btn-primary">Save Program</button>
                    <a href="{{ route('training.programs.index') }}" class="hcm-btn hcm-btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
