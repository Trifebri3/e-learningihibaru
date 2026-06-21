<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{CourseClass, UserProgramStatus};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Session;

class UserProgramController extends Controller
{
    public function showDashboard($id)
    {
        // Ambil data program dari session (hasil dari API)
        $myPrograms = collect(session('my_programs'));

        // Cari program yang sesuai dengan ID di URL
        $program = $myPrograms->firstWhere('program_id', (int) $id);

        // Keamanan: Jika user iseng ganti ID di URL ke program yang dia tidak ikuti
        if (!$program) {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke program tersebut.');
        }

        // Ambil data kelas spesifik program ini dengan relations eager loaded
        $courseClasses = CourseClass::where('program_id', (int) $id)
                            ->with(['materials', 'assignments', 'quizzes', 'attendances', 'resources'])
                            ->orderBy('execution_date', 'asc')
                            ->get();

        // Ambil status keaktifan user di program ini
        $userId = session('user')['id'] ?? null;
        $programStatus = UserProgramStatus::where('user_id', $userId)
                            ->where('program_id', (int) $id)
                            ->first();

        // Pre-fetch all progress records in bulk to prevent N+1 queries in the dashboard view
        $classIds = $courseClasses->pluck('id')->toArray();
        $materialIds = \App\Models\ClassMaterial::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $assignmentIds = \App\Models\Assignment::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $quizIds = \App\Models\Quiz::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $attendanceIds = \App\Models\Attendance::whereIn('course_class_id', $classIds)->pluck('id')->toArray();

        // Query student records in BULK for this single user
        $userMaterials = count($materialIds) > 0 
            ? \DB::table('user_material_progress')->where('user_id', $userId)->whereIn('class_material_id', $materialIds)->get() 
            : collect();
            
        $userSubmissions = count($assignmentIds) > 0 
            ? \App\Models\AssignmentSubmission::where('user_id', $userId)->whereIn('assignment_id', $assignmentIds)->get() 
            : collect();
            
        $userQuizzes = count($quizIds) > 0 
            ? \DB::table('quiz_attempts')->where('user_id', $userId)->whereIn('quiz_id', $quizIds)->get() 
            : collect();
            
        $userAttendances = count($attendanceIds) > 0 
            ? \DB::table('attendance_records')->where('user_id', $userId)->whereIn('attendance_id', $attendanceIds)->get() 
            : collect();

        $prefetchedData = [
            'material_progress' => $userMaterials,
            'submissions' => $userSubmissions,
            'quiz_attempts' => $userQuizzes,
            'attendance_records' => $userAttendances,
        ];

        // Filter kelas aktif (yang tidak terblokir karena deaktif)
        $activeClassIds = [];
        $classMap = [];
        foreach ($courseClasses as $class) {
            $isClassBlocked = false;
            if ($programStatus && $programStatus->status === 'deactivated') {
                if ($class->execution_date->startOfDay()->greaterThanOrEqualTo($programStatus->deactivated_at->startOfDay())) {
                    $isClassBlocked = true;
                }
            }
            if (!$isClassBlocked) {
                $activeClassIds[] = $class->id;
                $classMap[$class->id] = $class;
            }
        }

        // 1. Kumpulkan Kelas Akan Datang (Upcoming Classes) untuk program ini
        $upcomingClasses = $courseClasses->filter(function ($class) use ($activeClassIds) {
            if (!in_array($class->id, $activeClassIds)) {
                return false;
            }
            $classEnd = \Carbon\Carbon::parse($class->execution_date->format('Y-m-d') . ' ' . $class->end_time);
            return $classEnd->greaterThanOrEqualTo(now());
        })->sortBy(function ($class) {
            return $class->execution_date->format('Y-m-d') . ' ' . $class->start_time;
        })->values();

        // 2. Kumpulkan Deadline Mepet (Upcoming Deadlines) untuk program ini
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
                $isPending = !$sub || $sub->status === 'rejected';
                $isOverdue = now()->greaterThan($assignment->due_date);

                if ($isPending && (!$isOverdue || ($sub && $sub->status === 'rejected'))) {
                    $class = $classMap[$assignment->course_class_id];
                    $deadlines->push([
                        'id' => $assignment->id,
                        'type' => 'assignment',
                        'type_label' => 'Tugas',
                        'title' => $assignment->title,
                        'class_title' => $class->title,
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
                $hasCompleted = $quizAttempts->contains(function ($attempt) {
                    return in_array($attempt->status, ['passed', 'completed', 'needs_grading']);
                });

                $attemptsCount = $quizAttempts->count();
                $hasAttemptsLeft = $quiz->max_attempts == 0 || $attemptsCount < $quiz->max_attempts;
                $isOverdue = now()->greaterThan($quiz->end_time);

                if (!$hasCompleted && $hasAttemptsLeft && !$isOverdue) {
                    $class = $classMap[$quiz->course_class_id];
                    $deadlines->push([
                        'id' => $quiz->id,
                        'type' => 'quiz',
                        'type_label' => 'Kuis/Ujian',
                        'title' => $quiz->title,
                        'class_title' => $class->title,
                        'due_date' => $quiz->end_time,
                        'status' => $attemptsCount > 0 ? 'Percobaan Gagal (' . ($quiz->max_attempts - $attemptsCount) . ' Sisa)' : 'Belum Dikerjakan',
                        'status_color' => $attemptsCount > 0 ? 'rose' : 'amber',
                        'url' => route('participant.quizzes.show', $quiz->id),
                    ]);
                }
            }

            // C. Ambil Presensi
            $attendances = \App\Models\Attendance::whereIn('course_class_id', $activeClassIds)->get();
            $attendanceIds = $attendances->pluck('id')->toArray();
            $records = \DB::table('attendance_records')
                ->where('user_id', $userId)
                ->whereIn('attendance_id', $attendanceIds)
                ->pluck('attendance_id')
                ->toArray();

            foreach ($attendances as $attendance) {
                $hasAttended = in_array($attendance->id, $records);
                $closeTime = $attendance->open_time->copy()->addMinutes($attendance->duration_minutes);
                $isOpenOrUpcoming = now()->lessThanOrEqualTo($closeTime);

                if (!$hasAttended && $isOpenOrUpcoming) {
                    $class = $classMap[$attendance->course_class_id];
                    $isOpenNow = now()->greaterThanOrEqualTo($attendance->open_time);

                    $deadlines->push([
                        'id' => $attendance->id,
                        'type' => 'attendance',
                        'type_label' => 'Presensi Kehadiran',
                        'title' => $attendance->title,
                        'class_title' => $class->title,
                        'due_date' => $closeTime,
                        'status' => $isOpenNow ? 'Presensi Dibuka' : 'Belum Dimulai',
                        'status_color' => $isOpenNow ? 'emerald' : 'zinc',
                        'url' => route('participant.attendances.showForm', $attendance->id),
                    ]);
                }
            }
        }

        $deadlines = $deadlines->sortBy('due_date')->values();

        // Ambil data resource program
        $programResources = \App\Models\ProgramResource::where('program_id', (int) $id)->latest()->get();

        return view('program.dashboard', compact('program', 'courseClasses', 'programStatus', 'prefetchedData', 'deadlines', 'upcomingClasses', 'programResources'));
    }

    /**
     * Tampilkan E-Raport (Kartu Hasil Belajar) Program
     */
    public function report($programId)
    {
        $myPrograms = collect(session('my_programs'));
        $program = $myPrograms->firstWhere('program_id', (int) $programId);
        if (!$program) {
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki akses ke program tersebut.');
        }

        $userId = session('user')['id'] ?? null;
        $user = session('user');

        // Normalisasi NIP
        if (is_array($user)) {
            $user['nip'] = $user['nip'] ?? $user['nomor_induk'] ?? $user['nomor_induk_pegawai'] ?? $user['username'] ?? '-';
        }

        // Ambil status program user
        $programStatus = UserProgramStatus::where('user_id', $userId)
            ->where('program_id', (int) $programId)
            ->first();

        // Ambil semua kelas dalam program ini
        $classes = CourseClass::where('program_id', (int) $programId)
            ->orderBy('execution_date', 'asc')
            ->get();
        $classIds = $classes->pluck('id')->toArray();

        // Pre-fetch all material, assignment, quiz, and attendance IDs in bulk
        $materialIds = \App\Models\ClassMaterial::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $assignmentIds = \App\Models\Assignment::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $quizIds = \App\Models\Quiz::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $attendanceIds = \App\Models\Attendance::whereIn('course_class_id', $classIds)->pluck('id')->toArray();

        // Query student records in BULK for this single user
        $userMaterials = count($materialIds) > 0 
            ? \DB::table('user_material_progress')->where('user_id', $userId)->whereIn('class_material_id', $materialIds)->get() 
            : collect();
            
        $userSubmissions = count($assignmentIds) > 0 
            ? \App\Models\AssignmentSubmission::where('user_id', $userId)->whereIn('assignment_id', $assignmentIds)->get() 
            : collect();
            
        $userQuizzes = count($quizIds) > 0 
            ? \DB::table('quiz_attempts')->where('user_id', $userId)->whereIn('quiz_id', $quizIds)->get() 
            : collect();
            
        $userAttendances = count($attendanceIds) > 0 
            ? \DB::table('attendance_records')->where('user_id', $userId)->whereIn('attendance_id', $attendanceIds)->get() 
            : collect();

        $prefetchedData = [
            'material_progress' => $userMaterials,
            'submissions' => $userSubmissions,
            'quiz_attempts' => $userQuizzes,
            'attendance_records' => $userAttendances,
        ];

        // Hitung raport kelas
        $reportData = [];
        $totalScoreSum = 0;
        $totalScoreCount = 0;
        $completedClasses = 0;

        foreach ($classes as $class) {
            $prog = $class->getUserProgress($userId, $prefetchedData);
            
            // Hitung rata-rata nilai kelas ini (Tugas & Kuis) menggunakan data pre-fetched
            $classScores = [];
            
            // Ambil kuis passed score
            $quizAttempts = $userQuizzes->whereIn('quiz_id', $class->quizzes->pluck('id'))
                ->where('status', 'passed');
            foreach ($quizAttempts as $att) {
                if ($att->total_score !== null) {
                    $classScores[] = (float) $att->total_score;
                }
            }

            // Ambil tugas graded score
            $submissions = $userSubmissions->whereIn('assignment_id', $class->assignments->pluck('id'))
                ->where('status', 'graded');
            foreach ($submissions as $sub) {
                if ($sub->score !== null) {
                    $classScores[] = (float) $sub->score;
                }
            }

            $avgClassScore = count($classScores) > 0 ? round(array_sum($classScores) / count($classScores), 1) : null;
            if ($avgClassScore !== null) {
                $totalScoreSum += $avgClassScore;
                $totalScoreCount++;
            }

            if ($prog['is_eligible']) {
                $completedClasses++;
            }

            $reportData[] = [
                'class' => $class,
                'progress' => $prog,
                'avg_score' => $avgClassScore
            ];
        }

        $overallGPA = $totalScoreCount > 0 ? round($totalScoreSum / $totalScoreCount, 1) : null;
        $completionRate = count($classes) > 0 ? round(($completedClasses / count($classes)) * 100) : 100;

        return view('program.report', compact('program', 'user', 'programStatus', 'reportData', 'overallGPA', 'completionRate', 'completedClasses', 'classes'));
    }

    /**
     * Download PDF E-Raport Program
     */
    public function reportPdf($programId)
    {
        $myPrograms = collect(session('my_programs'));
        $program = $myPrograms->firstWhere('program_id', (int) $programId);
        if (!$program) {
            abort(403, 'Akses Ditolak.');
        }

        $userId = session('user')['id'] ?? null;
        $user = session('user');

        // Normalisasi NIP
        if (is_array($user)) {
            $user['nip'] = $user['nip'] ?? $user['nomor_induk'] ?? $user['nomor_induk_pegawai'] ?? $user['username'] ?? '-';
        }

        $programStatus = UserProgramStatus::where('user_id', $userId)
            ->where('program_id', (int) $programId)
            ->first();

        $classes = CourseClass::where('program_id', (int) $programId)
            ->orderBy('execution_date', 'asc')
            ->get();
        $classIds = $classes->pluck('id')->toArray();

        // Pre-fetch all material, assignment, quiz, and attendance IDs in bulk
        $materialIds = \App\Models\ClassMaterial::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $assignmentIds = \App\Models\Assignment::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $quizIds = \App\Models\Quiz::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $attendanceIds = \App\Models\Attendance::whereIn('course_class_id', $classIds)->pluck('id')->toArray();

        // Query student records in BULK for this single user
        $userMaterials = count($materialIds) > 0 
            ? \DB::table('user_material_progress')->where('user_id', $userId)->whereIn('class_material_id', $materialIds)->get() 
            : collect();
            
        $userSubmissions = count($assignmentIds) > 0 
            ? \App\Models\AssignmentSubmission::where('user_id', $userId)->whereIn('assignment_id', $assignmentIds)->get() 
            : collect();
            
        $userQuizzes = count($quizIds) > 0 
            ? \DB::table('quiz_attempts')->where('user_id', $userId)->whereIn('quiz_id', $quizIds)->get() 
            : collect();
            
        $userAttendances = count($attendanceIds) > 0 
            ? \DB::table('attendance_records')->where('user_id', $userId)->whereIn('attendance_id', $attendanceIds)->get() 
            : collect();

        $prefetchedData = [
            'material_progress' => $userMaterials,
            'submissions' => $userSubmissions,
            'quiz_attempts' => $userQuizzes,
            'attendance_records' => $userAttendances,
        ];

        $reportData = [];
        $totalScoreSum = 0;
        $totalScoreCount = 0;
        $completedClasses = 0;

        foreach ($classes as $class) {
            $prog = $class->getUserProgress($userId, $prefetchedData);
            
            // Hitung rata-rata nilai kelas ini (Tugas & Kuis) menggunakan data pre-fetched
            $classScores = [];
            
            // Ambil kuis passed score
            $quizAttempts = $userQuizzes->whereIn('quiz_id', $class->quizzes->pluck('id'))
                ->where('status', 'passed');
            foreach ($quizAttempts as $att) {
                if ($att->total_score !== null) {
                    $classScores[] = (float) $att->total_score;
                }
            }

            // Ambil tugas graded score
            $submissions = $userSubmissions->whereIn('assignment_id', $class->assignments->pluck('id'))
                ->where('status', 'graded');
            foreach ($submissions as $sub) {
                if ($sub->score !== null) {
                    $classScores[] = (float) $sub->score;
                }
            }

            $avgClassScore = count($classScores) > 0 ? round(array_sum($classScores) / count($classScores), 1) : null;
            if ($avgClassScore !== null) {
                $totalScoreSum += $avgClassScore;
                $totalScoreCount++;
            }

            if ($prog['is_eligible']) {
                $completedClasses++;
            }

            $reportData[] = [
                'class' => $class,
                'progress' => $prog,
                'avg_score' => $avgClassScore
            ];
        }

        $overallGPA = $totalScoreCount > 0 ? round($totalScoreSum / $totalScoreCount, 1) : null;
        $completionRate = count($classes) > 0 ? round(($completedClasses / count($classes)) * 100) : 105;

        $pdf = Pdf::loadView('program.report_pdf', compact('program', 'user', 'programStatus', 'reportData', 'overallGPA', 'completionRate', 'completedClasses', 'classes'))
                  ->setPaper('A4', 'portrait');

        return $pdf->download('Raport_' . \Str::slug($program['program_name']) . '.pdf');
    }
}
