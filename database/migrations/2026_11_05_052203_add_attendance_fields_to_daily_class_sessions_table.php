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
        Schema::table('daily_class_sessions', function (Blueprint $table) {
            $table->boolean('attendance_taken')->default(false)->index()->after('status');
            $table->timestamp('attendance_taken_at')->nullable()->after('attendance_taken');
            $table->text('topics_covered')->nullable()->after('attendance_taken_at');
            $table->text('faculty_notes')->nullable()->after('topics_covered');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_class_sessions', function (Blueprint $table) {
            $table->dropColumn(['attendance_taken', 'attendance_taken_at', 'topics_covered', 'faculty_notes']);
        });
    }
};
