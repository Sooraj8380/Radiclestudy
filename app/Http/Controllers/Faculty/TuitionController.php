<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Faculty;
use App\Models\TuitionSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TuitionController extends Controller
{
    /**
     * Display a listing of tuition courses assigned to this faculty.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->first();

        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Faculty profile not found.');
        }

        $batchIds = Batch::where('faculty_id', $faculty->id)->pluck('id');

        $query = TuitionSubject::where(function ($q) use ($faculty, $batchIds) {
            $q->where('faculty_id', $faculty->id)
              ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
        })->with([
            'studentDetail',
            'application.studentDetail',
            'googleMeetLink',
            'batches' => function ($bq) use ($batchIds) {
                $bq->whereIn('batches.id', $batchIds)->with('googleMeetLink');
            }
        ]);

        // Search Filter
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('subjects', 'like', "%{$search}%")
                  ->orWhere('curriculum', 'like', "%{$search}%")
                  ->orWhere('grade', 'like', "%{$search}%")
                  ->orWhereHas('studentDetail', function ($sq) use ($search) {
                      $sq->where('student_name', 'like', "%{$search}%")
                         ->orWhere('enrollment_number', 'like', "%{$search}%");
                  });
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Curriculum Filter
        if ($request->filled('curriculum')) {
            $query->where('curriculum', $request->input('curriculum'));
        }

        $tuitions = $query->latest()->paginate(15)->withQueryString();

        $statusCounts = [
            'all'       => TuitionSubject::where(function ($q) use ($faculty, $batchIds) {
                $q->where('faculty_id', $faculty->id)
                  ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
            })->count(),
            'active'    => TuitionSubject::where('status', 'active')->where(function ($q) use ($faculty, $batchIds) {
                $q->where('faculty_id', $faculty->id)
                  ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
            })->count(),
            'completed' => TuitionSubject::where('status', 'completed')->where(function ($q) use ($faculty, $batchIds) {
                $q->where('faculty_id', $faculty->id)
                  ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
            })->count(),
        ];

        return view('faculty.tuitions.index', compact('tuitions', 'statusCounts', 'faculty'));
    }
}
