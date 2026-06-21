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
    Schema::create('quizzes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('course_class_id')->constrained('course_classes')->cascadeOnDelete();
        $table->string('title'); // Bebas: "Pre-test", "Ujian Akhir", dll
        $table->text('description')->nullable(); // Instruksi ujian

        // Pengaturan Waktu & Akses
        $table->dateTime('start_time'); // Kapan kuis mulai bisa diakses
        $table->dateTime('end_time'); // Kapan kuis ditutup (Deadline)
        $table->integer('duration_minutes'); // Waktu pengerjaan (Timer mundur)

        // Pengaturan Kelulusan & Kesempatan
        $table->integer('passing_grade')->nullable(); // Misal: 70 (Kosongkan jika tidak ada syarat)
        $table->integer('max_attempts')->default(1); // 1, 2, 3... (0 untuk Tak Terbatas)

        // ENGINE SOAL JSON (Pilihan Ganda & Esai)
        $table->json('questions_schema');

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
