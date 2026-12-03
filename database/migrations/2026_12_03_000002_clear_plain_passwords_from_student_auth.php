<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Scrub legacy plaintext student passwords from student_auth.
     */
    public function up(): void
    {
        DB::table('student_auth')
            ->whereNotNull('plain_password')
            ->update(['plain_password' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Plaintext passwords cannot and should not be restored.
    }
};
