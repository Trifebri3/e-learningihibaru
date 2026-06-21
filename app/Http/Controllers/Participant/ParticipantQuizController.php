<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class ParticipantQuizController extends Controller
{
    /**
     * Helper Keamanan: Pastikan peserta terdaftar di program kelas ini
     */
    private function verifyEnrollment($quiz)
    {
        $courseClass = $quiz->courseClass;
        $enrolledProgramIds = collect(Session::get('my_programs', []))->pluck('program_id')->toArray();

        if (!in_array($courseClass->program_id, $enrolledProgramIds)) {
            abort(403, 'Akses Ditolak: Anda tidak terdaftar dalam program kelas ini.');
        }

        // Cek deaktif program
        $userId = session('user')['id'] ?? null;
        $deactivation = \App\Models\UserProgramStatus::where('user_id', $userId)
                            ->where('program_id', $courseClass->program_id)
                            ->where('status', 'deactivated')
                            ->first();

        if ($deactivation && $courseClass->execution_date->startOfDay()->greaterThanOrEqualTo($deactivation->deactivated_at->startOfDay())) {
            abort(403, 'Akses Ditutup: Anda telah dinonaktifkan dari kelas selanjutnya pada program ini.');
        }
    }

    /**
     * Tampilkan Detail Ujian & Daftar Percobaan
     */
    public function show($quizId)
    {
        $quiz = Quiz::with('courseClass')->findOrFail($quizId);
        $this->verifyEnrollment($quiz);

        $attempts = QuizAttempt::where('quiz_id', $quizId)
            ->where('user_id', session('user')['id'] ?? null)
            ->orderBy('attempt_number', 'asc')
            ->get();

        $activeAttempt = $attempts->where('status', 'in_progress')->first();

        // Cek sisa kesempatan
        $attemptsCount = $attempts->count();
        $remainingAttempts = $quiz->max_attempts == 0 ? 'Tak Terbatas' : max(0, $quiz->max_attempts - $attemptsCount);

        // Cek status aktif kuis
        $now = now();
        $isActive = $now->between($quiz->start_time, $quiz->end_time);

        return view('participant.quizzes.show', compact('quiz', 'attempts', 'activeAttempt', 'remainingAttempts', 'isActive'));
    }

    /**
     * Mulai Percobaan Baru
     */
    public function startAttempt($quizId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $this->verifyEnrollment($quiz);

        // 1. Validasi waktu akses kuis
        $now = now();
        if (!$now->between($quiz->start_time, $quiz->end_time)) {
            return back()->with('error', 'Kuis tidak dapat diakses saat ini.');
        }

        // 2. Cek apakah ada pengerjaan yang sedang berlangsung (in_progress)
        $existingAttempts = QuizAttempt::where('quiz_id', $quizId)
            ->where('user_id', session('user')['id'] ?? null)
            ->get();

        $activeAttempt = $existingAttempts->where('status', 'in_progress')->first();
        if ($activeAttempt) {
            // Jika sisa waktu pengerjaan masih ada, langsung redirect ke attempt tersebut
            if (!$activeAttempt->is_time_up) {
                return redirect()->route('participant.quizzes.attempt', [$quizId, $activeAttempt->id]);
            } else {
                // Auto submit jika waktu sudah habis tapi status masih in_progress
                $this->autoSubmitExpiredAttempt($activeAttempt);
            }
        }

        // 3. Validasi limit attempt
        $attemptsCount = $existingAttempts->count();
        if ($quiz->max_attempts > 0 && $attemptsCount >= $quiz->max_attempts) {
            return back()->with('error', 'Anda telah mencapai batas maksimum percobaan kuis ini.');
        }

        // 4. Buat attempt baru
        $attempt = QuizAttempt::create([
            'quiz_id' => $quizId,
            'user_id' => session('user')['id'] ?? null,
            'attempt_number' => $attemptsCount + 1,
            'started_at' => now(),
            'status' => 'in_progress'
        ]);

        $userId = session('user')['id'] ?? null;
        if ($userId && $quiz && $quiz->courseClass) {
            \App\Models\ActivityLog::log(
                $userId,
                $quiz->courseClass->program_id,
                'Mengerjakan Kuis',
                "Memulai pengerjaan kuis \"{$quiz->title}\" pada kelas \"{$quiz->courseClass->title}\" (Percobaan ke-{$attempt->attempt_number})."
            );
        }

        return redirect()->route('participant.quizzes.attempt', [$quizId, $attempt->id]);
    }

    /**
     * Halaman Pengerjaan Kuis
     */
    public function attempt($quizId, $attemptId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $this->verifyEnrollment($quiz);

        $attempt = QuizAttempt::where('id', $attemptId)
            ->where('quiz_id', $quizId)
            ->where('user_id', session('user')['id'] ?? null)
            ->firstOrFail();

        // 1. Jika kuis sudah disubmit, kembali ke detail
        if ($attempt->status !== 'in_progress') {
            return redirect()->route('participant.quizzes.show', $quizId)
                             ->with('info', 'Percobaan ini telah selesai.');
        }

        // 2. Cek apakah waktu pengerjaan habis
        if ($attempt->is_time_up) {
            $this->autoSubmitExpiredAttempt($attempt);
            return redirect()->route('participant.quizzes.show', $quizId)
                             ->with('error', 'Waktu pengerjaan telah habis. Percobaan Anda telah disubmit otomatis.');
        }

        // Hitung sisa waktu dalam detik untuk timer di view
        $deadline = $attempt->started_at->copy()->addMinutes($quiz->duration_minutes);
        $remainingSeconds = max(0, now()->diffInSeconds($deadline, false));

        return view('participant.quizzes.attempt', compact('quiz', 'attempt', 'remainingSeconds'));
    }

    /**
     * Submit Jawaban Kuis secara Manual
     */
    public function submitAttempt(Request $request, $quizId, $attemptId)
    {
        $quiz = Quiz::findOrFail($quizId);
        $this->verifyEnrollment($quiz);

        $attempt = QuizAttempt::where('id', $attemptId)
            ->where('quiz_id', $quizId)
            ->where('user_id', session('user')['id'] ?? null)
            ->firstOrFail();

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('participant.quizzes.show', $quizId)
                             ->with('error', 'Percobaan ini sudah disubmit sebelumnya.');
        }

        $submittedAnswers = $request->input('answers', []);
        $this->processGrading($attempt, $quiz, $submittedAnswers);

        return redirect()->route('participant.quizzes.show', $quizId)
                         ->with('success', 'Ujian Anda telah berhasil disubmit!');
    }

    /**
     * Helper: Auto-submit untuk kuis yang kehabisan waktu
     */
    private function autoSubmitExpiredAttempt(QuizAttempt $attempt)
    {
        $quiz = $attempt->quiz;
        // Gunakan jawaban kosong atau seadanya jika habis waktu
        $this->processGrading($attempt, $quiz, []);
    }

    /**
     * Helper Core: Proses Penilaian & Update Status Percobaan
     */
    private function processGrading(QuizAttempt $attempt, Quiz $quiz, array $submittedAnswers)
    {
        $answersData = [];
        $totalScore = 0;
        $hasEssay = false;

        foreach ($quiz->questions_schema as $q) {
            $qId = $q['id'];
            $qType = $q['type'];
            $qWeight = (float) ($q['weight'] ?? 0);
            $userAns = $submittedAnswers[$qId] ?? null;

            $record = [
                'type' => $qType,
                'question' => $q['question'],
                'answer' => $userAns,
                'weight' => $qWeight,
                'earned_score' => 0,
                'is_correct' => false
            ];

            if ($qType === 'multiple_choice') {
                $correctAns = $q['correct_answer'] ?? null;
                $isCorrect = (strtolower(trim($userAns)) === strtolower(trim($correctAns)));
                
                $record['is_correct'] = $isCorrect;
                $record['correct_answer'] = $correctAns;
                $record['earned_score'] = $isCorrect ? $qWeight : 0;

                $totalScore += $record['earned_score'];
            } elseif ($qType === 'essay') {
                $hasEssay = true;
                // Esai bernilai 0 default sampai diperiksa admin
                $record['is_correct'] = null; // Menunggu review
                $record['earned_score'] = 0;
            }

            $answersData[$qId] = $record;
        }

        // Tentukan Status Akhir
        if ($hasEssay) {
            // Harus diperiksa Admin terlebih dahulu
            $status = 'needs_grading';
        } else {
            // Pilihan ganda murni
            if ($quiz->passing_grade !== null) {
                $status = ($totalScore >= $quiz->passing_grade) ? 'passed' : 'failed';
            } else {
                $status = 'completed';
            }
        }

        $attempt->update([
            'answers_data' => $answersData,
            'total_score' => $totalScore,
            'status' => $status,
            'finished_at' => now()
        ]);

        $userId = $attempt->user_id;
        if ($userId && $quiz && $quiz->courseClass) {
            $statusStr = $status === 'passed' ? "Lulus dengan nilai {$totalScore}" : ($status === 'failed' ? "Tidak Lulus dengan nilai {$totalScore}" : 'Menunggu Koreksi');
            \App\Models\ActivityLog::log(
                $userId,
                $quiz->courseClass->program_id,
                'Mengerjakan Kuis',
                "Menyelesaikan kuis \"{$quiz->title}\" pada kelas \"{$quiz->courseClass->title}\" (Percobaan ke-{$attempt->attempt_number}, Status: {$statusStr})."
            );
        }
    }
}
