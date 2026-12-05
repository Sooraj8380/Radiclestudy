<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Curriculum;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use App\Models\TuitionPayment;
use App\Models\Faculty;
use App\Models\Batch;
use App\Models\DailyClassSession;
use App\Models\DailyClassSessionStudent;
use App\Rules\GradeBelongsToCurriculum;
use App\Rules\SubjectBelongsToGradeAndCurriculum;
use App\Services\GoogleMeetService;
use App\Models\StudentAuth;
use App\Models\TuitionInvoice;
use App\Services\Msg91EmailService;
use App\Services\Msg91WhatsAppService;
use App\Services\TuitionBillingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    /**
     * Display a listing of applications with search, date filter, status filter, and pagination.
     */
    public function index(Request $request)
    {
        $query = Application::with(['tuitionSubjects.batches', 'studentDetail'])->latest();

        // Search Filter (Application ID, Student Name, Student Type, Enrollment No, Parent Name, Phone, Email, Curriculum, Grade, Subjects, Location, Country, Batch)
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('application_code', 'like', "%{$search}%")
                  ->orWhere('student_name', 'like', "%{$search}%")
                  ->orWhere('student_type', 'like', "%{$search}%")
                  ->orWhere('enrollment_number', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('curriculum', 'like', "%{$search}%")
                  ->orWhere('grade', 'like', "%{$search}%")
                  ->orWhere('subjects', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%")
                  ->orWhere('timezone', 'like', "%{$search}%")
                  ->orWhere('preferred_time', 'like', "%{$search}%")
                  ->orWhereHas('tuitionSubjects.batches', function ($bq) use ($search) {
                      $bq->where('batch_code', 'like', "%{$search}%")
                        ->orWhere('batch_name', 'like', "%{$search}%");
                  });
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'cancelled' || $status === 'not_joined') {
                $query->whereIn('status', ['cancelled', 'not_joined']);
            } else {
                $query->where('status', $status);
            }
        }

        // Batch Filter
        if ($request->filled('batch_id')) {
            $batchId = $request->input('batch_id');
            if ($batchId === 'individual') {
                $query->where('status', 'joined')
                      ->whereDoesntHave('tuitionSubjects.batches');
            } elseif ($batchId === 'has_batch') {
                $query->whereHas('tuitionSubjects.batches');
            } else {
                $query->whereHas('tuitionSubjects.batches', function ($bq) use ($batchId) {
                    $bq->where('batches.id', $batchId);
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

        $applications = $query->paginate(10)->withQueryString();

        $statusCounts = [
            'all'       => Application::count(),
            'new'       => Application::where('status', 'new')->count(),
            'joined'    => Application::where('status', 'joined')->count(),
            'cancelled' => Application::whereIn('status', ['cancelled', 'not_joined'])->count(),
        ];

        $batches = Batch::withCount('tuitionSubjects')->orderBy('batch_name', 'asc')->get();
        $allOpenBatches = Batch::withCount('tuitionSubjects')->where('status', 'open')->orderBy('batch_name', 'asc')->get();
        $faculties = Faculty::with('user')->where('status', 'active')->get();

        if ($request->ajax()) {
            return view('admin.application.partials.table_content', compact('applications', 'statusCounts', 'batches', 'allOpenBatches', 'faculties'))->render();
        }

        return view('admin.application.applicationlist', compact('applications', 'statusCounts', 'batches', 'allOpenBatches', 'faculties'));
    }

    /**
     * Show the form for creating a new application.
     */
    public function create(Request $request)
    {
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get()->unique('subject_name');
        $nextApplicationCode = Application::generateApplicationCode();

        $enquiry = null;
        if ($request->filled('enquiry_id')) {
            $enquiry = \App\Models\Enquiry::find($request->input('enquiry_id'));
        }

        return view('admin.application.create', compact('curriculums', 'grades', 'subjects', 'nextApplicationCode', 'enquiry'));
    }

    /**
     * Store a newly created application in storage.
     */
    public function store(Request $request)
    {
        if ($request->has('phone_number')) {
            $rawPhone = trim($request->input('phone_number'));
            $cleanPhone = (str_starts_with($rawPhone, '+') ? '+' : '') . preg_replace('/[^0-9]/', '', $rawPhone);
            $request->merge(['phone_number' => $cleanPhone]);
        }
        if ($request->has('secondary_phone') && $request->filled('secondary_phone')) {
            $rawSec = trim($request->input('secondary_phone'));
            $cleanSec = (str_starts_with($rawSec, '+') ? '+' : '') . preg_replace('/[^0-9]/', '', $rawSec);
            $request->merge(['secondary_phone' => $cleanSec]);
        }

        $validated = $request->validate(array_merge([
            'enquiry_id'        => 'nullable|exists:enquiries,id',
            'student_name'      => 'required|string|max:60',
            'student_type'      => 'required|string|in:New Joinee,Existing Student',
            'enrollment_number' => 'nullable|required_if:student_type,Existing Student|string|max:50',
            'dob'               => 'nullable|date|before_or_equal:today',
            'age'               => 'nullable|numeric|min:1|max:99',
            'gender'            => 'nullable|string|max:20',
            'curriculum'        => 'required|string|max:100',
            'grade'             => ['required', 'string', 'max:50', new GradeBelongsToCurriculum($request->input('curriculum'))],
            'course_type'       => 'nullable|string|max:100',
            'subjects'          => ['required', new SubjectBelongsToGradeAndCurriculum($request->input('curriculum'), $request->input('grade'))],
            'location'          => 'required|string|max:100',
            'country'           => 'nullable|string|max:50',
            'timezone'          => 'nullable|string|max:100',
            'preferred_time'    => 'nullable|string|max:120',
            'parent_name'       => 'required|string|max:60',
            'relationship'      => 'nullable|string|max:50',
            'phone_number'      => 'required|string|max:15|regex:/^[0-9+ ]+$/',
            'email'             => 'required|email|max:60',
            'prior_experience'  => 'nullable|string|max:100',
            'learning_goals'    => 'nullable|string|max:255',
            'secondary_name'    => 'nullable|string|max:60',
            'secondary_phone'   => 'nullable|string|max:15',
            'status'            => 'nullable|string|in:new,joined,cancelled',
        ], Application::subjectHoursValidationRules($request->input('subjects'))), array_merge([
            'student_name.required'        => 'Student name is required.',
            'student_name.max'             => 'Student name cannot exceed 60 characters.',
            'student_type.required'        => 'Please select student status.',
            'enrollment_number.required_if' => 'Please enter Enrollment Number / Student ID for existing student.',
            'enrollment_number.max'         => 'Enrollment number cannot exceed 50 characters.',
            'dob.before_or_equal'          => 'Date of birth cannot be in the future.',
            'age.min'                      => 'Age must be at least 1.',
            'age.max'                      => 'Age cannot exceed 2 digits.',
            'curriculum.required'         => 'Please select a curriculum.',
            'grade.required'              => 'Please select a grade.',
            'subjects.required'           => 'Please select at least one subject.',
            'location.required'            => 'Location is required.',
            'location.max'                 => 'Location cannot exceed 100 characters.',
            'parent_name.required'         => 'Parent/Guardian name is required.',
            'parent_name.max'              => 'Parent/Guardian name cannot exceed 60 characters.',
            'preferred_time.max'           => 'Preferred time cannot exceed 120 characters.',
            'email.required'               => 'Email address is required.',
            'email.email'                  => 'Please enter a valid email address.',
            'email.max'                    => 'Primary email address cannot exceed 60 characters.',
            'phone_number.required'        => 'Phone number is required.',
            'phone_number.max'             => 'Primary phone number cannot exceed 15 digits.',
            'phone_number.regex'           => 'Phone number can contain only numbers and optional leading +.',
            'secondary_name.max'           => 'Emergency contact name cannot exceed 60 characters.',
            'secondary_phone.max'          => 'Emergency phone number cannot exceed 15 digits.',
        ], Application::subjectHoursValidationMessages()));

        $subjectsString = is_array($validated['subjects'])
            ? implode(', ', $validated['subjects'])
            : $validated['subjects'];

        $subjectHours = Application::normalizeSubjectHours($validated['subjects'], $validated['subject_hours'] ?? []);

        $applicationCode = Application::generateApplicationCode();

        $enrollmentNo = $validated['student_type'] === 'Existing Student' ? ($validated['enrollment_number'] ?? null) : null;
        $studentDetailId = null;
        if (!empty($enrollmentNo)) {
            $matchedStudent = StudentDetail::where('enrollment_number', trim($enrollmentNo))
                ->orWhere('enrollment_number', strtoupper(trim($enrollmentNo)))
                ->first();
            if ($matchedStudent) {
                $studentDetailId = $matchedStudent->id;
            }
        }

        $application = Application::create([
            'enquiry_id'        => $validated['enquiry_id'] ?? null,
            'application_code'  => $applicationCode,
            'student_name'      => $validated['student_name'],
            'student_type'      => $validated['student_type'],
            'enrollment_number' => $enrollmentNo,
            'student_detail_id' => $studentDetailId,
            'dob'               => $validated['dob'] ?? null,
            'age'               => $validated['age'] ?? null,
            'gender'            => $validated['gender'] ?? null,
            'curriculum'        => $validated['curriculum'],
            'grade'             => $validated['grade'],
            'course_type'       => $validated['course_type'] ?? null,
            'subjects'          => $subjectsString,
            'subject_hours'     => $subjectHours,
            'location'          => $validated['location'],
            'country'           => $validated['country'] ?? null,
            'timezone'          => $validated['timezone'] ?? null,
            'preferred_time'    => $validated['preferred_time'] ?? null,
            'parent_name'       => $validated['parent_name'],
            'relationship'      => $validated['relationship'] ?? null,
            'phone_number'      => $validated['phone_number'],
            'email'             => $validated['email'],
            'prior_experience'  => $validated['prior_experience'] ?? null,
            'learning_goals'    => $validated['learning_goals'] ?? null,
            'secondary_name'    => $validated['secondary_name'] ?? null,
            'secondary_phone'   => $validated['secondary_phone'] ?? null,
            'status'            => $validated['status'] ?? 'new',
        ]);

        if (($validated['status'] ?? 'new') === 'joined') {
            $this->performTuitionConversion($application);
        }

        return redirect()->route('admin.application.index')
            ->with('success', 'Application (' . $applicationCode . ') created successfully!');
    }

    /**
     * Display the specified application details.
     */
    public function show($id)
    {
        $application = Application::with(['enquiry', 'studentDetail', 'tuitionSubjects.faculty.user', 'tuitionSubjects.batches'])->findOrFail($id);

        $subjectCatalog = Subject::all()->keyBy(function ($item) {
            return strtolower(trim($item->subject_name));
        });

        $faculties = Faculty::with('user')->where('status', 'active')->get();
        $allBatches = Batch::with(['faculty.user'])->withCount('tuitionSubjects')->orderBy('batch_name', 'asc')->get();

        return view('admin.application.show', compact('application', 'subjectCatalog', 'faculties', 'allBatches'));
    }

    /**
     * Update status of the specified application.
     */
    public function updateStatus(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        if ($application->status === 'joined') {
            return redirect()->back()->with('error', 'Status cannot be changed because this student has already been converted to Tuition (Joined).');
        }

        $validated = $request->validate([
            'status' => 'required|string|in:new,joined,cancelled',
        ]);

        if (($application->payment_status === 'paid' || $application->status === 'joined') && $validated['status'] === 'cancelled') {
            return redirect()->back()->with('error', 'Cannot set status to Cancelled for a Paid / Converted Tuition application.');
        }

        if ($validated['status'] === 'joined') {
            $enrollmentNo = $this->performTuitionConversion($application);
            return redirect()->back()->with('success', 'Student joined successfully! Enrollment #' . $enrollmentNo . ' assigned and individual tuition entries generated for each subject.');
        }

        $application->update([
            'status' => $validated['status'],
        ]);

        return redirect()->back()->with('success', 'Application status updated successfully!');
    }

    /**
     * Update payment status of the specified application.
     */
    public function updatePaymentStatus(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        $validated = $request->validate([
            'payment_status' => 'required|string|in:paid,unpaid',
        ]);

        $application->update([
            'payment_status' => $validated['payment_status'],
        ]);

        return redirect()->back()->with('success', 'Payment status updated to ' . ucfirst($validated['payment_status']) . ' successfully!');
    }

    /**
     * Show dedicated page to convert application to Tuition.
     */
    public function showConvertForm(Request $request, $id)
    {
        $application = Application::with([
            'enquiry',
            'studentDetail',
            'tuitionSubjects.faculty.user',
            'tuitionSubjects.batches.batchSchedules',
            'tuitionSubjects.tuitionSchedules',
        ])->findOrFail($id);

        $subjectCatalog = Subject::all()->keyBy(function($item) {
            return strtolower(trim($item->subject_name));
        });

        $faculties = Faculty::with('user')->where('status', 'active')->get();
        $allBatches = Batch::with(['faculty.user', 'batchSchedules'])->withCount('tuitionSubjects')->orderBy('batch_name', 'asc')->get();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $timeSlots = Batch::getTimeSlots();
        $focusSubject = $request->query('subject');

        if (empty($focusSubject)) {
            $subjectsList = $application->subjects_list;
            $convertedSubjects = $application->tuitionSubjects->pluck('subjects')->map(fn($s) => strtolower(trim($s)))->toArray();
            $unconverted = null;
            foreach ($subjectsList as $s) {
                if (!in_array(strtolower(trim($s)), $convertedSubjects)) {
                    $unconverted = trim($s);
                    break;
                }
            }
            if ($unconverted) {
                return redirect()->route('admin.application.convert', ['id' => $application->id, 'subject' => $unconverted]);
            }
            return redirect()->route('admin.application.show', $application->id)->with('info', 'All subjects for this application have already been converted to Tuition.');
        }

        return view('admin.application.convert', compact(
            'application',
            'subjectCatalog',
            'faculties',
            'allBatches',
            'days',
            'timeSlots',
            'focusSubject'
        ));
    }

    /**
     * Convert application to Tuition (sets status to joined, generates/links enrollment number, stores student_details, tuition_subjects per subject, and records initial tuition_payments and batch assignments).
     */
    public function convertToTuition(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        $request->validate([
            'subjects_data'              => 'nullable|array',
            'subjects_data.*.hourly_fee' => 'required|numeric|gt:0',
        ], [
            'subjects_data.*.hourly_fee.required' => 'Hourly rate is required for each subject.',
            'subjects_data.*.hourly_fee.numeric'  => 'Hourly rate must be a valid number.',
            'subjects_data.*.hourly_fee.gt'       => 'Hourly rate must be greater than 0.',
        ]);

        $subjectsData = $request->input('subjects_data', []);
        $enrollmentNo = $this->performTuitionConversion($application, $subjectsData);

        $invoiceNote = '';
        $student = $application->fresh()->studentDetail;
        if ($student) {
            $regInvoice = $this->findLatestJoinInvoice($student);
            if ($regInvoice) {
                $waStatus = $regInvoice->first_reminder_sent_at
                    ? ' 1st payment reminder with WhatsApp link sent to student.'
                    : '';
                $invoiceNote = " Registration invoice #{$regInvoice->invoice_number} (₹" . number_format($regInvoice->balance_amount, 2) . ") generated for collection before first class.{$waStatus}";
            }
        }

        return redirect()->route('admin.application.show', $application->id)->with('success', 'Application (' . ($application->application_code ?? 'RSAPP-' . $application->id) . ') successfully converted to Tuition! Student joined and individual tuition records created for each subject (Enrollment #' . $enrollmentNo . ').' . $invoiceNote);
    }

    /**
     * Helper to process student conversion to Tuition and create individual subject entries with batch assignments.
     */
    protected function performTuitionConversion(Application $application, array $subjectsData = [])
    {
        $enrollmentNo = $application->enrollment_number;
        $student = null;
        $isNewStudent = false;

        // Check if an existing student detail record exists for this enrollment number
        if (!empty($enrollmentNo)) {
            $student = StudentDetail::where('enrollment_number', $enrollmentNo)->first();
        }

        // If no existing student found by enrollment number, create a new student detail record
        if (!$student) {
            $isNewStudent = true;
            if (empty($enrollmentNo)) {
                $enrollmentNo = StudentDetail::generateEnrollmentNumber();
            }

            $student = StudentDetail::create([
                'enrollment_number' => $enrollmentNo,
                'student_name'      => $application->student_name,
                'student_type'      => $application->student_type ?? 'New Joinee',
                'dob'               => $application->dob,
                'age'               => $application->age,
                'gender'            => $application->gender,
                'parent_name'       => $application->parent_name,
                'relationship'      => $application->relationship,
                'phone_number'      => $application->phone_number,
                'email'             => $application->email,
                'location'          => $application->location,
                'country'           => $application->country,
                'timezone'          => $application->timezone,
                'status'            => 'active',
            ]);
        }

        // Ensure credentials exist for the student
        $studentAuth = $student->studentAuth ?? StudentAuth::createCredentialsForStudent($student);

        // Dispatch MSG91 credentials email to newly joined student if email is available
        $initialPassword = $studentAuth->temporaryPlainPassword;
        if ($isNewStudent && !empty($student->email) && !empty($initialPassword)) {
            try {
                $emailService = app(Msg91EmailService::class);
                $emailService->sendStudentCredentials(
                    email: $student->email,
                    name: $student->student_name ?: ($student->parent_name ?: 'Student'),
                    username: $studentAuth->username,
                    password: $initialPassword
                );
            } catch (\Throwable $e) {
                Log::error('Failed to send student credentials email during tuition conversion: ' . $e->getMessage(), [
                    'student_id' => $student->id,
                    'email'      => $student->email,
                    'exception'  => $e,
                ]);
            }
        }

        // Update application with joined status, enrollment number, and link student_detail_id
        $application->update([
            'status'            => 'joined',
            'enrollment_number' => $enrollmentNo,
            'student_detail_id' => $student->id,
        ]);

        // Extract individual subject names from application
        $selectedSubjects = [];
        if (!empty($application->subjects)) {
            $rawList = [];
            if (is_array($application->subjects)) {
                $rawList = $application->subjects;
            } else {
                $decoded = json_decode($application->subjects, true);
                if (is_array($decoded)) {
                    $rawList = $decoded;
                } else {
                    $rawList = preg_split('/[,;\r\n]+/', $application->subjects);
                }
            }

            foreach ((array) $rawList as $item) {
                if (is_string($item)) {
                    $parts = preg_split('/[,;\r\n]+/', $item);
                    foreach ($parts as $p) {
                        $trimmed = trim($p);
                        if (!empty($trimmed) && !in_array($trimmed, $selectedSubjects)) {
                            $selectedSubjects[] = $trimmed;
                        }
                    }
                }
            }
        }

        if (empty($selectedSubjects)) {
            $selectedSubjects = ['General Tuition'];
        }

        $statuses = is_array($application->subject_statuses) 
            ? $application->subject_statuses 
            : (is_string($application->subject_statuses) ? (json_decode($application->subject_statuses, true) ?? []) : []);

        // Create INDIVIDUAL TuitionSubject entry for EACH subject
        foreach ($selectedSubjects as $subjName) {
            $subjKey = trim($subjName);
            $input = $subjectsData[$subjKey] ?? ($subjectsData[$subjName] ?? []);
            $facultyId = !empty($input['faculty_id']) ? $input['faculty_id'] : null;
            $hourlyFee = isset($input['hourly_fee']) && is_numeric($input['hourly_fee']) ? floatval($input['hourly_fee']) : 0.00;
            $batchId = $input['batch_id'] ?? null;

            $tuitionSubject = TuitionSubject::firstOrCreate([
                'student_detail_id' => $student->id,
                'application_id'    => $application->id,
                'subjects'          => $subjKey,
            ], [
                'faculty_id'  => $facultyId,
                'curriculum'  => $application->curriculum,
                'grade'       => $application->grade,
                'course_type' => $application->course_type,
                'hourly_fee'  => $hourlyFee,
                'monthly_fee' => 0.00,
                'joined_date' => now(),
                'status'      => 'active',
            ]);

            $updateData = ['status' => 'active'];
            if (!empty($facultyId)) {
                $updateData['faculty_id'] = $facultyId;
            }
            if ($hourlyFee > 0) {
                $updateData['hourly_fee'] = $hourlyFee;
            }
            $tuitionSubject->update($updateData);

            // Handle Batch enrollment vs Individual 1-on-1 with Schedule
            if (!empty($batchId) && $batchId !== 'individual' && is_numeric($batchId)) {
                $batch = Batch::with('batchSchedules')->find($batchId);
                if ($batch) {
                    if ($batch->faculty_id) {
                        $facultyId = $batch->faculty_id;
                        $tuitionSubject->update(['faculty_id' => $facultyId]);
                    }
                    $batch->tuitionSubjects()->syncWithoutDetaching([
                        $tuitionSubject->id => [
                            'student_detail_id' => $student->id,
                            'assigned_date'     => now(),
                        ],
                    ]);

                    // Sync batch schedules to tuition subject for quick reference
                    $tuitionSubject->update([
                        'days'       => $batch->days,
                        'time_slots' => $batch->time_slots,
                        'schedules'  => $batch->schedules,
                    ]);

                    $tuitionSubject->tuitionSchedules()->delete();
                    if ($batch->batchSchedules->isNotEmpty()) {
                        foreach ($batch->batchSchedules as $bs) {
                            $tuitionSubject->tuitionSchedules()->create([
                                'faculty_id' => $facultyId,
                                'day'        => $bs->day,
                                'start_time' => $bs->start_time,
                                'end_time'   => $bs->end_time,
                                'time_slot'  => $bs->time_slot,
                            ]);
                        }
                    }
                }
            } else {
                // Individual 1-on-1 Tuition
                $tuitionSubject->batches()->detach();

                $cleanSchedules = [];
                $days = [];
                $timeSlots = [];

                $rawSchedules = $input['schedules'] ?? [];
                if (is_string($rawSchedules)) {
                    $rawSchedules = json_decode($rawSchedules, true) ?? [];
                }

                if (is_array($rawSchedules)) {
                    foreach ($rawSchedules as $sItem) {
                        if (is_array($sItem) && !empty($sItem['day']) && !empty($sItem['time_slot'])) {
                            $d = ucfirst(strtolower(trim($sItem['day'])));
                            $slot = trim($sItem['time_slot']);
                            $parts = explode('-', $slot);
                            $start = isset($parts[0]) ? trim($parts[0]) : '';
                            $end = isset($parts[1]) ? trim($parts[1]) : '';
                            $cleanSchedules[] = [
                                'day'        => $d,
                                'time_slot'  => $slot,
                                'start_time' => $start,
                                'end_time'   => $end,
                            ];
                            $days[] = $d;
                            $timeSlots[] = $slot;
                        }
                    }
                }

                // If days array provided directly
                if (empty($cleanSchedules) && !empty($input['days'])) {
                    $inputDays = (array) $input['days'];
                    $defaultSlot = $input['time_slot'] ?? ($input['time_slots'][0] ?? null);
                    if ($defaultSlot) {
                        $parts = explode('-', $defaultSlot);
                        $start = isset($parts[0]) ? trim($parts[0]) : '';
                        $end = isset($parts[1]) ? trim($parts[1]) : '';
                        foreach ($inputDays as $d) {
                            if (!empty($d)) {
                                $d = ucfirst(strtolower(trim($d)));
                                $cleanSchedules[] = [
                                    'day'        => $d,
                                    'time_slot'  => $defaultSlot,
                                    'start_time' => $start,
                                    'end_time'   => $end,
                                ];
                                $days[] = $d;
                                $timeSlots[] = $defaultSlot;
                            }
                        }
                    }
                }

                // Validate that schedules do not mutually overlap on the same day
                if (!empty($cleanSchedules)) {
                    $mutualConflict = Batch::validateMutualScheduleOverlaps($cleanSchedules);
                    if ($mutualConflict) {
                        return redirect()->back()
                            ->withInput()
                            ->withErrors([
                                'schedules' => "Cannot assign '{$subjKey}': {$mutualConflict['message']}"
                            ]);
                    }
                }

                // Validate that assigned faculty has no overlapping schedule conflicts
                if ($facultyId && !empty($cleanSchedules)) {
                    $faculty = Faculty::find($facultyId);
                    if ($faculty) {
                        foreach ($cleanSchedules as $cs) {
                            $conflict = $faculty->hasScheduleConflict($cs['day'], $cs['time_slot'], null, $tuitionSubject->id ?? null);
                            if ($conflict) {
                                $facultyName = $faculty->user->name ?? $faculty->faculty_code;
                                return redirect()->back()
                                    ->withInput()
                                    ->withErrors([
                                        'faculty_id' => "Faculty {$facultyName} cannot be assigned for '{$subjKey}' on {$cs['day']} ({$cs['time_slot']}): Time conflicts/overlaps with existing {$conflict['type']} '{$conflict['title']}' ({$conflict['time_slot']})."
                                    ]);
                            }
                        }
                    }
                }

                $tuitionSubject->update([
                    'days'       => array_values(array_unique($days)),
                    'time_slots' => array_values(array_unique($timeSlots)),
                    'schedules'  => $cleanSchedules,
                ]);

                $tuitionSubject->tuitionSchedules()->delete();
                foreach ($cleanSchedules as $cs) {
                    $tuitionSubject->tuitionSchedules()->create([
                        'faculty_id' => $facultyId,
                        'day'        => $cs['day'],
                        'start_time' => $cs['start_time'],
                        'end_time'   => $cs['end_time'],
                        'time_slot'  => $cs['time_slot'],
                    ]);
                }
            }

            // Auto-provision persistent Google Meet link for individual tuition if faculty assigned
            if ((empty($batchId) || $batchId === 'individual') && $tuitionSubject->faculty_id) {
                \App\Services\GoogleMeetService::getOrCreateForTuitionSubject($tuitionSubject, 12, null, auth()->id());
            }

            $statuses[$subjKey] = 'joined';
        }

        $application->update(['subject_statuses' => $statuses]);

        $this->generateRegistrationInvoiceForStudent($student);

        return $enrollmentNo;
    }

    /**
     * Convert a single subject of an application to Tuition.
     */
    public function convertSubjectToTuition(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        
        $validated = $request->validate([
            'subject'    => 'required|string',
            'faculty_id' => 'required|exists:faculties,id',
            'hourly_fee' => 'required|numeric|gt:0',
            'batch_id'   => 'nullable|string',
            'schedules'  => 'nullable',
        ], [
            'subject.required'    => 'Subject is required.',
            'faculty_id.required' => 'Please select a faculty/tutor for this subject.',
            'faculty_id.exists'   => 'Selected faculty does not exist.',
            'hourly_fee.required' => 'Hourly rate is required.',
            'hourly_fee.numeric'  => 'Hourly rate must be a valid number.',
            'hourly_fee.gt'       => 'Hourly rate is required and must be greater than 0.',
        ]);

        $subjectName    = trim($validated['subject']);
        $facultyId      = $validated['faculty_id'];
        $hourlyFee      = floatval($validated['hourly_fee']);
        $batchId        = $validated['batch_id'] ?? null;
        $schedulesInput = $request->input('schedules', []);

        $enrollmentNo = $this->performSingleSubjectTuitionConversion(
            $application, 
            $subjectName, 
            $hourlyFee, 
            $facultyId, 
            $batchId, 
            $schedulesInput
        );

        $batchMsg = '';
        if (!empty($batchId) && is_numeric($batchId)) {
            $b = Batch::find($batchId);
            if ($b) {
                $batchMsg = " Enrolled in Batch {$b->batch_code} ({$b->batch_name}).";
            }
        } else {
            $batchMsg = " Assigned to Individual (1-on-1) Tuition.";
        }

        $invoiceNote = '';
        $student = $application->fresh()->studentDetail;
        if ($student) {
            $regInvoice = $this->findLatestJoinInvoice($student);
            if ($regInvoice) {
                $waStatus = $regInvoice->first_reminder_sent_at
                    ? ' 1st payment reminder with WhatsApp link sent to student.'
                    : '';
                $invoiceNote = " Registration invoice #{$regInvoice->invoice_number} (₹" . number_format($regInvoice->balance_amount, 2) . ") generated for collection before first class.{$waStatus}";
            }
        }

        return redirect()->route('admin.application.show', $application->id)
            ->with('success', "Subject '{$subjectName}' successfully converted to Tuition!{$batchMsg} (Enrollment #{$enrollmentNo}).{$invoiceNote}");
    }

    /**
     * Update the status of a specific subject in an application.
     */
    public function updateSubjectStatus(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        $validated = $request->validate([
            'subject' => 'required|string',
            'status'  => 'required|string|in:new,cancelled,active,dropped,completed',
        ]);

        $subjectName = trim($validated['subject']);
        $status = $validated['status'];

        // If this subject is already in tuition_subjects:
        $tuitionSubject = TuitionSubject::where('application_id', $application->id)
            ->where('subjects', $subjectName)
            ->first();

        if ($tuitionSubject) {
            if (in_array($status, ['active', 'dropped', 'completed'])) {
                $tuitionSubject->update(['status' => $status]);
            } elseif ($status === 'cancelled') {
                $tuitionSubject->update(['status' => 'dropped']);
            }
        }

        // Update subject_statuses on application
        $statuses = is_array($application->subject_statuses) 
            ? $application->subject_statuses 
            : (is_string($application->subject_statuses) ? (json_decode($application->subject_statuses, true) ?? []) : []);
        $statuses[$subjectName] = $status;
        $application->subject_statuses = $statuses;

        // Check overall application status
        $allSubjects = $application->subjects_list;
        $hasActiveTuition = TuitionSubject::where('application_id', $application->id)
            ->where('status', 'active')
            ->exists();
        
        if ($hasActiveTuition) {
            $application->status = 'joined';
        } else {
            $allCancelled = true;
            foreach ($allSubjects as $s) {
                $sStatus = $statuses[$s] ?? $application->status;
                if ($sStatus !== 'cancelled' && $sStatus !== 'dropped') {
                    $allCancelled = false;
                    break;
                }
            }
            if ($allCancelled && count($allSubjects) > 0) {
                $application->status = 'cancelled';
            } else {
                $application->status = 'new';
            }
        }

        $application->save();

        return redirect()->back()->with('success', "Status for '{$subjectName}' updated to " . ucfirst($status) . " successfully!");
    }

    /**
     * Helper to convert a single subject to Tuition for an application.
     */
    protected function performSingleSubjectTuitionConversion(Application $application, string $subjectName, float $hourlyFee = 0.00, $facultyId = null, $batchId = null, $schedulesInput = [])
    {
        $enrollmentNo = $application->enrollment_number;
        $student = null;
        $isNewStudent = false;

        if (!empty($enrollmentNo)) {
            $student = StudentDetail::where('enrollment_number', $enrollmentNo)->first();
        }

        if (!$student) {
            $isNewStudent = true;
            if (empty($enrollmentNo)) {
                $enrollmentNo = StudentDetail::generateEnrollmentNumber();
            }

            $student = StudentDetail::create([
                'enrollment_number' => $enrollmentNo,
                'student_name'      => $application->student_name,
                'student_type'      => $application->student_type ?? 'New Joinee',
                'dob'               => $application->dob,
                'age'               => $application->age,
                'gender'            => $application->gender,
                'parent_name'       => $application->parent_name,
                'relationship'      => $application->relationship,
                'phone_number'      => $application->phone_number,
                'email'             => $application->email,
                'location'          => $application->location,
                'country'           => $application->country,
                'timezone'          => $application->timezone,
                'status'            => 'active',
            ]);
        }

        // Ensure credentials exist for the student
        $studentAuth = $student->studentAuth ?? StudentAuth::createCredentialsForStudent($student);

        // Dispatch MSG91 credentials email to newly joined student if email is available
        $initialPassword = $studentAuth->temporaryPlainPassword;
        if ($isNewStudent && !empty($student->email) && !empty($initialPassword)) {
            try {
                $emailService = app(Msg91EmailService::class);
                $emailService->sendStudentCredentials(
                    email: $student->email,
                    name: $student->student_name ?: ($student->parent_name ?: 'Student'),
                    username: $studentAuth->username,
                    password: $initialPassword
                );
            } catch (\Throwable $e) {
                Log::error('Failed to send student credentials email during single subject tuition conversion: ' . $e->getMessage(), [
                    'student_id' => $student->id,
                    'email'      => $student->email,
                    'exception'  => $e,
                ]);
            }
        }

        // Update application with enrollment number and link student_detail_id
        $application->update([
            'status'            => 'joined',
            'enrollment_number' => $enrollmentNo,
            'student_detail_id' => $student->id,
        ]);

        // Create or update TuitionSubject for this single subject
        $tuitionSubject = TuitionSubject::firstOrCreate([
            'student_detail_id' => $student->id,
            'application_id'    => $application->id,
            'subjects'          => trim($subjectName),
        ], [
            'faculty_id'  => $facultyId,
            'curriculum'  => $application->curriculum,
            'grade'       => $application->grade,
            'course_type' => $application->course_type,
            'hourly_fee'  => $hourlyFee,
            'monthly_fee' => 0.00,
            'joined_date' => now(),
            'status'      => 'active',
        ]);

        $updateData = [
            'hourly_fee' => $hourlyFee,
            'status'     => 'active',
        ];
        if (!empty($facultyId)) {
            $updateData['faculty_id'] = $facultyId;
        }
        $tuitionSubject->update($updateData);

        // Handle Batch enrollment
        if (!empty($batchId) && $batchId !== 'individual' && is_numeric($batchId)) {
            $batch = Batch::find($batchId);
            if ($batch) {
                if ($batch->faculty_id) {
                    $facultyId = $batch->faculty_id;
                    $tuitionSubject->update(['faculty_id' => $facultyId]);
                }
                $batch->tuitionSubjects()->syncWithoutDetaching([
                    $tuitionSubject->id => [
                        'student_detail_id' => $student->id,
                        'assigned_date'     => now(),
                    ],
                ]);

                // Copy batch schedules to tuition_subject and tuition_subject_schedules
                if (!empty($batch->schedules) && is_array($batch->schedules)) {
                    $bDays = [];
                    $bSlots = [];
                    $cleanBatchScheds = [];
                    foreach ($batch->schedules as $bs) {
                        if (!empty($bs['day']) && !empty($bs['time_slot'])) {
                            $d = ucfirst(strtolower(trim($bs['day'])));
                            $slot = trim($bs['time_slot']);
                            $parts = explode('-', $slot);
                            $bDays[] = $d;
                            $bSlots[] = $slot;
                            $cleanBatchScheds[] = [
                                'day'        => $d,
                                'time_slot'  => $slot,
                                'start_time' => $bs['start_time'] ?? (trim($parts[0] ?? '')),
                                'end_time'   => $bs['end_time'] ?? (trim($parts[1] ?? '')),
                            ];
                        }
                    }

                    $tuitionSubject->update([
                        'days'       => array_values(array_unique($bDays)),
                        'time_slots' => array_values(array_unique($bSlots)),
                        'schedules'  => $cleanBatchScheds,
                    ]);

                    $tuitionSubject->tuitionSchedules()->delete();
                    foreach ($cleanBatchScheds as $cbs) {
                        $tuitionSubject->tuitionSchedules()->create([
                            'faculty_id' => $facultyId,
                            'day'        => $cbs['day'],
                            'start_time' => $cbs['start_time'],
                            'end_time'   => $cbs['end_time'],
                            'time_slot'  => $cbs['time_slot'],
                        ]);
                    }
                }
            }
        } else {
            // Individual (1-on-1) Tuition Mode
            $tuitionSubject->batches()->detach();

            $cleanSchedules = [];
            $days = [];
            $timeSlots = [];

            if (!empty($schedulesInput)) {
                $rawList = is_string($schedulesInput) ? json_decode($schedulesInput, true) : $schedulesInput;
                if (is_array($rawList)) {
                    foreach ($rawList as $sItem) {
                        if (is_array($sItem) && !empty($sItem['day']) && !empty($sItem['time_slot'])) {
                            $d = ucfirst(strtolower(trim($sItem['day'])));
                            $slot = trim($sItem['time_slot']);
                            $parts = explode('-', $slot);
                            $start = !empty($sItem['start_time']) ? trim($sItem['start_time']) : (trim($parts[0] ?? ''));
                            $end = !empty($sItem['end_time']) ? trim($sItem['end_time']) : (trim($parts[1] ?? ''));

                            $cleanSchedules[] = [
                                'day'        => $d,
                                'time_slot'  => $slot,
                                'start_time' => $start,
                                'end_time'   => $end,
                            ];
                            $days[] = $d;
                            $timeSlots[] = $slot;
                        }
                    }
                }
            }

            // Validate that schedules do not mutually overlap on the same day
            if (!empty($cleanSchedules)) {
                $mutualConflict = Batch::validateMutualScheduleOverlaps($cleanSchedules);
                if ($mutualConflict) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'schedules' => "Cannot assign '{$subjectName}': {$mutualConflict['message']}"
                    ]);
                }
            }

            // Validate that assigned faculty has no overlapping schedule conflicts
            if ($facultyId && !empty($cleanSchedules)) {
                $faculty = Faculty::find($facultyId);
                if ($faculty) {
                    foreach ($cleanSchedules as $cs) {
                        $conflict = $faculty->hasScheduleConflict($cs['day'], $cs['time_slot'], null, $tuitionSubject->id ?? null);
                        if ($conflict) {
                            $facultyName = $faculty->user->name ?? $faculty->faculty_code;
                            throw \Illuminate\Validation\ValidationException::withMessages([
                                'faculty_id' => "Faculty {$facultyName} cannot be assigned on {$cs['day']} ({$cs['time_slot']}): Time conflicts/overlaps with existing {$conflict['type']} '{$conflict['title']}' ({$conflict['time_slot']})."
                            ]);
                        }
                    }
                }
            }

            $tuitionSubject->update([
                'days'       => array_values(array_unique($days)),
                'time_slots' => array_values(array_unique($timeSlots)),
                'schedules'  => $cleanSchedules,
            ]);

            $tuitionSubject->tuitionSchedules()->delete();
            foreach ($cleanSchedules as $cs) {
                $tuitionSubject->tuitionSchedules()->create([
                    'faculty_id' => $facultyId,
                    'day'        => $cs['day'],
                    'start_time' => $cs['start_time'],
                    'end_time'   => $cs['end_time'],
                    'time_slot'  => $cs['time_slot'],
                ]);
            }
        }

        // Auto-provision persistent Google Meet link for individual tuition if faculty assigned
        if ((empty($batchId) || $batchId === 'individual') && $tuitionSubject->faculty_id) {
            \App\Services\GoogleMeetService::getOrCreateForTuitionSubject($tuitionSubject, 12, null, auth()->id());
        }

        // Update subject_statuses
        $statuses = is_array($application->subject_statuses) 
            ? $application->subject_statuses 
            : (is_string($application->subject_statuses) ? (json_decode($application->subject_statuses, true) ?? []) : []);
        $statuses[trim($subjectName)] = 'joined';
        $application->update(['subject_statuses' => $statuses]);

        $this->generateRegistrationInvoiceForStudent($student);

        return $enrollmentNo;
    }

    /**
     * Generate or refresh the initial registration invoice (joined date to month-end)
     * and automatically dispatch the 1st WhatsApp payment reminder link so fee payment
     * can be collected before the student attends their first class.
     */
    protected function generateRegistrationInvoiceForStudent(StudentDetail $student): ?TuitionInvoice
    {
        try {
            $freshStudent = $student->fresh(['tuitionSubjects.tuitionSchedules', 'tuitionSubjects.batches.batchSchedules']);
            $now = Carbon::now('Asia/Kolkata');
            $billingService = app(TuitionBillingService::class);

            $result = $billingService->generateOrUpdateInvoice(
                $freshStudent,
                $now->format('F Y'),
                [
                    'invoice_type'         => 'registration',
                    'create_razorpay_link' => true,
                ]
            );

            $invoice = $result['invoice'] ?? null;

            // If joined on the last day of the month with ₹0 classes remaining this month,
            // generate next month's advance invoice so the student receives their payment link right away.
            if ((!$invoice || !empty($result['skipped'])) && $now->isLastOfMonth()) {
                $nextMonth = $now->copy()->addMonthNoOverflow()->format('F Y');
                $result = $billingService->generateOrUpdateInvoice(
                    $freshStudent,
                    $nextMonth,
                    [
                        'invoice_type'         => 'monthly_advance',
                        'create_razorpay_link' => true,
                    ]
                );
                $invoice = $result['invoice'] ?? $invoice;
            }

            if (
                $invoice
                && $invoice->status !== 'paid'
                && (float) $invoice->balance_amount > 0
                && !empty($invoice->payment_url)
                && (empty($invoice->first_reminder_sent_at) || !empty($result['link_created']))
            ) {
                $waResult = app(Msg91WhatsAppService::class)->sendMonthlyFirstReminder($freshStudent, $invoice);
                if (!empty($waResult['success'])) {
                    $invoice->update(['first_reminder_sent_at' => now()]);
                    Log::info("Auto-sent 1st WhatsApp payment reminder on tuition join [Student #{$freshStudent->id}, Invoice #{$invoice->invoice_number}].");
                } else {
                    Log::warning('Failed to auto-send 1st WhatsApp payment reminder on tuition join.', [
                        'student_id' => $freshStudent->id,
                        'invoice_id' => $invoice->id,
                        'error'      => $waResult['error'] ?? 'Unknown error',
                    ]);
                }
            }

            return $invoice;
        } catch (\Throwable $e) {
            Log::error('Failed to auto-generate registration invoice on tuition conversion: ' . $e->getMessage(), [
                'student_id' => $student->id,
                'exception'  => $e,
            ]);

            return null;
        }
    }

    /**
     * Locate the current-month (or month-end next-month fallback) invoice created at tuition join.
     */
    protected function findLatestJoinInvoice(StudentDetail $student): ?TuitionInvoice
    {
        $now = Carbon::now('Asia/Kolkata');
        $currentMonth = $now->format('F Y');

        $invoice = TuitionInvoice::where('student_detail_id', $student->id)
            ->where('billing_month', $currentMonth)
            ->first();

        if (!$invoice && $now->isLastOfMonth()) {
            $nextMonth = $now->copy()->addMonthNoOverflow()->format('F Y');
            $invoice = TuitionInvoice::where('student_detail_id', $student->id)
                ->where('billing_month', $nextMonth)
                ->first();
        }

        return $invoice;
    }

    /**
     * Assign or update batch assignment for an existing tuition subject.
     */
    public function assignSubjectBatch(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        $validated = $request->validate([
            'tuition_subject_id' => 'required|exists:tuition_subjects,id',
            'batch_id'           => 'required|string',
        ]);

        $tuitionSubject = TuitionSubject::where('application_id', $application->id)
            ->findOrFail($validated['tuition_subject_id']);

        $batchId = $validated['batch_id'];

        if ($batchId === 'individual') {
            $tuitionSubject->batches()->detach();
            return redirect()->back()->with('success', "Subject '{$tuitionSubject->subjects}' set to Individual (1-on-1) tuition successfully.");
        }

        $batch = Batch::findOrFail($batchId);

        // Check if batch is full and student isn't already in it
        if (!$batch->tuitionSubjects->contains($tuitionSubject->id) && $batch->isFull()) {
            return redirect()->back()->with('error', "Cannot assign to Batch {$batch->batch_code}. It has reached maximum capacity ({$batch->max_students} students).");
        }

        $batch->tuitionSubjects()->syncWithoutDetaching([
            $tuitionSubject->id => [
                'student_detail_id' => $tuitionSubject->student_detail_id,
                'assigned_date'     => now(),
            ],
        ]);

        if ($batch->faculty_id) {
            $tuitionSubject->update(['faculty_id' => $batch->faculty_id]);
        }

        return redirect()->back()->with('success', "Subject '{$tuitionSubject->subjects}' successfully assigned to Batch {$batch->batch_code} ({$batch->batch_name})!");
    }

    /**
     * Display a listing of converted tuition enrolments (individual per subject).
     */
    public function tuitionList(Request $request)
    {
        $query = TuitionSubject::with(['studentDetail', 'application', 'batches'])->latest();

        // Search Filter
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('subjects', 'like', "%{$search}%")
                  ->orWhere('curriculum', 'like', "%{$search}%")
                  ->orWhere('grade', 'like', "%{$search}%")
                  ->orWhere('course_type', 'like', "%{$search}%")
                  ->orWhereHas('studentDetail', function ($sq) use ($search) {
                      $sq->where('student_name', 'like', "%{$search}%")
                        ->orWhere('enrollment_number', 'like', "%{$search}%")
                        ->orWhere('parent_name', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('application', function ($aq) use ($search) {
                      $aq->where('application_code', 'like', "%{$search}%");
                  });
            });
        }

        // Tuition Status Filter (active / completed)
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Payment Status Filter
        if ($request->filled('payment_status')) {
            $paymentStatus = $request->input('payment_status');
            $query->whereHas('application', function ($aq) use ($paymentStatus) {
                $aq->where('payment_status', $paymentStatus);
            });
        }

        // Start Date Filter
        if ($request->filled('start_date')) {
            $query->whereDate('joined_date', '>=', $request->input('start_date'));
        }

        // End Date Filter
        if ($request->filled('end_date')) {
            $query->whereDate('joined_date', '<=', $request->input('end_date'));
        }

        $tuitions = $query->paginate(10)->withQueryString();

        $statusCounts = [
            'all'       => TuitionSubject::count(),
            'active'    => TuitionSubject::where('status', 'active')->count(),
            'completed' => TuitionSubject::where('status', 'completed')->count(),
            'dropped'   => TuitionSubject::where('status', 'dropped')->count(),
            'paid'      => TuitionSubject::whereHas('application', function ($q) { $q->where('payment_status', 'paid'); })->count(),
            'unpaid'    => TuitionSubject::whereHas('application', function ($q) { $q->where('payment_status', 'unpaid'); })->count(),
        ];

        if ($request->ajax()) {
            return view('admin.tuition.partials.table_content', compact('tuitions', 'statusCounts'))->render();
        }

        return view('admin.tuition.index', compact('tuitions', 'statusCounts'));
    }

    /**
     * Handle cleanup when a tuition subject is marked as dropped/discontinued:
     * - Cancel Google Meet link and daily calendar reminders
     * - Remove unheld upcoming 1-on-1 DailyClassSession records
     * - Detach student from batches and remove unheld upcoming batch daily sessions for this student
     */
    protected function handleTuitionDropped(TuitionSubject $tuition, string $droppedDate, ?string $dropReason = null): void
    {
        $tuition->update([
            'dropped_date'   => $droppedDate,
            'drop_reason'    => $dropReason ?: $tuition->drop_reason,
            'completed_date' => null,
        ]);

        // 1. Cancel Google Calendar event and daily reminders
        try {
            GoogleMeetService::cancelForTuitionSubject($tuition);
        } catch (\Exception $e) {
            Log::warning("Failed to cancel Google Meet for dropped tuition #{$tuition->id}: " . $e->getMessage());
        }

        // 2. Remove upcoming unheld 1-on-1 DailyClassSession records for this tuition
        // (session_date >= droppedDate AND attendance has not been taken AND status != completed)
        $upcomingSessions = DailyClassSession::where('tuition_subject_id', $tuition->id)
            ->whereDate('session_date', '>=', $droppedDate)
            ->where('attendance_taken', false)
            ->where('status', '!=', 'completed')
            ->get();

        foreach ($upcomingSessions as $session) {
            DailyClassSession::where('rescheduled_to_session_id', $session->id)
                ->update(['rescheduled_to_session_id' => null]);
            DailyClassSession::where('rescheduled_from_session_id', $session->id)
                ->update(['rescheduled_from_session_id' => null]);

            $session->delete();
        }

        // 3. If this tuition was in a batch, detach from batch and remove upcoming batch session student records
        if ($tuition->batches()->exists()) {
            $batchIds = $tuition->batches->pluck('id')->toArray();
            $tuition->batches()->detach();

            if (!empty($batchIds) && $tuition->student_detail_id) {
                $batchSessionIds = DailyClassSession::whereIn('batch_id', $batchIds)
                    ->whereDate('session_date', '>=', $droppedDate)
                    ->where('attendance_taken', false)
                    ->where('status', '!=', 'completed')
                    ->pluck('id')
                    ->toArray();

                if (!empty($batchSessionIds)) {
                    DailyClassSessionStudent::whereIn('daily_class_session_id', $batchSessionIds)
                        ->where('student_detail_id', $tuition->student_detail_id)
                        ->delete();
                }
            }
        }
    }

    /**
     * Handle cleanup when a tuition subject is marked as completed:
     * - Cancel Google Meet link and daily calendar reminders
     * - Remove unheld upcoming 1-on-1 DailyClassSession records
     * - Detach student from batches and remove unheld upcoming batch daily sessions for this student
     * - Note: Student notes and study materials remain visible for revision (Option A)
     */
    protected function handleTuitionCompleted(TuitionSubject $tuition, string $completedDate): void
    {
        $tuition->update([
            'completed_date' => $completedDate,
            'dropped_date'   => null,
            'drop_reason'    => null,
        ]);

        // 1. Cancel Google Calendar event and daily reminders
        try {
            GoogleMeetService::cancelForTuitionSubject($tuition);
        } catch (\Exception $e) {
            Log::warning("Failed to cancel Google Meet for completed tuition #{$tuition->id}: " . $e->getMessage());
        }

        // 2. Remove upcoming unheld 1-on-1 DailyClassSession records for this tuition
        // (session_date >= completedDate AND attendance has not been taken AND status != completed)
        $upcomingSessions = DailyClassSession::where('tuition_subject_id', $tuition->id)
            ->whereDate('session_date', '>=', $completedDate)
            ->where('attendance_taken', false)
            ->where('status', '!=', 'completed')
            ->get();

        foreach ($upcomingSessions as $session) {
            DailyClassSession::where('rescheduled_to_session_id', $session->id)
                ->update(['rescheduled_to_session_id' => null]);
            DailyClassSession::where('rescheduled_from_session_id', $session->id)
                ->update(['rescheduled_from_session_id' => null]);

            $session->delete();
        }

        // 3. If this tuition was in a batch, detach from batch and remove upcoming batch session student records
        if ($tuition->batches()->exists()) {
            $batchIds = $tuition->batches->pluck('id')->toArray();
            $tuition->batches()->detach();

            if (!empty($batchIds) && $tuition->student_detail_id) {
                $batchSessionIds = DailyClassSession::whereIn('batch_id', $batchIds)
                    ->whereDate('session_date', '>=', $completedDate)
                    ->where('attendance_taken', false)
                    ->where('status', '!=', 'completed')
                    ->pluck('id')
                    ->toArray();

                if (!empty($batchSessionIds)) {
                    DailyClassSessionStudent::whereIn('daily_class_session_id', $batchSessionIds)
                        ->where('student_detail_id', $tuition->student_detail_id)
                        ->delete();
                }
            }
        }
    }

    /**
     * Update the status of a specific tuition subject enrolment (active, completed, dropped).
     */
    public function updateTuitionStatus(Request $request, $id)
    {
        $tuition = TuitionSubject::with(['application', 'studentDetail'])->findOrFail($id);

        $validated = $request->validate([
            'status'         => 'required|string|in:active,completed,dropped',
            'completed_date' => 'nullable|date',
            'dropped_date'   => 'nullable|date',
            'drop_reason'    => 'nullable|string',
        ]);

        $status = $validated['status'];
        $isDropped = ($status === 'dropped');
        $isCompleted = ($status === 'completed');
        $droppedDate = $isDropped ? ($request->input('dropped_date') ?: now()->toDateString()) : null;
        $dropReason = $isDropped ? $request->input('drop_reason') : null;
        $completedDate = $isCompleted ? ($request->input('completed_date') ?: now()->toDateString()) : null;

        $updateData = [
            'status' => $status,
        ];
        if ($isDropped) {
            $updateData['dropped_date']   = $droppedDate;
            $updateData['drop_reason']    = $dropReason;
            $updateData['completed_date'] = null;
        } elseif ($isCompleted) {
            $updateData['completed_date'] = $completedDate;
            $updateData['dropped_date']   = null;
            $updateData['drop_reason']    = null;
        } else {
            $updateData['dropped_date']   = null;
            $updateData['drop_reason']    = null;
            $updateData['completed_date'] = null;
        }

        $tuition->update($updateData);

        // Keep application's subject_statuses array in sync if application exists
        if ($tuition->application) {
            $app = $tuition->application;
            $statuses = is_array($app->subject_statuses) 
                ? $app->subject_statuses 
                : (is_string($app->subject_statuses) ? (json_decode($app->subject_statuses, true) ?? []) : []);
            $statuses[trim($tuition->subjects)] = $status;
            $app->update(['subject_statuses' => $statuses]);
        }

        $label = $status === 'active' ? 'Active' : ucfirst($status);
        $calMsg = '';

        if ($isCompleted) {
            $this->handleTuitionCompleted($tuition, $completedDate);
            $compFormatted = \Carbon\Carbon::parse($completedDate)->format('d M Y');
            $calMsg = " Upcoming classes and calendar reminders removed. Fees calculated up to {$compFormatted}. Notes remain accessible for revision.";
        } elseif ($isDropped) {
            $this->handleTuitionDropped($tuition, $droppedDate, $dropReason);
            $calMsg = " Upcoming classes and calendar reminders removed. Fees calculated up to {$droppedDate}.";
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Tuition '{$tuition->subjects}' marked as {$label}.{$calMsg}",
                'status'  => $status,
            ]);
        }

        return redirect()->back()->with('success', "Tuition '{$tuition->subjects}' marked as {$label} successfully!{$calMsg}");
    }

    /**
     * Display the specified tuition course / enrolment details.
     */
    public function showTuition($id)
    {
        $tuition = TuitionSubject::with([
            'studentDetail.studentAuth',
            'application',
            'faculty.user',
            'batches.faculty.user',
            'batches.batchSchedules',
            'batches.googleMeetLink',
            'tuitionSchedules',
            'googleMeetLink',
        ])->findOrFail($id);

        return view('admin.tuition.show', compact('tuition'));
    }

    /**
     * Show the form for editing a specific tuition course / enrolment.
     */
    public function editTuition($id)
    {
        $tuition = TuitionSubject::with(['studentDetail', 'application', 'faculty.user', 'batches.batchSchedules', 'tuitionSchedules', 'googleMeetLink', 'batches.googleMeetLink'])->findOrFail($id);
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        // Filter faculties strictly based on the tuition's subject (with fallback to subject-only match)
        $matchingFaculties = collect();
        if (!empty($tuition->subjects)) {
            $matchingFaculties = Faculty::getMatchingFaculties($tuition->curriculum, $tuition->grade, $tuition->subjects);
            if ($matchingFaculties->isEmpty()) {
                $matchingFaculties = Faculty::getMatchingFaculties(null, null, $tuition->subjects);
            }
        }
        $faculties = $matchingFaculties->isNotEmpty() ? $matchingFaculties : Faculty::with('user')->where('status', 'active')->get();

        // Ensure currently assigned faculty is preserved in the list if already set
        if ($tuition->faculty && !$faculties->contains('id', $tuition->faculty_id)) {
            $faculties = $faculties->prepend($tuition->faculty);
        }

        // Filter batches for this subject
        $matchingBatches = collect();
        if (!empty($tuition->subjects)) {
            $matchingBatches = Batch::getMatchingBatches($tuition->curriculum, $tuition->grade, $tuition->subjects);
            if ($matchingBatches->isEmpty()) {
                $matchingBatches = Batch::with(['batchSchedules', 'faculty.user'])
                    ->where('status', '!=', 'cancelled')
                    ->where(function ($q) use ($tuition) {
                        $s = strtolower(trim($tuition->subjects));
                        $q->whereRaw('LOWER(subject) = ?', [$s])
                          ->orWhereRaw('LOWER(batch_name) LIKE ?', ["%{$s}%"]);
                    })->get();
            }
        }
        $batches = $matchingBatches->isNotEmpty() ? $matchingBatches : Batch::with(['batchSchedules', 'faculty.user'])->where('status', '!=', 'cancelled')->orderBy('batch_name', 'asc')->get();
        $assignedBatch = $tuition->batches->first();
        if ($assignedBatch && !$batches->contains('id', $assignedBatch->id)) {
            $batches = $batches->prepend($assignedBatch);
        }

        // Fetch subjects for this curriculum & grade if available, or all subjects
        $subjectsQuery = Subject::orderBy('subject_name', 'asc');
        if (!empty($tuition->curriculum)) {
            $curr = $tuition->curriculum;
            $subjectsQuery->where(function ($q) use ($curr) {
                $q->where('curriculum', $curr)
                  ->orWhereHas('curriculum', fn($cq) => $cq->where('name', $curr));
            });
        }
        if (!empty($tuition->grade)) {
            $grd = $tuition->grade;
            $subjectsQuery->where(function ($q) use ($grd) {
                $q->where('class', $grd)
                  ->orWhereHas('grade', fn($gq) => $gq->where('name', $grd));
            });
        }
        $subjects = $subjectsQuery->get()->unique('subject_name');
        if ($subjects->isEmpty()) {
            $subjects = Subject::orderBy('subject_name', 'asc')->get()->unique('subject_name');
        }

        return view('admin.tuition.edit', compact('tuition', 'curriculums', 'grades', 'subjects', 'faculties', 'batches'));
    }

    /**
     * Update the specified tuition course / enrolment in storage.
     */
    public function updateTuition(Request $request, $id)
    {
        $tuition = TuitionSubject::with(['application', 'studentDetail'])->findOrFail($id);
        $oldSubject = $tuition->subjects;

        $validated = $request->validate([
            'status'         => 'required|string|in:active,completed,dropped',
            'completed_date' => 'nullable|date',
            'dropped_date'   => 'nullable|date',
            'drop_reason'    => 'nullable|string|max:1000',
            'monthly_fee'    => 'nullable|numeric|min:0',
            'hourly_fee'     => 'nullable|numeric|min:0',
            'joined_date'    => 'nullable|date',
            'curriculum'     => 'nullable|string|max:100',
            'grade'          => 'nullable|string|max:50',
            'course_type'    => 'nullable|string|max:100',
            'subjects'       => 'required|string|max:255',
            'faculty_id'     => 'nullable|exists:faculties,id',
            'batch_id'       => 'nullable|exists:batches,id',
            'schedules'      => 'nullable',
        ]);

        $facultyId = $validated['faculty_id'] ?: null;
        $batchId = $request->input('batch_id');

        $isDropped = ($validated['status'] === 'dropped');
        $isCompleted = ($validated['status'] === 'completed');
        $droppedDate = $isDropped ? ($request->input('dropped_date') ?: now()->toDateString()) : null;
        $dropReason = $isDropped ? $request->input('drop_reason') : null;
        $completedDate = $isCompleted ? ($request->input('completed_date') ?: now()->toDateString()) : null;

        $updateData = [
            'status'       => $validated['status'],
            'monthly_fee'  => $validated['monthly_fee'] ?? $tuition->monthly_fee,
            'hourly_fee'   => $validated['hourly_fee'] ?? $tuition->hourly_fee,
            'joined_date'  => $validated['joined_date'] ?? $tuition->joined_date,
            'curriculum'   => $validated['curriculum'] ?? $tuition->curriculum,
            'grade'        => $validated['grade'] ?? $tuition->grade,
            'course_type'  => $validated['course_type'] ?? $tuition->course_type,
            'subjects'     => $validated['subjects'],
            'faculty_id'   => $facultyId,
        ];

        if ($isDropped) {
            $updateData['dropped_date']   = $droppedDate;
            $updateData['drop_reason']    = $dropReason;
            $updateData['completed_date'] = null;
        } elseif ($isCompleted) {
            $updateData['completed_date'] = $completedDate;
            $updateData['dropped_date']   = null;
            $updateData['drop_reason']    = null;
        } else {
            $updateData['dropped_date']   = null;
            $updateData['drop_reason']    = null;
            $updateData['completed_date'] = null;
        }

        $tuition->update($updateData);

        // If tuition is dropped, execute cleanup immediately and bypass schedule rebuilding
        if ($isDropped) {
            $this->handleTuitionDropped($tuition, $droppedDate, $dropReason);

            // Keep application's subject_statuses array in sync if application exists
            if ($tuition->application) {
                $app = $tuition->application;
                $statuses = is_array($app->subject_statuses) 
                    ? $app->subject_statuses 
                    : (is_string($app->subject_statuses) ? (json_decode($app->subject_statuses, true) ?? []) : []);
                
                // Remove old key if name changed
                if ($oldSubject && $oldSubject !== $validated['subjects'] && isset($statuses[trim($oldSubject)])) {
                    unset($statuses[trim($oldSubject)]);
                }
                $statuses[trim($validated['subjects'])] = 'dropped';
                $app->update(['subject_statuses' => $statuses]);
            }

            $droppedFormatted = \Carbon\Carbon::parse($droppedDate)->format('d M Y');
            return redirect()->route('admin.tuition.index')
                ->with('success', "Tuition for '{$tuition->subjects}' marked as Dropped (effective from {$droppedFormatted}). Upcoming classes and reminders removed, fees calculated up to {$droppedFormatted}.");
        }

        // If tuition is completed, execute cleanup immediately and bypass schedule rebuilding
        if ($isCompleted) {
            $this->handleTuitionCompleted($tuition, $completedDate);

            // Keep application's subject_statuses array in sync if application exists
            if ($tuition->application) {
                $app = $tuition->application;
                $statuses = is_array($app->subject_statuses) 
                    ? $app->subject_statuses 
                    : (is_string($app->subject_statuses) ? (json_decode($app->subject_statuses, true) ?? []) : []);
                
                // Remove old key if name changed
                if ($oldSubject && $oldSubject !== $validated['subjects'] && isset($statuses[trim($oldSubject)])) {
                    unset($statuses[trim($oldSubject)]);
                }
                $statuses[trim($validated['subjects'])] = 'completed';
                $app->update(['subject_statuses' => $statuses]);
            }

            $completedFormatted = \Carbon\Carbon::parse($completedDate)->format('d M Y');
            return redirect()->route('admin.tuition.index')
                ->with('success', "Tuition for '{$tuition->subjects}' marked as Completed (completed on {$completedFormatted}). Upcoming classes and reminders removed, fees calculated up to {$completedFormatted}. Notes remain accessible for revision.");
        }

        // Handle Batch Sync vs Individual 1-on-1 Schedule Sync
        if (!empty($batchId)) {
            $batch = Batch::with(['batchSchedules', 'faculty'])->find($batchId);
            if ($batch) {
                // Adopt batch faculty if not explicitly specified
                if (!$facultyId && $batch->faculty_id) {
                    $facultyId = $batch->faculty_id;
                    $tuition->update(['faculty_id' => $facultyId]);
                }

                $tuition->batches()->sync([
                    $batchId => [
                        'student_detail_id' => $tuition->student_detail_id,
                        'assigned_date'     => now(),
                    ]
                ]);

                // Copy batch schedules to tuition_subject and tuition_subject_schedules
                if (!empty($batch->schedules) && is_array($batch->schedules)) {
                    $bDays = [];
                    $bSlots = [];
                    $cleanBatchScheds = [];
                    foreach ($batch->schedules as $bs) {
                        if (!empty($bs['day']) && !empty($bs['time_slot'])) {
                            $d = ucfirst(strtolower(trim($bs['day'])));
                            $slot = trim($bs['time_slot']);
                            $parts = explode('-', $slot);
                            $bDays[] = $d;
                            $bSlots[] = $slot;
                            $cleanBatchScheds[] = [
                                'day'        => $d,
                                'time_slot'  => $slot,
                                'start_time' => $bs['start_time'] ?? (trim($parts[0] ?? '')),
                                'end_time'   => $bs['end_time'] ?? (trim($parts[1] ?? '')),
                            ];
                        }
                    }

                    $tuition->update([
                        'days'       => array_values(array_unique($bDays)),
                        'time_slots' => array_values(array_unique($bSlots)),
                        'schedules'  => $cleanBatchScheds,
                    ]);

                    $tuition->tuitionSchedules()->delete();
                    foreach ($cleanBatchScheds as $cbs) {
                        $tuition->tuitionSchedules()->create([
                            'faculty_id' => $facultyId,
                            'day'        => $cbs['day'],
                            'start_time' => $cbs['start_time'],
                            'end_time'   => $cbs['end_time'],
                            'time_slot'  => $cbs['time_slot'],
                        ]);
                    }
                }
            }
        } else {
            // Individual 1-on-1 Mode
            $tuition->batches()->detach();

            $schedulesInput = $request->input('schedules');
            $cleanSchedules = [];
            $days = [];
            $timeSlots = [];

            if (!empty($schedulesInput)) {
                $rawList = is_string($schedulesInput) ? json_decode($schedulesInput, true) : $schedulesInput;
                if (is_array($rawList)) {
                    foreach ($rawList as $sItem) {
                        if (is_array($sItem) && !empty($sItem['day']) && !empty($sItem['time_slot'])) {
                            $d = ucfirst(strtolower(trim($sItem['day'])));
                            $slot = trim($sItem['time_slot']);
                            $parts = explode('-', $slot);
                            $start = !empty($sItem['start_time']) ? trim($sItem['start_time']) : (trim($parts[0] ?? ''));
                            $end = !empty($sItem['end_time']) ? trim($sItem['end_time']) : (trim($parts[1] ?? ''));

                            $cleanSchedules[] = [
                                'day'        => $d,
                                'time_slot'  => $slot,
                                'start_time' => $start,
                                'end_time'   => $end,
                            ];
                            $days[] = $d;
                            $timeSlots[] = $slot;
                        }
                    }
                }
            }

            // If faculty is assigned in individual mode, require at least one weekly schedule slot
            if ($facultyId && empty($cleanSchedules)) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors([
                        'faculty_id' => 'Staff is selected. Please select at least one weekly class timing slot.'
                    ]);
            }

            // Validate that schedules do not mutually overlap on the same day
            if (!empty($cleanSchedules)) {
                $mutualConflict = Batch::validateMutualScheduleOverlaps($cleanSchedules);
                if ($mutualConflict) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors([
                            'schedules' => "Cannot update schedule: {$mutualConflict['message']}"
                        ]);
                }
            }

            // Validate that assigned faculty has no overlapping schedule conflicts
            if ($facultyId && !empty($cleanSchedules)) {
                $faculty = Faculty::find($facultyId);
                if ($faculty) {
                    foreach ($cleanSchedules as $cs) {
                        $conflict = $faculty->hasScheduleConflict($cs['day'], $cs['time_slot'], null, $tuition->id);
                        if ($conflict) {
                            $facultyName = $faculty->user->name ?? $faculty->faculty_code;
                            return redirect()->back()
                                ->withInput()
                                ->withErrors([
                                    'faculty_id' => "Faculty {$facultyName} cannot be assigned on {$cs['day']} ({$cs['time_slot']}): Time conflicts/overlaps with existing {$conflict['type']} '{$conflict['title']}' ({$conflict['time_slot']})."
                                ]);
                        }
                    }
                }
            }

            $tuition->update([
                'days'       => array_values(array_unique($days)),
                'time_slots' => array_values(array_unique($timeSlots)),
                'schedules'  => $cleanSchedules,
            ]);

            $tuition->tuitionSchedules()->delete();
            foreach ($cleanSchedules as $cs) {
                $tuition->tuitionSchedules()->create([
                    'faculty_id' => $facultyId,
                    'day'        => $cs['day'],
                    'start_time' => $cs['start_time'],
                    'end_time'   => $cs['end_time'],
                    'time_slot'  => $cs['time_slot'],
                ]);
            }

            // Ensure persistent Google Meet link exists and updates faculty/subject metadata & calendar schedule if individual 1-on-1
            if ($facultyId) {
                $existingMeet = $tuition->googleMeetLink;
                if ($existingMeet && ($existingMeet->faculty_id != $facultyId || $existingMeet->subject != $tuition->subjects)) {
                    $existingMeet->update([
                        'faculty_id' => $facultyId,
                        'subject'    => $tuition->subjects,
                        'curriculum' => $tuition->curriculum,
                        'grade'      => $tuition->grade,
                    ]);
                }
                \App\Services\GoogleMeetService::getOrCreateForTuitionSubject($tuition, 12, null, auth()->id());
            }
        }

        // Keep application's subject_statuses array in sync if application exists
        if ($tuition->application) {
            $app = $tuition->application;
            $statuses = is_array($app->subject_statuses) 
                ? $app->subject_statuses 
                : (is_string($app->subject_statuses) ? (json_decode($app->subject_statuses, true) ?? []) : []);
            
            // Remove old key if name changed
            if ($oldSubject && $oldSubject !== $validated['subjects'] && isset($statuses[trim($oldSubject)])) {
                unset($statuses[trim($oldSubject)]);
            }
            $statuses[trim($validated['subjects'])] = $validated['status'];
            $app->update(['subject_statuses' => $statuses]);
        }

        // When tuition is marked completed, automatically remove Google Calendar event and daily notifications
        if ($validated['status'] === 'completed') {
            GoogleMeetService::cancelForTuitionSubject($tuition);
        }

        $statusLabel = $validated['status'] === 'active' ? 'Active (Current)' : ucfirst($validated['status']);

        return redirect()->route('admin.tuition.index')
            ->with('success', "Tuition for '{$tuition->subjects}' updated successfully. Status set to {$statusLabel}.");
    }

    /**
     * Show the form for editing the specified application.
     */
    public function edit($id)
    {
        $application = Application::findOrFail($id);
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get()->unique('subject_name');

        return view('admin.application.edit', compact('application', 'curriculums', 'grades', 'subjects'));
    }

    /**
     * Update the specified application in storage.
     */
    public function update(Request $request, $id)
    {
        $application = Application::findOrFail($id);

        if ($request->has('phone_number')) {
            $rawPhone = trim($request->input('phone_number'));
            $cleanPhone = (str_starts_with($rawPhone, '+') ? '+' : '') . preg_replace('/[^0-9]/', '', $rawPhone);
            $request->merge(['phone_number' => $cleanPhone]);
        }
        if ($request->has('secondary_phone') && $request->filled('secondary_phone')) {
            $rawSec = trim($request->input('secondary_phone'));
            $cleanSec = (str_starts_with($rawSec, '+') ? '+' : '') . preg_replace('/[^0-9]/', '', $rawSec);
            $request->merge(['secondary_phone' => $cleanSec]);
        }

        $validated = $request->validate(array_merge([
            'student_name'      => 'required|string|max:60',
            'student_type'      => 'required|string|in:New Joinee,Existing Student',
            'enrollment_number' => 'nullable|required_if:student_type,Existing Student|string|max:50',
            'dob'               => 'nullable|date|before_or_equal:today',
            'age'               => 'nullable|numeric|min:1|max:99',
            'gender'            => 'nullable|string|max:20',
            'curriculum'        => 'required|string|max:100',
            'grade'             => ['required', 'string', 'max:50', new GradeBelongsToCurriculum($request->input('curriculum'))],
            'course_type'       => 'nullable|string|max:100',
            'subjects'          => ['required', new SubjectBelongsToGradeAndCurriculum($request->input('curriculum'), $request->input('grade'))],
            'location'          => 'required|string|max:100',
            'country'           => 'nullable|string|max:50',
            'timezone'          => 'nullable|string|max:100',
            'preferred_time'    => 'nullable|string|max:120',
            'parent_name'       => 'required|string|max:60',
            'relationship'      => 'nullable|string|max:50',
            'phone_number'      => 'required|string|max:15|regex:/^[0-9+ ]+$/',
            'email'             => 'required|email|max:60',
            'prior_experience'  => 'nullable|string|max:100',
            'learning_goals'    => 'nullable|string|max:255',
            'secondary_name'    => 'nullable|string|max:60',
            'secondary_phone'   => 'nullable|string|max:15',
            'status'            => 'nullable|string|in:new,joined,cancelled',
        ], Application::subjectHoursValidationRules($request->input('subjects'))), array_merge([
            'student_name.required'        => 'Student name is required.',
            'student_name.max'             => 'Student name cannot exceed 60 characters.',
            'student_type.required'        => 'Please select student status.',
            'enrollment_number.required_if' => 'Please enter Enrollment Number / Student ID for existing student.',
            'enrollment_number.max'         => 'Enrollment number cannot exceed 50 characters.',
            'dob.before_or_equal'          => 'Date of birth cannot be in the future.',
            'age.min'                      => 'Age must be at least 1.',
            'age.max'                      => 'Age cannot exceed 2 digits.',
            'curriculum.required'         => 'Please select a curriculum.',
            'grade.required'              => 'Please select a grade.',
            'subjects.required'           => 'Please select at least one subject.',
            'location.required'            => 'Location is required.',
            'location.max'                 => 'Location cannot exceed 100 characters.',
            'parent_name.required'         => 'Parent/Guardian name is required.',
            'parent_name.max'              => 'Parent/Guardian name cannot exceed 60 characters.',
            'preferred_time.max'           => 'Preferred time cannot exceed 120 characters.',
            'email.required'               => 'Email address is required.',
            'email.email'                  => 'Please enter a valid email address.',
            'email.max'                    => 'Primary email address cannot exceed 60 characters.',
            'phone_number.required'        => 'Phone number is required.',
            'phone_number.max'             => 'Primary phone number cannot exceed 15 digits.',
            'phone_number.regex'           => 'Phone number can contain only numbers and optional leading +.',
            'secondary_name.max'           => 'Emergency contact name cannot exceed 60 characters.',
            'secondary_phone.max'          => 'Emergency phone number cannot exceed 15 digits.',
        ], Application::subjectHoursValidationMessages()));

        $subjectsString = is_array($validated['subjects'])
            ? implode(', ', $validated['subjects'])
            : $validated['subjects'];

        $subjectHours = Application::normalizeSubjectHours($validated['subjects'], $validated['subject_hours'] ?? []);

        $targetStatus = $application->status === 'joined' ? 'joined' : ($validated['status'] ?? $application->status);

        $enrollmentNo = $validated['student_type'] === 'Existing Student' ? ($validated['enrollment_number'] ?? null) : null;
        $studentDetailId = $application->student_detail_id;
        if (!empty($enrollmentNo)) {
            $matchedStudent = StudentDetail::where('enrollment_number', trim($enrollmentNo))
                ->orWhere('enrollment_number', strtoupper(trim($enrollmentNo)))
                ->first();
            if ($matchedStudent) {
                $studentDetailId = $matchedStudent->id;
            }
        } elseif ($validated['student_type'] !== 'Existing Student') {
            $studentDetailId = null;
        }

        $application->update([
            'student_name'      => $validated['student_name'],
            'student_type'      => $validated['student_type'],
            'enrollment_number' => $enrollmentNo,
            'student_detail_id' => $studentDetailId,
            'dob'               => $validated['dob'] ?? null,
            'age'               => $validated['age'] ?? null,
            'gender'            => $validated['gender'] ?? null,
            'curriculum'        => $validated['curriculum'],
            'grade'             => $validated['grade'],
            'course_type'       => $validated['course_type'] ?? null,
            'subjects'          => $subjectsString,
            'subject_hours'     => $subjectHours,
            'location'          => $validated['location'],
            'country'           => $validated['country'] ?? null,
            'timezone'          => $validated['timezone'] ?? null,
            'preferred_time'    => $validated['preferred_time'] ?? null,
            'parent_name'       => $validated['parent_name'],
            'relationship'      => $validated['relationship'] ?? null,
            'phone_number'      => $validated['phone_number'],
            'email'             => $validated['email'],
            'prior_experience'  => $validated['prior_experience'] ?? null,
            'learning_goals'    => $validated['learning_goals'] ?? null,
            'secondary_name'    => $validated['secondary_name'] ?? null,
            'secondary_phone'   => $validated['secondary_phone'] ?? null,
            'status'            => $targetStatus,
        ]);

        if ($targetStatus === 'joined') {
            $this->performTuitionConversion($application);
        }

        return redirect()->route('admin.application.index')
            ->with('success', 'Application (' . ($application->application_code ?? ('RSAPP-' . $application->id)) . ') updated successfully!');
    }

    /**
     * Remove the specified application from storage.
     */
    public function destroy($id)
    {
        $application = Application::findOrFail($id);
        $application->delete();

        return redirect()->route('admin.application.index')
            ->with('success', 'Application deleted successfully!');
    }

    /**
     * Get committed schedules and availability for the student associated with an application (JSON).
     */
    public function getStudentScheduleJson(Request $request, $id)
    {
        $application = Application::with([
            'studentDetail',
            'tuitionSubjects.faculty.user',
            'tuitionSubjects.batches.batchSchedules',
            'tuitionSubjects.batches.faculty.user',
            'tuitionSubjects.tuitionSchedules',
        ])->find($id);

        if (!$application) {
            return response()->json([
                'success' => false,
                'message' => 'Application not found.',
            ], 404);
        }

        // Resolve student detail if linked or matching enrollment / email / phone
        $student = $application->studentDetail;
        if (!$student && !empty($application->enrollment_number)) {
            $student = StudentDetail::where('enrollment_number', $application->enrollment_number)->first();
        }
        if (!$student && !empty($application->email)) {
            $student = StudentDetail::where('email', $application->email)->first();
        }
        if (!$student && !empty($application->phone_number)) {
            $student = StudentDetail::where('phone_number', $application->phone_number)->first();
        }

        $studentTz = \App\Services\TimezoneService::normalizeTimezone(
            $student?->timezone ?? $application->timezone,
            $student?->country ?? $application->country
        );

        $occupied = [];
        $slotsMap = [];
        $seenKeys = [];

        // 1. Gather schedules from student detail (if student detail exists in DB)
        if ($student) {
            $studentSchedules = $student->getAllOccupiedSchedules();
            foreach ($studentSchedules['list'] ?? [] as $item) {
                $k = ($item['day'] ?? '') . '_' . ($item['time_slot'] ?? '');
                if (!isset($seenKeys[$k])) {
                    $seenKeys[$k] = true;
                    $occupied[] = $item;
                    $slotsMap[$k] = $item;
                }
            }
        }

        // 2. Also check any converted tuition subjects tied specifically to this application_id
        $appTuitions = TuitionSubject::with(['faculty.user', 'tuitionSchedules', 'batches.batchSchedules', 'batches.faculty.user'])
            ->where('application_id', $application->id)
            ->where('status', 'active')
            ->get();

        foreach ($appTuitions as $t) {
            $facultyName = $t->faculty?->user?->name ?? ($t->faculty?->faculty_code ?? 'Assigned Tutor');
            $facultyTz = \App\Services\TimezoneService::normalizeTimezone($t->faculty?->timezone, $t->faculty?->country);

            // If in batches
            if ($t->batches->isNotEmpty()) {
                foreach ($t->batches as $b) {
                    $bFacName = $b->faculty?->user?->name ?? ($b->faculty?->faculty_code ?? 'Batch Staff');
                    $bFacTz = \App\Services\TimezoneService::normalizeTimezone($b->faculty?->timezone, $b->faculty?->country);
                    if ($b->batchSchedules->isNotEmpty()) {
                        foreach ($b->batchSchedules as $bs) {
                            $conv = \App\Services\TimezoneService::convertWeeklySlot(
                                $bs->day,
                                $bs->start_time ?? '',
                                $bs->end_time ?? '',
                                $bFacTz,
                                $studentTz
                            );
                            $k = "{$conv['day']}_{$conv['time_slot']}";
                            if (!isset($seenKeys[$k])) {
                                $seenKeys[$k] = true;
                                $item = [
                                    'type'         => 'batch',
                                    'day'          => $conv['day'],
                                    'time_slot'    => $conv['time_slot'],
                                    'start_time'   => $conv['start_time'],
                                    'end_time'     => $conv['end_time'],
                                    'title'        => "Batch: {$b->batch_name}",
                                    'code'         => $b->batch_code,
                                    'batch_name'   => $b->batch_name,
                                    'subject'      => $b->subject ?: $t->subjects,
                                    'curriculum'   => $b->curriculum ?: $t->curriculum,
                                    'grade'        => $b->grade ?: $t->grade,
                                    'faculty_name' => $bFacName,
                                    'batch_id'     => $b->id,
                                ];
                                $occupied[] = $item;
                                $slotsMap[$k] = $item;
                            }
                        }
                    } elseif (is_array($b->schedules)) {
                        foreach ($b->schedules as $bs) {
                            $rawDay = trim($bs['day'] ?? '');
                            $rawStart = trim($bs['start_time'] ?? '');
                            $rawEnd = trim($bs['end_time'] ?? '');
                            $rawSlot = trim($bs['time_slot'] ?? '');
                            if ($rawDay && ($rawStart || $rawSlot)) {
                                $conv = \App\Services\TimezoneService::convertWeeklySlot(
                                    $rawDay,
                                    $rawStart ?: $rawSlot,
                                    $rawEnd ?: '',
                                    $bFacTz,
                                    $studentTz
                                );
                                $k = "{$conv['day']}_{$conv['time_slot']}";
                                if (!isset($seenKeys[$k])) {
                                    $seenKeys[$k] = true;
                                    $item = [
                                        'type'         => 'batch',
                                        'day'          => $conv['day'],
                                        'time_slot'    => $conv['time_slot'],
                                        'start_time'   => $conv['start_time'],
                                        'end_time'     => $conv['end_time'],
                                        'title'        => "Batch: {$b->batch_name}",
                                        'code'         => $b->batch_code,
                                        'batch_name'   => $b->batch_name,
                                        'subject'      => $b->subject ?: $t->subjects,
                                        'curriculum'   => $b->curriculum ?: $t->curriculum,
                                        'grade'        => $b->grade ?: $t->grade,
                                        'faculty_name' => $bFacName,
                                        'batch_id'     => $b->id,
                                    ];
                                    $occupied[] = $item;
                                    $slotsMap[$k] = $item;
                                }
                            }
                        }
                    }
                }
            } else {
                // 1-on-1 Tuition
                if ($t->tuitionSchedules->isNotEmpty()) {
                    foreach ($t->tuitionSchedules as $ts) {
                        $conv = \App\Services\TimezoneService::convertWeeklySlot(
                            $ts->day,
                            $ts->start_time ?? '',
                            $ts->end_time ?? '',
                            $facultyTz,
                            $studentTz
                        );
                        $k = "{$conv['day']}_{$conv['time_slot']}";
                        if (!isset($seenKeys[$k])) {
                            $seenKeys[$k] = true;
                            $item = [
                                'type'               => 'one_to_one',
                                'day'                => $conv['day'],
                                'time_slot'          => $conv['time_slot'],
                                'start_time'         => $conv['start_time'],
                                'end_time'           => $conv['end_time'],
                                'title'              => "1-on-1: {$t->subjects}",
                                'subject'            => $t->subjects,
                                'curriculum'         => $t->curriculum,
                                'grade'              => $t->grade,
                                'faculty_name'       => $facultyName,
                                'tuition_subject_id' => $t->id,
                            ];
                            $occupied[] = $item;
                            $slotsMap[$k] = $item;
                        }
                    }
                } elseif (is_array($t->schedules)) {
                    foreach ($t->schedules as $ts) {
                        $rawDay = trim($ts['day'] ?? '');
                        $rawStart = trim($ts['start_time'] ?? '');
                        $rawEnd = trim($ts['end_time'] ?? '');
                        $rawSlot = trim($ts['time_slot'] ?? '');
                        if ($rawDay && ($rawStart || $rawSlot)) {
                            $conv = \App\Services\TimezoneService::convertWeeklySlot(
                                $rawDay,
                                $rawStart ?: $rawSlot,
                                $rawEnd ?: '',
                                $facultyTz,
                                $studentTz
                            );
                            $k = "{$conv['day']}_{$conv['time_slot']}";
                            if (!isset($seenKeys[$k])) {
                                $seenKeys[$k] = true;
                                $item = [
                                    'type'               => 'one_to_one',
                                    'day'                => $conv['day'],
                                    'time_slot'          => $conv['time_slot'],
                                    'start_time'         => $conv['start_time'],
                                    'end_time'           => $conv['end_time'],
                                    'title'              => "1-on-1: {$t->subjects}",
                                    'subject'            => $t->subjects,
                                    'curriculum'         => $t->curriculum,
                                    'grade'              => $t->grade,
                                    'faculty_name'       => $facultyName,
                                    'tuition_subject_id' => $t->id,
                                ];
                                $occupied[] = $item;
                                $slotsMap[$k] = $item;
                            }
                        }
                    }
                }
            }
        }

        // 3. Compute overlap map
        $overlapMap = [];
        $candidateSlots = array_unique(array_merge(
            Batch::getCommonHours(),
            collect($occupied)->pluck('time_slot')->filter()->toArray()
        ));
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        foreach ($days as $d) {
            $occupiedOnDay = array_values(array_filter($occupied, fn($item) => ucfirst(strtolower(trim($item['day'] ?? ''))) === $d));
            if (empty($occupiedOnDay)) {
                continue;
            }

            foreach ($candidateSlots as $slot) {
                $key = "{$d}_{$slot}";
                if (isset($slotsMap[$key])) {
                    continue;
                }

                foreach ($occupiedOnDay as $occItem) {
                    if (Batch::slotsOverlap($slot, $occItem['time_slot'])) {
                        $overlapMap[$key] = [
                            'conflicting_with' => $occItem,
                            'message'          => "Overlaps with " . ($occItem['title'] ?? 'committed class') . " (" . $occItem['time_slot'] . ")",
                        ];
                        break;
                    }
                }
            }
        }

        // 4. Gather distinct active courses/enrolled subjects summary
        $courses = [];
        $allTuitionRecords = collect();
        if ($student) {
            $allTuitionRecords = $allTuitionRecords->merge($student->tuitionSubjects()->with(['faculty.user', 'batches'])->where('status', 'active')->get());
        }
        $allTuitionRecords = $allTuitionRecords->merge($appTuitions)->unique('id');

        foreach ($allTuitionRecords as $tr) {
            $firstBatch = $tr->batches->first();
            $courses[] = [
                'subject'        => $tr->subjects,
                'curriculum'     => $tr->curriculum,
                'grade'          => $tr->grade,
                'type'           => $firstBatch ? 'Batch' : '1-on-1 Individual',
                'batch_name'     => $firstBatch ? "{$firstBatch->batch_name} ({$firstBatch->batch_code})" : null,
                'faculty_name'   => $tr->faculty?->user?->name ?? ($tr->faculty?->faculty_code ?? 'Tutor'),
                'schedule_text'  => $tr->formatted_schedule,
                'hourly_fee'     => $tr->hourly_fee,
                'status'         => $tr->status,
            ];
        }

        $batchHours = count(array_filter($occupied, fn($x) => ($x['type'] ?? '') === 'batch'));
        $oneToOneHours = count(array_filter($occupied, fn($x) => ($x['type'] ?? '') === 'one_to_one'));

        return response()->json([
            'success'        => true,
            'student'        => [
                'name'              => $student?->student_name ?? $application->student_name,
                'application_code'  => $application->application_code ?? ('RSAPP-' . str_pad($application->id, 7, '0', STR_PAD_LEFT)),
                'enrollment_number' => $student?->enrollment_number ?? $application->enrollment_number,
                'curriculum'        => $application->curriculum,
                'grade'             => $application->grade,
                'country'           => $student?->country ?? $application->country,
                'timezone'          => $studentTz,
                'preferred_time'    => $application->preferred_time,
                'total_hours'       => count($occupied),
                'batch_hours'       => $batchHours,
                'one_to_one_hours'  => $oneToOneHours,
            ],
            'committed_list' => $occupied,
            'committed_map'  => (object) $slotsMap,
            'overlap_map'    => (object) $overlapMap,
            'courses'        => $courses,
        ]);
    }

    /**
     * Get committed schedules and availability for the student associated with a tuition record (JSON),
     * excluding the current tuition being edited so it doesn't conflict with its own existing schedule.
     */
    public function getTuitionStudentScheduleJson(Request $request, $id)
    {
        $tuition = TuitionSubject::with([
            'studentDetail',
            'application',
            'tuitionSchedules',
            'batches',
        ])->findOrFail($id);

        $student = $tuition->studentDetail;
        $application = $tuition->application;

        if (!$student && $application && !empty($application->enrollment_number)) {
            $student = StudentDetail::where('enrollment_number', $application->enrollment_number)->first();
        }

        $studentTz = \App\Services\TimezoneService::normalizeTimezone(
            $student?->timezone ?? ($application?->timezone ?? 'IST'),
            $student?->country ?? ($application?->country ?? 'India')
        );

        $occupied = [];
        $slotsMap = [];
        $seenKeys = [];

        // 1. Gather schedules from student detail (all active batches & 1-on-1 tuitions & extra hours)
        if ($student) {
            $studentSchedules = $student->getAllOccupiedSchedules();
            $occupied = $studentSchedules['list'] ?? [];
            $slotsMap = $studentSchedules['map'] ?? [];
        }

        // 2. Also check application_id active tuitions if student detail was missing
        if ($application && !$student) {
            $appTuitions = TuitionSubject::with(['faculty.user', 'tuitionSchedules', 'batches.batchSchedules', 'batches.faculty.user'])
                ->where('application_id', $application->id)
                ->where('id', '!=', $tuition->id)
                ->where('status', 'active')
                ->get();

            foreach ($appTuitions as $at) {
                $facultyName = $at->faculty?->user?->name ?? ($at->faculty?->faculty_code ?? 'Assigned Tutor');
                $facultyTz = \App\Services\TimezoneService::normalizeTimezone($at->faculty?->timezone, $at->faculty?->country);

                if ($at->batches->isNotEmpty()) {
                    foreach ($at->batches as $b) {
                        $bFacName = $b->faculty?->user?->name ?? ($b->faculty?->faculty_code ?? 'Batch Staff');
                        $bFacTz = \App\Services\TimezoneService::normalizeTimezone($b->faculty?->timezone, $b->faculty?->country);
                        if ($b->batchSchedules->isNotEmpty()) {
                            foreach ($b->batchSchedules as $bs) {
                                $conv = \App\Services\TimezoneService::convertWeeklySlot($bs->day, $bs->start_time ?? '', $bs->end_time ?? '', $bFacTz, $studentTz);
                                $k = "{$conv['day']}_{$conv['time_slot']}";
                                if (!isset($seenKeys[$k])) {
                                    $seenKeys[$k] = true;
                                    $item = [
                                        'type' => 'batch', 'day' => $conv['day'], 'time_slot' => $conv['time_slot'],
                                        'start_time' => $conv['start_time'], 'end_time' => $conv['end_time'],
                                        'title' => "Batch: {$b->batch_name}", 'code' => $b->batch_code, 'batch_name' => $b->batch_name,
                                        'subject' => $b->subject ?: $at->subjects, 'curriculum' => $b->curriculum ?: $at->curriculum,
                                        'grade' => $b->grade ?: $at->grade, 'faculty_name' => $bFacName, 'batch_id' => $b->id,
                                    ];
                                    $occupied[] = $item;
                                    $slotsMap[$k] = $item;
                                }
                            }
                        }
                    }
                } else {
                    foreach ($at->tuitionSchedules as $ts) {
                        $conv = \App\Services\TimezoneService::convertWeeklySlot($ts->day, $ts->start_time ?? '', $ts->end_time ?? '', $facultyTz, $studentTz);
                        $k = "{$conv['day']}_{$conv['time_slot']}";
                        if (!isset($seenKeys[$k])) {
                            $seenKeys[$k] = true;
                            $item = [
                                'type' => 'one_to_one', 'day' => $conv['day'], 'time_slot' => $conv['time_slot'],
                                'start_time' => $conv['start_time'], 'end_time' => $conv['end_time'],
                                'title' => "1-on-1: {$at->subjects}", 'subject' => $at->subjects,
                                'curriculum' => $at->curriculum, 'grade' => $at->grade,
                                'faculty_name' => $facultyName, 'tuition_subject_id' => $at->id,
                            ];
                            $occupied[] = $item;
                            $slotsMap[$k] = $item;
                        }
                    }
                }
            }
        }

        // 3. Compute overlap map
        $overlapMap = [];
        $candidateSlots = array_unique(array_merge(
            Batch::getCommonHours(),
            collect($occupied)->pluck('time_slot')->filter()->toArray()
        ));
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        foreach ($days as $d) {
            $occupiedOnDay = array_values(array_filter($occupied, fn($item) => ucfirst(strtolower(trim($item['day'] ?? ''))) === $d));
            if (empty($occupiedOnDay)) {
                continue;
            }

            foreach ($candidateSlots as $slot) {
                $key = "{$d}_{$slot}";
                if (isset($slotsMap[$key])) {
                    continue;
                }

                foreach ($occupiedOnDay as $occItem) {
                    if (Batch::slotsOverlap($slot, $occItem['time_slot'])) {
                        $overlapMap[$key] = [
                            'conflicting_with' => $occItem,
                            'message'          => "Overlaps with " . ($occItem['title'] ?? 'committed class') . " (" . $occItem['time_slot'] . ")",
                        ];
                        break;
                    }
                }
            }
        }

        // 4. Gather summary of active courses
        $courses = [];
        $allTuitionRecords = collect();
        if ($student) {
            $allTuitionRecords = $allTuitionRecords->merge($student->tuitionSubjects()->with(['faculty.user', 'batches'])->where('status', 'active')->where('id', '!=', $tuition->id)->get());
        }
        if ($application) {
            $allTuitionRecords = $allTuitionRecords->merge(
                TuitionSubject::with(['faculty.user', 'batches'])->where('application_id', $application->id)->where('status', 'active')->where('id', '!=', $tuition->id)->get()
            )->unique('id');
        }

        foreach ($allTuitionRecords as $tr) {
            $firstBatch = $tr->batches->first();
            $courses[] = [
                'subject'        => $tr->subjects,
                'curriculum'     => $tr->curriculum,
                'grade'          => $tr->grade,
                'type'           => $firstBatch ? 'Batch' : '1-on-1 Individual',
                'batch_name'     => $firstBatch ? "{$firstBatch->batch_name} ({$firstBatch->batch_code})" : null,
                'faculty_name'   => $tr->faculty?->user?->name ?? ($tr->faculty?->faculty_code ?? 'Tutor'),
                'schedule_text'  => $tr->formatted_schedule,
                'hourly_fee'     => $tr->hourly_fee,
                'status'         => $tr->status,
            ];
        }

        $batchHours = count(array_filter($occupied, fn($x) => ($x['type'] ?? '') === 'batch'));
        $oneToOneHours = count(array_filter($occupied, fn($x) => ($x['type'] ?? '') === 'one_to_one'));

        $studentName = $student?->student_name ?? ($application?->student_name ?? 'Student');
        $studentCode = $application?->application_code ?? ('RSAPP-' . str_pad($tuition->id, 7, '0', STR_PAD_LEFT));
        $enrollmentNo = $student?->enrollment_number ?? ($application?->enrollment_number ?? null);
        $prefTime = $student?->preferred_time ?? ($application?->preferred_time ?? null);

        return response()->json([
            'success'        => true,
            'student'        => [
                'name'              => $studentName,
                'application_code'  => $studentCode,
                'enrollment_number' => $enrollmentNo,
                'curriculum'        => $student?->curriculum ?? ($application?->curriculum ?? $tuition->curriculum),
                'grade'             => $student?->grade ?? ($application?->grade ?? $tuition->grade),
                'country'           => $student?->country ?? ($application?->country ?? 'India'),
                'timezone'          => $studentTz,
                'preferred_time'    => $prefTime,
                'total_hours'       => count($occupied),
                'batch_hours'       => $batchHours,
                'one_to_one_hours'  => $oneToOneHours,
            ],
            'committed_list' => $occupied,
            'committed_map'  => (object) $slotsMap,
            'overlap_map'    => (object) $overlapMap,
            'courses'        => $courses,
        ]);
    }
}

