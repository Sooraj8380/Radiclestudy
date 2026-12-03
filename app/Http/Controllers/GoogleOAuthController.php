<?php

namespace App\Http\Controllers;

use App\Models\GoogleAccount;
use App\Services\GoogleCalendarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class GoogleOAuthController extends Controller
{
    protected GoogleCalendarService $calendarService;

    public function __construct(GoogleCalendarService $calendarService)
    {
        $this->calendarService = $calendarService;
    }

    /**
     * Admin Web Settings page for Google Calendar API.
     */
    public function settings()
    {
        $connectedGoogleAccount = GoogleAccount::where('is_default', true)->first() ?: GoogleAccount::latest()->first();
        $isGoogleConfigured = GoogleCalendarService::isConfigured();

        return view('admin.settings.google', compact('connectedGoogleAccount', 'isGoogleConfigured'));
    }

    /**
     * Redirect user to Google OAuth consent screen.
     */
    public function redirectToGoogle(Request $request)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->usertype, ['admin', 'faculty'], true)) {
            abort(403, 'Unauthorized access.');
        }

        $source = $request->query('source', 'settings');
        if (!in_array($source, ['settings', 'meetings'], true)) {
            $source = 'settings';
        }

        $fallback = ($user->usertype === 'faculty')
            ? 'faculty.meetings.index'
            : (($source === 'meetings') ? 'admin.meetings.index' : 'admin.settings.google');

        if (!GoogleCalendarService::isConfigured()) {
            return redirect()->route($fallback)->with(
                'error',
                'Google Client ID and Client Secret are not configured yet. Please configure them below.'
            );
        }

        $oauthNonce = bin2hex(random_bytes(16));
        session([
            'google_oauth_state'  => $oauthNonce,
            'google_oauth_source' => $source,
        ]);

        $authUrl = $this->calendarService->getAuthUrl($oauthNonce);

        return redirect()->away($authUrl);
    }

    /**
     * Handle the OAuth callback from Google.
     */
    public function handleCallback(Request $request)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->usertype, ['admin', 'faculty'], true)) {
            abort(403, 'Unauthorized access.');
        }

        $expectedNonce = (string) session()->pull('google_oauth_state', '');
        $source = (string) session()->pull('google_oauth_source', 'settings');
        $returnedState = (string) $request->query('state', '');

        $fallbackRoute = ($user->usertype === 'faculty')
            ? 'faculty.meetings.index'
            : (($source === 'meetings') ? 'admin.meetings.index' : 'admin.settings.google');

        if (empty($expectedNonce) || empty($returnedState) || !hash_equals($expectedNonce, $returnedState)) {
            return redirect()->route($fallbackRoute)->with(
                'error',
                'Invalid or expired OAuth state parameter. Please try connecting again.'
            );
        }

        if ($request->has('error')) {
            $error = $request->query('error');
            return redirect()->route($fallbackRoute)->with(
                'error',
                "Google authorization failed or was cancelled ({$error})."
            );
        }

        $code = $request->query('code');
        if (!$code) {
            return redirect()->route($fallbackRoute)->with('error', 'No authorization code returned from Google.');
        }

        $result = $this->calendarService->handleCallback($code, Auth::id(), $user->isAdmin());

        if (!$result['success']) {
            return redirect()->route($fallbackRoute)->with(
                'error',
                'Failed to connect Google account: ' . ($result['error'] ?? 'Unknown error')
            );
        }

        $account = $result['account'];

        if ($user->usertype === 'faculty') {
            $targetRoute = 'faculty.meetings.index';
        } elseif ($source === 'meetings') {
            $targetRoute = 'admin.meetings.index';
        } else {
            $targetRoute = 'admin.settings.google';
        }

        return redirect()->route($targetRoute)->with(
            'success',
            "Google Account ({$account->email}) connected successfully! You can now generate real Google Meet rooms automatically."
        );
    }

    /**
     * Disconnect Google Account (Admin only).
     */
    public function disconnect(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        GoogleAccount::truncate();

        return back()->with('success', 'Google Account disconnected successfully.');
    }

    /**
     * Save Google API Credentials to .env file (Admin only).
     */
    public function saveCredentials(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'google_client_id'     => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9._-]+$/'],
            'google_client_secret' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9._-]+$/'],
        ]);

        $clientId = trim($request->input('google_client_id'));
        $clientSecret = trim($request->input('google_client_secret'));

        $appUrl = rtrim((string) config('app.url'), '/');
        $redirectUri = $appUrl !== '' ? ($appUrl . '/google/callback') : url('/google/callback');

        $this->updateEnv([
            'GOOGLE_CLIENT_ID'     => $clientId,
            'GOOGLE_CLIENT_SECRET' => $clientSecret,
            'GOOGLE_REDIRECT_URI'  => $redirectUri,
        ]);

        return back()->with('success', 'Google API credentials updated successfully! You can now click "Connect Google Account".');
    }

    /**
     * Helper to write keys into .env file safely.
     */
    protected function updateEnv(array $data): void
    {
        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            return;
        }

        $content = File::get($envPath);

        foreach ($data as $key => $val) {
            // Strip newlines, quotes, and dollar signs to prevent .env injection / variable expansion
            $safeVal = str_replace(["\r", "\n", '"', "'", '$'], '', (string) $val);
            $pattern = "/^{$key}=.*/m";
            if (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, "{$key}=\"{$safeVal}\"", $content);
            } else {
                $content .= "\n{$key}=\"{$safeVal}\"";
            }
        }

        File::put($envPath, $content);
    }
}
