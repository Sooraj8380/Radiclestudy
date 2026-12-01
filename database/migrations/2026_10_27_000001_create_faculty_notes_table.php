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
        Schema::create('faculty_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->onDelete('cascade');
            
            // Target specification: batch or 1-on-1 tuition
            $table->enum('target_type', ['batch', 'tuition'])->default('batch')->index();
            $table->foreignId('batch_id')->nullable()->constrained('batches')->onDelete('cascade');
            $table->foreignId('tuition_subject_id')->nullable()->constrained('tuition_subjects')->onDelete('cascade');
            $table->foreignId('student_detail_id')->nullable()->constrained('student_details')->onDelete('cascade');

            // Academic metadata (denormalized for rapid subject-wise filtering)
            $table->string('curriculum', 100)->nullable();
            $table->string('grade', 100)->nullable();
            $table->string('subject', 150)->nullable()->index();

            // Note content
            $table->string('title');
            $table->string('chapter')->nullable();
            $table->string('type', 30)->default('document'); // document, video, image, link
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_extension', 20)->nullable();
            $table->string('file_size', 50)->nullable();
            $table->text('link_url')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->timestamps();

            $table->index(['faculty_id', 'status']);
            $table->index(['target_type', 'batch_id']);
            $table->index(['target_type', 'student_detail_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faculty_notes');
    }
};
