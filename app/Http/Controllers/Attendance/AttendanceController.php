<?php
namespace App\Http\Controllers\Attendance;

use App\Http\Controllers\Controller;
use App\Models\Attendance\AttendanceLog;
use App\Models\Attendance\OvertimeRequest;
use App\Models\Attendance\ShiftSchedule;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // Attendance Monitoring
    public function index(Request $request)
    {
        $query = AttendanceLog::with('employee')->latest('work_date');

        if ($date = $request->date) $query->whereDate('work_date', $date);
        if ($uid  = $request->user_id) $query->where('user_id', $uid);
        if ($s    = $request->status) $query->where('status', $s);

        $logs      = $query->paginate(30)->withQueryString();
        $employees = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        return view('attendance.monitoring.index', compact('logs', 'employees'));
    }

    // DTR
    public function dtr(Request $request)
    {
        $month     = $request->get('month', now()->format('Y-m'));
        $employees = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        $logs      = collect();

        if ($uid = $request->user_id) {
            $logs = AttendanceLog::where('user_id', $uid)
                ->whereRaw("DATE_FORMAT(work_date, '%Y-%m') = ?", [$month])
                ->orderBy('work_date')
                ->get();
        }

        return view('attendance.dtr.index', compact('logs', 'employees', 'month'));
    }

    // Overtime Requests
    public function overtime(Request $request)
    {
        $query = OvertimeRequest::with(['employee','approver'])->latest();
        if ($s = $request->status) $query->where('status', $s);
        if (auth()->user()->hasRole('Employee')) $query->where('user_id', auth()->id());

        $requests = $query->paginate(20)->withQueryString();
        return view('attendance.overtime.index', compact('requests'));
    }

    public function storeOvertime(Request $request)
    {
        $data = $request->validate([
            'ot_date'          => 'required|date',
            'ot_start'         => 'required',
            'ot_end'           => 'required',
            'requested_hours'  => 'required|numeric|min:0.5|max:12',
            'reason'           => 'nullable|string|max:500',
        ]);
        $data['user_id'] = auth()->id();
        OvertimeRequest::create($data);
        return back()->with('success', 'Overtime request submitted.');
    }

    public function approveOvertime(OvertimeRequest $overtimeRequest)
    {
        $overtimeRequest->update(['status'=>'approved','approved_by'=>auth()->id(),'approved_at'=>now()]);
        return back()->with('success', 'Overtime approved.');
    }

    // Attendance Adjustments (manual log)
    public function adjustments(Request $request)
    {
        $employees = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        return view('attendance.adjustments.index', compact('employees'));
    }

    public function storeAdjustment(Request $request)
    {
        $data = $request->validate([
            'user_id'   => 'required|exists:users,id',
            'work_date' => 'required|date',
            'time_in'   => 'nullable|date_format:H:i',
            'time_out'  => 'nullable|date_format:H:i',
            'status'    => 'required|in:present,absent,late,halfday,leave,holiday',
            'remarks'   => 'nullable|string',
        ]);

        AttendanceLog::updateOrCreate(
            ['user_id' => $data['user_id'], 'work_date' => $data['work_date']],
            $data
        );
        return back()->with('success', 'Attendance record saved.');
    }

    // Shift Schedules
    public function shifts()
    {
        $shifts = ShiftSchedule::all();
        return view('attendance.shifts.index', compact('shifts'));
    }

    public function storeShift(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:80',
            'time_in'       => 'required',
            'time_out'      => 'required',
            'break_minutes' => 'required|integer|min:0',
            'work_days'     => 'required|array',
        ]);
        ShiftSchedule::create($data);
        return back()->with('success', 'Shift schedule created.');
    }
}
