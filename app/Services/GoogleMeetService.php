<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Faculty;
use App\Models\GoogleAccount;
use App\Models\GoogleMeetLink;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use Carbon\Carbon;
use Illuminate\Support\Str;

class GoogleMeetService
{
    /**
     * Check if a Google account is currently connected for automated API generation.
     */
    public static function hasConnectedGoogleAccount(): bool
    {
        return GoogleAccount::where('is_default', true)->exists() || GoogleAccount::exists();
    }

    /**
     * Get the preferred Google Account for a faculty or fallback to system default.
     * If the faculty has connected their personal Google account, they become the native
     * Host/Organizer in Google Meet (auto-admit themselves + full admin control).
     *
     * @param Faculty|int|null $faculty
     * @return GoogleAccount|null
     */
    public static function getPreferredAccountForFaculty($faculty = null): ?GoogleAccount
    {
        if (is_numeric($faculty)) {
            $faculty = Faculty::find((int) $faculty);
        }

        if ($faculty instanceof Faculty && $faculty->user_id) {
            $facultyAccount = GoogleAccount::where('user_id', $faculty->user_id)->first();
            if ($facultyAccount) {
                return $facultyAccount;
            }
        }

        return GoogleAccount::where('is_default', true)->first() ?: GoogleAccount::latest()->first();
    }

    /**
     * Alias for getPreferredAccountForFaculty for convenient retrieval by faculty ID or instance.
     *
     * @param Faculty|int|null $faculty
     * @return GoogleAccount|null
     */
    public static function getAccountForFaculty($faculty = null): ?GoogleAccount
    {
        return self::getPreferredAccountForFaculty($faculty);
    }

    /**
     * Collect the assigned faculty email and all registered student emails for a given entity (Batch, TuitionSubject, or GoogleMeetLink).
     */
    public static function collectAttendeesForEntity($entity): array
    {
        $facultyEmail = null;
        $studentEmails = [];

        if ($entity instanceof Batch) {
            $facultyEmail = $entity->faculty?->user?->email ?: $entity->faculty?->email;

            // 1. Direct batch_students pivot with student_details
            $emails1 = \DB::table('batch_students')
                ->join('student_details', 'batch_students.student_detail_id', '=', 'student_details.id')
                ->where('batch_students.batch_id', $entity->id)
                ->whereNotNull('student_details.email')
                ->pluck('student_details.email')
                ->all();

            // 2. Via tuition_subjects assigned to this batch
            $emails2 = \DB::table('batch_students')
                ->join('tuition_subjects', 'batch_students.tuition_subject_id', '=', 'tuition_subjects.id')
                ->join('student_details', 'tuition_subjects.student_detail_id', '=', 'student_details.id')
                ->where('batch_students.batch_id', $entity->id)
                ->whereNotNull('student_details.email')
                ->pluck('student_details.email')
                ->all();

            foreach (array_merge($emails1, $emails2) as $em) {
                $clean = strtolower(trim((string)$em));
                if (filter_var($clean, FILTER_VALIDATE_EMAIL)) {
                    $studentEmails[] = $clean;
                }
            }
        } elseif ($entity instanceof TuitionSubject) {
            $facultyEmail = $entity->faculty?->user?->email ?: $entity->faculty?->email;

            $student = $entity->studentDetail ?: $entity->application?->studentDetail;
            if (!$student && $entity->student_detail_id) {
                $student = StudentDetail::find($entity->student_detail_id);
            }

            $email = $student?->email ?: $student?->user?->email;
            if ($email && filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
                $studentEmails[] = strtolower(trim($email));
            }
        } elseif ($entity instanceof GoogleMeetLink) {
            if ($entity->meeting_type === 'batch' && $entity->batch_id) {
                $batch = $entity->batch ?: Batch::with(['faculty.user'])->find($entity->batch_id);
                if ($batch) {
                    return self::collectAttendeesForEntity($batch);
                }
            } elseif ($entity->meeting_type === 'one_to_one') {
                if ($entity->tuition_subject_id) {
                    $tuition = $entity->tuitionSubject ?: TuitionSubject::with(['faculty.user', 'studentDetail'])->find($entity->tuition_subject_id);
                    if ($tuition) {
                        return self::collectAttendeesForEntity($tuition);
                    }
                }
                
                $facultyEmail = $entity->faculty?->user?->email ?: $entity->faculty?->email;
                $student = $entity->studentDetail ?: ($entity->student_detail_id ? StudentDetail::find($entity->student_detail_id) : null);
                $email = $student?->email ?: $student?->user?->email;
                if ($email && filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
                    $studentEmails[] = strtolower(trim($email));
                }
            }
        }

        if (!empty($facultyEmail)) {
            $facultyEmail = strtolower(trim($facultyEmail));
        }

        return [
            'faculty_email'  => $facultyEmail,
            'student_emails' => array_values(array_unique(array_filter($studentEmails))),
        ];
    }

