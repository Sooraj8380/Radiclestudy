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
        Schema::create('tuition_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_detail_id')->constrained('student_details')->onDelete('cascade');
            $table->foreignId('application_id')->nullable()->constrained('applications')->onDelete('set null');
            $table->string('curriculum')->nullable();
            $table->string('grade')->nullable();
            $table->string('course_type')->nullable();
            $table->text('subjects')->nullable();
            $table->decimal('monthly_fee', 10, 2)->nullable();
            $table->date('joined_date')->nullable();
            $table->string('status', 20)->default('active'); // active, completed, dropped
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tuition_subjects');
    }
};
