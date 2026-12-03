<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Curriculum;
use App\Models\DailyClassSession;
use App\Models\ExtraHourAssignment;
use App\Models\Faculty;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\TuitionSubject;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password as PasswordRule;
use App\Rules\GradeBelongsToCurriculum;
use App\Services\Msg91EmailService;

class FacultyController extends Controller
{
    /**
     * Display a listing of faculties with live search and pagination.
     */
    public function index(Request $request)
    {
        $query = Faculty::with('user')->latest();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('faculty_code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('qualification', 'like', "%{$search}%")
                  ->orWhere('experience', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $faculties = $query->paginate(10)->withQueryString();
        $curriculums = Curriculum::orderBy('name')->get();
        $grades = Grade::orderBy('name')->get();
        $subjects = Subject::orderBy('subject_name')->get();
        $nextFacultyCode = Faculty::generateFacultyCode();

        if ($request->ajax()) {
            return view('admin.faculty.partials.table_content', compact('faculties'))->render();
        }

        return view('admin.faculty.facultylist', compact('faculties', 'curriculums', 'grades', 'subjects', 'nextFacultyCode'));
    }

    /**
     * Show the form for creating a new faculty.
     */
    public function create()
    {
        $curriculums = Curriculum::orderBy('name')->get();
        $grades = collect();
        $subjects = collect();
        $nextFacultyCode = Faculty::generateFacultyCode();

        return view('admin.faculty.create', compact('curriculums', 'grades', 'subjects', 'nextFacultyCode'));
    }

    /**
     * Show the form for editing the specified faculty.
     */
    public function edit($id)
    {
        $faculty = Faculty::with('user')->findOrFail($id);
        $curriculums = Curriculum::orderBy('name')->get();

        $assignedCurrs = is_array($faculty->curriculums) && count($faculty->curriculums) > 0
            ? $faculty->curriculums
            : ($faculty->curriculum ? array_map('trim', explode(',', $faculty->curriculum)) : []);
        if (is_string($assignedCurrs)) {
            $assignedCurrs = array_filter(array_map('trim', explode(',', $assignedCurrs)));
        }

        $assignedGrades = is_array($faculty->grades) ? $faculty->grades : [];

        $gradesQuery = Grade::orderBy('name');
        if (!empty($assignedCurrs)) {
            $gradesQuery->where(function ($q) use ($assignedCurrs) {
                $q->whereIn('curriculum_id', Curriculum::whereIn('name', $assignedCurrs)->pluck('id'))
                  ->orWhereHas('curriculum', fn($cq) => $cq->whereIn('name', $assignedCurrs));
            });
            $grades = $gradesQuery->get();
        } else {
            $grades = collect();
        }

        $subjectsQuery = Subject::orderBy('subject_name');
        if (!empty($assignedCurrs) && !empty($assignedGrades)) {
            $subjectsQuery->where(function ($q) use ($assignedCurrs) {
                $q->whereIn('curriculum', $assignedCurrs)
                  ->orWhereHas('curriculum', fn($cq) => $cq->whereIn('name', $assignedCurrs));
            })->where(function ($q) use ($assignedGrades) {
                $q->whereIn('class', $assignedGrades)
                  ->orWhereHas('grade', fn($gq) => $gq->whereIn('name', $assignedGrades));
            });
            $subjects = $subjectsQuery->get();
        } else {
            $subjects = collect();
        }

        return view('admin.faculty.edit', compact('faculty', 'curriculums', 'grades', 'subjects'));
    }

    /**
     * Display the specified faculty details.
     */
    public function show($id)
    {
        $faculty = Faculty::with('user')->findOrFail($id);
        $batchIds = Batch::where('faculty_id', $faculty->id)->pluck('id');

        $studentsQuery = TuitionSubject::where(function ($q) use ($faculty, $batchIds) {
            $q->where('faculty_id', $faculty->id)
              ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
        });

        $totalStudentsCount = (clone $studentsQuery)->count();
        $activeStudentsCount = (clone $studentsQuery)->where('status', 'active')->count();
        $completedStudentsCount = (clone $studentsQuery)->where('status', 'completed')->count();
        $assignedBatchesCount = $batchIds->count();

        return view('admin.faculty.show', compact(
            'faculty',
            'totalStudentsCount',
            'activeStudentsCount',
            'completedStudentsCount',
            'assignedBatchesCount'
        ));
    }

    /**
     * Display the list of students under the specified faculty only.
     */
    public function students(Request $request, $id)
    {
        $faculty = Faculty::with('user')->findOrFail($id);
        $batchIds = Batch::where('faculty_id', $faculty->id)->pluck('id');

        $baseQuery = TuitionSubject::where(function ($q) use ($faculty, $batchIds) {
            $q->where('faculty_id', $faculty->id)
              ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
        });

        $totalCount = (clone $baseQuery)->count();
        $activeCount = (clone $baseQuery)->where('status', 'active')->count();
        $completedCount = (clone $baseQuery)->where('status', 'completed')->count();

        $query = (clone $baseQuery)->with(['studentDetail', 'application', 'batches'])->latest();

        if ($request->filled('status') && in_array($request->status, ['active', 'completed'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('curriculum', 'like', "%{$search}%")
                  ->orWhere('grade', 'like', "%{$search}%")
                  ->orWhere('subjects', 'like', "%{$search}%")
                  ->orWhere('course_type', 'like', "%{$search}%")
                  ->orWhereHas('studentDetail', function ($sq) use ($search) {
                      $sq->where('student_name', 'like', "%{$search}%")
                         ->orWhere('enrollment_number', 'like', "%{$search}%")
                         ->orWhere('phone_number', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('batches', function ($bq) use ($search) {
                      $bq->where('batch_code', 'like', "%{$search}%")
                         ->orWhere('batch_name', 'like', "%{$search}%");
                  });
            });
        }

        $tuitions = $query->paginate(15)->withQueryString();

        return view('admin.faculty.students', compact(
            'faculty',
            'tuitions',
            'totalCount',
            'activeCount',
            'completedCount'
        ));
    }

    /**
     * Store a newly created faculty in storage.
     */
    public function store(Request $request)
    {
        if ($request->has('curriculum') && !$request->has('curriculums')) {
            $curr = $request->input('curriculum');
            $request->merge([
                'curriculums' => is_array($curr) ? $curr : array_filter(array_map('trim', explode(',', (string) $curr)))
            ]);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'string', 'email', 'max:60', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'max:60',
                'confirmed',
                PasswordRule::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
            'phone' => ['required', 'string', 'max:15', 'regex:/^[0-9]+$/'],
            'address' => ['required', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:100'],
            'timezone' => ['nullable', 'string', 'max:100'],
            'qualification' => ['required', 'string', 'max:255'],
            'curriculums' => ['required', 'array', 'min:1'],
            'curriculums.*' => ['string', 'max:255'],
            'grades' => ['required', 'array', 'min:1'],
            'grades.*' => [
                'string',
                new GradeBelongsToCurriculum(fn() => $request->input('curriculums', $request->input('curriculum'))),
            ],
            'subjects' => ['required', 'array', 'min:1'],
            'subjects.*' => [
                'string',
                function ($attribute, $value, $fail) use ($request) {
                    $currs = $request->input('curriculums', $request->input('curriculum'));
                    if (is_string($currs)) {
                        $currs = array_filter(array_map('trim', explode(',', $currs)));
                    }
                    $grds = $request->input('grades', $request->input('grade'));
                    if (is_string($grds)) {
                        $grds = array_filter(array_map('trim', explode(',', $grds)));
                    }

                    if (empty($currs) || !is_array($currs)) {
                        $fail("Please select at least one curriculum before selecting subjects.");
                        return;
                    }

                    if (empty($grds) || !is_array($grds)) {
                        $fail("Please select at least one grade before selecting subjects.");
                        return;
                    }

                    $query = Subject::where('subject_name', $value);

                    $numericIds = array_values(array_filter($currs, 'is_numeric'));
                    $names = array_values(array_filter($currs, fn($v) => !is_numeric($v)));

                    $query->where(function ($q) use ($numericIds, $names) {
                        if (!empty($numericIds)) {
                            $q->whereIn('curriculum_id', $numericIds);
                        }
                        if (!empty($names)) {
                            if (!empty($numericIds)) {
                                $subQ = $q->orWhere(function ($subQ) use ($names) {
                                    $subQ->whereIn('curriculum', $names)
                                         ->orWhereHas('curriculum', fn($cq) => $cq->whereIn('name', $names));
                                });
                            } else {
                                $q->whereIn('curriculum', $names)
                                  ->orWhereHas('curriculum', fn($cq) => $cq->whereIn('name', $names));
                            }
                        }
                    });

                    $numericGradeIds = array_values(array_filter($grds, 'is_numeric'));
                    $gradeNames = array_values(array_filter($grds, fn($v) => !is_numeric($v)));

                    $query->where(function ($q) use ($numericGradeIds, $gradeNames) {
                        if (!empty($numericGradeIds)) {
                            $q->whereIn('grade_id', $numericGradeIds);
                        }
                        if (!empty($gradeNames)) {
                            if (!empty($numericGradeIds)) {
                                $q->orWhere(function ($subQ) use ($gradeNames) {
                                    $subQ->whereIn('class', $gradeNames)
                                         ->orWhereHas('grade', fn($gq) => $gq->whereIn('name', $gradeNames));
                                });
                            } else {
                                $q->whereIn('class', $gradeNames)
                                  ->orWhereHas('grade', fn($gq) => $gq->whereIn('name', $gradeNames));
                            }
                        }
                    });

                    if (!$query->exists()) {
                        $fail("The selected subject '{$value}' does not belong to the selected curriculum and grades.");
                    }
                },
            ],
            'experience' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
        ], [
            'name.required' => 'Faculty / Staff Name is required.',
            'name.max' => 'Faculty Full Name must not exceed 60 characters.',
            'email.required' => 'Authentication Email is strictly required for staff login.',
            'email.email' => 'Please enter a valid Authentication Email address.',
            'email.max' => 'Authentication Email must not exceed 60 characters.',
            'email.unique' => 'This Authentication Email is already registered with another account.',
            'password.required' => 'Authentication Password is required to create the staff login credentials.',
            'password.min' => 'Authentication Password must be at least 6 characters.',
            'password.max' => 'Authentication Password must not exceed 60 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'phone.required' => 'Phone Number is required.',
            'phone.max' => 'Phone Number must not exceed 15 digits.',
            'phone.regex' => 'Phone Number must contain only digits.',
            'address.required' => 'Address is required.',
            'address.max' => 'Address / Location must not exceed 120 characters.',
            'qualification.required' => 'Qualification is required.',
            'curriculums.required' => 'Please select at least one Curriculum.',
            'curriculums.min' => 'Please select at least one Curriculum.',
            'grades.required' => 'Please select at least one Grade.',
            'subjects.required' => 'Please select at least one Subject.',
            'experience.required' => 'Experience details are required.',
            'experience.max' => 'Experience details must not exceed 100 characters.',
            'status.required' => 'Status is required.',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => strtolower($request->email),
                'usertype' => 'faculty',
                'password' => Hash::make($request->password),
            ]);

            $facultyCode = Faculty::generateFacultyCode();
            $curriculumsList = is_array($request->curriculums) 
                ? $request->curriculums 
                : (is_array($request->curriculum) ? $request->curriculum : [$request->curriculum]);
            $curriculumsList = array_values(array_filter($curriculumsList));

            Faculty::create([
                'user_id' => $user->id,
                'faculty_code' => $facultyCode,
                'phone' => $request->phone,
                'address' => $request->address,
                'country' => $request->country,
                'timezone' => $request->timezone,
                'qualification' => $request->qualification,
                'curriculum' => implode(', ', $curriculumsList),
                'curriculums' => $curriculumsList,
                'grades' => $request->grades,
                'subjects' => $request->subjects,
                'experience' => $request->experience,
                'status' => $request->status,
            ]);
        });

        // Dispatch MSG91 credentials email to the newly created faculty
        try {
            $emailService = app(Msg91EmailService::class);
            $emailService->sendFacultyCredentials(
                email: strtolower($request->email),
                name: $request->name,
                password: $request->password
            );
        } catch (\Throwable $e) {
            Log::error('Failed to send credentials email to faculty: ' . $e->getMessage(), [
                'faculty_email' => $request->email,
                'exception'     => $e,
            ]);
        }

        return redirect()->route('admin.faculty.index')
            ->with('success', 'Faculty account created successfully! Credentials sent to ' . $request->email);
    }

    /**
     * Update the specified faculty in storage.
     */
    public function update(Request $request, $id)
    {
        $faculty = Faculty::with('user')->findOrFail($id);
        $user = $faculty->user;

        if ($request->has('curriculum') && !$request->has('curriculums')) {
            $curr = $request->input('curriculum');
            $request->merge([
                'curriculums' => is_array($curr) ? $curr : array_filter(array_map('trim', explode(',', (string) $curr)))
            ]);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'string', 'email', 'max:60', 'unique:users,email,' . $user->id],
            'password' => [
                'nullable',
                'string',
                'max:60',
                'confirmed',
                PasswordRule::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
            'phone' => ['required', 'string', 'max:15', 'regex:/^[0-9]+$/'],
            'address' => ['required', 'string', 'max:120'],
            'country' => ['nullable', 'string', 'max:100'],
            'timezone' => ['nullable', 'string', 'max:100'],
            'qualification' => ['required', 'string', 'max:255'],
            'curriculums' => ['required', 'array', 'min:1'],
            'curriculums.*' => ['string', 'max:255'],
            'grades' => ['required', 'array', 'min:1'],
            'grades.*' => [
                'string',
                new GradeBelongsToCurriculum(fn() => $request->input('curriculums', $request->input('curriculum'))),
            ],
            'subjects' => ['required', 'array', 'min:1'],
            'subjects.*' => [
                'string',
                function ($attribute, $value, $fail) use ($request) {
                    $currs = $request->input('curriculums', $request->input('curriculum'));
                    if (is_string($currs)) {
                        $currs = array_filter(array_map('trim', explode(',', $currs)));
                    }
                    $grds = $request->input('grades', $request->input('grade'));
                    if (is_string($grds)) {
                        $grds = array_filter(array_map('trim', explode(',', $grds)));
                    }

                    if (empty($currs) || !is_array($currs)) {
                        $fail("Please select at least one curriculum before selecting subjects.");
                        return;
                    }

                    if (empty($grds) || !is_array($grds)) {
                        $fail("Please select at least one grade before selecting subjects.");
                        return;
                    }

                    $query = Subject::where('subject_name', $value);

                    $numericIds = array_values(array_filter($currs, 'is_numeric'));
                    $names = array_values(array_filter($currs, fn($v) => !is_numeric($v)));

                    $query->where(function ($q) use ($numericIds, $names) {
                        if (!empty($numericIds)) {
                            $q->whereIn('curriculum_id', $numericIds);
                        }
                        if (!empty($names)) {
                            if (!empty($numericIds)) {
                                $q->orWhere(function ($subQ) use ($names) {
                                    $subQ->whereIn('curriculum', $names)
                                         ->orWhereHas('curriculum', fn($cq) => $cq->whereIn('name', $names));
                                });
                            } else {
                                $q->whereIn('curriculum', $names)
                                  ->orWhereHas('curriculum', fn($cq) => $cq->whereIn('name', $names));
                            }
                        }
                    });

                    $numericGradeIds = array_values(array_filter($grds, 'is_numeric'));
                    $gradeNames = array_values(array_filter($grds, fn($v) => !is_numeric($v)));

                    $query->where(function ($q) use ($numericGradeIds, $gradeNames) {
                        if (!empty($numericGradeIds)) {
                            $q->whereIn('grade_id', $numericGradeIds);
                        }
                        if (!empty($gradeNames)) {
                            if (!empty($numericGradeIds)) {
                                $q->orWhere(function ($subQ) use ($gradeNames) {
                                    $subQ->whereIn('class', $gradeNames)
                                         ->orWhereHas('grade', fn($gq) => $gq->whereIn('name', $gradeNames));
                                });
                            } else {
                                $q->whereIn('class', $gradeNames)
                                  ->orWhereHas('grade', fn($gq) => $gq->whereIn('name', $gradeNames));
                            }
                        }
                    });

                    if (!$query->exists()) {
                        $fail("The selected subject '{$value}' does not belong to the selected curriculum and grades.");
                    }
                },
            ],
            'experience' => ['required', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
        ], [
            'name.required' => 'Faculty Name is required.',
            'name.max' => 'Faculty Full Name must not exceed 60 characters.',
            'email.required' => 'Authentication Email is required.',
            'email.email' => 'Please enter a valid Authentication Email address.',
            'email.max' => 'Authentication Email must not exceed 60 characters.',
            'email.unique' => 'This Email Address is already registered to another user.',
            'password.min' => 'Authentication Password must be at least 6 characters.',
            'password.max' => 'Authentication Password must not exceed 60 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'phone.required' => 'Phone Number is required.',
            'phone.max' => 'Phone Number must not exceed 15 digits.',
            'phone.regex' => 'Phone Number must contain only digits.',
            'address.required' => 'Address is required.',
            'address.max' => 'Address / Location must not exceed 120 characters.',
            'qualification.required' => 'Qualification is required.',
            'curriculums.required' => 'Please select at least one Curriculum.',
            'curriculums.min' => 'Please select at least one Curriculum.',
            'grades.required' => 'Please select at least one Grade.',
            'subjects.required' => 'Please select at least one Subject.',
            'experience.required' => 'Experience details are required.',
            'experience.max' => 'Experience details must not exceed 100 characters.',
            'status.required' => 'Status is required.',
        ]);

        DB::transaction(function () use ($request, $faculty, $user) {
            $userPayload = [
                'name' => $request->name,
                'email' => strtolower($request->email),
            ];

            if ($request->filled('password')) {
                $userPayload['password'] = Hash::make($request->password);
            }

            $user->update($userPayload);

            $curriculumsList = is_array($request->curriculums) 
                ? $request->curriculums 
                : (is_array($request->curriculum) ? $request->curriculum : [$request->curriculum]);
            $curriculumsList = array_values(array_filter($curriculumsList));

            $faculty->update([
                'phone' => $request->phone,
                'address' => $request->address,
                'country' => $request->country,
                'timezone' => $request->timezone,
                'qualification' => $request->qualification,
                'curriculum' => implode(', ', $curriculumsList),
                'curriculums' => $curriculumsList,
                'grades' => $request->grades,
                'subjects' => $request->subjects,
                'experience' => $request->experience,
                'status' => $request->status,
            ]);
        });

        return redirect()->route('admin.faculty.index')
            ->with('success', 'Faculty details updated successfully!');
    }

    /**
     * Toggle faculty active/inactive status.
     */
    public function toggleStatus($id)
    {
        $faculty = Faculty::findOrFail($id);
        $faculty->status = ($faculty->status === 'active') ? 'inactive' : 'active';
        $faculty->save();

        return redirect()->route('admin.faculty.index')
            ->with('success', "Faculty '{$faculty->faculty_code}' status updated to " . ucfirst($faculty->status) . "!");
    }

    /**
     * Remove the specified faculty from storage.
     */
    public function destroy($id)
    {
        $faculty = Faculty::with('user')->findOrFail($id);

        DB::transaction(function () use ($faculty) {
            if ($faculty->user) {
                $faculty->user->delete(); // Deleting user automatically cascades to faculty
            } else {
                $faculty->delete();
            }
        });

        return redirect()->route('admin.faculty.index')
            ->with('success', 'Faculty deleted successfully!');
    }

    /**
     * Return faculties for a given curriculum, grade, and subject via JSON.
     */
    public function getFacultiesBySubject(Request $request)
    {
        $curriculum = $request->input('curriculum');
        $grade = $request->input('grade');
        $subject = $request->input('subject');

        if (empty($subject)) {
            return response()->json([]);
        }

        $faculties = collect();
        if (!empty($curriculum) && !empty($grade)) {
            $faculties = Faculty::getMatchingFaculties($curriculum, $grade, $subject);
        }

        // Fallback: if no strict match for curriculum/grade, match all staff qualified for this subject
        if ($faculties->isEmpty()) {
            $faculties = Faculty::getMatchingFaculties(null, null, $subject);
        }

        $isAdmin = auth()->check() && auth()->user()->isAdmin();

        $result = $faculties->map(function ($f) use ($isAdmin) {
            $item = [
                'id'            => $f->id,
                'name'          => $f->user?->name ?? 'Faculty #' . $f->id,
                'faculty_code'  => $f->faculty_code,
                'qualification' => $f->qualification,
            ];
            if ($isAdmin) {
                $item['phone'] = $f->phone;
            }
            return $item;
        });

        return response()->json($result);
    }

    /**
     * Display the dedicated Staff Timing & Schedule Calendar page.
     */
    public function schedule(Request $request, $id)
    {
        $faculty = Faculty::with(['user', 'batches.batchSchedules', 'tuitionSubjects.studentDetail', 'tuitionSubjects.tuitionSchedules'])->findOrFail($id);
        
        $schedulesData = $faculty->getAllOccupiedSchedules();
        
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $timeSlots = Batch::getTimeSlots();
        $commonHours = Batch::getCommonHours();
        $overlapMap = $schedulesData['overlap_map'] ?? [];

        $batchesList = Batch::with(['batchSchedules', 'tuitionSubjects.studentDetail'])
            ->where('faculty_id', $faculty->id)
            ->where('status', '!=', 'cancelled')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'batches_page')
            ->withQueryString();

        $individualTuitions = TuitionSubject::with(['studentDetail', 'tuitionSchedules'])
            ->where('faculty_id', $faculty->id)
            ->where('status', 'active')
            ->whereDoesntHave('batches')
            ->orderBy('id', 'desc')
            ->paginate(10, ['*'], 'tuitions_page')
            ->withQueryString();

        $demoClassesList = \App\Models\EnquiryDemoClass::with('enquiry')
            ->where('faculty_id', $faculty->id)
            ->where('status', '!=', 'cancelled')
            ->orderBy('demo_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->paginate(10, ['*'], 'demos_page')
            ->withQueryString();

        $totalTeachingHours = count($schedulesData['list']);
        $batchTeachingHours = collect($schedulesData['list'])->where('type', 'batch')->count();
        $oneToOneTeachingHours = collect($schedulesData['list'])->where('type', 'one_to_one')->count();
        $demoTeachingHours = collect($schedulesData['list'])->where('type', 'demo_class')->count();

        $availableSlots = is_array($faculty->available_slots) ? $faculty->available_slots : [];
        $totalAvailableHours = count($availableSlots);

        return view('admin.faculty.schedule', compact(
            'faculty',
            'schedulesData',
            'days',
            'timeSlots',
            'commonHours',
            'overlapMap',
            'batchesList',
            'individualTuitions',
            'demoClassesList',
            'totalTeachingHours',
            'batchTeachingHours',
            'oneToOneTeachingHours',
            'demoTeachingHours',
            'availableSlots',
            'totalAvailableHours'
        ));
    }

    /**
     * Toggle or update single slot availability for a faculty member.
     */
    public function toggleSlotAvailability(Request $request, $id)
    {
        $faculty = Faculty::findOrFail($id);

        $validated = $request->validate([
            'slot_key'  => 'required|string',
            'status'    => 'nullable|string|in:available,unavailable,toggle',
        ]);

        $slotKey = trim($validated['slot_key']);
        $desiredStatus = $validated['status'] ?? 'toggle';

        // Check if slot has an overlap conflict with active classes
        $parts = explode('_', $slotKey, 2);
        if (count($parts) === 2) {
            $day = $parts[0];
            $slot = $parts[1];
            $conflict = $faculty->hasScheduleConflict($day, $slot);
            if ($conflict && in_array($desiredStatus, ['available', 'toggle'])) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot mark as Available: Conflicts with {$conflict['title']} ({$conflict['time_slot']}).",
                ], 422);
            }
        }

        $currentSlots = is_array($faculty->available_slots) ? $faculty->available_slots : [];
        $isCurrentlyAvailable = in_array($slotKey, $currentSlots);

        if ($desiredStatus === 'available') {
            if (!$isCurrentlyAvailable) {
                $currentSlots[] = $slotKey;
            }
            $newStatus = 'available';
        } elseif ($desiredStatus === 'unavailable') {
            $currentSlots = array_values(array_filter($currentSlots, fn($s) => $s !== $slotKey));
            $newStatus = 'unavailable';
        } else {
            // Toggle
            if ($isCurrentlyAvailable) {
                $currentSlots = array_values(array_filter($currentSlots, fn($s) => $s !== $slotKey));
                $newStatus = 'unavailable';
            } else {
                $currentSlots[] = $slotKey;
                $newStatus = 'available';
            }
        }

        $currentSlots = array_values(array_unique($currentSlots));
        $faculty->available_slots = $currentSlots;
        $faculty->save();

        return response()->json([
            'success'         => true,
            'slot_key'        => $slotKey,
            'status'          => $newStatus,
            'total_available' => count($currentSlots),
            'message'         => $newStatus === 'available' ? 'Slot marked as Available.' : 'Slot marked as Unavailable.',
            'available_slots' => $currentSlots,
        ]);
    }

