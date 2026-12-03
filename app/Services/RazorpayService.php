<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RazorpayService
{
    protected string $key;
    protected string $secret;
    protected string $webhookSecret;
    protected string $baseUrl = 'https://api.razorpay.com/v1';

    public function __construct()
    {
        $this->key = (string) config('services.razorpay.key', '');
        $this->secret = (string) config('services.razorpay.secret', '');
        $this->webhookSecret = (string) config('services.razorpay.webhook_secret', '');
    }

    /**
     * Verify Razorpay Payment Link redirect callback HMAC-SHA256 signature.
     */
    public function verifyPaymentLinkSignature(
        string $linkId,
        string $referenceId,
        string $status,
        string $paymentId,
        string $signature
    ): bool {
        if ($this->secret === '' || $signature === '' || $linkId === '' || $paymentId === '') {
            return false;
        }

        $payload = "{$linkId}|{$referenceId}|{$status}|{$paymentId}";
        $expected = hash_hmac('sha256', $payload, $this->secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Verify Razorpay Webhook X-Razorpay-Signature header.
     */
    public function verifyWebhookSignature(string $rawPayload, string $signature): bool
    {
        if ($this->webhookSecret === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $rawPayload, $this->webhookSecret);

        return hash_equals($expected, $signature);
    }

    public function hasWebhookSecret(): bool
    {
        return $this->webhookSecret !== '';
    }

    /**
     * Create a standard Razorpay Payment Link for tuition invoice.
     *
     * @param float $amount Amount in INR
     * @param string $description Description for user on checkout
     * @param array $customer Customer array ['name' => ..., 'contact' => ..., 'email' => ...]
     * @param string $referenceId Internal invoice reference number (e.g. INV-202610-0018)
     * @param array $notes Custom key-value pairs
     * @param string|null $callbackUrl
     * @return array ['success' => bool, 'short_url' => string, 'id' => string, 'raw' => array, 'error' => string]
     */
    public function createPaymentLink(
        float $amount,
        string $description,
        array $customer,
        string $referenceId,
        array $notes = [],
        ?string $callbackUrl = null
    ): array {
        if ($amount <= 0) {
            return [
                'success' => false,
                'error'   => 'Amount must be greater than zero to generate a payment link.',
            ];
        }

        // Amount in paise
        $amountPaise = (int) round($amount * 100);

        // Sanitize phone number (only digits, 10-12 chars)
        $cleanPhone = preg_replace('/[^0-9]/', '', $customer['contact'] ?? '');
        if (strlen($cleanPhone) === 10) {
            $cleanPhone = '91' . $cleanPhone;
        }

        $payload = [
            'amount'          => $amountPaise,
            'currency'        => 'INR',
            'accept_partial'  => false,
            'reference_id'    => $referenceId,
            'description'     => $description,
            'customer'        => [
                'name'    => $customer['name'] ?? 'Student',
                'contact' => $cleanPhone ?: null,
                'email'   => !empty($customer['email']) ? $customer['email'] : null,
            ],
            'notify'          => [
                'sms'   => false,
                'email' => false,
            ],
            'reminder_enable' => true,
            'notes'           => $notes,
        ];

        // Filter out empty customer keys
        $payload['customer'] = array_filter($payload['customer']);

        if (!empty($callbackUrl)) {
            $payload['callback_url'] = $callbackUrl;
            $payload['callback_method'] = 'get';
        }

        try {
            $response = Http::withBasicAuth($this->key, $this->secret)
                ->timeout(15)
                ->post("{$this->baseUrl}/payment_links", $payload);

            $data = $response->json();

            if ($response->successful() && !empty($data['short_url'])) {
                return [
                    'success'   => true,
                    'id'        => $data['id'] ?? '',
                    'short_url' => $data['short_url'],
                    'status'    => $data['status'] ?? 'created',
                    'raw'       => $data,
                ];
            }

            $errorMessage = $data['error']['description'] ?? ($data['message'] ?? 'Failed to create Razorpay payment link');
            Log::error('Razorpay Payment Link Creation Failed', [
                'status'  => $response->status(),
                'payload' => $payload,
                'error'   => $data,
            ]);

            return [
                'success' => false,
                'error'   => $errorMessage,
                'raw'     => $data,
            ];
        } catch (\Exception $e) {
            Log::error('Razorpay API Exception: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Fetch status of a created Payment Link.
     */
    public function fetchPaymentLink(string $linkId): array
    {
        try {
            $response = Http::withBasicAuth($this->key, $this->secret)
                ->timeout(10)
                ->get("{$this->baseUrl}/payment_links/{$linkId}");

            return $response->json() ?? [];
        } catch (\Exception $e) {
            Log::error("Razorpay Fetch Payment Link Error [{$linkId}]: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Fetch full transaction details for a Razorpay payment ID (e.g. pay_xxxxx).
     *
     * @param string $paymentId
     * @return array
     */
    public function fetchPayment(string $paymentId): array
    {
        try {
            $response = Http::withBasicAuth($this->key, $this->secret)
                ->timeout(10)
                ->get("{$this->baseUrl}/payments/{$paymentId}");

            return $response->json() ?? [];
        } catch (\Exception $e) {
            Log::error("Razorpay Fetch Payment Details Error [{$paymentId}]: " . $e->getMessage());
            return [];
        }
    }
}
