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
    Schema::create('assignment_submissions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

        // JSON: Data jawaban/file yang dikumpulkan
        $table->json('submitted_data');

        $table->dateTime('submitted_at'); // Untuk mengecek apakah dia telat

        // Sistem Penilaian
        $table->integer('score')->nullable(); // Nilai (0-100)
        $table->text('feedback')->nullable(); // Komentar/Catatan dari Admin

        $table->timestamps();

        // Mencegah peserta membuat 2 entri submission terpisah (jika revisi, update saja entri ini)
        $table->unique(['assignment_id', 'user_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignment_submissions');
    }
};
