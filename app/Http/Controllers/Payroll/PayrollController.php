<?php
namespace App\Http\Controllers\Payroll;

use App\Http\Controllers\Controller;
use App\Models\Payroll\PayrollPeriod;
use App\Models\Payroll\PayrollRecord;
use App\Models\Payroll\SalaryGrade;
use App\Models\User;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    // Payroll Setup (Salary Grades)
    public function setup()
    {
        $grades = SalaryGrade::orderBy('grade')->orderBy('step')->get();
        return view('payroll.setup.index', compact('grades'));
    }

    public function storeGrade(Request $request)
    {
        $data = $request->validate([
            'grade'        => 'required|string|max:20',
            'step'         => 'required|string|max:10',
            'monthly_rate' => 'required|numeric|min:0',
            'daily_rate'   => 'nullable|numeric|min:0',
            'hourly_rate'  => 'nullable|numeric|min:0',
        ]);
        SalaryGrade::create($data);
        return back()->with('success', 'Salary grade added.');
    }

    // Salary Structures
    public function salaryStructure()
    {
        $employees = User::whereNotNull('employee_id')
            ->with(['department','position'])
            ->orderBy('last_name')
            ->get();
        $grades = SalaryGrade::where('is_active', true)->get();
        return view('payroll.salary.index', compact('employees', 'grades'));
    }

    // Payroll Periods
    public function index()
    {
        $periods = PayrollPeriod::withCount('records')->latest('period_start')->paginate(20);
        return view('payroll.periods.index', compact('periods'));
    }

    public function create()
    {
        return view('payroll.periods.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:120',
            'period_start' => 'required|date',
            'period_end'   => 'required|date|after_or_equal:period_start',
            'pay_date'     => 'required|date',
            'remarks'      => 'nullable|string',
        ]);
        $period = PayrollPeriod::create($data);
        return redirect()->route('payroll.periods.show', $period)
            ->with('success', 'Payroll period created.');
    }

    public function show(PayrollPeriod $period)
    {
        $period->load('records.employee');
        return view('payroll.periods.show', compact('period'));
    }

    // Process Payroll
    public function process(PayrollPeriod $period)
    {
        $employees = User::whereNotNull('employee_id')->where('status','active')->get();
        foreach ($employees as $emp) {
            PayrollRecord::firstOrCreate(
                ['payroll_period_id' => $period->id, 'user_id' => $emp->id],
                ['basic_pay' => 0, 'gross_pay' => 0, 'net_pay' => 0]
            );
        }
        $period->update(['status' => 'processing']);
        return redirect()->route('payroll.periods.show', $period)
            ->with('success', 'Payroll processing started. Update individual records below.');
    }

    // Payslip preview
    public function payslip(PayrollPeriod $period, User $employee)
    {
        $record = PayrollRecord::where('payroll_period_id', $period->id)
            ->where('user_id', $employee->id)
            ->with(['period','employee.department','employee.position'])
            ->firstOrFail();
        return view('payroll.payslip', compact('record'));
    }

    // 13th Month
    public function thirteenthMonth()
    {
        $employees = User::whereNotNull('employee_id')->where('status','active')
            ->with('department')->get();
        return view('payroll.thirteenth.index', compact('employees'));
    }

    // Government Remittances
    public function remittances()
    {
        $periods = PayrollPeriod::where('status','finalized')->latest()->get();
        return view('payroll.remittances.index', compact('periods'));
    }
}
