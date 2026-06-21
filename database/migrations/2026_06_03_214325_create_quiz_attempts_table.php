<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('quiz_attempts', function (Blueprint $table) {
        $table->id();
        $table->foreignId('quiz_id')->constrained('quizzes')->cascadeOnDelete();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

        $table->integer('attempt_number'); // Percobaan ke-1, ke-2, dst

        // JSON: Menyimpan jawaban peserta & nilai per soal
        $table->json('answers_data')->nullable();

        // Waktu untuk sistem Timer
        $table->dateTime('started_at');
        $table->dateTime('finished_at')->nullable(); // Diisi saat submit

        // Sistem Penilaian Akhir
        $table->decimal('total_score', 5, 2)->nullable(); // Nilai total (0 - 100)

        // Status: 'in_progress', 'needs_grading' (kalo ada esai), 'passed', 'failed'
        $table->string('status')->default('in_progress');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};
