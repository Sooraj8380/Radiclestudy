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
        if (Schema::hasTable('tuition_invoices')) {
            Schema::table('tuition_invoices', function (Blueprint $table) {
                if (!Schema::hasColumn('tuition_invoices', 'first_reminder_sent_at')) {
                    $table->timestamp('first_reminder_sent_at')->nullable()->after('status');
                }
                if (!Schema::hasColumn('tuition_invoices', 'second_reminder_sent_at')) {
                    $table->timestamp('second_reminder_sent_at')->nullable()->after('first_reminder_sent_at');
                }
                if (!Schema::hasColumn('tuition_invoices', 'second_reminder_notes')) {
                    $table->text('second_reminder_notes')->nullable()->after('second_reminder_sent_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('tuition_invoices')) {
            Schema::table('tuition_invoices', function (Blueprint $table) {
                $columns = [];
                if (Schema::hasColumn('tuition_invoices', 'first_reminder_sent_at')) {
                    $columns[] = 'first_reminder_sent_at';
                }
                if (Schema::hasColumn('tuition_invoices', 'second_reminder_sent_at')) {
                    $columns[] = 'second_reminder_sent_at';
                }
                if (Schema::hasColumn('tuition_invoices', 'second_reminder_notes')) {
                    $columns[] = 'second_reminder_notes';
                }
                if (!empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};

