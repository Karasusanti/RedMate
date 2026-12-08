<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ms_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('ms_materials')->cascadeOnDelete();
            $table->string('material_code', 50)->nullable()->unique();
            $table->string('title', 200);
            $table->longText('content')->nullable();
            $table->integer('sort_order')->default(1);
            $table->foreignId('created_by')->nullable()->constrained('ms_users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tb_material_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('ms_materials')->cascadeOnDelete();
            $table->enum('file_type', ['pdf', 'image', 'video', 'document', 'link']);
            $table->string('file_path', 255);
            $table->string('description', 255)->nullable();
        });

        Schema::create('tb_reading_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('ms_users')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('ms_materials')->cascadeOnDelete();
            $table->enum('status', ['not_started', 'in_progress', 'completed'])->default('not_started');
            $table->timestamp('completed_at')->nullable();

            $table->unique(['user_id', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_reading_progress');
        Schema::dropIfExists('tb_material_attachments');
        Schema::dropIfExists('ms_materials');
    }
};
