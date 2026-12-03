<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Msg91EmailService
{
    /**
     * MSG91 Email v5 API endpoint.
     */
    protected string $apiUrl = 'https://control.msg91.com/api/v5/email/send';

    protected ?string $authKey;
    protected ?string $fromEmail;
    protected ?string $fromName;
    protected ?string $domain;
    protected ?string $templateId;
    protected ?string $linkBaseUrl;

    public function __construct()
    {
        $this->authKey     = config('services.msg91.auth_key');
        $this->fromEmail   = config('services.msg91.from_email', 'info@radiclestudy.com');
        $this->fromName    = config('services.msg91.from_name', 'Radicle Study');
        $this->domain      = config('services.msg91.email_domain', 'radiclestudy.com');
        $this->templateId  = config('services.msg91.credentials_template_id', 'template_11_11_2026_16_11_2');
        $this->linkBaseUrl = config('services.msg91.link_base_url');
    }

    /**
     * Determine absolute portal link using configured base URL or application route.
     *
     * @param string $path E.g. '/login' or '/student/login'
     * @param string|null $fallbackRouteName
     * @return string
     */
    public function getPortalUrl(string $path, ?string $fallbackRouteName = null): string
    {
        $baseUrl = $this->linkBaseUrl;
        if (!empty($baseUrl) && !str_contains($baseUrl, 'localhost') && !str_contains($baseUrl, '127.0.0.1')) {
            return rtrim($baseUrl, '/') . '/' . ltrim($path, '/');
        }

        if ($fallbackRouteName && \Illuminate\Support\Facades\Route::has($fallbackRouteName)) {
            return route($fallbackRouteName);
        }

        return url($path);
    }

    /**
     * Send Portal Credentials to a Faculty member.
     *
     * @param string $email
     * @param string $name
     * @param string $password
     * @return array
     */
    public function sendFacultyCredentials(string $email, string $name, string $password): array
    {
        $portalUrl = $this->getPortalUrl('/login', 'login');
        $username = strtolower(trim($email));

        return $this->sendCredentialsEmail(
            toEmail: $email,
            toName: $name,
            portalUrl: $portalUrl,
            username: $username,
            password: $password,
            userType: 'faculty'
        );
    }

    /**
     * Send Portal Credentials to a Student.
     *
     * @param string $email
     * @param string $name
     * @param string $username
     * @param string $password
     * @return array
     */
    public function sendStudentCredentials(string $email, string $name, string $username, string $password): array
    {
        $portalUrl = $this->getPortalUrl('/student/login', 'student.login');

        return $this->sendCredentialsEmail(
            toEmail: $email,
            toName: $name,
            portalUrl: $portalUrl,
            username: $username,
            password: $password,
            userType: 'student'
        );
    }

    /**
     * Send MSG91 Email with portal credentials template.
     *
     * @param string $toEmail
     * @param string $toName
     * @param string $portalUrl
     * @param string $username
     * @param string $password
     * @param string $userType
     * @return array
     */
    public function sendCredentialsEmail(
        string $toEmail,
        string $toName,
        string $portalUrl,
        string $username,
        string $password,
        string $userType = 'user'
    ): array {
        $cleanEmail = trim($toEmail);
        if (empty($cleanEmail) || !filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
            Log::warning("MSG91 Email: Invalid or missing recipient email for {$userType} credentials.", [
                'name'     => $toName,
                'email'    => $toEmail,
                'userType' => $userType,
            ]);
            return ['success' => false, 'error' => 'Recipient email is missing or invalid'];
        }

        if (empty($this->authKey)) {
            Log::warning("MSG91 Email: MSG91_AUTH_KEY is not configured in services.msg91.auth_key.");
            return ['success' => false, 'error' => 'MSG91_AUTH_KEY not configured'];
        }

        $templateId = $this->templateId ?: 'template_11_11_2026_16_11_2';

        $payload = [
            'recipients' => [
                [
                    'to' => [
                        [
                            'name'  => $toName ?: 'User',
                            'email' => $cleanEmail,
                        ],
                    ],
                    'variables' => [
                        'VAR1' => (string) ($toName ?: 'User'),
                        'VAR2' => (string) $portalUrl,
                        'VAR3' => (string) $username,
                        'VAR4' => (string) $password,
                    ],
                ],
            ],
            'from' => [
                'name'  => $this->fromName ?: 'Radicle Study',
                'email' => $this->fromEmail ?: 'info@radiclestudy.com',
            ],
            'domain'      => $this->domain ?: 'radiclestudy.com',
            'template_id' => $templateId,
        ];

        try {
            $response = Http::withHeaders([
                'authkey'      => $this->authKey,
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ])
            ->timeout(15)
            ->post($this->apiUrl, $payload);

            $body = $response->json();
            $isError = isset($body['hasError']) && ($body['hasError'] === true || $body['hasError'] === 'true');
            if (isset($body['status']) && strtolower((string)$body['status']) === 'error') {
                $isError = true;
            }

            $errorMsg = $body['errors'] ?? ($body['message'] ?? $response->body());

            if ($isError || !$response->successful()) {
                Log::error("MSG91 Email error response [{$templateId}] for {$userType} ({$cleanEmail}): " . json_encode($errorMsg), [
                    'template_id' => $templateId,
                    'recipient'   => $cleanEmail,
                    'response'    => $body ?? $response->body(),
                    'status'      => $response->status(),
                ]);
                return ['success' => false, 'error' => $errorMsg];
            }

            Log::info("MSG91 Email credentials sent successfully [{$templateId}] to {$userType} ({$cleanEmail}).", [
                'response' => $body ?? $response->body(),
            ]);

            return ['success' => true, 'response' => $body];
        } catch (\Throwable $e) {
            Log::error("MSG91 Email exception [{$templateId}] for {$userType} ({$cleanEmail}): " . $e->getMessage(), [
                'exception' => $e,
            ]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}

