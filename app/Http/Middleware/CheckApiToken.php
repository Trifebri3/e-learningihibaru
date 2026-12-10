<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckApiToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isSwitchedAdmin = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->isAdminProgram());

        // 1. Pembatasan sesi idle ketat (default 30 menit tidak aktif -> wajib login ulang)
        $idleTimeoutSeconds = (int) env('SESSION_IDLE_TIMEOUT', 1800);
        $lastActivityAt = (int) session()->get('_last_activity_at', 0);
        $now = now()->timestamp;

        if ((session()->has('api_token') || auth()->check()) && $idleTimeoutSeconds > 0 && $lastActivityAt > 0 && ($now - $lastActivityAt) >= $idleTimeoutSeconds) {
            \Illuminate\Support\Facades\Auth::logout();
            session()->invalidate();
            session()->regenerateToken();

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'code' => 401,
                    'message' => 'Sesi belajar Anda berakhir karena tidak ada aktivitas. Silakan login kembali.',
                    'redirect' => route('login'),
                ], 401);
            }

            return redirect()->route('login')->with('warning', 'Sesi belajar Anda berakhir karena tidak ada aktivitas. Silakan masuk kembali.');
        }

        if (!$request->is('session/*', 'notifications/*')) {
            session()->put('_last_activity_at', $now);
        } elseif ($lastActivityAt === 0) {
            session()->put('_last_activity_at', $now);
        }

        // Cek apakah ada 'api_token' di dalam session LMS (atau admin yang sedang switch ke mode peserta)
        if (!session()->has('api_token') && !$isSwitchedAdmin) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'code' => 401,
                    'message' => 'Sesi Anda telah berakhir. Silakan login kembali.',
                    'redirect' => route('login'),
                ], 401);
            }
            return redirect()->route('login')->with('warning', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        // Jika data pendaftaran di Portal Program belum lengkap, blokir akses halaman belajar & arahkan ke dashboard blocker
        if (
            !$isSwitchedAdmin
            && session()->has('user')
            && array_key_exists('is_profile_complete', session('user'))
            && !session('user')['is_profile_complete']
            && !$request->routeIs('dashboard', 'session.sync', 'logout', 'mode.switch.admin')
        ) {
            return redirect()->route('dashboard');
        }

        // Jika ada tokennya, izinkan lanjut
        return $next($request);
    }
}
