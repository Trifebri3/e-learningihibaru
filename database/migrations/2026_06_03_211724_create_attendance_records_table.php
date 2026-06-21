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
    Schema::create('attendance_records', function (Blueprint $table) {
        $table->id();
        $table->foreignId('attendance_id')->constrained('attendances')->cascadeOnDelete();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // Relasi ke ID Peserta

        $table->json('form_responses')->nullable(); // Jawaban jika tipe presensinya 'form'
        $table->dateTime('submitted_at'); // Waktu peserta klik absen

        $table->timestamps();

        // Mencegah peserta absen 2 kali di sesi yang sama
        $table->unique(['attendance_id', 'user_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
