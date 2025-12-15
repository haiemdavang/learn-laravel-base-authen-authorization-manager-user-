<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            $hasAdminAccess = $user->role->permissions()
                ->where('name', 'ADMIN_PAGE_ACCESS')
                ->wherePivot('active', true)
                ->exists();

            if ($hasAdminAccess) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Login successful!');
            } else {
                return redirect()->route('staff.units.index')
                    ->with('success', 'Welcome to Staff Portal!');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }
}