    /**
     * Generate a unique, collision-free Google Meet code in the standard xxx-yyyy-zzz format.
     */
    public static function generateMeetCode(): string
    {
        $characters = 'abcdefghijklmnopqrstuvwxyz';
        $maxAttempts = 50;

        for ($i = 0; $i < $maxAttempts; $i++) {
            $part1 = substr(str_shuffle($characters), 0, 3);
            $part2 = substr(str_shuffle($characters), 0, 4);
            $part3 = substr(str_shuffle($characters), 0, 3);
            $code = "{$part1}-{$part2}-{$part3}";

            // Ensure uniqueness across database
            if (!GoogleMeetLink::where('meet_code', $code)->exists()) {
                return $code;
            }
        }

        // Fallback with timestamp randomness if collisions happen
        return Str::lower(Str::random(3)) . '-' . Str::lower(Str::random(4)) . '-' . Str::lower(Str::random(3));
    }

    /**
     * Generate full Google Meet URL from a meet code or new unique code.
     */
    public static function generateMeetUrl(?string $code = null): string
    {
        $code = $code ?: self::generateMeetCode();
        return "https://meet.google.com/{$code}";
    }

    /**
     * Normalize any Google Meet link or code entered by admin/faculty.
     * Accepts:
     * - "abc-defg-hij" -> "https://meet.google.com/abc-defg-hij"
     * - "meet.google.com/abc-defg-hij" -> "https://meet.google.com/abc-defg-hij"
     * - "https://meet.google.com/abc-defg-hij" -> "https://meet.google.com/abc-defg-hij"
     */
    public static function normalizeMeetUrl(?string $input): array
    {
        if (empty($input)) {
            return ['code' => null, 'link' => null];
        }

        $clean = trim($input);
        
        // Remove trailing slashes and query strings
        $clean = preg_replace('/(\?.*)$/', '', $clean);
        $clean = rtrim($clean, '/');

        if (preg_match('/meet\.google\.com\/([a-z0-9\-]+)/i', $clean, $matches)) {
            $code = strtolower(trim($matches[1]));
            return [
                'code' => $code,
                'link' => "https://meet.google.com/{$code}",
            ];
        }

        // If user entered only the code (e.g. abc-defg-hij)
        $codeClean = strtolower(preg_replace('/[^a-z0-9\-]/i', '', $clean));
        if (strlen($codeClean) >= 9) {
            return [
                'code' => $codeClean,
                'link' => "https://meet.google.com/{$codeClean}",
            ];
        }

        return [
            'code' => null,
            'link' => null,
        ];
    }

