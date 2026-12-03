<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Curriculum;
use App\Models\Enquiry;
use App\Models\EnquiryFollowup;
use App\Models\EnquiryDemoClass;
use App\Models\Faculty;
use App\Models\GoogleAccount;
use App\Models\Grade;
use App\Models\Subject;
use App\Rules\GradeBelongsToCurriculum;
use App\Rules\SubjectBelongsToGradeAndCurriculum;
use App\Services\GoogleCalendarService;
use App\Services\GoogleMeetService;
use App\Services\Msg91WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EnquiryController extends Controller
{
    /**
     * Display a listing of enquiries with search, date filter, status filter, and pagination.
     */
    public function index(Request $request)
    {
        $query = Enquiry::with(['latestFollowup', 'application'])->latest();

        // Search Filter (Enquiry ID, Student Name, Parent Name, WhatsApp, Curriculum, Grade, Subject, Country)
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('enquiry_code', 'like', "%{$search}%")
                  ->orWhere('student_name', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%")
                  ->orWhere('whatsapp_number', 'like', "%{$search}%")
                  ->orWhere('curriculum', 'like', "%{$search}%")
                  ->orWhere('grade', 'like', "%{$search}%")
                  ->orWhere('subjects_needed', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%")
                  ->orWhere('timezone', 'like', "%{$search}%");
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Application Status Sub-filter (for Completed status: All, Pending, Received, Joined, Cancelled)
        if ($request->input('status') === 'completed' && $request->filled('app_status')) {
            $appStatus = $request->input('app_status');
            if ($appStatus === 'pending') {
                $query->whereDoesntHave('application');
            } elseif ($appStatus === 'received' || $appStatus === 'new') {
                $query->whereHas('application', function ($q) {
                    $q->where('status', 'new');
                });
            } elseif ($appStatus === 'joined') {
                $query->whereHas('application', function ($q) {
                    $q->where('status', 'joined');
                });
            } elseif ($appStatus === 'cancelled' || $appStatus === 'not_joined') {
                $query->whereHas('application', function ($q) {
                    $q->whereIn('status', ['cancelled', 'not_joined']);
                });
            }
        }

        // Start Date Filter
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->input('start_date'));
        }

        // End Date Filter
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->input('end_date'));
        }

        $enquiries = $query->paginate(10)->withQueryString();

        $statusCounts = [
            'all'                  => Enquiry::count(),
            'new'                  => Enquiry::where('status', 'new')->count(),
            'followup'             => Enquiry::where('status', 'followup')->count(),
            'completed'            => Enquiry::where('status', 'completed')->count(),
            'completed_all'        => Enquiry::where('status', 'completed')->count(),
            'completed_pending'   => Enquiry::where('status', 'completed')->whereDoesntHave('application')->count(),
            'completed_received'  => Enquiry::where('status', 'completed')->whereHas('application', function ($q) {
                                          $q->where('status', 'new');
                                      })->count(),
            'completed_joined'    => Enquiry::where('status', 'completed')->whereHas('application', function ($q) {
                                          $q->where('status', 'joined');
                                      })->count(),
            'completed_cancelled' => Enquiry::where('status', 'completed')->whereHas('application', function ($q) {
                                          $q->whereIn('status', ['cancelled', 'not_joined']);
                                      })->count(),
            'cancelled'            => Enquiry::where('status', 'cancelled')->count(),
        ];

        if ($request->ajax()) {
            return view('admin.enquiry.partials.table_content', compact('enquiries', 'statusCounts'))->render();
        }

        return view('admin.enquiry.enquirylist', compact('enquiries', 'statusCounts'));
    }

    /**
     * Show the form for creating a new enquiry.
     */
    public function create()
    {
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get()->unique('subject_name');
        $nextEnquiryCode = Enquiry::generateEnquiryCode();

        return view('admin.enquiry.create', compact('curriculums', 'grades', 'subjects', 'nextEnquiryCode'));
    }

    /**
     * Store a newly created enquiry in storage.
     */
    public function store(Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $validated = $request->validate([
            'student_name'    => 'required|string|max:60',
            'curriculum'      => 'required|string|max:100',
            'grade'           => ['required', 'string', 'max:50', new GradeBelongsToCurriculum($request->input('curriculum'))],
            'subjects_needed' => ['required', new SubjectBelongsToGradeAndCurriculum($request->input('curriculum'), $request->input('grade'))],
            'parent_name'     => 'required|string|max:60',
            'whatsapp_number' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9\s\-]+$/'],
            'country'         => 'required|string|max:30',
            'timezone'        => 'required|string|max:50',
            'status'          => 'nullable|string|in:new,followup,completed,cancelled',
        ], [
            'student_name.required'    => 'Student name is required.',
            'student_name.max'         => 'Student name cannot exceed 60 characters.',
            'curriculum.required'     => 'Please select a curriculum.',
            'grade.required'          => 'Please select a grade.',
            'subjects_needed.required' => 'Please select at least one subject.',
            'parent_name.required'     => 'Parent name is required.',
            'parent_name.max'          => 'Parent name cannot exceed 60 characters.',
            'whatsapp_number.required' => 'WhatsApp number is required.',
            'whatsapp_number.max'      => 'WhatsApp number cannot exceed 25 characters.',
            'whatsapp_number.regex'    => 'Please enter a valid WhatsApp number (e.g. +918276352436).',
            'country.required'        => 'Please select a country.',
            'timezone.required'       => 'Please select a preferred timezone.',
        ]);

        $enquiryCode = Enquiry::generateEnquiryCode();

        $subjectsString = is_array($validated['subjects_needed']) 
            ? implode(', ', $validated['subjects_needed']) 
            : $validated['subjects_needed'];

        $rawWhatsapp = trim($validated['whatsapp_number']);
        $cleanWhatsapp = (str_starts_with($rawWhatsapp, '+') ? '+' : '') . preg_replace('/[^0-9]/', '', $rawWhatsapp);

        $status = $validated['status'] ?? 'new';
        $enquiry = Enquiry::create([
            'enquiry_code'    => $enquiryCode,
            'student_name'    => $validated['student_name'],
            'curriculum'      => $validated['curriculum'],
            'grade'           => $validated['grade'],
            'subjects_needed' => $subjectsString,
            'parent_name'     => $validated['parent_name'],
            'whatsapp_number' => $cleanWhatsapp,
            'country'         => $validated['country'],
            'timezone'        => $validated['timezone'],
            'status'          => $status,
            'completed_at'    => ($status === 'completed') ? now() : null,
        ]);

        // Send WhatsApp notifications to both student and admin
        $whatsAppService->sendEnquiryNotifications($enquiry);

        // If enquiry is created directly with completed status, send admission link
        if (($validated['status'] ?? 'new') === 'completed') {
            $whatsAppService->sendStudentAdmissionLink($enquiry);
        }

        return redirect()->route('admin.enquiry.index')
            ->with('success', 'Enquiry (' . $enquiryCode . ') created successfully!');
    }

    /**
     * Display the specified enquiry details.
     */
    public function show($id)
    {
        $enquiry = Enquiry::with(['followups', 'application', 'demoClasses.faculty.user'])->findOrFail($id);

        $rawSubjects = array_filter(array_map('trim', explode(',', $enquiry->subjects_needed ?? '')));
        $subjectNames = [];
        $seenSub = [];
        foreach ($rawSubjects as $s) {
            $lower = strtolower($s);
            if (!isset($seenSub[$lower])) {
                $seenSub[$lower] = true;
                $subjectNames[] = $s;
            }
        }

        $subjectCatalog = Subject::whereIn('subject_name', $subjectNames)
            ->get()
            ->keyBy(function ($item) {
                return strtolower(trim($item->subject_name));
            });

        $commonHours = \App\Models\Batch::getCommonHours();
        $demo30MinSlots = \App\Models\Batch::getDemo30MinSlots();

        return view('admin.enquiry.show', compact('enquiry', 'subjectNames', 'subjectCatalog', 'commonHours', 'demo30MinSlots'));
    }

    /**
     * Send admission registration link to student via MSG91 WhatsApp template.
     */
    public function sendLinkWhatsApp($id, Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $enquiry = Enquiry::findOrFail($id);

        if (empty($enquiry->whatsapp_number)) {
            $errorMsg = 'Student WhatsApp number is missing.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error'   => $errorMsg,
                ], 422);
            }
            return back()->with('error', $errorMsg);
        }

        $result = $whatsAppService->sendStudentAdmissionLink($enquiry);

        if ($result['success']) {
            $formattedPhone = $whatsAppService->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);
            $message = "Admission link sent successfully via WhatsApp to {$formattedPhone}!";

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'phone'   => $formattedPhone,
                    'details' => $result['response'] ?? null,
                ]);
            }

            return back()->with('success', $message);
        }

        $errorDetail = is_array($result['error'] ?? null) 
            ? json_encode($result['error']) 
            : ($result['error'] ?? 'Failed to send WhatsApp message via MSG91.');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'error'   => $errorDetail,
            ], 400);
        }

        return back()->with('error', "Could not send WhatsApp message: {$errorDetail}");
    }

    /**
     * Update the status of the specified enquiry.
     */
    public function updateStatus(Request $request, $id, Msg91WhatsAppService $whatsAppService)
    {
        $enquiry = Enquiry::with('application')->findOrFail($id);

        if ($enquiry->status === 'completed') {
            return redirect()->back()->with('error', 'Enquiry status cannot be changed because this enquiry is already completed.');
        }

        $validated = $request->validate([
            'status'             => 'required|string|in:new,followup,completed,cancelled',
            'followup_note'      => 'nullable|string',
            'next_followup_date' => 'nullable|date',
        ]);

        $previousStatus = $enquiry->status;

        $updateData = [
            'status' => $validated['status'],
        ];

        if ($validated['status'] === 'completed' && $previousStatus !== 'completed') {
            $updateData['completed_at'] = now();
        }

        $enquiry->update($updateData);

        if ($validated['status'] === 'followup' && (!empty($validated['next_followup_date']) || !empty($validated['followup_note']))) {
            EnquiryFollowup::create([
                'enquiry_id'         => $enquiry->id,
                'followup_note'      => $validated['followup_note'] ?? null,
                'next_followup_date' => $validated['next_followup_date'] ?? null,
            ]);
        }

        // When status turns to completed, automatically send application link to student via WhatsApp
        if ($validated['status'] === 'completed' && $previousStatus !== 'completed') {
            if (!empty($enquiry->whatsapp_number)) {
                $waResult = $whatsAppService->sendStudentAdmissionLink($enquiry);
                if (!empty($waResult['success'])) {
                    return redirect()->back()->with('success', 'Enquiry status updated to Completed and application link sent to student via WhatsApp successfully!');
                } else {
                    $err = is_array($waResult['error'] ?? null) 
                        ? json_encode($waResult['error']) 
                        : ($waResult['error'] ?? 'WhatsApp API error');
                    return redirect()->back()->with('warning', 'Enquiry status updated to Completed, but WhatsApp link could not be sent: ' . $err);
                }
            }
        }

        return redirect()->back()->with('success', 'Enquiry status updated successfully!');
    }

    /**
     * Store a new follow-up record for an enquiry.
     */
    public function storeFollowup(Request $request, $id)
    {
        $enquiry = Enquiry::with('application')->findOrFail($id);

        if ($enquiry->status === 'completed') {
            return redirect()->back()->with('error', 'Cannot add follow-up because this enquiry is already completed.');
        }

        $validated = $request->validate([
            'followup_note'      => 'nullable|string',
            'next_followup_date' => 'required|date',
        ], [
            'next_followup_date.required' => 'Please select the next follow-up date.',
            'next_followup_date.date'     => 'Next follow-up date must be a valid date.',
        ]);

        EnquiryFollowup::create([
            'enquiry_id'         => $enquiry->id,
            'followup_note'      => $validated['followup_note'] ?? null,
            'next_followup_date' => $validated['next_followup_date'],
        ]);

        // Auto-update enquiry status to followup
        $enquiry->update(['status' => 'followup']);

        return redirect()->back()->with('success', 'Follow-up recorded successfully!');
    }

    /**
     * Update an existing follow-up record.
     */
    public function updateFollowup(Request $request, $id)
    {
        $followup = EnquiryFollowup::findOrFail($id);

        $validated = $request->validate([
            'followup_note'      => 'nullable|string',
            'next_followup_date' => 'required|date',
        ], [
            'next_followup_date.required' => 'Please select the next follow-up date.',
            'next_followup_date.date'     => 'Next follow-up date must be a valid date.',
        ]);

        $followup->update([
            'followup_note'      => $validated['followup_note'] ?? null,
            'next_followup_date' => $validated['next_followup_date'],
        ]);

        return redirect()->back()->with('success', 'Follow-up details updated successfully!');
    }

    /**
     * Remove the specified follow-up record.
     */
    public function destroyFollowup($id)
    {
        $followup = EnquiryFollowup::findOrFail($id);
        $followup->delete();

        return redirect()->back()->with('success', 'Follow-up record deleted successfully!');
    }

    /**
     * Show the form for editing the specified enquiry.
     */
    public function edit($id)
    {
        $enquiry = Enquiry::with('application')->findOrFail($id);
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get()->unique('subject_name');

        return view('admin.enquiry.edit', compact('enquiry', 'curriculums', 'grades', 'subjects'));
    }

    /**
     * Update the specified enquiry in storage.
     */
    public function update(Request $request, $id, Msg91WhatsAppService $whatsAppService)
    {
        $enquiry = Enquiry::with('application')->findOrFail($id);

        $validated = $request->validate([
            'student_name'    => 'required|string|max:60',
            'curriculum'      => 'required|string|max:100',
            'grade'           => ['required', 'string', 'max:50', new GradeBelongsToCurriculum($request->input('curriculum'))],
            'subjects_needed' => ['required', new SubjectBelongsToGradeAndCurriculum($request->input('curriculum'), $request->input('grade'))],
            'parent_name'     => 'required|string|max:60',
            'whatsapp_number' => ['required', 'string', 'max:25', 'regex:/^\+?[0-9\s\-]+$/'],
            'country'         => 'required|string|max:30',
            'timezone'        => 'required|string|max:50',
            'status'          => 'nullable|string|in:new,followup,completed,cancelled',
        ], [
            'student_name.required'    => 'Student name is required.',
            'student_name.max'         => 'Student name cannot exceed 60 characters.',
            'curriculum.required'     => 'Please select a curriculum.',
            'grade.required'          => 'Please select a grade.',
            'subjects_needed.required' => 'Please select at least one subject.',
            'parent_name.required'     => 'Parent name is required.',
            'parent_name.max'          => 'Parent name cannot exceed 60 characters.',
            'whatsapp_number.required' => 'WhatsApp number is required.',
            'whatsapp_number.max'      => 'WhatsApp number cannot exceed 25 characters.',
            'whatsapp_number.regex'    => 'Please enter a valid WhatsApp number (e.g. +918276352436).',
            'country.required'        => 'Please select a country.',
            'timezone.required'       => 'Please select a preferred timezone.',
        ]);

        if ($enquiry->status === 'completed' && isset($validated['status']) && $validated['status'] !== 'completed') {
            return redirect()->back()->with('error', 'Enquiry status cannot be changed because this enquiry is already completed.');
        }

        $subjectsString = is_array($validated['subjects_needed']) 
            ? implode(', ', $validated['subjects_needed']) 
            : $validated['subjects_needed'];

        $rawWhatsapp = trim($validated['whatsapp_number']);
        $cleanWhatsapp = (str_starts_with($rawWhatsapp, '+') ? '+' : '') . preg_replace('/[^0-9]/', '', $rawWhatsapp);

        $enquiry->update([
            'student_name'    => $validated['student_name'],
            'curriculum'      => $validated['curriculum'],
            'grade'           => $validated['grade'],
            'subjects_needed' => $subjectsString,
            'parent_name'     => $validated['parent_name'],
            'whatsapp_number' => $cleanWhatsapp,
            'country'         => $validated['country'],
            'timezone'        => $validated['timezone'],
            'status'          => $enquiry->status,
        ]);

        return redirect()->route('admin.enquiry.index')
            ->with('success', 'Enquiry (' . ($enquiry->enquiry_code ?? ('RSENQ-' . $enquiry->id)) . ') updated successfully!');
    }

    /**
     * Remove the specified enquiry from storage.
     */
    public function destroy($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->delete();

        return redirect()->route('admin.enquiry.index')
            ->with('success', 'Enquiry deleted successfully!');
    }

    /**
     * Get matching faculties for an enquiry subject based on curriculum, grade, and subject.
     */
    public function getMatchingFacultiesForDemo(Request $request, $id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $subject = trim($request->input('subject', ''));

        if (empty($subject)) {
            return response()->json([
                'success'   => false,
                'message'   => 'Subject is required.',
                'faculties' => [],
            ], 422);
        }

        $matchLevel = 'qualified';
        $faculties = Faculty::getMatchingFaculties($enquiry->curriculum, $enquiry->grade, $subject);

        // Fallback 1: if strict match is empty, search by subject only (any curriculum/grade)
        if ($faculties->isEmpty()) {
            $faculties = Faculty::getMatchingFaculties(null, null, $subject);
            $matchLevel = 'subject';
        }

        // Fallback 2: if no subject match, search by curriculum and grade
        if ($faculties->isEmpty()) {
            $faculties = Faculty::getMatchingFaculties($enquiry->curriculum, $enquiry->grade, null);
            $matchLevel = 'curriculum';
        }

        // Fallback 3: all active staff so the admin is never blocked from selecting a staff member
        if ($faculties->isEmpty()) {
            $faculties = Faculty::with('user')
                ->where(function ($q) {
                    $q->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
                      ->orWhereNull('status');
                })
                ->get();
            $matchLevel = 'all';
        }

        // De-duplicate faculties by normalized tutor name, code, or id
        $faculties = $faculties->unique(function ($f) {
            $cleanName = strtolower(preg_replace('/[^a-z0-9]/i', '', $f->user?->name ?? ''));
            if (!empty($cleanName)) {
                return 'name_' . $cleanName;
            }
            $cleanCode = strtolower(preg_replace('/[^a-z0-9]/i', '', $f->faculty_code ?? ''));
            if (!empty($cleanCode)) {
                return 'code_' . $cleanCode;
            }
            return 'id_' . $f->id;
        })->values();

        $formatted = $faculties->map(function ($f) use ($matchLevel) {
            $availableSlots = is_array($f->available_slots) ? $f->available_slots : [];
            return [
                'id'              => $f->id,
                'name'            => $f->user?->name ?? $f->faculty_code,
                'faculty_code'    => $f->faculty_code,
                'qualification'   => $f->qualification ?? 'Faculty',
                'phone'           => $f->phone,
                'email'           => $f->user?->email ?: null,
                'available_count' => count($availableSlots),
                'match_level'     => $matchLevel,
            ];
        })->values();

        return response()->json([
            'success'     => true,
            'curriculum'  => $enquiry->curriculum,
            'grade'       => $enquiry->grade,
            'subject'     => $subject,
            'match_level' => $matchLevel,
            'faculties'   => $formatted,
        ]);
    }

    /**
     * Generate Google Meet Demo Class link for an enquiry and subject.
     */
    public function generateDemoLink(Request $request, $id, Msg91WhatsAppService $whatsAppService)
    {
        $enquiry = Enquiry::findOrFail($id);

        if ($enquiry->status !== 'followup') {
            return response()->json([
                'success' => false,
                'message' => 'Demo link can only be generated or rescheduled when the enquiry status is "followup".',
            ], 422);
        }

        $validated = $request->validate([
            'subject'     => 'required|string|max:100',
            'faculty_id'  => 'required|exists:faculties,id',
            'demo_date'   => 'required|date',
            'time_slot'   => 'required|string|max:50',
            'meet_link'   => 'nullable|string|max:255',
            'notes'       => 'nullable|string|max:500',
        ]);

        $faculty = Faculty::with('user')->findOrFail($validated['faculty_id']);
        $subject = trim($validated['subject']);
        $timeSlot = trim($validated['time_slot']);
        $demoDate = Carbon::parse($validated['demo_date'])->format('Y-m-d');

        // Extract start and end times from slot (e.g. "14:00 - 14:30" or "02:00 PM - 02:30 PM")
        $parts = explode('-', $timeSlot);
        $startTime = isset($parts[0]) ? trim($parts[0]) : '10:00';
        $endTime = isset($parts[1]) ? trim($parts[1]) : '10:30';

        $dayOfWeek = Carbon::parse($demoDate)->format('l');

        // Check Batch and Tuition recurring occupied schedules (date-specific demos are checked separately below)
        $occupiedData = $faculty->getAllOccupiedSchedules(null, null, null, false);
        foreach ($occupiedData['list'] as $occ) {
            if (strcasecmp(trim($occ['day']), $dayOfWeek) === 0) {
                if (Batch::slotsOverlap($timeSlot, $occ['time_slot'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Cannot schedule demo: {$faculty->user?->name} is already occupied on {$dayOfWeek} with {$occ['title']} ({$occ['time_slot']}). Please choose another date or time.",
                    ], 422);
                }
            }
        }

        // Check existing Demo Classes on the same date
        $existingDemo = EnquiryDemoClass::where('faculty_id', $faculty->id)
            ->where('demo_date', $demoDate)
            ->where('status', 'scheduled')
            ->where('enquiry_id', '!=', $enquiry->id)
            ->get();

        foreach ($existingDemo as $ed) {
            if (Batch::slotsOverlap($timeSlot, $ed->time_slot)) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot schedule demo: {$faculty->user?->name} already has a demo class booked on {$demoDate} at {$ed->time_slot}. Please select another time.",
                ], 422);
            }
        }

        // Generate Google Meet Link
        $meetCode = null;
        $meetLink = null;
        $googleEventId = null;

        // 1. Check if a custom real Google Meet link was entered
        $customMeetLink = trim((string) $request->input('meet_link', ''));
        if (!empty($customMeetLink)) {
            $norm = GoogleMeetService::normalizeMeetUrl($customMeetLink);
            if (!empty($norm['link'])) {
                $meetCode = $norm['code'];
                $meetLink = $norm['link'];
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'The provided Google Meet link is invalid. Please enter a valid URL (e.g. https://meet.google.com/xxx-yyyy-zzz) or leave empty to auto-generate via Google Calendar.',
                ], 422);
            }
        }

        // 2. If no custom link provided, check if an authentic meet link was already generated for this enquiry
        // (Ensures the link generated by Admin and Student is always the exact same link)
        if (empty($meetLink)) {
            $existingDc = EnquiryDemoClass::where('enquiry_id', $enquiry->id)
                ->where('subject', $subject)
                ->whereNotNull('meet_link')
                ->where('meet_link', '!=', '')
                ->where('meet_link', '!=', 'https://meet.google.com')
                ->first();

            if (!$existingDc) {
                $existingDc = EnquiryDemoClass::where('enquiry_id', $enquiry->id)
                    ->whereNotNull('meet_link')
                    ->where('meet_link', '!=', '')
                    ->where('meet_link', '!=', 'https://meet.google.com')
                    ->first();
            }

            if ($existingDc && !empty($existingDc->meet_link)) {
                $meetLink = $existingDc->meet_link;
                $meetCode = $existingDc->meet_code;
                $googleEventId = $existingDc->google_event_id;
            }
        }

        // 3. If still empty, attempt authentic generation via Google Calendar API
        if (empty($meetLink)) {
            if (class_exists(GoogleMeetService::class) && GoogleMeetService::hasConnectedGoogleAccount()) {
                try {
                    $calendarService = new GoogleCalendarService();
                    $facultyEmail = $faculty->user?->email ?: $faculty->email;
                    $account = GoogleMeetService::getPreferredAccountForFaculty($faculty);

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
                        $meetCode = $apiRes['meet_code'] ?? null;
                        $meetLink = $apiRes['meet_link'];
                        $googleEventId = $apiRes['event_id'] ?? null;
                    } else {
                        $apiErr = $apiRes['error'] ?? 'Google Calendar API failed to create meeting room.';
                        Log::error("Google Calendar demo creation failed: {$apiErr}");
                        return response()->json([
                            'success' => false,
                            'message' => "Google Calendar could not create meeting room: {$apiErr}. Please check your connected Google account in Settings or enter a valid Google Meet link.",
                        ], 422);
                    }
                } catch (\Throwable $e) {
                    Log::error("Google Calendar Demo Generation Exception: " . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => "Failed to generate Google Meet room: " . $e->getMessage() . ". Please provide a valid Google Meet link or check your Google Account connection.",
                    ], 422);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No Google Account is connected to auto-generate a Google Meet room. Please enter a valid Google Meet link (e.g. https://meet.google.com/xxx-yyyy-zzz) or connect a Google Account in Admin > Settings > Google Calendar.',
                ], 422);
            }
        }

        // Save or update EnquiryDemoClass
        $demoClass = EnquiryDemoClass::updateOrCreate(
            [
                'enquiry_id' => $enquiry->id,
                'subject'    => $subject,
            ],
            [
                'faculty_id'       => $faculty->id,
                'curriculum'       => $enquiry->curriculum,
                'grade'            => $enquiry->grade,
                'demo_date'        => $demoDate,
                'start_time'       => $startTime,
                'end_time'         => $endTime,
                'time_slot'        => $timeSlot,
                'duration_minutes' => 30,
                'meet_code'        => $meetCode,
                'meet_link'        => $meetLink,
                'google_event_id'  => $googleEventId,
                'status'           => 'scheduled',
                'notes'            => $validated['notes'] ?? null,
                'created_by'       => auth()->id(),
            ]
        );

        $demoClass->load('faculty.user');

        // Automatically send demo confirmation to the student's WhatsApp number (template: demo_time_confirmation_for_student)
        $whatsappSent = false;
        $whatsappMsg = '';
        $whatsappResult = null;

        if (!empty($enquiry->whatsapp_number)) {
            try {
                $whatsappResult = $whatsAppService->sendDemoTimeConfirmationStudent($enquiry, $demoClass);
                $whatsappSent = !empty($whatsappResult['success']);
                if ($whatsappSent) {
                    $demoClass->update(['whatsapp_confirmed_sent_at' => Carbon::now()]);
                    $formattedPhone = $whatsAppService->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);
                    $whatsappMsg = "Demo confirmation sent to student WhatsApp ({$formattedPhone}) successfully! Meeting link will be sent automatically 3 hours prior to class.";
                } else {
                    $errStr = is_array($whatsappResult['error'] ?? null)
                        ? json_encode($whatsappResult['error'])
                        : ($whatsappResult['error'] ?? 'MSG91 delivery error');
                    $whatsappMsg = "WhatsApp confirmation could not be sent: {$errStr}";
                }
            } catch (\Throwable $e) {
                Log::error("Failed to automatically send demo WhatsApp to student: " . $e->getMessage(), [
                    'enquiry_id' => $enquiry->id,
                    'demo_id'    => $demoClass->id,
                ]);
                $whatsappMsg = "WhatsApp dispatch error: " . $e->getMessage();
            }
        } else {
            $whatsappMsg = "Student WhatsApp number is not provided.";
        }

        return response()->json([
            'success'          => true,
            'message'          => "30-min Demo Class for {$subject} scheduled successfully!" . ($whatsappSent ? " WhatsApp message sent to student." : ""),
            'whatsapp_sent'    => $whatsappSent,
            'whatsapp_message' => $whatsappMsg,
            'demo_class'       => [
                'id'                  => $demoClass->id,
                'subject'             => $demoClass->subject,
                'faculty_id'          => $demoClass->faculty_id,
                'faculty_name'        => $faculty->user?->name ?? $faculty->faculty_code,
                'faculty_code'        => $faculty->faculty_code,
                'demo_date'           => $demoClass->demo_date->format('Y-m-d'),
                'demo_date_formatted' => $demoClass->demo_date->format('d M Y'),
                'time_slot'           => $demoClass->time_slot,
                'meet_link'           => $demoClass->meet_link,
                'meet_code'           => $demoClass->meet_code,
                'status'              => $demoClass->status,
                'whatsapp_sent'       => $whatsappSent,
            ],
        ]);
    }

    /**
     * Send or resend demo class meeting link to student via WhatsApp.
     */
    public function sendDemoWhatsApp($id, $demoId, Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $enquiry = Enquiry::findOrFail($id);
        $demoClass = EnquiryDemoClass::where('enquiry_id', $id)->with('faculty.user')->findOrFail($demoId);

        if (empty($enquiry->whatsapp_number)) {
            return response()->json([
                'success' => false,
                'error'   => 'Student WhatsApp number is missing.',
            ], 422);
        }

        $result = $whatsAppService->sendDemoMeetingLink($enquiry, $demoClass);

        if (!empty($result['success'])) {
            $demoClass->update(['whatsapp_link_sent_at' => Carbon::now()]);
            $formattedPhone = $whatsAppService->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);
            return response()->json([
                'success' => true,
                'message' => "Demo class link sent successfully via WhatsApp to {$formattedPhone}!",
                'phone'   => $formattedPhone,
                'details' => $result['response'] ?? null,
            ]);
        }

        $errorDetail = is_array($result['error'] ?? null)
            ? json_encode($result['error'])
            : ($result['error'] ?? 'Failed to send WhatsApp message via MSG91.');

        return response()->json([
            'success' => false,
            'error'   => $errorDetail,
        ], 400);
    }

    /**
     * Send student demo booking page link via MSG91 WhatsApp template: demo_time_picker_link_for_student.
     */
    public function sendDemoBookingWhatsApp($id, Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $enquiry = Enquiry::findOrFail($id);

        if (empty($enquiry->whatsapp_number)) {
            $errorMsg = 'Student WhatsApp number is missing.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error'   => $errorMsg,
                ], 422);
            }
            return back()->with('error', $errorMsg);
        }

        $customUrl = $request->input('url');
        $subject = $request->input('subject');
        if (empty($customUrl)) {
            $customUrl = route('demo.time_selection', ['token' => $enquiry->token]);
            if (!empty($subject)) {
                $customUrl .= '?subject=' . urlencode($subject);
            }
        }

        $result = $whatsAppService->sendStudentDemoTimePickerLink($enquiry, $customUrl);

        if (!empty($result['success'])) {
            $formattedPhone = $whatsAppService->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);
            $message = "Demo booking page link sent successfully via WhatsApp to {$formattedPhone}!";

            // Log followup history note
            try {
                EnquiryFollowup::create([
                    'enquiry_id'         => $enquiry->id,
                    'followup_date'      => now()->format('Y-m-d'),
                    'followup_time'      => now()->format('H:i'),
                    'followup_type'      => 'WhatsApp',
                    'followup_note'      => "Sent student demo booking link to WhatsApp ({$formattedPhone}) via template demo_time_picker_link_for_student" . (!empty($subject) ? " for {$subject}." : "."),
                    'next_followup_date' => now()->addDays(2)->format('Y-m-d'),
                ]);
            } catch (\Throwable $e) {
                Log::warning("Could not create enquiry followup: " . $e->getMessage());
            }

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'phone'   => $formattedPhone,
                    'url'     => $customUrl,
                    'details' => $result['response'] ?? null,
                ]);
            }

            return back()->with('success', $message);
        }

        $errorDetail = is_array($result['error'] ?? null)
            ? json_encode($result['error'])
            : ($result['error'] ?? 'Failed to send WhatsApp message via MSG91.');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => false,
                'error'   => $errorDetail,
            ], 400);
        }

        return back()->with('error', "Could not send WhatsApp message: {$errorDetail}");
    }

    /**
     * Cancel or delete demo class for an enquiry.
     */
    public function destroyDemoClass(Request $request, $id, $demoId, Msg91WhatsAppService $whatsAppService)
    {
        $demoClass = EnquiryDemoClass::where('enquiry_id', $id)
            ->with(['enquiry', 'faculty.user'])
            ->findOrFail($demoId);

        $subject = $demoClass->subject;

        // Dispatch cancellation WhatsApp message to both staff and student
        $waResults = null;
        try {
            $waResults = $whatsAppService->sendDemoCancellationToBoth($demoClass);
            $demoClass->cancellationNotified = true;
        } catch (\Throwable $e) {
            Log::error("Failed sending demo cancellation WhatsApp: " . $e->getMessage(), [
                'demo_id'    => $demoClass->id,
                'enquiry_id' => $id,
            ]);
        }

        // Clean up Google Calendar event if it exists
        if (!empty($demoClass->google_event_id)) {
            try {
                app(\App\Services\GoogleCalendarService::class)->deleteEvent($demoClass->google_event_id);
            } catch (\Throwable $e) {
                Log::warning("Could not delete Google Calendar event for cancelled demo #{$demoClass->id}: " . $e->getMessage());
            }
        }

        $demoClass->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'  => true,
                'message'  => "Demo class for {$subject} has been cancelled. Cancellation notice sent to both student and tutor via WhatsApp.",
                'subject'  => $subject,
                'whatsapp' => $waResults,
            ]);
        }

        return redirect()->back()->with('success', "Demo class for {$subject} has been cancelled. Cancellation notice sent to both student and tutor via WhatsApp.");
    }

    /**
     * Join demo class with Google profile switching for host/admin auto-admission.
     */
    public function joinDemo($id, $demoId)
    {
        $demoClass = EnquiryDemoClass::where('enquiry_id', $id)->with('faculty.user')->findOrFail($demoId);

        if (empty($demoClass->meet_link)) {
            return back()->with('error', 'The Google Meet link for this demo class has not been generated yet.');
        }

        $url = $demoClass->meet_link;

        // Preferred Google Account: connected admin account or logged-in user email
        $adminAccount = GoogleAccount::where('is_default', true)->first() ?: GoogleAccount::latest()->first();
        $targetEmail = $adminAccount?->email ?: auth()->user()?->email;

        if (!empty($targetEmail) && filter_var(trim($targetEmail), FILTER_VALIDATE_EMAIL)) {
            $sep = str_contains($url, '?') ? '&' : '?';
            $url .= $sep . 'authuser=' . urlencode(strtolower(trim($targetEmail)));
        }

        return redirect()->away($url);
    }
}


