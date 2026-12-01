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
        Schema::table('enquiry_demo_classes', function (Blueprint $table) {
            if (!Schema::hasColumn('enquiry_demo_classes', 'whatsapp_confirmed_sent_at')) {
                $table->timestamp('whatsapp_confirmed_sent_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('enquiry_demo_classes', 'whatsapp_link_sent_at')) {
                $table->timestamp('whatsapp_link_sent_at')->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('enquiry_demo_classes', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('enquiry_demo_classes', 'whatsapp_confirmed_sent_at')) {
                $columns[] = 'whatsapp_confirmed_sent_at';
            }
            if (Schema::hasColumn('enquiry_demo_classes', 'whatsapp_link_sent_at')) {
                $columns[] = 'whatsapp_link_sent_at';
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};

