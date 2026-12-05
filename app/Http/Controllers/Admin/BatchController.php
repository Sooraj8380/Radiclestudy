<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Curriculum;
use App\Models\Faculty;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\TuitionSubject;
use App\Rules\GradeBelongsToCurriculum;
use App\Rules\SubjectBelongsToGradeAndCurriculum;
use App\Services\GoogleMeetService;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    /**
     * Display a listing of batches with live search, tabs, and filters.
     */
    public function index(Request $request)
    {
        $query = Batch::with(['faculty.user', 'batchSchedules'])->withCount('tuitionSubjects')->latest();

        // Search Filter
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('batch_code', 'like', "%{$search}%")
                  ->orWhere('batch_name', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('curriculum', 'like', "%{$search}%")
                  ->orWhere('grade', 'like', "%{$search}%");
            });
        }

        // Status Tab Filter
        if ($request->filled('status')) {
            $status = $request->input('status');
            if (in_array($status, ['open', 'closed'])) {
                $query->where('status', $status);
            }
        }

        // Curriculum Filter
        if ($request->filled('curriculum')) {
            $query->where('curriculum', $request->input('curriculum'));
        }

        // Grade Filter
        if ($request->filled('grade')) {
            $query->where('grade', $request->input('grade'));
        }

        // Subject Filter
        if ($request->filled('subject')) {
            $query->where('subject', $request->input('subject'));
        }

        // Date Range Filters
        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('start_date', '<=', $request->input('end_date'));
        }

        $batches = $query->paginate(10)->withQueryString();

        $statusCounts = [
            'all'       => Batch::count(),
            'open'      => Batch::where('status', 'open')->count(),
            'closed'    => Batch::where('status', 'closed')->count(),
            'completed' => Batch::where('status', 'completed')->count(),
        ];

        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get()->unique('subject_name');
        $nextBatchCode = Batch::generateBatchCode();
        $faculties = Faculty::with('user')->where('status', 'active')->get();
        $daysOfWeek = Batch::DAYS_OF_WEEK;
        $timeSlots = Batch::getTimeSlots();
        $commonHours = Batch::getCommonHours();

        if ($request->ajax()) {
            return view('admin.batch.partials.table_content', compact('batches', 'statusCounts'))->render();
        }

        return view('admin.batch.index', compact('batches', 'statusCounts', 'curriculums', 'grades', 'subjects', 'faculties', 'nextBatchCode', 'daysOfWeek', 'timeSlots', 'commonHours'));
    }

    /**
     * Process schedule inputs into clean schedules, days, and time slots.
     */
    protected function processScheduleInputs(Request $request): array
    {
        $cleanSchedules = [];
        $days = [];
        $timeSlots = [];

        // 1. Check if structured 'schedules' array is present (e.g. from dynamic schedule builder)
        $schedulesInput = $request->input('schedules', []);
        if (is_array($schedulesInput)) {
            foreach ($schedulesInput as $item) {
                if (is_array($item) && !empty($item['day']) && !empty($item['time_slot'])) {
                    $day = trim($item['day']);
                    $slot = trim($item['time_slot']);

                    $parts = explode('-', $slot);
                    $start = isset($parts[0]) ? trim($parts[0]) : '';
                    $end = isset($parts[1]) ? trim($parts[1]) : '';

                    $cleanSchedules[] = [
                        'day'        => $day,
                        'time_slot'  => $slot,
                        'start_time' => $start,
                        'end_time'   => $end,
                    ];
                    $days[] = $day;
                    $timeSlots[] = $slot;
                }
            }
        }

        // 2. Support multi-day selection with a common time slot or array of days
        if (empty($cleanSchedules) && $request->filled('days')) {
            $inputDays = (array) $request->input('days', []);
            $defaultSlot = $request->input('time_slot') ?? ($request->input('time_slots')[0] ?? null);

            if ($defaultSlot) {
                $parts = explode('-', $defaultSlot);
                $start = isset($parts[0]) ? trim($parts[0]) : '';
                $end = isset($parts[1]) ? trim($parts[1]) : '';

                foreach ($inputDays as $d) {
                    if (!empty($d)) {
                        $d = trim($d);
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

        return [
            'schedules'  => $cleanSchedules,
            'days'       => array_values(array_unique($days)),
            'time_slots' => array_values(array_unique($timeSlots)),
        ];
    }

    /**
     * Show the form for creating a new batch.
     */
    public function create()
    {
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get()->unique('subject_name');
        $faculties = Faculty::with('user')->where('status', 'active')->get();
        $nextBatchCode = Batch::generateBatchCode();
        $commonHours = Batch::getCommonHours();
        $calendarDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        return view('admin.batch.create', compact(
            'curriculums',
            'grades',
            'subjects',
            'faculties',
            'nextBatchCode',
            'commonHours',
            'calendarDays'
        ));
    }

    /**
     * Store a newly created batch in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_name'   => 'required|string|max:100',
            'start_date'   => 'required|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'curriculum'   => 'required|string|max:50',
            'grade'        => ['required', 'string', 'max:50', new GradeBelongsToCurriculum($request->input('curriculum'))],
            'subject'      => ['required', 'string', 'max:100', new SubjectBelongsToGradeAndCurriculum($request->input('curriculum'), $request->input('grade'))],
            'faculty_id'   => [
                'required',
                'exists:faculties,id',
                function ($attribute, $value, $fail) use ($request) {
                    $faculty = Faculty::find($value);
                    if (!$faculty || $faculty->status !== 'active') {
                        $fail('The selected faculty is inactive or invalid.');
                        return;
                    }
                    $curriculum = $request->input('curriculum');
                    $grade = $request->input('grade');
                    $subject = $request->input('subject');
                    $matching = Faculty::getMatchingFaculties($curriculum, $grade, $subject);
                    if (!$matching->contains('id', $value)) {
                        $fail('The selected faculty does not teach the chosen Curriculum, Grade, and Subject.');
                    }
                },
            ],
            'status'       => 'required|in:open,closed,completed',
            'max_students' => 'required|integer|min:1|max:12',
            'description'  => 'nullable|string|max:500',
            'schedules'    => 'nullable|array',
            'days'         => 'nullable|array',
            'time_slot'    => 'nullable|string|max:50',
        ], [
            'batch_name.required'   => 'Batch Name is required.',
            'batch_name.max'        => 'Batch Name cannot exceed 100 characters.',
            'start_date.required'   => 'Start Date is required.',
            'end_date.after_or_equal' => 'End Date must be on or after Start Date.',
            'curriculum.required'   => 'Curriculum is required.',
            'grade.required'        => 'Grade is required.',
            'subject.required'      => 'Subject is required.',
            'faculty_id.required'   => 'Please select a Faculty for this batch.',
            'faculty_id.exists'     => 'The selected Faculty does not exist.',
            'status.required'       => 'Status is required.',
            'status.in'             => 'Status must be Open or Closed.',
            'max_students.required' => 'Maximum number of students is required.',
            'max_students.min'      => 'Maximum students must be at least 1.',
            'max_students.max'      => 'Total number of students cannot exceed 12.',
        ]);

        $scheduleData = $this->processScheduleInputs($request);

        // Validate that batch schedules do not mutually overlap on the same day
        if (!empty($scheduleData['schedules'])) {
            $mutualConflict = Batch::validateMutualScheduleOverlaps($scheduleData['schedules']);
            if ($mutualConflict) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors([
                        'schedules' => "Cannot create batch: {$mutualConflict['message']}"
                    ]);
            }
        }

        // Validate that selected faculty has no overlapping schedule conflicts
        $faculty = Faculty::find($validated['faculty_id']);
        if ($faculty && !empty($scheduleData['schedules'])) {
            $facultyAvail = is_array($faculty->available_slots) ? $faculty->available_slots : [];
            foreach ($scheduleData['schedules'] as $sched) {
                if (!empty($facultyAvail)) {
                    $slotKey = "{$sched['day']}_{$sched['time_slot']}";
                    if (!in_array($slotKey, $facultyAvail)) {
                        $facultyName = $faculty->user->name ?? $faculty->faculty_code;
                        return redirect()->back()
                            ->withInput()
                            ->withErrors([
                                'schedules' => "Faculty {$facultyName} has marked {$sched['day']} ({$sched['time_slot']}) as Unavailable. Please choose only available slots."
                            ]);
                    }
                }

                $conflict = $faculty->hasScheduleConflict($sched['day'], $sched['time_slot']);
                if ($conflict) {
                    $facultyName = $faculty->user->name ?? $faculty->faculty_code;
                    return redirect()->back()
                        ->withInput()
                        ->withErrors([
                            'schedules' => "Faculty {$facultyName} cannot be assigned on {$sched['day']} ({$sched['time_slot']}): Time conflicts/overlaps with existing {$conflict['type']} '{$conflict['title']}' ({$conflict['time_slot']})."
                        ]);
                }
            }
        }

        $validated['days'] = $scheduleData['days'];
        $validated['time_slots'] = $scheduleData['time_slots'];
        $validated['schedules'] = $scheduleData['schedules'];
        $validated['batch_code'] = Batch::generateBatchCode();

        $batch = Batch::create($validated);

        if (!empty($scheduleData['schedules'])) {
            foreach ($scheduleData['schedules'] as $sched) {
                $batch->batchSchedules()->create($sched);
            }
        }

        // Auto-provision persistent Google Meet link for this batch
        \App\Services\GoogleMeetService::getOrCreateForBatch($batch, 12, null, auth()->id());

        return redirect()->route('admin.batches.index')
                         ->with('success', "Batch {$batch->batch_code} ({$batch->batch_name}) created successfully!");
    }

    /**
     * Show the form for editing the specified batch.
     */
    public function edit($id)
    {
        $batch = Batch::with(['batchSchedules', 'faculty.user', 'googleMeetLink'])->findOrFail($id);

        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get()->unique('subject_name');
        $faculties = Faculty::with('user')->where('status', 'active')->get();
        $commonHours = Batch::getCommonHours();
        $calendarDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        // Existing schedules
        $existingSchedules = [];
        if ($batch->batchSchedules && $batch->batchSchedules->isNotEmpty()) {
            foreach ($batch->batchSchedules as $bs) {
                $existingSchedules[] = [
                    'day'        => $bs->day,
                    'time_slot'  => $bs->time_slot,
                    'start_time' => $bs->start_time,
                    'end_time'   => $bs->end_time,
                ];
            }
        } elseif (is_array($batch->schedules) && !empty($batch->schedules)) {
            $existingSchedules = $batch->schedules;
        }

        // Add any non-standard time slot into commonHours
        foreach ($existingSchedules as $ex) {
            $slot = $ex['time_slot'] ?? '';
            if (!empty($slot) && !in_array($slot, $commonHours)) {
                $commonHours[] = $slot;
            }
        }
        usort($commonHours, function ($a, $b) {
            $pA = Batch::parseSlotTimes($a);
            $pB = Batch::parseSlotTimes($b);
            return ($pA['start_minutes'] ?? 0) <=> ($pB['start_minutes'] ?? 0);
        });

        return view('admin.batch.edit', compact(
            'batch',
            'curriculums',
            'grades',
            'subjects',
            'faculties',
            'commonHours',
            'calendarDays',
            'existingSchedules'
        ));
    }

    /**
     * Update the specified batch in storage.
     */
    public function update(Request $request, $id)
    {
        $batch = Batch::findOrFail($id);

        $validated = $request->validate([
            'batch_name'   => 'required|string|max:100',
            'start_date'   => 'required|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'curriculum'   => 'required|string|max:50',
            'grade'        => ['required', 'string', 'max:50', new GradeBelongsToCurriculum($request->input('curriculum'))],
            'subject'      => ['required', 'string', 'max:100', new SubjectBelongsToGradeAndCurriculum($request->input('curriculum'), $request->input('grade'))],
            'faculty_id'   => [
                'required',
                'exists:faculties,id',
                function ($attribute, $value, $fail) use ($request) {
                    $faculty = Faculty::find($value);
                    if (!$faculty || $faculty->status !== 'active') {
                        $fail('The selected faculty is inactive or invalid.');
                        return;
                    }
                    $curriculum = $request->input('curriculum');
                    $grade = $request->input('grade');
                    $subject = $request->input('subject');
                    $matching = Faculty::getMatchingFaculties($curriculum, $grade, $subject);
                    if (!$matching->contains('id', $value)) {
                        $fail('The selected faculty does not teach the chosen Curriculum, Grade, and Subject.');
                    }
                },
            ],
            'status'       => 'required|in:open,closed,completed',
            'max_students' => 'required|integer|min:1|max:12',
            'description'  => 'nullable|string|max:500',
            'schedules'    => 'nullable|array',
            'days'         => 'nullable|array',
            'time_slot'    => 'nullable|string|max:50',
        ], [
            'batch_name.required'   => 'Batch Name is required.',
            'batch_name.max'        => 'Batch Name cannot exceed 100 characters.',
            'start_date.required'   => 'Start Date is required.',
            'end_date.after_or_equal' => 'End Date must be on or after Start Date.',
            'curriculum.required'   => 'Curriculum is required.',
            'grade.required'        => 'Grade is required.',
            'subject.required'      => 'Subject is required.',
            'faculty_id.required'   => 'Please select a Faculty for this batch.',
            'faculty_id.exists'     => 'The selected Faculty does not exist.',
            'status.required'       => 'Status is required.',
            'status.in'             => 'Status must be Open or Closed.',
            'max_students.required' => 'Maximum number of students is required.',
            'max_students.min'      => 'Maximum students must be at least 1.',
            'max_students.max'      => 'Total number of students cannot exceed 12.',
        ]);

        $scheduleData = $this->processScheduleInputs($request);

        // Validate that batch schedules do not mutually overlap on the same day
        if (!empty($scheduleData['schedules'])) {
            $mutualConflict = Batch::validateMutualScheduleOverlaps($scheduleData['schedules']);
            if ($mutualConflict) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors([
                        'schedules' => "Cannot update batch: {$mutualConflict['message']}"
                    ]);
            }
        }

        // Validate that selected faculty has no overlapping schedule conflicts (excluding this batch)
        $faculty = Faculty::find($validated['faculty_id']);
        if ($faculty && !empty($scheduleData['schedules'])) {
            $facultyAvail = is_array($faculty->available_slots) ? $faculty->available_slots : [];
            foreach ($scheduleData['schedules'] as $sched) {
                if (!empty($facultyAvail)) {
                    $slotKey = "{$sched['day']}_{$sched['time_slot']}";
                    if (!in_array($slotKey, $facultyAvail)) {
                        $facultyName = $faculty->user->name ?? $faculty->faculty_code;
                        return redirect()->back()
                            ->withInput()
                            ->withErrors([
                                'schedules' => "Faculty {$facultyName} has marked {$sched['day']} ({$sched['time_slot']}) as Unavailable. Please choose only available slots."
                            ]);
                    }
                }

                $conflict = $faculty->hasScheduleConflict($sched['day'], $sched['time_slot'], $batch->id);
                if ($conflict) {
                    $facultyName = $faculty->user->name ?? $faculty->faculty_code;
                    return redirect()->back()
                        ->withInput()
                        ->withErrors([
                            'schedules' => "Faculty {$facultyName} cannot be assigned on {$sched['day']} ({$sched['time_slot']}): Time conflicts/overlaps with existing {$conflict['type']} '{$conflict['title']}' ({$conflict['time_slot']})."
                        ]);
                }
            }
        }

        $validated['days'] = $scheduleData['days'];
        $validated['time_slots'] = $scheduleData['time_slots'];
        $validated['schedules'] = $scheduleData['schedules'];

        $batch->update($validated);

        // When batch is marked completed, automatically remove Google Calendar event and daily notifications
        if ($validated['status'] === 'completed') {
            GoogleMeetService::cancelForBatch($batch);
        }

        // Sync relational batch_schedules
        $batch->batchSchedules()->delete();
        if (!empty($scheduleData['schedules'])) {
            foreach ($scheduleData['schedules'] as $sched) {
                $batch->batchSchedules()->create($sched);
            }
        }

        // Ensure persistent Google Meet link metadata stays in sync, then update Google Calendar schedule
        $existingMeetLink = $batch->googleMeetLink;
        if ($existingMeetLink && ($existingMeetLink->faculty_id != $batch->faculty_id || $existingMeetLink->subject != $batch->subject)) {
            $existingMeetLink->update([
                'faculty_id' => $batch->faculty_id,
                'subject'    => $batch->subject,
                'curriculum' => $batch->curriculum,
                'grade'      => $batch->grade,
            ]);
        }
        if ($validated['status'] !== 'completed') {
            \App\Services\GoogleMeetService::getOrCreateForBatch($batch, 12, null, auth()->id());
        }

        return redirect()->back()
                         ->with('success', "Batch {$batch->batch_code} updated successfully!");
    }

    /**
     * Update or toggle batch status (open, closed, completed).
     */
    public function toggleStatus(Request $request, $id)
    {
        $batch = Batch::findOrFail($id);
        $requestedStatus = $request->input('status');

        if ($requestedStatus && in_array($requestedStatus, ['open', 'closed', 'completed'])) {
            $newStatus = $requestedStatus;
        } else {
            $newStatus = $batch->status === 'open' ? 'closed' : 'open';
        }

        $batch->update(['status' => $newStatus]);
        $calMsg = '';

        // If batch status is turned to completed, automatically remove Google Calendar event and daily notifications
        if ($newStatus === 'completed') {
            $cancelRes = GoogleMeetService::cancelForBatch($batch);
            if (!empty($cancelRes['success'])) {
                $calMsg = ' Google Calendar event and daily reminders removed.';
            }
        }

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'status'  => $newStatus,
                'message' => "Batch status updated to " . ucfirst($newStatus) . ".{$calMsg}",
            ]);
        }

        return redirect()->back()
                         ->with('success', "Batch {$batch->batch_code} is now " . ucfirst($newStatus) . ".{$calMsg}");
    }

    /**
     * Remove the specified batch from storage.
     */
    public function destroy($id)
    {
        $batch = Batch::findOrFail($id);
        $batchCode = $batch->batch_code;

        // Clean up Google Calendar event so no orphaned alerts remain
        GoogleMeetService::cancelForBatch($batch);

        $batch->delete();

        return redirect()->route('admin.batches.index')
                         ->with('success', "Batch {$batchCode} deleted successfully!");
    }

    /**
     * Show batch details and enrolled students list.
     */
    public function show($id)
    {
        $batch = Batch::with([
            'faculty.user',
            'tuitionSubjects.studentDetail',
            'tuitionSubjects.application.studentDetail',
            'tuitionSubjects.extraHourAssignments',
        ])->findOrFail($id);

        // Fetch eligible tuition subjects with matching curriculum, grade, and subject who are not yet in this batch
        $eligibleStudents = TuitionSubject::with(['studentDetail', 'application.studentDetail'])
            ->where('curriculum', $batch->curriculum)
            ->where('grade', $batch->grade)
            ->where('subjects', $batch->subject)
            ->whereDoesntHave('batches', function ($q) use ($batch) {
                $q->where('batches.id', $batch->id);
            })
            ->get();

        return view('admin.batch.show', compact('batch', 'eligibleStudents'));
    }

    /**
     * Assign a tuition student to this batch.
     */
    public function assignStudent(Request $request, $id)
    {
        $batch = Batch::findOrFail($id);

        if ($batch->tuitionSubjects()->count() >= $batch->max_students) {
            return redirect()->back()->with('error', "Cannot add student. This batch has reached its maximum capacity of {$batch->max_students} students.");
        }

        $request->validate([
            'tuition_subject_id' => 'required|exists:tuition_subjects,id',
        ]);

        $tuitionSubject = TuitionSubject::findOrFail($request->input('tuition_subject_id'));

        $batch->tuitionSubjects()->syncWithoutDetaching([
            $tuitionSubject->id => [
                'student_detail_id' => $tuitionSubject->student_detail_id,
                'assigned_date'     => now(),
            ],
        ]);

        if ($batch->faculty_id && empty($tuitionSubject->faculty_id)) {
            $tuitionSubject->update(['faculty_id' => $batch->faculty_id]);
        }

        // Synchronize attendees with Google Calendar event so student has immediate Meet access
        try {
            \App\Services\GoogleMeetService::syncBatchAttendees($batch);
        } catch (\Throwable $e) {
            \Log::warning("Could not sync Google Meet attendees for batch {$batch->id}: " . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Student enrolled in batch and added to Google Meet classroom successfully!');
    }

    /**
     * Remove student from batch.
     */
    public function removeStudent($batchId, $tuitionSubjectId)
    {
        $batch = Batch::findOrFail($batchId);
        $batch->tuitionSubjects()->detach($tuitionSubjectId);

        // Synchronize attendees with Google Calendar event to revoke Meet access
        try {
            \App\Services\GoogleMeetService::syncBatchAttendees($batch);
        } catch (\Throwable $e) {
            \Log::warning("Could not sync Google Meet attendees after student removal for batch {$batch->id}: " . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Student removed from batch successfully.');
    }
}
