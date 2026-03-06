<?php
namespace App\Http\Controllers\Discipline;

use App\Http\Controllers\Controller;
use App\Models\Discipline\DisciplinaryCase;
use App\Models\Discipline\DisciplinaryNotice;
use App\Models\User;
use Illuminate\Http\Request;

class DisciplineController extends Controller
{
    // Cases index
    public function index(Request $request)
    {
        $query = DisciplinaryCase::with(['employee','filer'])->latest('incident_date');
        if ($s  = $request->status)   $query->where('status', $s);
        if ($sv = $request->severity) $query->where('severity', $sv);

        $cases     = $query->paginate(20)->withQueryString();
        $employees = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        return view('discipline.cases.index', compact('cases', 'employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id'         => 'required|exists:users,id',
            'incident_date'       => 'required|date',
            'offense_category'    => 'required|string|max:80',
            'offense_description' => 'required|string',
            'severity'            => 'required|in:minor,major,serious',
        ]);
        $data['filed_by']    = auth()->id();
        $data['case_number'] = 'CASE-' . now()->format('Ymd') . '-' . str_pad(DisciplinaryCase::count() + 1, 4, '0', STR_PAD_LEFT);

        $case = DisciplinaryCase::create($data);
        return redirect()->route('discipline.cases.show', $case)
            ->with('success', 'Disciplinary case filed.');
    }

    public function show(DisciplinaryCase $disciplinaryCase)
    {
        $disciplinaryCase->load(['employee','filer','notices.employee']);
        return view('discipline.cases.show', compact('disciplinaryCase'));
    }

    // NTE / NOD Notices
    public function notices(Request $request)
    {
        $query = DisciplinaryNotice::with(['employee','case'])->latest('date_issued');
        if ($t = $request->notice_type) $query->where('notice_type', $t);
        $notices   = $query->paginate(20)->withQueryString();
        return view('discipline.notices.index', compact('notices'));
    }

    public function storeNotice(Request $request, DisciplinaryCase $disciplinaryCase)
    {
        $data = $request->validate([
            'notice_type'       => 'required|in:NTE,NOD,suspension_notice,termination_notice',
            'date_issued'       => 'required|date',
            'response_deadline' => 'nullable|date',
            'content'           => 'required|string',
        ]);
        $data['disciplinary_case_id'] = $disciplinaryCase->id;
        $data['employee_id']          = $disciplinaryCase->employee_id;

        DisciplinaryNotice::create($data);
        return back()->with('success', ucstrtoupper($data['notice_type']) . ' issued.');
    }

    public function updateStatus(Request $request, DisciplinaryCase $disciplinaryCase)
    {
        $request->validate(['status' => 'required|in:open,under_investigation,for_hearing,resolved,closed']);
        $disciplinaryCase->update([
            'status'        => $request->status,
            'resolution'    => $request->resolution,
            'resolved_date' => in_array($request->status,['resolved','closed']) ? now() : null,
        ]);
        return back()->with('success', 'Case status updated.');
    }

    // Case Monitoring dashboard
    public function monitoring()
    {
        $open         = DisciplinaryCase::where('status','open')->count();
        $investigating = DisciplinaryCase::where('status','under_investigation')->count();
        $resolved     = DisciplinaryCase::where('status','resolved')->orWhere('status','closed')->count();
        $recent       = DisciplinaryCase::with('employee')->latest()->take(10)->get();
        return view('discipline.monitoring.index', compact('open','investigating','resolved','recent'));
    }
}
