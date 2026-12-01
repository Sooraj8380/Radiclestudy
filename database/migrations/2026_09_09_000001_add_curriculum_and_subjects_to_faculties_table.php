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
        Schema::table('faculties', function (Blueprint $table) {
            if (!Schema::hasColumn('faculties', 'curriculum')) {
                $table->string('curriculum')->nullable()->after('qualification');
            }
            if (!Schema::hasColumn('faculties', 'subjects')) {
                $table->json('subjects')->nullable()->after('grades');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('faculties', function (Blueprint $table) {
            if (Schema::hasColumn('faculties', 'curriculum')) {
                $table->dropColumn('curriculum');
            }
            if (Schema::hasColumn('faculties', 'subjects')) {
                $table->dropColumn('subjects');
            }
        });
    }
};
