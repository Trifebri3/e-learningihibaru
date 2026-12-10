<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{CourseClass, Assignment};
use Illuminate\Support\Facades\Session;

class ClassroomController extends Controller
{
    /**
     * TAMPILKAN SEMUA KELAS SESUAI PROGRAM YANG DIIKUTI
     */
    public function index()
    {
        // 1. Ambil data program dari session (disimpan saat login di SSOLoginController)
        $enrolledPrograms = Session::get('my_programs', []);

        // 2. Ambil ID program yang diikuti user
        $enrolledProgramIds = collect($enrolledPrograms)->pluck('program_id')->toArray();

        // 3. Query kelas dari database lokal berdasarkan ID program tersebut
        $classes = CourseClass::whereIn('program_id', $enrolledProgramIds)
                    ->orderBy('execution_date', 'asc')
                    ->get();

        // 3a. Ambil status deaktivasi user
        $userId = session('user')['id'] ?? null;
        $deactivations = \App\Models\UserProgramStatus::where('user_id', $userId)
                            ->where('status', 'deactivated')
                            ->get()
                            ->keyBy('program_id');

        // 4. Map events untuk FullCalendar
        $calendarEvents = $classes->map(function ($class) use ($deactivations) {
            $isBlocked = false;
            $deactivation = $deactivations->get($class->program_id);
            if ($deactivation && $class->execution_date->startOfDay()->greaterThanOrEqualTo($deactivation->deactivated_at->startOfDay())) {
                $isBlocked = true;
            }

            return [
                'title' => $isBlocked ? '🔒 [Terkunci] ' . $class->title : $class->title,
                'start' => $class->execution_date->format('Y-m-d') . 'T' . $class->start_time,
                'end' => $class->execution_date->format('Y-m-d') . 'T' . $class->end_time,
                'url' => $isBlocked ? null : route('participant.classes.show', $class->id),
            ];
        })->toArray();

        return view('participant.classroom.index', compact('classes', 'calendarEvents', 'deactivations'));
    }

    /**
     * TAMPILKAN DETAIL KELAS
     */
    public function show($id)
    {
        // 1. Ambil ID program dari session untuk validasi keamanan
        $enrolledProgramIds = collect(Session::get('my_programs', []))->pluck('program_id')->toArray();

        // 2. Cari kelas di database lokal dengan eager loading relasi terfilter sesuai user
        $courseClass = CourseClass::with([
            'speakers',
            'materials' => fn($q) => $q->orderBy('order_number', 'asc'),
            'assignments.submissions' => fn($q) => $q->where('user_id', session('user')['id'] ?? null),
            'quizzes.attempts' => fn($q) => $q->where('user_id', session('user')['id'] ?? null),
            'resources',
            'attendances.records' => fn($q) => $q->where('user_id', session('user')['id'] ?? null)
        ])->findOrFail($id);

        // 3. Validasi: Pastikan program_id kelas ada dalam daftar yang diikuti user
        if (!in_array($courseClass->program_id, $enrolledProgramIds)) {
            return redirect()->route('participant.classes.index')
                             ->with('error', 'Akses Ditolak: Anda tidak terdaftar dalam program ini.');
        }

        // 3a. Validasi Keaktifan / Deaktivasi Program
        $userId = session('user')['id'] ?? null;
        $deactivation = \App\Models\UserProgramStatus::where('user_id', $userId)
                            ->where('program_id', $courseClass->program_id)
                            ->where('status', 'deactivated')
                            ->first();

        if ($deactivation && $courseClass->execution_date->startOfDay()->greaterThanOrEqualTo($deactivation->deactivated_at->startOfDay())) {
            return redirect()->route('participant.classes.index')
                             ->with('error', 'Akses Ditutup: Anda telah dinonaktifkan dari kelas selanjutnya pada program ini.');
        }

        // 4. Ambil deadline tugas (lokal)
        $upcomingDeadlines = $courseClass->assignments()
            ->where('due_date', '>=', now())
            ->where('due_date', '<=', now()->addDays(3))
            ->get();

        // 5. Hitung progress belajar
        $progress = $courseClass->getUserProgress(session('user')['id'] ?? null);

        return view('participant.classroom.show', compact('courseClass', 'upcomingDeadlines', 'progress'));
    }

