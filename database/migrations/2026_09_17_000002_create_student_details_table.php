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
        Schema::create('student_details', function (Blueprint $table) {
            $table->id();
            $table->string('enrollment_number', 50)->unique();
            $table->string('student_name');
            $table->string('student_type', 50)->default('New Joinee'); // New Joinee, Previous Student
            $table->date('dob')->nullable();
            $table->integer('age')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('parent_name')->nullable();
            $table->string('relationship', 50)->nullable();
            $table->string('phone_number', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('location')->nullable();
            $table->string('country')->nullable();
            $table->string('timezone')->nullable();
            $table->string('status', 20)->default('active'); // active, inactive, completed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_details');
    }
};
