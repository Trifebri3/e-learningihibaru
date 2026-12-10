<?php

namespace App\Http\Controllers;

use App\Models\AdminProgramAccess;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if (Auth::check()) {
            if (Auth::user()->isSuperAdmin()) {
                return redirect()->route('superadmin.dashboard');
            }
            if (Auth::user()->isAdminProgram()) {
                return redirect()->route('adminprogram.dashboard');
            }
        }

        if (Session::has('api_token')) {
            return redirect()->route('dashboard');
        }

        $ssoError = match ($request->query('error')) {
            'account_not_registered' => 'Akun Google Anda belum terdaftar. E-Learning hanya menerima login — silakan daftar akun terlebih dahulu di Portal Program (program.instituthijauindonesia.or.id).',
            'account_blocked' => 'Akun Anda sedang ditangguhkan/diblokir oleh admin program. Silakan hubungi pihak penyelenggara.',
            'google_failed' => 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.',
            default => null,
        };

        return view('auth.login', compact('ssoError'));
    }

    /**
     * Sinkronkan sesi peserta + role admin (Super Admin / Admin Program / Student)
     * dari payload Portal Program agar cukup 1 akun untuk seluruh role.
     */
    public static function establishSessionFromMasterPayload(Request $request, array $data, string $successMessage = 'Berhasil login ke LMS!')
    {
        $userPayload = $data['user'] ?? [];
        $role = $userPayload['role'] ?? 'student';
        $email = strtolower(trim((string) ($userPayload['email'] ?? '')));
        $name = (string) ($userPayload['name'] ?? 'Pengguna');

        // Wajib domain resmi @instituthijauindonesia.or.id untuk Admin Program
        if ($role === 'admin_program' && !str_ends_with($email, '@instituthijauindonesia.or.id')) {
            $role = 'student';
            $userPayload['role'] = 'student';
            $userPayload['managed_program_ids'] = [];
        }

        $request->session()->regenerate();

        // Simpan sesi standar peserta/API
        Session::put('api_token', $data['token']);
        Session::put('user', $userPayload);
        Session::put('my_programs', $data['programs'] ?? []);
        Session::put('last_synced_at', now()->timestamp);

        // Jika role dari Portal Program adalah Super Admin atau Admin Program,
        // sinkronkan akun shadow lokal + delegasi program secara otomatis & login ke guard Auth.
        if (in_array($role, ['super_admin', 'admin_program'], true) && $email !== '') {
            $localUser = DB::transaction(function () use ($email, $name, $role, $userPayload) {
                $existing = User::whereRaw('LOWER(email) = ?', [$email])->first();

                if ($existing) {
                    $existing->update([
                        'name' => $name,
                        'role' => $role,
                    ]);
                    $user = $existing;
                } else {
                    $user = User::create([
                        'name' => $name,
                        'email' => $email,
                        'role' => $role,
                        'password' => Hash::make(Str::random(32)),
                    ]);
                }

                // Sinkronkan delegasi program dari Portal Program (khusus Admin Program)
                if ($role === 'admin_program' && array_key_exists('managed_program_ids', $userPayload) && is_array($userPayload['managed_program_ids'])) {
                    $managedIds = array_values(array_unique(array_map('intval', $userPayload['managed_program_ids'])));

                    AdminProgramAccess::where('user_id', $user->id)
                        ->whereNotIn('program_id', $managedIds ?: [-1])
                        ->delete();

                    foreach ($managedIds as $programId) {
                        AdminProgramAccess::firstOrCreate([
                            'user_id' => $user->id,
                            'program_id' => $programId,
                        ]);
                    }
                }

                return $user;
            });

            Auth::login($localUser, true);

            if ($role === 'super_admin') {
                return redirect()->route('superadmin.dashboard')->with('success', 'Selamat datang di Panel Super Admin LMS!');
            }

            return redirect()->route('adminprogram.dashboard')->with('success', 'Selamat datang di Panel Admin Program LMS!');
        }

        // Role user biasa (student): pastikan tidak mewarisi sesi admin & cabut role admin lama jika pernah diturunkan
        if (Auth::check()) {
            Auth::logout();
        }

        if ($email !== '') {
            $existingLocal = User::whereRaw('LOWER(email) = ?', [$email])->first();
            if ($existingLocal && in_array($existingLocal->role, ['super_admin', 'admin_program'], true)) {
                AdminProgramAccess::where('user_id', $existingLocal->id)->delete();
                $existingLocal->update(['role' => 'student']);
            }
        }

        return redirect()->route('dashboard')->with('success', $successMessage);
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
            return self::establishSessionFromMasterPayload($request, $response->json()['data'], 'Berhasil login ke LMS!');
        }

        return back()->with('error', $response->json()['message'] ?? 'Login gagal.')->withInput();
    }

    /**
     * Arahkan user ke Google OAuth melalui Portal Program (Master Identity)
     * agar akun Google (Peserta / Admin Program / Super Admin) kembali ke E-Learning via SSO.
     */
    public function redirectToGoogle()
    {
        $masterWebUrl = config('services.master.web_url', 'https://program.instituthijauindonesia.or.id');

        return redirect()->away(rtrim($masterWebUrl, '/') . '/auth/google?intended=elearning');
    }

    /**
     * Terima one-time SSO token dari Portal Program (baik dari tombol E-Learning SSO
     * maupun dari Google Login), tukar via API server-to-server, dan simpan sesi + role lengkap.
     */
    public function ssoCallback(Request $request)
    {
        $token = (string) $request->query('token', '');

        if (strlen($token) !== 64) {
            if (Session::has('api_token') && Auth::check()) {
                return redirect()->route('dashboard');
            }
            return redirect()->route('login')->with('warning', 'Sesi SSO tidak ditemukan. Silakan login kembali.');
        }

        $apiUrl = config('services.master.api_url', rtrim(env('MASTER_API_URL', 'https://program.instituthijauindonesia.or.id/api'), '/'));

        try {
            $response = Http::withoutVerifying()->timeout(15)->post($apiUrl . '/sso/validate', [
                'token' => $token,
            ]);
        } catch (\Throwable $e) {
            Log::error('LMS SSO Validate Error: ' . $e->getMessage());
            if (Session::has('api_token') && Auth::check()) {
                return redirect()->route('dashboard');
            }
            return redirect()->route('login')->with('warning', 'Gagal memverifikasi sesi SSO ke Portal Program. Silakan coba lagi.');
        }

        if ($response->successful() && isset($response->json()['data']['token'], $response->json()['data']['user'])) {
            Session::put('_last_activity_at', now()->timestamp);
            Session::put('last_token_refreshed_at', now()->timestamp);
            return self::establishSessionFromMasterPayload($request, $response->json()['data'], 'Berhasil login ke LMS melalui SSO!');
        }

        // Jika token sudah terpakai (misal user refresh/back tab), cek apakah sesi aktif LMS masih valid
        if (Session::has('api_token') && Auth::check() && self::syncSessionFromMaster(true)) {
            return redirect()->route('dashboard');
        }

        $message = $response->json()['message'] ?? 'Sesi SSO tidak valid atau telah kedaluwarsa. Silakan login kembali.';
        return redirect()->route('login')->with('warning', $message);
    }

    /**
     * Perbarui token API Sanctum dari Portal selama pengguna masih aktif.
     */
    public static function refreshApiToken(): bool
    {
        $apiToken = Session::get('api_token');
        if (empty($apiToken)) {
            return false;
        }

        $apiUrl = config('services.master.api_url', rtrim(env('MASTER_API_URL', 'https://program.instituthijauindonesia.or.id/api'), '/'));

        try {
            $res = Http::withoutVerifying()
                ->timeout(8)
                ->withToken($apiToken)
                ->post($apiUrl . '/sso/refresh-token');

            if ($res->status() === 401) {
                Auth::logout();
                Session::invalidate();
                Session::regenerateToken();
                return false;
            }

            if ($res->successful() && isset($res->json()['data']['token'])) {
                $payload = $res->json('data');
                Session::put('api_token', $payload['token']);
                if (!empty($payload['user'])) {
                    Session::put('user', $payload['user']);
                }
                if (isset($payload['programs']) && is_array($payload['programs'])) {
                    Session::put('my_programs', $payload['programs']);
                }
                Session::put('last_token_refreshed_at', now()->timestamp);
                Session::put('last_synced_at', now()->timestamp);
                return true;
            }
        } catch (\Throwable $e) {
            Log::warning('LMS Refresh Token Warning: ' . $e->getMessage());
        }

        return false;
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
        $lastRefreshed = (int) Session::get('last_token_refreshed_at', 0);
        $hasPrograms = count(Session::get('my_programs', [])) > 0;
        $isProfileComplete = (bool) (Session::get('user')['is_profile_complete'] ?? false);

        // Auto-refresh API token bila sudah > 15 menit saat user aktif
        if ($lastRefreshed > 0 && (now()->timestamp - $lastRefreshed) >= 900) {
            self::refreshApiToken();
        }

        // Refresh otomatis jika: dipaksa, profil masih belum lengkap, daftar program kosong, atau > 5 menit
        if (!$force && $isProfileComplete && $hasPrograms && (now()->timestamp - $lastSynced) < 300) {
            return true;
        }

        $apiUrl = config('services.master.api_url', rtrim(env('MASTER_API_URL', 'https://program.instituthijauindonesia.or.id/api'), '/'));

        try {
            $programsRes = Http::withoutVerifying()
                ->timeout(5)
                ->withToken($apiToken)
                ->get($apiUrl . '/user/programs');

            if ($programsRes->status() === 401) {
                Auth::logout();
                Session::invalidate();
                Session::regenerateToken();
                return false;
            }

            if ($programsRes->successful() && is_array($programsRes->json('data'))) {
                Session::put('my_programs', $programsRes->json('data'));
            }

            $meRes = Http::withoutVerifying()
                ->timeout(5)
                ->withToken($apiToken)
                ->get($apiUrl . '/auth/me');

            if ($meRes->status() === 401) {
                Session::forget(['api_token', 'user', 'my_programs', 'admin_switched_user']);
                return false;
            }

            if ($meRes->successful() && is_array($meRes->json('data'))) {
                $me = $meRes->json('data');
                $currentUser = Session::get('user', []);
                Session::put('user', [
                    'id' => $me['id'] ?? ($currentUser['id'] ?? null),
                    'name' => $me['name'] ?? ($currentUser['name'] ?? ''),
                    'email' => $me['email'] ?? ($currentUser['email'] ?? ''),
                    'avatar' => $me['avatar'] ?? ($currentUser['avatar'] ?? null),
                    'role' => $me['role'] ?? ($currentUser['role'] ?? 'student'),
                    'roles' => $me['roles'] ?? ($currentUser['roles'] ?? []),
                    'managed_program_ids' => $me['managed_program_ids'] ?? ($currentUser['managed_program_ids'] ?? []),
                    'is_verified' => $me['is_verified'] ?? ($currentUser['is_verified'] ?? false),
                    'is_profile_complete' => $me['is_profile_complete'] ?? ($currentUser['is_profile_complete'] ?? true),
                    'profile_completion' => $me['profile_completion'] ?? ($currentUser['profile_completion'] ?? null),
                ]);
            }

            $statusRes = Http::withoutVerifying()
                ->timeout(5)
                ->withToken($apiToken)
                ->get($apiUrl . '/user/profile-status');

            if ($statusRes->successful() && is_array($statusRes->json('data'))) {
                $statusData = $statusRes->json('data');
                $updatedUser = Session::get('user', []);
                $updatedUser['is_profile_complete'] = (bool) ($statusData['is_complete'] ?? true);
                $updatedUser['profile_completion'] = $statusData;
                Session::put('user', $updatedUser);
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

    /**
     * Switch Admin (Super Admin / Admin Program) ke Mode Peserta (User Biasa).
     */
    public function switchToParticipant(Request $request)
    {
        if (!Auth::check() || (!Auth::user()->isSuperAdmin() && !Auth::user()->isAdminProgram())) {
            abort(403, 'Hanya Admin yang dapat menggunakan fitur switch mode.');
        }

        Session::put('view_as_participant', true);

        if (!Session::has('user')) {
            Session::put('user', [
                'id' => Auth::id(),
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'avatar' => Auth::user()->avatar,
            ]);
            Session::put('my_programs', Session::get('my_programs', []));
        }

        return redirect()->route('dashboard')->with('success', 'Beralih ke Mode User Biasa (Peserta). Anda dapat kembali ke Mode Admin kapan saja.');
    }

    /**
     * Kembalikan Admin dari Mode Peserta ke Panel Admin (Super Admin / Admin Program).
     */
    public function switchToAdmin()
    {
        if (!Auth::check() || (!Auth::user()->isSuperAdmin() && !Auth::user()->isAdminProgram())) {
            abort(403, 'Hanya Admin yang dapat kembali ke Mode Admin.');
        }

        Session::forget('view_as_participant');

        if (Auth::user()->isSuperAdmin()) {
            return redirect()->route('superadmin.dashboard')->with('success', 'Kembali ke Panel Super Admin.');
        }

        return redirect()->route('adminprogram.dashboard')->with('success', 'Kembali ke Panel Admin Program.');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();
        }

        Session::forget(['api_token', 'user', 'my_programs', 'last_synced_at']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
