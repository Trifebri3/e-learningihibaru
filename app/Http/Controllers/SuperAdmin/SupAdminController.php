<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AdminProgramAccess;
use App\Models\ActivityLog;
use App\Models\Complaint;
use Illuminate\Support\Facades\Http;

class SupAdminController extends Controller
{
    /**
     * Halaman Dashboard Super Admin
     */
    public function index()
    {
        if (!auth()->user()->isSuperAdmin()) abort(403);

        // 1. Hitung stats lokal
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin_program')->count();
        $totalDelegations = AdminProgramAccess::count();
        $totalComplaints = Complaint::count();
        $pendingComplaints = Complaint::where('status', 'pending')->count();

        // 2. Ambil data program untuk memetakan ID ke nama
        $programsMap = [];
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $progs = $response->json()['data'] ?? [];
                foreach ($progs as $p) {
                    $programsMap[$p['id']] = $p['name'] ?? $p['program_name'] ?? 'Program #' . $p['id'];
                }
            }
        } catch (\Exception $e) {
            // Abaikan jika API Master offline
        }

        // 3. Ambil log aktivitas terbaru
        $latestLogs = ActivityLog::orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($log) use ($programsMap) {
                $user = User::find($log->user_id);
                $log->user_name = $user ? $user->name : 'User #' . $log->user_id;
                $log->program_name = $programsMap[$log->program_id] ?? 'Program #' . $log->program_id;
                return $log;
            });

        // 4. Ambil pengaduan terbaru
        $latestComplaints = Complaint::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('superadmin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalDelegations',
            'totalComplaints',
            'pendingComplaints',
            'latestLogs',
            'latestComplaints'
        ));
    }

    /**
     * Halaman Manajemen Delegasi Admin Program
     */
    public function manageAdmins()
    {
        // Ambil data admin dari database lokal
        $admins = User::where('role', 'admin_program')
                      ->with('delegatedPrograms')
                      ->get();

        // Ambil data user biasa (student) yang bisa dijadikan admin program
        $nonAdmins = User::whereNotIn('role', ['admin_program', 'super_admin'])
                         ->orderBy('name', 'asc')
                         ->get();

        // 2. Ambil data nama program dari API Master
        $masterPrograms = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                // Ubah menjadi Laravel Collection agar mudah difilter di Blade
                $masterPrograms = collect($response->json()['data']);
            }
        } catch (\Exception $e) {
            // Abaikan jika API mati, view akan menangani secara gracefully
        }

        // 3. Kirim data tersebut ke view
        return view('superadmin.admins.index', compact('admins', 'masterPrograms', 'nonAdmins'));
    }

    /**
     * Jadikan Pengguna yang Sudah Ada Sebagai Admin Program (Promosi)
     */
    public function promoteUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);

        if (!str_ends_with(strtolower(trim($user->email)), '@instituthijauindonesia.or.id')) {
            return back()->with('error', 'Akun Admin Program wajib menggunakan email resmi @instituthijauindonesia.or.id.');
        }

        $user->update(['role' => 'admin_program']);

        return back()->with('success', 'Pengguna ' . $user->name . ' berhasil dijadikan Admin Program.');
    }

    /**
     * Buat Akun Admin Program Baru
     */
    public function createAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users',
                function ($attribute, $value, $fail) {
                    if (!str_ends_with(strtolower(trim((string) $value)), '@instituthijauindonesia.or.id')) {
                        $fail('Akun Admin Program wajib menggunakan email resmi @instituthijauindonesia.or.id.');
                    }
                },
            ],
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => strtolower(trim($request->email)),
            'password' => bcrypt($request->password),
            'role' => 'admin_program',
        ]);

        return back()->with('success', 'Akun Admin Program ' . $user->name . ' berhasil dibuat.');
    }

    /**
     * Turunkan Jabatan Admin Program Kembali Menjadi User Biasa (Demote)
     */
    public function demoteAdmin($id)
    {
        $user = User::findOrFail($id);
        
        // Hapus semua delegasi programnya terlebih dahulu
        AdminProgramAccess::where('user_id', $id)->delete();
        
        $user->update(['role' => 'student']);

        return back()->with('success', 'Peran ' . $user->name . ' telah dikembalikan menjadi User biasa.');
    }

    /**
     * Proses Simpan Delegasi Program ke Admin
     */
    public function storeDelegation(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'program_id' => 'required|integer', // Ini adalah ID Program dari Project A
        ]);

        $targetAdmin = User::findOrFail($request->user_id);
        if (!str_ends_with(strtolower(trim($targetAdmin->email)), '@instituthijauindonesia.or.id')) {
            return back()->with('error', 'Delegasi Admin Program hanya diizinkan untuk email resmi @instituthijauindonesia.or.id.');
        }

        // Cek agar tidak duplikat
        $exists = AdminProgramAccess::where('user_id', $request->user_id)
                                    ->where('program_id', $request->program_id)
                                    ->exists();

        if ($exists) {
            return back()->with('error', 'Program ID ' . $request->program_id . ' sudah didelegasikan ke admin ini.');
        }

        // Simpan delegasi
        AdminProgramAccess::create([
            'user_id' => $request->user_id,
            'program_id' => $request->program_id,
        ]);

        return back()->with('success', 'Delegasi program berhasil ditambahkan.');
    }

    /**
     * Proses Cabut/Hapus Delegasi
     */
    public function destroyDelegation($id)
    {
        $access = AdminProgramAccess::findOrFail($id);
        $access->delete();

        return back()->with('success', 'Hak akses admin untuk program tersebut berhasil dicabut.');
    }
}
