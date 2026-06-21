<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class ComplaintTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    /**
     * Test participant must be logged in to submit complaint
     */
    public function test_must_be_logged_in_to_submit_complaint()
    {
        $response = $this->post(route('participant.complaints.store'), [
            'type' => 'IT',
            'subject' => 'Kendala website',
            'content' => 'Error 500 saat dibuka.',
        ]);

        $response->assertRedirect(route('login'));
    }

    /**
     * Test successful IT complaint submission
     */
    public function test_submit_it_complaint_successfully()
    {
        $userSession = [
            'id' => 99,
            'name' => 'Budi Sudarsono',
            'email' => 'budi@example.com',
        ];

        $response = $this->withSession([
            'user' => $userSession,
            'api_token' => 'dummy_token',
        ])->post(route('participant.complaints.store'), [
            'type' => 'IT',
            'subject' => 'Kendala website',
            'content' => 'Error 500 saat dibuka.',
        ]);

        $response->assertRedirect(route('participant.complaints.index'));
        $this->assertDatabaseHas('complaints', [
            'user_id' => 99,
            'type' => 'IT',
            'subject' => 'Kendala website',
            'content' => 'Error 500 saat dibuka.',
        ]);
    }

    /**
     * Test validation requires program_id for PROGRAM complaints
     */
    public function test_program_complaint_requires_program_id()
    {
        $userSession = [
            'id' => 99,
            'name' => 'Budi Sudarsono',
            'email' => 'budi@example.com',
        ];

        $response = $this->withSession([
            'user' => $userSession,
            'api_token' => 'dummy_token',
        ])->post(route('participant.complaints.store'), [
            'type' => 'PROGRAM',
            'subject' => 'Materi kurang lengkap',
            'content' => 'Modul 3 kosong.',
        ]);

        $response->assertSessionHasErrors(['program_id']);
    }

    /**
     * Test successful PROGRAM complaint submission
     */
    public function test_submit_program_complaint_successfully()
    {
        $userSession = [
            'id' => 99,
            'name' => 'Budi Sudarsono',
            'email' => 'budi@example.com',
        ];

        $myPrograms = [
            [
                'program_id' => 5,
                'program_name' => 'Belajar Hutan Lindung',
            ]
        ];

        $response = $this->withSession([
            'user' => $userSession,
            'my_programs' => $myPrograms,
            'api_token' => 'dummy_token',
        ])->post(route('participant.complaints.store'), [
            'type' => 'PROGRAM',
            'program_id' => 5,
            'subject' => 'Materi kurang lengkap',
            'content' => 'Modul 3 kosong.',
        ]);

        $response->assertRedirect(route('participant.complaints.index'));
        $this->assertDatabaseHas('complaints', [
            'user_id' => 99,
            'type' => 'PROGRAM',
            'program_id' => 5,
            'program_name' => 'Belajar Hutan Lindung',
            'subject' => 'Materi kurang lengkap',
        ]);
    }

    /**
     * Test successful PELANGGARAN complaint submission with offender_name
     */
    public function test_submit_pelanggaran_complaint_successfully()
    {
        $userSession = [
            'id' => 99,
            'name' => 'Budi Sudarsono',
            'email' => 'budi@example.com',
        ];

        $myPrograms = [
            [
                'program_id' => 5,
                'program_name' => 'Belajar Hutan Lindung',
            ]
        ];

        $response = $this->withSession([
            'user' => $userSession,
            'my_programs' => $myPrograms,
            'api_token' => 'dummy_token',
        ])->post(route('participant.complaints.store'), [
            'type' => 'PELANGGARAN',
            'program_id' => 5,
            'offender_name' => 'John Doe',
            'subject' => 'Kecurangan saat ujian',
            'content' => 'Saya melihat John Doe menyontek.',
        ]);

        $response->assertRedirect(route('participant.complaints.index'));
        $this->assertDatabaseHas('complaints', [
            'user_id' => 99,
            'type' => 'PELANGGARAN',
            'program_id' => 5,
            'offender_name' => 'John Doe',
            'subject' => 'Kecurangan saat ujian',
        ]);
    }

    /**
     * Test export PDF and CSV routes for admin
     */
    public function test_admin_export_complaints()
    {
        // Buat admin user
        $admin = User::factory()->create([
            'role' => 'super_admin',
        ]);

        // Submit dummy complaint
        Complaint::create([
            'user_id' => 10,
            'user_name' => 'Siswa',
            'user_email' => 'siswa@example.com',
            'type' => 'IT',
            'subject' => 'Error website',
            'content' => 'Website lambat',
            'status' => 'pending',
        ]);

        // Admin login
        $responsePdf = $this->actingAs($admin)->get(route('superadmin.complaints.export_pdf'));
        $responsePdf->assertStatus(200);
        $responsePdf->assertHeader('Content-Type', 'application/pdf');

        $responseCsv = $this->actingAs($admin)->get(route('superadmin.complaints.export_csv'));
        $responseCsv->assertStatus(200);
        $responseCsv->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
    }
}
