<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseClass;
use App\Models\Attendance;
use App\Models\AttendanceRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http; // Wajib untuk tembak API Master

class AttendanceController extends Controller
{
    private function verifyOwnership($courseClass)
    {
        $manageableIds = Auth::user()->getManageableProgramIds();
        if ($manageableIds !== '*' && !in_array($courseClass->program_id, $manageableIds)) {
            abort(403, 'Akses Ditolak: Anda tidak mengelola program dari kelas ini.');
        }
    }

    public function index(Request $request, $classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $query = Attendance::withCount('records')
            ->where('course_class_id', $classId);

        // Search filter
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Status filter (open/closed)
        if ($request->filled('status')) {
            $now = now();
            if ($request->status === 'open') {
                $query->where('open_time', '<=', $now)
                      ->whereRaw('DATE_ADD(open_time, INTERVAL duration_minutes MINUTE) >= ?', [$now]);
            } elseif ($request->status === 'closed') {
                $query->where(function($q) use ($now) {
                    $q->where('open_time', '>', $now)
                      ->orWhereRaw('DATE_ADD(open_time, INTERVAL duration_minutes MINUTE) < ?', [$now]);
                });
            }
        }

        $attendances = $query->orderBy('open_time', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('adminprogram.attendances.index', compact('courseClass', 'attendances'));
    }

    public function create($classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        return view('adminprogram.attendances.create', compact('courseClass'));
    }

    public function store(Request $request, $classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:click,token,form',
            'open_time' => 'required|date',
            'duration_minutes' => 'required|integer|min:1',
            'token_code' => 'required_if:type,token|nullable|string|max:50',
        ]);

        $formSchema = null;
        if ($request->type === 'form' && $request->has('form_schema')) {
            $formSchema = array_values($request->form_schema);
        } elseif ($request->type === 'token' && $request->has('token_include_form') && $request->has('form_schema')) {
            $formSchema = array_values($request->form_schema);
        }

        Attendance::create([
            'course_class_id' => $courseClass->id,
            'title' => $request->title,
            'type' => $request->type,
            'token_code' => $request->type === 'token' ? $request->token_code : null,
            'form_schema' => $formSchema,
            'open_time' => $request->open_time,
            'duration_minutes' => $request->duration_minutes,
        ]);

