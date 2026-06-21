<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseClass;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class QuizController extends Controller
{
    /**
     * Helper Keamanan
     */
    private function verifyOwnership($courseClass)
    {
        $manageableIds = Auth::user()->getManageableProgramIds();
        if ($manageableIds !== '*' && !in_array($courseClass->program_id, $manageableIds)) {
            abort(403, 'Akses Ditolak: Anda tidak mengelola program dari kelas ini.');
        }
    }

    /**
     * 1. INDEX: Daftar Ujian/Kuis
     */
    public function index($classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $quizzes = Quiz::withCount('attempts')
            ->where('course_class_id', $classId)
            ->orderBy('start_time', 'desc')
            ->get();

        return view('adminprogram.quizzes.index', compact('courseClass', 'quizzes'));
    }

    /**
     * 2. CREATE: Form Buat Ujian (JSON Builder)
     */
    public function create($classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        return view('adminprogram.quizzes.create', compact('courseClass'));
    }

    /**
     * 3. STORE: Proses Simpan Pengaturan & Parsing JSON Soal
     */
    public function store(Request $request, $classId)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $request->validate([
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'duration_minutes' => 'required|integer|min:1',
            'passing_grade' => 'nullable|integer|min:0|max:100',
            'max_attempts' => 'required|integer|min:0', // 0 = tak terbatas
            'questions' => 'required|array', // JSON array soal
        ]);

        DB::beginTransaction();
        try {
            $questionsSchema = [];
            $totalWeight = 0;

            // Parsing form builder soal menjadi JSON rapi
            foreach ($request->questions as $index => $q) {
                if (empty($q['question']) || empty($q['weight'])) {
                    throw new \Exception("Pertanyaan dan Bobot Nilai pada soal ke-" . ($index + 1) . " tidak boleh kosong.");
                }

                $qData = [
                    'id' => 'q-' . uniqid(),
                    'type' => $q['type'],
                    'question' => $q['question'],
                    'weight' => (float) $q['weight']
                ];

                $totalWeight += $qData['weight'];

                // Jika tipe soal Pilihan Ganda, pastikan opsi dan kunci jawaban ada
                if ($q['type'] === 'multiple_choice') {
                    if (empty($q['options']) || empty($q['correct_answer'])) {
                        throw new \Exception("Opsi pilihan ganda dan Kunci Jawaban harus diisi pada soal ke-" . ($index + 1));
                    }
                    $qData['options'] = $q['options'];
                    $qData['correct_answer'] = $q['correct_answer'];
                }

                $questionsSchema[] = $qData;
            }

            // Validasi logika dasar: Total bobot sebaiknya 100 agar kalkulasi persentase mudah
            if ($totalWeight != 100) {
                // Kita tidak throw error, tapi bisa dimunculkan warning di view nanti
                Log::warning("Total bobot soal kuis '{$request->title}' adalah {$totalWeight}, bukan 100.");
            }

            Quiz::create([
                'course_class_id' => $courseClass->id,
                'title' => $request->title,
                'description' => $request->description,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'duration_minutes' => $request->duration_minutes,
                'passing_grade' => $request->passing_grade,
                'max_attempts' => $request->max_attempts,
                'questions_schema' => $questionsSchema,
            ]);

            DB::commit();
            return redirect()->route('adminprogram.classes.quizzes.index', $classId)
                             ->with('success', 'Modul ujian/kuis berhasil diterbitkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error Store Quiz: " . $e->getMessage() . " | Baris: " . $e->getLine());
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * 4. EDIT & UPDATE (Sama seperti assignment, formatnya identik dengan Store)
     */

    /**
     * 4. EDIT: Form Edit Ujian
     */
    public function edit($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $quiz = Quiz::findOrFail($id);

        return view('adminprogram.quizzes.edit', compact('courseClass', 'quiz'));
    }

    /**
     * 5. UPDATE: Proses Simpan Perubahan Pengaturan & JSON Soal
     */
    public function update(Request $request, $classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);

        $quiz = Quiz::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'duration_minutes' => 'required|integer|min:1',
            'passing_grade' => 'nullable|integer|min:0|max:100',
            'max_attempts' => 'required|integer|min:0',
            'questions' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $questionsSchema = [];
            $totalWeight = 0;

            foreach ($request->questions as $index => $q) {
                if (empty($q['question']) || empty($q['weight'])) {
                    throw new \Exception("Pertanyaan dan Bobot Nilai pada soal urutan ke-" . ($index + 1) . " tidak boleh kosong.");
                }

                $qData = [
                    // MAGIC: Pertahankan ID lama jika ada, jika ini soal baru maka buat ID baru
                    'id' => isset($q['id']) && !empty($q['id']) ? $q['id'] : 'q-' . uniqid(),
                    'type' => $q['type'],
                    'question' => $q['question'],
                    'weight' => (float) $q['weight']
                ];

                $totalWeight += $qData['weight'];

                if ($q['type'] === 'multiple_choice') {
                    if (empty($q['options']) || empty($q['correct_answer'])) {
                        throw new \Exception("Opsi pilihan ganda dan Kunci Jawaban harus diisi pada soal ke-" . ($index + 1));
                    }
                    $qData['options'] = $q['options'];
                    $qData['correct_answer'] = $q['correct_answer'];
                }

                $questionsSchema[] = $qData;
            }

            if ($totalWeight != 100) {
                Log::warning("Total bobot soal kuis '{$request->title}' saat diupdate adalah {$totalWeight}, bukan 100.");
            }

            $quiz->update([
                'title' => $request->title,
                'description' => $request->description,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'duration_minutes' => $request->duration_minutes,
                'passing_grade' => $request->passing_grade,
                'max_attempts' => $request->max_attempts,
                'questions_schema' => $questionsSchema,
            ]);

            DB::commit();
            return redirect()->route('adminprogram.classes.quizzes.index', $classId)
                             ->with('success', 'Modul ujian/kuis berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error Update Quiz: " . $e->getMessage() . " | Baris: " . $e->getLine());
            return back()->with('error', 'Gagal memperbarui: ' . $e->getMessage())->withInput();
        }
    }



    
    public function destroy($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        Quiz::findOrFail($id)->delete();
        return back()->with('success', 'Ujian beserta data percobaannya berhasil dihapus.');
    }

    /**
     * ==============================================================
     * PANEL PENILAIAN MANUAL & EXPORT (GRADING & EXCEL/PDF)
     * ==============================================================
     */

    /**
     * Fetch Data API & Mapping Nilai Tertinggi Peserta
     */
    private function getQuizRecapData($courseClass, $quiz)
    {
        // 1. Ambil data peserta dari API Master System
        $participants = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $courseClass->program_id . '/participants');
            if ($response->successful()) {
                $participants = collect($response->json()['data'])->map(fn($item) => (object) $item);
            } else {
                return ['error' => 'Gagal terhubung ke API Master System.'];
            }
        } catch (\Exception $e) {
            return ['error' => 'Koneksi API terputus: ' . $e->getMessage()];
        }

        // 2. Ambil riwayat percobaan (Attempts) untuk kuis ini
        $allAttempts = QuizAttempt::where('quiz_id', $quiz->id)->get()->groupBy('user_id');

        $recapData = [];
        foreach ($participants as $participant) {
            $userAttempts = $allAttempts->get($participant->id, collect());

            // Cari skor tertinggi (Best Attempt) dari peserta ini
            $bestAttempt = $userAttempts->sortByDesc('total_score')->first();

            // Cek apakah ada esai yang butuh diperiksa secara manual (needs_grading)
            $needsGrading = $userAttempts->where('status', 'needs_grading')->count() > 0;

            $recapData[] = [
                'user_id' => $participant->id,
                'nip' => $participant->nip,
                'name' => $participant->name,
                'attempt_count' => $userAttempts->count(),
                'best_score' => $bestAttempt ? $bestAttempt->total_score : 0,
                'status' => $bestAttempt ? $bestAttempt->status : 'belum_mengerjakan',
                'needs_grading' => $needsGrading,
                'attempts_collection' => $userAttempts // Simpan seluruh percobaan untuk view
            ];
        }

        usort($recapData, fn($a, $b) => strcmp($a['name'], $b['name']));
        return $recapData;
    }

    /**
     * Tampilkan Halaman Rekap & Panel Penilaian
     */
    public function grading($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $quiz = Quiz::findOrFail($id);

        $recapData = $this->getQuizRecapData($courseClass, $quiz);
        if (isset($recapData['error'])) return back()->with('error', $recapData['error']);

        // Filtering & Sorting
        $statusFilter = request()->get('status');
        $searchQuery = request()->get('search');
        $sortBy = request()->get('sort_by', 'name_asc');

        if (!empty($searchQuery)) {
            $recapData = array_filter($recapData, function ($item) use ($searchQuery) {
                return str_contains(strtolower($item['name']), strtolower($searchQuery)) ||
                       str_contains(strtolower($item['nip'] ?? ''), strtolower($searchQuery));
            });
        }

        if (!empty($statusFilter)) {
            $recapData = array_filter($recapData, function ($item) use ($statusFilter) {
                if ($statusFilter === 'needs_grading') {
                    return $item['needs_grading'];
                }
                return $item['status'] === $statusFilter;
            });
        }

        usort($recapData, function ($a, $b) use ($sortBy) {
            switch ($sortBy) {
                case 'name_desc':
                    return strcmp($b['name'], $a['name']);
                case 'score_desc':
                    return $b['best_score'] <=> $a['best_score'];
                case 'score_asc':
                    return $a['best_score'] <=> $b['best_score'];
                case 'attempts_desc':
                    return $b['attempt_count'] <=> $a['attempt_count'];
                case 'attempts_asc':
                    return $a['attempt_count'] <=> $b['attempt_count'];
                case 'name_asc':
                default:
                    return strcmp($a['name'], $b['name']);
            }
        });

        // Pagination
        $perPage = 15;
        $page = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage() ?: 1;
        $offset = ($page - 1) * $perPage;

        $currentPageItems = array_slice($recapData, $offset, $perPage);
        $paginatedRecapData = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageItems,
            count($recapData),
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(), 'query' => request()->query()]
        );

        return view('adminprogram.quizzes.grading', [
            'courseClass' => $courseClass,
            'quiz' => $quiz,
            'recapData' => $paginatedRecapData
        ]);
    }

    /**
     * SIMPAN NILAI ESAI MANUAL (Core logic untuk update skor esai)
     */
    public function storeManualGrade(Request $request, $classId, $quizId, $attemptId)
    {
        $attempt = QuizAttempt::with('quiz')->where('id', $attemptId)->where('quiz_id', $quizId)->firstOrFail();

        // $request->scores berbentuk array: ['q-1' => 20, 'q-2' => 30]
        $request->validate(['scores' => 'required|array']);

        DB::beginTransaction();
        try {
            $answersData = $attempt->answers_data;

            // Update skor esai yang diinput admin
            foreach ($request->scores as $questionId => $earnedScore) {
                if (isset($answersData[$questionId])) {
                    $answersData[$questionId]['earned_score'] = (float) $earnedScore;
                    $answersData[$questionId]['is_correct'] = ((float) $earnedScore > 0); // Anggap benar jika dapat nilai
                }
            }

            // Kalkulasi ulang Total Score seluruh soal (Pilihan Ganda + Esai)
            $newTotalScore = 0;
            foreach ($answersData as $qId => $data) {
                $newTotalScore += (float) ($data['earned_score'] ?? 0);
            }

            // Tentukan status kelulusan baru
            $status = 'completed';
            if ($attempt->quiz->passing_grade !== null) {
                $status = ($newTotalScore >= $attempt->quiz->passing_grade) ? 'passed' : 'failed';
            }

            $attempt->update([
                'answers_data' => $answersData,
                'total_score' => $newTotalScore,
                'status' => $status
            ]);

            DB::commit();
            return back()->with('success', 'Nilai esai berhasil disimpan dan total skor telah diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal update nilai esai: " . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan sistem saat menyimpan nilai.');
        }
    }

    /**
     * EXPORT PDF
     */
    public function exportPdf($classId, $id)
    {
        $courseClass = CourseClass::findOrFail($classId);
        $this->verifyOwnership($courseClass);
        $quiz = Quiz::findOrFail($id);

        $recapData = $this->getQuizRecapData($courseClass, $quiz);
        if (isset($recapData['error'])) return back()->with('error', $recapData['error']);

        $pdf = Pdf::loadView('adminprogram.quizzes.pdf', compact('courseClass', 'quiz', 'recapData'))->setPaper('A4', 'portrait');
        return $pdf->stream('Rekap_Nilai_' . \Str::slug($quiz->title) . '.pdf');
    }

    /**
     * EXPORT EXCEL (CSV)
     */
