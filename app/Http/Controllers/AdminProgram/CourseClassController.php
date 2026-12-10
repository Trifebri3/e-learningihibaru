<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseClass;
use App\Models\ClassSpeaker;
use App\Services\ImageOptimizationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CourseClassController extends Controller
{
    /**
     * Menampilkan daftar kelas yang berhak dikelola oleh Admin Program ini
     */
    public function index()
    {
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        // Ambil data program dari Master API untuk menerjemahkan ID menjadi Nama Program
        $masterPrograms = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $masterPrograms = collect($response->json()['data']);
            }
        } catch (\Exception $e) {
            // Abaikan jika API mati
        }

        // Query kelas dengan Data Scoping
        $query = CourseClass::with('speakers')->latest();

        if ($manageableIds !== '*') {
            // Jika dia bukan super admin, batasi datanya!
            if (empty($manageableIds)) {
                $classes = collect(); // Kosong jika belum diberi delegasi program sama sekali
                return view('adminprogram.classes.index', compact('classes', 'masterPrograms'));
            }
            $query->whereIn('program_id', $manageableIds);
        }

        $classes = $query->paginate(10);

        return view('adminprogram.classes.index', compact('classes', 'masterPrograms'));
    }

    /**
     * Menampilkan form tambah kelas baru
     */
    public function create()
    {
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        // Ambil daftar program dari Master API
        $programs = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $programs = collect($response->json()['data']);

                // Filter dropdown hanya untuk program yang berhak dia kelola
                if ($manageableIds !== '*') {
                    $programs = $programs->whereIn('id', $manageableIds);
                }
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal terhubung ke Master System untuk mengambil data program.');
        }

        $speakers = \App\Models\Speaker::orderBy('name', 'asc')->get();
        return view('adminprogram.classes.create', compact('programs', 'speakers'));
    }

    /**
     * Proses simpan data kelas beserta narasumber dan konten JSON
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Dasar
        $request->validate([
            'program_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'execution_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'location_type' => 'required|in:online,offline,hybrid',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            // Validasi speaker (Array)
            'speakers.*.name' => 'required_without:speakers.*.speaker_id|nullable|string',
            'speakers.*.speaker_id' => 'nullable|exists:speakers,id',
            'speakers.*.photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // 2. Keamanan Ekstra: Pastikan admin tidak "mengakali" value program_id di inspect element
        $manageableIds = Auth::user()->getManageableProgramIds();
        if ($manageableIds !== '*' && !in_array($request->program_id, $manageableIds)) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuat kelas di Program ini.');
        }

        DB::beginTransaction();
        try {
            // 3. Upload Banner (Jika ada)
            $bannerPath = null;
            if ($request->hasFile('banner')) {
                $bannerPath = ImageOptimizationService::storeOptimizedBanner($request->file('banner'), 'class_banners');
            }

            // 4. Siapkan JSON Konten Tambahan
            // Format dari view: additional_content[0][type]="audio", additional_content[0][title]="Catatan", etc.
            $additionalContent = $request->input('additional_content') ? array_values($request->input('additional_content')) : null;

            // 5. Simpan Data Kelas Utama
            $courseClass = CourseClass::create([
                'program_id' => $request->program_id,
                'title' => $request->title,
                'description' => $request->description,
                'banner_path' => $bannerPath,
                'execution_date' => $request->execution_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'location_type' => $request->location_type,
                'location_details' => $request->location_details,
                'zoom_link' => $request->zoom_link,
                'additional_content' => $additionalContent, // Otomatis jadi JSON
            ]);

            // 6. Simpan Data Narasumber (Looping Array)
            if ($request->has('speakers')) {
                foreach ($request->speakers as $speakerData) {
                    $speakerId = $speakerData['speaker_id'] ?? null;

                    if ($speakerId) {
                        $masterSpeaker = \App\Models\Speaker::find($speakerId);
                        ClassSpeaker::create([
                            'course_class_id' => $courseClass->id,
                            'speaker_id' => $speakerId,
                            'name' => $masterSpeaker->name,
                            'bio' => $masterSpeaker->bio,
                            'photo_path' => $masterSpeaker->photo_path,
                            'social_media' => $masterSpeaker->social_media,
                        ]);
                    } else {
                        // Upload foto speaker jika ada
                        $photoPath = null;
                        if (isset($speakerData['photo'])) {
                            $photoPath = ImageOptimizationService::storeOptimizedPhoto($speakerData['photo'], 'speaker_photos');
                        }

                        // Format JSON Sosial media (buang jika kosong)
                        $socialMedia = isset($speakerData['social']) ? array_filter($speakerData['social']) : null;

                        ClassSpeaker::create([
                            'course_class_id' => $courseClass->id,
                            'speaker_id' => null,
                            'name' => $speakerData['name'],
                            'bio' => $speakerData['bio'] ?? null,
                            'photo_path' => $photoPath,
                            'social_media' => $socialMedia, // Otomatis jadi JSON
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('adminprogram.classes.index')->with('success', 'Kelas berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan form edit kelas
     */
    public function edit($id)
    {
        $courseClass = CourseClass::with('speakers')->findOrFail($id);
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        // Validasi Kepemilikan (Data Scoping)
        if ($manageableIds !== '*' && !in_array($courseClass->program_id, $manageableIds)) {
            abort(403, 'Akses ditolak. Kelas ini bukan dari program Anda.');
        }

        // Ambil daftar program
        $programs = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $programs = collect($response->json()['data']);
                if ($manageableIds !== '*') {
                    $programs = $programs->whereIn('id', $manageableIds);
                }
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal terhubung ke Master System.');
        }

        $speakers = \App\Models\Speaker::orderBy('name', 'asc')->get();
        return view('adminprogram.classes.edit', compact('courseClass', 'programs', 'speakers'));
    }

    /**
     * Proses update data kelas
     */
    public function update(Request $request, $id)
    {
        $courseClass = CourseClass::findOrFail($id);
        $manageableIds = Auth::user()->getManageableProgramIds();

        // Validasi Kepemilikan (Pencegahan Hack Inspect Element)
        if ($manageableIds !== '*' && !in_array($request->program_id, $manageableIds)) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'program_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'execution_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'location_type' => 'required|in:online,offline,hybrid',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'speakers.*.name' => 'required_without:speakers.*.speaker_id|nullable|string',
            'speakers.*.speaker_id' => 'nullable|exists:speakers,id',
            'speakers.*.photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::beginTransaction();
        try {
            // 1. Update Banner (Hapus yang lama jika ada gambar baru)
            $bannerPath = $courseClass->banner_path;
            if ($request->hasFile('banner')) {
                ImageOptimizationService::deleteWithVariants($bannerPath);
                $bannerPath = ImageOptimizationService::storeOptimizedBanner($request->file('banner'), 'class_banners');
            }

            // 2. Susun ulang JSON Konten Tambahan
            $additionalContent = $request->input('additional_content') ? array_values($request->input('additional_content')) : null;

            // 3. Update Data Utama
            $courseClass->update([
                'program_id' => $request->program_id,
                'title' => $request->title,
                'description' => $request->description,
                'banner_path' => $bannerPath,
                'execution_date' => $request->execution_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'location_type' => $request->location_type,
                'location_details' => $request->location_details,
                'zoom_link' => $request->zoom_link,
                'additional_content' => $additionalContent,
            ]);

            // 4. Update Narasumber (Logika Sinkronisasi: Update/Create/Delete)
            $submittedSpeakerIds = [];
            if ($request->has('speakers')) {
                foreach ($request->speakers as $speakerData) {
                    $speaker = isset($speakerData['id']) ? ClassSpeaker::find($speakerData['id']) : null;
                    $speakerId = $speakerData['speaker_id'] ?? null;

                    if ($speaker) {
                        if ($speakerId) {
                            $masterSpeaker = \App\Models\Speaker::find($speakerId);
                            $speaker->update([
                                'speaker_id' => $speakerId,
                                'name' => $masterSpeaker->name,
                                'bio' => $masterSpeaker->bio,
                                'photo_path' => $masterSpeaker->photo_path,
                                'social_media' => $masterSpeaker->social_media,
                            ]);
                        } else {
                            // Upload foto baru jika ada
                            $photoPath = $speaker->photo_path;
                            if (isset($speakerData['photo'])) {
                                ImageOptimizationService::deleteWithVariants($photoPath);
                                $photoPath = ImageOptimizationService::storeOptimizedPhoto($speakerData['photo'], 'speaker_photos');
                            }

                            $socialMedia = isset($speakerData['social']) ? array_filter($speakerData['social']) : null;

                            $speaker->update([
                                'speaker_id' => null,
                                'name' => $speakerData['name'],
                                'bio' => $speakerData['bio'] ?? null,
                                'photo_path' => $photoPath,
                                'social_media' => $socialMedia,
                            ]);
                        }
                        $submittedSpeakerIds[] = $speaker->id;
                    } else {
                        if ($speakerId) {
                            $masterSpeaker = \App\Models\Speaker::find($speakerId);
                            $newSpeaker = ClassSpeaker::create([
                                'course_class_id' => $courseClass->id,
                                'speaker_id' => $speakerId,
                                'name' => $masterSpeaker->name,
                                'bio' => $masterSpeaker->bio,
                                'photo_path' => $masterSpeaker->photo_path,
                                'social_media' => $masterSpeaker->social_media,
                            ]);
                            $submittedSpeakerIds[] = $newSpeaker->id;
                        } else {
                            // Upload foto baru jika ada
                            $photoPath = null;
                            if (isset($speakerData['photo'])) {
                                $photoPath = ImageOptimizationService::storeOptimizedPhoto($speakerData['photo'], 'speaker_photos');
                            }

                            $socialMedia = isset($speakerData['social']) ? array_filter($speakerData['social']) : null;

                            $newSpeaker = ClassSpeaker::create([
                                'course_class_id' => $courseClass->id,
                                'speaker_id' => null,
                                'name' => $speakerData['name'],
                                'bio' => $speakerData['bio'] ?? null,
                                'photo_path' => $photoPath,
                                'social_media' => $socialMedia,
                            ]);
                            $submittedSpeakerIds[] = $newSpeaker->id;
                        }
                    }
                }
            }

            // Hapus narasumber yang dibuang/di-X dari form (dan hapus fotonya juga jika bukan dari master narasumber)
            $speakersToDelete = ClassSpeaker::where('course_class_id', $courseClass->id)
                                            ->whereNotIn('id', $submittedSpeakerIds)
                                            ->get();
            foreach ($speakersToDelete as $spk) {
                // Jangan hapus foto jika ia terkait master speaker atau jika master speaker lain menggunakannya,
                // tapi karena ini file upload lokal untuk custom speaker, kita hapus jika photo_path terisi dan bukan milik master narasumber langsung (atau hapus saja jika lokal).
                // Mari kita cek jika speaker_id kosong, baru aman untuk menghapus fotonya.
                if (empty($spk->speaker_id) && $spk->photo_path) {
                    Storage::disk('public')->delete($spk->photo_path);
                }
                $spk->delete();
            }

            DB::commit();
            return redirect()->route('adminprogram.classes.index')->with('success', 'Perubahan data kelas berhasil disimpan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Tampilkan Monitoring Progress Belajar seluruh peserta kelas
     */
    public function progress($id)
    {
        $courseClass = CourseClass::with(['materials', 'assignments', 'quizzes', 'attendances'])->findOrFail($id);
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        // Validasi Kepemilikan (Data Scoping)
        if ($manageableIds !== '*' && !in_array($courseClass->program_id, $manageableIds)) {
            abort(403, 'Akses ditolak. Kelas ini bukan dari program Anda.');
        }

        // 1. Ambil data peserta dari Master System (Project A)
        $participants = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $courseClass->program_id . '/participants');
            if ($response->successful()) {
                $participants = collect($response->json()['data'])->map(fn($item) => (object) $item);
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghubungkan ke Master System untuk mengambil data peserta.');
        }

        // 2. Pre-fetch records in bulk to avoid N+1 query loop
        $materialIds = $courseClass->materials->pluck('id')->toArray();
        $assignmentIds = $courseClass->assignments->pluck('id')->toArray();
        $quizIds = $courseClass->quizzes->pluck('id')->toArray();
        $attendanceIds = $courseClass->attendances->pluck('id')->toArray();

        $allMaterialProgress = count($materialIds) > 0 
            ? DB::table('user_material_progress')->whereIn('class_material_id', $materialIds)->get()->groupBy('user_id') 
            : collect();
            
        $allSubmissions = count($assignmentIds) > 0 
            ? \App\Models\AssignmentSubmission::whereIn('assignment_id', $assignmentIds)->get()->groupBy('user_id') 
            : collect();
            
        $allQuizAttempts = count($quizIds) > 0 
            ? DB::table('quiz_attempts')->whereIn('quiz_id', $quizIds)->get()->groupBy('user_id') 
            : collect();
            
        $allAttendanceRecords = count($attendanceIds) > 0 
            ? DB::table('attendance_records')->whereIn('attendance_id', $attendanceIds)->get()->groupBy('user_id') 
            : collect();

        // 3. Hitung progress untuk tiap peserta
        $progressData = [];
        foreach ($participants as $participant) {
            $userMaterials = $allMaterialProgress->get($participant->id, collect());
            $userSubmissions = $allSubmissions->get($participant->id, collect());
            $userQuizzes = $allQuizAttempts->get($participant->id, collect());
            $userAttendances = $allAttendanceRecords->get($participant->id, collect());

            $prefetchedData = [
                'material_progress' => $userMaterials,
                'submissions' => $userSubmissions,
                'quiz_attempts' => $userQuizzes,
                'attendance_records' => $userAttendances,
            ];

            $prog = $courseClass->getUserProgress($participant->id, $prefetchedData);
            
            // Fallback Nomor Induk (NIP)
            $nip = $participant->nip ?? $participant->nomor_induk ?? $participant->nomor_induk_pegawai ?? $participant->username ?? '-';

            $progressData[] = [
                'id' => $participant->id,
                'nip' => $nip,
                'name' => $participant->name,
                'materials_read' => $prog['materials_read'],
                'materials_total' => $prog['materials_total'],
                'materials_percent' => $prog['materials_percent'],
                'assignments_submitted' => $prog['assignments_submitted'],
                'assignments_total' => $prog['assignments_total'],
                'assignments_percent' => $prog['assignments_percent'],
                'quizzes_passed' => $prog['quizzes_passed'],
                'quizzes_total' => $prog['quizzes_total'],
                'quizzes_percent' => $prog['quizzes_percent'],
                'attendance_present' => $prog['attendance_present'],
                'attendance_total' => $prog['attendance_total'],
                'attendance_percent' => $prog['attendance_percent'],
                'is_eligible' => $prog['is_eligible'],
                'missing_requirements' => $prog['missing_requirements'],
            ];
        }

        // 4. Filtering & Sorting
        $searchQuery = request()->get('search');
        $eligibilityFilter = request()->get('eligibility');
        $sortBy = request()->get('sort_by', 'name_asc');

        // Apply Search Filter
        if (!empty($searchQuery)) {
            $progressData = array_filter($progressData, function ($item) use ($searchQuery) {
                return str_contains(strtolower($item['name']), strtolower($searchQuery)) ||
                       str_contains(strtolower($item['nip'] ?? ''), strtolower($searchQuery));
            });
        }

        // Apply Eligibility Filter
        if (!empty($eligibilityFilter)) {
            $progressData = array_filter($progressData, function ($item) use ($eligibilityFilter) {
                if ($eligibilityFilter === 'eligible') {
                    return $item['is_eligible'] === true;
                } elseif ($eligibilityFilter === 'process') {
                    return $item['is_eligible'] === false;
                }
                return true;
            });
        }

        // Apply Sorting
        usort($progressData, function ($a, $b) use ($sortBy) {
            switch ($sortBy) {
                case 'name_desc':
                    return strcmp($b['name'], $a['name']);
                case 'materials_desc':
                    return $b['materials_percent'] <=> $a['materials_percent'];
                case 'materials_asc':
                    return $a['materials_percent'] <=> $b['materials_percent'];
                case 'assignments_desc':
                    return $b['assignments_percent'] <=> $a['assignments_percent'];
                case 'assignments_asc':
                    return $a['assignments_percent'] <=> $b['assignments_percent'];
                case 'quizzes_desc':
                    return $b['quizzes_percent'] <=> $a['quizzes_percent'];
                case 'quizzes_asc':
                    return $a['quizzes_percent'] <=> $b['quizzes_percent'];
                case 'attendance_desc':
                    return $b['attendance_percent'] <=> $a['attendance_percent'];
                case 'attendance_asc':
                    return $a['attendance_percent'] <=> $b['attendance_percent'];
                case 'name_asc':
                default:
                    return strcmp($a['name'], $b['name']);
            }
        });

        // Compute summary metrics before paginating
        $totalParticipants = count($progressData);
        $eligibleCount = collect($progressData)->where('is_eligible', true)->count();
        $inProgressCount = $totalParticipants - $eligibleCount;
        $avgMaterials = $totalParticipants > 0 ? round(collect($progressData)->avg('materials_percent')) : 0;
        $avgAssignments = $totalParticipants > 0 ? round(collect($progressData)->avg('assignments_percent')) : 0;

        // 5. Paginate all monitoring data
        $perPage = 15;
        $page = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage() ?: 1;
        $offset = ($page - 1) * $perPage;

        $currentPageItems = array_slice($progressData, $offset, $perPage);
        $paginatedProgressData = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageItems,
            count($progressData),
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(), 'query' => request()->query()]
        );

        return view('adminprogram.classes.progress', [
            'courseClass' => $courseClass,
            'progressData' => $paginatedProgressData,
            'totalParticipants' => $totalParticipants,
            'eligibleCount' => $eligibleCount,
            'inProgressCount' => $inProgressCount,
            'avgMaterials' => $avgMaterials,
            'avgAssignments' => $avgAssignments,
        ]);
    }
    public function destroy($id)
{
    // 1. Find the class/resource
    $courseClass = CourseClass::findOrFail($id);
    
    // 2. Perform the deletion
    $courseClass->delete();
    
    // 3. Return a response (e.g., redirect or JSON)
    return redirect()->route('adminprogram.classes.index')
                     ->with('success', 'Class deleted successfully.');
}

}
