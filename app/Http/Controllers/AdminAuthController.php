<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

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

        // 1. Prioritaskan autentikasi terpusat (1 akun) via Portal Program API
        $apiUrl = config('services.master.api_url', rtrim(env('MASTER_API_URL', 'https://program.instituthijauindonesia.or.id/api'), '/'));

        try {
            $response = Http::withoutVerifying()->timeout(15)->post($apiUrl . '/auth/login', [
                'email' => $credentials['email'],
                'password' => $credentials['password'],
            ]);

            if ($response->successful() && isset($response->json()['data']['user'])) {
                $data = $response->json()['data'];
                $role = $data['user']['role'] ?? 'student';

                if (in_array($role, ['super_admin', 'admin_program'], true)) {
                    return AuthController::establishSessionFromMasterPayload($request, $data);
                }

                return back()->with('error', 'Akun Anda tidak memiliki akses Admin di Portal Program.')->withInput();
            }

            if ($response->status() === 403) {
                return back()->with('error', $response->json()['message'] ?? 'Akun Anda sedang ditangguhkan.')->withInput();
            }
        } catch (\Throwable $e) {
            Log::warning('Admin Master API Login fallback ke DB lokal: ' . $e->getMessage());
        }

        // 2. Fallback: cek login ke tabel `users` lokal (untuk akun admin legacy jika ada)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->isSuperAdmin()) {
                return redirect()->route('superadmin.dashboard')->with('success', 'Selamat datang di Panel Super Admin LMS');
            }

            if (Auth::user()->isAdminProgram()) {
                return redirect()->route('adminprogram.dashboard')->with('success', 'Selamat datang di Panel Admin Program');
            }

            Auth::logout();
            return back()->with('error', 'Anda tidak memiliki akses ke portal Admin.');
        }

        return back()->with('error', 'Email atau password salah, atau akun tidak memiliki akses admin.')->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        Session::forget(['api_token', 'user', 'my_programs', 'last_synced_at']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Berhasil keluar dari sistem.');
    }
}
