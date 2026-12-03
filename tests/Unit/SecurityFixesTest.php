<?php

namespace Tests\Unit;

use App\Http\Controllers\Faculty\AttendanceController;
use App\Models\GoogleAccount;
use App\Models\Note;
use App\Models\StudentAuth;
use App\Services\RazorpayService;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class SecurityFixesTest extends TestCase
{
    public function test_razorpay_payment_link_signature_verification(): void
    {
        config(['services.razorpay.secret' => 'test_secret_123']);
        $service = new RazorpayService();

        $linkId = 'plink_12345';
        $refId = 'INV-202612-0001';
        $status = 'paid';
        $paymentId = 'pay_67890';
        $validSig = hash_hmac('sha256', "{$linkId}|{$refId}|{$status}|{$paymentId}", 'test_secret_123');

        $this->assertTrue($service->verifyPaymentLinkSignature($linkId, $refId, $status, $paymentId, $validSig));
        $this->assertFalse($service->verifyPaymentLinkSignature($linkId, $refId, $status, $paymentId, 'forged_sig'));
        $this->assertFalse($service->verifyPaymentLinkSignature($linkId, $refId, 'created', $paymentId, $validSig));
        $this->assertFalse($service->verifyPaymentLinkSignature('', $refId, $status, $paymentId, $validSig));
    }

    public function test_razorpay_webhook_signature_verification(): void
    {
        config(['services.razorpay.webhook_secret' => 'whsec_test_abc']);
        $service = new RazorpayService();

        $payload = '{"event":"payment_link.paid"}';
        $validSig = hash_hmac('sha256', $payload, 'whsec_test_abc');

        $this->assertTrue($service->hasWebhookSecret());
        $this->assertTrue($service->verifyWebhookSignature($payload, $validSig));
        $this->assertFalse($service->verifyWebhookSignature($payload, 'bad_signature'));
        $this->assertFalse($service->verifyWebhookSignature('{"event":"tampered"}', $validSig));
    }

    public function test_sensitive_model_attributes_are_hidden_and_password_format_valid(): void
    {
        $studentAuth = new StudentAuth([
            'username'       => 'RSENR-0000001',
            'password'       => 'hashed',
            'plain_password' => 'SecretPass123',
        ]);
        $serializedStudentAuth = $studentAuth->toArray();
        $this->assertArrayNotHasKey('password', $serializedStudentAuth);
        $this->assertArrayNotHasKey('plain_password', $serializedStudentAuth);

        $googleAccount = new GoogleAccount([
            'email'         => 'tutor@example.com',
            'access_token'  => 'ya29.secret',
            'refresh_token' => '1//refresh-secret',
        ]);
        $serializedGoogle = $googleAccount->toArray();
        $this->assertArrayNotHasKey('access_token', $serializedGoogle);
        $this->assertArrayNotHasKey('refresh_token', $serializedGoogle);

        $generated = StudentAuth::generateRandomPassword();
        $this->assertMatchesRegularExpression('/^RS@[A-Za-z]{5}\d{3}$/', $generated);
    }

    public function test_google_account_tokens_use_encrypted_casts(): void
    {
        $account = new GoogleAccount([
            'email'         => 'admin@example.com',
            'access_token'  => 'ya29.plaintext-token',
            'refresh_token' => '1//plaintext-refresh',
        ]);

        $rawAttributes = $account->getAttributes();
        $this->assertNotEquals('ya29.plaintext-token', $rawAttributes['access_token']);
        $this->assertNotEquals('1//plaintext-refresh', $rawAttributes['refresh_token']);
        $this->assertEquals('ya29.plaintext-token', Crypt::decryptString($rawAttributes['access_token']));
        $this->assertEquals('1//plaintext-refresh', Crypt::decryptString($rawAttributes['refresh_token']));
        $this->assertEquals('ya29.plaintext-token', $account->access_token);
        $this->assertEquals('1//plaintext-refresh', $account->refresh_token);
    }

    public function test_private_stored_file_rejects_path_traversal(): void
    {
        $note = new Note([
            'file_path' => '../../.env',
        ]);

        $this->assertNull($note->resolveStoredPath());
        $this->assertFalse($note->hasStoredFile());
    }

    public function test_csv_cell_sanitization_neutralizes_formula_injection(): void
    {
        $controller = new class extends AttendanceController {
            public function exposeSanitize(?string $val): string
            {
                return $this->sanitizeCsvCell($val);
            }
        };

        $this->assertSame("'=cmd|' /C calc'!A0", $controller->exposeSanitize("=cmd|' /C calc'!A0"));
        $this->assertSame("'+SUM(1,2)", $controller->exposeSanitize('+SUM(1,2)'));
        $this->assertSame("'-1+1", $controller->exposeSanitize('-1+1'));
        $this->assertSame("'@SUM(1,2)", $controller->exposeSanitize('@SUM(1,2)'));
        $this->assertSame('John Doe', $controller->exposeSanitize('John Doe'));
    }
}
    