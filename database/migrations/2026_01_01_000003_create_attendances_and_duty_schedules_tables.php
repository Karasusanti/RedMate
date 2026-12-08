<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('activity_type', 100);
            $table->integer('activity_points')->default(0);
            $table->string('session_name', 150);
            $table->date('date');
            $table->string('location', 150)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('ms_users')->nullOnDelete();
            $table->softDeletes();
        });

        Schema::create('tb_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('tb_attendance_sessions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('ms_users')->cascadeOnDelete();
            $table->enum('status', ['present', 'excused', 'sick', 'absent'])->default('present');
            $table->text('notes')->nullable();
            $table->timestamp('recorded_at')->nullable();

            $table->unique(['session_id', 'user_id']);
        });

        Schema::create('tb_duty_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('ms_users')->cascadeOnDelete();
            $table->enum('duty_type', ['ceremony', 'infirmary']);
            $table->date('duty_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('post_assignment', 100)->nullable();
            $table->enum('status', ['scheduled', 'present', 'excused', 'substituted'])->default('scheduled');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('ms_users')->nullOnDelete();

            $table->unique(['user_id', 'duty_type', 'duty_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_duty_schedules');
        Schema::dropIfExists('tb_attendances');
        Schema::dropIfExists('tb_attendance_sessions');
    }
};
