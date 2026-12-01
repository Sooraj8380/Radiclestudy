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
        Schema::table('subjects', function (Blueprint $table) {
            if (!Schema::hasColumn('subjects', 'curriculum_id')) {
                $table->unsignedBigInteger('curriculum_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('subjects', 'grade_id')) {
                $table->unsignedBigInteger('grade_id')->nullable()->after('curriculum_id');
            }
        });

        // Backfill curriculum_id from curriculum name
        $curriculums = DB::table('curriculums')->get();
        foreach ($curriculums as $c) {
            DB::table('subjects')
                ->where('curriculum', $c->name)
                ->whereNull('curriculum_id')
                ->update(['curriculum_id' => $c->id]);
        }

        // Backfill grade_id from class name
        $grades = DB::table('grades')->get();
        foreach ($grades as $g) {
            DB::table('subjects')
                ->where('class', $g->name)
                ->whereNull('grade_id')
                ->update(['grade_id' => $g->id]);
        }

        // If any subject still has null foreign keys, assign to default
        $defaultCurriculumId = DB::table('curriculums')->value('id');
        if ($defaultCurriculumId) {
            DB::table('subjects')->whereNull('curriculum_id')->update(['curriculum_id' => $defaultCurriculumId]);
        }
        $defaultGradeId = DB::table('grades')->value('id');
        if ($defaultGradeId) {
            DB::table('subjects')->whereNull('grade_id')->update(['grade_id' => $defaultGradeId]);
        }

        Schema::table('subjects', function (Blueprint $table) {
            $table->foreign('curriculum_id')->references('id')->on('curriculums')->onDelete('cascade');
            $table->foreign('grade_id')->references('id')->on('grades')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            try {
                $table->dropForeign(['curriculum_id']);
            } catch (\Throwable $e) {}

            try {
                $table->dropForeign(['grade_id']);
            } catch (\Throwable $e) {}

            if (Schema::hasColumn('subjects', 'grade_id')) {
                $table->dropColumn('grade_id');
            }
            if (Schema::hasColumn('subjects', 'curriculum_id')) {
                $table->dropColumn('curriculum_id');
            }
        });
    }
};
