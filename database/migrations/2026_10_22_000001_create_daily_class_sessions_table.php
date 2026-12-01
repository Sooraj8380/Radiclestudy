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
        Schema::create('daily_class_sessions', function (Blueprint $table) {
            $table->id();
            $table->date('session_date')->index();
            $table->unsignedBigInteger('faculty_id')->index();
            $table->foreign('faculty_id')->references('id')->on('faculties')->onDelete('cascade');

            $table->string('class_type', 30)->default('batch'); // batch, one_to_one, demo_class
            $table->unsignedBigInteger('batch_id')->nullable()->index();
            $table->foreign('batch_id')->references('id')->on('batches')->onDelete('cascade');

            $table->unsignedBigInteger('tuition_subject_id')->nullable()->index();
            $table->foreign('tuition_subject_id')->references('id')->on('tuition_subjects')->onDelete('cascade');

            $table->unsignedBigInteger('demo_class_id')->nullable()->index();
            $table->foreign('demo_class_id')->references('id')->on('enquiry_demo_classes')->onDelete('cascade');

            $table->string('day', 20)->nullable(); // e.g. Thursday
            $table->string('time_slot', 50)->nullable(); // e.g. 14:00 - 15:00
            $table->string('start_time', 20)->nullable(); // e.g. 14:00
            $table->string('end_time', 20)->nullable(); // e.g. 15:00
            $table->string('subject', 150)->nullable();

            // Status: pending, available, unavailable, cancelled, completed
            $table->string('status', 30)->default('pending')->index();
            $table->text('reason')->nullable();
            $table->timestamp('status_updated_at')->nullable();

            // Automated & manual WhatsApp tracking
            $table->timestamp('faculty_reminder_sent_at')->nullable();
            $table->timestamp('student_reminder_sent_at')->nullable();
            $table->timestamp('status_notification_sent_at')->nullable();

            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');

            $table->timestamps();

            // Index for fast lookups by session date and faculty
            $table->index(['session_date', 'faculty_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_class_sessions');
    }
};