    /**
     * Bulk update availability slots for a faculty member.
     */
    public function updateBulkAvailability(Request $request, $id)
    {
        $faculty = Faculty::findOrFail($id);

        $validated = $request->validate([
            'action' => 'required|string|in:mark_all,clear_all,set_slots',
            'slots'  => 'nullable|array',
            'slots.*' => 'string',
        ]);

        if ($validated['action'] === 'clear_all') {
            $faculty->available_slots = [];
        } elseif ($validated['action'] === 'set_slots') {
            $rawSlots = $validated['slots'] ?? [];
            $filteredSlots = [];
            foreach ($rawSlots as $sKey) {
                $parts = explode('_', $sKey, 2);
                if (count($parts) === 2) {
                    if (!$faculty->hasScheduleConflict($parts[0], $parts[1])) {
                        $filteredSlots[] = $sKey;
                    }
                } else {
                    $filteredSlots[] = $sKey;
                }
            }
            $faculty->available_slots = array_values(array_unique($filteredSlots));
        }

        $faculty->save();

        return response()->json([
            'success'         => true,
            'total_available' => count($faculty->available_slots ?? []),
            'available_slots' => $faculty->available_slots ?? [],
            'message'         => 'Faculty availability schedule updated successfully.',
        ]);
    }

    /**
     * Display Faculty Attendance & Working Hours summary page.
     */
    public function attendanceHours(Request $request, $id)
    {
        $faculty = Faculty::with('user')->findOrFail($id);

        // --- Date range / preset ---
        $dateFrom = $request->query('date_from');
        $dateTo   = $request->query('date_to');
        $preset   = $request->query('preset', 'all_time');

        if (!$dateFrom || !$dateTo) {
            switch ($preset) {
                case 'this_week':
                    $dateFrom = Carbon::now()->startOfWeek()->format('Y-m-d');
                    $dateTo   = Carbon::now()->endOfWeek()->format('Y-m-d');
                    break;
                case 'this_month':
                    $dateFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
                    $dateTo   = Carbon::now()->endOfMonth()->format('Y-m-d');
                    break;
                case 'last_month':
                    $dateFrom = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
                    $dateTo   = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d');
                    break;
                default: // all_time
                    $dateFrom = '2020-01-01';
                    $dateTo   = Carbon::today()->format('Y-m-d');
                    $preset   = 'all_time';
            }
        }

        // --- 1. Committed weekly hours from active schedules ---
        $schedulesData  = $faculty->getAllOccupiedSchedules();
        $committedSlots = $schedulesData['list'];
        $committedHours = collect($committedSlots)->sum(function ($slot) {
            return self::calcHours($slot['start_time'] ?? '', $slot['end_time'] ?? '');
        });

        // --- 2. Base query for DailyClassSessions in date range ---
        $baseQ = DailyClassSession::where('faculty_id', $faculty->id)
            ->whereDate('session_date', '>=', $dateFrom)
            ->whereDate('session_date', '<=', $dateTo);

        // --- 3. Conducted sessions (attendance marked OR completed) ---
        $conductedQ = (clone $baseQ)->where(function ($q) {
            $q->where('attendance_taken', true)->orWhere('status', 'completed');
        });

        $totalConducted    = (clone $conductedQ)->count();
        $batchConducted    = (clone $conductedQ)->where('class_type', 'batch')->count();
        $oneToOneConducted = (clone $conductedQ)->where('class_type', 'one_to_one')->count();
        $demoConducted     = (clone $conductedQ)->where('class_type', 'demo_class')->count();
        $extraConducted    = (clone $conductedQ)->where('is_extra_hour', true)->count();

        // --- 4. Actual hours worked (from time fields) ---
        $conductedSessions = (clone $conductedQ)->get(['start_time', 'end_time', 'class_type', 'is_extra_hour']);
        $totalHours     = round($conductedSessions->sum(fn($s) => self::calcHours($s->start_time, $s->end_time)), 2);
        $batchHours     = round($conductedSessions->where('class_type', 'batch')->sum(fn($s) => self::calcHours($s->start_time, $s->end_time)), 2);
        $oneToOneHours  = round($conductedSessions->where('class_type', 'one_to_one')->sum(fn($s) => self::calcHours($s->start_time, $s->end_time)), 2);
        $demoHours      = round($conductedSessions->where('class_type', 'demo_class')->sum(fn($s) => self::calcHours($s->start_time, $s->end_time)), 2);
        $extraHours     = round($conductedSessions->where('is_extra_hour', true)->sum(fn($s) => self::calcHours($s->start_time, $s->end_time)), 2);
        $regularHours   = round($totalHours - $extraHours, 2);

        // --- 5. Cancelled sessions ---
        $cancelledCount    = (clone $baseQ)->where('status', 'cancelled')->count();
        $rescheduledCount  = (clone $baseQ)->where('status', 'cancelled')->whereNotNull('rescheduled_to_session_id')->count();
        $pendingReschedule = $cancelledCount - $rescheduledCount;

        // --- 6. Total non-cancelled sessions ---
        $totalSessions = (clone $baseQ)->where('status', '!=', 'cancelled')->count();

        // --- 7. Extra hour assignments ---
        $extraAssignments   = ExtraHourAssignment::where('faculty_id', $faculty->id)
            ->with(['studentDetail', 'tuitionSubject'])
            ->orderByDesc('created_at')
            ->get();
        $totalExtraAssigned = $extraAssignments->sum('total_hours');

        // --- 8. Month-wise summary ---
        $monthlyData = DailyClassSession::where('faculty_id', $faculty->id)
            ->whereDate('session_date', '>=', $dateFrom)
            ->whereDate('session_date', '<=', $dateTo)
            ->selectRaw("
                DATE_FORMAT(session_date, '%Y-%m') as month,
                COUNT(*) as total_sessions,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN attendance_taken = 1 OR status = 'completed' THEN 1 ELSE 0 END) as conducted,
                SUM(CASE WHEN is_extra_hour = 1 AND (attendance_taken = 1 OR status = 'completed') THEN 1 ELSE 0 END) as extra_conducted
            ")
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->get();

        $activeTab = $request->query('tab', 'batch');

        // --- 9. Batch breakdown ---
        $batchBreakdown = Batch::with(['batchSchedules'])
            ->where('faculty_id', $faculty->id)
            ->withCount(['dailyClassSessions as conducted_count' => function ($q) use ($dateFrom, $dateTo) {
                $q->where(function ($sq) {
                    $sq->where('attendance_taken', true)->orWhere('status', 'completed');
                })
                ->whereDate('session_date', '>=', $dateFrom)
                ->whereDate('session_date', '<=', $dateTo);
            }])
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'batch_page')
            ->withQueryString()
            ->appends(['tab' => 'batch']);

