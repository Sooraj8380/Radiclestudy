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
        // 1. Allow null for meet_code and meet_link in MySQL
        DB::statement('ALTER TABLE google_meet_links MODIFY meet_code VARCHAR(50) NULL');
        DB::statement('ALTER TABLE google_meet_links MODIFY meet_link VARCHAR(255) NULL');

        // 2. Add is_real and google_event_id columns
        Schema::table('google_meet_links', function (Blueprint $table) {
            if (!Schema::hasColumn('google_meet_links', 'is_real')) {
                $table->boolean('is_real')->default(false)->after('meet_link')->index();
            }
            if (!Schema::hasColumn('google_meet_links', 'google_event_id')) {
                $table->string('google_event_id', 255)->nullable()->after('is_real');
            }
        });

        // 3. Mark existing dummy links as not real and clear their fake dummy values
        DB::table('google_meet_links')
            ->where('is_real', false)
            ->whereNull('google_event_id')
            ->update([
                'is_real'   => false,
                'meet_code' => null,
                'meet_link' => null,
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('google_meet_links', function (Blueprint $table) {
            if (Schema::hasColumn('google_meet_links', 'google_event_id')) {
                $table->dropColumn('google_event_id');
            }
            if (Schema::hasColumn('google_meet_links', 'is_real')) {
                $table->dropColumn('is_real');
            }
        });
    }
};
