<?php

namespace Tests\Feature;

use Tests\TestCase;

class SessionAndErrorHandlingTest extends TestCase
{
    public function test_custom_webp_icons_exist_in_public_directory(): void
    {
        $icons = [
            'welcome.webp',
            'development.webp',
            'task.webp',
            'error.webp',
            'success.webp',
            'announcement.webp',
            'empty-material.webp',
        ];

        foreach ($icons as $icon) {
            $path = public_path('images/icons/' . $icon);
            $this->assertFileExists($path, "Ikon {$icon} harus tersedia di public/images/icons/");
        }
    }

    public function test_keep_alive_endpoint_returns_csrf_and_guest_status(): void
    {
        $response = $this->getJson('/session/keep-alive');

        $response->assertStatus(200)
            ->assertJsonStructure(['authenticated', 'csrf_token', 'server_time'])
            ->assertJson(['authenticated' => false]);

        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_keep_alive_endpoint_returns_authenticated_true_when_session_has_token(): void
    {
        $response = $this->withSession([
            'api_token' => 'test-token-123',
            'user' => ['id' => 1, 'name' => 'Peserta Uji'],
        ])->getJson('/session/keep-alive');

        $response->assertStatus(200)
            ->assertJson(['authenticated' => true]);
    }

    public function test_unknown_route_renders_friendly_custom_404_with_icon(): void
    {
        $response = $this->get('/halaman-tidak-ditemukan-xyz-123');

        $response->assertStatus(404)
            ->assertSee('Halaman Tidak Ditemukan', false)
            ->assertSee('images/icons/development.webp', false);
    }

    public function test_unknown_json_route_returns_structured_json_404(): void
    {
        $response = $this->getJson('/api/endpoint-tidak-ditemukan-xyz');

        $response->assertStatus(404)
            ->assertJson([
                'status' => 'error',
                'code' => 404,
            ]);
    }

    public function test_all_custom_error_views_render_cleanly(): void
    {
        $codes = [401, 403, 404, 419, 429, 500, 503];

        foreach ($codes as $code) {
            $html = view("errors.{$code}")->render();
            $this->assertStringContainsString('images/icons/', $html);
            $this->assertStringContainsString("Status {$code}", $html);
        }
    }

    public function test_animated_system_notifications_component_renders_with_flash_and_validation_errors(): void
    {
        $bag = new \Illuminate\Support\ViewErrorBag();
        $bag->put('default', new \Illuminate\Support\MessageBag(['tugas' => 'Gagal upload berkas tugas.']));

        session()->flash('success', 'Tugas berhasil dikirim.');

        $html = view('components.system-notifications', ['errors' => $bag])->render();

        $this->assertStringContainsString('ihiToastIn', $html);
        $this->assertStringContainsString('ihiToastShake', $html);
        $this->assertStringContainsString('window.ihiNotify', $html);
        $this->assertStringContainsString('Tugas berhasil dikirim.', $html);
        $this->assertStringContainsString('Gagal upload berkas tugas.', $html);
    }
}
