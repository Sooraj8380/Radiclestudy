<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('enquiries')) {
            if (Schema::hasColumn('enquiries', 'preferred_timing')) {
                DB::statement("ALTER TABLE `enquiries` CHANGE `preferred_timing` `timezone` VARCHAR(50)");
            } else if (!Schema::hasColumn('enquiries', 'timezone')) {
                Schema::table('enquiries', function (Blueprint $table) {
                    $table->string('timezone', 50)->nullable();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('enquiries') && Schema::hasColumn('enquiries', 'timezone')) {
            DB::statement("ALTER TABLE `enquiries` CHANGE `timezone` `preferred_timing` VARCHAR(50)");
        }
    }
};
