<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update existing legacy statuses to the new status set
        DB::table('enquiries')->where('status', 'pending')->update(['status' => 'new']);
        DB::table('enquiries')->whereIn('status', ['contacted', 'in_progress'])->update(['status' => 'followup']);
        DB::table('enquiries')->where('status', 'enrolled')->update(['status' => 'completed']);
        DB::table('enquiries')->where('status', 'closed')->update(['status' => 'cancelled']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('enquiries')->where('status', 'new')->update(['status' => 'pending']);
        DB::table('enquiries')->where('status', 'followup')->update(['status' => 'contacted']);
        DB::table('enquiries')->where('status', 'completed')->update(['status' => 'enrolled']);
        DB::table('enquiries')->where('status', 'cancelled')->update(['status' => 'closed']);
    }
};
