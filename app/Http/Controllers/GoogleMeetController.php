<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Faculty;
use App\Models\GoogleAccount;
use App\Models\GoogleMeetLink;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use App\Services\GoogleCalendarService;
use App\Services\GoogleMeetService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GoogleMeetController extends Controller
{
    /**
     * Secure direct join entry point. Enforces strict role-based access control and registered email verification.
     */
    public function join($id)
    {
        $user = Auth::user();
        if (!$user) {
            abort(401, 'Please sign in to access your Google Meet classroom session.');
        }

        $link = is_numeric($id)
            ? GoogleMeetLink::with(['faculty.user', 'studentDetail', 'tuitionSubject.studentDetail', 'batch'])->findOrFail($id)
            : GoogleMeetLink::with(['faculty.user', 'studentDetail', 'tuitionSubject.studentDetail', 'batch'])->where('meet_code', $id)->firstOrFail();

        // Strict role & enrollment check
        if (!$link->canBeAccessedBy($user)) {
            abort(403, 'Access denied. You are not enrolled in or assigned to this Google Meet classroom session. Only the registered student and assigned faculty can enter.');
        }

        if (!$link->isReal()) {
            return back()->with('error', 'The Google Meet link for this classroom has not been generated yet. Please contact your instructor or administrator.');
        }

        if ($link->isExpired()) {
            return back()->with('error', 'This Google Meet classroom session validity has expired. Please contact your instructor or administrator to renew access.');
        }

        $url = $link->meet_link;

        // Resolve exact registered Google email to enforce single-profile sign-in (authuser)
        $targetEmail = $user->email;
        if ($user->usertype === 'student') {
            $studentDetail = StudentDetail::whereHas('studentAuth', fn($q) => $q->where('user_id', $user->id))->first()
                ?: StudentDetail::where('email', $user->email)->orWhere('enrollment_number', $user->name)->first();

            if ($studentDetail && !empty($studentDetail->email) && filter_var($studentDetail->email, FILTER_VALIDATE_EMAIL)) {
                $targetEmail = strtolower(trim($studentDetail->email));
            }
        } elseif ($user->usertype === 'faculty') {
            $faculty = Faculty::where('user_id', $user->id)->first();
            $facEmail = $faculty?->user?->email ?: $faculty?->email;
            if (!empty($facEmail) && filter_var($facEmail, FILTER_VALIDATE_EMAIL)) {
                $targetEmail = strtolower(trim($facEmail));
            }
        }

        // Direct Google Meet to open under the exact registered profile
        if (!empty($targetEmail)) {
            $sep = str_contains($url, '?') ? '&' : '?';
            $url .= $sep . 'authuser=' . urlencode($targetEmail);
        }

        return redirect()->away($url);
    }

    // ========================================================
    // FACULTY SIDE
    // ========================================================

    /**
     * Display all Google Meet classrooms assigned to the logged-in faculty.
     */
    public function facultyIndex(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->first();

        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Faculty profile not found.');
        }

        $query = GoogleMeetLink::where('faculty_id', $faculty->id)
            ->with(['studentDetail', 'batch.tuitionSubjects', 'tuitionSubject']);

        // Type filter: 'all', 'batch', 'one_to_one'
        $type = $request->query('type', 'all');
        if ($type === 'batch') {
            $query->where('meeting_type', 'batch');
        } elseif ($type === 'one_to_one') {
            $query->where('meeting_type', 'one_to_one');
        }

        // Search filter
        if ($request->filled('search')) {
            $search = trim($request->query('search'));
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('meet_code', 'like', "%{$search}%")
                  ->orWhere('curriculum', 'like', "%{$search}%")
                  ->orWhereHas('batch', fn($bq) => $bq->where('batch_name', 'like', "%{$search}%")->orWhere('batch_code', 'like', "%{$search}%"))
                  ->orWhereHas('studentDetail', fn($sq) => $sq->where('student_name', 'like', "%{$search}%")->orWhere('enrollment_number', 'like', "%{$search}%"));
            });
        }

        $allLinks = (clone $query)->latest()->get();
        $links = $query->latest()->paginate(12)->withQueryString();

        $counts = [
            'total'      => GoogleMeetLink::where('faculty_id', $faculty->id)->count(),
            'real'       => GoogleMeetLink::where('faculty_id', $faculty->id)->real()->count(),
            'pending'    => GoogleMeetLink::where('faculty_id', $faculty->id)->pending()->count(),
            'batch'      => GoogleMeetLink::where('faculty_id', $faculty->id)->where('meeting_type', 'batch')->count(),
            'one_to_one' => GoogleMeetLink::where('faculty_id', $faculty->id)->where('meeting_type', 'one_to_one')->count(),
            'expiring'   => GoogleMeetLink::where('faculty_id', $faculty->id)
                                ->where('status', 'active')
                                ->where('valid_until', '<=', Carbon::now()->addDays(30))
                                ->count(),
        ];

        $connectedGoogleAccount = GoogleAccount::where('is_default', true)->first() ?: GoogleAccount::latest()->first();
        $isGoogleConfigured = GoogleCalendarService::isConfigured();

        return view('faculty.meetings.index', compact('faculty', 'links', 'counts', 'type', 'connectedGoogleAccount', 'isGoogleConfigured'));
    }

    /**
     * Faculty generates an authentic Google Meet room using Google Calendar API.
     */
    public function facultyGenerateReal(Request $request, $id)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();
        $link = GoogleMeetLink::where('faculty_id', $faculty->id)->findOrFail($id);

        if (!GoogleMeetService::hasConnectedGoogleAccount()) {
            return back()->with('error', 'No Google Account is connected. Please connect a Google account or enter a meeting link.');
        }

        $res = GoogleMeetService::generateRealForLink($link);

        if (!$res['success']) {
            return back()->with('error', 'Google Meet generation failed: ' . ($res['error'] ?? 'Unknown error'));
        }

        return back()->with('success', "Authentic Google Meet classroom generated successfully: {$res['meet_link']}");
    }

    /**
     * Faculty manually sets or updates their Google Meet link.
     */
    public function facultyUpdateLink(Request $request, $id)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();
        $link = GoogleMeetLink::where('faculty_id', $faculty->id)->findOrFail($id);

        $request->validate([
            'meet_link' => ['required', 'string', 'max:255'],
        ]);

        $norm = GoogleMeetService::normalizeMeetUrl($request->input('meet_link'));
        if (empty($norm['link'])) {
            return back()->with('error', 'Invalid Google Meet URL. Please provide a valid meeting link (e.g. https://meet.google.com/xxx-yyyy-zzz).');
        }

        $link->update([
            'meet_link' => $norm['link'],
            'meet_code' => $norm['code'],
            'is_real'   => true,
            'status'    => 'active',
        ]);

        return back()->with('success', 'Google Meet classroom link updated successfully.');
    }

    /**
     * Faculty renews validity of their assigned meeting link (6 or 12 months).
     */
    public function facultyRenew(Request $request, $id)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $link = GoogleMeetLink::where('faculty_id', $faculty->id)->findOrFail($id);

        $request->validate([
            'validity_months' => ['required', 'in:6,12'],
        ]);

        $months = (int) $request->input('validity_months');
        GoogleMeetService::renewValidity($link, $months);

        return back()->with('success', "Google Meet classroom link renewed successfully for {$months} months.");
    }

    /**
     * Faculty regenerates their assigned meeting link with a fresh code.
     */
    public function facultyRegenerate(Request $request, $id)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $link = GoogleMeetLink::where('faculty_id', $faculty->id)->findOrFail($id);

        $request->validate([
            'validity_months' => ['nullable', 'in:6,12'],
        ]);

        $months = (int) ($request->input('validity_months') ?: ($link->validity_months ?: 12));
        $res = GoogleMeetService::regenerateLink($link, $months);

        if (!$res['success']) {
            return back()->with('error', 'Google Meet regeneration failed: ' . ($res['error'] ?? 'Unknown error'));
        }

        return back()->with('success', "Authentic Google Meet classroom refreshed successfully: {$res['meet_link']}");
    }

    // ========================================================
    // STUDENT SIDE
    // ========================================================

    /**
     * Display all assigned Google Meet classrooms for the logged-in student.
     */
    public function studentIndex(Request $request)
    {
        $user = Auth::user();

        $studentDetail = StudentDetail::whereHas('studentAuth', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->first();

        if (!$studentDetail) {
            $studentDetail = StudentDetail::where('email', $user->email)
                ->orWhere('enrollment_number', $user->name)
                ->first();
        }

        if (!$studentDetail) {
            return redirect()->route('student.dashboard')->with('error', 'Student profile record not found.');
        }

        $allLinks = $studentDetail->getAllAssignedMeetLinks();

        $batchLinks = $allLinks->where('meeting_type', 'batch')->values();
        $oneToOneLinks = $allLinks->where('meeting_type', 'one_to_one')->values();

        return view('students.meetings.index', compact('studentDetail', 'allLinks', 'batchLinks', 'oneToOneLinks', 'user'));
    }

    // ========================================================
    // ADMIN SIDE
    // ========================================================

    /**
     * Admin view of all Google Meet links across the institute.
     */
    public function adminIndex(Request $request)
    {
        // Automatically ensure all active batches & tuitions have designated link records
        try {
            GoogleMeetService::provisionMissingLinks();
        } catch (\Throwable $e) {
            // Non-blocking fallback
        }

        $baseQuery = GoogleMeetLink::with(['faculty.user', 'studentDetail', 'batch']);

        // Filter by Type
        if ($request->filled('type') && in_array($request->type, ['batch', 'one_to_one'])) {
            $baseQuery->where('meeting_type', $request->type);
        }

        // Filter by Status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $baseQuery->active();
            } elseif ($request->status === 'expired') {
                $baseQuery->where(function ($q) {
                    $q->where('status', 'expired')
                      ->orWhere('valid_until', '<', Carbon::now());
                });
            } elseif ($request->status === 'expiring_soon') {
                $baseQuery->where('status', 'active')
                      ->where('valid_until', '>=', Carbon::now())
                      ->where('valid_until', '<=', Carbon::now()->addDays(30));
            }
        }

        // Filter by Faculty
        if ($request->filled('faculty_id')) {
            $baseQuery->where('faculty_id', $request->faculty_id);
        }

        // Search
        if ($request->filled('search')) {
            $search = trim($request->search);
            $baseQuery->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('meet_code', 'like', "%{$search}%")
                  ->orWhere('meet_link', 'like', "%{$search}%")
                  ->orWhere('curriculum', 'like', "%{$search}%")
                  ->orWhereHas('faculty.user', fn($fq) => $fq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('studentDetail', fn($sq) => $sq->where('student_name', 'like', "%{$search}%")->orWhere('enrollment_number', 'like', "%{$search}%"))
                  ->orWhereHas('batch', fn($bq) => $bq->where('batch_name', 'like', "%{$search}%")->orWhere('batch_code', 'like', "%{$search}%"));
            });
        }

        // Split into Generated (Real authentic links) and Non-Generated (Pending)
        $generatedQuery = (clone $baseQuery)->real();
        $nonGeneratedQuery = (clone $baseQuery)->pending();

        $generatedLinks = $generatedQuery->latest()->paginate(15, ['*'], 'generated_page')->withQueryString();
        $nonGeneratedLinks = $nonGeneratedQuery->latest()->paginate(15, ['*'], 'non_generated_page')->withQueryString();
        $links = $baseQuery->latest()->paginate(15, ['*'], 'page')->withQueryString();

        $activeTab = $request->query('tab', 'generated');
        if ($request->has('non_generated_page') && !$request->has('tab')) {
            $activeTab = 'non_generated';
        }

        $stats = [
            'total'         => GoogleMeetLink::count(),
            'real'          => GoogleMeetLink::real()->count(),
            'pending'       => GoogleMeetLink::pending()->count(),
            'batch'         => GoogleMeetLink::where('meeting_type', 'batch')->count(),
            'one_to_one'    => GoogleMeetLink::where('meeting_type', 'one_to_one')->count(),
            'active'        => GoogleMeetLink::active()->count(),
            'expiring_soon' => GoogleMeetLink::where('status', 'active')
                                ->where('valid_until', '>=', Carbon::now())
                                ->where('valid_until', '<=', Carbon::now()->addDays(30))
                                ->count(),
        ];

        $faculties = Faculty::with('user')->get();
        $batches = Batch::orderBy('batch_name')->get();

        $connectedGoogleAccount = GoogleAccount::where('is_default', true)->first() ?: GoogleAccount::latest()->first();
        $isGoogleConfigured = GoogleCalendarService::isConfigured();

        return view('admin.meetings.index', compact(
            'generatedLinks',
            'nonGeneratedLinks',
            'links',
            'activeTab',
            'stats',
            'faculties',
            'batches',
            'connectedGoogleAccount',
            'isGoogleConfigured'
        ));
    }

    /**
     * Admin generates authentic Google Meet room using Google Calendar API.
     */
    public function adminGenerateReal(Request $request, $id)
    {
        $link = GoogleMeetLink::findOrFail($id);

        if (!GoogleMeetService::hasConnectedGoogleAccount()) {
            return back()->with('error', 'No Google Account is connected yet. Please click "Connect Google Account" first.');
        }

        $res = GoogleMeetService::generateRealForLink($link);

        if (!$res['success']) {
            return back()->with('error', 'Google Meet generation failed: ' . ($res['error'] ?? 'Unknown error'));
        }

        return back()->with('success', "Google Meet link generated successfully: {$res['meet_link']}");
    }

    /**
     * Admin generates Google Meet rooms for all pending links in 1 click.
     */
    public function adminGenerateAllReal(Request $request)
    {
        if (!GoogleMeetService::hasConnectedGoogleAccount()) {
            return back()->with('error', 'No Google Account is connected yet. Please click "Connect Google Account" first.');
        }

        $res = GoogleMeetService::generateRealForAllPending();

        if (!$res['success']) {
            return back()->with('error', $res['error'] ?? 'Batch generation failed.');
        }

        $msg = "Generated Google Meet links for {$res['generated']} pending classroom(s).";
        if ($res['failed'] > 0) {
            $msg .= " ({$res['failed']} failed)";
        }

        return back()->with('success', $msg);
    }

    /**
     * Admin creates or updates custom Google Meet link for a batch.
     */
    public function adminBatchSave(Request $request, $batchId)
    {
        $batch = Batch::findOrFail($batchId);

        $request->validate([
            'custom_link'     => ['nullable', 'string', 'max:255'],
            'validity_months' => ['required', 'in:6,12'],
        ]);

        $validityMonths = (int) $request->input('validity_months');
        $customLink = $request->input('custom_link');

        GoogleMeetService::getOrCreateForBatch($batch, $validityMonths, $customLink, Auth::id());

        return back()->with('success', "Google Meet classroom link configured for batch {$batch->batch_code}.");
    }

    /**
     * Admin creates or updates custom Google Meet link for a 1-on-1 tuition.
     */
    public function adminTuitionSave(Request $request, $tuitionId)
    {
        $tuition = TuitionSubject::findOrFail($tuitionId);

        $request->validate([
            'custom_link'     => ['nullable', 'string', 'max:255'],
            'validity_months' => ['required', 'in:6,12'],
        ]);

        $validityMonths = (int) $request->input('validity_months');
        $customLink = $request->input('custom_link');

        GoogleMeetService::getOrCreateForTuitionSubject($tuition, $validityMonths, $customLink, Auth::id());

        return back()->with('success', "Google Meet classroom link configured for tuition {$tuition->subjects}.");
    }

    /**
     * Admin renews validity for any link.
     */
    public function adminRenew(Request $request, $id)
    {
        $link = GoogleMeetLink::findOrFail($id);

        $request->validate([
            'validity_months' => ['required', 'in:6,12'],
        ]);

        $months = (int) $request->input('validity_months');
        GoogleMeetService::renewValidity($link, $months);

        return back()->with('success', "Google Meet classroom validity renewed for {$months} months.");
    }

    /**
     * Admin regenerates meeting link code.
     */
    public function adminRegenerate(Request $request, $id)
    {
        $link = GoogleMeetLink::findOrFail($id);

        $request->validate([
            'validity_months' => ['nullable', 'in:6,12'],
        ]);

        $months = (int) ($request->input('validity_months') ?: ($link->validity_months ?: 12));
        $res = GoogleMeetService::regenerateLink($link, $months);

        if (!$res['success']) {
            return back()->with('error', 'Google Meet generation failed: ' . ($res['error'] ?? 'Unknown error'));
        }

        return back()->with('success', "Authentic Google Meet classroom link refreshed successfully: {$res['meet_link']}");
    }

    /**
     * Faculty synchronizes registered attendees with Google Calendar event.
     */
    public function facultySyncAttendees(Request $request, $id)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();
        $link = GoogleMeetLink::where('faculty_id', $faculty->id)->findOrFail($id);

        if (!$link->google_event_id) {
            return back()->with('error', 'This classroom does not have an active Google Calendar event. Please click "1-Click Generate Real Google Meet" first.');
        }

        $res = GoogleMeetService::syncScheduleForLink($link, false);

        if (!$res['success']) {
            return back()->with('error', 'Calendar synchronization failed: ' . ($res['error'] ?? 'Unknown error'));
        }

        $count = count($res['attendees']['student_emails'] ?? []) + (!empty($res['attendees']['faculty_email']) ? 1 : 0);
        return back()->with('success', "Google Calendar schedule, invite, and 30-minute reminder synchronized! ({$count} authorized attendees).");
    }

    /**
     * Admin synchronizes schedule and registered attendees with Google Calendar event.
     */
    public function adminSyncAttendees(Request $request, $id)
    {
        $link = GoogleMeetLink::findOrFail($id);

        if (!$link->google_event_id) {
            return back()->with('error', 'This classroom does not have an active Google Calendar event.');
        }

        $res = GoogleMeetService::syncScheduleForLink($link, false);

        if (!$res['success']) {
            return back()->with('error', 'Calendar synchronization failed: ' . ($res['error'] ?? 'Unknown error'));
        }

        $count = count($res['attendees']['student_emails'] ?? []) + (!empty($res['attendees']['faculty_email']) ? 1 : 0);
        return back()->with('success', "Google Calendar schedule, invite, and 30-minute reminder synchronized! ({$count} authorized attendees).");
    }

    /**
     * Admin synchronizes schedules, demo events, and registered attendees across all Google Calendar events,
     * and cleans up legacy 365-day daily events.
     */
    public function adminSyncAllAttendees(Request $request)
    {
        if (!GoogleMeetService::hasConnectedGoogleAccount()) {
            return back()->with('error', 'No Google Account is connected yet. Please connect a Google account first.');
        }

        $res = GoogleMeetService::resyncAllCalendarEvents(true, false);

        if (!$res['success']) {
            return back()->with('error', $res['error'] ?? 'Synchronization failed.');
        }

        $msg = "Google Calendars synchronized! Classrooms updated: {$res['links_synced']}, Demos updated: {$res['demos_synced']}";
        if (($res['links_cancelled'] + $res['demos_removed'] + $res['orphans_deleted']) > 0) {
            $cleaned = $res['links_cancelled'] + $res['demos_removed'] + $res['orphans_deleted'];
            $msg .= ", Legacy/inactive daily events removed: {$cleaned}";
        }
        $msg .= '.';
        if ($res['links_failed'] > 0) {
            $msg .= " ({$res['links_failed']} failed to sync).";
        }

        return back()->with('success', $msg);
    }

    /**
     * Admin deletes a meeting link.
     */
    public function adminDestroy($id)
    {
        $link = GoogleMeetLink::findOrFail($id);
        // Clean up Google Calendar event to stop daily alerts for all attendees
        GoogleMeetService::cancelCalendarEventForLink($link);
        $link->delete();

        return back()->with('success', 'Google Meet classroom link and calendar event deleted successfully.');
    }
}
