{{-- resources/views/payroll/periods/create.blade.php --}}
@extends('layouts.app')
@section('title', 'New Payroll Period')

@section('content')
<div class="page-header">
    <div class="page-header-left">
        <a href="{{ route('payroll.periods.index') }}" class="back-link"><i class="fas fa-arrow-left me-1"></i>Payroll Periods</a>
        <h1 class="page-title">New Payroll Period</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="hcm-card">
            <form action="{{ route('payroll.periods.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Period Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control hcm-input" required placeholder="e.g. January 2025 – 1st Half">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select hcm-input">
                            <option value="semi-monthly">Semi-Monthly</option>
                            <option value="monthly">Monthly</option>
                            <option value="special">Special</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">End Date <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" class="form-control hcm-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pay Date</label>
                        <input type="date" name="pay_date" class="form-control hcm-input">
                    </div>
                </div>
                <hr class="my-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="hcm-btn hcm-btn-primary">Create Period</button>
                    <a href="{{ route('payroll.periods.index') }}" class="hcm-btn hcm-btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
