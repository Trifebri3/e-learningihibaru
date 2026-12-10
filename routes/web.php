<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\CheckApiToken;
use App\Http\Middleware\CheckMasterToken;

// Route Public
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/sso/callback', [AuthController::class, 'ssoCallback'])->name('sso.callback');
Route::get('/sso/auth', [AuthController::class, 'ssoCallback']);
Route::post('/sync-session', [AuthController::class, 'syncSession'])->middleware([CheckApiToken::class])->name('session.sync');
Route::post('/mode/switch-participant', [AuthController::class, 'switchToParticipant'])->name('mode.switch.participant');
Route::post('/mode/switch-admin', [AuthController::class, 'switchToAdmin'])->name('mode.switch.admin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/speakers', [App\Http\Controllers\PublicSpeakerController::class, 'index'])->name('public.speakers.index');

// Route Dashboard (Menggunakan Controller)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');





use App\Http\Controllers\AdminAuthController;

/*
|--------------------------------------------------------------------------
| PORTAL ADMIN (Terhubung ke DB Lokal LMS)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    // Akses Public Admin
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'processLogin'])->name('login.process');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

use App\Http\Controllers\SuperAdmin\SupAdminController;

// Route Khusus SUPER ADMIN
Route::middleware([RoleMiddleware::class . ':super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {

    // 1. Dashboard Utama
    Route::get('/dashboard', [SupAdminController::class, 'index'])->name('dashboard');

    // 2. Manajemen Admin Program (Delegasi Admin)
    Route::get('/admins', [SupAdminController::class, 'manageAdmins'])->name('admins.index');
    Route::post('/admins/delegation', [SupAdminController::class, 'storeDelegation'])->name('admins.delegate');
    Route::delete('/admins/delegation/{id}', [SupAdminController::class, 'destroyDelegation'])->name('admins.undelegate');
    Route::post('/admins/promote', [SupAdminController::class, 'promoteUser'])->name('admins.promote');
    Route::post('/admins/create', [SupAdminController::class, 'createAdmin'])->name('admins.create');
    Route::post('/admins/demote/{id}', [SupAdminController::class, 'demoteAdmin'])->name('admins.demote');

    // 3. Manajemen Pengaduan (Super Admin)
    Route::get('/complaints/export/pdf', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'exportPdf'])->name('complaints.export_pdf');
    Route::get('/complaints/export/csv', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'exportCsv'])->name('complaints.export_csv');
    Route::get('/complaints', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::post('/complaints', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'store'])->name('complaints.store');
    Route::get('/complaints/{id}', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::match(['put', 'patch'], '/complaints/{id}', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'update'])->name('complaints.update');
    Route::delete('/complaints/{id}', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'destroy'])->name('complaints.destroy');
    Route::post('/complaints/{id}/response', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'storeResponse'])->name('complaints.response');

});

// ... (kode rute di bawahnya biarkan utuh)
use App\Http\Controllers\User\UserProgramController;
Route::middleware([CheckApiToken::class])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rute masuk ke dashboard spesifik program menggunakan UserProgramController
    Route::get('/program/{id}/dashboard', [UserProgramController::class, 'showDashboard'])->name('program.dashboard');
});




use App\Http\Controllers\AdminProgram\CourseClassController;
use App\Http\Controllers\AdminProgram\ClassMaterialController; // Import ini di atas
use App\Http\Controllers\AdminProgram\AttendanceController; // Pastikan ini di-import
use App\Http\Controllers\AdminProgram\AssignmentController;
use App\Http\Controllers\AdminProgram\QuizController;
use App\Http\Controllers\AdminProgram\ClassResourceController;
use App\Http\Controllers\AdminProgram\ProgramResourceController;

// ROUTE KHUSUS ADMIN PROGRAM
Route::middleware([RoleMiddleware::class . ':admin_program'])->prefix('adminprogram')->name('adminprogram.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminProgram\ProgramMonitoringController::class, 'dashboard'])->name('dashboard');

    // CRUD Manajemen Kelas (index, create, store, edit, update, delete)
    Route::resource('classes', CourseClassController::class);
    Route::resource('speakers', App\Http\Controllers\AdminProgram\SpeakerController::class);
    Route::resource('committees', App\Http\Controllers\AdminProgram\ProgramCommitteeController::class);
    Route::get('classes/{class}/progress', [CourseClassController::class, 'progress'])->name('classes.progress');
    Route::resource('classes.materials', ClassMaterialController::class);
// Rute untuk Manajemen Presensi
Route::resource('classes.attendances', AttendanceController::class);
// Rute Khusus untuk Download PDF
Route::get('classes/{class}/attendances/export/pdf', [AttendanceController::class, 'recapPdf'])->name('classes.attendances.pdf');

// Rute Khusus untuk Download PDF & Excel
Route::get('classes/{class}/attendances/export/pdf', [AttendanceController::class, 'recapPdf'])->name('classes.attendances.pdf');
Route::get('classes/{class}/attendances/export/excel', [AttendanceController::class, 'recapExcel'])->name('classes.attendances.excel'); // BARU!

// Rute Baru: Export Detail Per Sesi Presensi (Lengkap dengan Jawaban Formulir)
Route::get('classes/{class}/attendances/{attendance}/export/session-pdf', [AttendanceController::class, 'exportSessionPdf'])->name('classes.attendances.export_pdf');
Route::get('classes/{class}/attendances/{attendance}/export/session-excel', [AttendanceController::class, 'exportSessionExcel'])->name('classes.attendances.export_excel');


// CRUD Manajemen Tugas
Route::resource('classes.assignments', AssignmentController::class);

// Fitur Penilaian (Grading)
Route::get('classes/{class}/assignments/{assignment}/grading', [AssignmentController::class, 'grading'])->name('classes.assignments.grading');
Route::post('classes/{class}/assignments/{assignment}/grading/{submission}', [AssignmentController::class, 'storeScore'])->name('classes.assignments.store_score');

// Fitur Export Tugas
Route::get('classes/{class}/assignments/{assignment}/export/pdf', [AssignmentController::class, 'exportPdf'])->name('classes.assignments.export_pdf');
Route::get('classes/{class}/assignments/{assignment}/export/excel', [AssignmentController::class, 'exportExcel'])->name('classes.assignments.export_excel');



// CRUD Kuis/Ujian
Route::resource('classes.quizzes', QuizController::class);

// Penilaian Kuis (Grading Esai)
Route::get('classes/{class}/quizzes/{quiz}/grading', [QuizController::class, 'grading'])->name('classes.quizzes.grading');
Route::post('classes/{class}/quizzes/{quiz}/grading/{attempt}', [QuizController::class, 'storeManualGrade'])->name('classes.quizzes.store_score');

// Export Nilai Kuis
Route::get('classes/{class}/quizzes/{quiz}/export/pdf', [QuizController::class, 'exportPdf'])->name('classes.quizzes.export_pdf');
Route::get('classes/{class}/quizzes/{quiz}/export/excel', [QuizController::class, 'exportExcel'])->name('classes.quizzes.export_excel');

Route::resource('classes.resources', ClassResourceController::class);
Route::resource('programs.resources', ProgramResourceController::class);

    // Rute Pengaduan Admin Program
    Route::get('/complaints/export/pdf', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'exportPdf'])->name('complaints.export_pdf');
    Route::get('/complaints/export/csv', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'exportCsv'])->name('complaints.export_csv');
    Route::get('/complaints', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'index'])->name('complaints.index');
    Route::post('/complaints', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'store'])->name('complaints.store');
    Route::get('/complaints/{id}', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'show'])->name('complaints.show');
    Route::match(['put', 'patch'], '/complaints/{id}', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'update'])->name('complaints.update');
    Route::delete('/complaints/{id}', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'destroy'])->name('complaints.destroy');
    Route::post('/complaints/{id}/response', [App\Http\Controllers\AdminProgram\AdminComplaintController::class, 'storeResponse'])->name('complaints.response');

    // Rute Monitoring Program & E-Raport Admin
    Route::get('programs/{program}/monitoring', [App\Http\Controllers\AdminProgram\ProgramMonitoringController::class, 'index'])->name('programs.monitoring');
    Route::post('programs/{program}/users/{user}/toggle-status', [App\Http\Controllers\AdminProgram\ProgramMonitoringController::class, 'toggleStatus'])->name('programs.toggle_status');
    Route::get('programs/{program}/users/{user}/report', [App\Http\Controllers\AdminProgram\ProgramMonitoringController::class, 'userReport'])->name('programs.user_report');
    Route::get('programs/{program}/users/{user}/report/pdf', [App\Http\Controllers\AdminProgram\ProgramMonitoringController::class, 'userReportPdf'])->name('programs.user_report_pdf');

    // Rute Kelola User Admin Program
    Route::get('/users', [App\Http\Controllers\AdminProgram\AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [App\Http\Controllers\AdminProgram\AdminUserController::class, 'show'])->name('users.show');

    // Rute Kelola Evaluasi Admin Program
    Route::resource('evaluations', App\Http\Controllers\AdminProgram\EvaluationController::class);
    Route::get('evaluations/{evaluation}/questions', [App\Http\Controllers\AdminProgram\EvaluationController::class, 'questions'])->name('evaluations.questions');
    Route::post('evaluations/{evaluation}/questions', [App\Http\Controllers\AdminProgram\EvaluationController::class, 'storeQuestion'])->name('evaluations.questions.store');
    Route::delete('evaluations/{evaluation}/questions/{question}', [App\Http\Controllers\AdminProgram\EvaluationController::class, 'destroyQuestion'])->name('evaluations.questions.destroy');
    Route::get('evaluations/{evaluation}/responses', [App\Http\Controllers\AdminProgram\EvaluationController::class, 'responses'])->name('evaluations.responses');
    Route::get('evaluations/{evaluation}/export/pdf', [App\Http\Controllers\AdminProgram\EvaluationController::class, 'exportResponsesPdf'])->name('evaluations.export_pdf');
    Route::get('evaluations/{evaluation}/export/excel', [App\Http\Controllers\AdminProgram\EvaluationController::class, 'exportResponsesExcel'])->name('evaluations.export_excel');

    // Smart LMS Intelligence, Assessment Item Analysis, Intervention & AI Buddy
    Route::get('/intelligence', [App\Http\Controllers\AdminProgram\SmartLmsIntelligenceController::class, 'index'])->name('intelligence.index');
    Route::post('/intelligence/recompute', [App\Http\Controllers\AdminProgram\SmartLmsIntelligenceController::class, 'recompute'])->name('intelligence.recompute');
    Route::post('/intelligence/interventions', [App\Http\Controllers\AdminProgram\SmartLmsIntelligenceController::class, 'storeIntervention'])->name('intelligence.interventions.store');
    Route::patch('/intelligence/interventions/{intervention}', [App\Http\Controllers\AdminProgram\SmartLmsIntelligenceController::class, 'resolveIntervention'])->name('intelligence.interventions.resolve');
    Route::post('/intelligence/ai-buddy/ask', [App\Http\Controllers\AdminProgram\SmartLmsIntelligenceController::class, 'askFacilitatorBuddy'])->name('intelligence.ai-buddy.ask');
});




use App\Http\Controllers\Participant\ClassroomController;
use App\Http\Controllers\Participant\ParticipantAssignmentController;
use App\Http\Controllers\Participant\ParticipantAttendanceController;


// Rute untuk Peserta (Pastikan sudah login)
// Hapus middleware ['auth'] agar request tidak dicek ke auth lokal Laravel
Route::prefix('participant')
    ->name('participant.')
    ->middleware([CheckApiToken::class]) // <--- Pemasangan middleware di sini
    ->group(function () {

        Route::get('/classes', [ClassroomController::class, 'index'])->name('classes.index');
        Route::get('/classes/{class}', [ClassroomController::class, 'show'])->name('classes.show');


            // Daftar semua tugas dalam kelas
// Gunakan ini agar rute lebih mudah dibaca
Route::get('/assignments/{assignmentId}', [ParticipantAssignmentController::class, 'show'])->name('assignments.show');
Route::post('/assignments/{assignmentId}/submit', [ParticipantAssignmentController::class, 'store'])->name('assignments.submit');


Route::get('/classes/{classId}/attendances', [ParticipantAttendanceController::class, 'index'])->name('attendances.index');
Route::post('/attendances/{attendanceId}/submit', [ParticipantAttendanceController::class, 'store'])->name('attendances.submit');

// Route untuk menampilkan halaman form (sebelum klik tombol submit)
Route::get('/attendances/{attendanceId}/form', [App\Http\Controllers\Participant\ParticipantAttendanceController::class, 'showForm'])->name('attendances.showForm');

// Route untuk submit (yang sudah ada)
Route::post('/attendances/{attendanceId}/submit', [App\Http\Controllers\Participant\ParticipantAttendanceController::class, 'store'])->name('attendances.submit');

        // Rute untuk melihat materi kelas
        Route::get('/materials/{materialId}', [ClassroomController::class, 'showMaterial'])->name('materials.show');
        Route::post('/materials/{materialId}/complete', [ClassroomController::class, 'completeMaterial'])->name('materials.complete');

        // Rute untuk Kuis/Ujian
        Route::get('/quizzes/{quizId}', [App\Http\Controllers\Participant\ParticipantQuizController::class, 'show'])->name('quizzes.show');
        Route::post('/quizzes/{quizId}/attempt', [App\Http\Controllers\Participant\ParticipantQuizController::class, 'startAttempt'])->name('quizzes.startAttempt');
        Route::get('/quizzes/{quizId}/attempt/{attemptId}', [App\Http\Controllers\Participant\ParticipantQuizController::class, 'attempt'])->name('quizzes.attempt');
        Route::post('/quizzes/{quizId}/attempt/{attemptId}/submit', [App\Http\Controllers\Participant\ParticipantQuizController::class, 'submitAttempt'])->name('quizzes.submitAttempt');

        // Rute Pengaduan Peserta
        Route::get('/complaints', [App\Http\Controllers\Participant\ParticipantComplaintController::class, 'index'])->name('complaints.index');
        Route::post('/complaints', [App\Http\Controllers\Participant\ParticipantComplaintController::class, 'store'])->name('complaints.store');

        // Rute E-Raport Peserta
        Route::get('/programs/{programId}/report', [App\Http\Controllers\User\UserProgramController::class, 'report'])->name('programs.report');
        Route::get('/programs/{programId}/report/pdf', [App\Http\Controllers\User\UserProgramController::class, 'reportPdf'])->name('programs.report_pdf');

        // Rute Pengisian Evaluasi Peserta
        Route::post('/evaluations/{evaluationId}/submit', [App\Http\Controllers\Participant\ParticipantEvaluationController::class, 'submit'])->name('evaluations.submit');

        // AI Learning Buddy & Learning Event Telemetry & CARE Helpdesk Integration
        Route::post('/ai-buddy/ask', [App\Http\Controllers\Participant\ParticipantAiBuddyController::class, 'ask'])->name('ai-buddy.ask');
        Route::post('/learning-events/track', [App\Http\Controllers\Participant\ParticipantAiBuddyController::class, 'trackEvent'])->name('learning-events.track');
        Route::post('/care/submit', [App\Http\Controllers\Participant\ParticipantAiBuddyController::class, 'submitCareTicket'])->name('care.submit');
});

// Auto-refresh Session & CSRF Token (background keep-alive)
Route::get('/session/keep-alive', function (\Illuminate\Http\Request $request) {
    $authenticated = session()->has('api_token') || session()->has('user');
    if ($authenticated) {
        $request->session()->put('last_keepalive_at', now()->timestamp);
    }

    return response()->json([
        'authenticated' => $authenticated,
        'csrf_token' => csrf_token(),
        'server_time' => now()->toIso8601String(),
    ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
})->name('session.keep_alive');

// Fallback 404 terstruktur agar tidak menampilkan halaman 404 polos
Route::fallback(function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Log::warning('Route 404 Not Found', [
        'url' => $request->fullUrl(),
        'method' => $request->method(),
        'ip' => $request->ip(),
        'user_agent' => $request->userAgent(),
    ]);

    if ($request->expectsJson() || $request->is('api/*')) {
        return response()->json([
            'status' => 'error',
            'code' => 404,
            'message' => 'Halaman atau endpoint yang Anda tuju tidak ditemukan.',
        ], 404);
    }

    return response()->view('errors.404', [], 404);
});
