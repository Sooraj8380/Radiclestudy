<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Encrypt any existing plaintext OAuth tokens in google_accounts.
     */
    public function up(): void
    {
        $rows = DB::table('google_accounts')->get(['id', 'access_token', 'refresh_token']);

        foreach ($rows as $row) {
            $updates = [];

            if (!empty($row->access_token) && !$this->isEncrypted($row->access_token)) {
                $updates['access_token'] = Crypt::encryptString($row->access_token);
            }

            if (!empty($row->refresh_token) && !$this->isEncrypted($row->refresh_token)) {
                $updates['refresh_token'] = Crypt::encryptString($row->refresh_token);
            }

            if (!empty($updates)) {
                DB::table('google_accounts')->where('id', $row->id)->update($updates);
            }
        }
    }

    /**
     * Reverse the migrations (keep encrypted at rest).
     */
    public function down(): void
    {
        // Intentionally left encrypted for security.
    }

    protected function isEncrypted(string $value): bool
    {
        try {
            Crypt::decryptString($value);
            return true;
        } catch (DecryptException $e) {
            return false;
        }
    }
};
