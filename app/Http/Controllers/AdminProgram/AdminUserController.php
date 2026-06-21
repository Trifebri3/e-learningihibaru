<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\{ActivityLog, UserProgramStatus};

class AdminUserController extends Controller
{
    /**
     * Tampilkan Daftar Peserta Program beserta Status Keaktifannya
     */
    public function index()
    {
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        // 1. Ambil data program yang dikelola dari Master API
        $programs = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $programs = collect($response->json()['data']);
            }
        } catch (\Exception $e) {
            // Abaikan
        }

        if ($manageableIds !== '*') {
            $programs = $programs->filter(function ($p) use ($manageableIds) {
                return in_array((int)$p['id'], $manageableIds);
            });
        }

        // 2. Ambil data peserta untuk setiap program
        $allParticipants = collect();
        foreach ($programs as $prog) {
            try {
                $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $prog['id'] . '/participants');
                if ($response->successful()) {
                    $list = collect($response->json()['data'])->map(function($p) use ($prog) {
                        $p['program_id'] = $prog['id'] ?? $prog['program_id'] ?? null;
                        $p['program_name'] = $prog['name'] ?? $prog['program_name'] ?? '';
                        return (object) $p;
                    });
                    $allParticipants = $allParticipants->merge($list);
                }
            } catch (\Exception $e) {
                // Abaikan kegagalan program tunggal
            }
        }

        // 3. Gabungkan dan kelompokkan berdasarkan ID Peserta
        $groupedUsers = [];
        foreach ($allParticipants as $p) {
            $userId = $p->id;
            if (!isset($groupedUsers[$userId])) {
                $groupedUsers[$userId] = [
                    'id' => $p->id,
                    'name' => $p->name,
                    'email' => $p->email ?? '-',
                    'nip' => $p->nip ?? $p->nomor_induk ?? $p->nomor_induk_pegawai ?? $p->username ?? '-',
                    'avatar' => $p->avatar ?? null,
                    'programs' => []
                ];
            }

            // Ambil status keaktifan lokal
            $statusEntry = UserProgramStatus::where('user_id', $p->id)
                ->where('program_id', $p->program_id)
                ->first();
            $status = $statusEntry ? $statusEntry->status : 'active';
            $reason = $statusEntry ? $statusEntry->reason : null;

            $groupedUsers[$userId]['programs'][] = [
                'id' => $p->program_id,
                'name' => $p->program_name,
                'status' => $status,
                'reason' => $reason
            ];
        }

        // 4. Proses Filter & Pencarian
        $searchQuery = request()->get('search');
        $programFilter = request()->get('program_id');
        $statusFilter = request()->get('status');

        if (!empty($searchQuery)) {
            $groupedUsers = array_filter($groupedUsers, function ($item) use ($searchQuery) {
                return str_contains(strtolower($item['name']), strtolower($searchQuery)) ||
                       str_contains(strtolower($item['nip'] ?? ''), strtolower($searchQuery));
            });
        }

        if (!empty($programFilter)) {
            $groupedUsers = array_filter($groupedUsers, function ($item) use ($programFilter) {
                return collect($item['programs'])->contains('id', (int) $programFilter);
            });
        }

        if (!empty($statusFilter)) {
            $groupedUsers = array_filter($groupedUsers, function ($item) use ($statusFilter) {
                return collect($item['programs'])->contains('status', $statusFilter);
            });
        }

        // Urutkan abjad secara default
        usort($groupedUsers, fn($a, $b) => strcmp($a['name'], $b['name']));

        // 5. Paginate Array untuk Keamanan Server
        $perPage = 15;
        $page = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage() ?: 1;
        $offset = ($page - 1) * $perPage;

        $currentPageItems = array_slice($groupedUsers, $offset, $perPage);
        $paginatedUsers = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageItems,
            count($groupedUsers),
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(), 'query' => request()->query()]
        );

        return view('adminprogram.users.index', [
            'users' => $paginatedUsers,
            'programs' => $programs
        ]);
    }

    /**
     * Tampilkan Detail Peserta & Log Aktivitas Belajar
     */
    public function show($userId)
    {
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        // 1. Ambil data program yang dikelola
        $programs = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $programs = collect($response->json()['data']);
            }
        } catch (\Exception $e) {}

        if ($manageableIds !== '*') {
            $programs = $programs->filter(function ($p) use ($manageableIds) {
                return in_array((int)$p['id'], $manageableIds);
            });
        }

        // 2. Cari data peserta di program yang dikelola
        $participant = null;
        $participantPrograms = [];

        foreach ($programs as $prog) {
            try {
                $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $prog['id'] . '/participants');
                if ($response->successful()) {
                    $found = collect($response->json()['data'])->firstWhere('id', (int)$userId);
                    if ($found) {
                        $found = (object) $found;
                        if (!$participant) {
                            $participant = $found;
                        }
                        
                        $statusEntry = UserProgramStatus::where('user_id', $userId)
                            ->where('program_id', $prog['id'])
                            ->first();
                        $status = $statusEntry ? $statusEntry->status : 'active';
                        $reason = $statusEntry ? $statusEntry->reason : null;

                        $participantPrograms[] = [
                            'id' => $prog['id'] ?? $prog['program_id'] ?? null,
                            'name' => $prog['name'] ?? $prog['program_name'] ?? '',
                            'status' => $status,
                            'reason' => $reason
                        ];
                    }
                }
            } catch (\Exception $e) {}
        }

        if (!$participant) {
            abort(404, 'Peserta tidak ditemukan atau Anda tidak memiliki hak kelola atas programnya.');
        }

        // Normalisasi NIP
        $participant->nip = $participant->nip ?? $participant->nomor_induk ?? $participant->nomor_induk_pegawai ?? $participant->username ?? '-';
        $participant->email = $participant->email ?? '-';

        // 3. Ambil Log Aktivitas untuk program-program yang dikelola
        $programIds = collect($participantPrograms)->pluck('id')->toArray();
        $logs = ActivityLog::where('user_id', $userId)
            ->whereIn('program_id', $programIds)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('adminprogram.users.show', compact('participant', 'participantPrograms', 'logs'));
    }
}