    /**
     * Retrieve or create a persistent, reusable Google Meet link for a Batch.
     * Enforces:
     * - One unique link record per batch and subject.
     * - Real authentic Google Meet link generated via Google Calendar API with faculty and student attendees.
     * - Auto-admission for faculty (host) and knock/admin control for registered students.
     */
    public static function getOrCreateForBatch(
        Batch $batch,
        int $validityMonths = 12,
        ?string $customLink = null,
        ?int $createdBy = null
    ): GoogleMeetLink {
        // 1. Look for existing link mapped to this batch
        $existing = GoogleMeetLink::where('batch_id', $batch->id)->first();

        if ($existing) {
            // If custom link provided, update it
            if (!empty($customLink)) {
                $norm = self::normalizeMeetUrl($customLink);
                if (!empty($norm['link'])) {
                    $existing->update([
                        'meet_code'       => $norm['code'],
                        'meet_link'       => $norm['link'],
                        'is_real'         => true,
                        'faculty_id'      => $batch->faculty_id,
                        'subject'         => $batch->subject,
                        'curriculum'      => $batch->curriculum,
                        'grade'           => $batch->grade,
                        'validity_months' => $validityMonths,
                        'valid_until'     => Carbon::now()->addMonths($validityMonths),
                        'status'          => 'active',
                    ]);
                }
            } elseif ($existing->isExpired() && $existing->isReal()) {
                // If expired, auto-renew if accessing active batch
                $existing->update([
                    'valid_until' => Carbon::now()->addMonths($existing->validity_months ?: $validityMonths),
                    'status'      => 'active',
                ]);
            }

            // Sync attendees if link has Google Calendar event
            if ($existing->google_event_id && self::hasConnectedGoogleAccount()) {
                self::syncAttendeesForLink($existing);
            }

            return $existing;
        }

        // 2. Create new persistent link
        $code = null;
        $link = null;
        $eventId = null;
        $isReal = false;

        if (!empty($customLink)) {
            $norm = self::normalizeMeetUrl($customLink);
            if (!empty($norm['link'])) {
                $code = $norm['code'];
                $link = $norm['link'];
                $isReal = true;
            }
        } elseif (self::hasConnectedGoogleAccount()) {
            // Auto-generate authentic room via Google Calendar API with faculty & student attendees
            try {
                $calendarService = new GoogleCalendarService();
                $title = "{$batch->batch_name} - {$batch->subject}";
                $attendees = self::collectAttendeesForEntity($batch);
                $account = self::getPreferredAccountForFaculty($batch->faculty);

                $apiRes = $calendarService->createGoogleMeetRoom(
                    $title,
                    "Radicle Study Batch Classroom: {$batch->batch_name} ({$batch->batch_code}) - {$batch->subject}",
                    $attendees['faculty_email'],
                    $attendees['student_emails'],
                    $account
                );

                if (!empty($apiRes['success'])) {
                    $code = $apiRes['meet_code'];
                    $link = $apiRes['meet_link'];
                    $eventId = $apiRes['event_id'] ?? null;
                    $isReal = true;
                }
            } catch (\Throwable $e) {
                // Graceful fallback: record remains pending real generation
            }
        }

        $now = Carbon::now();
        $validUntil = (clone $now)->addMonths(in_array($validityMonths, [6, 12]) ? $validityMonths : 12);

        return GoogleMeetLink::create([
            'meeting_type'       => 'batch',
            'meet_code'          => $code,
            'meet_link'          => $link,
            'is_real'            => $isReal,
            'google_event_id'    => $eventId,
            'faculty_id'         => $batch->faculty_id,
            'batch_id'           => $batch->id,
            'tuition_subject_id' => null,
            'student_detail_id'  => null,
            'subject'            => $batch->subject ?: 'General',
            'curriculum'         => $batch->curriculum,
            'grade'              => $batch->grade,
            'validity_months'    => $validityMonths,
            'valid_from'         => $now,
            'valid_until'        => $validUntil,
            'status'             => 'active',
            'created_by'         => $createdBy,
            'notes'              => "Batch Classroom: {$batch->batch_name} ({$batch->batch_code})",
        ]);
    }

