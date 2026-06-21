<?php
 
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\{CourseClass, ClassResource, ProgramResource, User};
use Carbon\Carbon;

class ClassResourceDashboardTest extends TestCase
{
    use RefreshDatabase;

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
                    'program_name' => 'Program Konservasi Hutan',
                    'program_description' => 'Mempelajari konservasi hutan lindung.',
                    'nomor_induk' => '1001',
                ],
                [
                    'program_id' => 11,
                    'program_name' => 'Program Pemberdayaan Masyarakat',
                    'program_description' => 'Meningkatkan kemandirian warga desa.',
                    'nomor_induk' => '1002',
                ]
            ]
        ];
    }

    public function test_program_dashboard_shows_class_and_program_resources_and_header_dropdown()
    {
        // 1. Setup a dummy user in database to satisfy checks if needed
        $user = User::create([
            'id' => 123,
            'name' => 'Budi Sudarsono',
            'email' => 'budi@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        // 2. Create a course class
        $courseClass = CourseClass::create([
            'program_id' => 10,
            'title' => 'Kelas Pengenalan Ekosistem',
            'execution_date' => Carbon::now()->format('Y-m-d'),
            'start_time' => '00:00:00',
            'end_time' => '23:59:59',
            'location_type' => 'online',
        ]);

        // 3. Create a class resource for that class
        $classResource = ClassResource::create([
            'course_class_id' => $courseClass->id,
            'title' => 'Bundle Awal Semester',
            'description' => 'Aset penting untuk dipelajari.',
            'items' => [
                [
                    'id' => 'res-1',
                    'type' => 'file',
                    'name' => 'Buku Panduan PDF',
                    'file_path' => 'class_resources/guide.pdf',
                ],
                [
                    'id' => 'res-2',
                    'type' => 'link',
                    'name' => 'Tautan Google Drive',
                    'url' => 'https://drive.google.com/test',
                ]
            ]
        ]);

        // 4. Create a program resource for that program
        $programResource = ProgramResource::create([
            'program_id' => 10,
            'title' => 'Dokumen Induk Program',
            'description' => 'Panduan kurikulum program.',
            'items' => [
                [
                    'id' => 'res-3',
                    'type' => 'file',
                    'name' => 'Silabus Kurikulum PDF',
                    'file_path' => 'program_resources/syllabus.pdf',
                ],
                [
                    'id' => 'res-4',
                    'type' => 'link',
                    'name' => 'Tautan Zoom Utama',
                    'url' => 'https://zoom.us/test',
                ]
            ]
        ]);

        // 5. Access the program dashboard
        $response = $this->withSession($this->getParticipantSession())
            ->get(route('program.dashboard', 10));

        // 6. Assertions
        $response->assertStatus(200);

        // Check if class details are listed
        $response->assertSee('Kelas Pengenalan Ekosistem');

        // Check if Class Resources are rendered as buttons
        $response->assertSee('Resources Kelas');
        $response->assertSee('Buku Panduan PDF');
        $response->assertSee('Tautan Google Drive');

        // Check if Program Resources are rendered as buttons
        $response->assertSee('Resources Program');
        $response->assertSee('Silabus Kurikulum PDF');
        $response->assertSee('Tautan Zoom Utama');

        // Check if navigation header shows "Program Saya" dropdown & other active programs
        $response->assertSee('Program Saya');
        $response->assertSee('Program Konservasi Hutan');
        $response->assertSee('Program Pemberdayaan Masyarakat');
    }
}
