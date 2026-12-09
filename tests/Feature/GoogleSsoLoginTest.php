<?php

namespace Tests\Feature;

use App\Models\CourseClass;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleSsoLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_shows_google_sso_button_and_redirects_to_portal_program(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Masuk dengan Google')
            ->assertSee(route('login.google'));

        $response = $this->get(route('login.google'));
        $response->assertRedirect(config('services.master.web_url') . '/auth/google?intended=elearning');
    }

    public function test_sso_callback_stores_session_and_detects_programs_and_classes(): void
    {
        $courseClass = CourseClass::create([
            'program_id' => 77,
            'title' => 'Pengantar Ekonomi Sirkular',
            'description' => 'Materi kelas inti',
            'execution_date' => now()->addDays(2)->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'location_type' => 'online',
            'zoom_link' => 'https://zoom.us/j/123456',
        ]);

        $validToken = str_repeat('a', 64);

        Http::fake([
            '*/sso/validate' => Http::response([
                'status' => 'success',
                'message' => 'Login SSO berhasil',
                'data' => [
                    'token' => 'sanctum-token-google-user',
                    'user' => [
                        'id' => 55,
                        'name' => 'Citra Google',
                        'email' => 'citra@example.com',
                        'avatar' => 'https://lh3.googleusercontent.com/citra.jpg',
                    ],
                    'programs' => [
                        [
                            'program_id' => 77,
                            'program_name' => 'Sekolah Hijau 2026',
                            'program_description' => 'Kurikulum hijau nasional',
                            'banner_path' => null,
                            'logo_path' => null,
                            'nomor_induk' => 'IHI-2026-077',
                        ],
                    ],
                ],
            ], 200),
            '*/user/programs' => Http::response([
                'status' => 'success',
                'data' => [
                    [
                        'program_id' => 77,
                        'program_name' => 'Sekolah Hijau 2026',
                        'program_description' => 'Kurikulum hijau nasional',
                        'banner_path' => null,
                        'logo_path' => null,
                        'nomor_induk' => 'IHI-2026-077',
                    ],
                ],
            ], 200),
            '*/auth/me' => Http::response([
                'status' => 'success',
                'data' => [
                    'id' => 55,
                    'name' => 'Citra Google',
                    'email' => 'citra@example.com',
                    'avatar' => 'https://lh3.googleusercontent.com/citra.jpg',
                ],
            ], 200),
        ]);

        $response = $this->get('/sso/callback?token=' . $validToken);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('api_token', 'sanctum-token-google-user');
        $response->assertSessionHas('user.id', 55);
        $response->assertSessionHas('my_programs.0.program_id', 77);

        // Pastikan dashboard, program dashboard, dan kelas peserta mendeteksi kelasnya dengan lengkap
        $this->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Citra Google')
            ->assertSee('Sekolah Hijau 2026')
            ->assertSee('Pengantar Ekonomi Sirkular');

        $this->get(route('program.dashboard', 77))
            ->assertStatus(200)
            ->assertSee('Sekolah Hijau 2026')
            ->assertSee('Pengantar Ekonomi Sirkular');

        $this->get(route('participant.classes.index'))
            ->assertStatus(200)
            ->assertSee($courseClass->title);
    }

    public function test_sso_callback_rejects_invalid_and_expired_tokens(): void
    {
        $this->get('/sso/callback?token=short')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        Http::fake([
            '*/sso/validate' => Http::response([
                'status' => 'error',
                'message' => 'Token SSO tidak valid atau telah kedaluwarsa.',
            ], 401),
        ]);

        $this->get('/sso/callback?token=' . str_repeat('b', 64))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Token SSO tidak valid atau telah kedaluwarsa.');
    }

    public function test_dashboard_auto_syncs_newly_approved_programs_from_master(): void
    {
        Http::fake([
            '*/user/programs' => Http::response([
                'status' => 'success',
                'data' => [
                    [
                        'program_id' => 88,
                        'program_name' => 'Program Baru Disetujui',
                        'program_description' => 'Deskripsi',
                        'banner_path' => null,
                        'logo_path' => null,
                        'nomor_induk' => 'IHI-2026-088',
                    ],
                ],
            ], 200),
            '*/auth/me' => Http::response([
                'status' => 'success',
                'data' => [
                    'id' => 99,
                    'name' => 'Nama Terupdate',
                    'email' => 'user99@example.com',
                    'avatar' => 'https://lh3.googleusercontent.com/u99.jpg',
                ],
            ], 200),
        ]);

        $response = $this->withSession([
            'api_token' => 'valid-sanctum-token',
            'user' => [
                'id' => 99,
                'name' => 'Nama Lama',
                'email' => 'user99@example.com',
                'avatar' => null,
            ],
            'my_programs' => [],
        ])->get(route('dashboard'));

        $response->assertStatus(200)
            ->assertSee('Nama Terupdate')
            ->assertSee('Program Baru Disetujui');
    }
}