    /**
     * TAMPILKAN DETAIL MATERI
     */
    public function showMaterial($materialId)
    {
        $material = \App\Models\ClassMaterial::with('courseClass')->findOrFail($materialId);
        $courseClass = $material->courseClass;

        // Validasi keamanan program
        $enrolledProgramIds = collect(Session::get('my_programs', []))->pluck('program_id')->toArray();
        if (!in_array($courseClass->program_id, $enrolledProgramIds)) {
            return redirect()->route('participant.classes.index')
                             ->with('error', 'Akses Ditolak: Anda tidak terdaftar dalam program ini.');
        }

        // Validasi Keaktifan / Deaktivasi Program
        $userId = session('user')['id'] ?? null;
        $deactivation = \App\Models\UserProgramStatus::where('user_id', $userId)
                            ->where('program_id', $courseClass->program_id)
                            ->where('status', 'deactivated')
                            ->first();

        if ($deactivation && $courseClass->execution_date->startOfDay()->greaterThanOrEqualTo($deactivation->deactivated_at->startOfDay())) {
            return redirect()->route('participant.classes.index')
                             ->with('error', 'Akses Ditutup: Anda telah dinonaktifkan dari kelas selanjutnya pada program ini.');
        }
        // Cek apakah sudah diselesaikan sebelumnya
        $isCompleted = false;
        if ($userId) {
            $isCompleted = \App\Models\UserMaterialProgress::where('user_id', $userId)
                ->where('class_material_id', $material->id)
                ->exists();

            try {
                app(\App\Services\LearningIntelligenceService::class)->trackEvent(
                    (int) $userId,
                    'module_opened',
                    (int) $courseClass->program_id,
                    (int) $courseClass->id,
                    (int) $material->id
                );
            } catch (\Throwable $e) {
            }
        }

        return view('participant.materials.show', compact('material', 'courseClass', 'isCompleted'));
    }

    /**
     * TANDAI MATERI SEBAGAI SELESAI
     */
    public function completeMaterial(Request $request, $materialId)
    {
        $material = \App\Models\ClassMaterial::with('courseClass')->findOrFail($materialId);
        $courseClass = $material->courseClass;
        $userId = session('user')['id'] ?? null;

        // Validasi keamanan program
        $enrolledProgramIds = collect(Session::get('my_programs', []))->pluck('program_id')->toArray();
        if (!in_array($courseClass->program_id, $enrolledProgramIds)) {
            return redirect()->route('participant.classes.index')
                             ->with('error', 'Akses Ditolak: Anda tidak terdaftar dalam program ini.');
        }

        if ($userId) {
            $progress = \App\Models\UserMaterialProgress::firstOrCreate([
                'user_id' => $userId,
                'class_material_id' => $material->id
            ], [
                'completed_at' => now()
            ]);
            if ($progress->wasRecentlyCreated) {
                \App\Models\ActivityLog::log($userId, $courseClass->program_id, 'Membaca Materi', "Membaca bahan bacaan \"{$material->title}\" pada kelas \"{$courseClass->title}\".");
            }

            try {
                app(\App\Services\LearningIntelligenceService::class)->trackEvent(
                    (int) $userId,
                    'module_completed',
                    (int) $courseClass->program_id,
                    (int) $courseClass->id,
                    (int) $material->id
                );
            } catch (\Throwable $e) {
            }
        }

        return redirect()->route('participant.classes.show', $courseClass->id)
                         ->with('success', 'Materi berhasil diselesaikan!');
    }
}
