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
        Schema::table('tuition_subjects', function (Blueprint $table) {
            $table->json('days')->nullable()->after('hourly_fee');
            $table->json('time_slots')->nullable()->after('days');
            $table->json('schedules')->nullable()->after('time_slots');
        });

        Schema::create('tuition_subject_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tuition_subject_id')->constrained('tuition_subjects')->onDelete('cascade');
            $table->foreignId('faculty_id')->nullable()->constrained('faculties')->onDelete('set null');
            $table->string('day', 20);
            $table->string('start_time', 10)->nullable();
            $table->string('end_time', 10)->nullable();
            $table->string('time_slot', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tuition_subject_schedules');

        Schema::table('tuition_subjects', function (Blueprint $table) {
            $table->dropColumn(['days', 'time_slots', 'schedules']);
        });
    }
};
