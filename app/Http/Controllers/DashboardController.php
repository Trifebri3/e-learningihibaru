<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseClass; // Pastikan model ini di-import
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $isSwitchedAdmin = auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->isAdminProgram());

        // Pengecekan sesi
        if (!session()->has('api_token') && !$isSwitchedAdmin) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Pastikan sesi user tersedia jika admin lokal switch ke mode peserta
        if ($isSwitchedAdmin && !session()->has('user')) {
            session()->put('user', [
                'id' => auth()->id(),
                'name' => auth()->user()->name,
                'email' => auth()->user()->email,
                'avatar' => auth()->user()->avatar,
            ]);
            session()->put('my_programs', session('my_programs', []));
        }

        // Sinkronisasi berkala data program & profil dari Portal Program
        if (session()->has('api_token')) {
            AuthController::syncSessionFromMaster();
        }

        // Blokir dashboard E-Learning jika data pendaftaran user di Portal Program belum lengkap
        $sessionUser = session('user', []);
        $isProfileComplete = $isSwitchedAdmin || ($sessionUser['is_profile_complete'] ?? true);
        if (!$isProfileComplete) {
            $profileCompletion = $sessionUser['profile_completion'] ?? [
                'is_complete' => false,
                'missing' => ['Data Pendaftaran & Profil di Portal Program'],
                'complete_url' => rtrim(config('services.master.web_url', 'https://program.instituthijauindonesia.or.id'), '/') . '/dashboard',
            ];

            return view('peserta.profile-incomplete', compact('profileCompletion', 'sessionUser'));
        }

        $userId = session('user')['id'] ?? null;
        $myPrograms = collect(session('my_programs', []));
        $programIds = $myPrograms->pluck('program_id')->toArray();

        // Ambil status program user (terutama yang dinonaktifkan)
        $deactivatedPrograms = \App\Models\UserProgramStatus::where('user_id', $userId)
            ->where('status', 'deactivated')
            ->get()
            ->keyBy('program_id');

        // Ambil data kelas dari database yang sesuai program user
        $classes = CourseClass::whereIn('program_id', $programIds)->get();

        // Filter kelas aktif (yang tidak terblokir karena deaktif)
        $activeClassIds = [];
        $classMap = [];
        foreach ($classes as $class) {
            $isClassBlocked = false;
            if (isset($deactivatedPrograms[$class->program_id])) {
                $deactivation = $deactivatedPrograms[$class->program_id];
                if ($class->execution_date->startOfDay()->greaterThanOrEqualTo($deactivation->deactivated_at->startOfDay())) {
                    $isClassBlocked = true;
                }
            }
            if (!$isClassBlocked) {
                $activeClassIds[] = $class->id;
                $classMap[$class->id] = $class;
            }
        }

        // 1. Kumpulkan Kelas Akan Datang (Upcoming Classes)
        $upcomingClasses = $classes->filter(function ($class) use ($activeClassIds) {
            if (!in_array($class->id, $activeClassIds)) {
                return false;
            }
            // Kelas akan datang: tanggal pelaksanaan di hari ini/masa depan, dan jam selesai >= sekarang
            $classEnd = Carbon::parse($class->execution_date->format('Y-m-d') . ' ' . $class->end_time);
            return $classEnd->greaterThanOrEqualTo(now());
        })->sortBy(function ($class) {
            return $class->execution_date->format('Y-m-d') . ' ' . $class->start_time;
        })->values();

        // 2. Kumpulkan Deadline Mepet (Upcoming Deadlines: Tugas, Kuis, Presensi)
        $deadlines = collect();

        if (count($activeClassIds) > 0) {
            // A. Ambil Tugas
            $assignments = \App\Models\Assignment::whereIn('course_class_id', $activeClassIds)->get();
            $assignmentIds = $assignments->pluck('id')->toArray();
            $submissions = \App\Models\AssignmentSubmission::where('user_id', $userId)
                ->whereIn('assignment_id', $assignmentIds)
                ->get()
                ->keyBy('assignment_id');

            foreach ($assignments as $assignment) {
                $sub = $submissions->get($assignment->id);
                // Tugas pending jika belum mengumpulkan ATAU status ditolak/revisi
                $isPending = !$sub || $sub->status === 'rejected';

                // Hanya tampilkan jika belum terlewat, ATAU jika perlu revisi (revisi tetap harus dikumpulkan)
                $isOverdue = now()->greaterThan($assignment->due_date);
                
                if ($isPending && (!$isOverdue || ($sub && $sub->status === 'rejected'))) {
                    $class = $classMap[$assignment->course_class_id];
                    $program = $myPrograms->firstWhere('program_id', $class->program_id);
                    $deadlines->push([
                        'id' => $assignment->id,
                        'type' => 'assignment',
                        'type_label' => 'Tugas',
                        'title' => $assignment->title,
                        'class_title' => $class->title,
                        'program_name' => $program['program_name'] ?? 'Program',
                        'due_date' => $assignment->due_date,
                        'status' => $sub && $sub->status === 'rejected' ? 'Revisi Dibutuhkan' : 'Belum Dikumpulkan',
                        'status_color' => $sub && $sub->status === 'rejected' ? 'rose' : 'amber',
                        'url' => route('participant.assignments.show', $assignment->id),
                    ]);
                }
            }

            // B. Ambil Kuis
            $quizzes = \App\Models\Quiz::whereIn('course_class_id', $activeClassIds)->get();
            $quizIds = $quizzes->pluck('id')->toArray();
            $attempts = \DB::table('quiz_attempts')
                ->where('user_id', $userId)
                ->whereIn('quiz_id', $quizIds)
                ->get()
                ->groupBy('quiz_id');

            foreach ($quizzes as $quiz) {
                $quizAttempts = $attempts->get($quiz->id) ?? collect();
                // Check jika sudah selesai/lulus
                $hasCompleted = $quizAttempts->contains(function ($attempt) {
                    return in_array($attempt->status, ['passed', 'completed', 'needs_grading']);
                });

                // Check sisa percobaan
                $attemptsCount = $quizAttempts->count();
                $hasAttemptsLeft = $quiz->max_attempts == 0 || $attemptsCount < $quiz->max_attempts;

                $isOverdue = now()->greaterThan($quiz->end_time);

                if (!$hasCompleted && $hasAttemptsLeft && !$isOverdue) {
                    $class = $classMap[$quiz->course_class_id];
                    $program = $myPrograms->firstWhere('program_id', $class->program_id);
                    $deadlines->push([
                        'id' => $quiz->id,
                        'type' => 'quiz',
                        'type_label' => 'Kuis/Ujian',
                        'title' => $quiz->title,
                        'class_title' => $class->title,
                        'program_name' => $program['program_name'] ?? 'Program',
                        'due_date' => $quiz->end_time,
                        'status' => $attemptsCount > 0 ? 'Percobaan Gagal (' . ($quiz->max_attempts - $attemptsCount) . ' Sisa)' : 'Belum Dikerjakan',
                        'status_color' => $attemptsCount > 0 ? 'rose' : 'amber',
                        'url' => route('participant.quizzes.show', $quiz->id),
                    ]);
                }
            }

            // C. Ambil Presensi (Hanya tampilkan jika belum absen, dan presensi sudah buka & belum tutup)
            $attendances = \App\Models\Attendance::whereIn('course_class_id', $activeClassIds)->get();
            $attendanceIds = $attendances->pluck('id')->toArray();
            $records = \DB::table('attendance_records')
                ->where('user_id', $userId)
                ->whereIn('attendance_id', $attendanceIds)
                ->pluck('attendance_id')
                ->toArray();

            foreach ($attendances as $attendance) {
                $hasAttended = in_array($attendance->id, $records);
                
                // Hitung close time
                $closeTime = $attendance->open_time->copy()->addMinutes($attendance->duration_minutes);
                $isOpenOrUpcoming = now()->lessThanOrEqualTo($closeTime);

                if (!$hasAttended && $isOpenOrUpcoming) {
                    $class = $classMap[$attendance->course_class_id];
                    $program = $myPrograms->firstWhere('program_id', $class->program_id);
                    $isOpenNow = now()->greaterThanOrEqualTo($attendance->open_time);

                    $deadlines->push([
                        'id' => $attendance->id,
                        'type' => 'attendance',
                        'type_label' => 'Presensi Kehadiran',
                        'title' => $attendance->title,
                        'class_title' => $class->title,
                        'program_name' => $program['program_name'] ?? 'Program',
                        'due_date' => $closeTime,
                        'status' => $isOpenNow ? 'Presensi Dibuka' : 'Belum Dimulai',
                        'status_color' => $isOpenNow ? 'emerald' : 'zinc',
                        'url' => route('participant.attendances.showForm', $attendance->id),
                    ]);
                }
            }
        }

        // Urutkan deadline dari yang paling mendesak (terdekat)
        $deadlines = $deadlines->sortBy('due_date')->values();

        // Siapkan data untuk kalender
        $calendarEvents = $classes->map(function ($class) {
            return [
                'title' => $class->title,
                'start' => $class->execution_date->format('Y-m-d'),
                'url'   => route('participant.classes.show', $class->id),
            ];
        });

        // Kirim data ke view
        return view('peserta.dashboard', compact('classes', 'calendarEvents', 'deactivatedPrograms', 'deadlines', 'upcomingClasses'));
    }
}
