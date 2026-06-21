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
        Schema::create('user_program_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // ID user dari Master System (SSO)
            $table->unsignedBigInteger('program_id'); // ID program dari Master System
            $table->string('status')->default('active'); // active, deactivated
            $table->dateTime('deactivated_at')->nullable();
            $table->string('reason')->nullable();
            $table->timestamps();

            // Batasi 1 status per user per program
            $table->unique(['user_id', 'program_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_program_statuses');
    }
};