    /**
     * Retrieve or create a persistent, reusable Google Meet link for a One-to-One Tuition.
     * Enforces:
     * - Unique link per Student-Faculty-Subject combination.
     * - Real authentic Google Meet link generated via Google Calendar API with faculty and student attendees.
     */
    public static function getOrCreateForTuitionSubject(
        TuitionSubject $tuitionSubject,
        int $validityMonths = 12,
        ?string $customLink = null,
        ?int $createdBy = null
    ): GoogleMeetLink {
        // 1. Check if link already exists for this tuition subject ID
        $existing = GoogleMeetLink::where('tuition_subject_id', $tuitionSubject->id)->first();

        // 2. Check by student-faculty-subject combination if not found by tuition_subject_id
        if (!$existing && $tuitionSubject->student_detail_id && $tuitionSubject->faculty_id) {
            $existing = GoogleMeetLink::where('student_detail_id', $tuitionSubject->student_detail_id)
                ->where('faculty_id', $tuitionSubject->faculty_id)
                ->where('subject', $tuitionSubject->subjects)
                ->where('meeting_type', 'one_to_one')
                ->first();

            if ($existing) {
                // Link it to this tuition subject
                $existing->update(['tuition_subject_id' => $tuitionSubject->id]);
            }
        }

        if ($existing) {
            if (!empty($customLink)) {
                $norm = self::normalizeMeetUrl($customLink);
                if (!empty($norm['link'])) {
                    $existing->update([
                        'meet_code'          => $norm['code'],
                        'meet_link'          => $norm['link'],
                        'is_real'            => true,
                        'faculty_id'         => $tuitionSubject->faculty_id,
                        'student_detail_id'  => $tuitionSubject->student_detail_id,
                        'tuition_subject_id' => $tuitionSubject->id,
                        'subject'            => $tuitionSubject->subjects,
                        'curriculum'         => $tuitionSubject->curriculum,
                        'grade'              => $tuitionSubject->grade,
                        'validity_months'    => $validityMonths,
                        'valid_until'        => Carbon::now()->addMonths($validityMonths),
                        'status'             => 'active',
                    ]);
                }
            } elseif ($existing->isExpired() && $existing->isReal()) {
                $existing->update([
                    'valid_until' => Carbon::now()->addMonths($existing->validity_months ?: $validityMonths),
                    'status'      => 'active',
                ]);
            }

            // Sync attendees if link has Google Calendar event
            if ($existing->google_event_id && self::hasConnectedGoogleAccount()) {
                self::syncAttendeesForLink($existing);
            }

            return $existing;
        }

        // 3. Create new persistent link
        $code = null;
        $link = null;
        $eventId = null;
        $isReal = false;

        if (!empty($customLink)) {
            $norm = self::normalizeMeetUrl($customLink);
            if (!empty($norm['link'])) {
                $code = $norm['code'];
                $link = $norm['link'];
                $isReal = true;
            }
        } elseif (self::hasConnectedGoogleAccount()) {
            // Auto-generate authentic room via Google Calendar API with faculty & student attendees
            try {
                $calendarService = new GoogleCalendarService();
                $studentName = $tuitionSubject->studentDetail?->student_name ?? 'Student';
                $title = "1-on-1: {$studentName} ({$tuitionSubject->subjects})";
                $attendees = self::collectAttendeesForEntity($tuitionSubject);
                $account = self::getPreferredAccountForFaculty($tuitionSubject->faculty);

                $apiRes = $calendarService->createGoogleMeetRoom(
                    $title,
                    "Radicle Study 1-on-1 Session: {$studentName} - {$tuitionSubject->subjects}",
                    $attendees['faculty_email'],
                    $attendees['student_emails'],
                    $account
                );

                if (!empty($apiRes['success'])) {
                    $code = $apiRes['meet_code'];
                    $link = $apiRes['meet_link'];
                    $eventId = $apiRes['event_id'] ?? null;
                    $isReal = true;
                }
            } catch (\Throwable $e) {
                // Graceful fallback: record remains pending real generation
            }
        }

        $now = Carbon::now();
        $validUntil = (clone $now)->addMonths(in_array($validityMonths, [6, 12]) ? $validityMonths : 12);

        return GoogleMeetLink::create([
            'meeting_type'       => 'one_to_one',
            'meet_code'          => $code,
            'meet_link'          => $link,
            'is_real'            => $isReal,
            'google_event_id'    => $eventId,
            'faculty_id'         => $tuitionSubject->faculty_id,
            'student_detail_id'  => $tuitionSubject->student_detail_id,
            'tuition_subject_id' => $tuitionSubject->id,
            'batch_id'           => null,
            'subject'            => $tuitionSubject->subjects ?: 'General',
            'curriculum'         => $tuitionSubject->curriculum,
            'grade'              => $tuitionSubject->grade,
            'validity_months'    => $validityMonths,
            'valid_from'         => $now,
            'valid_until'        => $validUntil,
            'status'             => 'active',
            'created_by'         => $createdBy,
            'notes'              => "1-on-1 Mentorship: {$tuitionSubject->subjects} ({$tuitionSubject->curriculum} {$tuitionSubject->grade})",
        ]);
    }

    /**
     * Extend/renew the validity of a Google Meet link by 6 or 12 months.
     */
    public static function renewValidity(GoogleMeetLink $link, int $months = 12): GoogleMeetLink
    {
        $months = in_array($months, [6, 12]) ? $months : 12;
        $baseDate = ($link->valid_until && $link->valid_until->isFuture()) ? $link->valid_until : Carbon::now();
        
        $link->update([
            'validity_months' => $months,
            'valid_until'     => (clone $baseDate)->addMonths($months),
            'status'          => 'active',
        ]);

        return $link->fresh();
    }

