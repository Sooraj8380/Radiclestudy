<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\TuitionInvoice;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('tuition_invoices') && !Schema::hasColumn('tuition_invoices', 'secure_token')) {
            Schema::table('tuition_invoices', function (Blueprint $table) {
                $table->string('secure_token', 64)->nullable()->unique()->after('invoice_number');
            });
        }

        // Backfill existing invoices with high-entropy Stripe-style secure tokens
        try {
            $existing = TuitionInvoice::whereNull('secure_token')->orWhere('secure_token', '')->get();
            foreach ($existing as $invoice) {
                do {
                    $token = 'inv_sec_' . bin2hex(random_bytes(14));
                } while (TuitionInvoice::where('secure_token', $token)->exists());

                $invoice->secure_token = $token;
                $invoice->saveQuietly();
            }
        } catch (\Throwable $e) {
            // Silently continue if table/column being created in fresh seed
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('tuition_invoices') && Schema::hasColumn('tuition_invoices', 'secure_token')) {
            Schema::table('tuition_invoices', function (Blueprint $table) {
                $table->dropColumn('secure_token');
            });
        }
    }
};
