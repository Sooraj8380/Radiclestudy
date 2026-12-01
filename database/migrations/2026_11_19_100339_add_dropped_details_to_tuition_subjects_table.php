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
            if (!Schema::hasColumn('tuition_subjects', 'dropped_date')) {
                $table->date('dropped_date')->nullable()->after('status');
            }
            if (!Schema::hasColumn('tuition_subjects', 'drop_reason')) {
                $table->text('drop_reason')->nullable()->after('dropped_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tuition_subjects', function (Blueprint $table) {
            if (Schema::hasColumn('tuition_subjects', 'drop_reason')) {
                $table->dropColumn('drop_reason');
            }
            if (Schema::hasColumn('tuition_subjects', 'dropped_date')) {
                $table->dropColumn('dropped_date');
            }
        });
    }
};
