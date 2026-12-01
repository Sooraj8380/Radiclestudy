<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BatchController extends Controller
{
    /**
     * Display a listing of batches allotted to this logged-in faculty only.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->first();

        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Faculty profile not found.');
        }

        $query = Batch::where('faculty_id', $faculty->id)
            ->withCount('tuitionSubjects')
            ->latest();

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

        // Status Filter
        if ($request->filled('status')) {
            $status = $request->input('status');
            if (in_array($status, ['open', 'closed'])) {
                $query->where('status', $status);
            }
        }

        $batches = $query->paginate(10)->withQueryString();

        $statusCounts = [
            'all'    => Batch::where('faculty_id', $faculty->id)->count(),
            'open'   => Batch::where('faculty_id', $faculty->id)->where('status', 'open')->count(),
            'closed' => Batch::where('faculty_id', $faculty->id)->where('status', 'closed')->count(),
        ];

        return view('faculty.batches.index', compact('batches', 'statusCounts', 'faculty'));
    }

    /**
     * Display the specified batch details and its enrolled students.
     */
    public function show($id)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        // Ensure this batch belongs to this faculty only
        $batch = Batch::where('faculty_id', $faculty->id)
            ->with(['googleMeetLink', 'tuitionSubjects.studentDetail', 'tuitionSubjects.application'])
            ->findOrFail($id);

        return view('faculty.batches.show', compact('batch', 'faculty'));
    }
}
