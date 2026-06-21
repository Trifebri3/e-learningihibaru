<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Evaluation, EvaluationQuestion, EvaluationResponse, EvaluationAnswer};
use Illuminate\Support\Facades\DB;

class ParticipantEvaluationController extends Controller
{
    /**
     * Memproses penyimpanan respon/jawaban evaluasi dari peserta
     */
    public function submit(Request $request, $evaluationId)
    {
        $evaluation = Evaluation::with('questions')->findOrFail($evaluationId);
        $userId = session('user')['id'] ?? null;

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi Anda telah berakhir. Silakan login kembali.'
            ], 401);
        }

        // Cek apakah user sudah pernah mengisi evaluasi ini
        $existing = EvaluationResponse::where('evaluation_id', $evaluation->id)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah mengisi evaluasi ini sebelumnya.'
            ], 400);
        }

        // Validasi visibilitas evaluasi untuk keamanan
        if ($evaluation->target_type === 'program') {
            $classes = \App\Models\CourseClass::where('program_id', $evaluation->target_id)->get();
            $isProgramFinished = !$classes->isEmpty();
            foreach ($classes as $class) {
                if ($class->status !== 'Selesai') {
                    $isProgramFinished = false;
                    break;
                }
            }
            if (!$isProgramFinished) {
                return response()->json([
                    'success' => false,
                    'message' => 'Evaluasi program hanya dapat diisi setelah seluruh kelas dalam program ini selesai.'
                ], 403);
            }
        } elseif ($evaluation->target_type === 'class') {
            $attendanceIds = \App\Models\Attendance::where('course_class_id', $evaluation->target_id)->pluck('id')->toArray();
            $totalSessions = count($attendanceIds);
            $userRecordCount = 0;
            if ($totalSessions > 0) {
                $userRecordCount = \App\Models\AttendanceRecord::whereIn('attendance_id', $attendanceIds)
                    ->where('user_id', $userId)
                    ->count();
            }
            if ($totalSessions === 0 || $userRecordCount !== $totalSessions) {
                return response()->json([
                    'success' => false,
                    'message' => 'Evaluasi kelas hanya dapat diisi oleh peserta yang status absensinya Hadir Lengkap (100%) pada kelas tersebut.'
                ], 403);
            }
        }

        // Validasi jawaban berdasarkan sifat wajib (is_required) di masing-masing pertanyaan
        $answers = $request->input('answers', []);
        
        foreach ($evaluation->questions as $question) {
            $ans = $answers[$question->id] ?? null;
            if ($question->is_required) {
                if ($question->question_type === 'multiple_choice') {
                    if (empty($ans) || !is_array($ans) || count(array_filter($ans)) === 0) {
                        return response()->json([
                            'success' => false,
                            'message' => "Pertanyaan: \"{$question->question_text}\" wajib diisi."
                        ], 422);
                    }
                } else {
                    if (is_null($ans) || trim($ans) === '') {
                        return response()->json([
                            'success' => false,
                            'message' => "Pertanyaan: \"{$question->question_text}\" wajib diisi."
                        ], 422);
                    }
                }
            }
        }

        DB::beginTransaction();
        try {
            // 1. Simpan header Respon
            $response = EvaluationResponse::create([
                'evaluation_id' => $evaluation->id,
                'user_id' => $userId,
            ]);

            // 2. Simpan masing-masing jawaban
            foreach ($evaluation->questions as $question) {
                $ansVal = $answers[$question->id] ?? null;

                if (!is_null($ansVal)) {
                    if ($question->question_type === 'multiple_choice' && is_array($ansVal)) {
                        // Simpan checkbox sebagai JSON string
                        $ansVal = json_encode(array_values(array_filter($ansVal)));
                    }

                    EvaluationAnswer::create([
                        'evaluation_response_id' => $response->id,
                        'evaluation_question_id' => $question->id,
                        'answer_value' => $ansVal
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Terima kasih! Evaluasi Anda berhasil disimpan.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan tanggapan: ' . $e->getMessage()
            ], 500);
        }
    }
}
