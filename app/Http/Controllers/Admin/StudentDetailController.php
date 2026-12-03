<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentDetail;
use App\Models\StudentAuth;
use App\Models\User;
use App\Models\TuitionSubject;
use App\Models\TuitionPayment;
use App\Models\Application;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;
use App\Services\Msg91EmailService;

class StudentDetailController extends Controller
{
    /**
     * Display listing of students.
     */
    public function index(Request $request)
    {
        $query = StudentDetail::with(['tuitionSubjects', 'tuitionPayments', 'studentAuth'])->latest();

        // Search Filter
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('enrollment_number', 'like', "%{$search}%")
                  ->orWhere('student_name', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%");
            });
        }

        // Student Type Filter (New Joinee vs Previous Student)
        if ($request->filled('student_type')) {
            $query->where('student_type', $request->input('student_type'));
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $students = $query->paginate(12)->withQueryString();

        $typeCounts = [
            'all'             => StudentDetail::count(),
            'new_joinee'       => StudentDetail::where('student_type', 'New Joinee')->count(),
            'previous_student' => StudentDetail::where('student_type', 'Previous Student')->count(),
        ];

        return view('admin.students.index', compact('students', 'typeCounts'));
    }

    /**
     * Display detailed profile of a single student.
     */
    public function show($id)
    {
        $student = StudentDetail::with([
            'studentAuth.user',
            'tuitionSubjects' => function ($q) {
                $q->latest();
            },
            'tuitionPayments' => function ($q) {
                $q->latest('paid_date');
            },
            'applications' => function ($q) {
                $q->latest();
            }
        ])->findOrFail($id);

        if (!$student->studentAuth) {
            $studentAuth = StudentAuth::createCredentialsForStudent($student);
            $student->setRelation('studentAuth', $studentAuth);
        }

        return view('admin.students.show', compact('student'));
    }

    /**
     * Display payment history of a specific student in a dedicated view.
     */
    public function paymentHistory($id)
    {
        $student = StudentDetail::with([
            'tuitionPayments' => function ($q) {
                $q->latest('paid_date');
            }
        ])->findOrFail($id);

        $payments = $student->tuitionPayments;

        $stats = [
            'total_amount'   => $payments->where('payment_status', 'paid')->sum('amount'),
            'paid_count'     => $payments->where('payment_status', 'paid')->count(),
            'pending_count'  => $payments->where('payment_status', 'pending')->count(),
            'overdue_count'  => $payments->where('payment_status', 'overdue')->count(),
        ];

        return view('admin.students.payment_history', compact('student', 'payments', 'stats'));
    }

    /**
     * Add a new tuition subject/course to an existing student profile.
     */
    public function addSubject(Request $request, $id)
    {
        $student = StudentDetail::findOrFail($id);

        $validated = $request->validate([
            'curriculum'  => 'required|string|max:255',
            'grade'       => 'required|string|max:255',
            'course_type' => 'nullable|string|max:255',
            'subjects'    => 'required|string',
            'monthly_fee' => 'nullable|numeric|min:0',
            'joined_date' => 'nullable|date',
            'status'      => 'required|string|in:active,completed,dropped',
        ]);

        $validated['joined_date'] = $validated['joined_date'] ?? now();

        $selectedSubjects = array_filter(array_map('trim', preg_split('/[,;\r\n]+/', $validated['subjects'])));
        if (empty($selectedSubjects)) {
            $selectedSubjects = [trim($validated['subjects'])];
        }

        foreach ($selectedSubjects as $subjName) {
            $student->tuitionSubjects()->create([
                'curriculum'  => $validated['curriculum'],
                'grade'       => $validated['grade'],
                'course_type' => $validated['course_type'] ?? null,
                'subjects'    => $subjName,
                'monthly_fee' => $validated['monthly_fee'] ?? 0,
                'joined_date' => $validated['joined_date'],
                'status'      => $validated['status'],
            ]);
        }

        return redirect()->back()->with('success', 'Tuition subject(s) added successfully for ' . $student->student_name . '!');
    }

    /**
     * Display student edit form with credentials view and editable details.
     */
    public function edit($id)
    {
        $student = StudentDetail::with(['studentAuth.user'])->findOrFail($id);

        if (!$student->studentAuth) {
            $studentAuth = StudentAuth::createCredentialsForStudent($student);
            $student->setRelation('studentAuth', $studentAuth);
        }

        return view('admin.students.edit', compact('student'));
    }

    /**
     * Update student details profile info and student_auth credentials.
     */
    public function update(Request $request, $id)
    {
        $student = StudentDetail::with('studentAuth.user')->findOrFail($id);

        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:50',
            'age'          => 'nullable|integer|min:1|max:120',
            'dob'          => 'nullable|date',
            'gender'       => 'nullable|string|max:20',
            'parent_name'  => 'nullable|string|max:255',
            'relationship' => 'nullable|string|max:50',
            'email'        => 'nullable|email|max:255',
            'location'     => 'nullable|string|max:255',
            'country'      => 'nullable|string|max:255',
            'timezone'     => 'nullable|string|max:255',
            'status'       => 'required|string|in:active,inactive,completed',
            'password'     => [
                'nullable',
                'string',
                'max:255',
                PasswordRule::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ]);

        // 1. Update Student Details
        $student->update([
            'student_name' => $validated['student_name'],
            'phone_number' => $validated['phone_number'] ?? null,
            'age'          => $validated['age'] ?? null,
            'dob'          => $validated['dob'] ?? null,
            'gender'       => $validated['gender'] ?? null,
            'parent_name'  => $validated['parent_name'] ?? null,
            'relationship' => $validated['relationship'] ?? null,
            'email'        => $validated['email'] ?? null,
            'location'     => $validated['location'] ?? null,
            'country'      => $validated['country'] ?? null,
            'timezone'     => $validated['timezone'] ?? null,
            'status'       => $validated['status'],
        ]);

        // 2. Ensure StudentAuth credentials exist
        $studentAuth = $student->studentAuth;
        if (!$studentAuth) {
            $studentAuth = StudentAuth::createCredentialsForStudent($student);
        }

        // 3. Update Credentials & Password in student_auth and users table (never persist plaintext)
        if ($request->filled('password')) {
            $newPassword = $request->input('password');
            $studentAuth->update([
                'password'       => Hash::make($newPassword),
                'plain_password' => null,
                'status'         => $validated['status'],
            ]);

            if ($studentAuth->user) {
                $studentAuth->user->update([
                    'password' => Hash::make($newPassword),
                    'name'     => $validated['student_name'],
                ]);
            }
        } else {
            $studentAuth->update([
                'status' => $validated['status'],
            ]);

            if ($studentAuth->user) {
                $studentAuth->user->update([
                    'name' => $validated['student_name'],
                ]);
            }
        }

        // 4. Update email on linked User if provided and not taken by another user
        if (!empty($validated['email']) && $studentAuth->user) {
            $newEmail = strtolower($validated['email']);
            if ($studentAuth->user->email !== $newEmail) {
                $exists = User::where('email', $newEmail)
                    ->where('id', '!=', $studentAuth->user->id)
                    ->exists();
                if (!$exists) {
                    $studentAuth->user->update(['email' => $newEmail]);
                }
            }
        }

        return redirect()->route('admin.students.show', $student->id)
            ->with('success', 'Student details and login credentials updated successfully!');
    }

    /**
     * Remove student record and linked user/auth.
     */
    public function destroy($id)
    {
        $student = StudentDetail::with('studentAuth.user')->findOrFail($id);

        if ($student->studentAuth && $student->studentAuth->user) {
            $student->studentAuth->user->delete();
        }

        $student->delete();

        return redirect()->route('admin.students.index')->with('success', 'Student record and login credentials deleted successfully.');
    }

    /**
     * Retrieve student basic details by Enrollment Number for Application autofill.
     */
    public function getByEnrollmentNumber(Request $request)
    {
        $rawNumber = trim((string) $request->input('enrollment_number'));
        if (empty($rawNumber)) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter an enrollment number.',
            ], 400);
        }

        // 1. Try finding student in StudentDetail first
        $student = StudentDetail::where('enrollment_number', $rawNumber)
            ->orWhere('enrollment_number', strtoupper($rawNumber))
            ->first();

        // If not found and input is numeric, try standard RSENR-xxxxxxx format
        if (!$student && preg_match('/^\d+$/', $rawNumber)) {
            $formatted = 'RSENR-' . str_pad($rawNumber, 7, '0', STR_PAD_LEFT);
            $student = StudentDetail::where('enrollment_number', $formatted)->first();
        }

        // 2. Also search if there is a previous application with this enrollment number
        $previousApp = null;
        if ($student) {
            $previousApp = Application::where('student_detail_id', $student->id)
                ->orWhere('enrollment_number', $student->enrollment_number)
                ->latest('id')
                ->first();
        } else {
            $previousApp = Application::where('enrollment_number', $rawNumber)
                ->orWhere('enrollment_number', strtoupper($rawNumber))
                ->latest('id')
                ->first();
        }

        if (!$student && !$previousApp) {
            return response()->json([
                'success' => false,
                'message' => 'No student found with that enrollment number.',
            ], 404);
        }

        $user = Auth::user();
        $isAdmin = $user && $user->isAdmin();
        $isOwningStudent = $user && $user->isStudent() && $student && (
            $student->studentAuth?->user_id === $user->id
            || strcasecmp((string) $student->email, (string) $user->email) === 0
        );

        // Public/unauthenticated requests receive only verification status without PII
        if (!$isAdmin && !$isOwningStudent) {
            return response()->json([
                'success'  => true,
                'verified' => true,
                'message'  => 'Enrollment number verified. Please complete your details below.',
                'student'  => null,
            ]);
        }

        $dobFormatted = '';
        $rawDob = $student->dob ?? $previousApp->dob ?? null;
        if ($rawDob) {
            try {
                $dobFormatted = Carbon::parse($rawDob)->format('Y-m-d');
            } catch (\Exception $e) {
                $dobFormatted = $rawDob;
            }
        }

        // Return ONLY student basic details (NOT subjects, curriculum, grade)
        $data = [
            'student_detail_id' => $student ? $student->id : ($previousApp->student_detail_id ?? null),
            'enrollment_number' => $student->enrollment_number ?? $previousApp->enrollment_number ?? $rawNumber,
            'student_name'      => $student->student_name ?? $previousApp->student_name ?? '',
            'dob'               => $dobFormatted,
            'age'               => $student->age ?? $previousApp->age ?? '',
            'gender'            => $student->gender ?? $previousApp->gender ?? '',
            'location'          => $student->location ?? $previousApp->location ?? '',
            'country'           => $student->country ?? $previousApp->country ?? '',
            'timezone'          => $student->timezone ?? $previousApp->timezone ?? '',
            'parent_name'       => $student->parent_name ?? $previousApp->parent_name ?? '',
            'relationship'      => $student->relationship ?? $previousApp->relationship ?? '',
            'phone_number'      => $student->phone_number ?? $previousApp->phone_number ?? '',
            'email'             => $student->email ?? $previousApp->email ?? '',
            'secondary_name'    => $previousApp->secondary_name ?? '',
            'secondary_phone'   => $previousApp->secondary_phone ?? '',
        ];

        return response()->json([
            'success' => true,
            'message' => 'Student details found.',
            'student' => $data,
        ]);
    }

    /**
     * Reset student's password to a fresh CSPRNG temporary password and email credentials.
     */
    public function resendCredentials($id)
    {
        $student = StudentDetail::with('studentAuth.user')->findOrFail($id);

        if (empty($student->email)) {
            return redirect()->back()->with('error', 'Student does not have an email address configured.');
        }

        $studentAuth = $student->studentAuth ?? StudentAuth::createCredentialsForStudent($student);

        // Always generate a fresh temporary password rather than storing or reading plaintext passwords
        $newPassword = $studentAuth->temporaryPlainPassword ?: StudentAuth::generateRandomPassword();
        if (!$studentAuth->temporaryPlainPassword) {
            $studentAuth->update([
                'password'       => Hash::make($newPassword),
                'plain_password' => null,
            ]);
            if ($studentAuth->user) {
                $studentAuth->user->update(['password' => Hash::make($newPassword)]);
            }
        }

        $emailService = app(Msg91EmailService::class);
        $result = $emailService->sendStudentCredentials(
            email: $student->email,
            name: $student->student_name ?: ($student->parent_name ?: 'Student'),
            username: $studentAuth->username,
            password: $newPassword
        );

        if ($result['success'] ?? false) {
            return redirect()->back()->with('success', 'Credentials email dispatched to ' . $student->email . ' successfully!');
        }

        $errorMsg = is_array($result['error'] ?? null) ? json_encode($result['error']) : ($result['error'] ?? 'Service returned an error');
        return redirect()->back()->with('warning', 'Could not send credentials email: ' . $errorMsg);
    }
}
