<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Attendance, AttendanceRecord};
use Illuminate\Support\Facades\Auth;

class ParticipantAttendanceController extends Controller
{
    private function verifyAccess($id, $isAttendance = false)
    {
        $classId = $id;
        if ($isAttendance) {
            $attendance = Attendance::findOrFail($id);
            $classId = $attendance->course_class_id;
        }

        $courseClass = \App\Models\CourseClass::findOrFail($classId);

        // Validasi deaktif program
        $userId = session('user')['id'] ?? null;
        $deactivation = \App\Models\UserProgramStatus::where('user_id', $userId)
                            ->where('program_id', $courseClass->program_id)
                            ->where('status', 'deactivated')
                            ->first();

        if ($deactivation && $courseClass->execution_date->startOfDay()->greaterThanOrEqualTo($deactivation->deactivated_at->startOfDay())) {
            abort(403, 'Akses Ditutup: Anda telah dinonaktifkan dari kelas selanjutnya pada program ini.');
        }
    }

    // 1. Menampilkan daftar sesi presensi untuk peserta
    public function index(Request $request, $classId)
    {
        $this->verifyAccess($classId);

        $query = Attendance::where('course_class_id', $classId)
            ->with(['records' => fn($q) => $q->where('user_id', session('user')['id'] ?? null)]);

        // Search filter
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Status filter (open/closed)
        if ($request->filled('status')) {
            $now = now();
            if ($request->status === 'open') {
                $query->where('open_time', '<=', $now)
                      ->whereRaw('DATE_ADD(open_time, INTERVAL duration_minutes MINUTE) >= ?', [$now]);
            } elseif ($request->status === 'closed') {
                $query->where(function($q) use ($now) {
                    $q->where('open_time', '>', $now)
                      ->orWhereRaw('DATE_ADD(open_time, INTERVAL duration_minutes MINUTE) < ?', [$now]);
                });
            }
        }

        $attendances = $query->orderBy('open_time', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('participant.attendances.index', compact('attendances', 'classId'));
    }

    // 2. Proses Absen (Klik, Token, atau Form)
    public function store(Request $request, $attendanceId)
    {
        $this->verifyAccess($attendanceId, true);

        $attendance = Attendance::findOrFail($attendanceId);

        // Validasi Waktu
        $now = now();
        $openTime = $attendance->open_time;
        $closeTime = $attendance->close_time;

        if ($now->lessThan($openTime)) return back()->with('error', 'Presensi belum dibuka.');
        if ($now->greaterThan($closeTime)) return back()->with('error', 'Waktu presensi sudah berakhir.');

        // Validasi Jenis Presensi
        if ($attendance->type === 'token') {
            $submittedToken = trim(strtoupper($request->token));
            $expectedToken = strtoupper($attendance->token_code);
            if ($submittedToken !== $expectedToken) {
                return back()->with('error', 'Kode token salah! Silakan periksa kembali kode token Anda.')->withInput();
            }
        }

        // Validasi Form responses jika ada schema
        if (is_array($attendance->form_schema) && count($attendance->form_schema) > 0) {
            $rules = [];
            foreach ($attendance->form_schema as $index => $field) {
                $rules["form_responses.{$index}"] = 'required|string';
            }
            $request->validate($rules, [
                'form_responses.*.required' => 'Semua kolom pertanyaan formulir wajib diisi.'
            ]);
        }

        // Simpan Record
        AttendanceRecord::updateOrCreate(
            ['attendance_id' => $attendanceId, 'user_id' => session('user')['id'] ?? null],
            [
                'form_responses' => in_array($attendance->type, ['form', 'token']) ? $request->form_responses : null,
                'submitted_at' => now(),
            ]
        );

        $userId = session('user')['id'] ?? null;
        if ($userId && $attendance && $attendance->courseClass) {
            \App\Models\ActivityLog::log(
                $userId,
                $attendance->courseClass->program_id,
                'Mengisi Presensi',
                "Melakukan absensi \"{$attendance->title}\" pada kelas \"{$attendance->courseClass->title}\"."
            );
        }

        return redirect()->route('participant.classes.show', $attendance->course_class_id)
                         ->with('success', 'Presensi berhasil disimpan!');
    }
    // Tambahkan ini di ParticipantAttendanceController
    public function showForm($attendanceId)
    {
        $this->verifyAccess($attendanceId, true);

        $attendance = Attendance::findOrFail($attendanceId);

        // Pastikan presensi sedang berlangsung
        $now = now();
        $openTime = $attendance->open_time;
        $closeTime = $attendance->close_time;

        if ($now->lessThan($openTime) || $now->greaterThan($closeTime)) {
            return back()->with('error', 'Sesi presensi tidak aktif.');
        }

        return view('participant.attendances.form', compact('attendance'));
    }


}
