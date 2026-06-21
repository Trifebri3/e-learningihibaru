<?php

namespace App\Http\Controllers\AdminProgram;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{CourseClass, UserProgramStatus};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class ProgramMonitoringController extends Controller
{
    /**
     * Tampilkan List Program yang Dikelola Admin
     */
    public function dashboard()
    {
        $user = Auth::user();
        $manageableIds = $user->getManageableProgramIds();

        $programs = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $programs = collect($response->json()['data']);
            }
        } catch (\Exception $e) {
            // Abaikan
        }

        if ($manageableIds !== '*') {
            $programs = $programs->filter(function ($p) use ($manageableIds) {
                return in_array((int)$p['id'], $manageableIds);
            });
        }

        $programIds = $programs->pluck('id')->toArray();
        $programsMap = $programs->keyBy('id')->toArray();

        // 2. Ambil data peserta & hitung total peserta
        $participantsMap = [];
        foreach ($programs as $prog) {
            try {
                $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $prog['id'] . '/participants');
                if ($response->successful()) {
                    $list = $response->json()['data'];
                    foreach ($list as $p) {
                        $participantsMap[$p['id']] = $p;
                    }
                }
            } catch (\Exception $e) {}
        }
        $totalParticipants = count($participantsMap);

        // 3. Hitung statistik lokal
        $totalClasses = CourseClass::whereIn('program_id', $programIds)->count();
        $totalDeactivated = UserProgramStatus::whereIn('program_id', $programIds)
            ->where('status', 'deactivated')
            ->count();

        // 4. Ambil log aktivitas terbaru
        $latestLogs = \App\Models\ActivityLog::whereIn('program_id', $programIds)
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get()
            ->map(function ($log) use ($participantsMap, $programsMap) {
                $log->user_name = $participantsMap[$log->user_id]['name'] ?? 'Peserta #' . $log->user_id;
                $log->program_name = $programsMap[$log->program_id]['name'] ?? $programsMap[$log->program_id]['program_name'] ?? 'Program #' . $log->program_id;
                return $log;
            });

        return view('adminprogram.dashboard', compact('programs', 'totalParticipants', 'totalClasses', 'totalDeactivated', 'latestLogs'));
    }

    private function verifyOwnership($programId)
    {
        $manageableIds = Auth::user()->getManageableProgramIds();
        if ($manageableIds !== '*' && !in_array((int)$programId, $manageableIds)) {
            abort(403, 'Akses Ditolak: Anda tidak mengelola program ini.');
        }
    }

    /**
     * Tampilkan Dashboard Monitoring Program
     */
    public function index($programId)
    {
        $this->verifyOwnership($programId);

        // 1. Ambil nama/detail program dari Master API
        $program = null;
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $program = collect($response->json()['data'])->firstWhere('id', (int)$programId);
            }
        } catch (\Exception $e) {
            // Abaikan
        }
        if (!$program) {
            abort(404, 'Program tidak ditemukan di Master System.');
        }

        // 2. Ambil data peserta dari Master System
        $participants = collect();
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $programId . '/participants');
            if ($response->successful()) {
                $participants = collect($response->json()['data'])->map(fn($item) => (object) $item);
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghubungkan ke Master System.');
        }

        // 3. Ambil data kelas lokal untuk program ini
        $classes = CourseClass::where('program_id', (int)$programId)->get();
        $classIds = $classes->pluck('id')->toArray();

        // 3a. Pre-fetch all material, assignment, quiz, and attendance IDs in bulk
        $materialIds = \App\Models\ClassMaterial::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $assignmentIds = \App\Models\Assignment::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $quizIds = \App\Models\Quiz::whereIn('course_class_id', $classIds)->pluck('id')->toArray();
        $attendanceIds = \App\Models\Attendance::whereIn('course_class_id', $classIds)->pluck('id')->toArray();

        // 3b. Query student records in BULK to avoid N+1 database hits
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

        // 4. Ambil semua status keaktifan user dalam program ini
        $statuses = UserProgramStatus::where('program_id', (int)$programId)
            ->get()
            ->keyBy('user_id');

        // 5. Hitung progress akumulatif tiap peserta
        $monitoringData = [];
        $criticalUsers = [];

        foreach ($participants as $participant) {
            $statusEntry = $statuses->get($participant->id);
            $status = $statusEntry ? $statusEntry->status : 'active';
            $deactivatedAt = $statusEntry ? $statusEntry->deactivated_at : null;

            // Fetch pre-fetched student progress records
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

            // Akumulasi data
            $totalScoreSum = 0;
            $totalScoreCount = 0;
            $totalMaterialsRead = 0;
            $totalMaterialsCount = 0;
            $totalAssignmentsSubmitted = 0;
            $totalAssignmentsCount = 0;
            $totalQuizzesPassed = 0;
            $totalQuizzesCount = 0;
            $totalAttendancePresent = 0;
            $totalAttendanceCount = 0;
            
            $rejectionTotalCount = 0;
            $missingTotalRequirements = [];

            foreach ($classes as $class) {
                // Pass pre-fetched data to optimize query calls
                $prog = $class->getUserProgress($participant->id, $prefetchedData);
                
                $totalMaterialsRead += $prog['materials_read'];
                $totalMaterialsCount += $prog['materials_total'];
                $totalAssignmentsSubmitted += $prog['assignments_submitted'];
                $totalAssignmentsCount += $prog['assignments_total'];
                $totalQuizzesPassed += $prog['quizzes_passed'];
                $totalQuizzesCount += $prog['quizzes_total'];
                $totalAttendancePresent += $prog['attendance_present'];
                $totalAttendanceCount += $prog['attendance_total'];
                
                $rejectionTotalCount += $prog['rejection_count'];
                $missingTotalRequirements = array_merge($missingTotalRequirements, $prog['missing_requirements']);

                // Nilai rata-rata tugas/kuis di kelas ini menggunakan data pre-fetched
                $classScores = [];
                $quizAttempts = $userQuizzes->whereIn('quiz_id', $class->quizzes->pluck('id'))
                    ->where('status', 'passed');
                foreach ($quizAttempts as $att) {
                    if ($att->total_score !== null) $classScores[] = (float)$att->total_score;
                }

                $submissions = $userSubmissions->whereIn('assignment_id', $class->assignments->pluck('id'))
                    ->where('status', 'graded');
                foreach ($submissions as $sub) {
                    if ($sub->score !== null) $classScores[] = (float)$sub->score;
                }

                $avgClassScore = count($classScores) > 0 ? array_sum($classScores) / count($classScores) : null;
                if ($avgClassScore !== null) {
                    $totalScoreSum += $avgClassScore;
                    $totalScoreCount++;
                }
            }

            // Hitung nilai akhir/akumulasi
            $overallGPA = $totalScoreCount > 0 ? round($totalScoreSum / $totalScoreCount, 1) : null;
            $materialsProgress = $totalMaterialsCount > 0 ? round(($totalMaterialsRead / $totalMaterialsCount) * 100) : 100;
            $assignmentsProgress = $totalAssignmentsCount > 0 ? round(($totalAssignmentsSubmitted / $totalAssignmentsCount) * 100) : 100;
            $quizzesProgress = $totalQuizzesCount > 0 ? round(($totalQuizzesPassed / $totalQuizzesCount) * 100) : 100;
            $attendanceProgress = $totalAttendanceCount > 0 ? round(($totalAttendancePresent / $totalAttendanceCount) * 100) : 100;

            // Rata-rata completion rate keseluruhan aktivitas
            $completionRate = 100;
            $activitiesDiv = 0;
            if ($totalMaterialsCount > 0) { $completionRate = $materialsProgress; $activitiesDiv++; }
            if ($totalAssignmentsCount > 0) { $completionRate += $assignmentsProgress; $activitiesDiv++; }
            if ($totalQuizzesCount > 0) { $completionRate += $quizzesProgress; $activitiesDiv++; }
            if ($totalAttendanceCount > 0) { $completionRate += $attendanceProgress; $activitiesDiv++; }
            $overallCompletion = $activitiesDiv > 0 ? round($completionRate / $activitiesDiv) : 100;

            // KRITERIA KRITIS: completion < 50% ATAU ada >= 2 tugas ditolak ATAU kehadiran < 80% (jika kelas sudah mulai)
            $isCritical = false;
            if ($status === 'active') {
                if ($overallCompletion < 50) $isCritical = true;
                if ($rejectionTotalCount >= 2) $isCritical = true;
                if ($totalAttendanceCount > 0 && $attendanceProgress < 80) $isCritical = true;
            }

            // Fallback pendeteksian Nomor Induk (NIP)
            $nip = $participant->nip ?? $participant->nomor_induk ?? $participant->nomor_induk_pegawai ?? $participant->username ?? '-';

            $userRow = [
                'id' => $participant->id,
                'nip' => $nip,
                'name' => $participant->name,
'email' => property_exists($participant, 'email') ? $participant->email : null,
                'overall_gpa' => $overallGPA,
                'overall_completion' => $overallCompletion,
                'rejection_count' => $rejectionTotalCount,
                'attendance_percent' => $attendanceProgress,
                'status' => $status,
                'deactivated_at' => $deactivatedAt,
                'is_critical' => $isCritical,
                'missing_requirements_count' => count($missingTotalRequirements),
            ];

            if ($isCritical) {
                $criticalUsers[] = $userRow;
            }
            $monitoringData[] = $userRow;
        }

        // Filtering & Sorting
        $statusFilter = request()->get('status');
        $searchQuery = request()->get('search');
        $criticalFilter = request()->get('is_critical');
        $sortBy = request()->get('sort_by', 'name_asc');

        // Apply filters
        if (!empty($searchQuery)) {
            $monitoringData = array_filter($monitoringData, function ($item) use ($searchQuery) {
                return str_contains(strtolower($item['name']), strtolower($searchQuery)) ||
                       str_contains(strtolower($item['nip'] ?? ''), strtolower($searchQuery));
            });
        }

        if (!empty($statusFilter)) {
            $monitoringData = array_filter($monitoringData, function ($item) use ($statusFilter) {
                return $item['status'] === $statusFilter;
            });
        }

        if ($criticalFilter === 'yes') {
            $monitoringData = array_filter($monitoringData, function ($item) {
                return $item['is_critical'];
            });
        }

        // Apply Sorting
        usort($monitoringData, function ($a, $b) use ($sortBy) {
            switch ($sortBy) {
                case 'name_desc':
                    return strcmp($b['name'], $a['name']);
                case 'completion_desc':
                    return $b['overall_completion'] <=> $a['overall_completion'];
                case 'completion_asc':
                    return $a['overall_completion'] <=> $b['overall_completion'];
                case 'attendance_desc':
                    return $b['attendance_percent'] <=> $a['attendance_percent'];
                case 'attendance_asc':
                    return $a['attendance_percent'] <=> $b['attendance_percent'];
                case 'rejection_desc':
                    return $b['rejection_count'] <=> $a['rejection_count'];
                case 'rejection_asc':
                    return $a['rejection_count'] <=> $b['rejection_count'];
                case 'gpa_desc':
                    return ($b['overall_gpa'] ?? -1) <=> ($a['overall_gpa'] ?? -1);
                case 'gpa_asc':
                    return ($a['overall_gpa'] ?? 999) <=> ($b['overall_gpa'] ?? 999);
                case 'name_asc':
                default:
                    return strcmp($a['name'], $b['name']);
            }
        });

        // Always sort criticalUsers alphabetically
        usort($criticalUsers, fn($a, $b) => strcmp($a['name'], $b['name']));

        // 6. Paginate all monitoringData for performance safety
        $perPage = 15;
        $page = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage() ?: 1;
        $offset = ($page - 1) * $perPage;

        $currentPageItems = array_slice($monitoringData, $offset, $perPage);
        $paginatedMonitoringData = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageItems,
            count($monitoringData),
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(), 'query' => request()->query()]
        );

        return view('adminprogram.programs.monitoring', [
            'program' => $program,
            'monitoringData' => $paginatedMonitoringData,
            'criticalUsers' => $criticalUsers,
            'classes' => $classes
        ]);
    }

    /**
     * Nonaktifkan atau Aktifkan Kembali Akses Kelas Selanjutnya
     */
    public function toggleStatus(Request $request, $programId, $userId)
    {
        $this->verifyOwnership($programId);

        $statusEntry = UserProgramStatus::where('user_id', $userId)
            ->where('program_id', $programId)
            ->first();

        if ($statusEntry && $statusEntry->status === 'deactivated') {
            // Aktifkan kembali
            $statusEntry->update([
                'status' => 'active',
                'deactivated_at' => null,
                'reason' => null
            ]);
            $msg = 'Akses belajar peserta berhasil diaktifkan kembali!';
            \App\Models\ActivityLog::log($userId, $programId, 'Akses Diaktifkan', "Akses belajar diaktifkan kembali oleh administrator.");
        } else {
            // Nonaktifkan
            $reason = $request->reason ?? 'Tidak memenuhi syarat progress minimum.';
            UserProgramStatus::updateOrCreate(
                ['user_id' => $userId, 'program_id' => $programId],
                [
                    'status' => 'deactivated',
                    'deactivated_at' => now(),
                    'reason' => $reason
                ]
            );
            $msg = 'Akses peserta ke kelas selanjutnya berhasil dinonaktifkan!';
            \App\Models\ActivityLog::log($userId, $programId, 'Akses Dinonaktifkan', "Akses belajar dinonaktifkan oleh administrator. Alasan: \"{$reason}\".");
        }

        return back()->with('success', $msg);
    }

    /**
     * View E-Raport Peserta dari Sisi Admin
     */
    public function userReport($programId, $userId)
    {
        $this->verifyOwnership($programId);

        // Fetch nama program
        $program = null;
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $program = collect($response->json()['data'])->firstWhere('id', (int)$programId);
            }
        } catch (\Exception $e) {}
        if (!$program) abort(404, 'Program tidak ditemukan.');

        // Fetch detail user
        $user = null;
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $programId . '/participants');
            if ($response->successful()) {
                $user = collect($response->json()['data'])->firstWhere('id', (int)$userId);
            }
        } catch (\Exception $e) {}
        if (!$user) abort(404, 'Peserta tidak ditemukan.');
        $user = (object)$user;

        // Normalisasi NIP
        $user->nip = $user->nip ?? $user->nomor_induk ?? $user->nomor_induk_pegawai ?? $user->username ?? '-';

        $programStatus = UserProgramStatus::where('user_id', $userId)
            ->where('program_id', (int)$programId)
            ->first();

        $classes = CourseClass::where('program_id', (int)$programId)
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
            
            $quizAttempts = $userQuizzes->whereIn('quiz_id', $class->quizzes->pluck('id'))
                ->where('status', 'passed');
            foreach ($quizAttempts as $att) {
                if ($att->total_score !== null) $classScores[] = (float)$att->total_score;
            }

            $submissions = $userSubmissions->whereIn('assignment_id', $class->assignments->pluck('id'))
                ->where('status', 'graded');
            foreach ($submissions as $sub) {
                if ($sub->score !== null) $classScores[] = (float)$sub->score;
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

        return view('adminprogram.programs.report', compact('program', 'user', 'programStatus', 'reportData', 'overallGPA', 'completionRate', 'completedClasses', 'classes'));
    }

    /**
     * Download PDF E-Raport Peserta dari Sisi Admin
     */
    public function userReportPdf($programId, $userId)
    {
        $this->verifyOwnership($programId);

        // Fetch nama program
        $program = null;
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs');
            if ($response->successful()) {
                $program = collect($response->json()['data'])->firstWhere('id', (int)$programId);
            }
        } catch (\Exception $e) {}
        if (!$program) abort(404, 'Program tidak ditemukan.');

        // Fetch detail user
        $user = null;
        try {
            $response = Http::withoutVerifying()->get(env('MASTER_API_URL') . '/programs/' . $programId . '/participants');
            if ($response->successful()) {
                $user = collect($response->json()['data'])->firstWhere('id', (int)$userId);
            }
        } catch (\Exception $e) {}
        if (!$user) abort(404, 'Peserta tidak ditemukan.');
        $user = (object)$user;

        // Normalisasi NIP
        $user->nip = $user->nip ?? $user->nomor_induk ?? $user->nomor_induk_pegawai ?? $user->username ?? '-';

        $programStatus = UserProgramStatus::where('user_id', $userId)
            ->where('program_id', (int)$programId)
            ->first();

        $classes = CourseClass::where('program_id', (int)$programId)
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
            
            $quizAttempts = $userQuizzes->whereIn('quiz_id', $class->quizzes->pluck('id'))
                ->where('status', 'passed');
            foreach ($quizAttempts as $att) {
                if ($att->total_score !== null) $classScores[] = (float)$att->total_score;
            }

            $submissions = $userSubmissions->whereIn('assignment_id', $class->assignments->pluck('id'))
                ->where('status', 'graded');
            foreach ($submissions as $sub) {
                if ($sub->score !== null) $classScores[] = (float)$sub->score;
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

        $pdf = Pdf::loadView('program.report_pdf', compact('program', 'user', 'programStatus', 'reportData', 'overallGPA', 'completionRate', 'completedClasses', 'classes'))
                  ->setPaper('A4', 'portrait');

        return $pdf->download('Raport_' . \Str::slug($user->name) . '_' . \Str::slug($program['program_name']) . '.pdf');
    }
}
