<?php
namespace App\Http\Controllers\Leave;

use App\Http\Controllers\Controller;
use App\Models\Leave\LeaveApplication;
use App\Models\Leave\LeaveBalance;
use App\Models\Leave\LeaveType;
use App\Models\User;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    // Leave Types index
    public function types()
    {
        $types = LeaveType::withCount('applications')->get();
        return view('leave.types.index', compact('types'));
    }

    public function storeType(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:80',
            'code'              => 'required|string|max:20|unique:leave_types,code',
            'days_allowed'      => 'required|integer|min:0',
            'is_paid'           => 'boolean',
            'requires_approval' => 'boolean',
            'description'       => 'nullable|string',
        ]);
        $data['is_paid']           = $request->boolean('is_paid');
        $data['requires_approval'] = $request->boolean('requires_approval');
        LeaveType::create($data);
        return back()->with('success', 'Leave type created.');
    }

    public function updateType(Request $request, LeaveType $leaveType)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:80',
            'days_allowed' => 'required|integer|min:0',
            'is_active'    => 'boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $leaveType->update($data);
        return back()->with('success', 'Leave type updated.');
    }

    // Applications
    public function index(Request $request)
    {
        $query = LeaveApplication::with(['employee', 'leaveType', 'approver'])
            ->latest();

        if ($s = $request->status) $query->where('status', $s);
        if ($t = $request->leave_type_id) $query->where('leave_type_id', $t);
        if (auth()->user()->hasRole('Employee')) {
            $query->where('user_id', auth()->id());
        }

        $applications = $query->paginate(20)->withQueryString();
        $leaveTypes   = LeaveType::where('is_active', true)->get();
        return view('leave.applications.index', compact('applications', 'leaveTypes'));
    }

    public function create()
    {
        $leaveTypes = LeaveType::where('is_active', true)->get();
        $balances   = LeaveBalance::where('user_id', auth()->id())
                        ->where('year', now()->year)
                        ->with('leaveType')
                        ->get();
        return view('leave.applications.create', compact('leaveTypes', 'balances'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'date_from'     => 'required|date',
            'date_to'       => 'required|date|after_or_equal:date_from',
            'reason'        => 'nullable|string|max:500',
        ]);
        $data['user_id']    = auth()->id();
        $data['days_applied'] = (float) \Carbon\Carbon::parse($data['date_from'])
                                    ->diffInWeekdays(\Carbon\Carbon::parse($data['date_to'])) + 1;
        $data['status'] = 'pending';

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('leave-attachments', 'public');
        }

        LeaveApplication::create($data);
        return redirect()->route('leave.applications.index')
            ->with('success', 'Leave application submitted.');
    }

    public function show(LeaveApplication $leaveApplication)
    {
        $leaveApplication->load(['employee', 'leaveType', 'approver']);
        return view('leave.applications.show', compact('leaveApplication'));
    }

    public function approve(LeaveApplication $leaveApplication)
    {
        $leaveApplication->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        // Deduct from balance
        $balance = LeaveBalance::firstOrCreate(
            ['user_id'=>$leaveApplication->user_id, 'leave_type_id'=>$leaveApplication->leave_type_id, 'year'=>now()->year],
            ['entitled'=>$leaveApplication->leaveType->days_allowed, 'used'=>0, 'balance'=>$leaveApplication->leaveType->days_allowed]
        );
        $balance->increment('used', $leaveApplication->days_applied);
        $balance->decrement('balance', $leaveApplication->days_applied);

        return back()->with('success', 'Leave approved.');
    }

    public function reject(Request $request, LeaveApplication $leaveApplication)
    {
        $leaveApplication->update([
            'status'      => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'remarks'     => $request->remarks,
        ]);
        return back()->with('success', 'Leave rejected.');
    }

    // Balance & Ledger
    public function balances()
    {
        $employees = User::whereNotNull('employee_id')->with(['leaveApplications'])->get();
        $leaveTypes = LeaveType::where('is_active', true)->get();
        $balances   = LeaveBalance::with(['employee','leaveType'])
                        ->where('year', now()->year)
                        ->paginate(30);
        return view('leave.balances.index', compact('employees', 'leaveTypes', 'balances'));
    }

    // Calendar
    public function calendar()
    {
        $approved = LeaveApplication::with(['employee','leaveType'])
            ->where('status','approved')
            ->whereYear('date_from', now()->year)
            ->get();
        return view('leave.calendar.index', compact('approved'));
    }
}
