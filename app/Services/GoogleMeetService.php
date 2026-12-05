<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Enquiry;
use App\Models\EnquiryDemoClass;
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

            // Sync calendar schedule & attendees if link has schedule or existing Google Calendar event
            if (self::hasConnectedGoogleAccount()) {
                self::syncScheduleForLink($existing, false);
            }

            return $existing->fresh();
        }

        // 2. Create new persistent link
        $code = null;
        $link = null;
        $eventId = null;
        $eventIds = [];
        $isReal = false;
        $now = Carbon::now();
        $validMonths = in_array($validityMonths, [6, 12]) ? $validityMonths : 12;
        $validUntil = (clone $now)->addMonths($validMonths);

        if (!empty($customLink)) {
            $norm = self::normalizeMeetUrl($customLink);
            if (!empty($norm['link'])) {
                $code = $norm['code'];
                $link = $norm['link'];
                $isReal = true;
            }
        }

        $meetLinkRecord = GoogleMeetLink::create([
            'meeting_type'       => 'batch',
            'meet_code'          => $code,
            'meet_link'          => $link,
            'is_real'            => $isReal,
            'google_event_id'    => $eventId,
            'google_event_ids'   => $eventIds,
            'faculty_id'         => $batch->faculty_id,
            'batch_id'           => $batch->id,
            'tuition_subject_id' => null,
            'student_detail_id'  => null,
            'subject'            => $batch->subject ?: 'General',
            'curriculum'         => $batch->curriculum,
            'grade'              => $batch->grade,
            'validity_months'    => $validMonths,
            'valid_from'         => $now,
            'valid_until'        => $validUntil,
            'status'             => 'active',
            'created_by'         => $createdBy,
            'notes'              => "Batch Classroom: {$batch->batch_name} ({$batch->batch_code})",
        ]);

        if (self::hasConnectedGoogleAccount()) {
            self::syncScheduleForLink($meetLinkRecord, false);
        }

        return $meetLinkRecord->fresh();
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

            // Sync calendar schedule & attendees if link has schedule or existing Google Calendar event
            if (self::hasConnectedGoogleAccount()) {
                self::syncScheduleForLink($existing, false);
            }

            return $existing->fresh();
        }

        // 3. Create new persistent link
        $code = null;
        $link = null;
        $eventId = null;
        $eventIds = [];
        $isReal = false;
        $now = Carbon::now();
        $validMonths = in_array($validityMonths, [6, 12]) ? $validityMonths : 12;
        $validUntil = (clone $now)->addMonths($validMonths);

        if (!empty($customLink)) {
            $norm = self::normalizeMeetUrl($customLink);
            if (!empty($norm['link'])) {
                $code = $norm['code'];
                $link = $norm['link'];
                $isReal = true;
            }
        }

        $meetLinkRecord = GoogleMeetLink::create([
            'meeting_type'       => 'one_to_one',
            'meet_code'          => $code,
            'meet_link'          => $link,
            'is_real'            => $isReal,
            'google_event_id'    => $eventId,
            'google_event_ids'   => $eventIds,
            'faculty_id'         => $tuitionSubject->faculty_id,
            'student_detail_id'  => $tuitionSubject->student_detail_id,
            'tuition_subject_id' => $tuitionSubject->id,
            'batch_id'           => null,
            'subject'            => $tuitionSubject->subjects ?: 'General',
            'curriculum'         => $tuitionSubject->curriculum,
            'grade'              => $tuitionSubject->grade,
            'validity_months'    => $validMonths,
            'valid_from'         => $now,
            'valid_until'        => $validUntil,
            'status'             => 'active',
            'created_by'         => $createdBy,
            'notes'              => "1-on-1 Mentorship: {$tuitionSubject->subjects} ({$tuitionSubject->curriculum} {$tuitionSubject->grade})",
        ]);

        if (self::hasConnectedGoogleAccount()) {
            self::syncScheduleForLink($meetLinkRecord, false);
        }

        return $meetLinkRecord->fresh();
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

        $fresh = $link->fresh();
        if (self::hasConnectedGoogleAccount() && !empty($fresh->google_event_id)) {
            self::syncScheduleForLink($fresh, false);
        }

        return $fresh->fresh();
    }

    /**
     * Build weekly Google Calendar event specs grouped by time slot for a Batch or TuitionSubject.
     * Ensures events only appear on the exact assigned weekdays and timings (never 365 daily repeats).
     */
    public static function buildWeeklyCalendarSpecsForEntity(
        $entity,
        int $validityMonths = 12,
        ?Carbon $validUntil = null,
        ?Carbon $referenceNow = null
    ): array {
        if ($entity instanceof GoogleMeetLink) {
            if ($entity->meeting_type === 'batch') {
                $entity = $entity->batch ?: ($entity->batch_id ? Batch::with(['batchSchedules', 'faculty'])->find($entity->batch_id) : null);
            } else {
                $entity = $entity->tuitionSubject ?: ($entity->tuition_subject_id ? TuitionSubject::with(['tuitionSchedules', 'faculty'])->find($entity->tuition_subject_id) : null);
            }
        }

        if (!$entity || (!($entity instanceof Batch) && !($entity instanceof TuitionSubject))) {
            return [];
        }

        $faculty = $entity->faculty;
        $tz = TimezoneService::normalizeTimezone($faculty?->timezone, $faculty?->country);
        $nowInTz = $referenceNow ? (clone $referenceNow)->setTimezone($tz) : Carbon::now($tz);
        $todayInTz = (clone $nowInTz)->startOfDay();

        // Collect schedule rows from relational table first, then fallback to JSON attribute
        $rawSchedules = [];
        if ($entity instanceof Batch) {
            $rel = $entity->relationLoaded('batchSchedules') ? $entity->batchSchedules : $entity->batchSchedules()->get();
            if ($rel->isNotEmpty()) {
                $rawSchedules = $rel->toArray();
            } elseif (is_array($entity->schedules)) {
                $rawSchedules = $entity->schedules;
            }
        } else {
            $rel = $entity->relationLoaded('tuitionSchedules') ? $entity->tuitionSchedules : $entity->tuitionSchedules()->get();
            if ($rel->isNotEmpty()) {
                $rawSchedules = $rel->toArray();
            } elseif (is_array($entity->schedules)) {
                $rawSchedules = $entity->schedules;
            }
        }

        if (empty($rawSchedules)) {
            return [];
        }

        $dayMap = [
            'monday'    => ['byday' => 'MO', 'carbon' => Carbon::MONDAY, 'order' => 1],
            'tuesday'   => ['byday' => 'TU', 'carbon' => Carbon::TUESDAY, 'order' => 2],
            'wednesday' => ['byday' => 'WE', 'carbon' => Carbon::WEDNESDAY, 'order' => 3],
            'thursday'  => ['byday' => 'TH', 'carbon' => Carbon::THURSDAY, 'order' => 4],
            'friday'    => ['byday' => 'FR', 'carbon' => Carbon::FRIDAY, 'order' => 5],
            'saturday'  => ['byday' => 'SA', 'carbon' => Carbon::SATURDAY, 'order' => 6],
            'sunday'    => ['byday' => 'SU', 'carbon' => Carbon::SUNDAY, 'order' => 7],
        ];

        $groupedByTime = [];
        foreach ($rawSchedules as $row) {
            $dayKey = strtolower(trim((string) ($row['day'] ?? '')));
            if (!isset($dayMap[$dayKey])) {
                continue;
            }

            $startTime = trim((string) ($row['start_time'] ?? ''));
            $endTime = trim((string) ($row['end_time'] ?? ''));
            $timeSlot = trim((string) ($row['time_slot'] ?? ''));

            if ((empty($startTime) || empty($endTime)) && !empty($timeSlot)) {
                $parsed = Batch::parseSlotTimes($timeSlot);
                if ($parsed) {
                    $startTime = $parsed['start_time'];
                    $endTime = $parsed['end_time'];
                }
            }

            if (empty($startTime) || empty($endTime)) {
                continue;
            }

            try {
                $startTime = Carbon::parse($startTime)->format('H:i');
                $endTime = Carbon::parse($endTime)->format('H:i');
            } catch (\Throwable $e) {
                continue;
            }

            $slotKey = "{$startTime}-{$endTime}";
            if (!isset($groupedByTime[$slotKey])) {
                $groupedByTime[$slotKey] = [
                    'start_time' => $startTime,
                    'end_time'   => $endTime,
                    'days'       => [],
                ];
            }

            $groupedByTime[$slotKey]['days'][$dayMap[$dayKey]['byday']] = $dayMap[$dayKey];
        }

        if (empty($groupedByTime)) {
            return [];
        }

        // Determine schedule date window
        $baseStartDate = $todayInTz;
        if ($entity instanceof Batch && !empty($entity->start_date)) {
            try {
                $batchStart = Carbon::parse($entity->start_date, $tz)->startOfDay();
                if ($batchStart->gt($todayInTz)) {
                    $baseStartDate = $batchStart;
                }
            } catch (\Throwable $e) {
                // Keep todayInTz
            }
        }

        $months = in_array($validityMonths, [6, 12]) ? $validityMonths : 12;
        if ($entity instanceof Batch && !empty($entity->end_date)) {
            $untilDate = Carbon::parse($entity->end_date, $tz)->endOfDay();
        } elseif ($validUntil) {
            $untilDate = (clone $validUntil)->setTimezone($tz)->endOfDay();
        } else {
            $untilDate = (clone $todayInTz)->addMonths($months)->endOfDay();
        }

        if ($untilDate->lt($baseStartDate)) {
            return [];
        }

        $untilUtc = (clone $untilDate)->setTimezone('UTC')->format('Ymd\THis\Z');
        $specs = [];

        foreach ($groupedByTime as $group) {
            $daysInfo = array_values($group['days']);
            usort($daysInfo, fn($a, $b) => $a['order'] <=> $b['order']);

            $byDays = array_column($daysInfo, 'byday');
            $carbonDays = array_column($daysInfo, 'carbon');

            // Anchor DTSTART on the first matching weekday >= baseStartDate so RFC 5545 BYDAY never adds an off-day instance
            $anchorDate = null;
            for ($offset = 0; $offset < 7; $offset++) {
                $candidate = (clone $baseStartDate)->addDays($offset);
                if (in_array($candidate->dayOfWeek, $carbonDays, true)) {
                    $anchorDate = $candidate;
                    break;
                }
            }

            if (!$anchorDate || $anchorDate->gt($untilDate)) {
                continue;
            }

            $startDt = Carbon::createFromFormat('Y-m-d H:i', $anchorDate->format('Y-m-d') . ' ' . $group['start_time'], $tz);
            $endDt = Carbon::createFromFormat('Y-m-d H:i', $anchorDate->format('Y-m-d') . ' ' . $group['end_time'], $tz);
            if ($endDt->lte($startDt)) {
                $endDt->addDay();
            }

            $specs[] = [
                'start'      => $startDt,
                'end'        => $endDt,
                'timezone'   => $tz,
                'bydays'     => $byDays,
                'time_slot'  => "{$group['start_time']} - {$group['end_time']}",
                'recurrence' => [
                    'RRULE:FREQ=WEEKLY;BYDAY=' . implode(',', $byDays) . ';UNTIL=' . $untilUtc,
                ],
            ];
        }

        return $specs;
    }

    /**
     * Resolve calendar event metadata (title, description, entity, faculty account, attendees) for a GoogleMeetLink.
     */
    protected static function resolveCalendarMetaForLink(GoogleMeetLink $link): array
    {
        $entity = null;
        $title = $link->subject ?: 'Classroom Session';
        $description = $link->notes ?: "Radicle Study Live Classroom Session ({$title})";

        if ($link->meeting_type === 'batch') {
            $batch = $link->batch ?: ($link->batch_id ? Batch::with(['batchSchedules', 'faculty.user'])->find($link->batch_id) : null);
            if ($batch) {
                $entity = $batch;
                $title = "{$batch->batch_name} - {$batch->subject}";
                $description = "Radicle Study Batch Classroom: {$batch->batch_name} ({$batch->batch_code}) - {$batch->subject}";
            }
        } else {
            $tuition = $link->tuitionSubject ?: ($link->tuition_subject_id ? TuitionSubject::with(['tuitionSchedules', 'faculty.user', 'studentDetail'])->find($link->tuition_subject_id) : null);
            if ($tuition) {
                $entity = $tuition;
                $studentName = $tuition->studentDetail?->student_name ?? $link->studentDetail?->student_name ?? 'Student';
                $title = "1-on-1: {$studentName} ({$tuition->subjects})";
                $description = "Radicle Study 1-on-1 Session: {$studentName} - {$tuition->subjects}";
            } elseif ($link->studentDetail) {
                $title = "1-on-1: {$link->studentDetail->student_name} ({$link->subject})";
            }
        }

        $attendees = self::collectAttendeesForEntity($entity ?: $link);
        $account = self::getPreferredAccountForFaculty($entity?->faculty ?: $link->faculty);

        return [
            'entity'      => $entity,
            'title'       => $title,
            'description' => $description,
            'attendees'   => $attendees,
            'account'     => $account,
        ];
    }

    /**
     * Synchronize Google Calendar event(s) for a GoogleMeetLink so they only appear on scheduled days & times.
     */
    public static function syncScheduleForLink(GoogleMeetLink $link, bool $forceNewMeetLink = false): array
    {
        if (!self::hasConnectedGoogleAccount()) {
            return [
                'success' => false,
                'error'   => 'No connected Google account found.',
            ];
        }

        $meta = self::resolveCalendarMetaForLink($link);
        $calendarService = new GoogleCalendarService();
        $account = $meta['account'];
        $existingIds = $link->getAllEventIds();

        // Skip / clean up if the underlying batch or tuition is no longer active
        if ($meta['entity'] instanceof Batch && in_array($meta['entity']->status, ['completed', 'closed'], true)) {
            return self::cancelCalendarEventForLink($link);
        }
        if ($meta['entity'] instanceof TuitionSubject && in_array($meta['entity']->status, ['completed', 'dropped', 'cancelled'], true)) {
            return self::cancelCalendarEventForLink($link);
        }

        $validMonths = $link->validity_months ?: 12;
        $specs = self::buildWeeklyCalendarSpecsForEntity($meta['entity'] ?: $link, $validMonths, $link->valid_until);

        if (empty($specs)) {
            // Never create a 365-day daily placeholder event when no schedule exists
            foreach ($existingIds as $oldId) {
                $calendarService->deleteEvent($oldId, $account);
            }
            if (!empty($existingIds)) {
                $link->update([
                    'google_event_id'  => null,
                    'google_event_ids' => null,
                ]);
            }

            return [
                'success' => false,
                'error'   => 'Please assign class days and time slots for this classroom before creating Google Calendar events.',
            ];
        }

        // If force regenerating a brand new Meet link, remove all old events first
        if ($forceNewMeetLink && !empty($existingIds)) {
            foreach ($existingIds as $oldId) {
                $calendarService->deleteEvent($oldId, $account);
            }
            $existingIds = [];
        }

        $meetLink = $forceNewMeetLink ? null : $link->meet_link;
        $meetCode = $forceNewMeetLink ? null : $link->meet_code;
        $newEventIds = [];
        $lastError = null;

        foreach ($specs as $idx => $spec) {
            $isPrimary = ($idx === 0);
            $existingId = $existingIds[$idx] ?? null;
            $descWithLink = $meetLink && !$isPrimary
                ? "{$meta['description']}\nJoin Google Meet: {$meetLink}"
                : $meta['description'];

            $handled = false;

            if ($existingId) {
                $patchRes = $calendarService->updateCalendarEvent(
                    $existingId,
                    $meta['title'],
                    $descWithLink,
                    $meta['attendees']['faculty_email'],
                    $meta['attendees']['student_emails'],
                    $account,
                    $spec['start'],
                    $spec['end'],
                    $spec['timezone'],
                    $spec['recurrence'],
                    $meetLink
                );

                if (!empty($patchRes['success'])) {
                    $newEventIds[] = $patchRes['event_id'] ?? $existingId;
                    if ($isPrimary && empty($meetLink) && !empty($patchRes['meet_link'])) {
                        $meetLink = $patchRes['meet_link'];
                        $meetCode = $patchRes['meet_code'] ?? $meetCode;
                    }
                    $handled = true;
                } else {
                    // Remove stale/unpatchable event (e.g. 404 or incompatible recurrence) and recreate cleanly
                    $calendarService->deleteEvent($existingId, $account);
                }
            }

            if (!$handled) {
                $needMeetSpace = $isPrimary && empty($meetLink);
                $createRes = $calendarService->createGoogleMeetRoom(
                    $meta['title'],
                    $descWithLink,
                    $meta['attendees']['faculty_email'],
                    $meta['attendees']['student_emails'],
                    $account,
                    $spec['start'],
                    $spec['end'],
                    $spec['timezone'],
                    $spec['recurrence'],
                    $needMeetSpace,
                    $needMeetSpace ? null : $meetLink
                );

                if (!empty($createRes['success'])) {
                    if (!empty($createRes['event_id'])) {
                        $newEventIds[] = $createRes['event_id'];
                    }
                    if ($isPrimary && empty($meetLink)) {
                        $meetLink = $createRes['meet_link'] ?? $meetLink;
                        $meetCode = $createRes['meet_code'] ?? $meetCode;
                    }
                } else {
                    $lastError = $createRes['error'] ?? 'Failed to create scheduled Google Calendar event.';
                }
            }
        }

        // Delete any extra events left over from previous schedule configurations
        if (count($existingIds) > count($specs)) {
            for ($j = count($specs); $j < count($existingIds); $j++) {
                $calendarService->deleteEvent($existingIds[$j], $account);
            }
        }

        if (empty($newEventIds)) {
            return [
                'success' => false,
                'error'   => $lastError ?: 'Failed to synchronize Google Calendar schedule.',
            ];
        }

        $now = Carbon::now();
        $link->update([
            'meet_code'        => $meetCode,
            'meet_link'        => $meetLink,
            'google_event_id'  => $newEventIds[0],
            'google_event_ids' => $newEventIds,
            'is_real'          => !empty($meetLink),
            'valid_from'       => $link->valid_from ?: $now,
            'valid_until'      => $link->valid_until ?: (clone $now)->addMonths($validMonths),
            'status'           => 'active',
        ]);

        if ($meetCode) {
            $token = $calendarService->getValidAccessToken($account);
            if ($token) {
                $calendarService->lockMeetSpace($meetCode, $token);
            }
        }

        return [
            'success'   => true,
            'meet_link' => $meetLink,
            'meet_code' => $meetCode,
            'link'      => $link->fresh(),
            'event_ids' => $newEventIds,
            'attendees' => $meta['attendees'],
        ];
    }

    /**
     * Create or update a single-occurrence Google Calendar event for a Demo Class
     * at its exact demo_date and time slot (never repeating for 365 days).
     */
    public static function syncDemoCalendarEvent(
        Enquiry $enquiry,
        string $subject,
        Faculty $faculty,
        string $demoDate,
        string $startTime,
        string $endTime,
        string $timeSlot,
        ?EnquiryDemoClass $sameSubjectDemo = null,
        ?EnquiryDemoClass $otherSubjectDemo = null
    ): array {
        $calendarService = new GoogleCalendarService();
        $facultyEmail = $faculty->user?->email ?: $faculty->email;
        $account = self::getPreferredAccountForFaculty($faculty);
        $tz = TimezoneService::normalizeTimezone($faculty->timezone, $faculty->country);

        $dateStr = Carbon::parse($demoDate)->format('Y-m-d');
        $startDt = Carbon::createFromFormat('Y-m-d H:i', $dateStr . ' ' . Carbon::parse($startTime)->format('H:i'), $tz);
        $endDt = Carbon::createFromFormat('Y-m-d H:i', $dateStr . ' ' . Carbon::parse($endTime)->format('H:i'), $tz);
        if ($endDt->lte($startDt)) {
            $endDt->addDay();
        }

        $title = "Demo Class: {$enquiry->student_name} ({$subject})";
        $description = "30-min Radicle Study Demo Class for {$enquiry->student_name} (Enquiry: {$enquiry->enquiry_code}, Curriculum: {$enquiry->curriculum}, Grade: {$enquiry->grade}, Subject: {$subject}). Date: {$demoDate}, Time: {$timeSlot}.";

        $existingMeetLink = $sameSubjectDemo?->meet_link ?: $otherSubjectDemo?->meet_link;
        $existingMeetCode = $sameSubjectDemo?->meet_code ?: $otherSubjectDemo?->meet_code;
        $existingEventId = $sameSubjectDemo?->google_event_id;

        if (!empty($existingMeetLink)) {
            $description .= "\nJoin Google Meet: {$existingMeetLink}";
        }

        if (!empty($existingEventId)) {
            $patchRes = $calendarService->updateCalendarEvent(
                $existingEventId,
                $title,
                $description,
                $facultyEmail,
                [],
                $account,
                $startDt,
                $endDt,
                $tz,
                [],
                $existingMeetLink
            );

            if (!empty($patchRes['success'])) {
                return [
                    'success'   => true,
                    'meet_link' => $existingMeetLink ?: ($patchRes['meet_link'] ?? null),
                    'meet_code' => $existingMeetCode ?: ($patchRes['meet_code'] ?? null),
                    'event_id'  => $patchRes['event_id'] ?? $existingEventId,
                ];
            }

            // Old daily recurring event couldn't strip recurrence via PATCH or was deleted; delete & recreate cleanly
            $calendarService->deleteEvent($existingEventId, $account);
        }

        $needMeetSpace = empty($existingMeetLink);
        $createRes = $calendarService->createGoogleMeetRoom(
            $title,
            $description,
            $facultyEmail,
            [],
            $account,
            $startDt,
            $endDt,
            $tz,
            null,
            $needMeetSpace,
            $needMeetSpace ? null : $existingMeetLink
        );

        if (empty($createRes['success'])) {
            return $createRes;
        }

        return [
            'success'   => true,
            'meet_link' => $existingMeetLink ?: ($createRes['meet_link'] ?? null),
            'meet_code' => $existingMeetCode ?: ($createRes['meet_code'] ?? null),
            'event_id'  => $createRes['event_id'] ?? null,
        ];
    }

    /**
     * Generate an authentic Google Meet room using Google Calendar API for an existing GoogleMeetLink.
     * Automatically attaches assigned faculty and registered students as authorized attendees.
     */
    public static function generateRealForLink(GoogleMeetLink $link, bool $forceNewMeetLink = false): array
    {
        return self::syncScheduleForLink($link, $forceNewMeetLink);
    }

    /**
     * Synchronize the attendees list for an existing Google Meet link on Google Calendar.
     * Ensures registered staff and student emails have access and unauthorized emails cannot enter.
     */
    public static function syncAttendeesForLink(GoogleMeetLink $link): array
    {
        $eventIds = $link->getAllEventIds();
        if (empty($eventIds)) {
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

        $lastRes = ['success' => true, 'attendees' => []];
        foreach ($eventIds as $evId) {
            $lastRes = $calendarService->syncEventAttendees(
                $evId,
                $attendees['faculty_email'],
                $attendees['student_emails'],
                $account
            );
        }

        return $lastRes;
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
     * Full calendar resynchronization across all classroom links, scheduled demo classes,
     * and optional cleanup of orphaned legacy 365-day daily events on connected Google Calendars.
     */
    public static function resyncAllCalendarEvents(
        bool $cleanupOrphans = true,
        bool $dryRun = false,
        ?callable $logger = null
    ): array {
        if (!self::hasConnectedGoogleAccount()) {
            return [
                'success'         => false,
                'error'           => 'No connected Google account found. Please connect a Google account first.',
                'links_synced'    => 0,
                'links_cancelled' => 0,
                'links_failed'    => 0,
                'demos_synced'    => 0,
                'demos_removed'   => 0,
                'orphans_deleted' => 0,
            ];
        }

        $log = $logger ?? function (string $level, string $message): void {};
        $calendarService = new GoogleCalendarService();
        $activeEventIds = [];

        $linksSynced = 0;
        $linksCancelled = 0;
        $linksFailed = 0;
        $demosSynced = 0;
        $demosRemoved = 0;
        $orphansDeleted = 0;

        $log('info', ($dryRun ? '[DRY-RUN] ' : '') . 'Processing GoogleMeetLink classroom events...');
        $links = GoogleMeetLink::with([
            'batch.batchSchedules',
            'batch.faculty',
            'tuitionSubject.tuitionSchedules',
            'tuitionSubject.faculty',
            'faculty',
        ])->get();

        foreach ($links as $link) {
            $isInactive = ($link->status !== 'active')
                || ($link->batch && in_array($link->batch->status, ['completed', 'closed'], true))
                || ($link->tuitionSubject && in_array($link->tuitionSubject->status, ['completed', 'dropped', 'cancelled'], true));

            if ($isInactive) {
                $existingIds = $link->getAllEventIds();
                if (!empty($existingIds)) {
                    $log('line', "  - Cancel inactive link #{$link->id} ({$link->subject}) -> remove " . count($existingIds) . ' event(s)');
                    if (!$dryRun) {
                        self::cancelCalendarEventForLink($link);
                    }
                    $linksCancelled++;
                }
                continue;
            }

            $specs = self::buildWeeklyCalendarSpecsForEntity($link, $link->validity_months ?: 12, $link->valid_until);
            if (empty($specs)) {
                $existingIds = $link->getAllEventIds();
                if (!empty($existingIds)) {
                    $log('line', "  - Link #{$link->id} ({$link->subject}) has no schedule -> remove " . count($existingIds) . ' legacy daily event(s)');
                    if (!$dryRun) {
                        $account = self::getPreferredAccountForFaculty($link->faculty);
                        foreach ($existingIds as $eid) {
                            $calendarService->deleteEvent($eid, $account);
                        }
                        $link->update(['google_event_id' => null, 'google_event_ids' => null]);
                    }
                    $linksCancelled++;
                }
                continue;
            }

            $specSummary = collect($specs)
                ->map(fn($s) => implode(',', $s['bydays']) . ' @ ' . $s['time_slot'] . " ({$s['timezone']})")
                ->implode(' | ');
            $log('line', "  - Sync link #{$link->id} ({$link->subject}): {$specSummary}");

            if (!$dryRun) {
                $res = self::syncScheduleForLink($link, false);
                if (!empty($res['success'])) {
                    $linksSynced++;
                    foreach (($res['event_ids'] ?? []) as $eid) {
                        $activeEventIds[$eid] = true;
                    }
                } else {
                    $linksFailed++;
                    $log('warn', '    ! Failed: ' . ($res['error'] ?? 'Unknown error'));
                }
            } else {
                $linksSynced++;
                foreach ($link->getAllEventIds() as $eid) {
                    $activeEventIds[$eid] = true;
                }
            }
        }

        $log('info', ($dryRun ? '[DRY-RUN] ' : '') . 'Processing Demo Class events...');
        $demos = EnquiryDemoClass::with(['enquiry', 'faculty.user'])->whereNotNull('google_event_id')->get();

        foreach ($demos as $demo) {
            $faculty = $demo->faculty;
            $tz = TimezoneService::normalizeTimezone($faculty?->timezone, $faculty?->country);
            $account = self::getPreferredAccountForFaculty($faculty);

            if (!$demo->isActiveUpcoming($tz) || !$demo->enquiry || !$faculty) {
                $log('line', "  - Remove past/cancelled Demo #{$demo->id} ({$demo->subject}) event {$demo->google_event_id}");
                if (!$dryRun) {
                    $calendarService->deleteEvent($demo->google_event_id, $account);
                    $demo->update(['google_event_id' => null]);
                }
                $demosRemoved++;
                continue;
            }

            $startTime = $demo->start_time;
            $endTime = $demo->end_time;
            if ((empty($startTime) || empty($endTime)) && !empty($demo->time_slot)) {
                $parsed = Batch::parseSlotTimes($demo->time_slot);
                if ($parsed) {
                    $startTime = $parsed['start_time'];
                    $endTime = $parsed['end_time'];
                }
            }

            if (empty($startTime) || empty($endTime) || !$demo->demo_date) {
                continue;
            }

            $dateStr = Carbon::parse($demo->demo_date)->format('Y-m-d');
            $log('line', "  - Sync Demo #{$demo->id} ({$demo->subject}) -> single event on {$dateStr} {$startTime}-{$endTime} ({$tz})");

            if (!$dryRun) {
                $res = self::syncDemoCalendarEvent(
                    $demo->enquiry,
                    $demo->subject,
                    $faculty,
                    $dateStr,
                    $startTime,
                    $endTime,
                    $demo->time_slot ?: "{$startTime} - {$endTime}",
                    $demo,
                    null
                );
                if (!empty($res['success']) && !empty($res['event_id'])) {
                    $demo->update(['google_event_id' => $res['event_id']]);
                    $activeEventIds[$res['event_id']] = true;
                    $demosSynced++;
                } else {
                    $log('warn', '    ! Failed: ' . ($res['error'] ?? 'Unknown error'));
                }
            } else {
                $demosSynced++;
                $activeEventIds[$demo->google_event_id] = true;
            }
        }

        if ($cleanupOrphans) {
            $log('info', ($dryRun ? '[DRY-RUN] ' : '') . 'Scanning connected Google Calendar(s) for orphaned daily-recurring Radicle Study events...');
            $accounts = GoogleAccount::all();
            foreach ($accounts as $account) {
                $listRes = $calendarService->listEvents($account, ['q' => 'Class:']);
                if (empty($listRes['success'])) {
                    $log('warn', "  ! Could not list events for {$account->email}: " . ($listRes['error'] ?? 'Unknown'));
                    continue;
                }

                foreach ($listRes['items'] as $ev) {
                    $evId = $ev['id'] ?? null;
                    $summary = (string) ($ev['summary'] ?? '');
                    $description = (string) ($ev['description'] ?? '');
                    $recurrence = implode(' ', (array) ($ev['recurrence'] ?? []));

                    $isRadicleDaily = str_starts_with($summary, 'Class: ')
                        && str_contains($recurrence, 'FREQ=DAILY')
                        && (str_contains($recurrence, 'COUNT=365') || str_contains($description, 'Radicle Study'));

                    if ($evId && $isRadicleDaily && !isset($activeEventIds[$evId])) {
                        $log('line', "  - Delete orphaned daily event [{$account->email}]: {$summary} ({$evId})");
                        if (!$dryRun) {
                            $calendarService->deleteEvent($evId, $account);
                        }
                        $orphansDeleted++;
                    }
                }
            }
        }

        return [
            'success'         => true,
            'links_synced'    => $linksSynced,
            'links_cancelled' => $linksCancelled,
            'links_failed'    => $linksFailed,
            'demos_synced'    => $demosSynced,
            'demos_removed'   => $demosRemoved,
            'orphans_deleted' => $orphansDeleted,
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
        return self::generateRealForLink($link, true);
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
        $eventIds = $link->getAllEventIds();

        if (empty($eventIds)) {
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
        $res = ['success' => true];
        foreach ($eventIds as $evId) {
            $res = $calendarService->deleteEvent($evId, $account);
        }

        // Mark link as completed and clear event IDs so it no longer receives updates or sends notifications
        $link->update([
            'status'           => 'completed',
            'google_event_id'  => null,
            'google_event_ids' => null,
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
