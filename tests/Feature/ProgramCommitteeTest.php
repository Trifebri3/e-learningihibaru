<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\{ProgramCommittee, User, AdminProgramAccess};
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class ProgramCommitteeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function createAdmin($programId = 10)
    {
        $admin = User::create([
            'name' => 'Admin Program Test',
            'email' => 'admin_test@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin_program',
        ]);

        AdminProgramAccess::create([
            'user_id' => $admin->id,
            'program_id' => $programId,
        ]);

        return $admin;
    }

    /**
     * Test admin can view committees list
     */
    public function test_admin_can_view_committees_index()
    {
        $admin = $this->createAdmin(10);
        $committee = ProgramCommittee::create([
            'program_id' => 10,
            'name' => 'Panitia A',
            'role' => 'Ketua Panitia',
            'bio' => 'Biodata Panitia A',
        ]);

        $response = $this->actingAs($admin)->get(route('adminprogram.committees.index'));

        $response->assertStatus(200);
        $response->assertSee('Panitia A');
        $response->assertSee('Ketua Panitia');
    }

    /**
     * Test admin can create committee member
     */
    public function test_admin_can_create_committee_member()
    {
        $admin = $this->createAdmin(10);
        $photo = UploadedFile::fake()->image('member.jpg');

        $response = $this->actingAs($admin)->post(route('adminprogram.committees.store'), [
            'program_id' => 10,
            'name' => 'Panitia Baru',
            'role' => 'Ex Officio',
            'bio' => 'Biodata Singkat Panitia Baru',
            'photo' => $photo,
            'social' => [
                'instagram' => '@panitiabaru',
                'linkedin' => 'https://linkedin.com/in/panitiabaru'
            ]
        ]);

        $response->assertRedirect(route('adminprogram.committees.index'));
        $this->assertDatabaseHas('program_committees', [
            'program_id' => 10,
            'name' => 'Panitia Baru',
            'role' => 'Ex Officio',
        ]);

        $member = ProgramCommittee::where('name', 'Panitia Baru')->first();
        $this->assertNotNull($member->photo_path);
        $this->assertEquals('@panitiabaru', $member->social_media['instagram']);
    }

    /**
     * Test admin program cannot access unauthorized program committee
     */
    public function test_admin_cannot_create_committee_for_unauthorized_program()
    {
        $admin = $this->createAdmin(10); // only has access to 10

        $response = $this->actingAs($admin)->post(route('adminprogram.committees.store'), [
            'program_id' => 99, // unauthorized
            'name' => 'Panitia Hack',
            'role' => 'Ex Officio',
        ]);

        $response->assertStatus(403);
    }

    /**
     * Test admin can edit and update committee member
     */
    public function test_admin_can_update_committee_member()
    {
        $admin = $this->createAdmin(10);
        $committee = ProgramCommittee::create([
            'program_id' => 10,
            'name' => 'Old Name',
            'role' => 'Old Role',
        ]);

        $response = $this->actingAs($admin)->put(route('adminprogram.committees.update', $committee->id), [
            'program_id' => 10,
            'name' => 'New Name',
            'role' => 'New Role',
        ]);

        $response->assertRedirect(route('adminprogram.committees.index'));
        $this->assertDatabaseHas('program_committees', [
            'id' => $committee->id,
            'name' => 'New Name',
            'role' => 'New Role',
        ]);
    }

    /**
     * Test admin can delete committee member
     */
    public function test_admin_can_delete_committee_member()
    {
        $admin = $this->createAdmin(10);
        $committee = ProgramCommittee::create([
            'program_id' => 10,
            'name' => 'ToDelete',
            'role' => 'Anggota',
        ]);

        $response = $this->actingAs($admin)->delete(route('adminprogram.committees.destroy', $committee->id));

        $response->assertRedirect(route('adminprogram.committees.index'));
        $this->assertDatabaseMissing('program_committees', [
            'id' => $committee->id,
        ]);
    }

    /**
     * Test guest can see committee in public view
     */
    public function test_public_view_displays_committees()
    {
        // Fake the HTTP call to Master API
        Http::fake([
            '*/programs' => Http::response([
                'status' => 'success',
                'data' => [
                    [
                        'id' => 10,
                        'name' => 'Program Konservasi Hutan',
                    ]
                ]
            ], 200)
        ]);

        $committee = ProgramCommittee::create([
            'program_id' => 10,
            'name' => 'Panitia Publik',
            'role' => 'Ketua Panitia',
            'bio' => 'Ini bio panitia publik',
            'social_media' => [
                'instagram' => 'panitia_ig',
                'linkedin' => 'https://linkedin.com/in/panitia_li'
            ]
        ]);

        $response = $this->get(route('public.speakers.index', ['program_id' => 10]));

        $response->assertStatus(200);
        $response->assertSee('Panitia Publik');
        $response->assertSee('Ketua Panitia');
        $response->assertSee('https://instagram.com/panitia_ig');
        $response->assertSee('https://linkedin.com/in/panitia_li');
    }
}
