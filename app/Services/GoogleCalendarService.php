<?php

namespace App\Services;

use App\Models\GoogleAccount;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleCalendarService
{
    protected Client $http;

    public function __construct()
    {
        $this->http = new Client([
            'timeout' => 15,
        ]);
    }

    /**
     * Check if Google API credentials are set in environment/config.
     */
    public static function isConfigured(): bool
    {
        return !empty(config('services.google.client_id')) && !empty(config('services.google.client_secret'));
    }

    /**
     * Get the redirect URI for OAuth callback.
     */
    public static function getRedirectUri(): string
    {
        return config('services.google.redirect_uri') ?: route('google.callback');
    }

    /**
     * Build Google OAuth 2.0 authorization URL.
     */
    public function getAuthUrl(?string $state = null): string
    {
        $clientId = config('services.google.client_id');
        $redirectUri = self::getRedirectUri();

        $params = [
            'client_id'             => $clientId,
            'redirect_uri'          => $redirectUri,
            'response_type'         => 'code',
            'scope'                 => implode(' ', [
                'https://www.googleapis.com/auth/calendar.events',
                'https://www.googleapis.com/auth/userinfo.email',
                'https://www.googleapis.com/auth/userinfo.profile',
                'https://www.googleapis.com/auth/meetings.space.created',
                'https://www.googleapis.com/auth/meetings.space.readonly',
            ]),
            'access_type'           => 'offline',
            'prompt'                => 'consent select_account',
            'include_granted_scopes' => 'true',
        ];

        if ($state) {
            $params['state'] = $state;
        }

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
    }

    /**
     * Exchange auth code for tokens and persist Google account.
     */
    public function handleCallback(string $code, ?int $userId = null, bool $setAsDefault = true): array
    {
        try {
            $clientId = config('services.google.client_id');
            $clientSecret = config('services.google.client_secret');
            $redirectUri = self::getRedirectUri();

            $res = $this->http->post('https://oauth2.googleapis.com/token', [
                'form_params' => [
                    'code'          => $code,
                    'client_id'     => $clientId,
                    'client_secret' => $clientSecret,
                    'redirect_uri'  => $redirectUri,
                    'grant_type'    => 'authorization_code',
                ],
            ]);

            $tokens = json_decode($res->getBody()->getContents(), true);

            $accessToken = $tokens['access_token'] ?? null;
            $refreshToken = $tokens['refresh_token'] ?? null;
            $expiresIn = $tokens['expires_in'] ?? 3600;

            if (!$accessToken) {
                return ['success' => false, 'error' => 'Failed to obtain access token from Google.'];
            }

            // Fetch profile info
            $profileRes = $this->http->get('https://www.googleapis.com/oauth2/v2/userinfo', [
                'headers' => ['Authorization' => "Bearer {$accessToken}"],
            ]);
            $profile = json_decode($profileRes->getBody()->getContents(), true);

            $email = $profile['email'] ?? 'unknown@gmail.com';
            $name = $profile['name'] ?? null;
            $avatar = $profile['picture'] ?? null;

            $existingAccount = GoogleAccount::where('email', $email)->first();

            if ($setAsDefault) {
                // Only admins may change the institute-wide default Google account
                GoogleAccount::query()->update(['is_default' => false]);
            }

            $account = GoogleAccount::updateOrCreate(
                ['email' => $email],
                [
                    'user_id'       => $userId,
                    'name'          => $name,
                    'avatar'        => $avatar,
                    'access_token'  => $accessToken,
                    'refresh_token' => $refreshToken ?: $existingAccount?->refresh_token,
                    'expires_at'    => Carbon::now()->addSeconds($expiresIn - 60),
                    'is_default'    => $setAsDefault ? true : (bool) ($existingAccount?->is_default ?? false),
                ]
            );

            return [
                'success' => true,
                'account' => $account,
            ];
        } catch (\Throwable $e) {
            Log::error('Google OAuth callback failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Retrieve a valid access token, auto-refreshing via refresh_token if needed.
     */
    public function getValidAccessToken(?GoogleAccount $account = null): ?string
    {
        $account = $account ?: GoogleAccount::where('is_default', true)->first() ?: GoogleAccount::latest()->first();

        if (!$account) {
            return null;
        }

        if (!$account->isExpired()) {
            return $account->access_token;
        }

        if (!$account->refresh_token) {
            Log::warning("Google account {$account->email} has no refresh token.");
            return null;
        }

        try {
            $clientId = config('services.google.client_id');
            $clientSecret = config('services.google.client_secret');

            $res = $this->http->post('https://oauth2.googleapis.com/token', [
                'form_params' => [
                    'client_id'     => $clientId,
                    'client_secret' => $clientSecret,
                    'refresh_token' => $account->refresh_token,
                    'grant_type'    => 'refresh_token',
                ],
            ]);

            $data = json_decode($res->getBody()->getContents(), true);
            $newAccessToken = $data['access_token'] ?? null;
            $expiresIn = $data['expires_in'] ?? 3600;

            if ($newAccessToken) {
                $account->update([
                    'access_token' => $newAccessToken,
                    'expires_at'   => Carbon::now()->addSeconds($expiresIn - 60),
                ]);
                return $newAccessToken;
            }
        } catch (\Throwable $e) {
            Log::error("Failed refreshing Google access token for {$account->email}: " . $e->getMessage());
            if (str_contains($e->getMessage(), 'invalid_grant')) {
                Log::warning("Deleting revoked Google account record for {$account->email}");
                $account->delete();
            }
        }

        return null;
    }

    /**
     * Create an authentic Google Meet room via Google Calendar API with faculty and student attendees.
     *
     * @param string $title
     * @param string|null $description
     * @param string|null $facultyEmail
     * @param array $studentEmails
     * @param GoogleAccount|null $account
     * @return array
     */
    public function createGoogleMeetRoom(
        string $title,
        ?string $description = null,
        ?string $facultyEmail = null,
        array $studentEmails = [],
        ?GoogleAccount $account = null
    ): array {
        $accountCandidate = $account ?: GoogleAccount::where('is_default', true)->first() ?: GoogleAccount::latest()->first();
        $token = $this->getValidAccessToken($accountCandidate);

        if (!$token) {
            return [
                'success' => false,
                'error'   => $accountCandidate
                    ? "Google authorization for {$accountCandidate->email} has expired or was revoked. Please reconnect the account in Admin > Settings > Google Calendar, or paste a valid Google Meet link."
                    : "No connected Google account found. Please connect a Google account in Admin > Settings > Google Calendar, or paste a valid Google Meet link.",
            ];
        }

        try {
            $requestId = 'radicle_' . Str::lower(Str::random(12));
            $now = Carbon::now();

            // Build attendees list (Faculty + Enrolled Students)
            $attendees = [];
            if (!empty($facultyEmail) && filter_var(trim($facultyEmail), FILTER_VALIDATE_EMAIL)) {
                $attendees[] = [
                    'email'    => strtolower(trim($facultyEmail)),
                    'optional' => false,
                ];
            }

            foreach ($studentEmails as $email) {
                $cleanEmail = strtolower(trim((string) $email));
                if (!empty($cleanEmail) && filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
                    if (empty($facultyEmail) || $cleanEmail !== strtolower(trim($facultyEmail))) {
                        $attendees[] = [
                            'email'    => $cleanEmail,
                            'optional' => false,
                        ];
                    }
                }
            }

            $payload = [
                'summary'        => "Class: {$title}",
                'description'    => $description ?: "Radicle Study Live Classroom Session ({$title})",
                'start'          => [
                    'dateTime' => $now->toRfc3339String(),
                    'timeZone' => config('app.timezone', 'UTC'),
                ],
                'end'            => [
                    'dateTime' => (clone $now)->addHour()->toRfc3339String(),
                    'timeZone' => config('app.timezone', 'UTC'),
                ],
                'recurrence'     => [
                    'RRULE:FREQ=DAILY;COUNT=365', // Keeps meeting link valid and reusable throughout the year
                ],
                'reminders'      => [
                    'useDefault' => false,
                    'overrides'  => [
                        ['method' => 'popup', 'minutes' => 30], // 30 mins before notification
                        ['method' => 'popup', 'minutes' => 10], // 10 mins before reminder
                    ],
                ],
                'conferenceData' => [
                    'createRequest' => [
                        'requestId'             => $requestId,
                        'conferenceSolutionKey' => [
                            'type' => 'hangoutsMeet',
                        ],
                    ],
                ],
            ];

            if (!empty($attendees)) {
                $payload['attendees'] = $attendees;
                $payload['guestsCanModify'] = false;
                $payload['guestsCanInviteOthers'] = false;
                $payload['guestsCanSeeOtherGuests'] = false;
            }

            $res = $this->http->post('https://www.googleapis.com/calendar/v3/calendars/primary/events?conferenceDataVersion=1&sendUpdates=all', [
                'headers' => [
                    'Authorization' => "Bearer {$token}",
                    'Content-Type'  => 'application/json',
                ],
                'json'    => $payload,
            ]);

            $event = json_decode($res->getBody()->getContents(), true);

            $meetLink = $event['hangoutLink'] ?? null;
            if (!$meetLink && !empty($event['conferenceData']['entryPoints'])) {
                foreach ($event['conferenceData']['entryPoints'] as $ep) {
                    if (($ep['entryPointType'] ?? '') === 'video' && !empty($ep['uri'])) {
                        $meetLink = $ep['uri'];
                        break;
                    }
                }
            }

            if (!$meetLink) {
                return [
                    'success' => false,
                    'error'   => 'Google Calendar created the event but did not return a Google Meet link.',
                ];
            }

            // Extract meet code (xxx-yyyy-zzz)
            $meetCode = null;
            if (preg_match('/meet\.google\.com\/([a-z0-9\-]+)/i', $meetLink, $matches)) {
                $meetCode = strtolower(trim($matches[1]));
            } else {
                $parts = explode('/', rtrim($meetLink, '/'));
                $meetCode = end($parts);
            }

            // Automatically attempt to restrict the Google Meet space so external users cannot knock
            if ($meetCode && $token) {
                $this->lockMeetSpace($meetCode, $token);
            }

            return [
                'success'   => true,
                'meet_link' => $meetLink,
                'meet_code' => $meetCode,
                'event_id'  => $event['id'] ?? null,
                'attendees' => $attendees,
            ];
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $respBody = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : '';
            Log::error("Google Calendar API Client Error: " . $respBody);
            return [
                'success' => false,
                'error'   => 'Google API Error: ' . ($respBody ?: $e->getMessage()),
            ];
        } catch (\Throwable $e) {
            Log::error("Google Calendar API Error: " . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Synchronize the attendees (faculty + enrolled students) of an existing Google Calendar event.
     *
     * @param string $eventId
     * @param string|null $facultyEmail
     * @param array $studentEmails
     * @param GoogleAccount|null $account
     * @return array
     */
    public function syncEventAttendees(
        string $eventId,
        ?string $facultyEmail = null,
        array $studentEmails = [],
        ?GoogleAccount $account = null
    ): array {
        $token = $this->getValidAccessToken($account);

        if (!$token) {
            return [
                'success' => false,
                'error'   => 'No connected Google account found to synchronize attendees.',
            ];
        }

        try {
            $attendees = [];
            if (!empty($facultyEmail) && filter_var(trim($facultyEmail), FILTER_VALIDATE_EMAIL)) {
                $attendees[] = [
                    'email'    => strtolower(trim($facultyEmail)),
                    'optional' => false,
                ];
            }

            foreach ($studentEmails as $email) {
                $cleanEmail = strtolower(trim((string) $email));
                if (!empty($cleanEmail) && filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
                    if (empty($facultyEmail) || $cleanEmail !== strtolower(trim($facultyEmail))) {
                        $attendees[] = [
                            'email'    => $cleanEmail,
                            'optional' => false,
                        ];
                    }
                }
            }

            $res = $this->http->patch("https://www.googleapis.com/calendar/v3/calendars/primary/events/{$eventId}?sendUpdates=all", [
                'headers' => [
                    'Authorization' => "Bearer {$token}",
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'attendees'               => $attendees,
                    'guestsCanModify'         => false,
                    'guestsCanInviteOthers'   => false,
                    'guestsCanSeeOtherGuests' => false,
                    'reminders'               => [
                        'useDefault' => false,
                        'overrides'  => [
                            ['method' => 'popup', 'minutes' => 30],
                            ['method' => 'popup', 'minutes' => 10],
                        ],
                    ],
                ],
            ]);

            return [
                'success'   => true,
                'attendees' => $attendees,
            ];
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $respBody = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : '';
            Log::error("Google Calendar API Client Error updating attendees: " . $respBody);
            return [
                'success' => false,
                'error'   => 'Google API Error: ' . ($respBody ?: $e->getMessage()),
            ];
        } catch (\Throwable $e) {
            Log::error("Google Calendar API Error updating attendees: " . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }

    /**
     * Attempt to configure the Google Meet space to RESTRICTED access so external users cannot knock.
     *
     * @param string $meetCode
     * @param string $token
     * @return bool
     */
    public function lockMeetSpace(string $meetCode, string $token): bool
    {
        try {
            $cleanCode = strtolower(trim($meetCode));
            $res = $this->http->patch("https://meet.googleapis.com/v2/spaces/{$cleanCode}?updateMask=config.accessType", [
                'headers' => [
                    'Authorization' => "Bearer {$token}",
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'config' => [
                        'accessType' => 'RESTRICTED',
                    ],
                ],
                'http_errors' => false,
            ]);

            $status = $res->getStatusCode();
            return $status >= 200 && $status < 300;
        } catch (\Throwable $e) {
            Log::info("Meet API space access restriction: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete an event from Google Calendar and notify attendees so the recurring series is removed from their calendars.
     *
     * @param string $eventId
     * @param GoogleAccount|null $account
     * @return array
     */
    
    public function deleteEvent(string $eventId, ?GoogleAccount $account = null): array
    {
        $token = $this->getValidAccessToken($account);

        if (!$token) {
            return [
                'success' => false,
                'error'   => 'No connected Google account found or token is invalid.',
            ];
        }

        try {
            $cleanEventId = trim($eventId);
            if (empty($cleanEventId)) {
                return [
                    'success' => false,
                    'error'   => 'Event ID cannot be empty.',
                ];
            }

            // sendUpdates=all notifies all attendees (faculty & students) and removes recurring event series from their calendars
            $res = $this->http->delete("https://www.googleapis.com/calendar/v3/calendars/primary/events/{$cleanEventId}?sendUpdates=all", [
                'headers' => [
                    'Authorization' => "Bearer {$token}",
                ],
                'http_errors' => false,
            ]);

            $status = $res->getStatusCode();

            // 204 No Content / 200 OK: Event deleted successfully
            // 404 Not Found / 410 Gone: Event already deleted on Google Calendar side
            if (in_array($status, [200, 204, 404, 410])) {
                Log::info("Google Calendar event {$cleanEventId} deleted or already removed (HTTP {$status}).");
                return [
                    'success' => true,
                    'status'  => $status,
                ];
            }

            $respBody = (string) $res->getBody();
            Log::error("Google Calendar API Client Error deleting event {$cleanEventId} (HTTP {$status}): " . $respBody);

            return [
                'success' => false,
                'error'   => "Google Calendar API error (HTTP {$status}): " . ($respBody ?: 'Unknown error'),
            ];
        } catch (\Throwable $e) {
            Log::error("Google Calendar API Error deleting event: " . $e->getMessage());
            return [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }
    }
}
