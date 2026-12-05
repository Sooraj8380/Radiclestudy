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
        if (Schema::hasTable('google_meet_links') && !Schema::hasColumn('google_meet_links', 'google_event_ids')) {
            Schema::table('google_meet_links', function (Blueprint $table) {
                $table->text('google_event_ids')->nullable()->after('google_event_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('google_meet_links') && Schema::hasColumn('google_meet_links', 'google_event_ids')) {
            Schema::table('google_meet_links', function (Blueprint $table) {
                $table->dropColumn('google_event_ids');
            });
        }
    }
};