    /**
     * Generate an authentic Google Meet room using Google Calendar API for an existing GoogleMeetLink.
     * Automatically attaches assigned faculty and registered students as authorized attendees.
     */
    public static function generateRealForLink(GoogleMeetLink $link): array
    {
        $calendarService = new GoogleCalendarService();
        $title = $link->subject ?: 'Classroom Session';
        if ($link->meeting_type === 'batch' && $link->batch) {
            $title = "{$link->batch->batch_name} - {$link->subject}";
        } elseif ($link->studentDetail) {
            $title = "1-on-1: {$link->studentDetail->student_name} ({$link->subject})";
        }

        $attendees = self::collectAttendeesForEntity($link);
        $account = self::getPreferredAccountForFaculty($link->faculty);

        $res = $calendarService->createGoogleMeetRoom(
            $title,
            $link->notes ?: "Radicle Study Live Classroom Session ({$title})",
            $attendees['faculty_email'],
            $attendees['student_emails'],
            $account
        );

        if (!$res['success']) {
            return $res;
        }

        $now = Carbon::now();
        $validMonths = $link->validity_months ?: 12;

        $link->update([
            'meet_code'       => $res['meet_code'],
            'meet_link'       => $res['meet_link'],
            'google_event_id' => $res['event_id'] ?? null,
            'is_real'         => true,
            'valid_from'      => $now,
            'valid_until'     => (clone $now)->addMonths($validMonths),
            'status'          => 'active',
        ]);

        return [
            'success'   => true,
            'meet_link' => $res['meet_link'],
            'meet_code' => $res['meet_code'],
            'link'      => $link->fresh(),
            'attendees' => $res['attendees'] ?? [],
        ];
    }

    /**
     * Synchronize the attendees list for an existing Google Meet link on Google Calendar.
     * Ensures registered staff and student emails have access and unauthorized emails cannot enter.
     */
    public static function syncAttendeesForLink(GoogleMeetLink $link): array
    {
        if (empty($link->google_event_id)) {
            return [
                'success' => false,
                'error'   => 'This classroom does not have an active Google Calendar event ID.',
            ];
        }

        $attendees = self::collectAttendeesForEntity($link);
        $account = self::getPreferredAccountForFaculty($link->faculty);
        $calendarService = new GoogleCalendarService();

        if (!empty($link->meet_code)) {
            $token = $calendarService->getValidAccessToken($account);
            if ($token) {
                $calendarService->lockMeetSpace($link->meet_code, $token);
            }
        }

        return $calendarService->syncEventAttendees(
            $link->google_event_id,
            $attendees['faculty_email'],
            $attendees['student_emails'],
            $account
        );
    }

    /**
     * Synchronize attendees for a batch classroom when students are added or removed.
     */
    public static function syncBatchAttendees(Batch $batch): array
    {
        $link = $batch->googleMeetLink ?: GoogleMeetLink::where('batch_id', $batch->id)->first();
        if (!$link) {
            $link = self::getOrCreateForBatch($batch);
        }

        if ($link && $link->google_event_id) {
            return self::syncAttendeesForLink($link);
        }

        return ['success' => false, 'error' => 'No Google event linked to this batch classroom yet.'];
    }

    /**
     * Synchronize attendees for a 1-on-1 tuition classroom.
     */
    public static function syncTuitionAttendees(TuitionSubject $tuitionSubject): array
    {
        $link = $tuitionSubject->googleMeetLink ?: GoogleMeetLink::where('tuition_subject_id', $tuitionSubject->id)->first();
        if (!$link) {
            $link = self::getOrCreateForTuitionSubject($tuitionSubject);
        }

        if ($link && $link->google_event_id) {
            return self::syncAttendeesForLink($link);
        }

        return ['success' => false, 'error' => 'No Google event linked to this tuition subject yet.'];
    }

    /**
     * Synchronize and notify attendees across all active Google Meet classroom events on Google Calendar.
     */
    public static function syncAllAttendees(): array
    {
        if (!self::hasConnectedGoogleAccount()) {
            return [
                'success' => false,
                'error'   => 'No connected Google account found. Please connect a Google account first.',
                'synced'  => 0,
                'failed'  => 0,
                'total'   => 0,
            ];
        }

        $links = GoogleMeetLink::whereNotNull('google_event_id')->get();
        $synced = 0;
        $failed = 0;

        foreach ($links as $link) {
            $res = self::syncAttendeesForLink($link);
            if (!empty($res['success'])) {
                $synced++;
            } else {
                $failed++;
            }
        }

        return [
            'success' => true,
            'synced'  => $synced,
            'failed'  => $failed,
            'total'   => $links->count(),
        ];
    }

    /**
     * Regenerate a meeting link with an authentic Google Meet room.
     */
    public static function regenerateLink(GoogleMeetLink $link, int $validityMonths = 12): array
    {
        if (!self::hasConnectedGoogleAccount()) {
            return [
                'success' => false,
                'error'   => 'No Google account is connected. Please connect a Google account or enter a valid meeting link.',
            ];
        }

        $link->update(['validity_months' => in_array($validityMonths, [6, 12]) ? $validityMonths : 12]);
        return self::generateRealForLink($link);
    }

