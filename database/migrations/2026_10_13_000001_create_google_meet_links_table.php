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
        Schema::create('google_meet_links', function (Blueprint $table) {
            $table->id();
            $table->enum('meeting_type', ['one_to_one', 'batch'])->default('one_to_one');
            $table->string('meet_code', 50)->unique();
            $table->string('meet_link', 255)->unique();
            
            // Faculty assignment
            $table->unsignedBigInteger('faculty_id')->nullable()->index();
            $table->foreign('faculty_id')->references('id')->on('faculties')->onDelete('set null');
            
            // 1-on-1 Tuition mapping
            $table->unsignedBigInteger('student_detail_id')->nullable()->index();
            $table->foreign('student_detail_id')->references('id')->on('student_details')->onDelete('cascade');
            
            $table->unsignedBigInteger('tuition_subject_id')->nullable()->unique();
            $table->foreign('tuition_subject_id')->references('id')->on('tuition_subjects')->onDelete('cascade');
            
            // Batch mapping
            $table->unsignedBigInteger('batch_id')->nullable()->unique();
            $table->foreign('batch_id')->references('id')->on('batches')->onDelete('cascade');
            
            // Academic metadata for subject-wise separation
            $table->string('subject', 100);
            $table->string('curriculum', 100)->nullable();
            $table->string('grade', 100)->nullable();
            
            // Validity Management (6 or 12 months)
            $table->unsignedSmallInteger('validity_months')->default(12);
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable()->index();
            
            // Status and access tracking
            $table->string('status', 20)->default('active')->index(); // active, expired, suspended
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            $table->text('notes')->nullable();
            
            $table->timestamps();

            // Indexes for fast querying
            $table->index(['meeting_type', 'status']);
            $table->index(['faculty_id', 'student_detail_id', 'subject']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('google_meet_links');
    }
};
