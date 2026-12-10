<?php

namespace Tests\Feature;

use App\Models\ClassMaterial;
use App\Models\CourseClass;
use App\Models\Intervention;
use App\Models\ParticipantInsight;
use App\Models\QuestionAnalytic;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\AiBuddyService;
use App\Services\LearningIntelligenceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmartLmsIntelligenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_smart_lms_intelligence_ctt_and_ai_buddy_and_interventions(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Program',
            'email' => 'admin.prog@instituthijauindonesia.or.id',
            'role' => 'admin_program',
        ]);

        $studentHigh = User::factory()->create([
            'name' => 'Siswa Rajin',
            'email' => 'rajin@example.com',
            'role' => 'student',
        ]);

        $studentAtRisk = User::factory()->create([
            'name' => 'Siswa Butuh Dukungan',
            'email' => 'butuh@example.com',
            'role' => 'student',
        ]);

        $class = CourseClass::create([
            'program_id' => 12,
            'title' => 'Ekologi & Teknologi Hijau',
            'description' => 'Kelas inti pembelajaran',
            'execution_date' => now()->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'location_type' => 'online',
        ]);

        ClassMaterial::create([
            'course_class_id' => $class->id,
            'title' => 'Modul 2: Ekonomi Sirkular',
            'brief_summary' => 'Pembahasan pengelolaan limbah plastik menjadi produk bernilai ekonomi.',
            'content_blocks' => [['type' => 'text', 'content' => 'Ekonomi sirkular mengurangi sampah.']],
            'order_number' => 2,
            'is_mandatory' => true,
        ]);

        $quiz = Quiz::create([
            'course_class_id' => $class->id,
            'title' => 'Pre-Test Modul 2',
            'start_time' => now()->subHour(),
            'end_time' => now()->addHour(),
            'duration_minutes' => 30,
            'passing_grade' => 70,
            'max_attempts' => 2,
            'questions_schema' => [
                ['question' => 'Apa prinsip utama ekonomi sirkular?', 'correct_answer' => 'A'],
                ['question' => 'Soal sangat sulit tanpa konteks?', 'correct_answer' => 'C'],
            ],
        ]);

        $postQuiz = Quiz::create([
            'course_class_id' => $class->id,
            'title' => 'Post-Test Modul 2',
            'start_time' => now()->subHour(),
            'end_time' => now()->addHour(),
            'duration_minutes' => 30,
            'passing_grade' => 70,
            'max_attempts' => 2,
            'questions_schema' => [
                ['question' => 'Apa prinsip utama ekonomi sirkular?', 'correct_answer' => 'A'],
            ],
        ]);

        QuizAttempt::create([
            'quiz_id' => $postQuiz->id,
            'user_id' => $studentHigh->id,
            'attempt_number' => 1,
            'answers_data' => [0 => 'A'],
            'started_at' => now()->subMinutes(10),
            'finished_at' => now()->subMinutes(5),
            'total_score' => 90,
            'status' => 'graded',
        ]);

        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $studentHigh->id,
            'attempt_number' => 1,
            'answers_data' => [0 => 'A', 1 => 'B'],
            'started_at' => now()->subMinutes(20),
            'finished_at' => now()->subMinutes(10),
            'total_score' => 50,
            'status' => 'graded',
        ]);

        QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $studentAtRisk->id,
            'attempt_number' => 1,
            'answers_data' => [0 => 'A', 1 => 'D'],
            'started_at' => now()->subMinutes(20),
            'finished_at' => now()->subMinutes(12),
            'total_score' => 50,
            'status' => 'graded',
        ]);

        // 1. Admin Intelligence Dashboard & CTT
        $this->actingAs($admin)
            ->get(route('adminprogram.intelligence.index', ['program_id' => 12]))
            ->assertStatus(200)
            ->assertSee('Smart LMS Intelligence')
            ->assertSee('Siswa Butuh Dukungan');

        $this->assertDatabaseHas('question_analytics', [
            'quiz_id' => $quiz->id,
            'question_index' => 0,
            'evaluation_label' => 'Mudah',
        ]);
        $this->assertDatabaseHas('question_analytics', [
            'quiz_id' => $quiz->id,
            'question_index' => 1,
            'evaluation_label' => 'Tinjau',
        ]);

        $riskInsight = ParticipantInsight::where('user_id', $studentAtRisk->id)->where('program_id', 12)->first();
        $this->assertNotNull($riskInsight);
        $this->assertSame('high_support', $riskInsight->support_priority);

        // 2. Intervention workflow
        $this->actingAs($admin)
            ->post(route('adminprogram.intelligence.interventions.store'), [
                'participant_user_id' => $studentAtRisk->id,
                'program_id' => 12,
                'finding_summary' => 'Progres modul masih 0%',
                'action_type' => 'consult',
            ])
            ->assertRedirect();

        $intervention = Intervention::first();
        $this->assertNotNull($intervention);

        $this->actingAs($admin)
            ->patch(route('adminprogram.intelligence.interventions.resolve', $intervention->id), [
                'status' => 'resolved',
                'outcome_notes' => 'Peserta sudah dibimbing dan mulai membaca modul',
                'outcome_improved' => 1,
            ])
            ->assertRedirect();

        $this->assertSame('resolved', $intervention->fresh()->status);

        // 3. AI Buddy for Participant & Learning Event Tracking
        $this->withSession([
            'api_token' => 'test-token',
            'user' => ['id' => $studentAtRisk->id, 'name' => $studentAtRisk->name, 'email' => $studentAtRisk->email],
            'active_program_id' => 12,
        ])->postJson(route('participant.ai-buddy.ask'), [
            'question' => 'Saya masih kesulitan memahami ekonomi sirkular pada modul 2',
            'program_id' => 12,
        ])
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonFragment(['Modul 2: Ekonomi Sirkular']);

        $this->withSession([
            'api_token' => 'test-token',
            'user' => ['id' => $studentAtRisk->id, 'name' => $studentAtRisk->name, 'email' => $studentAtRisk->email],
        ])->postJson(route('participant.learning-events.track'), [
            'event_type' => 'module_opened',
            'program_id' => 12,
            'course_class_id' => $class->id,
            'duration_seconds' => 120,
        ])
            ->assertOk()
            ->assertJsonPath('status', 'ok');

        $this->assertDatabaseHas('learning_events', [
            'user_id' => $studentAtRisk->id,
            'event_type' => 'module_opened',
            'duration_seconds' => 120,
        ]);

        // 4. Per-Class, Per-Module & Pre-Test vs Post-Test Gain
        $classIntel = app(LearningIntelligenceService::class)->computeClassAndModuleIntelligence(12, $class->id);
        $this->assertCount(1, $classIntel['classes']);
        $this->assertCount(1, $classIntel['modules']);
        $this->assertCount(1, $classIntel['pre_post_tests']);
        $this->assertSame(40.0, $classIntel['pre_post_tests'][0]['learning_gain']);
        $this->assertSame(1, $classIntel['pre_post_tests'][0]['improved_users']);
    }
}
