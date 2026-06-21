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
    Schema::create('course_classes', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('program_id'); // Relasi ke ID Program Master
        $table->string('title');
        $table->text('description')->nullable();
        $table->string('banner_path')->nullable();

        // Waktu Pelaksanaan
        $table->date('execution_date');
        $table->time('start_time');
        $table->time('end_time');

        // Lokasi & Link
        $table->enum('location_type', ['online', 'offline', 'hybrid'])->default('online');
        $table->string('location_details')->nullable(); // Misal: Nama Gedung / "Via Zoom"
        $table->string('zoom_link')->nullable(); // Opsional

        // JSON Konten Tambahan Bebas (Teks, Audio, Gambar ekstra, dll)
        $table->json('additional_content')->nullable();

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_classes');
    }
};
