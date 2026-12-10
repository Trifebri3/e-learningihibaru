<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Mail\ComplaintRespondedMail;
use App\Services\CareClientService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AdminComplaintController extends Controller
{
    /**
     * Helper Keamanan: Memastikan Admin Program hanya memproses pengaduan programnya
     */
    private function verifyOwnership($complaint)
    {
        $user = Auth::user();
        if ($user->isSuperAdmin()) {
            return; // Super Admin bebas akses semua
        }

        $manageableIds = $user->getManageableProgramIds();
        if (!in_array($complaint->type, ['PROGRAM', 'PELANGGARAN']) || !in_array($complaint->program_id, $manageableIds)) {
            abort(403, 'Akses Ditolak: Anda tidak berhak memproses pengaduan program ini.');
        }
    }

    /**
     * Tampilkan Daftar Pengaduan
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        if ($isSuperAdmin) {
            $complaints = Complaint::latest()->get();
            return view('superadmin.complaints.index', compact('complaints'));
        } else {
            $manageableIds = $user->getManageableProgramIds();
            $complaints = Complaint::whereIn('type', ['PROGRAM', 'PELANGGARAN'])
                ->whereIn('program_id', $manageableIds)
                ->latest()
                ->get();
            return view('adminprogram.complaints.index', compact('complaints'));
        }
    }

    /**
     * Tampilkan Detail Pengaduan
     */
    public function show($id)
    {
        $complaint = Complaint::findOrFail($id);
        $this->verifyOwnership($complaint);

        $user = Auth::user();
        if ($user->isSuperAdmin()) {
            return view('superadmin.complaints.show', compact('complaint'));
        } else {
            return view('adminprogram.complaints.show', compact('complaint'));
        }
    }

    /**
     * Simpan Tanggapan Admin & Kirim Email ke Peserta
     */
    public function storeResponse(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $this->verifyOwnership($complaint);

        $request->validate([
            'admin_response' => 'required|string',
            'status' => 'required|in:processed,resolved',
        ]);

        $complaint->update([
            'admin_response' => $request->admin_response,
            'status' => $request->status,
            'responded_by' => Auth::id(),
            'responded_at' => now(),
        ]);

        // Kirim email tanggapan ke Peserta
        try {
            Mail::to($complaint->user_email)->send(new ComplaintRespondedMail($complaint));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email tanggapan pengaduan: ' . $e->getMessage());
        }

        // Sinkronisasi status & tanggapan ke CARE
        CareClientService::syncComplaintStatus($complaint->id, $request->status, $request->admin_response);

        // Redirect kembali berdasarkan login admin
        $routeName = Auth::user()->isSuperAdmin() ? 'superadmin.complaints.index' : 'adminprogram.complaints.index';

        return redirect()->route($routeName)->with('success', 'Tanggapan berhasil disimpan dan peserta telah dinotifikasi via email!');
    }

    /**
     * Buat Pengaduan Baru oleh Admin (CRUD Create)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|max:255',
            'type' => 'required|in:IT,PROGRAM,PELANGGARAN,LAINNYA',
            'program_id' => 'nullable|integer',
            'program_name' => 'nullable|string|max:255',
            'offender_name' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'evidence_link' => 'nullable|string|max:1000',
        ]);

        if (!Auth::user()->isSuperAdmin()) {
            $manageableIds = Auth::user()->getManageableProgramIds();
            if (!empty($validated['program_id']) && !in_array((int) $validated['program_id'], $manageableIds, true)) {
                abort(403, 'Akses Ditolak.');
            }
        }

        $complaint = Complaint::create([
            'user_id' => Auth::id() ?? 0,
            'user_name' => $validated['user_name'],
            'user_email' => $validated['user_email'],
            'type' => $validated['type'],
            'program_id' => $validated['program_id'] ?? null,
            'program_name' => $validated['program_name'] ?? null,
            'offender_name' => $validated['type'] === 'PELANGGARAN' ? ($validated['offender_name'] ?? null) : null,
            'subject' => $validated['subject'],
            'content' => $validated['content'],
            'evidence_link' => $validated['evidence_link'] ?? null,
            'status' => 'pending',
        ]);

        $routeName = Auth::user()->isSuperAdmin() ? 'superadmin.complaints.index' : 'adminprogram.complaints.index';
        return redirect()->route($routeName)->with('success', 'Pengaduan #' . $complaint->id . ' berhasil ditambahkan.');
    }

    /**
     * Perbarui Pengaduan (CRUD Update)
     */
    public function update(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $this->verifyOwnership($complaint);

        $validated = $request->validate([
            'type' => 'sometimes|in:IT,PROGRAM,PELANGGARAN,LAINNYA',
            'subject' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'status' => 'sometimes|in:pending,processed,resolved',
            'admin_response' => 'nullable|string',
        ]);

        if (!empty($validated['admin_response'])) {
            $validated['responded_by'] = Auth::id();
            $validated['responded_at'] = $complaint->responded_at ?? now();
        }

        $complaint->update($validated);
        CareClientService::syncComplaintStatus($complaint->id, $complaint->status, $validated['admin_response'] ?? null);

        $routeName = Auth::user()->isSuperAdmin() ? 'superadmin.complaints.index' : 'adminprogram.complaints.index';
        return redirect()->route($routeName)->with('success', 'Data pengaduan berhasil diperbarui.');
    }

    /**
     * Hapus Pengaduan (CRUD Delete)
     */
    public function destroy($id)
    {
        $complaint = Complaint::findOrFail($id);
        $this->verifyOwnership($complaint);
        $complaint->delete();

        $routeName = Auth::user()->isSuperAdmin() ? 'superadmin.complaints.index' : 'adminprogram.complaints.index';
        return redirect()->route($routeName)->with('success', 'Data pengaduan berhasil dihapus.');
    }

    /**
     * EXPORT PDF
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        if ($isSuperAdmin) {
            $complaints = Complaint::latest()->get();
        } else {
            $manageableIds = $user->getManageableProgramIds();
            $complaints = Complaint::whereIn('type', ['PROGRAM', 'PELANGGARAN'])
                ->whereIn('program_id', $manageableIds)
                ->latest()
                ->get();
        }

        // Fetch participant NIP mapping from Master API to support legacy complaints
        $userNipMap = [];
        $programIds = $complaints->pluck('program_id')->filter()->unique();
        foreach ($programIds as $pid) {
            try {
                $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                    ->get(env('MASTER_API_URL') . '/programs/' . $pid . '/participants');
                if ($response->successful()) {
                    $participants = $response->json()['data'] ?? [];
                    foreach ($participants as $p) {
                        $pId = $p['id'] ?? null;
                        $pNip = $p['nip'] ?? $p['nomor_induk'] ?? $p['nomor_induk_pegawai'] ?? $p['username'] ?? null;
                        if ($pId && $pNip) {
                            $userNipMap[$pId] = $pNip;
                        }
                    }
                }
            } catch (\Exception $e) {
                // Ignore API failures and proceed with DB values
            }
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('adminprogram.complaints.pdf', [
            'complaints' => $complaints,
            'userNipMap' => $userNipMap,
        ])->setPaper('A4', 'landscape');

        return $pdf->stream('Laporan_Pengaduan_LMS_' . date('Ymd_His') . '.pdf');
    }

    /**
     * EXPORT CSV
     */
    public function exportCsv(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->isSuperAdmin();

        if ($isSuperAdmin) {
            $complaints = Complaint::latest()->get();
        } else {
            $manageableIds = $user->getManageableProgramIds();
            $complaints = Complaint::whereIn('type', ['PROGRAM', 'PELANGGARAN'])
                ->whereIn('program_id', $manageableIds)
                ->latest()
                ->get();
        }

        $fileName = 'Laporan_Pengaduan_LMS_' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        // Header kolom Excel
        $columns = ['NO', 'TANGGAL MASUK', 'NOMOR INDUK', 'PENGIRIM NAMA', 'PENGIRIM EMAIL', 'TIPE', 'PROGRAM TERKAIT', 'NAMA PELAKU', 'SUBJEK', 'RINCIAN KELUHAN', 'STATUS KEADAAN', 'TANGGAPAN ADMIN', 'TANGGAL TANGGAPAN'];

        // Fetch participant NIP mapping from Master API to support legacy complaints
        $userNipMap = [];
        $programIds = $complaints->pluck('program_id')->filter()->unique();
        foreach ($programIds as $pid) {
            try {
                $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                    ->get(env('MASTER_API_URL') . '/programs/' . $pid . '/participants');
                if ($response->successful()) {
                    $participants = $response->json()['data'] ?? [];
                    foreach ($participants as $p) {
                        $pId = $p['id'] ?? null;
                        $pNip = $p['nip'] ?? $p['nomor_induk'] ?? $p['nomor_induk_pegawai'] ?? $p['username'] ?? null;
                        if ($pId && $pNip) {
                            $userNipMap[$pId] = $pNip;
                        }
                    }
                }
            } catch (\Exception $e) {
                // Ignore API failures and proceed with DB values
            }
        }

        $callback = function() use($complaints, $columns, $userNipMap) {
            $file = fopen('php://output', 'w');
            
            // Fix issue karakter aneh di Excel (BOM UTF-8)
            fputs($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Gunakan delimiter ";" agar otomatis jadi tabel kolom yang rapi di Excel
            fputcsv($file, $columns, ';');

            $no = 1;
            foreach ($complaints as $c) {
                $cleanContent = str_replace(["\r", "\n", "\t"], ' ', $c->content);
                $cleanResponse = str_replace(["\r", "\n", "\t"], ' ', $c->admin_response ?? '-');

                // Mengambil nomor induk. Kita coba cek $c->user_nip, jika tidak ada pakai $c->nip atau alternatifnya
                $nomorInduk = !empty($c->user_nip) 
                    ? $c->user_nip 
                    : ($userNipMap[$c->user_id] ?? $c->nip ?? $c->user_id_number ?? '-');

                $row = [
                    $no++,
                    $c->created_at->format('Y-m-d H:i:s'),
                    $nomorInduk, // <-- Nomor Induk yang sudah dipastikan terpanggil
                    $c->user_name,
                    $c->user_email,
                    $c->type,
                    $c->program_name ?? '-',
                    $c->offender_name ?? '-',
                    $c->subject,
                    $cleanContent,
                    strtoupper($c->status),
                    $cleanResponse,
                    $c->responded_at ? $c->responded_at->format('Y-m-d H:i:s') : '-'
                ];

                // Gunakan delimiter ";" di sini juga
                fputcsv($file, $row, ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
