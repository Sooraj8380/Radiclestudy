<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Curriculum;
use App\Models\DailyClassSession;
use App\Models\DailyClassSessionStudent;
use App\Models\ExtraHourAssignment;
use App\Models\FacultyNote;
use App\Models\Grade;
use App\Models\Note;
use App\Models\StudentAuth;
use App\Models\StudentDetail;
use App\Models\Subject;
use App\Models\TuitionPayment;
use App\Models\TuitionSubject;
use App\Models\TuitionInvoice;
use App\Services\Msg91WhatsAppService;
use App\Services\StudentMonthlySummaryService;
use App\Services\TuitionBillingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StudentPortalController extends Controller
{
    /**
     * Retrieve the currently authenticated student's detail record
     * with associated relations.
     */
    protected function getStudentDetail()
    {
        $user = Auth::user();

        if (!$user) {
            return null;
        }

        // 1. Find via studentAuth link to user_id
        $studentDetail = StudentDetail::whereHas('studentAuth', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with([
            'studentAuth',
            'tuitionSubjects.googleMeetLink',
            'tuitionSubjects.faculty.user',
            'tuitionSubjects.batches.googleMeetLink',
            'tuitionSubjects.batches.faculty.user',
            'tuitionPayments' => function ($q) {
                $q->latest('paid_date');
            },
            'applications' => function ($q) {
                $q->latest();
            }
        ])->first();

        // 2. Fallback: match by email
        if (!$studentDetail && !empty($user->email)) {
            $studentDetail = StudentDetail::where('email', $user->email)
                ->with([
                    'studentAuth',
                    'tuitionSubjects.googleMeetLink',
                    'tuitionSubjects.faculty.user',
                    'tuitionSubjects.batches.googleMeetLink',
                    'tuitionSubjects.batches.faculty.user',
                    'tuitionPayments' => function ($q) {
                        $q->latest('paid_date');
                    },
                    'applications' => function ($q) {
                        $q->latest();
                    }
                ])->first();
        }

        // 3. Fallback: match strictly by unique enrollment_number (never by non-unique student_name)
        if (!$studentDetail) {
            $studentDetail = StudentDetail::where('enrollment_number', $user->name)
                ->with([
                    'studentAuth',
                    'tuitionSubjects.googleMeetLink',
                    'tuitionSubjects.faculty.user',
                    'tuitionSubjects.batches.googleMeetLink',
                    'tuitionSubjects.batches.faculty.user',
                    'tuitionPayments' => function ($q) {
                        $q->latest('paid_date');
                    },
                    'applications' => function ($q) {
                        $q->latest();
                    }
                ])->first();
        }

        // 4. Link existing unattached studentAuth record if matched by verified email/enrollment
        if ($studentDetail && $studentDetail->studentAuth && !$studentDetail->studentAuth->user_id && $user->id) {
            $studentDetail->studentAuth->update(['user_id' => $user->id]);
        }

        return $studentDetail;
    }

    /**
     * Display Student Dashboard.
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $studentDetail = $this->getStudentDetail();

        $tuitionSubjects = $studentDetail ? $studentDetail->tuitionSubjects : collect();
        $tuitionPayments = $studentDetail ? $studentDetail->tuitionPayments : collect();

        $billingData = $studentDetail
            ? app(TuitionBillingService::class)->calculateStudentBilling($studentDetail, date('F Y'))
            : ['total_payable' => 0.00, 'remaining_due' => 0.00];

        $activeTuitions = $tuitionSubjects->where('status', 'active');
        $fallbackPendingFees = $tuitionPayments->whereIn('payment_status', ['pending', 'overdue'])->sum('amount');

        $stats = [
            'total_subjects'    => $tuitionSubjects->count(),
            'active_subjects'   => $activeTuitions->count(),
            'completed_subjects'=> $tuitionSubjects->where('status', 'completed')->count(),
            'total_tuitions'    => $tuitionSubjects->count(),
            'active_tuitions'   => $activeTuitions->count(),
            'completed_tuitions'=> $tuitionSubjects->where('status', 'completed')->count(),
            'total_paid_fees'   => $tuitionPayments->where('payment_status', 'paid')->sum('amount'),
            'pending_fees'      => $billingData['remaining_due'] > 0 ? $billingData['remaining_due'] : $fallbackPendingFees,
            'monthly_commitment'=> $billingData['total_payable'] > 0 ? $billingData['total_payable'] : $activeTuitions->sum('monthly_fee'),
        ];

        // Recent active tuitions
        $recentTuitions = $tuitionSubjects->where('status', 'active')->take(4);
        if ($recentTuitions->isEmpty()) {
            $recentTuitions = $tuitionSubjects->take(4);
        }

        // Recent payments
        $recentPayments = $tuitionPayments->take(5);

        // Assigned Google Meet Classrooms
        $assignedMeetLinks = $studentDetail ? $studentDetail->getAllAssignedMeetLinks() : collect();

        // Attendance metrics (all-time summary for portal hub badge)
        $attSummary = ['total' => 0, 'present' => 0, 'absent' => 0, 'percentage' => 0];
        if ($studentDetail) {
            $attRecords = DailyClassSessionStudent::where('student_detail_id', $studentDetail->id)
                ->whereNotNull('attendance_status')
                ->get();
            $attTotal = $attRecords->count();
            $attPresent = $attRecords->whereIn('attendance_status', ['present', 'late'])->count();
            $attAbsent = $attRecords->where('attendance_status', 'absent')->count();
            $attSummary = [
                'total'      => $attTotal,
                'present'    => $attPresent,
                'absent'     => $attAbsent,
                'percentage' => $attTotal > 0 ? round(($attPresent / $attTotal) * 100, 1) : 0,
            ];
        }

        // Monthly Hours, Attendance & Upcoming Classes Summary
        $requestedMonth = $request->query('month', Carbon::now()->format('Y-m'));
        $monthlySummary = app(StudentMonthlySummaryService::class)->getSummary($studentDetail, $requestedMonth);
        $selectedMonth = $monthlySummary['month_value'];

        $monthOptions = [];
        for ($i = -5; $i <= 1; $i++) {
            $m = Carbon::now()->startOfMonth()->addMonths($i);
            $monthOptions[$m->format('Y-m')] = $m->format('F Y');
        }
        if (!isset($monthOptions[$selectedMonth])) {
            $monthOptions[$selectedMonth] = $monthlySummary['month_label'];
            ksort($monthOptions);
        }

        return view('students.dashboard', compact(
            'user',
            'studentDetail',
            'stats',
            'recentTuitions',
            'recentPayments',
            'assignedMeetLinks',
            'attSummary',
            'monthlySummary',
            'selectedMonth',
            'monthOptions'
        ));
    }

    /**
     * Display Logged-in Student Profile.
     */
    public function profile()
    {
        $user = Auth::user();
        $studentDetail = $this->getStudentDetail();

        $tuitionSubjects = $studentDetail ? $studentDetail->tuitionSubjects : collect();
        $tuitionPayments = $studentDetail ? $studentDetail->tuitionPayments : collect();
        $assignedMeetLinks = $studentDetail ? $studentDetail->getAllAssignedMeetLinks() : collect();

        $stats = [
            'active_tuitions'   => $tuitionSubjects->where('status', 'active')->count(),
            'completed_tuitions'=> $tuitionSubjects->where('status', 'completed')->count(),
            'total_paid'        => $tuitionPayments->where('payment_status', 'paid')->sum('amount'),
            'total_meetings'    => $assignedMeetLinks->count(),
        ];

        return view('students.profile', compact('user', 'studentDetail', 'stats', 'assignedMeetLinks'));
    }

    /**
     * Update Student Profile (Personal contact details).
     */
    public function updateProfile(Request $request)
    {
        $studentDetail = $this->getStudentDetail();

        if (!$studentDetail) {
            return back()->with('error', 'Student profile record not found.');
        }

        $validated = $request->validate([
            'phone_number' => ['nullable', 'string', 'max:30'],
            'location'     => ['nullable', 'string', 'max:255'],
            'country'      => ['nullable', 'string', 'max:100'],
            'timezone'     => ['nullable', 'string', 'max:100'],
        ]);

        $studentDetail->update($validated);

        return back()->with('success', 'Profile details updated successfully.');
    }

    /**
     * Display Enrolled Subjects with Active, Completed, All tabs.
     */
    public function subjects(Request $request)
    {
        $user = Auth::user();
        $studentDetail = $this->getStudentDetail();

        $allSubjects = $studentDetail ? $studentDetail->tuitionSubjects : collect();

        $statusCounts = [
            'all'       => $allSubjects->count(),
            'active'    => $allSubjects->where('status', 'active')->count(),
            'completed' => $allSubjects->where('status', 'completed')->count(),
        ];

        $currentStatus = $request->query('status', 'all');

        $subjects = $allSubjects;
        if ($currentStatus === 'active') {
            $subjects = $allSubjects->where('status', 'active');
        } elseif ($currentStatus === 'completed') {
            $subjects = $allSubjects->where('status', 'completed');
        }

        return view('students.subjects', compact('user', 'studentDetail', 'subjects', 'allSubjects', 'statusCounts', 'currentStatus'));
    }

    /**
     * Display Tuition Courses with Classrooms, Batches, 1-on-1 Mentorships tabs and search.
     */
    public function tuitions(Request $request)
    {
        $user = Auth::user();
        $studentDetail = $this->getStudentDetail();

        $allTuitions = $studentDetail ? $studentDetail->tuitionSubjects : collect();

        $counts = [
            'total'      => $allTuitions->count(),
            'batch'      => $allTuitions->filter(fn($t) => !$t->is_individual)->count(),
            'one_to_one' => $allTuitions->filter(fn($t) => $t->is_individual)->count(),
            'real'       => $allTuitions->filter(fn($t) => $t->effective_meet_link && $t->effective_meet_link->isReal())->count(),
            'pending'    => $allTuitions->filter(fn($t) => !$t->effective_meet_link || !$t->effective_meet_link->isReal())->count(),
            'active'     => $allTuitions->where('status', 'active')->count(),
            'completed'  => $allTuitions->where('status', 'completed')->count(),
        ];

        $statusCounts = [
            'all'       => $counts['total'],
            'active'    => $counts['active'],
            'completed' => $counts['completed'],
        ];

        $type = $request->query('type', 'all');
        $currentStatus = $request->query('status', 'all');
        $search = trim($request->query('search', ''));

        $tuitions = $allTuitions;

        // Type filter: 'all', 'batch', 'one_to_one'
        if ($type === 'batch') {
            $tuitions = $tuitions->filter(fn($t) => !$t->is_individual);
        } elseif ($type === 'one_to_one') {
            $tuitions = $tuitions->filter(fn($t) => $t->is_individual);
        }

        // Status filter fallback (if provided)
        if ($currentStatus === 'active') {
            $tuitions = $tuitions->where('status', 'active');
        } elseif ($currentStatus === 'completed') {
            $tuitions = $tuitions->where('status', 'completed');
        }

        // Search filter
        if ($search !== '') {
            $searchLower = strtolower($search);
            $tuitions = $tuitions->filter(function ($t) use ($searchLower) {
                $batch = $t->assigned_batch;
                $faculty = $t->faculty ?? ($batch ? $batch->faculty : null);
                $facultyName = $faculty?->user?->name ?? '';

                return str_contains(strtolower($t->subjects ?? ''), $searchLower)
                    || str_contains(strtolower($t->curriculum ?? ''), $searchLower)
                    || str_contains(strtolower($t->grade ?? ''), $searchLower)
                    || str_contains(strtolower($facultyName), $searchLower)
                    || ($batch && (str_contains(strtolower($batch->batch_name ?? ''), $searchLower) || str_contains(strtolower($batch->batch_code ?? ''), $searchLower)));
            });
        }

        return view('students.tuitions', compact('user', 'studentDetail', 'tuitions', 'allTuitions', 'statusCounts', 'counts', 'type', 'currentStatus', 'search'));
    }

    /**
     * Display Fees History & Details with Hourly Calculation and Paid, Pending, All tabs.
     */
    public function fees(Request $request)
    {
        $user = Auth::user();
        $studentDetail = $this->getStudentDetail();

        if ($studentDetail) {
            $studentDetail->loadMissing([
                'tuitionSubjects' => function ($q) {
                    $q->with([
                        'faculty.user',
                        'batches.faculty.user',
                        'batches.batchSchedules',
                        'tuitionSchedules',
                        'tuitionPayments' => function ($pq) {
                            $pq->latest('paid_date');
                        },
                    ]);
                },
                'tuitionPayments' => function ($q) {
                    $q->with(['tuitionSubject', 'batch'])->latest('paid_date');
                },
            ]);
        }

        $allPayments = $studentDetail ? $studentDetail->tuitionPayments : collect();
        $activeTuitions = $studentDetail ? $studentDetail->tuitionSubjects->where('status', 'active') : collect();

        $selectedMonth = $request->input('month', date('F Y'));

        $billingService = app(TuitionBillingService::class);
        $billingData = $studentDetail ? $billingService->calculateStudentBilling($studentDetail, $selectedMonth) : [
            'student_id'         => null,
            'student_name'       => '',
            'enrollment_no'      => '',
            'phone'              => '',
            'billing_month'      => $selectedMonth,
            'month_start'        => date('Y-m-01'),
            'month_end'          => date('Y-m-t'),
            'due_date'           => date('Y-m-t'),
            'due_date_formatted' => date('t M Y'),
            'courses'            => [],
            'total_classes'      => 0,
            'total_hours'        => 0.00,
            'total_payable'      => 0.00,
            'total_paid'         => 0.00,
            'remaining_due'      => 0.00,
            'payment_status'     => 'no_courses',
        ];

        // Existing invoice for this student and month
        $invoice = $studentDetail ? TuitionInvoice::with('items')
            ->where('student_detail_id', $studentDetail->id)
            ->where('billing_month', $selectedMonth)
            ->first() : null;

        // Check if invoice is paid or total monthly tuition has been cleared
        $isFullMonthPaid = ($invoice && $invoice->status === 'paid')
            || ($billingData['remaining_due'] <= 0 && $billingData['total_paid'] >= $billingData['total_payable'] && $billingData['total_payable'] > 0);

        // Prepare courses with prorated fee calculations strictly from joined date onwards
        $allCourses = $studentDetail ? $studentDetail->tuitionSubjects->map(function ($subj) use ($selectedMonth, $billingData, $invoice, $isFullMonthPaid) {
            $isIndiv = $subj->is_individual;
            $batch = $subj->assigned_batch;

            // Find subject's prorated calculation from billingData
            $calc = collect($billingData['courses'])->firstWhere('subject_id', $subj->id);

            $billedHours   = $calc['billed_hours'] ?? 0.00;
            $billedClasses = $calc['billed_classes'] ?? 0;
            $monthlyFee    = $calc['amount'] ?? 0.00;
            $hourlyRate    = $calc['hourly_rate'] ?? floatval($subj->hourly_fee ?? 0);

            // Payments recorded for this subject specifically in the selected month
            $monthPayments = $subj->tuitionPayments->filter(fn($p) => $p->payment_month === $selectedMonth);
            $paidForMonth = (float) $monthPayments->where('payment_status', 'paid')->sum('amount');
            $pendingForMonth = (float) $monthPayments->where('payment_status', 'pending')->sum('amount');

            // If the consolidated invoice or whole monthly tuition is paid, mark course as paid
            if ($isFullMonthPaid) {
                $invoiceItem = ($invoice && $invoice->relationLoaded('items'))
                    ? $invoice->items->firstWhere('tuition_subject_id', $subj->id)
                    : null;
                $itemAmount = $invoiceItem ? (float) $invoiceItem->subtotal : $monthlyFee;
                $paidForMonth = max($paidForMonth, $itemAmount);
                $statusForMonth = 'paid';
            } else {
                $statusForMonth = 'unpaid';
                if ($monthlyFee <= 0) {
                    $statusForMonth = 'paid';
                } elseif ($paidForMonth >= $monthlyFee) {
                    $statusForMonth = 'paid';
                } elseif ($paidForMonth > 0 && $paidForMonth < $monthlyFee) {
                    $statusForMonth = 'partial';
                } elseif ($pendingForMonth > 0) {
                    $statusForMonth = 'pending';
                } else {
                    $statusForMonth = 'unpaid';
                }
            }

            // All historical payments for this subject
            $allHistory = $subj->tuitionPayments;

            $subj->calculated_weekly_hours  = $calc ? count($calc['class_sessions'] ?? []) : 0;
            $subj->calculated_monthly_hours = $billedHours;
            $subj->calculated_monthly_fee   = $monthlyFee;
            $subj->billed_classes_count     = $billedClasses;
            $subj->joined_date_formatted    = $subj->joined_date ? $subj->joined_date->format('d M Y') : 'N/A';
            $subj->effective_start          = $calc['effective_start'] ?? null;
            $subj->effective_end            = $calc['effective_end'] ?? null;
            $subj->class_sessions           = $calc['class_sessions'] ?? [];
            $subj->paid_for_month           = $paidForMonth;
            $subj->balance_for_month        = max(0, $monthlyFee - $paidForMonth);
            $subj->status_for_month         = $statusForMonth;
            $subj->history_payments         = $allHistory;
            $subj->assigned_batch_model     = $batch;

            return $subj;
        }) : collect();

        $activeCourses = $allCourses->where('status', 'active')->values();

        // Month switcher options
        $monthOptions = [];
        for ($i = -8; $i <= 4; $i++) {
            $m = Carbon::now()->addMonths($i)->format('F Y');
            $monthOptions[$m] = $m;
        }

        $stats = [
            'total_paid'         => $allPayments->where('payment_status', 'paid')->sum('amount'),
            'total_pending'      => $billingData['remaining_due'] > 0 ? $billingData['remaining_due'] : $allPayments->whereIn('payment_status', ['pending', 'overdue'])->sum('amount'),
            'monthly_commitment' => $billingData['total_payable'] > 0 ? $billingData['total_payable'] : $activeTuitions->sum('monthly_fee'),
            'total_records'      => $allPayments->count(),
        ];

        $statusCounts = [
            'all'     => $allPayments->count(),
            'paid'    => $allPayments->where('payment_status', 'paid')->count(),
            'pending' => $allPayments->whereIn('payment_status', ['pending', 'overdue'])->count(),
        ];

        $currentStatus = $request->query('status', 'all');

        $payments = $allPayments;
        if ($currentStatus === 'paid') {
            $payments = $allPayments->where('payment_status', 'paid');
        } elseif ($currentStatus === 'pending') {
            $payments = $allPayments->whereIn('payment_status', ['pending', 'overdue']);
        }

        return view('students.fees', compact(
            'user',
            'studentDetail',
            'payments',
            'allPayments',
            'activeTuitions',
            'allCourses',
            'activeCourses',
            'stats',
            'statusCounts',
            'currentStatus',
            'selectedMonth',
            'monthOptions',
            'billingData',
            'invoice'
        ));
    }

    /**
     * Display Student Time Sheet & Weekly Class Schedule Calendar.
     */
    public function schedule(Request $request)
    {
        $user = Auth::user();
        $studentDetail = $this->getStudentDetail();

        if (!$studentDetail) {
            return redirect()->route('student.dashboard')->with('error', 'Student profile record not found.');
        }

        $studentDetail->loadMissing('tuitionSubjects.batches');
        $schedulesData = $studentDetail->getAllOccupiedSchedules();

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $timeSlots = Batch::getTimeSlots();

        $commonHours = Batch::getCommonHours();

        // Also merge any extra hours found in the scheduled items
        $scheduledSlots = collect($schedulesData['list'] ?? [])->pluck('time_slot')->unique()->toArray();
        foreach ($scheduledSlots as $sSlot) {
            if (!empty($sSlot) && !in_array($sSlot, $commonHours)) {
                $commonHours[] = $sSlot;
            }
        }
        usort($commonHours, function($a, $b) {
            $pA = Batch::parseSlotTimes($a);
            $pB = Batch::parseSlotTimes($b);
            return ($pA['start_minutes'] ?? 0) <=> ($pB['start_minutes'] ?? 0);
        });

        // Enrolled active/ongoing batches list (strictly ongoing and active only, no completed ones)
        $directBatchIds = DB::table('batch_students')
            ->where('student_detail_id', $studentDetail->id)
            ->pluck('batch_id');
        $tuitionSubjectIds = $studentDetail->tuitionSubjects()->where('status', 'active')->pluck('id');
        $indirectBatchIds = DB::table('batch_students')
            ->whereIn('tuition_subject_id', $tuitionSubjectIds)
            ->pluck('batch_id');
        $allBatchIds = $directBatchIds->merge($indirectBatchIds)->unique()->filter();

        $batchesList = Batch::with(['batchSchedules', 'faculty.user', 'googleMeetLink'])
            ->whereIn('id', $allBatchIds)
            ->whereIn('status', ['open', 'Open', 'active'])
            ->orderBy('id', 'desc')
            ->paginate(15, ['*'], 'batches_page')
            ->withQueryString();

        $allOngoingBatches = Batch::with(['batchSchedules', 'faculty.user', 'googleMeetLink'])
            ->whereIn('id', $allBatchIds)
            ->whereIn('status', ['open', 'Open', 'active'])
            ->orderBy('id', 'desc')
            ->get();

        // 1-on-1 Tuition subjects (strictly ongoing and active only, no completed ones)
        $individualTuitions = TuitionSubject::with(['faculty.user', 'tuitionSchedules', 'googleMeetLink'])
            ->where('student_detail_id', $studentDetail->id)
            ->where('status', 'active')
            ->whereDoesntHave('batches')
            ->orderBy('id', 'desc')
            ->paginate(15, ['*'], 'tuitions_page')
            ->withQueryString();

        $allOngoingTuitions = TuitionSubject::with(['faculty.user', 'tuitionSchedules', 'googleMeetLink'])
            ->where('student_detail_id', $studentDetail->id)
            ->where('status', 'active')
            ->whereDoesntHave('batches')
            ->orderBy('id', 'desc')
            ->get();

        $totalOngoingClasses = $batchesList->total() + $individualTuitions->total();
        $totalClassHours = count($schedulesData['list']);
        $batchClassHours = collect($schedulesData['list'])->where('type', 'batch')->count();
        $oneToOneClassHours = collect($schedulesData['list'])->where('type', 'one_to_one')->count();
        $activeCoursesCount = $studentDetail->tuitionSubjects->where('status', 'active')->count();

        $extraHourAssignments = ExtraHourAssignment::with(['faculty.user', 'tuitionSubject.batches'])
            ->where('student_detail_id', $studentDetail->id)
            ->where('status', 'active')
            ->orderBy('id', 'desc')
            ->get();

        return view('students.schedule', compact(
            'user',
            'studentDetail',
            'schedulesData',
            'days',
            'commonHours',
            'timeSlots',
            'batchesList',
            'allOngoingBatches',
            'individualTuitions',
            'allOngoingTuitions',
            'totalOngoingClasses',
            'totalClassHours',
            'batchClassHours',
            'oneToOneClassHours',
            'activeCoursesCount',
            'extraHourAssignments'
        ));
    }

    /**
     * Display Study Notes & Materials scoped to the student's enrolled subjects.
     * Optionally filter to a single TuitionSubject via ?tuition_id=X.
     */
    public function notes(Request $request)
    {
        $user = Auth::user();
        $studentDetail = $this->getStudentDetail();

        if (!$studentDetail) {
            return redirect()->route('student.dashboard')->with('error', 'Student profile not found.');
        }

        $allTuitions = $studentDetail->tuitionSubjects()
            ->where('status', '!=', 'dropped')
            ->with(['batches.faculty.user', 'faculty.user'])
            ->get();

        // 1. Separate into One to One vs Batch tuition subjects
        $oneToOneTuitions = $allTuitions->filter(fn($t) => $t->is_individual)->values();
        $batchTuitions    = $allTuitions->filter(fn($t) => !$t->is_individual)->values();

        // Helper closure to build a query for Note/StudyMaterial scoped to a collection of tuitions
        $buildNotesQuery = function ($tuitions) {
            if ($tuitions->isEmpty()) {
                return Note::whereRaw('1 = 0');
            }

            $curriculumNames = $tuitions->pluck('curriculum')->map(fn($c) => trim($c))->filter()->unique()->values()->toArray();
            $gradeNames     = $tuitions->pluck('grade')->map(fn($g) => trim($g))->filter()->unique()->values()->toArray();
            $subjectNames   = $tuitions->pluck('subjects')->map(fn($s) => trim($s))->filter()->unique()->values()->toArray();

            $curriculumIds = Curriculum::whereIn('name', $curriculumNames)->pluck('id')->toArray();
            $gradeIds      = Grade::whereIn('name', $gradeNames)->pluck('id')->toArray();
            $subjectIds    = Subject::whereIn('subject_name', $subjectNames)->pluck('id')->toArray();

            if (empty($curriculumIds) || empty($gradeIds) || empty($subjectIds)) {
                return Note::whereRaw('1 = 0');
            }

            return Note::active()
                ->whereIn('curriculum_id', $curriculumIds)
                ->whereIn('grade_id', $gradeIds)
                ->whereIn('subject_id', $subjectIds);
        };

        // Audience counts for One to One and Batch tabs
        $oneToOneNotesCount = $buildNotesQuery($oneToOneTuitions)->count();
        $batchNotesCount    = $buildNotesQuery($batchTuitions)->count();

        $targetCounts = [
            'tuition' => $oneToOneNotesCount,
            'batch'   => $batchNotesCount,
        ];

        // Active Target Tab (One to One vs Batch)
        $targetType = $request->query('target_type');
        if (!in_array($targetType, ['batch', 'tuition'])) {
            $targetType = ($oneToOneNotesCount > 0 || $oneToOneTuitions->isNotEmpty()) ? 'tuition' : 'batch';
        }

        // Active tuitions for the chosen audience mode
        $activeTargetTuitions = ($targetType === 'batch') ? $batchTuitions : $oneToOneTuitions;

        // Selected tuition for per-subject view (from sidebar click / query param)
        $selectedTuitionId = $request->query('tuition_id');
        $selectedTuition = null;
        if ($selectedTuitionId) {
            $selectedTuition = $allTuitions->firstWhere('id', $selectedTuitionId);
        }

        // Determine which tuitions to scope notes query to
        if ($selectedTuitionId && !$selectedTuition) {
            // Requested tuition was dropped or does not belong to active enrollments
            $scopedTuitions = collect();
        } elseif ($selectedTuition) {
            $scopedTuitions = collect([$selectedTuition]);
        } else {
            $scopedTuitions = $activeTargetTuitions;
        }

        // Build scoped query
        $query = $buildNotesQuery($scopedTuitions)->with(['curriculum', 'grade', 'subject']);

        // Type filter (document, video, image, link)
        if ($request->filled('type') && in_array($request->type, ['document', 'video', 'image', 'link'])) {
            $query->where('type', $request->type);
        }

        // Keyword search
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('chapter', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('subject', fn($sq) => $sq->where('subject_name', 'like', "%{$search}%"));
            });
        }

        // Counts for material type sub-tabs
        $baseTypeQuery = $buildNotesQuery($scopedTuitions);
        $typeCounts = [
            'all'      => (clone $baseTypeQuery)->count(),
            'document' => (clone $baseTypeQuery)->where('type', 'document')->count(),
            'video'    => (clone $baseTypeQuery)->where('type', 'video')->count(),
            'image'    => (clone $baseTypeQuery)->where('type', 'image')->count(),
            'link'     => (clone $baseTypeQuery)->where('type', 'link')->count(),
        ];

        // Subject note counts for sidebar badges
        $subjectNoteCounts = [];
        foreach ($activeTargetTuitions as $t) {
            $subjectNoteCounts[$t->id] = $buildNotesQuery(collect([$t]))->count();
        }

        $totalAllNotesCount = $targetCounts[$targetType] ?? 0;

        $notes = $query->latest()->paginate(15)->withQueryString();

        // Attach resolved faculty / batch information to each note
        $notes->getCollection()->transform(function ($note) use ($allTuitions) {
            $matchedTuition = $allTuitions->first(function ($t) use ($note) {
                return strtolower(trim($t->subjects)) === strtolower(trim($note->subject?->subject_name ?? ''))
                    && strtolower(trim($t->curriculum)) === strtolower(trim($note->curriculum?->name ?? ''))
                    && strtolower(trim($t->grade)) === strtolower(trim($note->grade?->name ?? ''));
            }) ?? $allTuitions->first(function ($t) use ($note) {
                return strtolower(trim($t->subjects)) === strtolower(trim($note->subject?->subject_name ?? ''));
            });

            $note->assigned_faculty = $matchedTuition?->faculty ?? $matchedTuition?->assigned_batch?->faculty;
            $note->matched_tuition  = $matchedTuition;
            return $note;
        });

        return view('students.notes.index', compact(
            'user',
            'studentDetail',
            'notes',
            'allTuitions',
            'activeTargetTuitions',
            'selectedTuition',
            'selectedTuitionId',
            'targetType',
            'targetCounts',
            'typeCounts',
            'subjectNoteCounts',
            'totalAllNotesCount'
        ));
    }

    /**
     * Resolve a study material note strictly within the logged-in student's enrolled scope.
     */
    protected function findScopedNoteForStudent($id): Note
    {
        $studentDetail = $this->getStudentDetail();
        if (!$studentDetail) {
            abort(403, 'Unauthorized.');
        }

        $allTuitions = $studentDetail->tuitionSubjects()->where('status', '!=', 'dropped')->get();
        if ($allTuitions->isEmpty()) {
            abort(403, 'You do not have any active course enrolments to access notes.');
        }

        $curriculumNames = $allTuitions->pluck('curriculum')->map(fn($c) => trim($c))->filter()->unique()->values()->toArray();
        $gradeNames      = $allTuitions->pluck('grade')->map(fn($g) => trim($g))->filter()->unique()->values()->toArray();
        $subjectNames    = $allTuitions->pluck('subjects')->map(fn($s) => trim($s))->filter()->unique()->values()->toArray();

        $curriculumIds = Curriculum::whereIn('name', $curriculumNames)->pluck('id')->toArray();
        $gradeIds      = Grade::whereIn('name', $gradeNames)->pluck('id')->toArray();
        $subjectIds    = Subject::whereIn('subject_name', $subjectNames)->pluck('id')->toArray();

        return Note::active()
            ->whereIn('curriculum_id', $curriculumIds)
            ->whereIn('grade_id', $gradeIds)
            ->whereIn('subject_id', $subjectIds)
            ->findOrFail($id);
    }

    /**
     * Securely preview a note file inline — only if active and within student's enrolled scope.
     */
    public function previewNote($id)
    {
        $note = $this->findScopedNoteForStudent($id);
        $filePath = $note->resolveStoredPath();

        if (!$filePath) {
            abort(404, 'This file is not available.');
        }

        $displayName = basename($note->file_name ?: $filePath);
        return response()->file($filePath, [
            'Content-Disposition' => 'inline; filename="' . str_replace('"', '', $displayName) . '"',
        ]);
    }

    /**
     * Securely download a note file — only if active and within student's enrolled scope.
     */
    public function downloadNote($id)
    {
        $note = $this->findScopedNoteForStudent($id);
        $filePath = $note->resolveStoredPath();

        if (!$filePath) {
            return back()->with('error', 'This file is not available for download.');
        }

        $downloadName = $note->file_name ?: basename($filePath);
        return response()->download($filePath, $downloadName);
    }

    /**
     * Display Class Notes uploaded by Faculty for this student's batches and 1-on-1 tuitions.
     * Filterable by subject, material type, and search keyword.
     */
    public function classNotes(Request $request)
    {
        $user = Auth::user();
        $studentDetail = $this->getStudentDetail();

        if (!$studentDetail) {
            return redirect()->route('student.dashboard')->with('error', 'Student profile not found.');
        }

        // 1. All active (non-dropped) enrolled tuition subjects of this student
        $allTuitions = $studentDetail->tuitionSubjects()
            ->where('status', '!=', 'dropped')
            ->with('faculty.user')
            ->get();

        $tuitionSubjectIds = $allTuitions->pluck('id')->toArray();
        $activeSubjectNames = $allTuitions->pluck('subjects')->map(fn($s) => trim($s))->filter()->unique()->values()->toArray();

        // 2. Active Batches this student is enrolled in
        $batchIds = DB::table('batch_students')
            ->where('student_detail_id', $studentDetail->id)
            ->where(function ($q) use ($tuitionSubjectIds) {
                $q->whereIn('tuition_subject_id', $tuitionSubjectIds)
                  ->orWhereNull('tuition_subject_id');
            })
            ->pluck('batch_id')
            ->unique()
            ->toArray();

        // Target Counts for active subjects
        $tuitionNotesCount = 0;
        if (!empty($tuitionSubjectIds)) {
            $tuitionNotesCount = FacultyNote::active()
                ->where('target_type', 'tuition')
                ->where(function ($sub) use ($tuitionSubjectIds, $studentDetail, $activeSubjectNames) {
                    $sub->whereIn('tuition_subject_id', $tuitionSubjectIds);
                    if (!empty($activeSubjectNames)) {
                        $sub->orWhere(function ($q2) use ($studentDetail, $activeSubjectNames) {
                            $q2->whereNull('tuition_subject_id')
                               ->where('student_detail_id', $studentDetail->id)
                               ->whereIn('subject', $activeSubjectNames);
                        });
                    }
                })
                ->count();
        }

        $batchNotesCount = 0;
        if (!empty($batchIds)) {
            $batchNotesCount = FacultyNote::active()
                ->where('target_type', 'batch')
                ->whereIn('batch_id', $batchIds)
                ->count();
        }

        $targetCounts = [
            'batch'   => $batchNotesCount,
            'tuition' => $tuitionNotesCount,
        ];

        // Active Target Tab (One to One vs Batch)
        $targetType = $request->input('target_type');
        if (!in_array($targetType, ['batch', 'tuition'])) {
            $targetType = ($batchNotesCount > 0) ? 'batch' : 'tuition';
        }

        // 4. Base query for faculty notes filtered to active target tab
        $baseQuery = FacultyNote::active()
            ->with(['faculty.user', 'batch', 'studentDetail', 'tuitionSubject'])
            ->where('target_type', $targetType);

        if ($targetType === 'batch') {
            if (!empty($batchIds)) {
                $baseQuery->whereIn('batch_id', $batchIds);
            } else {
                $baseQuery->whereRaw('1 = 0');
            }
        } else {
            if (!empty($tuitionSubjectIds)) {
                $baseQuery->where(function ($sub) use ($tuitionSubjectIds, $studentDetail, $activeSubjectNames) {
                    $sub->whereIn('tuition_subject_id', $tuitionSubjectIds);
                    if (!empty($activeSubjectNames)) {
                        $sub->orWhere(function ($q2) use ($studentDetail, $activeSubjectNames) {
                            $q2->whereNull('tuition_subject_id')
                               ->where('student_detail_id', $studentDetail->id)
                               ->whereIn('subject', $activeSubjectNames);
                        });
                    }
                });
            } else {
                $baseQuery->whereRaw('1 = 0');
            }
        }

        // 5. Selected subject / tuition filter (like Study Materials)
        $selectedTuitionId = $request->query('tuition_id');
        $selectedTuition = null;
        if ($selectedTuitionId) {
            $selectedTuition = $allTuitions->firstWhere('id', $selectedTuitionId);
            if ($selectedTuition) {
                $subjectName = trim($selectedTuition->subjects);
                $baseQuery->where(function ($sq) use ($selectedTuition, $subjectName) {
                    $sq->where('tuition_subject_id', $selectedTuition->id)
                       ->orWhere('subject', 'like', "%{$subjectName}%");
                });
            } else {
                // Requested tuition was dropped or not accessible
                $baseQuery->whereRaw('1 = 0');
            }
        } elseif ($request->filled('subject')) {
            $subjectName = trim($request->subject);
            if (in_array($subjectName, $activeSubjectNames)) {
                $baseQuery->where('subject', 'like', "%{$subjectName}%");
            } else {
                $baseQuery->whereRaw('1 = 0');
            }
        }

        // 6. Type filter
        if ($request->filled('type') && in_array($request->type, ['document', 'video', 'image', 'link'])) {
            $baseQuery->where('type', $request->type);
        }

        // 7. Search filter
        if ($request->filled('search')) {
            $search = trim($request->search);
            $baseQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('chapter', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('faculty.user', function ($fq) use ($search) {
                      $fq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Stats counts for type tabs
        $typeQuery = clone $baseQuery;
        $typeCounts = [
            'all'      => (clone $typeQuery)->count(),
            'document' => (clone $typeQuery)->where('type', 'document')->count(),
            'video'    => (clone $typeQuery)->where('type', 'video')->count(),
            'image'    => (clone $typeQuery)->where('type', 'image')->count(),
            'link'     => (clone $typeQuery)->where('type', 'link')->count(),
        ];

        // Subject note counts for sidebar badges (scoped to active tuitions)
        $subjectNoteCounts = [];
        foreach ($allTuitions as $t) {
            $sName = trim($t->subjects);
            $subQ = FacultyNote::active()->where('target_type', $targetType);
            if ($targetType === 'batch') {
                if (!empty($batchIds)) {
                    $subQ->whereIn('batch_id', $batchIds)
                         ->where('subject', 'like', "%{$sName}%");
                } else {
                    $subQ->whereRaw('1 = 0');
                }
            } else {
                $subQ->where(function ($sub) use ($t, $studentDetail, $sName) {
                    $sub->where('tuition_subject_id', $t->id)
                        ->orWhere(function ($q2) use ($studentDetail, $sName) {
                            $q2->whereNull('tuition_subject_id')
                               ->where('student_detail_id', $studentDetail->id)
                               ->where('subject', 'like', "%{$sName}%");
                        });
                });
            }
            $subjectNoteCounts[$t->id] = $subQ->count();
        }

        $totalAllNotesCount = $targetCounts[$targetType] ?? 0;

        $notes = $baseQuery->latest()->paginate(12)->withQueryString();

        return view('students.class_notes.index', compact(
            'user',
            'studentDetail',
            'notes',
            'allTuitions',
            'selectedTuition',
            'selectedTuitionId',
            'typeCounts',
            'subjectNoteCounts',
            'totalAllNotesCount',
            'targetType',
            'targetCounts'
        ));
    }

    /**
     * Resolve a faculty class note strictly within the logged-in student's enrolled scope.
     */
    protected function findScopedClassNoteForStudent($id): FacultyNote
    {
        $studentDetail = $this->getStudentDetail();
        if (!$studentDetail) {
            abort(403, 'Unauthorized.');
        }

        $allTuitions = $studentDetail->tuitionSubjects()->where('status', '!=', 'dropped')->get();
        $tuitionSubjectIds = $allTuitions->pluck('id')->toArray();
        $activeSubjectNames = $allTuitions->pluck('subjects')->map(fn($s) => trim($s))->filter()->unique()->values()->toArray();

        $batchIds = DB::table('batch_students')
            ->where('student_detail_id', $studentDetail->id)
            ->where(function ($q) use ($tuitionSubjectIds) {
                $q->whereIn('tuition_subject_id', $tuitionSubjectIds)
                  ->orWhereNull('tuition_subject_id');
            })
            ->pluck('batch_id')
            ->toArray();

        if (empty($batchIds) && empty($tuitionSubjectIds)) {
            abort(403, 'You do not have any active enrolments to access class notes.');
        }

        return FacultyNote::active()
            ->where(function ($q) use ($batchIds, $tuitionSubjectIds, $studentDetail, $activeSubjectNames) {
                if (!empty($batchIds)) {
                    $q->where(function ($bq) use ($batchIds) {
                        $bq->where('target_type', 'batch')
                           ->whereIn('batch_id', $batchIds);
                    });
                }
                if (!empty($tuitionSubjectIds)) {
                    $q->orWhere(function ($tq) use ($tuitionSubjectIds, $studentDetail, $activeSubjectNames) {
                        $tq->where('target_type', 'tuition')
                           ->where(function ($sub) use ($tuitionSubjectIds, $studentDetail, $activeSubjectNames) {
                               $sub->whereIn('tuition_subject_id', $tuitionSubjectIds);
                               if (!empty($activeSubjectNames)) {
                                   $sub->orWhere(function ($q2) use ($studentDetail, $activeSubjectNames) {
                                       $q2->whereNull('tuition_subject_id')
                                          ->where('student_detail_id', $studentDetail->id)
                                          ->whereIn('subject', $activeSubjectNames);
                                   });
                               }
                           });
                    });
                }
            })
            ->findOrFail($id);
    }

    /**
     * Securely preview a faculty class note inline for students.
     */
    public function previewClassNote($id)
    {
        $note = $this->findScopedClassNoteForStudent($id);
        $filePath = $note->resolveStoredPath();

        if (!$filePath) {
            abort(404, 'The requested file was not found or is unavailable.');
        }

        $displayName = basename($note->file_name ?: $filePath);
        return response()->file($filePath, [
            'Content-Disposition' => 'inline; filename="' . str_replace('"', '', $displayName) . '"',
        ]);
    }

    /**
     * Securely download a faculty class note for students.
     */
    public function downloadClassNote($id)
    {
        $note = $this->findScopedClassNoteForStudent($id);
        $filePath = $note->resolveStoredPath();

        if (!$filePath) {
            return back()->with('error', 'The requested file was not found or is unavailable.');
        }

        $downloadName = $note->file_name ?: basename($filePath);
        return response()->download($filePath, $downloadName);
    }

    /**
     * Display today's (or filtered date's) classes for the student,
     * including faculty availability status and student availability confirmation.
     */
    public function dailyClasses(Request $request)
    {
        $user = Auth::user();
        $studentDetail = $this->getStudentDetail();

        if (!$studentDetail) {
            return redirect()->route('student.dashboard')->with('error', 'Student profile record not found.');
        }

        // Selected date (defaults to today)
        $selectedDate = $request->query('date', Carbon::today()->format('Y-m-d'));
        $carbonDate = Carbon::parse($selectedDate);
        $dayName = $carbonDate->format('l');

        // 1. Find all active batches for this student (excluding dropped and completed tuitions)
        $activeTuitions = $studentDetail->tuitionSubjects()->where('status', 'active')->get();
        $activeTuitionIds = $activeTuitions->pluck('id');

        $directBatchIds = DB::table('batch_students')
            ->where('student_detail_id', $studentDetail->id)
            ->where(function ($q) use ($activeTuitionIds) {
                $q->whereNull('tuition_subject_id')
                  ->orWhereIn('tuition_subject_id', $activeTuitionIds);
            })
            ->pluck('batch_id');
        $indirectBatchIds = DB::table('batch_students')
            ->whereIn('tuition_subject_id', $activeTuitionIds)
            ->pluck('batch_id');
        $allBatchIds = $directBatchIds->merge($indirectBatchIds)->unique()->filter()->values();

        $batches = Batch::with(['faculty', 'googleMeetLink'])
            ->whereIn('id', $allBatchIds)
            ->whereIn('status', ['open', 'Open', 'active'])
            ->get();

        // 2. Find all 1-on-1 Tuition subjects for this student
        $individualTuitions = TuitionSubject::with(['faculty', 'googleMeetLink'])
            ->where('student_detail_id', $studentDetail->id)
            ->where('status', 'active')
            ->whereDoesntHave('batches')
            ->get();
        $individualTuitionIds = $individualTuitions->pluck('id');

        // 3. Ensure daily class sessions are synced for faculties teaching this student
        $facultiesToSync = collect();
        foreach ($batches as $b) {
            if ($b->faculty) {
                $facultiesToSync->push($b->faculty);
            }
        }
        foreach ($individualTuitions as $t) {
            if ($t->faculty) {
                $facultiesToSync->push($t->faculty);
            }
        }
        foreach ($facultiesToSync->unique('id') as $fac) {
            DailyClassSession::syncFacultySessions($fac, $selectedDate, $dayName);
        }

        // 4. Fetch daily sessions matching this student's batches, 1-on-1 tuitions, or extra hours
        $sessions = DailyClassSession::whereDate('session_date', $selectedDate)
            ->where(function ($q) use ($allBatchIds, $individualTuitionIds, $studentDetail, $activeTuitionIds) {
                $hasBatches = $allBatchIds->isNotEmpty();
                $hasTuitions = $individualTuitionIds->isNotEmpty();

                $q->where(function ($sq) use ($hasBatches, $hasTuitions, $allBatchIds, $individualTuitionIds) {
                    if ($hasBatches && $hasTuitions) {
                        $sq->where(function ($bq) use ($allBatchIds) {
                            $bq->where('class_type', 'batch')
                               ->where('is_extra_hour', false)
                               ->whereIn('batch_id', $allBatchIds);
                        })->orWhere(function ($tq) use ($individualTuitionIds) {
                            $tq->where('class_type', 'one_to_one')
                               ->whereIn('tuition_subject_id', $individualTuitionIds);
                        });
                    } elseif ($hasBatches) {
                        $sq->where('class_type', 'batch')
                           ->where('is_extra_hour', false)
                           ->whereIn('batch_id', $allBatchIds);
                    } elseif ($hasTuitions) {
                        $sq->where('class_type', 'one_to_one')
                           ->whereIn('tuition_subject_id', $individualTuitionIds);
                    } else {
                        $sq->whereRaw('1 = 0');
                    }
                })
                // Also include any extra hour sessions explicitly assigned to this student or their active tuition subjects
                ->orWhere(function ($eq) use ($studentDetail, $activeTuitionIds) {
                    $eq->where('is_extra_hour', true)
                       ->where(function ($sub) use ($studentDetail, $activeTuitionIds) {
                           $sub->whereHas('dailyClassSessionStudents', function ($ssq) use ($studentDetail) {
                               $ssq->where('student_detail_id', $studentDetail->id);
                           });
                           if ($activeTuitionIds->isNotEmpty()) {
                               $sub->orWhereIn('tuition_subject_id', $activeTuitionIds);
                           }
                       });
                });
            })
            ->with([
                'faculty.user',
                'batch.googleMeetLink',
                'tuitionSubject.googleMeetLink',
                'rescheduledTo',
                'rescheduledFrom',
                'studentAttendances' => function ($sq) use ($studentDetail) {
                    $sq->where('student_detail_id', $studentDetail->id);
                }
            ])
            ->orderBy('start_time', 'asc')
            ->get();

        // 5. Fetch all Cancelled & Rescheduled Sessions for this student (including extra hours)
        $allCancelledAndRescheduled = DailyClassSession::where(function ($q) use ($allBatchIds, $individualTuitionIds, $studentDetail, $activeTuitionIds) {
                $hasBatches = $allBatchIds->isNotEmpty();
                $hasTuitions = $individualTuitionIds->isNotEmpty();

                $q->where(function ($sq) use ($hasBatches, $hasTuitions, $allBatchIds, $individualTuitionIds) {
                    if ($hasBatches && $hasTuitions) {
                        $sq->where(function ($bq) use ($allBatchIds) {
                            $bq->where('class_type', 'batch')
                               ->where('is_extra_hour', false)
                               ->whereIn('batch_id', $allBatchIds);
                        })->orWhere(function ($tq) use ($individualTuitionIds) {
                            $tq->where('class_type', 'one_to_one')
                               ->whereIn('tuition_subject_id', $individualTuitionIds);
                        });
                    } elseif ($hasBatches) {
                        $sq->where('class_type', 'batch')
                           ->where('is_extra_hour', false)
                           ->whereIn('batch_id', $allBatchIds);
                    } elseif ($hasTuitions) {
                        $sq->where('class_type', 'one_to_one')
                           ->whereIn('tuition_subject_id', $individualTuitionIds);
                    } else {
                        $sq->whereRaw('1 = 0');
                    }
                })
                ->orWhere(function ($eq) use ($studentDetail, $activeTuitionIds) {
                    $eq->where('is_extra_hour', true)
                       ->where(function ($sub) use ($studentDetail, $activeTuitionIds) {
                           $sub->whereHas('dailyClassSessionStudents', function ($ssq) use ($studentDetail) {
                               $ssq->where('student_detail_id', $studentDetail->id);
                           });
                           if ($activeTuitionIds->isNotEmpty()) {
                               $sub->orWhereIn('tuition_subject_id', $activeTuitionIds);
                           }
                       });
                });
            })
            ->where(function ($cq) {
                $cq->where('status', 'cancelled')
                   ->orWhere('is_rescheduled', true);
            })
            ->with([
                'faculty.user',
                'batch.googleMeetLink',
                'tuitionSubject.googleMeetLink',
                'rescheduledTo',
                'rescheduledFrom',
                'studentAttendances' => function ($sq) use ($studentDetail) {
                    $sq->where('student_detail_id', $studentDetail->id);
                }
            ])
            ->orderBy('session_date', 'desc')
            ->get();

        // Categorize into: Pending Reschedule, Upcoming Rescheduled, Completed After Rescheduled
        $pendingRescheduleClasses = $allCancelledAndRescheduled->where('status', 'cancelled')->whereNull('rescheduled_to_session_id')->values();
        
        $upcomingRescheduledClasses = $allCancelledAndRescheduled->filter(function ($s) {
            if ($s->is_rescheduled && in_array($s->status, ['available', 'pending']) && !$s->attendance_taken) {
                return true;
            }
            if ($s->status === 'cancelled' && $s->rescheduledTo) {
                return in_array($s->rescheduledTo->status, ['available', 'pending']) && !$s->rescheduledTo->attendance_taken;
            }
            return false;
        })->values();

        $completedRescheduledClasses = $allCancelledAndRescheduled->filter(function ($s) {
            if ($s->is_rescheduled && ($s->status === 'completed' || $s->attendance_taken)) {
                return true;
            }
            if ($s->status === 'cancelled' && $s->rescheduledTo) {
                return $s->rescheduledTo->status === 'completed' || $s->rescheduledTo->attendance_taken;
            }
            return false;
        })->values();

        // 6. Compute summary counts
        $counts = [
            'total'                 => $sessions->count(),
            'faculty_available'     => $sessions->where('status', 'available')->count(),
            'faculty_unavailable'   => $sessions->whereIn('status', ['unavailable', 'cancelled'])->count(),
            'cancelled_pending'     => $pendingRescheduleClasses->count(),
            'cancelled_rescheduled' => $upcomingRescheduledClasses->count(),
            'cancelled_completed'   => $completedRescheduledClasses->count(),
            'student_available'     => $sessions->filter(function ($s) use ($studentDetail) {
                $att = $s->studentAttendances->firstWhere('student_detail_id', $studentDetail->id);
                return $att && $att->status === 'available';
            })->count(),
            'student_unavailable'   => $sessions->filter(function ($s) use ($studentDetail) {
                $att = $s->studentAttendances->firstWhere('student_detail_id', $studentDetail->id);
                return $att && $att->status === 'unavailable';
            })->count(),
            'student_pending'       => $sessions->filter(function ($s) use ($studentDetail) {
                $att = $s->studentAttendances->firstWhere('student_detail_id', $studentDetail->id);
                return !$att || $att->status === 'pending';
            })->count(),
        ];

        $isToday = $carbonDate->isToday();

        return view('students.daily_classes.index', compact(
            'user',
            'studentDetail',
            'sessions',
            'pendingRescheduleClasses',
            'upcomingRescheduledClasses',
            'completedRescheduledClasses',
            'selectedDate',
            'carbonDate',
            'dayName',
            'counts',
            'isToday'
        ));
    }

    /**
     * Update student availability (Available / Unavailable) for a daily class session.
     */
    public function updateDailyClassStatus(Request $request, $id)
    {
        $studentDetail = $this->getStudentDetail();

        if (!$studentDetail) {
            return back()->with('error', 'Student profile record not found.');
        }

        $validated = $request->validate([
            'status' => 'required|string|in:available,unavailable',
        ]);

        $session = DailyClassSession::findOrFail($id);

        // Security check: Verify student is enrolled in this session's batch or 1-on-1 tuition
        $isEnrolled = false;
        if ($session->is_extra_hour) {
            $isEnrolled = DailyClassSessionStudent::where('daily_class_session_id', $session->id)
                    ->where('student_detail_id', $studentDetail->id)
                    ->exists()
                || ($session->tuition_subject_id && TuitionSubject::where('id', $session->tuition_subject_id)
                    ->where('student_detail_id', $studentDetail->id)
                    ->exists());
        } elseif ($session->class_type === 'batch' && $session->batch_id) {
            $isEnrolled = DB::table('batch_students')
                ->where('batch_id', $session->batch_id)
                ->where(function ($q) use ($studentDetail) {
                    $q->where('student_detail_id', $studentDetail->id)
                      ->orWhereIn('tuition_subject_id', $studentDetail->tuitionSubjects()->pluck('id'));
                })->exists();
        } elseif ($session->class_type === 'one_to_one' && $session->tuition_subject_id) {
            $isEnrolled = TuitionSubject::where('id', $session->tuition_subject_id)
                ->where('student_detail_id', $studentDetail->id)
                ->exists();
        }

        if (!$isEnrolled) {
            return back()->with('error', 'You are not enrolled in this class session.');
        }

        DailyClassSessionStudent::updateOrCreate(
            [
                'daily_class_session_id' => $session->id,
                'student_detail_id'      => $studentDetail->id,
            ],
            [
                'status' => $validated['status'],
            ]
        );

        // When student marks themselves unavailable, send WhatsApp notification to faculty
        $waNotice = '';
        if ($validated['status'] === 'unavailable') {
            try {
                $session->loadMissing(['faculty.user', 'tuitionSubject.faculty.user', 'batch.faculty.user']);
                $faculty = $session->faculty ?: ($session->tuitionSubject?->faculty ?: $session->batch?->faculty);

                if ($faculty) {
                    $whatsAppService = app(Msg91WhatsAppService::class);
                    $waResult = $whatsAppService->sendStudentUnavailableUpdateToFaculty($faculty, $session);
                    if (!empty($waResult['success'])) {
                        $waNotice = ' Faculty has been notified via WhatsApp.';
                    } else {
                        $err = is_array($waResult['error'] ?? null) ? json_encode($waResult['error']) : ($waResult['error'] ?? 'Unknown error');
                        Log::warning("MSG91 WhatsApp: Faculty notification failed for session #{$session->id}: {$err}");
                    }
                } else {
                    Log::warning("MSG91 WhatsApp: No faculty assigned for session #{$session->id} when student #{$studentDetail->id} marked unavailable.");
                }
            } catch (\Throwable $e) {
                Log::error("MSG91 WhatsApp: Exception sending student unavailable update to faculty for session #{$session->id}: " . $e->getMessage(), [
                    'session_id' => $session->id,
                    'student_id' => $studentDetail->id,
                    'exception'  => $e,
                ]);
            }
        }

        $msg = $validated['status'] === 'available'
            ? 'Your status has been marked as Available.'
            : 'Your status has been marked as Unavailable.' . $waNotice;

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'status'  => $validated['status'],
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Resolve or auto-generate a consolidated TuitionInvoice for the student and month.
     */
    protected function resolveStudentInvoice(StudentDetail $studentDetail, string $month): ?TuitionInvoice
    {
        $invoice = TuitionInvoice::with('items')
            ->where('student_detail_id', $studentDetail->id)
            ->where('billing_month', $month)
            ->first();

        if ($invoice) {
            return $invoice;
        }

        $result = app(TuitionBillingService::class)->generateOrUpdateInvoice($studentDetail, $month, [
            'create_razorpay_link' => false,
        ]);

        return $result['invoice'];
    }

    /**
     * View official invoice for a billing month in student portal.
     */
    public function viewInvoice(Request $request, $month)
    {
        $studentDetail = $this->getStudentDetail();
        if (!$studentDetail) {
            abort(403, 'Unauthorized.');
        }

        $invoice = $this->resolveStudentInvoice($studentDetail, $month);
        if (!$invoice) {
            return redirect()->route('student.fees', ['month' => $month])
                ->with('error', "No invoice record found or generated for {$month}.");
        }

        $queryParam = $request->query('download') ? '?download=1' : '';
        return redirect()->to($invoice->public_url . $queryParam);
    }

    /**
     * Download official invoice PDF for a billing month in student portal.
     */
    public function downloadInvoice(Request $request, $month)
    {
        $studentDetail = $this->getStudentDetail();
        if (!$studentDetail) {
            abort(403, 'Unauthorized.');
        }

        $invoice = $this->resolveStudentInvoice($studentDetail, $month);
        if (!$invoice) {
            return redirect()->route('student.fees', ['month' => $month])
                ->with('error', "No invoice record found or generated for {$month}.");
        }

        return redirect()->to($invoice->public_url . '?download=1');
    }

    /**
     * View official invoice by specific payment record ID.
     */
    public function viewInvoiceByPayment(Request $request, $paymentId)
    {
        $studentDetail = $this->getStudentDetail();
        if (!$studentDetail) {
            abort(403, 'Unauthorized.');
        }

        $payment = TuitionPayment::where('student_detail_id', $studentDetail->id)->findOrFail($paymentId);
        return $this->viewInvoice($request, $payment->payment_month);
    }

    /**
     * Download official invoice PDF by specific payment record ID.
     */
    public function downloadInvoiceByPayment(Request $request, $paymentId)
    {
        $studentDetail = $this->getStudentDetail();
        if (!$studentDetail) {
            abort(403, 'Unauthorized.');
        }

        $payment = TuitionPayment::where('student_detail_id', $studentDetail->id)->findOrFail($paymentId);
        return $this->downloadInvoice($request, $payment->payment_month);
    }
}

