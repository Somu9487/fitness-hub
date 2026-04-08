<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
   public function showLogin()
    {
        return view('auth.login');
    }


public function login(Request $request)
{
    // ✅ Validation
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    // ✅ Attempt login
    if (Auth::attempt([
        'email' => $request->email,
        'password' => $request->password
    ])) {
        $request->session()->regenerate(); // 🔥 important (security)
        return redirect()->route('dashboard');
    }

    // ❌ Login failed
    return back()
        ->withInput()
        ->with('error', 'Invalid credentials');
}
}