        return redirect()->route('adminprogram.classes.attendances.index', $classId)
                         ->with('success', 'Sesi presensi berhasil dibuat!');
    }

    public function edit($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $attendance = Attendance::findOrFail($id);
        return view('adminprogram.attendances.edit', compact('courseClass', 'attendance'));
    }

    public function update(Request $request, $classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $attendance = Attendance::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:click,token,form',
            'open_time' => 'required|date',
            'duration_minutes' => 'required|integer|min:1',
            'token_code' => 'required_if:type,token|nullable|string|max:50',
        ]);

        $formSchema = null;
        if ($request->type === 'form' && $request->has('form_schema')) {
            $formSchema = array_values($request->form_schema);
        } elseif ($request->type === 'token' && $request->has('token_include_form') && $request->has('form_schema')) {
            $formSchema = array_values($request->form_schema);
        }

        $attendance->update([
            'title' => $request->title,
            'type' => $request->type,
            'token_code' => $request->type === 'token' ? $request->token_code : null,
            'form_schema' => $formSchema,
            'open_time' => $request->open_time,
            'duration_minutes' => $request->duration_minutes,
        ]);

        return redirect()->route('adminprogram.classes.attendances.index', $classId)
                         ->with('success', 'Pengaturan sesi presensi berhasil diperbarui!');
    }

    public function show(Request $request, $classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $attendance = Attendance::findOrFail($id);

        // Ambil data peserta dari API Master
        $participants = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $courseClass->program_id . '/participants');
            if ($response->successful()) {
                $participants = collect($response->json()['data'])->map(fn($item) => (object) $item);
            }
        } catch (\Exception $e) {
            // Fallback jika API Master gagal
        }

        // Ambil records untuk sesi ini
        $records = AttendanceRecord::where('attendance_id', $attendance->id)->get()->keyBy('user_id');

        // Gabungkan data peserta dengan record kehadiran
        $participantsData = $participants->map(function($p) use ($records) {
            $record = $records->get($p->id);
            return (object) [
                'id' => $p->id,
                'name' => $p->name,
                'nip' => $p->nip ?? $p->nomor_induk ?? $p->nomor_induk_pegawai ?? $p->username ?? '-',
                'record' => $record,
            ];
        });

        // Sort data peserta berdasarkan nama
        $participantsData = $participantsData->sortBy('name');

        // Filter search query (nama atau NIP)
        if ($request->filled('q')) {
            $search = strtolower($request->q);
            $participantsData = $participantsData->filter(function($p) use ($search) {
                return str_contains(strtolower($p->name), $search) || str_contains(strtolower($p->nip), $search);
            });
        }

        // Filter status kehadiran
        if ($request->filled('status')) {
            $status = $request->status;
            $participantsData = $participantsData->filter(function($p) use ($status) {
                if ($status === 'present') {
                    return !is_null($p->record);
                } elseif ($status === 'absent') {
                    return is_null($p->record);
                }
                return true;
            });
        }

        // Paginate secara manual
        $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $currentItems = $participantsData->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginatedParticipants = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $participantsData->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath()]
        );
        $paginatedParticipants->withQueryString();

        // Overwrite variables untuk view
        $participantsData = $paginatedParticipants;

        return view('adminprogram.attendances.show', compact('courseClass', 'attendance', 'participantsData'));
    }

    public function destroy($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        Attendance::findOrFail($id)->delete();
        return back()->with('success', 'Sesi presensi berhasil dihapus.');
    }

    /**
     * PRIVATE LOGIC: Mengambil dan Menghitung Rekap Data (Digunakan untuk PDF & Excel)
     */
    private function getRecapData($courseClass)
    {
        $attendances = Attendance::where('course_class_id', $courseClass->id)->orderBy('open_time', 'asc')->get();
        $totalSessions = $attendances->count();

        if ($totalSessions === 0) {
            return ['error' => 'Tidak ada sesi presensi untuk direkap.'];
        }

        // AMBIL DATA PESERTA VIA API KE MASTER SYSTEM (Project A)
        $participants = collect();
        try {
            // Catatan: Pastikan endpoint /api/programs/{id}/participants sudah Anda buat di Project A
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $courseClass->program_id . '/participants');

            if ($response->successful()) {
                $participants = collect($response->json()['data'])->map(function($item) {
                    return (object) $item; // Ubah array jadi object
                });
            } else {
                return ['error' => 'Gagal mengambil data peserta dari API Master System.'];
            }
        } catch (\Exception $e) {
            return ['error' => 'Koneksi ke Master System terputus: ' . $e->getMessage()];
        }

        $allRecords = AttendanceRecord::whereIn('attendance_id', $attendances->pluck('id'))
                                      ->get()
                                      ->groupBy('user_id');

        $recapData = [];
        foreach ($participants as $participant) {
            $userRecords = $allRecords->get($participant->id, collect());
            $attendedCount = $userRecords->count();
            $percentage = ($attendedCount / $totalSessions) * 100;

            if ($percentage == 100) $statusText = 'Hadir Penuh';
            elseif ($percentage > 0) $statusText = 'Hadir Sebagian';
            else $statusText = 'Tidak Hadir';

            $sessionDetails = [];
            foreach ($attendances as $session) {
                $sessionDetails[$session->id] = $userRecords->where('attendance_id', $session->id)->isNotEmpty();
            }

            $recapData[] = [
                'name' => $participant->name,
                'nip' => $participant->nip, // NOMOR INDUK AMAN!
                'attended_count' => $attendedCount,
                'percentage' => round($percentage, 2),
                'status_text' => $statusText,
                'session_details' => $sessionDetails,
            ];
        }

        usort($recapData, fn($a, $b) => strcmp($a['name'], $b['name']));

        return [
            'attendances' => $attendances,
            'totalSessions' => $totalSessions,
            'recapData' => $recapData,
        ];
    }

    /**
     * GENERATE PDF
     */
    public function recapPdf($classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $data = $this->getRecapData($courseClass);
        if (isset($data['error'])) return back()->with('error', $data['error']);

        $pdf = Pdf::loadView('adminprogram.attendances.pdf', [
            'courseClass' => $courseClass,
            'attendances' => $data['attendances'],
            'totalSessions' => $data['totalSessions'],
            'recapData' => $data['recapData'],
        ])->setPaper('A4', 'landscape');

        return $pdf->stream('Rekap_Kehadiran_' . \Str::slug($courseClass->title) . '.pdf');
    }

    /**
     * GENERATE EXCEL (CSV)
     */
