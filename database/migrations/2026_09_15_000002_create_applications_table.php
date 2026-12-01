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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_code', 30)->unique()->nullable();
            $table->string('student_name', 80);
            $table->date('dob')->nullable();
            $table->integer('age')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('curriculum', 100);
            $table->string('grade', 50);
            $table->text('subjects');
            $table->string('location', 150);
            $table->string('timezone', 100)->nullable();
            $table->string('parent_name', 80);
            $table->string('relationship', 50)->nullable();
            $table->string('phone_number', 15);
            $table->string('email', 60);
            $table->string('prior_experience', 100)->nullable();
            $table->string('learning_goals', 255)->nullable();
            $table->string('secondary_name', 80)->nullable();
            $table->string('secondary_phone', 15)->nullable();
            $table->string('status', 30)->default('new');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
