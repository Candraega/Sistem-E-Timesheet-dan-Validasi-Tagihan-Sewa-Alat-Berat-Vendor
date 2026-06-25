<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }


    public function authenticate(Request $request)
    {

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Coba Login
    if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->email === 'dev@kpi.co.id') {
                session(['dev_mode' => true]);
            }

            // Redirect sesuai role
            if ($user->role === 'developer') return redirect()->intended('/developer/users');
            if ($user->role === 'vendor') return redirect()->intended('/dashboard/vendor');
            if ($user->role === 'manager') return redirect()->intended('/dashboard/manager');
            if ($user->role === 'spv') return redirect()->intended('/dashboard/spv');
            return redirect()->intended('/dashboard/general');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }
    
public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        session()->forget('is_super_admin_mode');

        return redirect('/login');
    }
}