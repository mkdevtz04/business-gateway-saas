<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (auth()->check() && auth()->user()->is_super_admin) {
            return redirect()->route('super.dashboard');
        }

        return view('super.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Bypass TenantScope — query all users regardless of tenant
        $user = User::withoutGlobalScopes()
            ->where('email', $request->email)
            ->where('is_super_admin', true)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials or not a super admin.'])->withInput();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route('super.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('super.login');
    }

    public function stopImpersonating(Request $request)
    {
        $superAdminId = $request->session()->pull('impersonating_super_admin');
        $request->session()->forget('impersonating_tenant');

        if (!$superAdminId) {
            return redirect()->route('super.login');
        }

        $superAdmin = User::withoutGlobalScopes()->find($superAdminId);
        if ($superAdmin) {
            Auth::login($superAdmin);
        }

        return redirect()->route('super.dashboard')
            ->with('success', 'Stopped impersonating. You are back as super admin.');
    }
}
