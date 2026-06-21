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
    Schema::create('admin_program_access', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        $table->unsignedBigInteger('program_id'); // Menyimpan ID Program dari Project A
        $table->timestamps();

        // Mencegah Super Admin memasukkan program_id yang sama dua kali untuk user yang sama
        $table->unique(['user_id', 'program_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_program_accesses');
    }
};
