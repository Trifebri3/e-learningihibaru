<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\{Speaker, ClassSpeaker, CourseClass, User, AdminProgramAccess};
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SpeakerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function createAdmin()
    {
        $admin = User::create([
            'name' => 'Admin Program',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin_program',
        ]);

        AdminProgramAccess::create([
            'user_id' => $admin->id,
            'program_id' => 10,
        ]);

        return $admin;
    }

    /**
     * Test admin program can view speakers index
     */
    public function test_admin_can_view_speakers_index()
    {
        $admin = $this->createAdmin();
        $speaker = Speaker::create([
            'name' => 'Speaker A',
            'bio' => 'Short Bio A',
            'social_media' => ['instagram' => '@speaker_a'],
        ]);

        $response = $this->actingAs($admin)->get(route('adminprogram.speakers.index'));

        $response->assertStatus(200);
        $response->assertSee('Speaker A');
        $response->assertSee('Short Bio A');
    }

    /**
     * Test admin program can create a master speaker
     */
    public function test_admin_can_create_master_speaker()
    {
        $admin = $this->createAdmin();

        $photo = UploadedFile::fake()->image('speaker.jpg');

        $response = $this->actingAs($admin)->post(route('adminprogram.speakers.store'), [
            'name' => 'Master Speaker',
            'bio' => 'Lover of nature',
            'photo' => $photo,
            'social' => [
                'instagram' => '@masterspeaker',
                'linkedin' => 'https://linkedin.com/in/masterspeaker',
            ],
        ]);

        $response->assertRedirect(route('adminprogram.speakers.index'));
        $this->assertDatabaseHas('speakers', [
            'name' => 'Master Speaker',
            'bio' => 'Lover of nature',
        ]);

        $speaker = Speaker::where('name', 'Master Speaker')->first();
        $this->assertNotNull($speaker->photo_path);
        $this->assertEquals('@masterspeaker', $speaker->social_media['instagram']);
    }

    /**
     * Test admin program can edit/update a master speaker
     */
    public function test_admin_can_update_master_speaker()
    {
        $admin = $this->createAdmin();
        $speaker = Speaker::create([
            'name' => 'Old Name',
            'bio' => 'Old Bio',
            'social_media' => ['instagram' => '@old'],
        ]);

        $response = $this->actingAs($admin)->put(route('adminprogram.speakers.update', $speaker->id), [
            'name' => 'New Name',
            'bio' => 'New Bio',
            'social' => [
                'instagram' => '@new',
                'linkedin' => 'https://linkedin.com/in/new',
            ],
        ]);

        $response->assertRedirect(route('adminprogram.speakers.index'));
        $this->assertDatabaseHas('speakers', [
            'id' => $speaker->id,
            'name' => 'New Name',
            'bio' => 'New Bio',
        ]);
    }

    /**
     * Test admin program can delete a master speaker
     */
    public function test_admin_can_delete_master_speaker()
    {
        $admin = $this->createAdmin();
        $speaker = Speaker::create([
            'name' => 'To Be Deleted',
        ]);

        $response = $this->actingAs($admin)->delete(route('adminprogram.speakers.destroy', $speaker->id));

        $response->assertRedirect(route('adminprogram.speakers.index'));
        $this->assertDatabaseMissing('speakers', [
            'id' => $speaker->id,
        ]);
    }

    /**
     * Test admin can create a class and link it to a master speaker
     */
    public function test_create_class_with_linked_master_speaker()
    {
        $admin = $this->createAdmin();
        $speaker = Speaker::create([
            'name' => 'Dr. Green',
            'bio' => 'Green expert',
            'social_media' => ['instagram' => '@drgreen'],
        ]);

        $response = $this->actingAs($admin)->post(route('adminprogram.classes.store'), [
            'program_id' => 10,
            'title' => 'Biology 101',
            'execution_date' => '2026-06-12',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'location_type' => 'online',
            'speakers' => [
                [
                    'speaker_id' => $speaker->id,
                ]
            ]
        ]);

        $response->assertRedirect(route('adminprogram.classes.index'));
        
        $class = CourseClass::where('title', 'Biology 101')->first();
        $this->assertNotNull($class);

        $this->assertDatabaseHas('class_speakers', [
            'course_class_id' => $class->id,
            'speaker_id' => $speaker->id,
            'name' => 'Dr. Green',
        ]);
    }

    /**
     * Test social media links are rendered correctly in participant classroom show view
     */
    public function test_participant_view_displays_clickable_social_links()
    {
        $speaker = Speaker::create([
            'name' => 'Ecology Expert',
            'bio' => 'Green living',
            'social_media' => [
                'instagram' => '@eco_expert',
                'linkedin' => 'https://linkedin.com/in/eco',
            ],
        ]);

        $class = CourseClass::create([
            'program_id' => 10,
            'title' => 'Ecology and Us',
            'execution_date' => '2026-06-12',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'location_type' => 'online',
        ]);

        ClassSpeaker::create([
            'course_class_id' => $class->id,
            'speaker_id' => $speaker->id,
            'name' => $speaker->name,
            'bio' => $speaker->bio,
            'social_media' => $speaker->social_media,
        ]);

        $participantSession = [
            'user' => [
                'id' => 123,
                'name' => 'Budi',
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

        $response = $this->withSession($participantSession)
            ->get(route('participant.classes.show', $class->id));

        $response->assertStatus(200);
        $response->assertSee('Ecology Expert');
        // Clickable social media icon links should be visible
        $response->assertSee('https://instagram.com/eco_expert');
        $response->assertSee('https://linkedin.com/in/eco');
    }
}
