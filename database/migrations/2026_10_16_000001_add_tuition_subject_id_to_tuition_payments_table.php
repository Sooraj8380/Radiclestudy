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
        Schema::table('tuition_payments', function (Blueprint $table) {
            if (!Schema::hasColumn('tuition_payments', 'tuition_subject_id')) {
                $table->foreignId('tuition_subject_id')->nullable()->after('application_id')->constrained('tuition_subjects')->nullOnDelete();
            }
            if (!Schema::hasColumn('tuition_payments', 'batch_id')) {
                $table->foreignId('batch_id')->nullable()->after('tuition_subject_id')->constrained('batches')->nullOnDelete();
            }
            if (!Schema::hasColumn('tuition_payments', 'payment_type')) {
                $table->string('payment_type', 30)->default('individual')->after('batch_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tuition_payments', function (Blueprint $table) {
            if (Schema::hasColumn('tuition_payments', 'tuition_subject_id')) {
                $table->dropForeign(['tuition_subject_id']);
                $table->dropColumn('tuition_subject_id');
            }
            if (Schema::hasColumn('tuition_payments', 'batch_id')) {
                $table->dropForeign(['batch_id']);
                $table->dropColumn('batch_id');
            }
            if (Schema::hasColumn('tuition_payments', 'payment_type')) {
                $table->dropColumn('payment_type');
            }
        });
    }
};
