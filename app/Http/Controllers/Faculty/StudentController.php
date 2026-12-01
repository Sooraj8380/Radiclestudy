<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Faculty;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display a listing of students under this faculty's allotted batches or tuitions.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->first();

        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Faculty profile not found.');
        }

        $batchIds = Batch::where('faculty_id', $faculty->id)->pluck('id');

        $query = StudentDetail::where(function ($q) use ($batchIds, $faculty) {
            $q->whereHas('tuitionSubjects', function ($tq) use ($batchIds, $faculty) {
                $tq->where('faculty_id', $faculty->id)
                   ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
            });
        })->with(['tuitionSubjects' => function ($tq) use ($batchIds, $faculty) {
            $tq->where('faculty_id', $faculty->id)
               ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
        }, 'tuitionSubjects.batches' => function ($bq) use ($batchIds) {
            $bq->whereIn('batches.id', $batchIds);
        }]);

        // Search filter
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('enrollment_number', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $students = $query->latest()->paginate(10)->withQueryString();

        $statusCounts = [
            'all'      => StudentDetail::where(function ($q) use ($batchIds, $faculty) {
                $q->whereHas('tuitionSubjects', function ($tq) use ($batchIds, $faculty) {
                    $tq->where('faculty_id', $faculty->id)
                       ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
                });
            })->count(),
            'active'   => StudentDetail::where('status', 'active')->where(function ($q) use ($batchIds, $faculty) {
                $q->whereHas('tuitionSubjects', function ($tq) use ($batchIds, $faculty) {
                    $tq->where('faculty_id', $faculty->id)
                       ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
                });
            })->count(),
            'inactive' => StudentDetail::where('status', 'inactive')->where(function ($q) use ($batchIds, $faculty) {
                $q->whereHas('tuitionSubjects', function ($tq) use ($batchIds, $faculty) {
                    $tq->where('faculty_id', $faculty->id)
                       ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
                });
            })->count(),
        ];

        return view('faculty.students.index', compact('students', 'statusCounts', 'faculty'));
    }

    /**
     * Display the specified student's profile view page.
     */
    public function show($id)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $batchIds = Batch::where('faculty_id', $faculty->id)->pluck('id');

        // Verify the student belongs to this faculty's batches or tuitions
        $student = StudentDetail::where('id', $id)
            ->where(function ($q) use ($batchIds, $faculty) {
                $q->whereHas('tuitionSubjects', function ($tq) use ($batchIds, $faculty) {
                    $tq->where('faculty_id', $faculty->id)
                       ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
                });
            })
            ->with(['tuitionSubjects' => function ($tq) use ($batchIds, $faculty) {
                $tq->where('faculty_id', $faculty->id)
                   ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
            }, 'tuitionSubjects.batches'])
            ->firstOrFail();

        return view('faculty.students.show', compact('student', 'faculty'));
    }
}
