<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            if (!Schema::hasColumn('grades', 'curriculum_id')) {
                $table->unsignedBigInteger('curriculum_id')->nullable()->after('id');
            }
        });

        // Backfill existing grades with a default curriculum (CBSE or first available)
        $defaultCurriculumId = DB::table('curriculums')->where('name', 'CBSE')->value('id')
            ?? DB::table('curriculums')->value('id');

        if ($defaultCurriculumId) {
            DB::table('grades')->whereNull('curriculum_id')->update(['curriculum_id' => $defaultCurriculumId]);
        }

        Schema::table('grades', function (Blueprint $table) {
            // Drop old unique constraint on name if it exists
            try {
                $table->dropUnique('grades_name_unique');
            } catch (\Throwable $e) {
                // Ignore if unique index was named differently or already dropped
            }

            // Add foreign key constraint and composite unique constraint
            $table->foreign('curriculum_id')->references('id')->on('curriculums')->onDelete('cascade');
            $table->unique(['curriculum_id', 'name'], 'grades_curriculum_id_name_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            try {
                $table->dropForeign(['curriculum_id']);
            } catch (\Throwable $e) {}

            try {
                $table->dropUnique('grades_curriculum_id_name_unique');
            } catch (\Throwable $e) {}

            if (Schema::hasColumn('grades', 'curriculum_id')) {
                $table->dropColumn('curriculum_id');
            }

            try {
                $table->unique('name', 'grades_name_unique');
            } catch (\Throwable $e) {}
        });
    }
};
