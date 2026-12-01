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
        Schema::create('enquiry_demo_classes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('enquiry_id')->index();
            $table->foreign('enquiry_id')->references('id')->on('enquiries')->onDelete('cascade');

            $table->unsignedBigInteger('faculty_id')->index();
            $table->foreign('faculty_id')->references('id')->on('faculties')->onDelete('cascade');

            $table->string('subject', 100);
            $table->string('curriculum', 100)->nullable();
            $table->string('grade', 100)->nullable();

            $table->date('demo_date');
            $table->string('start_time', 20)->nullable();
            $table->string('end_time', 20)->nullable();
            $table->string('time_slot', 50); // e.g. "15:00 - 15:30"
            $table->unsignedSmallInteger('duration_minutes')->default(30);

            $table->string('meet_code', 50)->nullable();
            $table->string('meet_link', 255);
            $table->string('google_event_id', 255)->nullable();

            $table->string('status', 20)->default('scheduled')->index(); // scheduled, completed, cancelled
            $table->text('notes')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');

            $table->timestamps();

            $table->index(['enquiry_id', 'subject']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiry_demo_classes');
    }
};
