<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\{Attendance, CourseClass, User};
use Carbon\Carbon;

class AttendanceTokenFeedbackTest extends TestCase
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
     * Test submitting wrong token fails and returns warning
     */
    public function test_submitting_wrong_token_fails()
    {
        // 1. Create a class
        $courseClass = CourseClass::create([
            'program_id' => 10,
            'title' => 'Kelas Konservasi',
            'execution_date' => Carbon::now()->format('Y-m-d'),
            'start_time' => '00:00:00',
            'end_time' => '23:59:59',
            'location_type' => 'online',
        ]);

        // 2. Create attendance session with token YOTA2026
        $attendance = Attendance::create([
            'course_class_id' => $courseClass->id,
            'title' => 'Sesi Absensi Pagi',
            'type' => 'token',
            'token_code' => 'YOTA2026',
            'open_time' => Carbon::now()->subMinutes(10)->format('Y-m-d H:i:s'),
            'duration_minutes' => 60,
        ]);

        // 3. Post wrong token
        $response = $this->withSession($this->getParticipantSession())
            ->post(route('participant.attendances.submit', $attendance->id), [
                'token' => 'SALAH123'
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error', 'Kode token salah! Silakan periksa kembali kode token Anda.');
    }

    /**
     * Test submitting token with different case and spacing succeeds
     */
    public function test_submitting_token_case_and_whitespace_insensitive_succeeds()
    {
        // Setup a dummy user in database to satisfy database constraint checks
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
            'execution_date' => Carbon::now()->format('Y-m-d'),
            'start_time' => '00:00:00',
            'end_time' => '23:59:59',
            'location_type' => 'online',
        ]);

        // 2. Create attendance session with token YOTA2026
        $attendance = Attendance::create([
            'course_class_id' => $courseClass->id,
            'title' => 'Sesi Absensi Pagi',
            'type' => 'token',
            'token_code' => 'YOTA2026',
            'open_time' => Carbon::now()->subMinutes(10)->format('Y-m-d H:i:s'),
            'duration_minutes' => 60,
        ]);

        // 3. Post lowercase token with spaces " yota2026 "
        $response = $this->withSession($this->getParticipantSession())
            ->post(route('participant.attendances.submit', $attendance->id), [
                'token' => '  yota2026  '
            ]);

        $response->assertRedirect(route('participant.classes.show', $courseClass->id));
        $response->assertSessionHas('success', 'Presensi berhasil disimpan!');
    }
}
