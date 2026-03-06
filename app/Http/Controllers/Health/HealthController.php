<?php
namespace App\Http\Controllers\Health;

use App\Http\Controllers\Controller;
use App\Models\Health\HealthIncident;
use App\Models\Health\HmoEnrollment;
use App\Models\Health\MedicalRecord;
use App\Models\User;
use Illuminate\Http\Request;

class HealthController extends Controller
{
    // Medical Records
    public function medical(Request $request)
    {
        $query = MedicalRecord::with('employee')->latest('record_date');
        if ($uid = $request->user_id) $query->where('user_id', $uid);
        $records   = $query->paginate(20)->withQueryString();
        $employees = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        return view('health.medical.index', compact('records', 'employees'));
    }

    public function storeMedical(Request $request)
    {
        $data = $request->validate([
            'user_id'         => 'required|exists:users,id',
            'record_date'     => 'required|date',
            'type'            => 'required|string|max:80',
            'provider'        => 'nullable|string|max:150',
            'findings'        => 'nullable|string',
            'recommendations' => 'nullable|string',
            'fit_to_work'     => 'required|in:fit,fit_with_restriction,unfit',
        ]);
        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('medical','public');
        }
        MedicalRecord::create($data);
        return back()->with('success', 'Medical record saved.');
    }

    // HMO Enrollments
    public function hmo(Request $request)
    {
        $query = HmoEnrollment::with('employee');
        if ($s = $request->status) $query->where('status', $s);
        $enrollments = $query->latest()->paginate(20)->withQueryString();
        $employees   = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        return view('health.hmo.index', compact('enrollments', 'employees'));
    }

    public function storeHmo(Request $request)
    {
        $data = $request->validate([
            'user_id'           => 'required|exists:users,id',
            'hmo_provider'      => 'required|string|max:100',
            'membership_number' => 'nullable|string|max:60',
            'effectivity_date'  => 'required|date',
            'expiry_date'       => 'nullable|date',
            'plan_type'         => 'nullable|string|max:50',
            'mbl'               => 'nullable|numeric',
            'status'            => 'required|in:active,expired,cancelled',
        ]);
        HmoEnrollment::create($data);
        return back()->with('success', 'HMO enrollment saved.');
    }

    // Incidents
    public function incidents(Request $request)
    {
        $query = HealthIncident::with('employee')->latest('incident_date');
        if ($s = $request->status) $query->where('status', $s);
        $incidents = $query->paginate(20)->withQueryString();
        $employees = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        return view('health.incidents.index', compact('incidents', 'employees'));
    }

    public function storeIncident(Request $request)
    {
        $data = $request->validate([
            'user_id'          => 'required|exists:users,id',
            'incident_date'    => 'required|date',
            'incident_type'    => 'required|string|max:60',
            'location'         => 'nullable|string|max:150',
            'description'      => 'required|string',
            'immediate_action' => 'nullable|string',
            'severity'         => 'required|in:minor,moderate,serious,fatal',
            'status'           => 'required|in:open,under_investigation,closed',
        ]);
        $data['reported_to_dole'] = $request->boolean('reported_to_dole');
        HealthIncident::create($data);
        return back()->with('success', 'Incident report filed.');
    }

    // Wellness
    public function wellness()
    {
        return view('health.wellness.index');
    }
}
