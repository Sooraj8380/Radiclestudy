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
        Schema::create('daily_class_session_students', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('daily_class_session_id')->index();
            $table->foreign('daily_class_session_id')->references('id')->on('daily_class_sessions')->onDelete('cascade');
            $table->unsignedBigInteger('student_detail_id')->index();
            $table->foreign('student_detail_id')->references('id')->on('student_details')->onDelete('cascade');
            $table->string('status', 30)->default('pending')->index(); // pending, available, unavailable
            $table->timestamps();

            $table->unique(['daily_class_session_id', 'student_detail_id'], 'session_student_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_class_session_students');
    }
};

