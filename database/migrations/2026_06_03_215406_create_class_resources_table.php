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
    Schema::create('class_resources', function (Blueprint $table) {
        $table->id();
        $table->foreignId('course_class_id')->constrained('course_classes')->cascadeOnDelete();
        $table->string('title'); // Contoh: "Buku Digital", "Bahan Kelas", "Aset Desain"
        $table->text('description')->nullable(); // Deskripsi singkat opsional

        // JSON Schema untuk menyimpan kumpulan file dan link di dalam grup ini
        $table->json('items');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_resources');
    }
};
