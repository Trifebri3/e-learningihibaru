<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Services\AiBuddyService;
use App\Services\CareClientService;
use App\Services\LearningIntelligenceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParticipantAiBuddyController extends Controller
{
    public function __construct(
        private AiBuddyService $aiBuddyService,
        private LearningIntelligenceService $intelligenceService
    ) {
    }

    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:2', 'max:500'],
            'program_id' => ['nullable', 'integer'],
        ]);

        $sessionUser = session('user', []);
        $userId = $sessionUser['id'] ?? auth()->id();
        $programId = (int) ($validated['program_id'] ?? session('active_program_id', 1));

        return response()->json(
            $this->aiBuddyService->ask($validated['question'], $userId ? (int) $userId : null, $programId, 'participant')
        );
    }

    public function trackEvent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'event_type' => ['required', 'string', 'max:60'],
            'program_id' => ['nullable', 'integer'],
            'course_class_id' => ['nullable', 'integer'],
            'module_id' => ['nullable', 'integer'],
            'duration_seconds' => ['nullable', 'integer', 'min:0', 'max:86400'],
            'metadata' => ['nullable', 'array'],
        ]);

        $sessionUser = session('user', []);
        $userId = $sessionUser['id'] ?? auth()->id();

        $ev = $this->intelligenceService->trackEvent(
            $userId ? (int) $userId : null,
            $validated['event_type'],
            $validated['program_id'] ?? null,
            $validated['course_class_id'] ?? null,
            $validated['module_id'] ?? null,
            (int) ($validated['duration_seconds'] ?? 0),
            $validated['metadata'] ?? []
        );

        return response()->json(['status' => 'ok', 'event_id' => $ev->id]);
    }

    public function submitCareTicket(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'service_type' => ['nullable', 'string', 'max:60'],
            'subject' => ['required', 'string', 'max:220'],
            'description' => ['required', 'string', 'max:3000'],
            'page_url' => ['nullable', 'string', 'max:255'],
        ]);

        $sessionUser = session('user', []);
        $userId = $sessionUser['id'] ?? auth()->id();

        $res = CareClientService::submitTicket([
            'source' => 'elearning',
            'service_type' => $validated['service_type'] ?? 'technical_support',
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'user' => [
                'external_id' => $userId ? ('EL-' . $userId) : null,
                'name' => $sessionUser['name'] ?? auth()->user()?->name ?? 'Peserta E-Learning',
                'email' => $sessionUser['email'] ?? auth()->user()?->email ?? null,
            ],
            'context' => [
                'platform' => 'E-Learning',
                'program_id' => session('active_program_id'),
                'page_url' => $validated['page_url'] ?? $request->headers->get('referer'),
            ],
        ]);

        return response()->json($res, ($res['success'] ?? false) ? 201 : 422);
    }
}
