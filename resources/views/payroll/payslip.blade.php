{{-- resources/views/payroll/payslip.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip – {{ $record->employee->full_name }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',Arial,sans-serif; font-size:13px; color:#1a1a1a; padding:24px; }
        .header { display:flex; justify-content:space-between; align-items:center; border-bottom:3px solid #1565C0; padding-bottom:12px; margin-bottom:16px; }
        .org-name { font-size:18px; font-weight:700; color:#0D1B2A; }
        .payslip-title { font-size:14px; color:#1565C0; font-weight:600; }
        .info-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px 24px; margin-bottom:16px; }
        .info-row { display:flex; justify-content:space-between; border-bottom:1px solid #eee; padding:3px 0; }
        .label { color:#666; }
        .section-title { background:#f0f4fa; font-weight:700; padding:6px 8px; margin:10px 0 4px; border-left:3px solid #1565C0; }
        .line { display:flex; justify-content:space-between; padding:4px 8px; }
        .line.total { font-weight:700; border-top:2px solid #1565C0; background:#e8f0fe; }
        .net-pay { font-size:20px; font-weight:800; color:#1565C0; text-align:right; padding:10px 8px; border-top:3px solid #0D1B2A; }
        @media print { body{padding:0;} }
    </style>
</head>
<body>
<div class="header">
    <div>
        <div class="org-name">i360 HCM System</div>
        <div style="color:#666;font-size:11px;">Human Capital Management</div>
    </div>
    <div style="text-align:right">
        <div class="payslip-title">PAYSLIP</div>
        <div>{{ $record->period->name }}</div>
        <div style="color:#666;font-size:11px;">{{ $record->period->pay_date?->format('F d, Y') }}</div>
    </div>
</div>

<div class="info-grid">
    <div>
        <div class="info-row"><span class="label">Employee Name</span><strong>{{ $record->employee->full_name }}</strong></div>
        <div class="info-row"><span class="label">Employee No.</span><span>{{ $record->employee->employee_number }}</span></div>
        <div class="info-row"><span class="label">Department</span><span>{{ $record->employee->department->name ?? '—' }}</span></div>
    </div>
    <div>
        <div class="info-row"><span class="label">Position</span><span>{{ $record->employee->position->title ?? '—' }}</span></div>
        <div class="info-row"><span class="label">Period</span><span>{{ $record->period->start_date->format('M d') }} – {{ $record->period->end_date->format('M d, Y') }}</span></div>
        <div class="info-row"><span class="label">Pay Date</span><span>{{ $record->period->pay_date?->format('M d, Y') }}</span></div>
    </div>
</div>

<div class="section-title">Earnings</div>
<div class="line"><span>Basic Pay</span><span>₱ {{ number_format($record->basic_pay, 2) }}</span></div>
@if($record->allowances > 0)<div class="line"><span>Allowances</span><span>₱ {{ number_format($record->allowances, 2) }}</span></div>@endif
@if($record->overtime_pay > 0)<div class="line"><span>Overtime Pay</span><span>₱ {{ number_format($record->overtime_pay, 2) }}</span></div>@endif
<div class="line total"><span>Gross Pay</span><span>₱ {{ number_format($record->gross_pay, 2) }}</span></div>

<div class="section-title">Deductions</div>
<div class="line"><span>SSS Contribution</span><span>₱ {{ number_format($record->sss_contribution ?? 0, 2) }}</span></div>
<div class="line"><span>PhilHealth Contribution</span><span>₱ {{ number_format($record->philhealth_contribution ?? 0, 2) }}</span></div>
<div class="line"><span>Pag-IBIG Contribution</span><span>₱ {{ number_format($record->pagibig_contribution ?? 0, 2) }}</span></div>
<div class="line"><span>Withholding Tax</span><span>₱ {{ number_format($record->withholding_tax ?? 0, 2) }}</span></div>
<div class="line total"><span>Total Deductions</span><span>₱ {{ number_format($record->total_deductions, 2) }}</span></div>

<div class="net-pay">NET PAY &nbsp; ₱ {{ number_format($record->net_pay, 2) }}</div>

<div style="margin-top:24px;display:flex;justify-content:space-between;font-size:11px;color:#999;">
    <span>Generated: {{ now()->format('M d, Y h:i A') }}</span>
    <span>This payslip is system-generated and does not require a signature.</span>
</div>
</body>
</html>
