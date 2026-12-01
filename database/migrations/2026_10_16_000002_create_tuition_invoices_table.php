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
        if (!Schema::hasTable('tuition_invoices')) {
            Schema::create('tuition_invoices', function (Blueprint $table) {
                $table->id();
                $table->string('invoice_number', 50)->unique();
                $table->foreignId('student_detail_id')->constrained('student_details')->onDelete('cascade');
                $table->string('billing_month', 50); // e.g. "October 2026"
                $table->date('due_date')->nullable(); // Month last date e.g. 2026-10-31
                $table->decimal('total_hours', 8, 2)->default(0.00);
                $table->decimal('total_amount', 10, 2)->default(0.00);
                $table->decimal('paid_amount', 10, 2)->default(0.00);
                $table->decimal('balance_amount', 10, 2)->default(0.00);
                $table->string('status', 20)->default('unpaid'); // unpaid, paid, partially_paid, cancelled
                $table->string('razorpay_link_id', 100)->nullable();
                $table->text('payment_url')->nullable();
                $table->string('razorpay_payment_id', 100)->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('tuition_invoice_items')) {
            Schema::create('tuition_invoice_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tuition_invoice_id')->constrained('tuition_invoices')->onDelete('cascade');
                $table->foreignId('tuition_subject_id')->nullable()->constrained('tuition_subjects')->nullOnDelete();
                $table->foreignId('batch_id')->nullable()->constrained('batches')->nullOnDelete();
                $table->string('course_name', 150);
                $table->string('course_type', 30)->default('individual'); // individual or batch
                $table->date('joined_date')->nullable();
                $table->unsignedInteger('billed_classes')->default(0);
                $table->decimal('billed_hours', 8, 2)->default(0.00);
                $table->decimal('hourly_rate', 10, 2)->default(0.00);
                $table->decimal('subtotal', 10, 2)->default(0.00);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tuition_invoice_items');
        Schema::dropIfExists('tuition_invoices');
    }
};
