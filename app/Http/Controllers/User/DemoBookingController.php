<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use App\Models\Batch;
use App\Models\Enquiry;
use App\Models\EnquiryDemoClass;
use App\Models\EnquiryFollowup;
use App\Models\Faculty;
use App\Services\GoogleCalendarService;
use App\Services\GoogleMeetService;
use App\Services\Msg91WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DemoBookingController extends Controller
{
    /**
     * Display the Student Demo Class Self-Booking & Time Selection page.
     */
    public function show(Request $request, $token)
    {
        $enquiry = Enquiry::where('token', $token)->first();

        // If not found, check if token without hyphens matches or fallback
        if (!$enquiry) {
            $cleanToken = str_replace('-', '', $token);
            $enquiry = Enquiry::whereRaw("REPLACE(token, '-', '') = ?", [$cleanToken])->first();
        }

        if (!$enquiry) {
            abort(404, 'Demo class booking link is invalid or expired. Please contact Radicle Study for a new link.');
        }

        // Global Uniform Settings from Admin Web Settings
        $daysAhead = (int) AppSetting::get('demo_booking_days_ahead', 5);
        $slotDuration = (int) AppSetting::get('demo_booking_slot_duration', 30);
        $startTime = AppSetting::get('demo_booking_start_time', '07:00');
        $endTime = AppSetting::get('demo_booking_end_time', '22:30');

        // Extract requested subjects
        $subjectsNeeded = $enquiry->subjects_needed;
        $subjectList = [];
        if (is_array($subjectsNeeded)) {
            $subjectList = $subjectsNeeded;
        } elseif (is_string($subjectsNeeded)) {
            $decoded = json_decode($subjectsNeeded, true);
            if (is_array($decoded)) {
                $subjectList = $decoded;
            } else {
                $subjectList = array_map('trim', explode(',', $subjectsNeeded));
            }
        }
        $subjectList = array_values(array_filter(array_unique($subjectList)));

        if (empty($subjectList)) {
            $subjectList = ['General Tuition'];
        }

        $selectedSubject = trim((string) $request->query('subject', ''));
        if (!empty($selectedSubject)) {
            foreach ($subjectList as $sb) {
                if (strcasecmp($sb, $selectedSubject) === 0) {
                    $selectedSubject = $sb;
                    break;
                }
            }
        }
        if (empty($selectedSubject)) {
            $selectedSubject = $subjectList[0] ?? 'General Tuition';
        }

        // Check if there is an existing scheduled demo for this enquiry
        $existingDemo = EnquiryDemoClass::with('faculty.user')
            ->where('enquiry_id', $enquiry->id)
            ->where('subject', $selectedSubject)
            ->where('status', 'scheduled')
            ->first();

        if (!$existingDemo) {
            $existingDemo = EnquiryDemoClass::with('faculty.user')
                ->where('enquiry_id', $enquiry->id)
                ->where('status', 'scheduled')
                ->first();
        }

        $today = Carbon::today();
        $horizonEndDate = $today->copy()->addDays($daysAhead);

        return view('user.demo.time_selection', compact(
            'enquiry',
            'token',
            'daysAhead',
            'slotDuration',
            'startTime',
            'endTime',
            'subjectList',
            'selectedSubject',
            'existingDemo',
            'today',
            'horizonEndDate'
        ));
    }

    /**
     * AJAX: Get available time slots with non-committed tutor count for a selected date.
     */
    public function getAvailableSlots(Request $request)
    {
        $token = trim((string) $request->query('token', ''));
        $targetDateStr = trim((string) $request->query('date', ''));
        $subject = trim((string) $request->query('subject', ''));

        if (empty($token) || empty($targetDateStr) || empty($subject)) {
            return response()->json([
                'success' => false,
                'message' => 'Token, date, and subject parameters are required.',
                'slots'   => [],
            ], 422);
        }

        $enquiry = Enquiry::where('token', $token)->first();
        if (!$enquiry) {
            $cleanToken = str_replace('-', '', $token);
            $enquiry = Enquiry::whereRaw("REPLACE(token, '-', '') = ?", [$cleanToken])->first();
        }

        if (!$enquiry) {
            return response()->json([
                'success' => false,
                'message' => 'Enquiry not found or booking session has expired.',
                'slots'   => [],
            ], 404);
        }

        // Once registered, that link should not be valid for picking or registering dates
        $alreadyRegistered = EnquiryDemoClass::where('enquiry_id', $enquiry->id)
            ->where('status', 'scheduled')
            ->first();

        if ($alreadyRegistered) {
            $regDay = Carbon::parse($alreadyRegistered->demo_date)->format('l');
            $regDate = Carbon::parse($alreadyRegistered->demo_date)->format('d F Y');
            return response()->json([
                'success'            => false,
                'already_registered' => true,
                'message'            => "This demo booking link has already been used and is no longer valid. You are already registered for {$alreadyRegistered->subject} on {$regDay}, {$regDate} at {$alreadyRegistered->time_slot}.",
                'slots'              => [],
            ], 422);
        }

        try {
            $targetDate = Carbon::parse($targetDateStr)->startOfDay();
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid date format provided.',
                'slots'   => [],
            ], 422);
        }

        // Validate date within the uniform dynamic horizon
        $daysAhead = (int) AppSetting::get('demo_booking_days_ahead', 5);
        $today = Carbon::today();
        $maxAllowedDate = $today->copy()->addDays($daysAhead)->endOfDay();

        if ($targetDate->lt($today)) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot select past dates for demo booking.',
                'slots'   => [],
            ], 422);
        }

        if ($targetDate->gt($maxAllowedDate)) {
            return response()->json([
                'success' => false,
                'message' => "Selected date is beyond the allowed booking window ({$daysAhead} days from today).",
                'slots'   => [],
            ], 422);
        }

        $dayOfWeek = $targetDate->format('l'); // e.g. "Thursday"
        $formattedDate = $targetDate->format('Y-m-d');
        $slotDuration = (int) AppSetting::get('demo_booking_slot_duration', 30);
        $startHourStr = AppSetting::get('demo_booking_start_time', '07:00');
        $endHourStr = AppSetting::get('demo_booking_end_time', '22:30');

        // 1. Find matching faculties for this student and subject
        $matchLevel = 'qualified';
        $faculties = Faculty::getMatchingFaculties($enquiry->curriculum, $enquiry->grade, $subject);

        if ($faculties->isEmpty()) {
            $faculties = Faculty::getMatchingFaculties(null, null, $subject);
            $matchLevel = 'subject';
        }
        if ($faculties->isEmpty()) {
            $faculties = Faculty::getMatchingFaculties($enquiry->curriculum, $enquiry->grade, null);
            $matchLevel = 'curriculum';
        }
        if ($faculties->isEmpty()) {
            $faculties = Faculty::with('user')
                ->where(function ($q) {
                    $q->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
                      ->orWhereNull('status');
                })
                ->get();
            $matchLevel = 'all';
        }

        $faculties = $faculties->unique('id')->values();

        // 2. Generate candidate slots within operating window
        $candidateSlots = $this->generateCandidateSlots($startHourStr, $endHourStr, $slotDuration);

        // Preload occupied data and scheduled demos for all matching faculties on target date
        $facultyOccupiedCache = [];
        $facultyDemosCache = [];

        foreach ($faculties as $f) {
            $facultyOccupiedCache[$f->id] = $f->getAllOccupiedSchedules(null, null, null, false);
            $facultyDemosCache[$f->id] = EnquiryDemoClass::where('faculty_id', $f->id)
                ->where('demo_date', $formattedDate)
                ->where('status', 'scheduled')
                ->where('enquiry_id', '!=', $enquiry->id)
                ->get();
        }

        // 3. For each candidate slot, evaluate free non-committed faculties
        $availableSlots = [];
        $isToday = $targetDate->isToday();
        $currentTime = Carbon::now();

        foreach ($candidateSlots as $slot) {
            $slotString = $slot['time_slot']; // e.g. "14:00 - 14:30"
            $slotStartTime = Carbon::parse($formattedDate . ' ' . $slot['start_time']);

            // If target date is today, do not offer slots that have already passed (allow 15 mins buffer)
            if ($isToday && $slotStartTime->copy()->addMinutes(15)->lt($currentTime)) {
                continue;
            }

            $freeFaculties = [];

            foreach ($faculties as $faculty) {
                // Check 0: Tutor Availability Preferences (if tutor has configured available_slots)
                $facultyAvailSlots = is_array($faculty->available_slots) ? $faculty->available_slots : [];
                if (!empty($facultyAvailSlots)) {
                    if (!$this->isFacultyAvailableForSlot($facultyAvailSlots, $dayOfWeek, $slotString)) {
                        continue;
                    }
                }

                // Check 1: Batch & 1-on-1 Tuition schedule conflicts on this day of week
                $occupied = $facultyOccupiedCache[$faculty->id] ?? ['list' => []];
                $hasScheduleOverlap = false;
                foreach ($occupied['list'] as $occ) {
                    if (strcasecmp(trim($occ['day'] ?? ''), $dayOfWeek) === 0) {
                        if (Batch::slotsOverlap($slotString, $occ['time_slot'] ?? '')) {
                            $hasScheduleOverlap = true;
                            break;
                        }
                    }
                }
                if ($hasScheduleOverlap) {
                    continue; // Faculty is committed to a batch or 1-on-1 tuition
                }

                // Check 2: Existing scheduled Demo Classes on this exact date
                $demos = $facultyDemosCache[$faculty->id] ?? collect();
                $hasDemoOverlap = false;
                foreach ($demos as $demo) {
                    if (Batch::slotsOverlap($slotString, $demo->time_slot ?? '')) {
                        $hasDemoOverlap = true;
                        break;
                    }
                }
                if ($hasDemoOverlap) {
                    continue; // Faculty already has another demo class booked at this time
                }

                // Faculty is 100% free and non-committed!
                $freeFaculties[] = $faculty;
            }

            $freeCount = count($freeFaculties);
            if ($freeCount > 0) {
                $availableSlots[] = [
                    'time_slot'       => $slotString,
                    'start_time'      => $slot['start_time'],
                    'end_time'        => $slot['end_time'],
                    'display_time'    => $slot['display_start'], // e.g. "2:00 PM"
                    'display_full'    => "{$slot['display_start']} - {$slot['display_end']}",
                    'available_count' => $freeCount,
                    'available_badge' => $freeCount > 1 ? "{$freeCount} available" : "1 available",
                ];
            }
        }

        return response()->json([
            'success'         => true,
            'date'            => $formattedDate,
            'day_name'        => $dayOfWeek,
            'display_date'    => $targetDate->format('l, F jS'),
            'total_available' => count($availableSlots),
            'slots'           => $availableSlots,
        ]);
    }

    /**
     * AJAX: Confirm and book the chosen demo class time slot.
     */
    public function confirmBooking(Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $validated = $request->validate([
            'token'      => 'required|string',
            'subject'    => 'required|string|max:100',
            'demo_date'  => 'required|date',
            'time_slot'  => 'required|string|max:50',
            'notes'      => 'nullable|string|max:500',
        ]);

        $token = trim($validated['token']);
        $enquiry = Enquiry::where('token', $token)->first();
        if (!$enquiry) {
            $cleanToken = str_replace('-', '', $token);
            $enquiry = Enquiry::whereRaw("REPLACE(token, '-', '') = ?", [$cleanToken])->first();
        }

        if (!$enquiry) {
            return response()->json([
                'success' => false,
                'message' => 'Enquiry not found or booking token has expired.',
            ], 404);
        }

        // Once registered, that link should not be valid for picking or registering dates
        $alreadyRegistered = EnquiryDemoClass::where('enquiry_id', $enquiry->id)
            ->where('status', 'scheduled')
            ->first();

        if ($alreadyRegistered) {
            $regDay = Carbon::parse($alreadyRegistered->demo_date)->format('l');
            $regDate = Carbon::parse($alreadyRegistered->demo_date)->format('d F Y');
            return response()->json([
                'success'            => false,
                'already_registered' => true,
                'message'            => "This booking link has already been used and is no longer valid. You are already registered for {$alreadyRegistered->subject} on {$regDay}, {$regDate} at {$alreadyRegistered->time_slot}.",
            ], 422);
        }

        $subject = trim($validated['subject']);
        $timeSlot = trim($validated['time_slot']);

        try {
            $targetDate = Carbon::parse($validated['demo_date'])->startOfDay();
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Invalid demo date provided.'], 422);
        }

        $daysAhead = (int) AppSetting::get('demo_booking_days_ahead', 5);
        $today = Carbon::today();
        $maxAllowedDate = $today->copy()->addDays($daysAhead)->endOfDay();

        if ($targetDate->lt($today)) {
            return response()->json(['success' => false, 'message' => 'Cannot book a demo class on a past date.'], 422);
        }
        if ($targetDate->gt($maxAllowedDate)) {
            return response()->json(['success' => false, 'message' => "Selected date is beyond the allowed booking window ({$daysAhead} days from today)."], 422);
        }

        $demoDate = $targetDate->format('Y-m-d');
        $dayOfWeek = $targetDate->format('l');

        $slotDuration = (int) AppSetting::get('demo_booking_slot_duration', 30);
        $startHourStr = AppSetting::get('demo_booking_start_time', '07:00');
        $endHourStr = AppSetting::get('demo_booking_end_time', '22:30');

        $candidateSlots = $this->generateCandidateSlots($startHourStr, $endHourStr, $slotDuration);
        $matchedCandidate = collect($candidateSlots)->firstWhere('time_slot', $timeSlot);
        if (!$matchedCandidate) {
            return response()->json(['success' => false, 'message' => 'Invalid or unsupported demo time slot selected.'], 422);
        }

        $startTime = $matchedCandidate['start_time'];
        $endTime = $matchedCandidate['end_time'];

        if ($targetDate->isToday() && Carbon::parse($demoDate . ' ' . $startTime)->addMinutes(15)->lt(Carbon::now())) {
            return response()->json(['success' => false, 'message' => 'This time slot has already passed. Please select an upcoming slot.'], 422);
        }

        // Find matching faculties and pick an available tutor
        $faculties = Faculty::getMatchingFaculties($enquiry->curriculum, $enquiry->grade, $subject);
        if ($faculties->isEmpty()) {
            $faculties = Faculty::getMatchingFaculties(null, null, $subject);
        }
        if ($faculties->isEmpty()) {
            $faculties = Faculty::getMatchingFaculties($enquiry->curriculum, $enquiry->grade, null);
        }
        if ($faculties->isEmpty()) {
            $faculties = Faculty::with('user')
                ->where(function ($q) {
                    $q->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
                      ->orWhereNull('status');
                })
                ->get();
        }

        $selectedFaculty = null;

        foreach ($faculties as $faculty) {
            // Check 0: Tutor Availability Preferences (if tutor has configured available_slots)
            $facultyAvailSlots = is_array($faculty->available_slots) ? $faculty->available_slots : [];
            if (!empty($facultyAvailSlots)) {
                if (!$this->isFacultyAvailableForSlot($facultyAvailSlots, $dayOfWeek, $timeSlot)) {
                    continue;
                }
            }

            // Check 1: recurring batches & tuitions (date-specific demos are checked below)
            $occupied = $faculty->getAllOccupiedSchedules(null, null, null, false);
            $overlap = false;
            foreach ($occupied['list'] as $occ) {
                if (strcasecmp(trim($occ['day'] ?? ''), $dayOfWeek) === 0) {
                    if (Batch::slotsOverlap($timeSlot, $occ['time_slot'] ?? '')) {
                        $overlap = true;
                        break;
                    }
                }
            }
            if ($overlap) {
                continue;
            }

            // Check existing demos (excluding this student's own booking so they can reschedule freely)
            $existingDemos = EnquiryDemoClass::where('faculty_id', $faculty->id)
                ->where('demo_date', $demoDate)
                ->where('status', 'scheduled')
                ->where('enquiry_id', '!=', $enquiry->id)
                ->get();

            foreach ($existingDemos as $ed) {
                if (Batch::slotsOverlap($timeSlot, $ed->time_slot ?? '')) {
                    $overlap = true;
                    break;
                }
            }
            if ($overlap) {
                continue;
            }

            // This faculty is free!
            $selectedFaculty = $faculty;
            break;
        }

        if (!$selectedFaculty) {
            return response()->json([
                'success' => false,
                'message' => 'We apologize, but this time slot was just taken by another student or tutor availability changed. Please choose another slot.',
            ], 422);
        }

        // Generate Google Meet Link
        // REQUIREMENT: THE LINK GENERATED BY ADMIN AND STUDENT SHOULD BE SAME.
        $meetLink = null;
        $meetCode = null;
        $googleEventId = null;

        // Step 1: Check if an authentic Google Meet link was already generated for this enquiry
        // (Ensures the link generated by Admin and Student is always the exact same link)
        $existingDemoClass = EnquiryDemoClass::where('enquiry_id', $enquiry->id)
            ->where('subject', $subject)
            ->whereNotNull('meet_link')
            ->where('meet_link', '!=', '')
            ->where('meet_link', '!=', 'https://meet.google.com')
            ->first();

        if (!$existingDemoClass) {
            $existingDemoClass = EnquiryDemoClass::where('enquiry_id', $enquiry->id)
                ->whereNotNull('meet_link')
                ->where('meet_link', '!=', '')
                ->where('meet_link', '!=', 'https://meet.google.com')
                ->first();
        }

        if ($existingDemoClass && !empty($existingDemoClass->meet_link)) {
            $meetLink = $existingDemoClass->meet_link;
            $meetCode = $existingDemoClass->meet_code;
            $googleEventId = $existingDemoClass->google_event_id;
        }

        // Step 2: If no existing link, generate authentic room via Google Calendar API exactly like EnquiryController
        if (empty($meetLink)) {
            if (class_exists(GoogleMeetService::class) && GoogleMeetService::hasConnectedGoogleAccount()) {
                try {
                    $calendarService = new GoogleCalendarService();
                    $facultyEmail = $selectedFaculty->user?->email ?: $selectedFaculty->email;
                    $account = GoogleMeetService::getPreferredAccountForFaculty($selectedFaculty);

                    $title = "Demo Class: {$enquiry->student_name} ({$subject})";
                    $description = "30-min Radicle Study Demo Class for {$enquiry->student_name} (Enquiry: {$enquiry->enquiry_code}, Curriculum: {$enquiry->curriculum}, Grade: {$enquiry->grade}, Subject: {$subject}). Date: {$demoDate}, Time: {$timeSlot}.";

                    $apiRes = $calendarService->createGoogleMeetRoom(
                        $title,
                        $description,
                        $facultyEmail,
                        [],
                        $account
                    );

                    if (!empty($apiRes['success']) && !empty($apiRes['meet_link'])) {
                        $meetLink = $apiRes['meet_link'];
                        $meetCode = $apiRes['meet_code'] ?? null;
                        $googleEventId = $apiRes['event_id'] ?? null;
                    } else {
                        Log::warning("Google Calendar API returned error for student demo booking: " . ($apiRes['error'] ?? 'Unknown error'));
                    }
                } catch (\Throwable $e) {
                    Log::warning("Could not auto-generate Google Meet for student demo booking: " . $e->getMessage());
                }
            }

            // Step 3: Fallback standard collision-free Google Meet URL if Calendar API not available
            if (empty($meetLink)) {
                $meetCode = GoogleMeetService::generateMeetCode();
                $meetLink = GoogleMeetService::generateMeetUrl($meetCode);
            }
        }

        // Create or update EnquiryDemoClass record
        $demoClass = EnquiryDemoClass::updateOrCreate(
            [
                'enquiry_id' => $enquiry->id,
                'subject'    => $subject,
            ],
            [
                'faculty_id'       => $selectedFaculty->id,
                'curriculum'       => $enquiry->curriculum,
                'grade'            => $enquiry->grade,
                'demo_date'        => $demoDate,
                'time_slot'        => $timeSlot,
                'start_time'       => $startTime,
                'end_time'         => $endTime,
                'duration_minutes' => $slotDuration,
                'status'           => 'scheduled',
                'meet_link'        => $meetLink,
                'meet_code'        => $meetCode,
                'google_event_id'  => $googleEventId,
                'notes'            => $validated['notes'] ?? 'Self-booked by student via Demo Time Selection page',
            ]
        );

        $demoClass->load('faculty.user');

        // Automatically send demo confirmation to the student's WhatsApp number (template: demo_time_confirmation_for_student)
        $whatsappSent = false;
        $whatsappMsg = '';
        if (!empty($enquiry->whatsapp_number)) {
            try {
                $whatsappResult = $whatsAppService->sendDemoTimeConfirmationStudent($enquiry, $demoClass);
                $whatsappSent = !empty($whatsappResult['success']);
                if ($whatsappSent) {
                    $demoClass->update(['whatsapp_confirmed_sent_at' => Carbon::now()]);
                    $formattedPhone = $whatsAppService->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);
                    $whatsappMsg = "Demo confirmation sent to WhatsApp ({$formattedPhone}) successfully!";
                } else {
                    $errStr = is_array($whatsappResult['error'] ?? null)
                        ? json_encode($whatsappResult['error'])
                        : ($whatsappResult['error'] ?? 'MSG91 delivery error');
                    $whatsappMsg = "WhatsApp message could not be sent: {$errStr}";
                }
            } catch (\Throwable $e) {
                Log::error("Failed to automatically send demo WhatsApp to student from self-booking: " . $e->getMessage(), [
                    'enquiry_id' => $enquiry->id,
                    'demo_id'    => $demoClass->id,
                ]);
                $whatsappMsg = "WhatsApp dispatch error: " . $e->getMessage();
            }
        }

        // Record a follow-up history log
        try {
            EnquiryFollowup::create([
                'enquiry_id'         => $enquiry->id,
                'followup_date'      => $demoDate,
                'followup_time'      => $startTime,
                'followup_type'      => 'Demo Class',
                'followup_note'      => "Student self-scheduled free demo class for {$subject} on " . Carbon::parse($demoDate)->format('d M Y') . " at {$timeSlot} with tutor {$selectedFaculty->user?->name}. Google Meet Link: {$demoClass->meet_link}",
                'next_followup_date' => $demoDate,
            ]);
        } catch (\Throwable $e) {
            Log::warning("Could not create enquiry followup: " . $e->getMessage());
        }

        // Ensure enquiry is in 'followup' status
        if ($enquiry->status === 'new' || $enquiry->status === 'lead') {
            $enquiry->status = 'followup';
            $enquiry->saveQuietly();
        }

        $formattedDisplayDate = Carbon::parse($demoDate)->format('d F Y');
        $displayDay = Carbon::parse($demoDate)->format('l');
        $displayTime = Carbon::createFromFormat('H:i', $startTime)->format('g:i A') . ' - ' . Carbon::createFromFormat('H:i', $endTime)->format('g:i A');

        return response()->json([
            'success'          => true,
            'message'          => 'Your demo class has been booked successfully!' . ($whatsappSent ? ' Confirmation sent to your WhatsApp.' : ''),
            'whatsapp_sent'    => $whatsappSent,
            'whatsapp_message' => $whatsappMsg,
            'demo'             => [
                'id'           => $demoClass->id,
                'student_name' => $enquiry->student_name,
                'subject'      => $subject,
                'day'          => $displayDay,
                'date'         => $formattedDisplayDate,
                'time_slot'    => $displayTime,
                'meet_link'    => $demoClass->meet_link,
                'meet_code'    => $demoClass->meet_code,
                'tutor_name'   => $selectedFaculty->user?->name ?? 'Assigned Radicle Tutor',
                'whatsapp_sent'=> $whatsappSent,
            ],
        ]);
    }

    /**
     * Helper to generate candidate time slots in standard intervals (e.g. 30 mins)
     */
    protected function generateCandidateSlots(string $startTime, string $endTime, int $stepMinutes = 30): array
    {
        $slots = [];
        $start = Carbon::createFromFormat('H:i', $startTime);
        $end = Carbon::createFromFormat('H:i', $endTime);

        while ($start->copy()->addMinutes($stepMinutes)->lte($end)) {
            $slotStart = $start->copy();
            $slotEnd = $start->copy()->addMinutes($stepMinutes);

            $slots[] = [
                'time_slot'     => $slotStart->format('H:i') . ' - ' . $slotEnd->format('H:i'),
                'start_time'    => $slotStart->format('H:i'),
                'end_time'      => $slotEnd->format('H:i'),
                'display_start' => $slotStart->format('g:i A'),
                'display_end'   => $slotEnd->format('g:i A'),
            ];

            $start->addMinutes($stepMinutes);
        }

        return $slots;
    }

    /**
     * Check if a candidate slot is fully covered by faculty's available slots on the given day.
     */
    protected function isFacultyAvailableForSlot(array $availableSlots, string $dayOfWeek, string $candidateSlot): bool
    {
        if (empty($availableSlots)) {
            return true;
        }

        $cParsed = Batch::parseSlotTimes($candidateSlot);
        if (!$cParsed) {
            return false;
        }
        $cStart = $cParsed['start_minutes'];
        $cEnd = $cParsed['end_minutes'];

        $intervals = [];
        foreach ($availableSlots as $av) {
            $parts = explode('_', $av, 2);
            if (count($parts) === 2 && strcasecmp(trim($parts[0]), $dayOfWeek) === 0) {
                $p = Batch::parseSlotTimes(trim($parts[1]));
                if ($p) {
                    $intervals[] = [$p['start_minutes'], $p['end_minutes']];
                }
            }
        }

        if (empty($intervals)) {
            return false;
        }

        usort($intervals, fn($a, $b) => $a[0] <=> $b[0]);
        $merged = [];
        foreach ($intervals as $iv) {
            if (empty($merged)) {
                $merged[] = $iv;
            } else {
                $last = &$merged[count($merged) - 1];
                if ($iv[0] <= $last[1]) {
                    $last[1] = max($last[1], $iv[1]);
                } else {
                    $merged[] = $iv;
                }
            }
        }

        foreach ($merged as $range) {
            if ($cStart >= $range[0] && $cEnd <= $range[1]) {
                return true;
            }
        }

        return false;
    }
}

