<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer('peserta.layouts.app', function ($view) {
            $view->with('activeProgramTheme', \App\Support\ProgramTheme::resolveActiveTheme(request(), 'participant'));

            if (session()->has('api_token') && session()->has('user')) {
                $userId = session('user')['id'];
                $myPrograms = collect(session('my_programs', []));
                $programIds = $myPrograms->pluck('program_id')->toArray();

                // Ambil ID kelas dari program yang diikuti
                $classIds = \App\Models\CourseClass::whereIn('program_id', $programIds)->pluck('id')->toArray();

                // Cari evaluasi yang ditargetkan ke program atau kelas ini
                $evaluations = \App\Models\Evaluation::with('questions')
                    ->where(function ($query) use ($programIds, $classIds) {
                        $query->where(function ($q) use ($programIds) {
                            $q->where('target_type', 'program')->whereIn('target_id', $programIds);
                        })->orWhere(function ($q) use ($classIds) {
                            $q->where('target_type', 'class')->whereIn('target_id', $classIds);
                        });
                    })
                    ->get();

                // Cari evaluasi yang sudah diisi oleh user
                $answeredEvaluationIds = \App\Models\EvaluationResponse::where('user_id', $userId)
                    ->whereIn('evaluation_id', $evaluations->pluck('id'))
                    ->pluck('evaluation_id')
                    ->toArray();

                // Cari evaluasi wajib yang belum diisi dan memiliki minimal 1 pertanyaan, serta memenuhi kondisi target (program/kelas)
                $pendingEvaluations = $evaluations->filter(function ($eval) use ($answeredEvaluationIds, $userId) {
                    if (!$eval->is_mandatory || in_array($eval->id, $answeredEvaluationIds) || $eval->questions->count() === 0) {
                        return false;
                    }

                    // Kondisi 1: Evaluasi Program (Hanya muncul jika seluruh kelas dalam program selesai)
                    if ($eval->target_type === 'program') {
                        $classes = \App\Models\CourseClass::where('program_id', $eval->target_id)->get();
                        if ($classes->isEmpty()) {
                            return false;
                        }
                        foreach ($classes as $class) {
                            if ($class->status !== 'Selesai') {
                                return false;
                            }
                        }
                        return true;
                    }

                    // Kondisi 2: Evaluasi Kelas (Hanya muncul jika user hadir 100% di semua absensi kelas tersebut)
                    if ($eval->target_type === 'class') {
                        $attendanceIds = \App\Models\Attendance::where('course_class_id', $eval->target_id)->pluck('id')->toArray();
                        $totalSessions = count($attendanceIds);
                        if ($totalSessions === 0) {
                            return false;
                        }
                        $userRecordCount = \App\Models\AttendanceRecord::whereIn('attendance_id', $attendanceIds)
                            ->where('user_id', $userId)
                            ->count();

                        return $userRecordCount === $totalSessions;
                    }

                    return true;
                });

                $view->with('pendingEvaluations', $pendingEvaluations);
            }
        });

        view()->composer('adminprogram.layouts.app', function ($view) {
            $view->with('activeProgramTheme', \App\Support\ProgramTheme::resolveActiveTheme(request(), 'admin_program'));
        });

        view()->composer('peserta.dashboard', function ($view) {
            $themeMap = [];
            foreach (session('my_programs', []) as $prog) {
                if (isset($prog['program_id'])) {
                    $pid = (int) $prog['program_id'];
                    $themeMap[$pid] = \App\Support\ProgramTheme::resolveColorForProgram($pid, $prog['theme_color'] ?? null);
                }
            }
            $view->with('programThemeMap', $themeMap);
        });
    }
}
