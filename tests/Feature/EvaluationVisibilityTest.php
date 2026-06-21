<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\{Evaluation, EvaluationQuestion, CourseClass, Attendance, AttendanceRecord, User};
use Carbon\Carbon;

class EvaluationVisibilityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper to mock logged-in participant session
     */
    private function getParticipantSession()
    {
        return [
            'user' => [
                'id' => 123,
                'name' => 'Budi Sudarsono',
                'email' => 'budi@example.com',
            ],
            'api_token' => 'dummy_token',
            'my_programs' => [
                [
                    'program_id' => 10,
                    'program_name' => 'Program Hijau',
                ]
            ]
        ];
    }

    /**
     * Test Program Evaluation is not visible when program classes are not yet finished
     */
    public function test_program_evaluation_not_visible_when_program_not_finished()
    {
        // 1. Create a class executing in the future (not finished)
        $courseClass = CourseClass::create([
            'program_id' => 10,
            'title' => 'Kelas Konservasi',
            'execution_date' => Carbon::now()->addDays(5)->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'location_type' => 'online',
        ]);

        // 2. Create a mandatory Program Evaluation
        $evaluation = Evaluation::create([
            'title' => 'Evaluasi Program Hijau',
            'target_type' => 'program',
            'target_id' => 10,
            'is_mandatory' => true,
        ]);

        // Add a question to the evaluation
        EvaluationQuestion::create([
            'evaluation_id' => $evaluation->id,
            'question_text' => 'Bagaimana tanggapan Anda?',
            'question_type' => 'text',
            'order_num' => 1,
            'is_required' => true,
        ]);

        // 3. Request participant page and check visibility
        $response = $this->withSession($this->getParticipantSession())
            ->get(route('participant.classes.index'));

        $response->assertStatus(200);
        // The evaluation modal header/title should NOT be seen
        $response->assertDontSee('Evaluasi Program Hijau');

        // 4. Try submitting directly via post, should fail with 403
        $submitResponse = $this->withSession($this->getParticipantSession())
            ->postJson(route('participant.evaluations.submit', $evaluation->id), [
                'answers' => [
                    1 => 'Sangat bagus'
                ]
            ]);
        
        $submitResponse->assertStatus(403);
        $this->assertFalse($submitResponse->json('success'));
        $this->assertStringContainsString('seluruh kelas dalam program ini selesai', $submitResponse->json('message'));
    }

    /**
     * Test Program Evaluation is visible when program classes are finished
     */
    public function test_program_evaluation_visible_when_program_classes_finished()
    {
        // 1. Create a class executing in the past (finished)
        $courseClass = CourseClass::create([
            'program_id' => 10,
            'title' => 'Kelas Konservasi',
            'execution_date' => Carbon::now()->subDays(5)->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'location_type' => 'online',
        ]);

        // 2. Create a mandatory Program Evaluation
        $evaluation = Evaluation::create([
            'title' => 'Evaluasi Program Hijau',
            'target_type' => 'program',
            'target_id' => 10,
            'is_mandatory' => true,
        ]);

        // Add a question to the evaluation
        $question = EvaluationQuestion::create([
            'evaluation_id' => $evaluation->id,
            'question_text' => 'Bagaimana tanggapan Anda?',
            'question_type' => 'text',
            'order_num' => 1,
            'is_required' => true,
        ]);

        // 3. Request participant page and check visibility
        $response = $this->withSession($this->getParticipantSession())
            ->get(route('participant.classes.index'));

        $response->assertStatus(200);
        // The evaluation modal header/title SHOULD be seen
        $response->assertSee('Evaluasi Program Hijau');

        // 4. Submit should succeed now
        $submitResponse = $this->withSession($this->getParticipantSession())
            ->postJson(route('participant.evaluations.submit', $evaluation->id), [
                'answers' => [
                    $question->id => 'Sangat bagus'
                ]
            ]);
        
        $submitResponse->assertStatus(200);
        $this->assertTrue($submitResponse->json('success'));
    }

    /**
     * Test Class Evaluation is not visible when participant only checks in to 1 of 2 attendance sessions (not 100% present)
     */
    public function test_class_evaluation_not_visible_when_participant_absent()
    {
        // Setup a dummy user in database to satisfy constraint checks
        $user = User::create([
            'id' => 123,
            'name' => 'Budi Sudarsono',
            'email' => 'budi@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        // 1. Create a class
        $courseClass = CourseClass::create([
            'program_id' => 10,
            'title' => 'Kelas Konservasi',
            'execution_date' => Carbon::now()->subDays(1)->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'location_type' => 'online',
        ]);

        // Create 2 attendance sessions for this class
        $attendance1 = Attendance::create([
            'course_class_id' => $courseClass->id,
            'title' => 'Presensi Masuk',
            'type' => 'click',
            'open_time' => Carbon::now()->subDays(1)->format('Y-m-d H:i:s'),
            'duration_minutes' => 60,
        ]);

        $attendance2 = Attendance::create([
            'course_class_id' => $courseClass->id,
            'title' => 'Presensi Keluar',
            'type' => 'click',
            'open_time' => Carbon::now()->subDays(1)->addHours(2)->format('Y-m-d H:i:s'),
            'duration_minutes' => 60,
        ]);

        // Participant only checks in for the first session (50% present)
        AttendanceRecord::create([
            'attendance_id' => $attendance1->id,
            'user_id' => 123,
            'submitted_at' => Carbon::now()->subDays(1)->format('Y-m-d H:i:s'),
        ]);

        // 2. Create a mandatory Class Evaluation
        $evaluation = Evaluation::create([
            'title' => 'Evaluasi Kelas Konservasi',
            'target_type' => 'class',
            'target_id' => $courseClass->id,
            'is_mandatory' => true,
        ]);

        // Add a question to the evaluation
        EvaluationQuestion::create([
            'evaluation_id' => $evaluation->id,
            'question_text' => 'Bagaimana tanggapan Anda?',
            'question_type' => 'text',
            'order_num' => 1,
            'is_required' => true,
        ]);

        // 3. Request participant page and check visibility
        $response = $this->withSession($this->getParticipantSession())
            ->get(route('participant.classes.index'));

        $response->assertStatus(200);
        // The evaluation modal header/title should NOT be seen
        $response->assertDontSee('Evaluasi Kelas Konservasi');

        // 4. Try submitting directly, should fail with 403
        $submitResponse = $this->withSession($this->getParticipantSession())
            ->postJson(route('participant.evaluations.submit', $evaluation->id), [
                'answers' => [
                    1 => 'Bagus sekali kelasnya'
                ]
            ]);
        
        $submitResponse->assertStatus(403);
        $this->assertFalse($submitResponse->json('success'));
        $this->assertStringContainsString('Hadir Lengkap (100%)', $submitResponse->json('message'));
    }

    /**
     * Test Class Evaluation is visible when participant is present in all attendance sessions (100% present)
     */
    public function test_class_evaluation_visible_when_participant_present()
    {
        // Setup a dummy user in database to satisfy constraint checks
        $user = User::create([
            'id' => 123,
            'name' => 'Budi Sudarsono',
            'email' => 'budi@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        // 1. Create a class
        $courseClass = CourseClass::create([
            'program_id' => 10,
            'title' => 'Kelas Konservasi',
            'execution_date' => Carbon::now()->subDays(1)->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'location_type' => 'online',
        ]);

        // Create 2 attendance sessions for this class
        $attendance1 = Attendance::create([
            'course_class_id' => $courseClass->id,
            'title' => 'Presensi Masuk',
            'type' => 'click',
            'open_time' => Carbon::now()->subDays(1)->format('Y-m-d H:i:s'),
            'duration_minutes' => 60,
        ]);

        $attendance2 = Attendance::create([
            'course_class_id' => $courseClass->id,
            'title' => 'Presensi Keluar',
            'type' => 'click',
            'open_time' => Carbon::now()->subDays(1)->addHours(2)->format('Y-m-d H:i:s'),
            'duration_minutes' => 60,
        ]);

        // Create attendance record for the participant for BOTH sessions (100% Hadir)
        AttendanceRecord::create([
            'attendance_id' => $attendance1->id,
            'user_id' => 123,
            'submitted_at' => Carbon::now()->subDays(1)->format('Y-m-d H:i:s'),
        ]);

        AttendanceRecord::create([
            'attendance_id' => $attendance2->id,
            'user_id' => 123,
            'submitted_at' => Carbon::now()->subDays(1)->addHours(2)->format('Y-m-d H:i:s'),
        ]);

        // 2. Create a mandatory Class Evaluation
        $evaluation = Evaluation::create([
            'title' => 'Evaluasi Kelas Konservasi',
            'target_type' => 'class',
            'target_id' => $courseClass->id,
            'is_mandatory' => true,
        ]);

        // Add a question to the evaluation
        $question = EvaluationQuestion::create([
            'evaluation_id' => $evaluation->id,
            'question_text' => 'Bagaimana tanggapan Anda?',
            'question_type' => 'text',
            'order_num' => 1,
            'is_required' => true,
        ]);

        // 3. Request participant page and check visibility
        $response = $this->withSession($this->getParticipantSession())
            ->get(route('participant.classes.index'));

        $response->assertStatus(200);
        // The evaluation modal header/title SHOULD be seen
        $response->assertSee('Evaluasi Kelas Konservasi');

        // 4. Try submitting directly, should succeed with 200
        $submitResponse = $this->withSession($this->getParticipantSession())
            ->postJson(route('participant.evaluations.submit', $evaluation->id), [
                'answers' => [
                    $question->id => 'Bagus sekali kelasnya'
                ]
            ]);
        
        $submitResponse->assertStatus(200);
        $this->assertTrue($submitResponse->json('success'));
    }
}
