<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CourseClass extends Model
{
    protected $fillable = [
        'program_id', 'title', 'description', 'banner_path',
        'execution_date', 'start_time', 'end_time',
        'location_type', 'location_details', 'zoom_link',
        'additional_content'
    ];

    // Beritahu Laravel tipe data khusus
    protected function casts(): array
    {
        return [
            'execution_date' => 'date',
            'additional_content' => 'array', // Otomatis ubah JSON <-> Array
        ];
    }

    // Relasi ke Narasumber
    public function speakers()
    {
        return $this->hasMany(ClassSpeaker::class);
    }

    // Accessor: Status Berubah Otomatis secara Real-time!
    // Cara panggil di view: $kelas->status
    public function getStatusAttribute()
    {
        $now = now();
        $start = Carbon::parse($this->execution_date->format('Y-m-d') . ' ' . $this->start_time);
        $end = Carbon::parse($this->execution_date->format('Y-m-d') . ' ' . $this->end_time);

        if ($now->lessThan($start)) {
            return 'Belum Dimulai';
        } elseif ($now->between($start, $end)) {
            return 'Sedang Berlangsung';
        } else {
            return 'Selesai';
        }
    }

    // Tambahkan ke dalam class CourseClass
    public function materials() { return $this->hasMany(ClassMaterial::class, 'course_class_id'); }
    public function attendances() { return $this->hasMany(Attendance::class, 'course_class_id'); }
    public function assignments() { return $this->hasMany(Assignment::class, 'course_class_id'); }
    public function quizzes() { return $this->hasMany(Quiz::class, 'course_class_id'); }
    public function resources() { return $this->hasMany(ClassResource::class, 'course_class_id'); }

    /**
     * Hitung progress belajar & kelayakan kelulusan peserta
     */
    public function getUserProgress($userId, $prefetchedData = null)
    {
        if (!$userId) {
            return [
                'materials_total' => 0,
                'materials_read' => 0,
                'materials_percent' => 0,
                'assignments_total' => 0,
                'assignments_submitted' => 0,
                'assignments_percent' => 0,
                'quizzes_total' => 0,
                'quizzes_passed' => 0,
                'quizzes_percent' => 0,
                'attendance_total' => 0,
                'attendance_present' => 0,
                'attendance_percent' => 0,
                'is_eligible' => false,
                'rejection_count' => 0,
                'missing_requirements' => []
            ];
        }

        $missingRequirements = [];

        // 1. Materials progress
        $materials = $this->materials;
        $materialsTotal = $materials->count();
        $mandatoryMaterials = $materials->where('is_mandatory', true);
        
        if ($prefetchedData && isset($prefetchedData['material_progress'])) {
            // Filter pre-fetched material progress by materials of this class
            $readMaterialIds = $prefetchedData['material_progress']
                ->whereIn('class_material_id', $materials->pluck('id'))
                ->pluck('class_material_id')
                ->toArray();
        } else {
            $readMaterialIds = \DB::table('user_material_progress')
                ->where('user_id', $userId)
                ->whereIn('class_material_id', $materials->pluck('id'))
                ->pluck('class_material_id')
                ->toArray();
        }
            
        $materialsRead = count($readMaterialIds);
        $materialsPercent = $materialsTotal > 0 ? round(($materialsRead / $materialsTotal) * 100) : 100;
        
        // Cek materi wajib yang belum dibaca
        foreach ($mandatoryMaterials as $mat) {
            if (!in_array($mat->id, $readMaterialIds)) {
                $missingRequirements[] = "Bahan Bacaan Wajib: \"{$mat->title}\" belum selesai dibaca.";
            }
        }

        // 2. Assignments progress
        $assignments = $this->assignments;
        $assignmentsTotal = $assignments->count();
        
        if ($prefetchedData && isset($prefetchedData['submissions'])) {
            // Filter pre-fetched submissions by assignments of this class
            $submissions = $prefetchedData['submissions']
                ->whereIn('assignment_id', $assignments->pluck('id'));
        } else {
            $submissions = \App\Models\AssignmentSubmission::whereIn('assignment_id', $assignments->pluck('id'))
                ->where('user_id', $userId)
                ->get();
        }
            
        $assignmentsSubmitted = $submissions->whereIn('status', ['submitted', 'graded'])->count();
        $assignmentsPercent = $assignmentsTotal > 0 ? round(($assignmentsSubmitted / $assignmentsTotal) * 100) : 100;
        $rejectionCount = $submissions->where('status', 'rejected')->count();

        foreach ($assignments as $task) {
            $sub = $submissions->firstWhere('assignment_id', $task->id);
            if (!$sub) {
                $missingRequirements[] = "Tugas: \"{$task->title}\" belum dikumpulkan.";
            } elseif ($sub->status === 'rejected') {
                $missingRequirements[] = "Tugas: \"{$task->title}\" perlu revisi (ditolak admin).";
            }
        }

        // 3. Quizzes progress
        $quizzes = $this->quizzes;
        $quizzesTotal = $quizzes->count();
        
        if ($prefetchedData && isset($prefetchedData['quiz_attempts'])) {
            // Filter pre-fetched quiz attempts by quizzes of this class
            $attempts = $prefetchedData['quiz_attempts']
                ->whereIn('quiz_id', $quizzes->pluck('id'));
        } else {
            $attempts = \DB::table('quiz_attempts')
                ->whereIn('quiz_id', $quizzes->pluck('id'))
                ->where('user_id', $userId)
                ->get();
        }
            
        $quizzesPassed = 0;
        foreach ($quizzes as $quiz) {
            $quizAttempts = $attempts->where('quiz_id', $quiz->id);
            $hasPassed = $quizAttempts->contains('status', 'passed');
            if ($hasPassed) {
                $quizzesPassed++;
            } else {
                $missingRequirements[] = "Kuis: \"{$quiz->title}\" belum dikerjakan atau belum lulus (Passing Grade: " . ($quiz->passing_grade ?? 0) . ").";
            }
        }
        $quizzesPercent = $quizzesTotal > 0 ? round(($quizzesPassed / $quizzesTotal) * 100) : 100;

        // 4. Attendance progress
        $attendances = $this->attendances;
        $attendanceTotal = $attendances->count();
        
        if ($prefetchedData && isset($prefetchedData['attendance_records'])) {
            // Filter pre-fetched attendance records by attendances of this class
            $records = $prefetchedData['attendance_records']
                ->whereIn('attendance_id', $attendances->pluck('id'))
                ->pluck('attendance_id')
                ->toArray();
        } else {
            $records = \DB::table('attendance_records')
                ->whereIn('attendance_id', $attendances->pluck('id'))
                ->where('user_id', $userId)
                ->pluck('attendance_id')
                ->toArray();
        }
            
        $attendancePresent = count($records);
        $attendancePercent = $attendanceTotal > 0 ? round(($attendancePresent / $attendanceTotal) * 100) : 100;
        
        $minAttendanceRate = 80;
        if ($attendanceTotal > 0 && ($attendancePercent < $minAttendanceRate)) {
            $missingRequirements[] = "Presensi Kehadiran: Baru {$attendancePercent}% (Minimal Kehadiran {$minAttendanceRate}%).";
        }

        $isEligible = empty($missingRequirements);

        return [
            'materials_total' => $materialsTotal,
            'materials_read' => $materialsRead,
            'materials_percent' => $materialsPercent,
            'read_material_ids' => $readMaterialIds,
            'assignments_total' => $assignmentsTotal,
            'assignments_submitted' => $assignmentsSubmitted,
            'assignments_percent' => $assignmentsPercent,
            'quizzes_total' => $quizzesTotal,
            'quizzes_passed' => $quizzesPassed,
            'quizzes_percent' => $quizzesPercent,
            'attendance_total' => $attendanceTotal,
            'attendance_present' => $attendancePresent,
            'attendance_percent' => $attendancePercent,
            'is_eligible' => $isEligible,
            'rejection_count' => $rejectionCount,
            'missing_requirements' => $missingRequirements
        ];
    }
}
