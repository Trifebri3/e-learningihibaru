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

        // Cek apakah ada 'api_token' di dalam session LMS (atau admin yang sedang switch ke mode peserta)
        if (!session()->has('api_token') && !$isSwitchedAdmin) {
            // Jika tidak ada (belum login), tendang kembali ke halaman login
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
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
