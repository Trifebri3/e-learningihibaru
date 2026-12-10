<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use App\Models\AiInteraction;
use App\Models\CourseClass;
use App\Models\Intervention;
use App\Models\ParticipantInsight;
use App\Models\QuestionAnalytic;
use App\Models\Quiz;
use App\Services\AiBuddyService;
use App\Services\LearningIntelligenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SmartLmsIntelligenceController extends Controller
{
    public function __construct(
        private LearningIntelligenceService $intelligenceService,
        private AiBuddyService $aiBuddyService
    ) {
    }

    public function index(Request $request)
    {
        $programId = $request->integer('program_id')
            ?: (int) (CourseClass::query()->value('program_id') ?? 1);

        $availablePrograms = CourseClass::query()
            ->select('program_id')
            ->distinct()
            ->pluck('program_id')
            ->filter()
            ->values();

        if ($availablePrograms->isEmpty()) {
            $availablePrograms = collect([$programId]);
        }

        // Resolve Program Names & Participant Names/Emails from Master Portal API (with local fallback)
        $programNames = $this->fetchMasterProgramNames();
        $participantsMap = $this->fetchMasterProgramParticipants($programId);

        $overview = $this->intelligenceService->computeProgramIntelligence($programId);

        $courseClassId = $request->integer('course_class_id') ?: null;
        $allClasses = CourseClass::where('program_id', $programId)->orderBy('execution_date')->get(['id', 'title']);
        $classModuleIntel = $this->intelligenceService->computeClassAndModuleIntelligence($programId, $courseClassId);

        $participants = ParticipantInsight::query()
            ->with('user:id,name,email')
            ->where('program_id', $programId)
            ->orderByRaw("CASE support_priority WHEN 'high_support' THEN 1 WHEN 'attention' THEN 2 ELSE 3 END")
            ->orderBy('engagement_score')
            ->paginate(15)
            ->withQueryString();

        $quizIds = Quiz::whereIn('course_class_id', CourseClass::where('program_id', $programId)->pluck('id'))->pluck('id');
        $quizzesList = Quiz::whereIn('id', $quizIds)->orderBy('id')->get(['id', 'title']);
        $selectedQuizId = $request->integer('quiz_id') ?: null;

        $qaQuery = QuestionAnalytic::query()
            ->with('quiz:id,title')
            ->whereIn('quiz_id', $quizIds);
        if ($selectedQuizId) {
            $qaQuery->where('quiz_id', $selectedQuizId);
        }

        $questionAnalytics = $qaQuery
            ->orderBy('difficulty_index')
            ->orderBy('quiz_id')
            ->orderBy('question_index')
            ->get();

        $mostMissedQuestions = $questionAnalytics
            ->filter(fn ($q) => $q->attempts_count > 0)
            ->sortBy('difficulty_index')
            ->take(6)
            ->values();

        $interventions = Intervention::query()
            ->with(['participant:id,name,email', 'facilitator:id,name'])
            ->where('program_id', $programId)
            ->latest('id')
            ->limit(25)
            ->get();

        $recentBuddyLogs = AiInteraction::query()
            ->where('program_id', $programId)
            ->latest('id')
            ->limit(10)
            ->get();

        return view('adminprogram.intelligence.index', compact(
            'programId',
            'courseClassId',
            'allClasses',
            'availablePrograms',
            'programNames',
            'participantsMap',
            'overview',
            'classModuleIntel',
            'participants',
            'questionAnalytics',
            'mostMissedQuestions',
            'quizzesList',
            'selectedQuizId',
            'interventions',
            'recentBuddyLogs'
        ));
    }

    private function fetchMasterProgramNames(): array
    {
        if (app()->runningUnitTests()) {
            return [];
        }

        return Cache::remember('smart_lms_master_programs_map', 600, function () {
            $map = [];
            try {
                $base = rtrim((string) env('MASTER_API_URL', ''), '/');
                if ($base !== '') {
                    $resp = Http::timeout(4)->withoutVerifying()->get($base . '/programs');
                    if ($resp->successful()) {
                        foreach ($resp->json('data', []) as $p) {
                            if (isset($p['id'])) {
                                $map[(int) $p['id']] = $p['name'] ?? $p['program_name'] ?? ('Program #' . $p['id']);
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
            }
            return $map;
        });
    }

    private function fetchMasterProgramParticipants(int $programId): array
    {
        if (app()->runningUnitTests()) {
            return [];
        }

        return Cache::remember('smart_lms_master_participants_' . $programId, 300, function () use ($programId) {
            $map = [];
            try {
                $base = rtrim((string) env('MASTER_API_URL', ''), '/');
                if ($base !== '') {
                    $resp = Http::timeout(4)->withoutVerifying()->get($base . '/programs/' . $programId . '/participants');
                    if ($resp->successful()) {
                        foreach ($resp->json('data', []) as $u) {
                            if (isset($u['id'])) {
                                $map[(int) $u['id']] = [
                                    'name' => $u['name'] ?? ('Peserta #' . $u['id']),
                                    'email' => $u['email'] ?? '',
                                ];
                            }
                        }
                    }
                }
            } catch (\Throwable $e) {
            }
            return $map;
        });
    }

    public function recompute(Request $request)
    {
        $programId = $request->integer('program_id', 1);
        $this->intelligenceService->computeProgramIntelligence($programId);

        return redirect()->route('adminprogram.intelligence.index', ['program_id' => $programId])
            ->with('success', 'Smart LMS Intelligence & Analisis Butir Soal berhasil diperbarui.');
    }

    public function storeIntervention(Request $request)
    {
        $validated = $request->validate([
            'participant_user_id' => ['required', 'integer'],
            'program_id' => ['required', 'integer'],
            'finding_summary' => ['required', 'string', 'max:1000'],
            'action_type' => ['required', 'in:consult,reminder,enrichment,care_escalation'],
            'action_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Intervention::create([
            'participant_user_id' => $validated['participant_user_id'],
            'program_id' => $validated['program_id'],
            'facilitator_user_id' => Auth::id(),
            'trigger_source' => 'ai_alert',
            'finding_summary' => $validated['finding_summary'],
            'action_type' => $validated['action_type'],
            'action_notes' => $validated['action_notes'] ?? null,
            'status' => 'in_progress',
        ]);

        return redirect()->route('adminprogram.intelligence.index', ['program_id' => $validated['program_id']])
            ->with('success', 'Tindak lanjut (Intervention) berhasil dicatat.');
    }

    public function resolveIntervention(Request $request, Intervention $intervention)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved'],
            'outcome_notes' => ['nullable', 'string', 'max:1000'],
            'outcome_improved' => ['nullable', 'boolean'],
        ]);

        $intervention->update([
            'status' => $validated['status'],
            'outcome_notes' => $validated['outcome_notes'] ?? $intervention->outcome_notes,
            'outcome_improved' => $validated['outcome_improved'] ?? $intervention->outcome_improved,
            'resolved_at' => $validated['status'] === 'resolved' ? now() : null,
        ]);

        return redirect()->route('adminprogram.intelligence.index', ['program_id' => $intervention->program_id])
            ->with('success', 'Evaluasi hasil tindak lanjut diperbarui.');
    }

    public function askFacilitatorBuddy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:3', 'max:500'],
            'program_id' => ['required', 'integer'],
        ]);

        return response()->json(
            $this->aiBuddyService->ask($validated['question'], Auth::id(), (int) $validated['program_id'], 'facilitator')
        );
    }
}
