<?php
// File: app/Http/Controllers/Employee/EmployeeController.php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee201Document;
use App\Models\EmployeeContract;
use App\Models\EmployeeDependent;
use App\Models\EmployeeEmergencyContact;
use App\Models\EmployeePds;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    // ── Directory ─────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = User::with(['department', 'position'])
                     ->whereNotNull('employee_id')
                     ->where(function ($q) {
                         $q->where('role', '!=', 'Super Admin')
                           ->orWhereNull('role');
                     });

        if ($search = $request->search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name',  'like', "%$search%")
                  ->orWhere('employee_id','like', "%$search%")
                  ->orWhere('email',      'like', "%$search%");
            });
        }
        if ($dept = $request->department_id) {
            $query->where('department_id', $dept);
        }
        if ($status = $request->status) {
            $query->where('status', $status);
        }

        $employees   = $query->orderBy('last_name')->paginate(20)->withQueryString();
        $departments = Department::orderBy('name')->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    // ── Create form ───────────────────────────────────────────────────
    public function create()
    {
        $departments = Department::active()->orderBy('name')->get();
        $positions   = Position::orderBy('title')->get();
        return view('employees.create', compact('departments', 'positions'));
    }

    // ── Store ─────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id'   => 'required|string|max:30|unique:users,employee_id',
            'first_name'    => 'required|string|max:80',
            'last_name'     => 'required|string|max:80',
            'email'         => 'required|email|unique:users,email',
            'phone'         => 'nullable|string|max:30',
            'department_id' => 'nullable|exists:departments,id',
            'position_id'   => 'nullable|exists:positions,id',
            'status'        => 'required|in:active,inactive,on_leave,terminated',
            'role'          => 'nullable|string|max:60',
            'password'      => 'required|string|min:8',
        ]);

        $data['password'] = Hash::make($data['password']);
        $employee = User::create($data);

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee record created successfully.');
    }

    // ── 201 File / Profile ────────────────────────────────────────────
    public function show(User $employee)
    {
        $employee->load(['department', 'position', 'dependents', 'emergencyContacts', 'contracts', 'documents201']);
        return view('employees.show', compact('employee'));
    }

    // ── Edit form ─────────────────────────────────────────────────────
    public function edit(User $employee)
    {
        $departments = Department::active()->orderBy('name')->get();
        $positions   = Position::orderBy('title')->get();
        return view('employees.edit', compact('employee', 'departments', 'positions'));
    }

    // ── Update ────────────────────────────────────────────────────────
    public function update(Request $request, User $employee)
    {
        $data = $request->validate([
            'employee_id'   => 'required|string|max:30|unique:users,employee_id,' . $employee->id,
            'first_name'    => 'required|string|max:80',
            'last_name'     => 'required|string|max:80',
            'email'         => 'required|email|unique:users,email,' . $employee->id,
            'phone'         => 'nullable|string|max:30',
            'department_id' => 'nullable|exists:departments,id',
            'position_id'   => 'nullable|exists:positions,id',
            'status'        => 'required|in:active,inactive,on_leave,terminated',
            'role'          => 'nullable|string|max:60',
        ]);

        $employee->update($data);

        return redirect()->route('employees.show', $employee)
            ->with('success', 'Employee updated successfully.');
    }

    // ── Soft-terminate ────────────────────────────────────────────────
    public function destroy(User $employee)
    {
        $employee->update(['status' => 'terminated']);
        return redirect()->route('employees.index')
            ->with('success', 'Employee record terminated.');
    }

    // ── Dependent CRUD ────────────────────────────────────────────────
    public function storeDependent(Request $request, User $employee)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'relationship'   => 'required|string|max:50',
            'birthdate'      => 'nullable|date',
            'civil_status'   => 'nullable|string|max:30',
            'is_beneficiary' => 'boolean',
            'contact_number' => 'nullable|string|max:30',
            'address'        => 'nullable|string',
        ]);
        $data['user_id'] = $employee->id;
        $data['is_beneficiary'] = $request->boolean('is_beneficiary');
        EmployeeDependent::create($data);

        return back()->with('success', 'Dependent added.');
    }

    public function destroyDependent(EmployeeDependent $dependent)
    {
        $emp = $dependent->employee;
        $dependent->delete();
        return redirect()->route('employees.show', $emp)->with('success', 'Dependent removed.');
    }

    // ── Emergency Contact CRUD ────────────────────────────────────────
    public function storeEmergencyContact(Request $request, User $employee)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:100',
            'relationship' => 'required|string|max:50',
            'phone'        => 'required|string|max:30',
            'phone_alt'    => 'nullable|string|max:30',
            'address'      => 'nullable|string',
        ]);
        $data['user_id'] = $employee->id;
        EmployeeEmergencyContact::create($data);

        return back()->with('success', 'Emergency contact added.');
    }

    public function destroyEmergencyContact(EmployeeEmergencyContact $contact)
    {
        $emp = $contact->employee;
        $contact->delete();
        return redirect()->route('employees.show', $emp)->with('success', 'Contact removed.');
    }

    // ── Contract CRUD ─────────────────────────────────────────────────
    public function storeContract(Request $request, User $employee)
    {
        $data = $request->validate([
            'contract_type' => 'required|string|max:50',
            'start_date'    => 'required|date',
            'end_date'      => 'nullable|date|after:start_date',
            'terms'         => 'nullable|string',
            'status'        => 'required|in:active,expired,terminated',
        ]);
        $data['user_id'] = $employee->id;

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('contracts', 'public');
        }

        EmployeeContract::create($data);
        return back()->with('success', 'Contract added.');
    }

    // ── All-employees Documents list ──────────────────────────────────
    public function documents(Request $request)
    {
        $query = Employee201Document::with('employee')->latest();
        if ($search = $request->search) {
            $query->where('document_name', 'like', "%$search%")
                  ->orWhereHas('employee', fn($q) => $q->where('first_name','like',"%$search%")->orWhere('last_name','like',"%$search%"));
        }
        if ($type = $request->document_type) {
            $query->where('document_type', $type);
        }
        if ($status = $request->status) {
            $query->where('status', $status);
        }
        $documents = $query->paginate(25)->withQueryString();
        $employees = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        return view('employees.documents', compact('documents', 'employees'));
    }

    // ── All-employees Contracts list ──────────────────────────────────
    public function contracts(Request $request)
    {
        $query = EmployeeContract::with('employee')->latest('start_date');
        if ($search = $request->search) {
            $query->whereHas('employee', fn($q) => $q->where('first_name','like',"%$search%")->orWhere('last_name','like',"%$search%"));
        }
        if ($status = $request->status) {
            $query->where('status', $status);
        }
        if ($type = $request->contract_type) {
            $query->where('contract_type', $type);
        }
        $contracts = $query->paginate(25)->withQueryString();
        $employees = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        return view('employees.contracts', compact('contracts', 'employees'));
    }

    // ── All-employees Dependents list ─────────────────────────────────
    public function dependents(Request $request)
    {
        $query = EmployeeDependent::with('employee')->orderBy('name');
        if ($search = $request->search) {
            $query->where('name', 'like', "%$search%")
                  ->orWhereHas('employee', fn($q) => $q->where('first_name','like',"%$search%")->orWhere('last_name','like',"%$search%"));
        }
        if ($rel = $request->relationship) {
            $query->where('relationship', $rel);
        }
        $dependents = $query->paginate(25)->withQueryString();
        $employees  = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        return view('employees.dependents', compact('dependents', 'employees'));
    }

    // ── All-employees Emergency Contacts list ─────────────────────────
    public function emergencyContacts(Request $request)
    {
        $query = EmployeeEmergencyContact::with('employee')->orderBy('name');
        if ($search = $request->search) {
            $query->where('name', 'like', "%$search%")
                  ->orWhereHas('employee', fn($q) => $q->where('first_name','like',"%$search%")->orWhere('last_name','like',"%$search%"));
        }
        $contacts  = $query->paginate(25)->withQueryString();
        $employees = User::whereNotNull('employee_id')->orderBy('last_name')->get();
        return view('employees.emergency-contacts', compact('contacts', 'employees'));
    }

    // ── 201 Document Upload ───────────────────────────────────────────
    public function storeDocument(Request $request, User $employee)
    {
        $data = $request->validate([
            'document_type' => 'required|string|max:80',
            'document_name' => 'required|string|max:150',
            'date_submitted'=> 'nullable|date',
            'expiry_date'   => 'nullable|date',
            'status'        => 'required|in:submitted,verified,expired',
            'remarks'       => 'nullable|string',
        ]);
        $data['user_id'] = $employee->id;

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('employee-docs', 'public');
        }

        Employee201Document::create($data);
        return back()->with('success', 'Document uploaded.');
    }

    // ── PDS (Personal Data Sheet) ─────────────────────────────────────
    public function pds(User $employee)
    {
        $pds = $employee->pds ?? new EmployeePds(['user_id' => $employee->id]);
        return view('employees.pds', compact('employee', 'pds'));
    }

    public function savePds(Request $request, User $employee)
    {
        $pdsData = $request->except(['_token', '_method']);

        // Handle JSON array fields sent as repeating form inputs
        foreach (['children','education','eligibility','work_experience','voluntary_work','learning_development','references'] as $section) {
            if (isset($pdsData[$section]) && is_array($pdsData[$section])) {
                // filter out blank rows
                $pdsData[$section] = array_values(array_filter($pdsData[$section], function ($row) {
                    return count(array_filter((array) $row)) > 0;
                }));
            }
        }

        foreach (['special_skills','distinctions','associations'] as $listField) {
            if (isset($pdsData[$listField]) && is_string($pdsData[$listField])) {
                $pdsData[$listField] = array_values(array_filter(array_map('trim', explode("\n", $pdsData[$listField]))));
            }
        }

        // Yes/No answers: keep as flat array
        // Already in pdsData['yes_no_answers']

        $pdsData['perm_same_as_residential'] = $request->boolean('perm_same_as_residential');
        $pdsData['user_id'] = $employee->id;

        EmployeePds::updateOrCreate(
            ['user_id' => $employee->id],
            $pdsData
        );

        return redirect()->route('employees.pds', $employee)->with('success', 'PDS saved successfully.');
    }

    public function printPds(User $employee)
    {
        $pds = $employee->pds;
        if (!$pds) {
            return redirect()->route('employees.pds', $employee)->with('info', 'Please fill in the PDS form first.');
        }
        return view('employees.pds-print', compact('employee', 'pds'));
    }
}
