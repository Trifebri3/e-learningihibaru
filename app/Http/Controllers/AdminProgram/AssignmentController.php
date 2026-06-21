<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseClass;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class AssignmentController extends Controller
{
    /**
     * Helper: Validasi Kepemilikan Kelas
     */
    private function verifyOwnership($courseClass)
    {
        $manageableIds = Auth::user()->getManageableProgramIds();
        if ($manageableIds !== '*' && !in_array($courseClass->program_id, $manageableIds)) {
            abort(403, 'Akses Ditolak: Anda tidak mengelola program dari kelas ini.');
        }
    }

    /**
     * 1. INDEX: Daftar Tugas
     */
    public function index($classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $assignments = Assignment::withCount('submissions')
            ->where('course_class_id', $classId)
            ->orderBy('due_date', 'desc')
            ->get();

        return view('adminprogram.assignments.index', compact('courseClass', 'assignments'));
    }

    /**
     * 2. CREATE: Form Buat Tugas Baru
     */
    public function create($classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        return view('adminprogram.assignments.create', compact('courseClass'));
    }

    /**
     * 3. STORE: Simpan Tugas & Schema JSON
     */
    public function store(Request $request, $classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'due_date' => 'required|date',
            'attachment' => 'nullable|file|max:5120', // Maksimal 5MB untuk lampiran soal
            'schema' => 'required|array', // Format tugas yang diminta
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('assignment_attachments', 'public');
        }

        // Susun JSON Schema pengumpulan
        $submissionSchema = [];
        foreach ($request->schema as $item) {
            $submissionSchema[] = [
                'id' => 'req-' . uniqid(),
                'type' => $item['type'], // 'file', 'link', atau 'text'
                'label' => $item['label'],
                'is_required' => isset($item['is_required']) ? true : false,
            ];
        }

        Assignment::create([
            'course_class_id' => $courseClass->id,
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'attachment_path' => $attachmentPath,
            'submission_schema' => $submissionSchema,
        ]);

        return redirect()->route('adminprogram.classes.assignments.index', $classId)
                         ->with('success', 'Tugas baru berhasil diterbitkan!');
    }

    /**
     * 4. EDIT & UPDATE (Abaikan detail panjang di jawaban ini, konsepnya persis seperti Store dengan cek Storage::delete)
     * (Untuk mempersingkat, bisa di-clone dari metode store nanti)
     */
    public function destroy($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $assignment = Assignment::findOrFail($id);

        // Hapus file lampiran tugas jika ada
        if ($assignment->attachment_path) {
            Storage::disk('public')->delete($assignment->attachment_path);
        }

        // Hapus file-file yang sudah diunggah oleh peserta dari Storage Server
        $submissions = AssignmentSubmission::where('assignment_id', $id)->get();
        foreach ($submissions as $sub) {
            if (is_array($sub->submitted_data)) {
                foreach ($sub->submitted_data as $answer) {
                    if ($answer['type'] === 'file' && isset($answer['file_path'])) {
                        Storage::disk('public')->delete($answer['file_path']);
                    }
                }
            }
        }

        $assignment->delete();
        return back()->with('success', 'Tugas beserta file jawaban peserta berhasil dihapus bersih.');
    }

    /**
     * ==========================================
     * PANEL PENILAIAN (GRADING) & EXPORT DATA
     * ==========================================
     */

    /**
     * Menyiapkan Data Peserta & Nilai (Digunakan untuk Grading Panel, PDF, Excel)
     */
    private function getGradingData($courseClass, $assignment)
    {
        // 1. Ambil data peserta dari Master System (Project A)
        $participants = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $courseClass->program_id . '/participants');
            if ($response->successful()) {
                $participants = collect($response->json()['data'])->map(fn($item) => (object) $item);
            } else {
                return ['error' => 'Gagal mengambil data peserta dari API Master System.'];
            }
        } catch (\Exception $e) {
            return ['error' => 'Koneksi ke Master System terputus.'];
        }

        // 2. Ambil data submission untuk tugas ini
        $submissions = AssignmentSubmission::where('assignment_id', $assignment->id)
                            ->get()
                            ->keyBy('user_id'); // Jadikan user_id sebagai key array

        // 3. Mapping data
        $gradingData = [];
        foreach ($participants as $participant) {
            $sub = $submissions->get($participant->id);

            $gradingData[] = [
                'user_id' => $participant->id,
                'nip' => $participant->nip,
                'name' => $participant->name,
                'has_submitted' => $sub ? true : false,
                'submission_id' => $sub ? $sub->id : null,
                'submitted_at' => $sub ? $sub->submitted_at : null,
                'is_late' => $sub ? $sub->is_late : false,
                'score' => $sub ? $sub->score : null,
                'status' => $sub ? $sub->status : null,
                'feedback' => $sub ? $sub->feedback : null,
                'submitted_data' => $sub ? $sub->submitted_data : null,
            ];
        }

        // Urutkan alfabetis
        usort($gradingData, fn($a, $b) => strcmp($a['name'], $b['name']));

        return $gradingData;
    }

    /**
     * Tampilkan Halaman Penilaian (Daftar Peserta & Form Kasih Nilai)
     */
    public function grading($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $assignment = Assignment::findOrFail($id);

        $gradingData = $this->getGradingData($courseClass, $assignment);
        if (isset($gradingData['error'])) return back()->with('error', $gradingData['error']);

        // Filtering & Sorting
        $statusFilter = request()->get('status');
        $searchQuery = request()->get('search');
        $sortBy = request()->get('sort_by', 'name_asc');

        if (!empty($searchQuery)) {
            $gradingData = array_filter($gradingData, function ($item) use ($searchQuery) {
                return str_contains(strtolower($item['name']), strtolower($searchQuery)) ||
                       str_contains(strtolower($item['nip'] ?? ''), strtolower($searchQuery));
            });
        }

        if (!empty($statusFilter)) {
            $gradingData = array_filter($gradingData, function ($item) use ($statusFilter) {
                if ($statusFilter === 'pending') {
                    return !$item['has_submitted'];
                }
                return $item['status'] === $statusFilter;
            });
        }

        usort($gradingData, function ($a, $b) use ($sortBy) {
            switch ($sortBy) {
                case 'name_desc':
                    return strcmp($b['name'], $a['name']);
                case 'score_desc':
                    return ($b['score'] ?? -1) <=> ($a['score'] ?? -1);
                case 'score_asc':
                    $scoreA = $a['score'] ?? 999;
                    $scoreB = $b['score'] ?? 999;
                    return $scoreA <=> $scoreB;
                case 'submitted_desc':
                    $timeA = $a['submitted_at'] ? strtotime($a['submitted_at']) : 0;
                    $timeB = $b['submitted_at'] ? strtotime($b['submitted_at']) : 0;
                    return $timeB <=> $timeA;
                case 'submitted_asc':
                    $timeA = $a['submitted_at'] ? strtotime($a['submitted_at']) : 9999999999;
                    $timeB = $b['submitted_at'] ? strtotime($b['submitted_at']) : 9999999999;
                    return $timeA <=> $timeB;
                case 'name_asc':
                default:
                    return strcmp($a['name'], $b['name']);
            }
        });

        // Pagination
        $perPage = 15;
        $page = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage() ?: 1;
        $offset = ($page - 1) * $perPage;

        $currentPageItems = array_slice($gradingData, $offset, $perPage);
        $paginatedGradingData = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageItems,
            count($gradingData),
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(), 'query' => request()->query()]
        );

        return view('adminprogram.assignments.grading', [
            'courseClass' => $courseClass,
            'assignment' => $assignment,
            'gradingData' => $paginatedGradingData
        ]);
    }

    /**
     * Proses Simpan Nilai dari Admin
     */
    public function storeScore(Request $request, $classId, $assignmentId, $submissionId)
    {
        $request->validate([
            'score' => 'required_if:status,graded|nullable|numeric|min:0|max:100',
            'status' => 'required|in:graded,rejected',
            'feedback' => 'nullable|string'
        ]);

        $submission = AssignmentSubmission::where('id', $submissionId)
                                          ->where('assignment_id', $assignmentId)
                                          ->firstOrFail();

        $score = $request->status === 'rejected' ? null : $request->score;

        $submission->update([
            'score' => $score,
            'status' => $request->status,
            'feedback' => $request->feedback
        ]);

        return back()->with('success', $request->status === 'rejected' ? 'Tugas berhasil ditolak & diminta revisi!' : 'Nilai berhasil disimpan!');
    }

    /**
     * GENERATE PDF NILAI
     */
    public function exportPdf($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $assignment = Assignment::findOrFail($id);

        $gradingData = $this->getGradingData($courseClass, $assignment);
        if (isset($gradingData['error'])) return back()->with('error', $gradingData['error']);

        $pdf = Pdf::loadView('adminprogram.assignments.pdf', compact('courseClass', 'assignment', 'gradingData'))
                  ->setPaper('A4', 'portrait');

        return $pdf->stream('Nilai_Tugas_' . \Str::slug($assignment->title) . '.pdf');
    }

    /**
     * GENERATE EXCEL (CSV) NILAI
     */
    public function exportExcel($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $assignment = Assignment::findOrFail($id);

        $gradingData = $this->getGradingData($courseClass, $assignment);
        if (isset($gradingData['error'])) return back()->with('error', $gradingData['error']);

        $fileName = 'Nilai_Tugas_' . \Str::slug($assignment->title) . '.csv';

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = ['NO', 'NOMOR INDUK', 'NAMA PESERTA', 'STATUS KUMPUL', 'WAKTU PENGUMPULAN', 'STATUS WAKTU', 'NILAI'];

        $callback = function() use($gradingData, $columns) {
            $file = fopen('php://output', 'w');
            fputs($file, $bom =( chr(0xEF) . chr(0xBB) . chr(0xBF) )); // Fix karakter khusus
            fputcsv($file, $columns);

            $no = 1;
            foreach ($gradingData as $data) {
                $statusKumpul = $data['has_submitted'] ? 'Sudah Kumpul' : 'Belum Kumpul';
                $waktuKumpul = $data['submitted_at'] ? \Carbon\Carbon::parse($data['submitted_at'])->format('d/m/Y H:i') : '-';
                $statusWaktu = $data['is_late'] ? 'TERLAMBAT' : ($data['has_submitted'] ? 'Tepat Waktu' : '-');
                $nilai = $data['score'] !== null ? $data['score'] : 'Belum Dinilai';

                fputcsv($file, [
                    $no++,
                    $data['nip'],
                    $data['name'],
                    $statusKumpul,
                    $waktuKumpul,
                    $statusWaktu,
                    $nilai
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
