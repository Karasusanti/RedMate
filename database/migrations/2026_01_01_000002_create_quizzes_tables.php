<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ms_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('ms_materials')->cascadeOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->integer('duration_minutes')->default(30);
            $table->integer('passing_score')->default(75);
            $table->string('token_code', 20)->unique();
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->enum('session_status', ['scheduled', 'ongoing', 'completed'])->default('scheduled');
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('ms_users')->nullOnDelete();
        });

        Schema::create('ms_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('ms_quizzes')->cascadeOnDelete();
            $table->text('question_text');
            $table->string('question_image', 255)->nullable();
            $table->text('option_a');
            $table->text('option_b');
            $table->text('option_c');
            $table->text('option_d');
            $table->text('option_e')->nullable();
            $table->enum('correct_answer', ['A', 'B', 'C', 'D', 'E']);
            $table->integer('points')->default(1);
        });

        Schema::create('tb_quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('ms_quizzes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('ms_users')->cascadeOnDelete();
            $table->enum('status', ['in_progress', 'completed', 'timed_out'])->default('in_progress');
            $table->integer('answered_count')->default(0);
            $table->integer('total_score')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            $table->unique(['quiz_id', 'user_id']);
        });

        Schema::create('tb_quiz_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('tb_quiz_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('ms_questions')->cascadeOnDelete();
            $table->enum('selected_option', ['A', 'B', 'C', 'D', 'E'])->nullable();
            $table->boolean('is_correct')->default(false);
            $table->timestamp('answered_at')->nullable();

            $table->unique(['attempt_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_quiz_answers');
        Schema::dropIfExists('tb_quiz_attempts');
        Schema::dropIfExists('ms_questions');
        Schema::dropIfExists('ms_quizzes');
    }
};
