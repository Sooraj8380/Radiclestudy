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
            $table->foreignId('faculty_id')->nullable()->after('application_id')->constrained('faculties')->onDelete('set null');
            $table->decimal('hourly_fee', 10, 2)->nullable()->default(0.00)->after('monthly_fee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tuition_subjects', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->dropColumn(['faculty_id', 'hourly_fee']);
        });
    }
};
