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
        if (Schema::hasTable('applications') && !Schema::hasColumn('applications', 'subject_hours')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->text('subject_hours')->nullable()->after('subjects');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('applications') && Schema::hasColumn('applications', 'subject_hours')) {
            Schema::table('applications', function (Blueprint $table) {
                $table->dropColumn('subject_hours');
            });
        }
    }
};
