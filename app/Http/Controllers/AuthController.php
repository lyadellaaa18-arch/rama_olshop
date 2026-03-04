<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // =====================
    // FORM LOGIN (ADMIN & USER)
    // =====================
    public function loginForm()
    {
        return view('auth.login'); 
        // kalau view kamu masih admin.login, ganti jadi:
        // return view('admin.login');
    }

    // =====================
    // PROSES LOGIN
    // =====================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 🔑 CEK ROLE
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // USER BIASA
           return redirect()->route('shop.index');

            // atau '/' sesuai route toko kamu
        }

        return back()->with('error', 'Email atau password salah');
    }

    // =====================
    // LOGOUT
    // =====================
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
