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
    Schema::create('attendances', function (Blueprint $table) {
        $table->id();
        $table->foreignId('course_class_id')->constrained('course_classes')->cascadeOnDelete();
        $table->string('title'); // Contoh: "Presensi Masuk" atau "Presensi Kepulangan"

        // Tipe Presensi
        $table->enum('type', ['click', 'token', 'form'])->default('click');
        $table->string('token_code')->nullable(); // Jika pakai token
        $table->json('form_schema')->nullable(); // Jika pakai form (JSON)

        // Pengaturan Waktu Buka-Tutup
        $table->dateTime('open_time'); // Jam berapa dibuka
        $table->integer('duration_minutes'); // Berapa lama dibukanya (otomatis tutup setelah ini)

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
