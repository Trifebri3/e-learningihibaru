<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Complaint;
use App\Models\User;
use App\Services\CareClientService;
use App\Mail\ComplaintSubmittedMail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ParticipantComplaintController extends Controller
{
    /**
     * Tampilkan Riwayat Pengaduan & Form
     */
    public function index()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $complaints = Complaint::where('user_id', $user['id'])
            ->latest()
            ->get();

        $enrolledPrograms = session('my_programs', []);

        return view('participant.complaints.index', compact('complaints', 'enrolledPrograms'));
    }

    /**
     * Simpan Pengaduan Baru & Kirim Email Otomatis
     */
    public function store(Request $request)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $request->validate([
            'type' => 'required|in:IT,PROGRAM,PELANGGARAN,LAINNYA',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'evidence_link' => 'nullable|string',
            'program_id' => 'required_if:type,PROGRAM,PELANGGARAN|nullable|integer',
            'offender_name' => 'nullable|string|max:255',
        ]);

        $programId = null;
        $programName = null;
        $nomorInduk = null; // 1. Siapkan variabel penampung nomor induk

        if (in_array($request->type, ['PROGRAM', 'PELANGGARAN']) && $request->program_id) {
            $programId = (int) $request->program_id;
            $myPrograms = collect(session('my_programs', []));
            $foundProgram = $myPrograms->firstWhere('program_id', $programId);
            
            if ($foundProgram) {
                $programName = $foundProgram['program_name'];
                // 2. Ambil nilai nomor_induk (final_id_number) dari program yang dipilih
                $nomorInduk = $foundProgram['nomor_induk'] ?? $foundProgram['nip'] ?? $foundProgram['nomor_induk_pegawai'] ?? $foundProgram['username'] ?? null;
            } else {
                $programName = 'Program Pembelajaran';
            }
        }

        // Fallback: Ambil dari data user di session jika masih null
        $nomorInduk = $nomorInduk ?? $user['nip'] ?? $user['nomor_induk'] ?? $user['nomor_induk_pegawai'] ?? $user['username'] ?? null;

        $evidenceLink = $request->evidence_link;
        if ($evidenceLink && !preg_match("~^(?:f|ht)tps?://~i", $evidenceLink)) {
            $evidenceLink = "http://" . $evidenceLink;
        }

        // 3. Simpan ke database lokal bersama user_nip
        $complaint = Complaint::create([
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'user_nip' => $nomorInduk, // <-- MASUKKAN DI SINI (Pastikan langkah ALTER TABLE & $fillable di atas sudah dilakukan)
            'type' => $request->type,
            'offender_name' => $request->type === 'PELANGGARAN' ? $request->offender_name : null,
            'program_id' => $programId,
            'program_name' => $programName,
            'subject' => $request->subject,
            'content' => $request->content,
            'evidence_link' => $evidenceLink,
            'status' => 'pending',
        ]);

        // 2. Logika Routing Email (End-to-End)
        $officialMail = env('OFFICIAL_MAIL', 'official@instituthijauindonesia.or.id');
        $recipientEmails = [];

        if ($request->type === 'IT') {
            $recipientEmails[] = 'trifebriansah321@gmail.com';
        } elseif (in_array($request->type, ['PROGRAM', 'PELANGGARAN'])) {
            // Cari seluruh Admin Program yang didelegasikan mengelola program_id ini
            $programAdmins = User::whereHas('delegatedPrograms', function ($q) use ($programId) {
                $q->where('program_id', $programId);
            })->pluck('email')->toArray();

            if (!empty($programAdmins)) {
                $recipientEmails = $programAdmins;
            } else {
                // Fallback jika program tersebut belum memiliki admin delegated
                $recipientEmails[] = $officialMail;
            }
        } else {
            // LAINNYA / Fallback
            $recipientEmails[] = $officialMail;
        }

        // 3. Kirim Email Otomatis (Gunakan try-catch agar tidak merusak flow web jika setting SMTP error)
        try {
            // Kirim ke Admin terkait
            Mail::to($recipientEmails)->send(new ComplaintSubmittedMail($complaint));

            // Kirim salinan CC konfirmasi ke Peserta
            Mail::to($complaint->user_email)->send(new ComplaintSubmittedMail($complaint));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email pengaduan: ' . $e->getMessage());
        }

        // 3.5 Teruskan salinan pengaduan secara senyap ke CARE (Centralized Service Gateway)
        try {
            if (!app()->runningUnitTests()) {
                CareClientService::submitTicket([
                    'source' => 'elearning',
                    'service_type' => strtoupper($request->type) === 'IT' ? 'technical_support' : (in_array(strtoupper($request->type), ['PROGRAM', 'PELANGGARAN']) ? 'complaint' : 'consultation'),
                    'subject' => $request->subject,
                    'description' => $request->content,
                    'user' => [
                        'external_id' => 'EL-' . $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                    ],
                    'context' => [
                        'platform' => 'E-Learning',
                        'legacy_complaint_id' => $complaint->id,
                        'type' => $request->type,
                        'program_id' => $programId,
                        'program_name' => $programName,
                        'evidence_link' => $evidenceLink,
                    ],
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Forwarding pengaduan ke CARE dilewati: ' . $e->getMessage());
        }

        return redirect()->route('participant.complaints.index')
                         ->with('success', 'Pengaduan Anda telah terdaftar dan email notifikasi berhasil dikirim!');
    }
}