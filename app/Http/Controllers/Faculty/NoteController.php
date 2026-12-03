<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Curriculum;
use App\Models\Faculty;
use App\Models\Grade;
use App\Models\Note;
use App\Models\Subject;
use App\Models\TuitionSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
    /**
     * Build scoped study-material query and filter dropdown collections for a faculty member.
     */
    protected function resolveFacultyScope(Faculty $faculty): array
    {
        $profileCurrs = is_array($faculty->curriculums) ? $faculty->curriculums :
            ($faculty->curriculum ? array_map('trim', explode(',', $faculty->curriculum)) : []);
        $batchCurrs = Batch::where('faculty_id', $faculty->id)->pluck('curriculum')->filter()->toArray();
        $tuitionCurrs = TuitionSubject::where('faculty_id', $faculty->id)->pluck('curriculum')->filter()->toArray();
        $allCurrs = array_values(array_unique(array_filter(array_merge($profileCurrs, $batchCurrs, $tuitionCurrs))));

        $profileGrades = is_array($faculty->grades) ? $faculty->grades :
            (is_string($faculty->grades) ? (json_decode($faculty->grades, true) ?: array_map('trim', explode(',', $faculty->grades))) : []);
        $batchGrades = Batch::where('faculty_id', $faculty->id)->pluck('grade')->filter()->toArray();
        $tuitionGrades = TuitionSubject::where('faculty_id', $faculty->id)->pluck('grade')->filter()->toArray();
        $allGrades = array_values(array_unique(array_filter(array_merge($profileGrades, $batchGrades, $tuitionGrades))));

        $profileSubjects = is_array($faculty->subjects) ? $faculty->subjects :
            (is_string($faculty->subjects) ? (json_decode($faculty->subjects, true) ?: array_map('trim', explode(',', $faculty->subjects))) : []);
        $batchSubjects = Batch::where('faculty_id', $faculty->id)->pluck('subject')->filter()->toArray();
        $tuitionSubjects = TuitionSubject::where('faculty_id', $faculty->id)->pluck('subjects')->filter()->toArray();
        $allSubjects = array_values(array_unique(array_filter(array_merge($profileSubjects, $batchSubjects, $tuitionSubjects))));

        $curriculumsQuery = Curriculum::query();
        if (!empty($allCurrs)) {
            $curriculumsQuery->where(function ($q) use ($allCurrs) {
                $q->whereIn('name', $allCurrs)
                  ->orWhereIn('id', array_filter($allCurrs, 'is_numeric'));
            });
        }
        $curriculums = $curriculumsQuery->orderBy('name')->get();
        $curriculumIds = $curriculums->pluck('id')->toArray();

        $gradesQuery = Grade::query();
        if (!empty($allGrades)) {
            $gradesQuery->where(function ($q) use ($allGrades) {
                $q->whereIn('name', $allGrades)
                  ->orWhereIn('id', array_filter($allGrades, 'is_numeric'));
            });
        }
        if (!empty($curriculumIds)) {
            $gradesQuery->whereIn('curriculum_id', $curriculumIds);
        }
        $grades = $gradesQuery->orderBy('name')->get();
        $gradeIds = $grades->pluck('id')->toArray();

        $subjectsQuery = Subject::query();
        if (!empty($allSubjects)) {
            $subjectsQuery->where(function ($q) use ($allSubjects) {
                $q->whereIn('subject_name', $allSubjects)
                  ->orWhereIn('id', array_filter($allSubjects, 'is_numeric'));
            });
        }
        if (!empty($curriculumIds)) {
            $subjectsQuery->whereIn('curriculum_id', $curriculumIds);
        }
        if (!empty($gradeIds)) {
            $subjectsQuery->whereIn('grade_id', $gradeIds);
        }
        $subjects = $subjectsQuery->orderBy('subject_name')->get();
        $subjectIds = $subjects->pluck('id')->toArray();

        $hasAssignments = (!empty($allCurrs) || !empty($allGrades) || !empty($allSubjects));

        $baseQuery = Note::with(['curriculum', 'grade', 'subject'])->active();
        if ($hasAssignments) {
            $baseQuery->where(function ($q) use ($curriculumIds, $gradeIds, $subjectIds) {
                if (!empty($curriculumIds)) {
                    $q->whereIn('curriculum_id', $curriculumIds);
                }
                if (!empty($gradeIds)) {
                    $q->whereIn('grade_id', $gradeIds);
                }
                if (!empty($subjectIds)) {
                    $q->whereIn('subject_id', $subjectIds);
                }
            });
        } else {
            $baseQuery->whereRaw('1 = 0');
        }

        return compact('curriculums', 'grades', 'subjects', 'hasAssignments', 'baseQuery');
    }

    /**
     * Display notes and study materials scoped strictly to the logged-in faculty's curriculum, grade, and subjects.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->first();

        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Faculty profile not found.');
        }

        $scope = $this->resolveFacultyScope($faculty);
        $curriculums = $scope['curriculums'];
        $grades = $scope['grades'];
        $subjects = $scope['subjects'];
        $hasAssignments = $scope['hasAssignments'];
        $baseQuery = $scope['baseQuery'];

        // Metrics for Quick Tabs
        $typeCounts = [
            'all'      => (clone $baseQuery)->count(),
            'document' => (clone $baseQuery)->where('type', 'document')->count(),
            'video'    => (clone $baseQuery)->where('type', 'video')->count(),
            'image'    => (clone $baseQuery)->where('type', 'image')->count(),
            'link'     => (clone $baseQuery)->where('type', 'link')->count(),
        ];

        // 6. Request Specific Filters
        $query = clone $baseQuery;

        if ($request->filled('type') && in_array($request->type, ['document', 'video', 'image', 'link'])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('curriculum_id')) {
            $query->where('curriculum_id', $request->curriculum_id);
        }

        if ($request->filled('grade_id')) {
            $query->where('grade_id', $request->grade_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('chapter', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('subject', fn($sq) => $sq->where('subject_name', 'like', "%{$search}%"));
            });
        }

        $notes = $query->latest()->paginate(12)->withQueryString();

        return view('faculty.notes.index', compact(
            'notes',
            'curriculums',
            'grades',
            'subjects',
            'typeCounts',
            'faculty',
            'hasAssignments'
        ));
    }

    /**
     * Resolve a note strictly within the logged-in faculty's assigned scope.
     */
    protected function findScopedNoteOrFail($id): Note
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->first();

        if (!$faculty) {
            abort(403, 'Unauthorized access.');
        }

        $scope = $this->resolveFacultyScope($faculty);

        return $scope['baseQuery']->findOrFail($id);
    }

    /**
     * Preview note file inline within the faculty's assigned scope.
     */
    public function preview($id)
    {
        $note = $this->findScopedNoteOrFail($id);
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
     * Download note file safely within the faculty's assigned scope.
     */
    public function download($id)
    {
        $note = $this->findScopedNoteOrFail($id);
        $filePath = $note->resolveStoredPath();

        if (!$filePath) {
            return back()->with('error', 'The requested file was not found or is unavailable.');
        }

        $downloadName = $note->file_name ?: basename($filePath);

        return response()->download($filePath, $downloadName);
    }
}
