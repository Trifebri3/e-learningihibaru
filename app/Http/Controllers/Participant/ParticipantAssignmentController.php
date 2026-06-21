<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Assignment, AssignmentSubmission};
use Illuminate\Support\Facades\{Auth, Session, Storage};

class ParticipantAssignmentController extends Controller
{
    private function verifyAccessForClass($classId)
    {
        $courseClass = \App\Models\CourseClass::findOrFail($classId);

        $userId = session('user')['id'] ?? null;
        $deactivation = \App\Models\UserProgramStatus::where('user_id', $userId)
                            ->where('program_id', $courseClass->program_id)
                            ->where('status', 'deactivated')
                            ->first();

        if ($deactivation && $courseClass->execution_date->startOfDay()->greaterThanOrEqualTo($deactivation->deactivated_at->startOfDay())) {
            abort(403, 'Akses Ditutup: Anda telah dinonaktifkan dari kelas selanjutnya pada program ini.');
        }
    }

    private function verifyAccess($assignmentId)
    {
        $assignment = Assignment::findOrFail($assignmentId);
        $this->verifyAccessForClass($assignment->course_class_id);
    }

    public function index($classId)
    {
        $this->verifyAccessForClass($classId);

        $assignments = Assignment::where('course_class_id', $classId)
            ->with(['submissions' => fn($q) => $q->where('user_id', session('user')['id'] ?? null)])
            ->orderBy('due_date', 'asc')
            ->get();

        return view('participant.assignments.index', compact('assignments', 'classId'));
    }

    public function show($assignmentId)
    {
        $this->verifyAccess($assignmentId);

        $assignment = Assignment::findOrFail($assignmentId);
        $submission = AssignmentSubmission::where('assignment_id', $assignmentId)
            ->where('user_id', session('user')['id'] ?? null)
            ->first();

        return view('participant.assignments.show', compact('assignment', 'submission'));
    }

    public function store(Request $request, $assignmentId)
    {
        $this->verifyAccess($assignmentId);

        $assignment = Assignment::findOrFail($assignmentId);

        $submission = AssignmentSubmission::where('assignment_id', $assignmentId)
            ->where('user_id', session('user')['id'] ?? null)
            ->first();

        // Jika sudah dinilai, tidak boleh dikumpulkan lagi
        if ($submission && $submission->status === 'graded') {
            return back()->with('error', 'Tugas ini sudah dinilai dan tidak dapat diubah lagi.');
        }

        // Validasi deadline: Jika belum mengumpulkan ATAU statusnya bukan rejected, cek deadline
        if ((!$submission || $submission->status !== 'rejected') && now()->greaterThan($assignment->due_date)) {
            return back()->with('error', 'Waktu pengumpulan sudah berakhir.');
        }

        $submittedData = [];
        $existingData = $submission ? $submission->submitted_data : [];

        // Proses input berdasarkan schema tugas
        foreach (($assignment->submission_schema ?? []) as $req) {
            $reqId = $req['id'];
            if ($req['type'] === 'file') {
                if ($request->hasFile($reqId)) {
                    $submittedData[$reqId] = [
                        'type' => 'file',
                        'file_path' => $request->file($reqId)->store('submissions', 'public'),
                        'label' => $req['label']
                    ];
                } elseif (isset($existingData[$reqId]['file_path'])) {
                    // Pertahankan file lama jika tidak mengunggah file baru saat resubmit
                    $submittedData[$reqId] = $existingData[$reqId];
                } else {
                    $submittedData[$reqId] = [
                        'type' => 'file',
                        'file_path' => null,
                        'label' => $req['label']
                    ];
                }
            } else {
                $value = $request->input($reqId);
                $submittedData[$reqId] = [
                    'type' => $req['type'],
                    'value' => $value,
                    'url' => $value,
                    'text' => $value,
                    'label' => $req['label']
                ];
            }
        }

        $submissionObj = AssignmentSubmission::updateOrCreate(
            ['assignment_id' => $assignmentId, 'user_id' => session('user')['id'] ?? null],
            [
                'submitted_data' => $submittedData,
                'submitted_at'   => now(),
                'status'         => 'submitted',
                'score'          => null, // Reset nilai saat disubmit ulang
            ]
        );

        $userId = session('user')['id'] ?? null;
        if ($userId && $assignment && $assignment->courseClass) {
            \App\Models\ActivityLog::log(
                $userId,
                $assignment->courseClass->program_id,
                'Mengumpulkan Tugas',
                "Mengumpulkan tugas \"{$assignment->title}\" pada kelas \"{$assignment->courseClass->title}\" (Status: Menunggu Penilaian)."
            );
        }

        return back()->with('success', 'Tugas berhasil dikumpulkan!');
    }
}