        // --- 10. 1-on-1 tuition breakdown ---
        $tuitionBreakdown = TuitionSubject::with(['studentDetail'])
            ->where('faculty_id', $faculty->id)
            ->withCount(['dailyClassSessions as conducted_count' => function ($q) use ($dateFrom, $dateTo) {
                $q->where(function ($sq) {
                    $sq->where('attendance_taken', true)->orWhere('status', 'completed');
                })
                ->whereDate('session_date', '>=', $dateFrom)
                ->whereDate('session_date', '<=', $dateTo);
            }])
            ->whereDoesntHave('batches')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'tuition_page')
            ->withQueryString()
            ->appends(['tab' => 'tuition']);

        return view('admin.faculty.attendance_hours', compact(
            'faculty', 'dateFrom', 'dateTo', 'preset', 'activeTab',
            'committedHours',
            'totalConducted', 'batchConducted', 'oneToOneConducted', 'demoConducted', 'extraConducted',
            'totalHours', 'batchHours', 'oneToOneHours', 'demoHours', 'extraHours', 'regularHours',
            'cancelledCount', 'rescheduledCount', 'pendingReschedule',
            'totalSessions',
            'extraAssignments', 'totalExtraAssigned',
            'monthlyData', 'batchBreakdown', 'tuitionBreakdown'
        ));
    }

    /**
     * Helper: Compute hours difference between two HH:MM time strings.
     */
    private static function calcHours(?string $start, ?string $end): float
    {
        if (!$start || !$end) {
            return 0.0;
        }
        try {
            $s    = Carbon::createFromFormat('H:i', substr(trim($start), 0, 5));
            $e    = Carbon::createFromFormat('H:i', substr(trim($end), 0, 5));
            $mins = $s->diffInMinutes($e);
            return $mins > 0 ? round($mins / 60, 2) : 0.0;
        } catch (\Throwable $ex) {
            return 0.0;
        }
    }

    /**
     * JSON API to fetch faculty occupied schedules for dynamic calendar/slot picker.
     */
    public function getFacultyScheduleJson(Request $request, $id)
    {
        $faculty = Faculty::with('user')->find($id);

        if (!$faculty) {
            return response()->json([
                'success' => false,
                'message' => 'Faculty not found',
            ], 404);
        }

        $excludeBatchId = $request->query('exclude_batch_id') ? (int) $request->query('exclude_batch_id') : null;
        $excludeTuitionId = $request->query('exclude_tuition_id') ? (int) $request->query('exclude_tuition_id') : null;

        // Keep occupied_map / overlap_map strictly for recurring classes (batch & 1-on-1);
        // upcoming one-time demos are returned separately in demo_classes & demo_overlap_map.
        $schedulesData = $faculty->getAllOccupiedSchedules($excludeBatchId, $excludeTuitionId, null, false);
        $facultyTz = \App\Services\TimezoneService::normalizeTimezone($faculty->timezone, $faculty->country);

        $demoClasses = \App\Models\EnquiryDemoClass::with('enquiry:id,student_name,status')
            ->upcoming()
            ->where('faculty_id', $faculty->id)
            ->get(['id', 'enquiry_id', 'demo_date', 'time_slot', 'start_time', 'end_time', 'subject', 'status'])
            ->filter(fn($dc) => $dc->isActiveUpcoming($facultyTz))
            ->values()
            ->map(function ($dc) {
                return [
                    'id'           => $dc->id,
                    'enquiry_id'   => $dc->enquiry_id,
                    'student_name' => $dc->enquiry?->student_name ?? 'Student',
                    'demo_date'    => $dc->demo_date ? \Carbon\Carbon::parse($dc->demo_date)->format('Y-m-d') : '',
                    'time_slot'    => $dc->time_slot,
                    'start_time'   => $dc->start_time,
                    'end_time'     => $dc->end_time,
                    'subject'      => $dc->subject,
                ];
            });

        return response()->json([
            'success'          => true,
            'faculty'          => [
                'id'            => $faculty->id,
                'name'          => $faculty->user?->name ?? $faculty->faculty_code,
                'faculty_code'  => $faculty->faculty_code,
                'qualification' => $faculty->qualification,
            ],
            'occupied'         => $schedulesData['list'],
            'occupied_map'     => (object) $schedulesData['map'],
            'overlap_map'      => (object) ($schedulesData['overlap_map'] ?? []),
            'demo_overlap_map' => (object) ($schedulesData['demo_overlap_map'] ?? []),
            'available_slots'  => $faculty->available_slots ?? [],
            'demo_classes'     => $demoClasses,
        ]);
    }
}
