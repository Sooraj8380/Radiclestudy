<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\Enquiry;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->string('token', 64)->nullable()->unique()->after('enquiry_code');
        });

        // Populate tokens for any existing enquiry records
        $existing = Enquiry::whereNull('token')->orWhere('token', '')->get();
        foreach ($existing as $item) {
            do {
                $token = Str::random(32);
            } while (Enquiry::where('token', $token)->exists());

            $item->token = $token;
            $item->saveQuietly();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enquiries', function (Blueprint $table) {
            $table->dropColumn('token');
        });
    }
};
