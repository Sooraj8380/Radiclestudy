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
        $source = $request->query('source', 'settings');

        if (!GoogleCalendarService::isConfigured()) {
            $fallback = ($source === 'meetings') ? 'admin.meetings.index' : 'admin.settings.google';
            return redirect()->route($fallback)->with(
                'error',
                'Google Client ID and Client Secret are not configured yet. Please configure them below.'
            );
        }

        $authUrl = $this->calendarService->getAuthUrl($source);

        return redirect()->away($authUrl);
    }

    /**
     * Handle the OAuth callback from Google.
     */
    public function handleCallback(Request $request)
    {
        $state = $request->query('state', 'settings');
        $fallbackRoute = ($state === 'meetings') ? 'admin.meetings.index' : 'admin.settings.google';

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

        $result = $this->calendarService->handleCallback($code, Auth::id());

        if (!$result['success']) {
            return redirect()->route($fallbackRoute)->with(
                'error',
                'Failed to connect Google account: ' . ($result['error'] ?? 'Unknown error')
            );
        }

        $account = $result['account'];
        $user = Auth::user();

        if ($user && $user->usertype === 'faculty') {
            $targetRoute = 'faculty.meetings.index';
        } elseif ($state === 'meetings') {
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
     * Disconnect Google Account.
     */
    public function disconnect(Request $request)
    {
        GoogleAccount::truncate();

        return back()->with('success', 'Google Account disconnected successfully.');
    }

    /**
     * Save Google API Credentials to .env file.
     */
    public function saveCredentials(Request $request)
    {
        $request->validate([
            'google_client_id'     => ['required', 'string'],
            'google_client_secret' => ['required', 'string'],
        ]);

        $clientId = trim($request->input('google_client_id'));
        $clientSecret = trim($request->input('google_client_secret'));

        $this->updateEnv([
            'GOOGLE_CLIENT_ID'     => $clientId,
            'GOOGLE_CLIENT_SECRET' => $clientSecret,
            'GOOGLE_REDIRECT_URI'  => url('/google/callback'),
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
            $pattern = "/^{$key}=.*/m";
            if (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, "{$key}=\"{$val}\"", $content);
            } else {
                $content .= "\n{$key}=\"{$val}\"";
            }
        }

        File::put($envPath, $content);
    }
}
