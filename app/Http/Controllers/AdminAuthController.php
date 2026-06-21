<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        // Jika sudah login, arahkan ke dashboard masing-masing sesuai role
        if (Auth::check()) {
            if (Auth::user()->isSuperAdmin()) {
                return redirect()->route('superadmin.dashboard');
            } elseif (Auth::user()->isAdminProgram()) {
                return redirect()->route('adminprogram.dashboard');
            }
        }

        return view('admin.auth.login');
    }

    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Cek login ke tabel `users` lokal (LMS)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Arahkan ke view masing-masing berdasarkan role
            if (Auth::user()->isSuperAdmin()) {
                return redirect()->route('superadmin.dashboard')->with('success', 'Selamat datang di Panel Super Admin LMS');
            }

            if (Auth::user()->isAdminProgram()) {
                return redirect()->route('adminprogram.dashboard')->with('success', 'Selamat datang di Panel Admin Program');
            }

            // Jika role-nya student tapi nyasar login di portal admin
            Auth::logout();
            return back()->with('error', 'Anda tidak memiliki akses ke portal Admin.');
        }

        return back()->with('error', 'Kredensial salah atau tidak ditemukan di sistem lokal LMS.')->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Berhasil keluar dari sistem.');
    }
}
