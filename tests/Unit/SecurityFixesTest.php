<?php

namespace Tests\Unit;

use App\Models\GoogleAccount;
use App\Models\StudentAuth;
use App\Services\RazorpayService;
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
}
    