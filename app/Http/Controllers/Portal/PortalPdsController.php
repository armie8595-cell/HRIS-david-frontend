<?php

// File: app/Http/Controllers/Portal/PortalPdsController.php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ApplicantPds;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalPdsController extends Controller
{
    private function applicant(): \App\Models\ApplicantAccount
    {
        return Auth::guard('applicant')->user();
    }

    public function show()
    {
        $account = $this->applicant();
        $pds     = $account->pds ?? new ApplicantPds();

        return view('portal.pds.show', compact('account', 'pds'));
    }

    public function save(Request $request)
    {
        $account = $this->applicant();

        $data = $request->validate([
            // Personal
            'surname'            => 'nullable|string|max:100',
            'first_name_pds'     => 'nullable|string|max:100',
            'middle_name'        => 'nullable|string|max:100',
            'name_extension'     => 'nullable|string|max:20',
            'date_of_birth'      => 'nullable|date',
            'place_of_birth'     => 'nullable|string|max:191',
            'sex'                => 'nullable|in:male,female',
            'civil_status'       => 'nullable|string|max:50',
            'civil_status_other' => 'nullable|string|max:100',
            'height'             => 'nullable|string|max:20',
            'weight'             => 'nullable|string|max:20',
            'blood_type'         => 'nullable|string|max:5',
            'gsis_id_no'         => 'nullable|string|max:50',
            'pagibig_id_no'      => 'nullable|string|max:50',
            'philhealth_no'      => 'nullable|string|max:50',
            'sss_no'             => 'nullable|string|max:50',
            'tin_no'             => 'nullable|string|max:50',
            'citizenship'        => 'nullable|string|max:50',
            'dual_citizenship_type'    => 'nullable|string|max:50',
            'dual_citizenship_country' => 'nullable|string|max:100',
            // Residential
            'res_house_no'    => 'nullable|string|max:100',
            'res_street'      => 'nullable|string|max:191',
            'res_subdivision' => 'nullable|string|max:191',
            'res_barangay'    => 'nullable|string|max:191',
            'res_city'        => 'nullable|string|max:191',
            'res_province'    => 'nullable|string|max:191',
            'res_zip'         => 'nullable|string|max:10',
            // Permanent
            'perm_same_as_residential' => 'nullable|boolean',
            'perm_house_no'    => 'nullable|string|max:100',
            'perm_street'      => 'nullable|string|max:191',
            'perm_subdivision' => 'nullable|string|max:191',
            'perm_barangay'    => 'nullable|string|max:191',
            'perm_city'        => 'nullable|string|max:191',
            'perm_province'    => 'nullable|string|max:191',
            'perm_zip'         => 'nullable|string|max:10',
            'telephone_no'    => 'nullable|string|max:30',
            'mobile_no'       => 'nullable|string|max:20',
            'email_pds'       => 'nullable|email|max:191',
            // JSON
            'spouse'              => 'nullable|array',
            'father'              => 'nullable|array',
            'mother'              => 'nullable|array',
            'children'            => 'nullable|array',
            'education'           => 'nullable|array',
            'eligibility'         => 'nullable|array',
            'work_experience'     => 'nullable|array',
            'voluntary_work'      => 'nullable|array',
            'learning_development'=> 'nullable|array',
            'special_skills'      => 'nullable|array',
            'distinctions'        => 'nullable|array',
            'associations'        => 'nullable|array',
            'yes_no_answers'      => 'nullable|array',
            'references'          => 'nullable|array',
        ]);

        $data['applicant_account_id'] = $account->id;
        $data['perm_same_as_residential'] = $request->boolean('perm_same_as_residential');

        ApplicantPds::updateOrCreate(
            ['applicant_account_id' => $account->id],
            $data
        );

        $action = $request->has('submit_pds') ? 'submit' : 'save';

        if ($action === 'submit') {
            $account->pds()->update([
                'is_submitted' => true,
                'submitted_at' => now(),
            ]);
        }

        // If applicant was redirected here because PDS was incomplete before applying,
        // check again if PDS is now complete and redirect back to the apply form.
        if ($request->filled('apply_after')) {
            $pds     = $account->fresh()->pds;
            $missing = $pds ? $pds->missingRequiredFields() : ['incomplete'];

            if (empty($missing)) {
                return redirect()->route('portal.apply', $request->apply_after)
                    ->with('success', 'PDS saved! You can now complete your application.');
            }

            // Still has missing fields
            return redirect()->route('portal.pds.show')
                ->with('pds_required', true)
                ->with('pds_missing', $missing)
                ->with('apply_after', $request->apply_after)
                ->with('error', 'PDS saved, but some required fields are still missing. Please fill them in before applying.');
        }

        $msg = $action === 'submit' ? 'PDS submitted successfully!' : 'PDS saved as draft.';
        return back()->with('success', $msg);
    }
}
