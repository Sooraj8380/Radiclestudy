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
        Schema::create('tuition_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_detail_id')->constrained('student_details')->onDelete('cascade');
            $table->foreignId('application_id')->nullable()->constrained('applications')->onDelete('set null');
            $table->string('payment_month', 50); // e.g. "September 2026"
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->date('paid_date')->nullable();
            $table->string('payment_method', 50)->nullable(); // Bank Transfer, Cash, Card, UPI, Online
            $table->string('transaction_id', 100)->nullable(); // Reference / Transaction ID
            $table->string('payment_status', 20)->default('paid'); // paid, pending, overdue
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tuition_payments');
    }
};
