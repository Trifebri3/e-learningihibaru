<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('program_id')->nullable()->index();
            $table->unsignedBigInteger('course_class_id')->nullable()->index();
            $table->unsignedBigInteger('module_id')->nullable()->index();
            $table->string('event_type', 60)->index();
            $table->string('session_id', 80)->nullable()->index();
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('question_analytics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quiz_id')->index();
            $table->unsignedInteger('question_index');
            $table->string('question_text', 500)->nullable();
            $table->decimal('difficulty_index', 5, 4)->default(0);
            $table->decimal('discrimination_index', 5, 4)->default(0);
            $table->decimal('omission_rate', 5, 4)->default(0);
            $table->unsignedInteger('attempts_count')->default(0);
            $table->string('evaluation_label', 30)->default('Baik');
            $table->json('distractor_stats')->nullable();
            $table->timestamp('computed_at')->nullable();
            $table->timestamps();
            $table->unique(['quiz_id', 'question_index']);
        });

        Schema::create('participant_insights', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('program_id')->index();
            $table->decimal('attendance_rate', 5, 2)->default(0);
            $table->decimal('avg_score', 6, 2)->default(0);
            $table->decimal('assignment_completion_rate', 5, 2)->default(0);
            $table->decimal('module_progress_rate', 5, 2)->default(0);
            $table->decimal('engagement_score', 6, 2)->default(0);
            $table->string('support_priority', 30)->default('normal')->index();
            $table->json('explainable_factors')->nullable();
            $table->text('ai_recommendation')->nullable();
            $table->timestamp('computed_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'program_id']);
        });

        Schema::create('ai_interactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('program_id')->nullable()->index();
            $table->string('role_context', 30)->default('participant');
            $table->text('question');
            $table->text('answer');
            $table->json('referenced_materials')->nullable();
            $table->string('engine_mode', 50)->default('local_rag');
            $table->unsignedInteger('latency_ms')->default(0);
            $table->timestamps();
        });

        Schema::create('interventions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('participant_user_id')->index();
            $table->unsignedBigInteger('program_id')->nullable()->index();
            $table->unsignedBigInteger('facilitator_user_id')->nullable()->index();
            $table->string('trigger_source', 30)->default('ai_alert');
            $table->text('finding_summary');
            $table->string('action_type', 40)->default('consult');
            $table->text('action_notes')->nullable();
            $table->string('status', 30)->default('open')->index();
            $table->text('outcome_notes')->nullable();
            $table->boolean('outcome_improved')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interventions');
        Schema::dropIfExists('ai_interactions');
        Schema::dropIfExists('participant_insights');
        Schema::dropIfExists('question_analytics');
        Schema::dropIfExists('learning_events');
    }
};
