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
        if (Schema::hasTable('enquiries') && !Schema::hasColumn('enquiries', 'enquiry_code')) {
            Schema::table('enquiries', function (Blueprint $table) {
                $table->string('enquiry_code', 30)->unique()->nullable()->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('enquiries') && Schema::hasColumn('enquiries', 'enquiry_code')) {
            Schema::table('enquiries', function (Blueprint $table) {
                $table->dropColumn('enquiry_code');
            });
        }
    }
};
