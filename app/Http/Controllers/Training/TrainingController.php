<?php
namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Models\Training\EmployeeCertification;
use App\Models\Training\TrainingParticipant;
use App\Models\Training\TrainingProgram;
use App\Models\User;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    // Training Programs
    public function index(Request $request)
    {
        $query = TrainingProgram::withCount('participants');
        if ($s = $request->status)   $query->where('status', $s);
        if ($c = $request->category) $query->where('category', $c);

        $programs = $query->latest()->paginate(20)->withQueryString();
        return view('training.programs.index', compact('programs'));
    }

    public function create()
    {
        return view('training.programs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:200',
            'category'         => 'nullable|string|max:80',
            'description'      => 'nullable|string',
            'provider'         => 'nullable|string|max:150',
            'duration_hours'   => 'required|integer|min:1',
            'start_date'       => 'nullable|date',
            'end_date'         => 'nullable|date|after_or_equal:start_date',
            'venue'            => 'nullable|string|max:150',
            'max_participants' => 'nullable|integer|min:1',
            'cost'             => 'nullable|numeric|min:0',
            'status'           => 'required|in:upcoming,ongoing,completed,cancelled',
        ]);
        $program = TrainingProgram::create($data);
        return redirect()->route('training.programs.show', $program)
            ->with('success', 'Training program created.');
    }

    public function show(TrainingProgram $trainingProgram)
    {
        $trainingProgram->load('participants.employee');
        $employees = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        return view('training.programs.show', compact('trainingProgram', 'employees'));
    }

    public function enroll(Request $request, TrainingProgram $trainingProgram)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);
        TrainingParticipant::firstOrCreate([
            'training_program_id' => $trainingProgram->id,
            'user_id' => $request->user_id,
        ], ['status' => 'enrolled']);
        return back()->with('success', 'Employee enrolled.');
    }

    public function updateParticipant(Request $request, TrainingParticipant $participant)
    {
        $request->validate(['status' => 'required|in:enrolled,attended,passed,failed,absent']);
        $participant->update($request->only('status','score','remarks'));
        return back()->with('success', 'Participant updated.');
    }

    // Training Calendar
    public function calendar()
    {
        $programs = TrainingProgram::whereIn('status',['upcoming','ongoing'])
            ->whereNotNull('start_date')->get();
        return view('training.calendar.index', compact('programs'));
    }

    // Training Attendance
    public function attendance(TrainingProgram $trainingProgram)
    {
        $trainingProgram->load('participants.employee');
        return view('training.attendance.index', compact('trainingProgram'));
    }

    // Certifications
    public function certifications(Request $request)
    {
        $query = EmployeeCertification::with('employee');
        if ($s = $request->status) $query->where('status', $s);
        $certifications = $query->latest()->paginate(20)->withQueryString();
        return view('training.certifications.index', compact('certifications'));
    }

    public function storeCertification(Request $request)
    {
        $data = $request->validate([
            'user_id'              => 'required|exists:users,id',
            'certification_name'   => 'required|string|max:150',
            'issuing_body'         => 'nullable|string|max:150',
            'issue_date'           => 'nullable|date',
            'expiry_date'          => 'nullable|date',
            'certificate_number'   => 'nullable|string|max:80',
            'status'               => 'required|in:valid,expired,revoked',
        ]);
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('certifications','public');
        }
        EmployeeCertification::create($data);
        return back()->with('success', 'Certification added.');
    }

    // TNA
    public function tna()
    {
        $departments = \App\Models\Department::withCount('employees')->get();
        return view('training.tna.index', compact('departments'));
    }
}
