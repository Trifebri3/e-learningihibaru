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

    public function test_sso_callback_syncs_super_admin_role_automatically(): void
    {
        Http::fake([
            '*/sso/validate' => Http::response([
                'status' => 'success',
                'data' => [
                    'token' => 'sanctum-sa-token',
                    'user' => [
                        'id' => 1,
                        'name' => 'Super Admin Pusat',
                        'email' => 'superadmin@example.com',
                        'avatar' => null,
                        'role' => 'super_admin',
                        'roles' => ['Super Admin'],
                        'managed_program_ids' => [],
                    ],
                    'programs' => [],
                ],
            ], 200),
        ]);

        $this->get('/sso/callback?token=' . str_repeat('c', 64))
            ->assertRedirect(route('superadmin.dashboard'));

        $this->assertAuthenticated();
        $this->assertSame('super_admin', auth()->user()->role);
        $this->assertSame('superadmin@example.com', auth()->user()->email);
    }

    public function test_sso_callback_syncs_admin_program_role_and_delegations_automatically(): void
    {
        Http::fake([
            '*/sso/validate' => Http::response([
                'status' => 'success',
                'data' => [
                    'token' => 'sanctum-ap-token',
                    'user' => [
                        'id' => 2,
                        'name' => 'Admin Program Pusat',
                        'email' => 'adminprog@instituthijauindonesia.or.id',
                        'avatar' => null,
                        'role' => 'admin_program',
                        'roles' => ['Admin Program'],
                        'managed_program_ids' => [10, 20],
                    ],
                    'programs' => [],
                ],
            ], 200),
        ]);

        $this->get('/sso/callback?token=' . str_repeat('d', 64))
            ->assertRedirect(route('adminprogram.dashboard'));

        $this->assertAuthenticated();
        $this->assertSame('admin_program', auth()->user()->role);
        $this->assertEqualsCanonicalizing([10, 20], auth()->user()->getManageableProgramIds());
    }

    public function test_admin_login_form_authenticates_via_master_portal_program(): void
    {
        Http::fake([
            '*/auth/login' => Http::response([
                'status' => 'success',
                'data' => [
                    'token' => 'sanctum-admin-login',
                    'user' => [
                        'id' => 10,
                        'name' => 'Admin Terpusat',
                        'email' => 'admin.terpusat@instituthijauindonesia.or.id',
                        'avatar' => null,
                        'role' => 'admin_program',
                        'roles' => ['Admin Program'],
                        'managed_program_ids' => [5],
                    ],
                    'programs' => [],
                ],
            ], 200),
        ]);

        $this->get(route('admin.login'))
            ->assertStatus(200)
            ->assertSee('Masuk Admin dengan Google');

        $this->post(route('admin.login.process'), [
            'email' => 'admin.terpusat@instituthijauindonesia.or.id',
            'password' => 'secret123',
        ])->assertRedirect(route('adminprogram.dashboard'));

        $this->assertAuthenticated();
        $this->assertEquals([5], auth()->user()->getManageableProgramIds());
    }

    public function test_non_official_email_is_downgraded_from_admin_program_on_sso(): void
    {
        Http::fake([
            '*/sso/validate' => Http::response([
                'status' => 'success',
                'data' => [
                    'token' => 'sanctum-non-official',
                    'user' => [
                        'id' => 30,
                        'name' => 'Bukan Resmi',
                        'email' => 'bukan.resmi@gmail.com',
                        'avatar' => null,
                        'role' => 'admin_program',
                        'roles' => ['Admin Program'],
                        'managed_program_ids' => [5],
                    ],
                    'programs' => [],
                ],
            ], 200),
        ]);

        $this->get('/sso/callback?token=' . str_repeat('f', 64))
            ->assertRedirect(route('dashboard'));

        $this->assertGuest();
    }

    public function test_admin_can_switch_to_participant_mode_and_back_to_admin_panel(): void
    {
        $admin = \App\Models\User::create([
            'name' => 'Admin Switch',
            'email' => 'switch@instituthijauindonesia.or.id',
            'password' => bcrypt('password123'),
            'role' => 'admin_program',
        ]);

        // 1. Switch ke Mode Peserta
        $this->actingAs($admin)
            ->post(route('mode.switch.participant'))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('view_as_participant', true);

        // 2. Dashboard peserta bisa diakses & menampilkan tombol Mode Admin
        $this->actingAs($admin)
            ->withSession([
                'view_as_participant' => true,
                'user' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'avatar' => null,
                ],
                'my_programs' => [],
            ])
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Mode Admin');

        // 3. Kembali ke Mode Admin
        $this->actingAs($admin)
            ->withSession(['view_as_participant' => true])
            ->post(route('mode.switch.admin'))
            ->assertRedirect(route('adminprogram.dashboard'))
            ->assertSessionMissing('view_as_participant');
    }
}
