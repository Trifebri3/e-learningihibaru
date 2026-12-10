<?php

namespace App\Services;

use App\Models\AiInteraction;
use App\Models\ClassMaterial;
use App\Models\CourseClass;
use App\Models\ParticipantInsight;
use App\Models\QuestionAnalytic;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiBuddyService
{
    /**
     * Answer participant or facilitator questions using Hybrid RAG over official ClassMaterials + Learning Insights.
     */
    public function ask(string $question, ?int $userId, int $programId, string $roleContext = 'participant'): array
    {
        $started = microtime(true);

        $classIds = CourseClass::where('program_id', $programId)->pluck('id');
        $materials = ClassMaterial::whereIn('course_class_id', $classIds)
            ->orderBy('order_number')
            ->get(['id', 'title', 'brief_summary', 'content_blocks']);

        // Semantic/keyword retrieval over official materials
        $terms = collect(preg_split('/\s+/', Str::lower(preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $question) ?? '')) ?: [])
            ->filter(fn ($w) => mb_strlen($w) >= 3)
            ->values();

        $matchedMaterials = $materials->map(function ($m) use ($terms) {
            $haystack = Str::lower($m->title . ' ' . ($m->brief_summary ?? '') . ' ' . json_encode($m->content_blocks));
            $score = 0;
            foreach ($terms as $t) {
                if (str_contains($haystack, $t)) {
                    $score++;
                }
            }
            return ['material' => $m, 'score' => $score];
        })->sortByDesc('score')->take(3)->values();

        $refTitles = $matchedMaterials->map(fn ($item) => $item['material']->title)->values()->all();
        $insight = $userId ? ParticipantInsight::where('user_id', $userId)->where('program_id', $programId)->first() : null;

        $engineMode = 'local_rag';
        $answer = null;

        $aiUrl = rtrim((string) config('services.ai_engine.url', env('AI_ENGINE_URL', '')), '/');
        if ($aiUrl !== '' && !app()->runningUnitTests()) {
            try {
                $resp = Http::timeout(6)
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'X-AI-ENGINE-KEY' => (string) env('AI_ENGINE_API_KEY', ''),
                    ])
                    ->post($aiUrl . '/internal/v1/assistant/ask', [
                        'question' => $question,
                        'snapshot_id' => $programId,
                        'snapshot_context' => [
                            'role_context' => $roleContext,
                            'referenced_materials' => $refTitles,
                            'participant_insight' => $insight ? $insight->toArray() : null,
                        ],
                    ]);
                if ($resp->successful() && !empty($resp->json('answer'))) {
                    $answer = (string) $resp->json('answer');
                    $engineMode = (string) $resp->json('engine_mode', 'python_llm');
                }
            } catch (\Throwable $e) {
                $answer = null;
            }
        }

        if (!$answer) {
            $answer = $this->synthesizeGroundedReply($question, $roleContext, $matchedMaterials, $insight, $programId);
        }

        $latencyMs = max(1, (int) round((microtime(true) - $started) * 1000));

        AiInteraction::create([
            'user_id' => $userId,
            'program_id' => $programId,
            'role_context' => $roleContext,
            'question' => $question,
            'answer' => $answer,
            'referenced_materials' => $refTitles,
            'engine_mode' => $engineMode,
            'latency_ms' => $latencyMs,
        ]);

        return [
            'status' => 'ok',
            'engine_mode' => $engineMode,
            'latency_ms' => $latencyMs,
            'answer' => $answer,
            'referenced_materials' => $refTitles,
        ];
    }

    private function synthesizeGroundedReply(string $question, string $roleContext, $matchedMaterials, ?ParticipantInsight $insight, int $programId): string
    {
        $q = Str::lower($question);
        $topMat = $matchedMaterials->first()['material'] ?? null;

        if ($roleContext === 'facilitator') {
            $highCount = ParticipantInsight::where('program_id', $programId)->where('support_priority', 'high_support')->count();
            $attCount = ParticipantInsight::where('program_id', $programId)->where('support_priority', 'attention')->count();
            $reviewQuestions = QuestionAnalytic::where('evaluation_label', 'Tinjau')->count();

            return sprintf(
                'Ringkasan AI untuk Fasilitator (Program #%d): Saat ini terdapat %d peserta dengan prioritas pendampingan tinggi (High Support) dan %d peserta perlu perhatian (Attention). Pada analisis butir soal, terdapat %d soal yang ditandai "Tinjau" untuk diperiksa kesesuaian tingkat kesulitan/daya pembedanya. Gunakan tab Intervention Center untuk mencatat tindak lanjut pendampingan.',
                $programId,
                $highCount,
                $attCount,
                $reviewQuestions
            );
        }

        if (str_contains($q, 'progres') || str_contains($q, 'nilai') || str_contains($q, 'kehadiran') || str_contains($q, 'tugas')) {
            if ($insight) {
                return sprintf(
                    'Progres belajarmu saat ini: Kehadiran %.1f%%, Penyelesaian Tugas %.1f%%, Progres Modul %.1f%%, dan Rata-rata Nilai %.1f. Rekomendasi AI Buddy: %s',
                    $insight->attendance_rate,
                    $insight->assignment_completion_rate,
                    $insight->module_progress_rate,
                    $insight->avg_score,
                    $insight->ai_recommendation
                );
            }
            return 'Data progres belajarmu sedang disinkronkan. Pastikan kamu membuka materi kelas, mengisi presensi, dan mengumpulkan tugas tepat waktu.';
        }

        if ($topMat) {
            $summary = trim((string) ($topMat->brief_summary ?? ''));
            return sprintf(
                'Terkait pertanyaanmu, saya merujuk pada materi resmi "%s". %s Jika masih ada bagian yang sulit dipahami, kamu bisa membaca ulang modul tersebut atau berdiskusi dengan fasilitator kelas.',
                $topMat->title,
                $summary !== '' ? 'Ringkasan materi: ' . Str::limit(strip_tags($summary), 220) : 'Materi ini tersedia di daftar kelasmu.'
            );
        }

        return 'Halo! Saya AI Learning Buddy siap membantumu memahami materi kelas, mengecek progres kehadiran/tugas/nilai, dan memberikan rekomendasi belajar. Silakan sebutkan topik modul atau tanyakan progres belajarmu.';
    }
}
