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
            $table->boolean('is_rescheduled')->default(false)->after('status')->index();
            $table->unsignedBigInteger('rescheduled_from_session_id')->nullable()->after('is_rescheduled')->index();
            $table->unsignedBigInteger('rescheduled_to_session_id')->nullable()->after('rescheduled_from_session_id')->index();
            $table->text('reschedule_reason')->nullable()->after('reason');

            $table->foreign('rescheduled_from_session_id')
                ->references('id')
                ->on('daily_class_sessions')
                ->onDelete('set null');

            $table->foreign('rescheduled_to_session_id')
                ->references('id')
                ->on('daily_class_sessions')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_class_sessions', function (Blueprint $table) {
            $table->dropForeign(['rescheduled_from_session_id']);
            $table->dropForeign(['rescheduled_to_session_id']);
            $table->dropColumn([
                'is_rescheduled',
                'rescheduled_from_session_id',
                'rescheduled_to_session_id',
                'reschedule_reason',
            ]);
        });
    }
};

