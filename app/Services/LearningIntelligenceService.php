<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\AttendanceRecord;
use App\Models\ClassMaterial;
use App\Models\CourseClass;
use App\Models\Intervention;
use App\Models\LearningEvent;
use App\Models\ParticipantInsight;
use App\Models\QuestionAnalytic;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Models\UserMaterialProgress;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LearningIntelligenceService
{
    public function trackEvent(
        ?int $userId,
        string $eventType,
        ?int $programId = null,
        ?int $courseClassId = null,
        ?int $moduleId = null,
        int $durationSeconds = 0,
        array $metadata = []
    ): LearningEvent {
        return LearningEvent::create([
            'user_id' => $userId,
            'program_id' => $programId,
            'course_class_id' => $courseClassId,
            'module_id' => $moduleId,
            'event_type' => $eventType,
            'session_id' => session()->getId() ? substr(session()->getId(), 0, 80) : null,
            'duration_seconds' => max(0, $durationSeconds),
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }

    /**
     * Compute Learning Intelligence & Participant Support Priorities for a program.
     */
    public function computeProgramIntelligence(int $programId): array
    {
        $classIds = CourseClass::where('program_id', $programId)->pluck('id');
        $attendances = Attendance::whereIn('course_class_id', $classIds)->pluck('id');
        $assignments = Assignment::whereIn('course_class_id', $classIds)->pluck('id');
        $quizzes = Quiz::whereIn('course_class_id', $classIds)->get();
        $quizIds = $quizzes->pluck('id');
        $materialsCount = ClassMaterial::whereIn('course_class_id', $classIds)->count();
        $materialIds = ClassMaterial::whereIn('course_class_id', $classIds)->pluck('id');

        $totalAttendances = max(1, $attendances->count());
        $totalAssignments = max(1, $assignments->count());
        $totalMaterials = max(1, $materialsCount);

        // Collect all participant user IDs observed in this program's LMS activities
        $userIds = collect()
            ->merge(AttendanceRecord::whereIn('attendance_id', $attendances)->pluck('user_id'))
            ->merge(AssignmentSubmission::whereIn('assignment_id', $assignments)->pluck('user_id'))
            ->merge(QuizAttempt::whereIn('quiz_id', $quizIds)->pluck('user_id'))
            ->merge(UserMaterialProgress::whereIn('class_material_id', $materialIds)->pluck('user_id'))
            ->merge(User::where('role', 'student')->pluck('id'))
            ->filter()
            ->unique()
            ->values();

        $attByUser = AttendanceRecord::whereIn('attendance_id', $attendances)->get()->groupBy('user_id');
        $subByUser = AssignmentSubmission::whereIn('assignment_id', $assignments)->get()->groupBy('user_id');
        $quizByUser = QuizAttempt::whereIn('quiz_id', $quizIds)->get()->groupBy('user_id');
        $matByUser = UserMaterialProgress::whereIn('class_material_id', $materialIds)->get()->groupBy('user_id');

        $insightsRows = [];
        $now = now();

        foreach ($userIds as $uid) {
            $uAttCount = $attByUser->get($uid, collect())->pluck('attendance_id')->unique()->count();
            $attRate = $attendances->count() > 0 ? round(min(100, ($uAttCount / $totalAttendances) * 100), 2) : 100.0;

            $uSubs = $subByUser->get($uid, collect());
            $assignRate = $assignments->count() > 0 ? round(min(100, ($uSubs->pluck('assignment_id')->unique()->count() / $totalAssignments) * 100), 2) : 100.0;

            $uQuizzes = $quizByUser->get($uid, collect());
            $scores = collect()
                ->merge($uSubs->pluck('score')->filter(fn ($s) => is_numeric($s)))
                ->merge($uQuizzes->pluck('total_score')->filter(fn ($s) => is_numeric($s)));
            $avgScore = $scores->count() > 0 ? round((float) $scores->avg(), 2) : 0.0;

            $uMatDone = $matByUser->get($uid, collect())->where('is_completed', true)->count();
            $modProgress = $materialsCount > 0 ? round(min(100, ($uMatDone / $totalMaterials) * 100), 2) : 0.0;

            $engagement = round(($attRate * 0.30) + ($assignRate * 0.25) + ($modProgress * 0.25) + (min(100, $avgScore) * 0.20), 2);

            $factors = [];
            if ($attendances->count() > 0 && $attRate < 70) {
                $factors[] = 'Kehadiran kelas rendah (' . $attRate . '%)';
            }
            if ($assignments->count() > 0 && $assignRate < 70) {
                $factors[] = 'Penyelesaian tugas tertinggal (' . $assignRate . '%)';
            }
            if ($materialsCount > 0 && $modProgress < 50) {
                $factors[] = 'Progres modul masih rendah (' . $modProgress . '%)';
            }
            if ($scores->count() > 0 && $avgScore < 65) {
                $factors[] = 'Rata-rata nilai asesmen di bawah 65 (' . $avgScore . ')';
            }

            if (count($factors) >= 2 || $engagement < 50) {
                $priority = 'high_support';
                $rec = 'Fasilitator disarankan menghubungi peserta, menawarkan sesi konsultasi personal, dan memberikan materi penguatan.';
            } elseif (count($factors) === 1 || $engagement < 75) {
                $priority = 'attention';
                $rec = 'Kirim pengingat penyelesaian modul/tugas dan pantau perkembangan pada sesi kelas berikutnya.';
            } else {
                $priority = 'normal';
                $rec = 'Performa belajar baik dan konsisten. Pertahankan keterlibatan atau libatkan sebagai peer mentor.';
                if (empty($factors)) {
                    $factors[] = 'Kehadiran, tugas, dan progres belajar terjaga baik';
                }
            }

            $insightsRows[] = [
                'user_id' => $uid,
                'program_id' => $programId,
                'attendance_rate' => $attRate,
                'avg_score' => $avgScore,
                'assignment_completion_rate' => $assignRate,
                'module_progress_rate' => $modProgress,
                'engagement_score' => $engagement,
                'support_priority' => $priority,
                'explainable_factors' => json_encode($factors),
                'ai_recommendation' => $rec,
                'computed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (!empty($insightsRows)) {
            DB::transaction(function () use ($insightsRows) {
                foreach (array_chunk($insightsRows, 100) as $chunk) {
                    ParticipantInsight::upsert(
                        $chunk,
                        ['user_id', 'program_id'],
                        [
                            'attendance_rate', 'avg_score', 'assignment_completion_rate',
                            'module_progress_rate', 'engagement_score', 'support_priority',
                            'explainable_factors', 'ai_recommendation', 'computed_at', 'updated_at',
                        ]
                    );
                }
            });
        }

        // Run CTT Item Analysis for quizzes in this program
        foreach ($quizzes as $quiz) {
            $this->analyzeQuizItems($quiz->id);
        }

        $insights = ParticipantInsight::where('program_id', $programId)->get();

        return [
            'total_participants' => $insights->count(),
            'avg_attendance_rate' => round((float) ($insights->avg('attendance_rate') ?? 0), 1),
            'avg_score' => round((float) ($insights->avg('avg_score') ?? 0), 1),
            'avg_module_progress' => round((float) ($insights->avg('module_progress_rate') ?? 0), 1),
            'high_support_count' => $insights->where('support_priority', 'high_support')->count(),
            'attention_count' => $insights->where('support_priority', 'attention')->count(),
            'open_interventions_count' => Intervention::where('program_id', $programId)->whereIn('status', ['open', 'in_progress'])->count(),
        ];
    }

    /**
     * Classical Test Theory (CTT) Item Analysis per quiz question.
     */
    public function analyzeQuizItems(int $quizId): array
    {
        $quiz = Quiz::find($quizId);
        if (!$quiz || empty($quiz->questions_schema) || !is_array($quiz->questions_schema)) {
            return [];
        }

        $attempts = QuizAttempt::where('quiz_id', $quizId)
            ->orderByDesc('total_score')
            ->get();

        $n = $attempts->count();
        $groupSize = max(1, (int) ceil($n * 0.27));
        $upperGroup = $attempts->take($groupSize);
        $lowerGroup = $attempts->reverse()->take($groupSize);

        $results = [];
        $now = now();

        foreach ($quiz->questions_schema as $idx => $q) {
            $qText = $q['question'] ?? $q['text'] ?? ('Soal #' . ($idx + 1));
            $correctKey = $q['correct_answer'] ?? $q['answer'] ?? null;

            $correctCount = 0;
            $omittedCount = 0;
            $distractors = [];

            foreach ($attempts as $att) {
                $ans = $att->answers_data[$idx] ?? $att->answers_data[(string) $idx] ?? null;
                if ($ans === null || $ans === '') {
                    $omittedCount++;
                    continue;
                }
                $ansStr = is_scalar($ans) ? (string) $ans : json_encode($ans);
                $distractors[$ansStr] = ($distractors[$ansStr] ?? 0) + 1;

                if ($correctKey !== null && Str::lower(trim($ansStr)) === Str::lower(trim((string) $correctKey))) {
                    $correctCount++;
                }
            }

            $difficulty = $n > 0 ? round($correctCount / $n, 4) : 0.0;
            $omissionRate = $n > 0 ? round($omittedCount / $n, 4) : 0.0;

            $upperCorrect = 0;
            foreach ($upperGroup as $att) {
                $ans = $att->answers_data[$idx] ?? $att->answers_data[(string) $idx] ?? null;
                if ($correctKey !== null && $ans !== null && Str::lower(trim((string) $ans)) === Str::lower(trim((string) $correctKey))) {
                    $upperCorrect++;
                }
            }
            $lowerCorrect = 0;
            foreach ($lowerGroup as $att) {
                $ans = $att->answers_data[$idx] ?? $att->answers_data[(string) $idx] ?? null;
                if ($correctKey !== null && $ans !== null && Str::lower(trim((string) $ans)) === Str::lower(trim((string) $correctKey))) {
                    $lowerCorrect++;
                }
            }

            $discrimination = ($n >= 2 && $correctKey !== null)
                ? round(($upperCorrect / max(1, $upperGroup->count())) - ($lowerCorrect / max(1, $lowerGroup->count())), 4)
                : 0.0;

            if ($n === 0) {
                $label = 'Belum Ada Data';
            } elseif ($difficulty >= 0.80) {
                $label = 'Mudah';
            } elseif ($difficulty < 0.30 || ($n >= 4 && $discrimination < 0.15)) {
                $label = 'Tinjau';
            } else {
                $label = 'Baik';
            }

            QuestionAnalytic::updateOrCreate(
                ['quiz_id' => $quizId, 'question_index' => $idx],
                [
                    'question_text' => Str::limit(strip_tags((string) $qText), 480),
                    'difficulty_index' => $difficulty,
                    'discrimination_index' => $discrimination,
                    'omission_rate' => $omissionRate,
                    'attempts_count' => $n,
                    'evaluation_label' => $label,
                    'distractor_stats' => $distractors,
                    'computed_at' => $now,
                ]
            );

            $results[] = [
                'question_index' => $idx,
                'question_text' => $qText,
                'difficulty_index' => $difficulty,
                'discrimination_index' => $discrimination,
                'evaluation_label' => $label,
            ];
        }

        return $results;
    }
}
