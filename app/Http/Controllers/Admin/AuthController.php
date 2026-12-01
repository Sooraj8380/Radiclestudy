<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curriculum;
use App\Models\Faculty;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\User;
use App\Models\StudentAuth;
use App\Models\StudentDetail;
use App\Models\Application;
use App\Models\Batch;
use App\Models\Enquiry;
use App\Models\TuitionPayment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show registration form.
     */
    public function register()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration.
     */
    public function registerStore(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                PasswordRule::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => strtolower($request->email),
            'usertype' => 'admin',
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return $this->redirectBasedOnRole($user, 'Registration successful! Welcome to your dashboard.');
    }

    /**
     * Redirect user to their respective dashboard based on usertype.
     */
    protected function redirectBasedOnRole($user, string $statusMessage = '')
    {
        if ($user->isAdmin()) {
            $routeName = 'admin.dashboard';
        } elseif ($user->isFaculty()) {
            $routeName = 'faculty.dashboard';
        } elseif ($user->isStudent()) {
            $routeName = 'student.dashboard';
        } else {
            $routeName = 'dashboard';
        }

        // Clear any mismatched intended URL to prevent 403 or wrong role redirects
        $intended = session()->get('url.intended');
        if ($intended) {
            if ($user->isFaculty() && !str_contains($intended, '/faculty')) {
                session()->forget('url.intended');
            } elseif ($user->isAdmin() && !str_contains($intended, '/admin')) {
                session()->forget('url.intended');
            } elseif ($user->isStudent() && !str_contains($intended, '/student')) {
                session()->forget('url.intended');
            }
        }

        $redirect = redirect()->intended(route($routeName));
        if (!empty($statusMessage)) {
            $redirect->with('status', $statusMessage);
        }

        return $redirect;
    }

    /**
     * Show login form for Admin and Faculty staff.
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Handle Admin and Faculty staff login.
     */
    public function loginStore(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ]);
        }

        $credentials = [
            'email'    => strtolower($request->input('email')),
            'password' => $request->input('password'),
        ];
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // If user is a student, do not allow login via staff portal
            if ($user->isStudent()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('student.login')->withErrors([
                    'login' => 'You are registered as a Student. Please sign in here through the Student Portal.',
                ]);
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return $this->redirectBasedOnRole($user, 'Welcome back, ' . $user->name . '!');
        }

        RateLimiter::hit($throttleKey);

        return back()->withErrors([
            'email' => 'The provided credentials do not match our staff records.',
        ])->onlyInput('email');
    }

    /**
     * Show separate dedicated Student Portal login form.
     */
    public function studentLogin()
    {
        return view('auth.student_login');
    }

    /**
     * Handle separate Student Portal login (using Student Login ID / Enrollment Number or Email).
     */
    public function studentLoginStore(Request $request)
    {
        $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = trim($request->input('login'));
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        $throttleKey = Str::transliterate('student_' . Str::lower($loginInput) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'login' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => ceil($seconds / 60),
                ]),
            ]);
        }

        $authenticated = false;

        // 1. Check if login matches Student Login ID (username in student_auth)
        $studentAuth = StudentAuth::where('username', $loginInput)
            ->orWhere('username', strtoupper($loginInput))
            ->orWhere('username', strtolower($loginInput))
            ->first();

        if ($studentAuth && $studentAuth->user) {
            if (Auth::attempt(['id' => $studentAuth->user_id, 'password' => $password], $remember)) {
                $authenticated = true;
            }
        }

        // 2. Check if login matches Student enrollment number in student_details
        if (!$authenticated) {
            $studentDetail = StudentDetail::where('enrollment_number', $loginInput)
                ->orWhere('enrollment_number', strtoupper($loginInput))
                ->first();

            if ($studentDetail) {
                $authRecord = $studentDetail->studentAuth ?? StudentAuth::createCredentialsForStudent($studentDetail);
                if ($authRecord && $authRecord->user) {
                    if (Auth::attempt(['id' => $authRecord->user_id, 'password' => $password], $remember)) {
                        $authenticated = true;
                    }
                }
            }
        }

        // 3. Fallback: check if login matches email of a student
        if (!$authenticated) {
            $userByEmail = User::where('email', strtolower($loginInput))->where('usertype', 'student')->first();
            if ($userByEmail) {
                if (Auth::attempt(['id' => $userByEmail->id, 'password' => $password], $remember)) {
                    $authenticated = true;
                }
            }
        }

        // If authenticated, ensure the user is indeed a student
        if ($authenticated) {
            $user = Auth::user();

            if (!$user->isStudent()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'email' => 'This login portal is exclusively for students. Staff members should sign in here.',
                ]);
            }

            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return redirect()->route('student.dashboard')->with('status', 'Welcome to your student portal, ' . $user->name . '!');
        }

        RateLimiter::hit($throttleKey);

        return back()->withErrors([
            'login' => 'Invalid Student Login ID or Password. Please check your credentials.',
        ])->onlyInput('login');
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        $isStudent = false;
        if (Auth::check()) {
            $user = Auth::user();
            $isStudent = ($user->isStudent() || $user->usertype === 'student');
        }

        if (!$isStudent && ($request->is('student*') || str_contains($request->headers->get('referer', ''), '/student/'))) {
            $isStudent = true;
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isStudent) {
            return redirect()->route('student.login')->with('status', 'You have been logged out safely.');
        }

        return redirect()->route('login')->with('status', 'You have been logged out safely.');
    }

    /**
     * Handle dedicated student logout.
     */
    public function studentLogout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login')->with('status', 'You have been logged out safely.');
    }

    /**
     * Show forgot password form.
     */
    public function showForgotPasswordForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Send password reset link email.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    /**
     * Show password reset form.
     */
    public function showResetPasswordForm(Request $request, string $token = null)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    /**
     * Handle password reset.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'confirmed',
                PasswordRule::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    /**
     * Redirect authenticated user to role-specific dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isFaculty()) {
            return redirect()->route('faculty.dashboard');
        }

        if ($user->isStudent()) {
            return redirect()->route('student.dashboard');
        }

        return redirect()->route('student.dashboard');
    }

    /**
     * Show Admin Dashboard.
     */
    public function adminDashboard()
    {
        $user = Auth::user();

        // Key counts & system metrics
        $stats = [
            'student_count'              => StudentDetail::count(),
            'faculty_count'              => Faculty::count(),
            'active_faculty_count'       => Faculty::where('status', 'active')->count(),
            'application_count'          => Application::count(),
            'pending_application_count'  => Application::where('status', 'pending')->count(),
            'approved_application_count' => Application::whereIn('status', ['approved', 'admitted', 'joined'])->count(),
            'enquiry_count'              => Enquiry::count(),
            'open_enquiry_count'         => Enquiry::whereNotIn('status', ['converted', 'closed', 'lost'])->count(),
            'batch_count'                => Batch::count(),
            'active_batch_count'         => Batch::where('status', 'active')->count(),
            'curriculum_count'           => Curriculum::count(),
            'grade_count'                => Grade::count(),
            'subject_count'              => Subject::count(),
            'total_revenue'              => (float) TuitionPayment::where('payment_status', 'paid')->sum('amount'),
            'month_revenue'              => (float) TuitionPayment::where('payment_status', 'paid')
                ->where(function ($q) {
                    $q->whereMonth('paid_date', Carbon::now()->month)->whereYear('paid_date', Carbon::now()->year)
                      ->orWhere(function ($q2) {
                          $q2->whereNull('paid_date')->whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year);
                      });
                })->sum('amount'),
        ];

        // 6-Month Trend Data for ApexCharts
        $months = [];
        $monthlyApplications = [];
        $monthlyStudents = [];
        $monthlyRevenue = [];

        for ($i = 5; $i >= 0; $i--) {
            $dt = Carbon::now()->subMonths($i);
            $m = $dt->month;
            $y = $dt->year;

            $months[] = $dt->format('M');
            $monthlyApplications[] = Application::whereMonth('created_at', $m)->whereYear('created_at', $y)->count();
            $monthlyStudents[] = StudentDetail::whereMonth('created_at', $m)->whereYear('created_at', $y)->count();
            $monthlyRevenue[] = (float) TuitionPayment::where('payment_status', 'paid')
                ->where(function ($q) use ($m, $y) {
                    $q->where(function ($q1) use ($m, $y) {
                        $q1->whereMonth('paid_date', $m)->whereYear('paid_date', $y);
                    })->orWhere(function ($q2) use ($m, $y) {
                        $q2->whereNull('paid_date')->whereMonth('created_at', $m)->whereYear('created_at', $y);
                    });
                })->sum('amount');
        }

        $chartData = [
            'months'       => $months,
            'applications' => $monthlyApplications,
            'students'     => $monthlyStudents,
            'revenue'      => $monthlyRevenue,
        ];

        // Curriculum distribution breakdown
        $curriculums = Curriculum::all();
        $curriculumDistribution = [];
        foreach ($curriculums as $c) {
            $count = Application::where('curriculum', $c->name)->count();
            $curriculumDistribution[] = [
                'name'  => $c->name,
                'count' => $count,
            ];
        }

        // Recent operational activities
        $recentApplications = Application::latest()->take(6)->get();
        $recentEnquiries    = Enquiry::latest()->take(6)->get();
        $recentStudents     = StudentDetail::latest()->take(6)->get();
        $recentPayments     = TuitionPayment::with('studentDetail')->latest()->take(6)->get();
        $activeBatches      = Batch::with(['faculty.user'])->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'user',
            'stats',
            'chartData',
            'curriculumDistribution',
            'recentApplications',
            'recentEnquiries',
            'recentStudents',
            'recentPayments',
            'activeBatches'
        ));
    }

    /**
     * Show Faculty Dashboard.
     */
    public function facultyDashboard()
    {
        return redirect()->route('faculty.dashboard');
    }

    /**
     * Show Student Dashboard.
     */
    public function studentDashboard()
    {
        $user = Auth::user();

        $studentDetail = StudentDetail::whereHas('studentAuth', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->orWhere('email', $user->email)
          ->with(['tuitionSubjects.batches', 'tuitionPayments'])
          ->first();

        return view('students.dashboard', compact('user', 'studentDetail'));
    }
}
