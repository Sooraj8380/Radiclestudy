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
        Schema::create('extra_hour_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_detail_id')->index();
            $table->unsignedBigInteger('tuition_subject_id')->index();
            $table->unsignedBigInteger('faculty_id')->index();

            $table->string('assignment_type', 30)->default('once'); // once, recurring
            $table->date('date')->nullable(); // For one-time session
            $table->string('day', 20)->nullable(); // e.g. Monday, Wednesday (for recurring)
            $table->string('time_slot', 50); // e.g. 15:00 - 16:00
            $table->string('start_time', 20)->nullable();
            $table->string('end_time', 20)->nullable();

            // Term configuration for recurring
            $table->string('term_type', 30)->nullable(); // weeks, date_range
            $table->unsignedInteger('term_weeks')->nullable(); // e.g. 4
            $table->date('term_start_date')->nullable();
            $table->date('term_end_date')->nullable();
            $table->unsignedInteger('total_hours')->default(1);

            $table->text('notes')->nullable();
            $table->string('status', 30)->default('active')->index(); // active, completed, cancelled

            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('student_detail_id')->references('id')->on('student_details')->onDelete('cascade');
            $table->foreign('tuition_subject_id')->references('id')->on('tuition_subjects')->onDelete('cascade');
            $table->foreign('faculty_id')->references('id')->on('faculties')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extra_hour_assignments');
    }
};
