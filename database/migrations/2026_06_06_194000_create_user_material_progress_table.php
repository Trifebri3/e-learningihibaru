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
        Schema::create('user_material_progress', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // ID user dari Master System (SSO)
            $table->foreignId('class_material_id')->constrained('class_materials')->cascadeOnDelete();
            $table->dateTime('completed_at');
            $table->timestamps();

            // Mencegah duplikasi tracking progress
            $table->unique(['user_id', 'class_material_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_material_progress');
    }
};
