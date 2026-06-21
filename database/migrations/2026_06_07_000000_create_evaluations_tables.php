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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('target_type'); // 'class' or 'program'
            $table->unsignedBigInteger('target_id'); // program_id or course_class_id
            $table->boolean('is_mandatory')->default(true);
            $table->timestamps();
        });

        Schema::create('evaluation_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_id')->constrained('evaluations')->cascadeOnDelete();
            $table->text('question_text');
            $table->string('question_type'); // 'text', 'scale', 'single_choice', 'multiple_choice'
            $table->json('options')->nullable(); // configuration like scale min/max or choice array
            $table->boolean('is_required')->default(true);
            $table->integer('order_num')->default(0);
            $table->timestamps();
        });

        Schema::create('evaluation_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_id')->constrained('evaluations')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id'); // student ID (external master user)
            $table->timestamps();

            $table->unique(['evaluation_id', 'user_id']); // one response per user per evaluation
        });

        Schema::create('evaluation_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_response_id')->constrained('evaluation_responses')->cascadeOnDelete();
            $table->foreignId('evaluation_question_id')->constrained('evaluation_questions')->cascadeOnDelete();
            $table->text('answer_value')->nullable(); // stores text or JSON string for multiple answers
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_answers');
        Schema::dropIfExists('evaluation_responses');
        Schema::dropIfExists('evaluation_questions');
        Schema::dropIfExists('evaluations');
    }
};