    /**
     * Generate authentic Google Meet rooms for all pending links using Google Calendar API.
     */
    public static function generateRealForAllPending(): array
    {
        if (!self::hasConnectedGoogleAccount()) {
            return [
                'success' => false,
                'error'   => 'No connected Google account found. Please connect a Google account first.',
                'count'   => 0,
            ];
        }

        $pending = GoogleMeetLink::pending()->get();
        $generated = 0;
        $failed = 0;

        foreach ($pending as $link) {
            $res = self::generateRealForLink($link);
            if ($res['success']) {
                $generated++;
            } else {
                $failed++;
            }
        }

        return [
            'success'   => true,
            'generated' => $generated,
            'failed'    => $failed,
            'total'     => $pending->count(),
        ];
    }

    /**
     * Provision persistent Google Meet links for all active Batches and Tuitions in the system.
     * Ensures every subject and batch has a designated link record.
     */
    public static function provisionMissingLinks(): array
    {
        $batchCount = 0;
        $tuitionCount = 0;

        // 1. Batches
        $batches = Batch::all();
        foreach ($batches as $batch) {
            if (!$batch->googleMeetLink()->exists()) {
                self::getOrCreateForBatch($batch, 12);
                $batchCount++;
            }
        }

        // 2. One-to-One Tuitions (tuitions without batches, or individual subjects)
        $tuitions = TuitionSubject::all();
        foreach ($tuitions as $tuition) {
            if ($tuition->batches()->count() === 0 && !$tuition->googleMeetLink()->exists()) {
                self::getOrCreateForTuitionSubject($tuition, 12);
                $tuitionCount++;
            }
        }

        return [
            'batches_provisioned'  => $batchCount,
            'tuitions_provisioned' => $tuitionCount,
        ];
    }

    /**
     * Cancel and delete the Google Calendar event for a given GoogleMeetLink,
     * removing the event and recurring notifications from all attendee calendars.
     *
     * @param GoogleMeetLink $link
     * @return array
     */
    public static function cancelCalendarEventForLink(GoogleMeetLink $link): array
    {
        $eventId = $link->google_event_id;

        if (!$eventId) {
            $link->update([
                'status' => 'completed',
            ]);
            return [
                'success' => true,
                'message' => 'Link marked as completed (no calendar event was attached).',
            ];
        }

        $calendarService = new GoogleCalendarService();
        $account = self::getAccountForFaculty($link->faculty_id);
        $res = $calendarService->deleteEvent($eventId, $account);

        // Mark link as completed and clear event ID so it no longer receives updates or sends notifications
        $link->update([
            'status'          => 'completed',
            'google_event_id' => null,
        ]);

        return $res;
    }

    /**
     * Cancel Google Calendar event when a 1-on-1 tuition subject is marked as completed.
     * If the tuition was part of a batch, re-synchronizes the batch attendees so this student is removed from the batch event.
     *
     * @param TuitionSubject $tuitionSubject
     * @return array
     */
    public static function cancelForTuitionSubject(TuitionSubject $tuitionSubject): array
    {
        // 1. If tuition has its own direct GoogleMeetLink, delete the event from Google Calendar
        $link = $tuitionSubject->googleMeetLink ?: GoogleMeetLink::where('tuition_subject_id', $tuitionSubject->id)->first();
        $result = ['success' => true, 'message' => 'Tuition subject completed.'];

        if ($link) {
            $result = self::cancelCalendarEventForLink($link);
        }

        // 2. If tuition was assigned to a batch, synchronize batch attendees to drop this student from the batch calendar event
        $assignedBatch = $tuitionSubject->assigned_batch;
        if ($assignedBatch) {
            self::syncBatchAttendees($assignedBatch);
        }

        return $result;
    }

    /**
     * Cancel Google Calendar event when a Batch is marked as completed or closed,
     * deleting the event and all notifications for faculty and all enrolled students.
     *
     * @param Batch $batch
     * @return array
     */
    public static function cancelForBatch(Batch $batch): array
    {
        $link = $batch->googleMeetLink ?: GoogleMeetLink::where('batch_id', $batch->id)->first();

        if ($link) {
            return self::cancelCalendarEventForLink($link);
        }

        return [
            'success' => true,
            'message' => 'No meeting link found for this batch.',
        ];
    }
}
