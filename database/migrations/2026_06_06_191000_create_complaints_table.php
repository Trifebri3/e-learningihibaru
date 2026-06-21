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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // ID user dari Master System
            $table->string('user_name');
            $table->string('user_email');
            $table->string('type'); // IT, PROGRAM, LAINNYA
            
            // Kolom opsional jika tipe pengaduan PROGRAM
            $table->unsignedBigInteger('program_id')->nullable();
            $table->string('program_name')->nullable();
            
            $table->string('subject');
            $table->text('content');
            $table->string('status')->default('pending'); // pending, processed, resolved
            
            $table->text('admin_response')->nullable();
            $table->foreignId('responded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('responded_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
