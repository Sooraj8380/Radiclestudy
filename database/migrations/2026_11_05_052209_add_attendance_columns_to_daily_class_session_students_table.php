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
        Schema::table('daily_class_session_students', function (Blueprint $table) {
            $table->string('attendance_status', 20)->nullable()->index()->after('status'); // present, absent, late
            $table->string('attendance_remarks', 255)->nullable()->after('attendance_status');
            $table->timestamp('attendance_marked_at')->nullable()->after('attendance_remarks');
            $table->unsignedBigInteger('marked_by')->nullable()->after('attendance_marked_at');
            $table->foreign('marked_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_class_session_students', function (Blueprint $table) {
            $table->dropForeign(['marked_by']);
            $table->dropColumn(['attendance_status', 'attendance_remarks', 'attendance_marked_at', 'marked_by']);
        });
    }
};
