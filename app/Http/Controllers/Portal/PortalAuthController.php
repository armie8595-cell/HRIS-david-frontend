<?php

// File: app/Http/Controllers/Portal/PortalAuthController.php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\ApplicantAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PortalAuthController extends Controller
{
    // ----------------------------------------------------------------
    // REGISTER
    // ----------------------------------------------------------------

    public function showRegister()
    {
        return view('portal.auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:applicant_accounts,email',
            'phone'      => 'nullable|string|max:20',
            'password'   => 'required|string|min:8|confirmed',
        ]);

        $account = ApplicantAccount::create([
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'email'      => $data['email'],
            'phone'      => $data['phone'] ?? null,
            'password'   => Hash::make($data['password']),
        ]);

        Auth::guard('applicant')->login($account);

        return redirect()->route('portal.dashboard')
            ->with('success', 'Welcome to i360 HCM Applicant Portal!');
    }

    // ----------------------------------------------------------------
    // LOGIN
    // ----------------------------------------------------------------

    public function showLogin()
    {
        return view('portal.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('applicant')->attempt($credentials, $request->boolean('remember'))) {
            $account = Auth::guard('applicant')->user();

            if ($account->status !== 'active') {
                Auth::guard('applicant')->logout();
                return back()->withErrors(['email' => 'Your portal account is inactive.'])->withInput();
            }

            $request->session()->regenerate();
            return redirect()->intended(route('portal.dashboard'));
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    // ----------------------------------------------------------------
    // LOGOUT
    // ----------------------------------------------------------------

    public function logout(Request $request)
    {
        Auth::guard('applicant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('portal.login')
            ->with('success', 'You have been signed out.');
    }
}
