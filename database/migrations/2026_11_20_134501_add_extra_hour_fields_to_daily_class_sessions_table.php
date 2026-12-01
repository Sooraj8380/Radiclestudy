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
            if (!Schema::hasColumn('daily_class_sessions', 'is_extra_hour')) {
                $table->boolean('is_extra_hour')->default(false)->after('is_rescheduled')->index();
            }
            if (!Schema::hasColumn('daily_class_sessions', 'extra_hour_assignment_id')) {
                $table->unsignedBigInteger('extra_hour_assignment_id')->nullable()->after('is_extra_hour')->index();
                $table->foreign('extra_hour_assignment_id')->references('id')->on('extra_hour_assignments')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_class_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('daily_class_sessions', 'extra_hour_assignment_id')) {
                $table->dropForeign(['extra_hour_assignment_id']);
                $table->dropColumn('extra_hour_assignment_id');
            }
            if (Schema::hasColumn('daily_class_sessions', 'is_extra_hour')) {
                $table->dropColumn('is_extra_hour');
            }
        });
    }
};