public function exportExcel($classId, $id)
{
    $courseClass = CourseClass::findOrFail($classId);
    $this->verifyOwnership($courseClass);
    $quiz = Quiz::findOrFail($id);

    $recapData = $this->getQuizRecapData($courseClass, $quiz);
    if (isset($recapData['error'])) return back()->with('error', $recapData['error']);

    $fileName = 'Rekap_Nilai_' . \Str::slug($quiz->title) . '.csv';

    $headers = [
        "Content-type"        => "text/csv; charset=UTF-8", // Ditambahkan charset UTF-8
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $columns = ['NO', 'NOMOR INDUK', 'NAMA PESERTA', 'JUMLAH MENCOBA', 'SKOR TERTINGGI', 'STATUS LULUS'];

    $callback = function() use($recapData, $columns, $quiz) {
        $file = fopen('php://output', 'w');
        
        // Fix BOM UTF-8
        fputs($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
        
        // Ditambahkan delimiter ";" agar otomatis rapi jadi kolom tabel di Excel
        fputcsv($file, $columns, ';');

        $no = 1;
        foreach ($recapData as $data) {
            // Tentukan teks status
            $statusText = strtoupper($data['status']);
            if ($data['status'] === 'passed') $statusText = 'LULUS';
            elseif ($data['status'] === 'failed') $statusText = 'TIDAK LULUS';
            elseif ($data['status'] === 'needs_grading') $statusText = 'MENUNGGU KOREKSI ESAI';
            elseif ($data['status'] === 'belum_mengerjakan') $statusText = 'BELUM UJIAN';

            // Bersihkan nama dari kemungkinan karakter enter atau tab tersembunyi
            $cleanName = str_replace(["\r", "\n", "\t"], ' ', $data['name']);

            $row = [
                $no++,
                $data['nip'] ?? '-', // Diberi fallback jika NIP kosong
                $cleanName,
                $data['attempt_count'] . ' Kali',
                $data['best_score'] !== null ? $data['best_score'] : '-',
                $statusText
            ];

            // Ditambahkan delimiter ";" untuk baris data juga
            fputcsv($file, $row, ';');
        }
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}