public function recapExcel($classId)
{
    $courseClass = CourseClass::findOrFail($classId);
    $this->verifyOwnership($courseClass);

    $data = $this->getRecapData($courseClass);
    if (isset($data['error'])) return back()->with('error', $data['error']);

    $fileName = 'Rekap_Kehadiran_' . \Str::slug($courseClass->title) . '.csv';

    $headers = [
        "Content-type"        => "text/csv; charset=UTF-8", // Ditambahkan charset UTF-8
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    // Header Kolom Excel
    $columns = ['NO', 'NOMOR INDUK', 'NAMA LENGKAP'];
    foreach ($data['attendances'] as $idx => $session) {
        $columns[] = 'SESI ' . ($idx + 1) . ' (' . \Carbon\Carbon::parse($session->open_time)->format('d/m') . ')';
    }
    $columns[] = 'TOTAL HADIR';
    $columns[] = 'PERSENTASE';
    $columns[] = 'STATUS';

    $callback = function() use($data, $columns) {
        $file = fopen('php://output', 'w');

        // Fix issue karakter aneh di Excel (BOM UTF-8)
        fputs($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Ditambahkan delimiter ";" agar otomatis rapi jadi kolom tabel di Excel
        fputcsv($file, $columns, ';'); 

        $no = 1;
        foreach ($data['recapData'] as $row_data) {
            // Bersihkan nama dari kemungkinan karakter enter atau tab tersembunyi
            $cleanName = str_replace(["\r", "\n", "\t"], ' ', $row_data['name']);

            $row = [
                $no++,
                $row_data['nip'] ?? '-', 
                $cleanName
            ];

            // Ceklis Hadir per sesi
            foreach ($data['attendances'] as $session) {
                $row[] = $row_data['session_details'][$session->id] ? 'Hadir' : 'Alpa';
            }

            $row[] = $row_data['attended_count'];
            $row[] = $row_data['percentage'] . '%';
            $row[] = $row_data['status_text'];

            // Ditambahkan delimiter ";" untuk baris data juga
            fputcsv($file, $row, ';'); 
        }
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

    /**
     * EXPORT SESSION PDF (Dengan Jawaban Formulir)
     */
    public function exportSessionPdf($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $attendance = Attendance::findOrFail($id);

        // Ambil data peserta dari API Master
        $participants = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $courseClass->program_id . '/participants');
            if ($response->successful()) {
                $participants = collect($response->json()['data'])->map(fn($item) => (object) $item);
            }
        } catch (\Exception $e) {
            // Fallback jika API Master gagal
        }

        // Ambil records untuk sesi ini
        $records = AttendanceRecord::where('attendance_id', $attendance->id)->get()->keyBy('user_id');

        // Gabungkan data peserta dengan record kehadiran
        $participantsData = $participants->map(function($p) use ($records) {
            $record = $records->get($p->id);
            return (object) [
                'id' => $p->id,
                'name' => $p->name,
                'nip' => $p->nip ?? $p->nomor_induk ?? $p->nomor_induk_pegawai ?? $p->username ?? '-',
                'record' => $record,
            ];
        })->sortBy('name');

        $pdf = Pdf::loadView('adminprogram.attendances.session_pdf', [
            'courseClass' => $courseClass,
            'attendance' => $attendance,
            'participantsData' => $participantsData,
        ]);

        // Jika ada formulir, gunakan landscape agar muat kolom jawabannya
        if (is_array($attendance->form_schema) && count($attendance->form_schema) > 0) {
            $pdf->setPaper('A4', 'landscape');
        } else {
            $pdf->setPaper('A4', 'portrait');
        }

        return $pdf->stream('Rekap_Sesi_Kehadiran_' . \Str::slug($attendance->title) . '.pdf');
    }

    /**
     * EXPORT SESSION EXCEL/CSV (Dengan Jawaban Formulir)
     */
   public function exportSessionExcel($classId, $id)
{
    $courseClass = CourseClass::findOrFail($classId);
    $this->verifyOwnership($courseClass);
    $attendance = Attendance::findOrFail($id);

    // Ambil data peserta dari API Master
    $participants = collect();
    try {
        $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $courseClass->program_id . '/participants');
        if ($response->successful()) {
            $participants = collect($response->json()['data'])->map(fn($item) => (object) $item);
        }
    } catch (\Exception $e) {
        // Fallback jika API Master gagal
    }

    // Ambil records untuk sesi ini
    $records = AttendanceRecord::where('attendance_id', $attendance->id)->get()->keyBy('user_id');

    // Gabungkan data peserta dengan record kehadiran
    $participantsData = $participants->map(function($p) use ($records) {
        $record = $records->get($p->id);
        return (object) [
            'id' => $p->id,
            'name' => $p->name,
            'nip' => $p->nip ?? $p->nomor_induk ?? $p->nomor_induk_pegawai ?? $p->username ?? '-',
            'record' => $record,
        ];
    })->sortBy('name');

    $fileName = 'Rekap_Sesi_Kehadiran_' . \Str::slug($attendance->title) . '.csv';

    $headers = [
        "Content-type"        => "text/csv; charset=UTF-8", // Ditambahkan charset UTF-8
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    // Header Kolom
    $columns = ['NO', 'NOMOR INDUK', 'NAMA LENGKAP', 'STATUS KEHADIRAN', 'WAKTU ABSEN'];
    $hasForm = is_array($attendance->form_schema) && count($attendance->form_schema) > 0;
    
    if ($hasForm) {
        foreach ($attendance->form_schema as $field) {
            $questionText = $field['question'] ?? $field['label'] ?? 'PERTANYAAN';
            // Bersihkan text pertanyaan dari karakter enter/tab agar header tetap sebaris
            $columns[] = strtoupper(str_replace(["\r", "\n", "\t"], ' ', $questionText));
        }
    }

    $callback = function() use($participantsData, $columns, $hasForm, $attendance) {
        $file = fopen('php://output', 'w');

        // Fix BOM UTF-8
        fputs($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Ditambahkan delimiter ";" agar otomatis rapi jadi kolom tabel di Excel
        fputcsv($file, $columns, ';');

        $no = 1;
        foreach ($participantsData as $p) {
            $status = $p->record ? 'Hadir' : 'Alpa';
            $waktu = $p->record && $p->record->submitted_at 
                ? \Carbon\Carbon::parse($p->record->submitted_at)->format('d M Y, H:i') 
                : '-';

            // Bersihkan nama dari kemungkinan enter/tab tersembunyi
            $cleanName = str_replace(["\r", "\n", "\t"], ' ', $p->name);

            $row = [
                $no++,
                $p->nip,
                $cleanName,
                $status,
                $waktu
            ];

            if ($hasForm) {
                foreach ($attendance->form_schema as $sIdx => $field) {
                    $responseValue = $p->record && is_array($p->record->form_responses)
                        ? ($p->record->form_responses[$sIdx] ?? '-')
                        : '-';
                    
                    // Bersihkan teks jawaban user dari tombol enter/newline agar baris tabel tidak pecah berantakan
                    $row[] = str_replace(["\r", "\n", "\t"], ' ', $responseValue);
                }
            }

            // Ditambahkan delimiter ";" di sini juga
            fputcsv($file, $row, ';');
        }
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}
