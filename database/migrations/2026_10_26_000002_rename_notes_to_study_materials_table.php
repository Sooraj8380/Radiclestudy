<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('notes') && !Schema::hasTable('study_materials')) {
            Schema::rename('notes', 'study_materials');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('study_materials') && !Schema::hasTable('notes')) {
            Schema::rename('study_materials', 'notes');
        }
    }
};
