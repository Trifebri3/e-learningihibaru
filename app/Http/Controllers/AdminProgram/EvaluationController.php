<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Evaluation, EvaluationQuestion, EvaluationResponse, EvaluationAnswer, CourseClass};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    private function getManageableProgramIds()
    {
        return Auth::user()->getManageableProgramIds();
    }

    private function verifyOwnership(Evaluation $evaluation)
    {
        $manageableIds = $this->getManageableProgramIds();
        if ($manageableIds === '*') {
            return;
        }

        $programId = null;
        if ($evaluation->target_type === 'program') {
            $programId = (int) $evaluation->target_id;
        } else {
            $class = CourseClass::find($evaluation->target_id);
            if ($class) {
                $programId = (int) $class->program_id;
            }
        }

        if (!$programId || !in_array($programId, $manageableIds)) {
            abort(403, 'Akses Ditolak: Anda tidak mengelola program atau kelas untuk evaluasi ini.');
        }
    }

    /**
     * Menampilkan daftar evaluasi
     */
    public function index()
    {
        $manageableIds = $this->getManageableProgramIds();

        // Ambil data program dari Master API
        $masterPrograms = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $masterPrograms = collect($response->json()['data']);
            }
        } catch (\Exception $e) {}

        $programsMap = $masterPrograms->keyBy('id')->toArray();

        // Query evaluasi
        $query = Evaluation::withCount(['questions', 'responses'])->latest();

        if ($manageableIds !== '*') {
            if (empty($manageableIds)) {
                $evaluations = collect();
                return view('adminprogram.evaluations.index', compact('evaluations', 'programsMap'));
            }

            // Ambil ID kelas dari program yang dikelola
            $classIds = CourseClass::whereIn('program_id', $manageableIds)->pluck('id')->toArray();

            $query->where(function ($q) use ($manageableIds, $classIds) {
                $q->where(function ($sub) use ($manageableIds) {
                    $sub->where('target_type', 'program')->whereIn('target_id', $manageableIds);
                })->orWhere(function ($sub) use ($classIds) {
                    $sub->where('target_type', 'class')->whereIn('target_id', $classIds);
                });
            });
        }

        $evaluations = $query->paginate(10);

        return view('adminprogram.evaluations.index', compact('evaluations', 'programsMap'));
    }

    /**
     * Halaman tambah evaluasi baru
     */
    public function create()
    {
        $manageableIds = $this->getManageableProgramIds();

        // Ambil program
        $programs = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $programs = collect($response->json()['data']);
                if ($manageableIds !== '*') {
                    $programs = $programs->whereIn('id', $manageableIds);
                }
            }
        } catch (\Exception $e) {}

        // Ambil kelas
        $classesQuery = CourseClass::latest();
        if ($manageableIds !== '*') {
            $classesQuery->whereIn('program_id', $manageableIds);
        }
        $classes = $classesQuery->get();

        return view('adminprogram.evaluations.create', compact('programs', 'classes'));
    }

    /**
     * Menyimpan data evaluasi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'target_type' => 'required|in:program,class',
            'target_id' => 'required|integer',
            'is_mandatory' => 'nullable|boolean',
        ]);

        $manageableIds = $this->getManageableProgramIds();
        $targetId = (int)$request->target_id;

        // Verifikasi hak akses target
        if ($manageableIds !== '*') {
            if ($request->target_type === 'program') {
                if (!in_array($targetId, $manageableIds)) {
                    abort(403, 'Akses Ditolak: Anda tidak mengelola program tersebut.');
                }
            } else {
                $class = CourseClass::findOrFail($targetId);
                if (!in_array((int)$class->program_id, $manageableIds)) {
                    abort(403, 'Akses Ditolak: Anda tidak mengelola kelas tersebut.');
                }
            }
        }

        Evaluation::create([
            'title' => $request->title,
            'description' => $request->description,
            'target_type' => $request->target_type,
            'target_id' => $targetId,
            'is_mandatory' => $request->has('is_mandatory') ? (bool)$request->is_mandatory : true,
        ]);

        return redirect()->route('adminprogram.evaluations.index')->with('success', 'Evaluasi berhasil dibuat!');
    }

    /**
     * Halaman edit evaluasi
     */
    public function edit($id)
    {
        $evaluation = Evaluation::findOrFail($id);
        $this->verifyOwnership($evaluation);

        $manageableIds = $this->getManageableProgramIds();

        // Ambil program
        $programs = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $programs = collect($response->json()['data']);
                if ($manageableIds !== '*') {
                    $programs = $programs->whereIn('id', $manageableIds);
                }
            }
        } catch (\Exception $e) {}

        // Ambil kelas
        $classesQuery = CourseClass::latest();
        if ($manageableIds !== '*') {
            $classesQuery->whereIn('program_id', $manageableIds);
        }
        $classes = $classesQuery->get();

        return view('adminprogram.evaluations.edit', compact('evaluation', 'programs', 'classes'));
    }

    /**
     * Memperbarui data evaluasi
     */
    public function update(Request $request, $id)
    {
        $evaluation = Evaluation::findOrFail($id);
        $this->verifyOwnership($evaluation);

        $request->validate([
            'title' => 'required|string|max:255',
            'target_type' => 'required|in:program,class',
            'target_id' => 'required|integer',
            'is_mandatory' => 'nullable|boolean',
        ]);

        $manageableIds = $this->getManageableProgramIds();
        $targetId = (int)$request->target_id;

        // Verifikasi hak akses target
        if ($manageableIds !== '*') {
            if ($request->target_type === 'program') {
                if (!in_array($targetId, $manageableIds)) {
                    abort(403, 'Akses Ditolak: Anda tidak mengelola program tersebut.');
                }
            } else {
                $class = CourseClass::findOrFail($targetId);
                if (!in_array((int)$class->program_id, $manageableIds)) {
                    abort(403, 'Akses Ditolak: Anda tidak mengelola kelas tersebut.');
                }
            }
        }

        $evaluation->update([
            'title' => $request->title,
            'description' => $request->description,
            'target_type' => $request->target_type,
            'target_id' => $targetId,
            'is_mandatory' => $request->has('is_mandatory') ? (bool)$request->is_mandatory : true,
        ]);

        return redirect()->route('adminprogram.evaluations.index')->with('success', 'Evaluasi berhasil diperbarui!');
    }

    /**
     * Menghapus evaluasi
     */
    public function destroy($id)
    {
        $evaluation = Evaluation::findOrFail($id);
        $this->verifyOwnership($evaluation);

        $evaluation->delete();

        return redirect()->route('adminprogram.evaluations.index')->with('success', 'Evaluasi berhasil dihapus!');
    }

    /**
     * Halaman manajemen pertanyaan evaluasi
     */
    public function questions($id)
    {
        $evaluation = Evaluation::with('questions')->findOrFail($id);
        $this->verifyOwnership($evaluation);

        return view('adminprogram.evaluations.questions', compact('evaluation'));
    }

    /**
     * Menyimpan pertanyaan baru ke evaluasi
     */
    public function storeQuestion(Request $request, $id)
    {
        $evaluation = Evaluation::findOrFail($id);
        $this->verifyOwnership($evaluation);

        $rules = [
            'question_text' => 'required|string',
            'question_type' => 'required|in:text,scale,single_choice,multiple_choice',
            'is_required' => 'nullable|boolean',
        ];

        if ($request->question_type === 'scale') {
            $rules['scale_min'] = 'required|integer|min:0';
            $rules['scale_max'] = 'required|integer|gt:scale_min';
            $rules['scale_min_label'] = 'nullable|string|max:50';
            $rules['scale_max_label'] = 'nullable|string|max:50';
        } elseif (in_array($request->question_type, ['single_choice', 'multiple_choice'])) {
            $rules['choices'] = 'required|array|min:1';
            $rules['choices.*'] = 'required|string|max:255';
        }

        $request->validate($rules);

        // Siapkan opsi kustom berdasarkan tipe pertanyaan
        $options = null;
        if ($request->question_type === 'scale') {
            $options = [
                'min' => (int) $request->scale_min,
                'max' => (int) $request->scale_max,
                'min_label' => $request->scale_min_label ?? 'Buruk',
                'max_label' => $request->scale_max_label ?? 'Sangat Baik'
            ];
        } elseif (in_array($request->question_type, ['single_choice', 'multiple_choice'])) {
            $options = array_values(array_filter($request->choices));
        }

        // Tentukan urutan terkini
        $maxOrder = EvaluationQuestion::where('evaluation_id', $evaluation->id)->max('order_num') ?? 0;

        EvaluationQuestion::create([
            'evaluation_id' => $evaluation->id,
            'question_text' => $request->question_text,
            'question_type' => $request->question_type,
            'options' => $options,
            'is_required' => $request->has('is_required') ? (bool)$request->is_required : true,
            'order_num' => $maxOrder + 1,
        ]);

        return back()->with('success', 'Pertanyaan evaluasi berhasil ditambahkan!');
    }

    /**
     * Menghapus pertanyaan evaluasi
     */
    public function destroyQuestion($evaluationId, $questionId)
    {
        $evaluation = Evaluation::findOrFail($evaluationId);
        $this->verifyOwnership($evaluation);

        $question = EvaluationQuestion::where('evaluation_id', $evaluation->id)->findOrFail($questionId);
        $question->delete();

        return back()->with('success', 'Pertanyaan berhasil dihapus!');
    }

    /**
     * Menampilkan analisis respon evaluasi
     */
    public function responses($id)
    {
        $evaluation = Evaluation::with(['questions', 'responses.answers'])->findOrFail($id);
        $this->verifyOwnership($evaluation);

        $programId = null;
        if ($evaluation->target_type === 'program') {
            $programId = (int) $evaluation->target_id;
        } else {
            $class = CourseClass::find($evaluation->target_id);
            if ($class) {
                $programId = (int) $class->program_id;
            }
        }

        // Ambil data peserta dari Master API untuk dicocokkan namanya
        $participants = collect();
        if ($programId) {
            try {
                $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $programId . '/participants');
                if ($response->successful()) {
                    $participants = collect($response->json()['data'])->map(fn($item) => (object) $item);
                }
            } catch (\Exception $e) {}
        }
        $participantsMap = $participants->keyBy('id')->toArray();

        // Hitung analitik jawaban per pertanyaan
        $analytics = [];
        $responses = $evaluation->responses;
        $totalResponses = $responses->count();

        foreach ($evaluation->questions as $question) {
            $answers = EvaluationAnswer::where('evaluation_question_id', $question->id)->pluck('answer_value')->toArray();

            $data = [
                'question' => $question,
                'total_answered' => count($answers),
            ];

            if ($question->question_type === 'scale') {
                // Skala linear: Hitung rata-rata rating
                $numericAnswers = array_filter(array_map('floatval', $answers));
                $avg = count($numericAnswers) > 0 ? array_sum($numericAnswers) / count($numericAnswers) : 0;
                $data['average'] = round($avg, 2);
                
                // Distribusi jumlah per angka skala
                $distribution = [];
                $min = $question->options['min'] ?? 1;
                $max = $question->options['max'] ?? 5;
                for ($i = $min; $i <= $max; $i++) {
                    $distribution[$i] = 0;
                }
                foreach ($numericAnswers as $val) {
                    $valInt = (int)$val;
                    if (isset($distribution[$valInt])) {
                        $distribution[$valInt]++;
                    }
                }
                $data['distribution'] = $distribution;

            } elseif ($question->question_type === 'text') {
                // Teks: Cukup list semua jawaban
                $data['answers'] = array_filter($answers);

            } elseif ($question->question_type === 'single_choice' || $question->question_type === 'multiple_choice') {
                // Pilihan Ganda & Kotak Centang: Hitung frekuensi opsi
                $frequency = [];
                $options = $question->options ?? [];
                foreach ($options as $opt) {
                    $frequency[$opt] = 0;
                }

                foreach ($answers as $ans) {
                    if ($question->question_type === 'multiple_choice') {
                        $decoded = json_decode($ans, true);
                        if (is_array($decoded)) {
                            foreach ($decoded as $decOpt) {
                                if (isset($frequency[$decOpt])) {
                                    $frequency[$decOpt]++;
                                }
                            }
                        }
                    } else {
                        if (isset($frequency[$ans])) {
                            $frequency[$ans]++;
                        }
                    }
                }
                $data['frequency'] = $frequency;
            }

            $analytics[$question->id] = $data;
        }

        return view('adminprogram.evaluations.responses', compact('evaluation', 'analytics', 'totalResponses', 'participantsMap'));
    }

    /**
     * EXPORT RESPONSES PDF
     */
    public function exportResponsesPdf($id)
    {
        $evaluation = Evaluation::with(['questions', 'responses.answers'])->findOrFail($id);
        $this->verifyOwnership($evaluation);

        $programId = null;
        if ($evaluation->target_type === 'program') {
            $programId = (int) $evaluation->target_id;
        } else {
            $class = CourseClass::find($evaluation->target_id);
            if ($class) {
                $programId = (int) $class->program_id;
            }
        }

        // Ambil data peserta dari Master API
        $participants = collect();
        if ($programId) {
            try {
                $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $programId . '/participants');
                if ($response->successful()) {
                    $participants = collect($response->json()['data'])->map(fn($item) => (object) $item);
                }
            } catch (\Exception $e) {}
        }
        $participantsMap = $participants->keyBy('id')->toArray();

        // Hitung analitik jawaban per pertanyaan
        $analytics = [];
        $responses = $evaluation->responses;
        $totalResponses = $responses->count();

        foreach ($evaluation->questions as $question) {
            $answers = EvaluationAnswer::where('evaluation_question_id', $question->id)->pluck('answer_value')->toArray();

            $data = [
                'question' => $question,
                'total_answered' => count($answers),
            ];

            if ($question->question_type === 'scale') {
                $numericAnswers = array_filter(array_map('floatval', $answers));
                $avg = count($numericAnswers) > 0 ? array_sum($numericAnswers) / count($numericAnswers) : 0;
                $data['average'] = round($avg, 2);
                
                $distribution = [];
                $min = $question->options['min'] ?? 1;
                $max = $question->options['max'] ?? 5;
                for ($i = $min; $i <= $max; $i++) {
                    $distribution[$i] = 0;
                }
                foreach ($numericAnswers as $val) {
                    $valInt = (int)$val;
                    if (isset($distribution[$valInt])) {
                        $distribution[$valInt]++;
                    }
                }
                $data['distribution'] = $distribution;

            } elseif ($question->question_type === 'text') {
                $data['answers'] = array_filter($answers);

            } elseif ($question->question_type === 'single_choice' || $question->question_type === 'multiple_choice') {
                $frequency = [];
                $options = $question->options ?? [];
                foreach ($options as $opt) {
                    $frequency[$opt] = 0;
                }

                foreach ($answers as $ans) {
                    if ($question->question_type === 'multiple_choice') {
                        $decoded = json_decode($ans, true);
                        if (is_array($decoded)) {
                            foreach ($decoded as $decOpt) {
                                if (isset($frequency[$decOpt])) {
                                    $frequency[$decOpt]++;
                                }
                            }
                        }
                    } else {
                        if (isset($frequency[$ans])) {
                            $frequency[$ans]++;
                        }
                    }
                }
                $data['frequency'] = $frequency;
            }

            $analytics[$question->id] = $data;
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('adminprogram.evaluations.pdf', [
            'evaluation' => $evaluation,
            'analytics' => $analytics,
            'totalResponses' => $totalResponses,
            'participantsMap' => $participantsMap,
        ])->setPaper('A4', 'portrait');

        return $pdf->stream('Rekap_Evaluasi_' . \Str::slug($evaluation->title) . '.pdf');
    }

    /**
     * EXPORT RESPONSES EXCEL/CSV
     */
 public function exportResponsesExcel($id)
{
    $evaluation = Evaluation::with(['questions', 'responses.answers'])->findOrFail($id);
    $this->verifyOwnership($evaluation);

    $programId = null;
    if ($evaluation->target_type === 'program') {
        $programId = (int) $evaluation->target_id;
    } else {
        $class = CourseClass::find($evaluation->target_id);
        if ($class) {
            $programId = (int) $class->program_id;
        }
    }

    // Ambil data peserta dari Master API
    $participants = collect();
    if ($programId) {
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $programId . '/participants');
            if ($response->successful()) {
                $participants = collect($response->json()['data'])->map(fn($item) => (object) $item);
            }
        } catch (\Exception $e) {}
    }
    // Perbaikan: Ubah mapping ke bentuk object sebelum keyBy agar pemanggilan objek ($participant->name) aman
    $participantsMap = $participants->keyBy('id')->toArray();

    $fileName = 'Hasil_Respon_Evaluasi_' . \Str::slug($evaluation->title) . '.csv';

    $headers = [
        "Content-type"        => "text/csv; charset=UTF-8", // Ditambahkan charset UTF-8
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    // Header columns: NO, NAMA PESERTA, NIP, EMAIL, WAKTU SUBMIT, Q1, Q2, ...
    $columns = ['NO', 'NAMA PESERTA', 'NIP', 'EMAIL', 'WAKTU SUBMIT'];
    foreach ($evaluation->questions as $question) {
        // Bersihkan text pertanyaan dari karakter enter/tab agar header tetap rapi sebaris
        $cleanQuestion = str_replace(["\r", "\n", "\t"], ' ', $question->question_text);
        $columns[] = strtoupper($cleanQuestion);
    }

    $callback = function() use($evaluation, $columns, $participantsMap) {
        $file = fopen('php://output', 'w');

        // Fix BOM UTF-8
        fputs($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Ditambahkan delimiter ";" agar otomatis rapi jadi kolom tabel di Excel
        fputcsv($file, $columns, ';');

        $no = 1;
        foreach ($evaluation->responses as $response) {
            $participant = $participantsMap[$response->user_id] ?? null;
            
            // Konversi array generator ke object jika data bertipe array dari array_to_keyby
            $pObj = $participant ? (object) $participant : null;

            $name = $pObj->name ?? 'Peserta #' . $response->user_id;
            $email = $pObj->email ?? '';
            $nip = $pObj->nip ?? $pObj->nomor_induk ?? $pObj->nomor_induk_pegawai ?? $pObj->username ?? '-';
            $waktu = $response->created_at->format('d M Y H:i');

            // Bersihkan nama dari kemungkinan enter/tab tersembunyi
            $cleanName = str_replace(["\r", "\n", "\t"], ' ', $name);

            $row = [
                $no++,
                $cleanName,
                $nip,
                $email,
                $waktu
            ];

            foreach ($evaluation->questions as $question) {
                $answer = $response->answers->firstWhere('evaluation_question_id', $question->id);
                $ansVal = $answer ? $answer->answer_value : '';

                if ($question->question_type === 'multiple_choice' && $ansVal) {
                    $decoded = json_decode($ansVal, true);
                    $ansVal = is_array($decoded) ? implode(', ', $decoded) : $ansVal;
                }

                // Bersihkan esai/jawaban teks user dari tombol enter agar tidak merusak struktur baris Excel
                $row[] = str_replace(["\r", "\n", "\t"], ' ', $ansVal);
            }

            // Ditambahkan delimiter ";" di sini juga
            fputcsv($file, $row, ';');
        }
        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}
}
