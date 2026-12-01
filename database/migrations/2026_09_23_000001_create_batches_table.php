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
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_code', 30)->unique();
            $table->string('batch_name', 100);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('curriculum', 50);
            $table->string('grade', 50);
            $table->string('subject', 100);
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->unsignedTinyInteger('max_students')->default(8);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('batch_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->onDelete('cascade');
            $table->foreignId('tuition_subject_id')->nullable()->constrained('tuition_subjects')->onDelete('cascade');
            $table->foreignId('student_detail_id')->nullable()->constrained('student_details')->onDelete('cascade');
            $table->date('assigned_date')->nullable();
            $table->timestamps();

            $table->unique(['batch_id', 'tuition_subject_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_students');
        Schema::dropIfExists('batches');
    }
};
