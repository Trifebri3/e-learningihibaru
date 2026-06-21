<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ActivityLogsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate first to prevent duplicate seeds
        DB::table('activity_logs')->truncate();

        $logs = [];

        // 1. Reading materials (user_material_progress)
        $materialProgress = DB::table('user_material_progress')
            ->join('class_materials', 'user_material_progress.class_material_id', '=', 'class_materials.id')
            ->join('course_classes', 'class_materials.course_class_id', '=', 'course_classes.id')
            ->select('user_material_progress.user_id', 'course_classes.program_id', 'class_materials.title as material_title', 'course_classes.title as class_title', 'user_material_progress.created_at')
            ->get();

        foreach ($materialProgress as $row) {
            $logs[] = [
                'user_id' => $row->user_id,
                'program_id' => $row->program_id,
                'activity' => 'Membaca Materi',
                'details' => "Membaca bahan bacaan \"{$row->material_title}\" pada kelas \"{$row->class_title}\".",
                'created_at' => $row->created_at ?? now(),
                'updated_at' => $row->created_at ?? now(),
            ];
        }

        // 2. Assignment Submissions (assignment_submissions)
        $submissions = DB::table('assignment_submissions')
            ->join('assignments', 'assignment_submissions.assignment_id', '=', 'assignments.id')
            ->join('course_classes', 'assignments.course_class_id', '=', 'course_classes.id')
            ->select('assignment_submissions.user_id', 'course_classes.program_id', 'assignments.title as assignment_title', 'course_classes.title as class_title', 'assignment_submissions.status', 'assignment_submissions.submitted_at')
            ->get();

        foreach ($submissions as $row) {
            $statusStr = $row->status === 'graded' ? 'selesai dinilai' : ($row->status === 'rejected' ? 'ditolak/perlu revisi' : 'menunggu penilaian');
            $logs[] = [
                'user_id' => $row->user_id,
                'program_id' => $row->program_id,
                'activity' => 'Mengumpulkan Tugas',
                'details' => "Mengumpulkan tugas \"{$row->assignment_title}\" pada kelas \"{$row->class_title}\" (Status: {$statusStr}).",
                'created_at' => $row->submitted_at ?? now(),
                'updated_at' => $row->submitted_at ?? now(),
            ];
        }

        // 3. Quiz Attempts (quiz_attempts)
        $attempts = DB::table('quiz_attempts')
            ->join('quizzes', 'quiz_attempts.quiz_id', '=', 'quizzes.id')
            ->join('course_classes', 'quizzes.course_class_id', '=', 'course_classes.id')
            ->select('quiz_attempts.user_id', 'course_classes.program_id', 'quizzes.title as quiz_title', 'course_classes.title as class_title', 'quiz_attempts.status', 'quiz_attempts.total_score', 'quiz_attempts.created_at')
            ->get();

        foreach ($attempts as $row) {
            $statusStr = $row->status === 'passed' ? "Lulus dengan nilai {$row->total_score}" : ($row->status === 'failed' ? "Tidak Lulus dengan nilai {$row->total_score}" : 'Menunggu Koreksi');
            $logs[] = [
                'user_id' => $row->user_id,
                'program_id' => $row->program_id,
                'activity' => 'Mengerjakan Kuis',
                'details' => "Mengerjakan kuis \"{$row->quiz_title}\" pada kelas \"{$row->class_title}\" (Status: {$statusStr}).",
                'created_at' => $row->created_at ?? now(),
                'updated_at' => $row->created_at ?? now(),
            ];
        }

        // 4. Attendance Records (attendance_records)
        $attendances = DB::table('attendance_records')
            ->join('attendances', 'attendance_records.attendance_id', '=', 'attendances.id')
            ->join('course_classes', 'attendances.course_class_id', '=', 'course_classes.id')
            ->select('attendance_records.user_id', 'course_classes.program_id', 'attendances.title as attendance_title', 'course_classes.title as class_title', 'attendance_records.created_at')
            ->get();

        foreach ($attendances as $row) {
            $logs[] = [
                'user_id' => $row->user_id,
                'program_id' => $row->program_id,
                'activity' => 'Mengisi Presensi',
                'details' => "Melakukan absensi \"{$row->attendance_title}\" pada kelas \"{$row->class_title}\".",
                'created_at' => $row->created_at ?? now(),
                'updated_at' => $row->created_at ?? now(),
            ];
        }

        // 5. User Program Deactivations (user_program_statuses)
        $statuses = DB::table('user_program_statuses')
            ->select('user_id', 'program_id', 'status', 'reason', 'deactivated_at', 'created_at')
            ->get();

        foreach ($statuses as $row) {
            $activity = $row->status === 'deactivated' ? 'Akses Dinonaktifkan' : 'Akses Diaktifkan';
            $details = $row->status === 'deactivated' 
                ? "Akses belajar dinonaktifkan oleh administrator. Alasan: \"{$row->reason}\"." 
                : "Akses belajar diaktifkan kembali oleh administrator.";
            $time = $row->deactivated_at ?? $row->created_at ?? now();

            $logs[] = [
                'user_id' => $row->user_id,
                'program_id' => $row->program_id,
                'activity' => $activity,
                'details' => $details,
                'created_at' => $time,
                'updated_at' => $time,
            ];
        }

        if (count($logs) === 0) {
            return;
        }

        // Sort all logs chronologically before bulk insert
        usort($logs, function ($a, $b) {
            $tA = $a['created_at'] instanceof Carbon ? $a['created_at']->timestamp : Carbon::parse($a['created_at'])->timestamp;
            $tB = $b['created_at'] instanceof Carbon ? $b['created_at']->timestamp : Carbon::parse($b['created_at'])->timestamp;
            return $tA <=> $tB;
        });

        // Insert in chunks of 500
        $chunks = array_chunk($logs, 500);
        foreach ($chunks as $chunk) {
            DB::table('activity_logs')->insert($chunk);
        }
    }
}
