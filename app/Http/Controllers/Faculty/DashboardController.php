<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Faculty;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;

class DashboardController extends Controller
{
    /**
     * Show Faculty Dashboard with metrics, allotted batches, and students.
     */
    public function index()
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->first();

        $stats = [
            'total_batches'   => 0,
            'open_batches'    => 0,
            'total_students'   => 0,
            'total_tuitions'  => 0,
        ];

        $recentBatches = collect();
        $recentStudents = collect();

        if ($faculty) {
            $batchIds = Batch::where('faculty_id', $faculty->id)->pluck('id');

            $stats['total_batches']  = Batch::where('faculty_id', $faculty->id)->count();
            $stats['open_batches']   = Batch::where('faculty_id', $faculty->id)->where('status', 'open')->count();
            
            $stats['total_tuitions'] = TuitionSubject::where(function ($q) use ($faculty, $batchIds) {
                $q->where('faculty_id', $faculty->id)
                  ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
            })->count();

            $stats['active_tuitions'] = TuitionSubject::where('status', 'active')->where(function ($q) use ($faculty, $batchIds) {
                $q->where('faculty_id', $faculty->id)
                  ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
            })->count();

            $stats['completed_tuitions'] = TuitionSubject::where('status', 'completed')->where(function ($q) use ($faculty, $batchIds) {
                $q->where('faculty_id', $faculty->id)
                  ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
            })->count();

            $stats['total_students'] = StudentDetail::where(function ($q) use ($batchIds, $faculty) {
                $q->whereHas('tuitionSubjects', function ($tq) use ($batchIds, $faculty) {
                    $tq->where('faculty_id', $faculty->id)
                       ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
                });
            })->count();

            $recentBatches = Batch::where('faculty_id', $faculty->id)
                ->with(['googleMeetLink'])
                ->withCount('tuitionSubjects')
                ->latest()
                ->take(5)
                ->get();

            $recentStudents = StudentDetail::where(function ($q) use ($batchIds, $faculty) {
                $q->whereHas('tuitionSubjects', function ($tq) use ($batchIds, $faculty) {
                    $tq->where('faculty_id', $faculty->id)
                       ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
                });
            })->with(['tuitionSubjects' => function ($tq) use ($batchIds, $faculty) {
                $tq->where('faculty_id', $faculty->id)
                   ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
            }])
            ->latest()
            ->take(5)
            ->get();

            $facultyMeetLinks = \App\Models\GoogleMeetLink::where('faculty_id', $faculty->id)
                ->with(['batch', 'studentDetail'])
                ->latest()
                ->take(6)
                ->get();
        } else {
            $facultyMeetLinks = collect();
        }

        return view('faculty.dashboard', compact('user', 'faculty', 'stats', 'recentBatches', 'recentStudents', 'facultyMeetLinks'));
    }

    /**
     * Show Faculty Profile Page.
     */
    public function profile()
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->first();

        $stats = [
            'total_batches'  => 0,
            'total_students' => 0,
            'total_tuitions' => 0,
            'total_meetings' => 0,
        ];

        $facultyMeetLinks = collect();

        if ($faculty) {
            $batchIds = Batch::where('faculty_id', $faculty->id)->pluck('id');
            $stats['total_batches']  = Batch::where('faculty_id', $faculty->id)->count();
            $stats['total_students'] = StudentDetail::where(function ($q) use ($batchIds, $faculty) {
                $q->whereHas('tuitionSubjects', function ($tq) use ($batchIds, $faculty) {
                    $tq->where('faculty_id', $faculty->id)
                       ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
                });
            })->count();
            $stats['total_tuitions'] = TuitionSubject::where(function ($q) use ($faculty, $batchIds) {
                $q->where('faculty_id', $faculty->id)
                   ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
            })->count();
            $stats['total_meetings'] = \App\Models\GoogleMeetLink::where('faculty_id', $faculty->id)->count();

            $facultyMeetLinks = \App\Models\GoogleMeetLink::where('faculty_id', $faculty->id)
                ->with(['batch', 'studentDetail'])
                ->latest()
                ->get();
        }

        return view('faculty.profile', compact('user', 'faculty', 'stats', 'facultyMeetLinks'));
    }

    /**
     * Update Faculty Profile & Login Details.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->first();

        $request->validate([
            'phone'         => ['required', 'string', 'max:20'],
            'address'       => ['required', 'string'],
            'country'       => ['nullable', 'string', 'max:100'],
            'timezone'      => ['nullable', 'string', 'max:100'],
            'qualification' => ['required', 'string', 'max:255'],
            'experience'    => ['required', 'string', 'max:255'],
            'password'      => [
                'nullable',
                'string',
                'max:60',
                'confirmed',
                PasswordRule::min(8)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ], [
            'phone.required'         => 'Phone number is required.',
            'address.required'       => 'Address is required.',
            'qualification.required' => 'Qualification is required.',
            'experience.required'    => 'Experience is required.',
            'password.min'           => 'New password must be at least 6 characters long.',
            'password.confirmed'     => 'Password confirmation does not match.',
        ]);

        if ($faculty) {
            $faculty->update([
                'phone'         => $request->phone,
                'address'       => $request->address,
                'country'       => $request->country,
                'timezone'      => $request->timezone,
                'qualification' => $request->qualification,
                'experience'    => $request->experience,
            ]);
        }

        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('faculty.profile')->with('success', 'Profile updated successfully!');
    }
}
