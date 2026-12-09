<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if (Session::has('api_token')) {
            return redirect()->route('dashboard');
        }

        $ssoError = match ($request->query('error')) {
            'account_blocked' => 'Akun Anda sedang ditangguhkan/diblokir oleh admin program. Silakan hubungi pihak penyelenggara.',
            'google_failed' => 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.',
            default => null,
        };

        return view('auth.login', compact('ssoError'));
    }

    public function processLogin(Request $request)
    {
        $request->validate(['email' => 'required|email', 'password' => 'required']);

        $apiUrl = config('services.master.api_url', rtrim(env('MASTER_API_URL', 'https://program.instituthijauindonesia.or.id/api'), '/'));

        try {
            $response = Http::withoutVerifying()->timeout(15)->post($apiUrl . '/auth/login', [
                'email' => $request->email,
                'password' => $request->password,
            ]);
        } catch (\Throwable $e) {
            Log::error('LMS Login API Error: ' . $e->getMessage());
            return back()->with('error', 'Tidak dapat terhubung ke server Portal Program. Silakan coba lagi.')->withInput();
        }

        if ($response->successful() && isset($response->json()['data'])) {
            $data = $response->json()['data'];

            // Murni simpan di Session, TIDAK MASUK KE TABEL USERS LOKAL
            $request->session()->regenerate();
            Session::put('api_token', $data['token']);
            Session::put('user', $data['user']);
            Session::put('my_programs', $data['programs'] ?? []);
            Session::put('last_synced_at', now()->timestamp);

            return redirect()->route('dashboard')->with('success', 'Berhasil login ke LMS!');
        }

        return back()->with('error', $response->json()['message'] ?? 'Login gagal.')->withInput();
    }

    /**
     * Arahkan peserta ke Google OAuth melalui Portal Program (Master Identity)
     * agar akun Google otomatis terdaftar/terhubung dan kembali ke E-Learning via SSO.
     */
    public function redirectToGoogle()
    {
        $masterWebUrl = config('services.master.web_url', 'https://program.instituthijauindonesia.or.id');

        return redirect()->away(rtrim($masterWebUrl, '/') . '/auth/google?intended=elearning');
    }

    /**
     * Terima one-time SSO token dari Portal Program (baik dari tombol E-Learning SSO
     * maupun dari Google Login), tukar via API server-to-server, dan simpan sesi lengkap.
     */
    public function ssoCallback(Request $request)
    {
        $token = (string) $request->query('token', '');

        if (strlen($token) !== 64) {
            return redirect()->route('login')->with('error', 'Token SSO tidak valid atau tidak ditemukan. Silakan login kembali.');
        }

        $apiUrl = config('services.master.api_url', rtrim(env('MASTER_API_URL', 'https://program.instituthijauindonesia.or.id/api'), '/'));

        try {
            $response = Http::withoutVerifying()->timeout(15)->post($apiUrl . '/sso/validate', [
                'token' => $token,
            ]);
        } catch (\Throwable $e) {
            Log::error('LMS SSO Validate Error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Gagal memverifikasi sesi SSO ke Portal Program. Silakan coba lagi.');
        }

        if ($response->successful() && isset($response->json()['data']['token'], $response->json()['data']['user'])) {
            $data = $response->json()['data'];

            $request->session()->regenerate();
            Session::put('api_token', $data['token']);
            Session::put('user', $data['user']);
            Session::put('my_programs', $data['programs'] ?? []);
            Session::put('last_synced_at', now()->timestamp);

            return redirect()->route('dashboard')->with('success', 'Berhasil login ke LMS melalui SSO!');
        }

        $message = $response->json()['message'] ?? 'Sesi SSO tidak valid atau telah kedaluwarsa. Silakan login kembali.';
        return redirect()->route('login')->with('error', $message);
    }

    /**
     * Sinkronisasi ulang daftar program & profil peserta dari Portal Program
     * menggunakan Bearer Token Sanctum agar perubahan status kelulusan/kelas langsung terdeteksi.
     */
    public static function syncSessionFromMaster(bool $force = false): bool
    {
        $apiToken = Session::get('api_token');
        if (empty($apiToken)) {
            return false;
        }

        $lastSynced = (int) Session::get('last_synced_at', 0);
        $hasPrograms = count(Session::get('my_programs', [])) > 0;

        // Refresh otomatis jika: dipaksa, daftar program masih kosong, atau sudah lebih dari 5 menit
        if (!$force && $hasPrograms && (now()->timestamp - $lastSynced) < 300) {
            return true;
        }

        $apiUrl = config('services.master.api_url', rtrim(env('MASTER_API_URL', 'https://program.instituthijauindonesia.or.id/api'), '/'));

        try {
            $programsRes = Http::withoutVerifying()
                ->timeout(5)
                ->withToken($apiToken)
                ->get($apiUrl . '/user/programs');

            if ($programsRes->successful() && is_array($programsRes->json('data'))) {
                Session::put('my_programs', $programsRes->json('data'));
            }

            $meRes = Http::withoutVerifying()
                ->timeout(5)
                ->withToken($apiToken)
                ->get($apiUrl . '/auth/me');

            if ($meRes->successful() && is_array($meRes->json('data'))) {
                $me = $meRes->json('data');
                $currentUser = Session::get('user', []);
                Session::put('user', [
                    'id' => $me['id'] ?? ($currentUser['id'] ?? null),
                    'name' => $me['name'] ?? ($currentUser['name'] ?? ''),
                    'email' => $me['email'] ?? ($currentUser['email'] ?? ''),
                    'avatar' => $me['avatar'] ?? ($currentUser['avatar'] ?? null),
                ]);
            }

            Session::put('last_synced_at', now()->timestamp);
            return $programsRes->successful();
        } catch (\Throwable $e) {
            Log::warning('LMS Session Sync Warning: ' . $e->getMessage());
            return false;
        }
    }

    public function syncSession()
    {
        $synced = self::syncSessionFromMaster(true);

        if ($synced) {
            return back()->with('success', 'Data program dan profil berhasil disinkronkan dari Portal Program.');
        }

        return back()->with('error', 'Gagal menyinkronkan data dari Portal Program. Silakan coba lagi.');
    }

    public function logout()
    {
        Session::forget(['api_token', 'user', 'my_programs', 'last_synced_at']);
        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
