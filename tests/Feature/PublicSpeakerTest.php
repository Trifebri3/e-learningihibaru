<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\{Speaker, ClassSpeaker, CourseClass};
use Illuminate\Support\Facades\Http;

class PublicSpeakerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test public can access programs directory and then click a program to view its speakers
     */
    public function test_public_can_view_speakers_grouped_by_program()
    {
        // 1. Fake the HTTP call to Master API
        Http::fake([
            '*/programs' => Http::response([
                'status' => 'success',
                'data' => [
                    [
                        'id' => 1,
                        'name' => 'Program Konservasi Hutan',
                    ],
                    [
                        'id' => 2,
                        'name' => 'Program Advokasi Iklim',
                    ],
                ]
            ], 200)
        ]);

        // 2. Create local database records
        // Speaker A for Program 1
        $speakerA = Speaker::create([
            'name' => 'Dr. Lestari Hutan',
            'bio' => 'Pakar konservasi hutan tropis dengan pengalaman 15 tahun.',
            'social_media' => [
                'instagram' => 'lestari_hutan',
                'linkedin' => 'lestari-hutan'
            ],
        ]);

        $classA = CourseClass::create([
            'program_id' => 1,
            'title' => 'Pengenalan Ekosistem Hutan',
            'execution_date' => '2026-06-12',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'location_type' => 'online',
        ]);

        ClassSpeaker::create([
            'course_class_id' => $classA->id,
            'speaker_id' => $speakerA->id,
            'name' => $speakerA->name,
            'bio' => $speakerA->bio,
            'social_media' => $speakerA->social_media,
        ]);

        // Speaker B for Program 2
        $speakerB = Speaker::create([
            'name' => 'Ir. Bayu Angin',
            'bio' => 'Aktivis iklim global dan energi terbarukan.',
            'social_media' => [
                'instagram' => '@bayu_angin',
                'linkedin' => 'https://linkedin.com/in/bayuangin'
            ],
        ]);

        $classB = CourseClass::create([
            'program_id' => 2,
            'title' => 'Transisi Energi Bersih',
            'execution_date' => '2026-06-13',
            'start_time' => '13:00',
            'end_time' => '15:00',
            'location_type' => 'offline',
            'location_address' => 'Gedung IHI',
        ]);

        ClassSpeaker::create([
            'course_class_id' => $classB->id,
            'speaker_id' => $speakerB->id,
            'name' => $speakerB->name,
            'bio' => $speakerB->bio,
            'social_media' => $speakerB->social_media,
        ]);

        // 3. Make request to main directory
        $response = $this->get(route('public.speakers.index'));

        // 4. Assert programs list is visible, but not the speakers list directly
        $response->assertStatus(200);
        $response->assertSee('Program Konservasi Hutan');
        $response->assertSee('Program Advokasi Iklim');
        $response->assertDontSee('Dr. Lestari Hutan');
        $response->assertDontSee('Ir. Bayu Angin');

        // 5. Click Program 1
        $responseP1 = $this->get(route('public.speakers.index', ['program_id' => 1]));
        $responseP1->assertStatus(200);
        $responseP1->assertSee('Dr. Lestari Hutan');
        $responseP1->assertDontSee('Ir. Bayu Angin');
        $responseP1->assertSee('https://instagram.com/lestari_hutan');
        $responseP1->assertSee('https://linkedin.com/in/lestari-hutan');

        // 6. Click Program 2
        $responseP2 = $this->get(route('public.speakers.index', ['program_id' => 2]));
        $responseP2->assertStatus(200);
        $responseP2->assertSee('Ir. Bayu Angin');
        $responseP2->assertDontSee('Dr. Lestari Hutan');
        $responseP2->assertSee('https://instagram.com/bayu_angin');
        $responseP2->assertSee('https://linkedin.com/in/bayuangin');
    }

    /**
     * Test public speakers search filters speakers correctly within a program
     */
    public function test_public_can_search_speakers()
    {
        // 1. Fake the HTTP call to Master API
        Http::fake([
            '*/programs' => Http::response([
                'status' => 'success',
                'data' => [
                    [
                        'id' => 1,
                        'name' => 'Program Konservasi Hutan',
                    ],
                ]
            ], 200)
        ]);

        // 2. Create database records
        $speakerA = Speaker::create([
            'name' => 'Dr. Lestari Hutan',
            'bio' => 'Pakar konservasi hutan tropis.',
        ]);

        $classA = CourseClass::create([
            'program_id' => 1,
            'title' => 'Pengenalan Ekosistem Hutan',
            'execution_date' => '2026-06-12',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'location_type' => 'online',
        ]);

        ClassSpeaker::create([
            'course_class_id' => $classA->id,
            'speaker_id' => $speakerA->id,
            'name' => $speakerA->name,
            'bio' => $speakerA->bio,
        ]);

        $speakerB = Speaker::create([
            'name' => 'Ir. Bayu Angin',
            'bio' => 'Aktivis iklim global.',
        ]);

        ClassSpeaker::create([
            'course_class_id' => $classA->id,
            'speaker_id' => $speakerB->id,
            'name' => $speakerB->name,
            'bio' => $speakerB->bio,
        ]);

        // Search for "Lestari" inside Program 1
        $response = $this->get(route('public.speakers.index', ['program_id' => 1, 'search' => 'Lestari']));
        $response->assertStatus(200);
        $response->assertSee('Dr. Lestari Hutan');
        $response->assertDontSee('Ir. Bayu Angin');

        // Search for "Aktivis" inside Program 1
        $response2 = $this->get(route('public.speakers.index', ['program_id' => 1, 'search' => 'Aktivis']));
        $response2->assertStatus(200);
        $response2->assertSee('Ir. Bayu Angin');
        $response2->assertDontSee('Dr. Lestari Hutan');
    }

    /**
     * Test directory handles API failure gracefully
     */
    public function test_public_view_handles_api_failure_gracefully()
    {
        // Fake a connection error or 500 error from the Master API
        Http::fake([
            '*/programs' => Http::response([], 500)
        ]);

        $response = $this->get(route('public.speakers.index'));

        // It should still succeed (status 200) but show no programs gracefully or fall back to local ones
        $response->assertStatus(200);
    }
}
