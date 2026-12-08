<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ms_competencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('ms_materials')->cascadeOnDelete();
            $table->string('competency_name', 150);
            $table->integer('standard_score')->default(75);
        });

        Schema::create('tb_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('ms_users')->cascadeOnDelete();
            $table->foreignId('competency_id')->constrained('ms_competencies')->cascadeOnDelete();
            $table->integer('score');
            $table->string('grade_predicate', 20)->nullable();
            $table->text('feedback')->nullable();
            $table->foreignId('assessed_by')->nullable()->constrained('ms_users')->nullOnDelete();
            $table->date('date');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_assessments');
        Schema::dropIfExists('ms_competencies');
    }
};
