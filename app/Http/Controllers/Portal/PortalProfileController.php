<?php

// File: app/Http/Controllers/Portal/PortalProfileController.php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PortalProfileController extends Controller
{
    private function applicant(): \App\Models\ApplicantAccount
    {
        return Auth::guard('applicant')->user();
    }

    public function show()
    {
        $account = $this->applicant();
        return view('portal.profile.show', compact('account'));
    }

    public function update(Request $request)
    {
        $account = $this->applicant();

        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'phone'      => 'nullable|string|max:20',
            'email'      => 'required|email|unique:applicant_accounts,email,' . $account->id,
        ]);

        $account->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function changePassword(Request $request)
    {
        $account = $this->applicant();

        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        if (! Hash::check($request->current_password, $account->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $account->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('photo')->store('portal/photos', 'public');
        $this->applicant()->update(['profile_photo' => $path]);

        return back()->with('success', 'Profile photo updated.');
    }
}
