<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Session::has('api_token')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login'); // View form login peserta
    }

    public function processLogin(Request $request)
    {
        $request->validate(['email' => 'required|email', 'password' => 'required']);

        $response = Http::withoutVerifying()->post(env('MASTER_API_URL') . '/auth/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            $data = $response->json()['data'];

            // Murni simpan di Session, TIDAK MASUK KE TABEL USERS LOKAL
            Session::put('api_token', $data['token']);
            Session::put('user', $data['user']);
            Session::put('my_programs', $data['programs']);

            return redirect()->route('dashboard')->with('success', 'Berhasil login ke LMS!');
        }

        return back()->with('error', $response->json()['message'] ?? 'Login gagal.')->withInput();
    }

    public function logout()
    {
        Session::forget(['api_token', 'user', 'my_programs']);
        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
