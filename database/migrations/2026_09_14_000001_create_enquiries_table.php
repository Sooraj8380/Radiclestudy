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
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('enquiry_code', 30)->unique()->nullable();
            $table->string('student_name', 100);
            $table->string('curriculum', 100);
            $table->string('grade', 50);
            $table->string('subjects_needed', 100);
            $table->string('parent_name', 60);
            $table->string('whatsapp_number', 15);
            $table->string('country', 30);
            $table->string('preferred_timing', 30);
            $table->string('status', 20)->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
