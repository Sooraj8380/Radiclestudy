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
                if (!Schema::hasColumn('tuition_invoices', 'invoice_type')) {
                    $table->string('invoice_type', 30)->default('monthly_advance')->after('invoice_number');
                }
                if (!Schema::hasColumn('tuition_invoices', 'final_reminder_sent_at')) {
                    $table->timestamp('final_reminder_sent_at')->nullable()->after('second_reminder_sent_at');
                }
                if (!Schema::hasColumn('tuition_invoices', 'final_reminder_notes')) {
                    $table->text('final_reminder_notes')->nullable()->after('final_reminder_sent_at');
                }
            });
        }

        if (Schema::hasTable('tuition_invoice_items')) {
            Schema::table('tuition_invoice_items', function (Blueprint $table) {
                if (!Schema::hasColumn('tuition_invoice_items', 'item_type')) {
                    $table->string('item_type', 30)->default('regular')->after('tuition_invoice_id');
                }
                if (!Schema::hasColumn('tuition_invoice_items', 'reference_month')) {
                    $table->string('reference_month', 50)->nullable()->after('item_type');
                }
                if (!Schema::hasColumn('tuition_invoice_items', 'description')) {
                    $table->string('description', 255)->nullable()->after('course_name');
                }
            });
        }

        if (Schema::hasTable('daily_class_sessions')) {
            Schema::table('daily_class_sessions', function (Blueprint $table) {
                if (!Schema::hasColumn('daily_class_sessions', 'billed_in_invoice_id')) {
                    $table->unsignedBigInteger('billed_in_invoice_id')->nullable()->after('extra_hour_assignment_id');
                    $table->foreign('billed_in_invoice_id')
                        ->references('id')
                        ->on('tuition_invoices')
                        ->nullOnDelete();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('daily_class_sessions') && Schema::hasColumn('daily_class_sessions', 'billed_in_invoice_id')) {
            Schema::table('daily_class_sessions', function (Blueprint $table) {
                $table->dropForeign(['billed_in_invoice_id']);
                $table->dropColumn('billed_in_invoice_id');
            });
        }

        if (Schema::hasTable('tuition_invoice_items')) {
            Schema::table('tuition_invoice_items', function (Blueprint $table) {
                $cols = array_values(array_filter([
                    Schema::hasColumn('tuition_invoice_items', 'item_type') ? 'item_type' : null,
                    Schema::hasColumn('tuition_invoice_items', 'reference_month') ? 'reference_month' : null,
                    Schema::hasColumn('tuition_invoice_items', 'description') ? 'description' : null,
                ]));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('tuition_invoices')) {
            Schema::table('tuition_invoices', function (Blueprint $table) {
                $cols = array_values(array_filter([
                    Schema::hasColumn('tuition_invoices', 'invoice_type') ? 'invoice_type' : null,
                    Schema::hasColumn('tuition_invoices', 'final_reminder_sent_at') ? 'final_reminder_sent_at' : null,
                    Schema::hasColumn('tuition_invoices', 'final_reminder_notes') ? 'final_reminder_notes' : null,
                ]));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
