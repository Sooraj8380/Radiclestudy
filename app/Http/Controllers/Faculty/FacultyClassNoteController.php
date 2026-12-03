<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Faculty;
use App\Models\FacultyNote;
use App\Models\TuitionSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class FacultyClassNoteController extends Controller
{
    /**
     * Get the authenticated faculty profile.
     */
    protected function getFaculty(): ?Faculty
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }
        return Faculty::where('user_id', $user->id)->first();
    }

    /**
     * Display a listing of class notes uploaded by this faculty.
     */
    public function index(Request $request)
    {
        $faculty = $this->getFaculty();
        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Faculty profile not found.');
        }

        $query = FacultyNote::where('faculty_id', $faculty->id)
            ->with(['batch', 'tuitionSubject.studentDetail', 'studentDetail'])
            ->latest();

        // Active Target Tab (Defaults to 'batch')
        $targetType = $request->input('target_type', 'batch');
        if (!in_array($targetType, ['batch', 'tuition'])) {
            $targetType = 'batch';
        }
        $query->where('target_type', $targetType);

        // Batch Filter (when on batch tab)
        if ($targetType === 'batch' && $request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        // Student / Tuition Filter (when on tuition tab)
        if ($targetType === 'tuition' && $request->filled('tuition_subject_id')) {
            $query->where('tuition_subject_id', $request->tuition_subject_id);
        }

        // Type Filter
        if ($request->filled('type') && in_array($request->type, ['document', 'video', 'image', 'link'])) {
            $query->where('type', $request->type);
        }

        // Status Filter
        if ($request->filled('status') && in_array($request->status, ['active', 'inactive'])) {
            $query->where('status', $request->status);
        }

        // Search Filter
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('chapter', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('batch', function ($bq) use ($search) {
                      $bq->where('batch_code', 'like', "%{$search}%")
                         ->orWhere('batch_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('studentDetail', function ($sq) use ($search) {
                      $sq->where('student_name', 'like', "%{$search}%")
                         ->orWhere('enrollment_number', 'like', "%{$search}%");
                  });
            });
        }

        $notes = $query->paginate(12)->withQueryString();

        // Counters for quick stats tabs
        $baseCounter = FacultyNote::where('faculty_id', $faculty->id);
        $stats = [
            'total'     => (clone $baseCounter)->count(),
            'batches'   => (clone $baseCounter)->where('target_type', 'batch')->count(),
            'tuitions'  => (clone $baseCounter)->where('target_type', 'tuition')->count(),
            'documents' => (clone $baseCounter)->where('type', 'document')->count(),
            'videos'    => (clone $baseCounter)->where('type', 'video')->count(),
            'images'    => (clone $baseCounter)->where('type', 'image')->count(),
            'links'     => (clone $baseCounter)->where('type', 'link')->count(),
        ];

        // Dropdown sources for filters
        $batches = Batch::where('faculty_id', $faculty->id)->orderBy('batch_name')->get();
        $tuitions = TuitionSubject::where('faculty_id', $faculty->id)
            ->whereHas('studentDetail')
            ->with('studentDetail')
            ->get();

        return view('faculty.class_notes.index', compact('notes', 'stats', 'batches', 'tuitions', 'faculty', 'targetType'));
    }

    /**
     * Show the form for creating a new note.
     */
    public function create()
    {
        $faculty = $this->getFaculty();
        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Faculty profile not found.');
        }

        $batches = Batch::where('faculty_id', $faculty->id)
            ->withCount('tuitionSubjects')
            ->orderBy('batch_name')
            ->get();

        $tuitions = TuitionSubject::where('faculty_id', $faculty->id)
            ->whereHas('studentDetail')
            ->with('studentDetail')
            ->orderBy('id', 'desc')
            ->get();

        return view('faculty.class_notes.create', compact('batches', 'tuitions', 'faculty'));
    }

    /**
     * Store a newly created note in storage.
     */
    public function store(Request $request)
    {
        $faculty = $this->getFaculty();
        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Unauthorized.');
        }

        $validated = $request->validate([
            'target_type'        => 'required|in:batch,tuition',
            'batch_id'           => 'required_if:target_type,batch|nullable|exists:batches,id',
            'tuition_subject_id' => 'required_if:target_type,tuition|nullable|exists:tuition_subjects,id',
            'title'              => 'required|string|max:255',
            'chapter'            => 'nullable|string|max:255',
            'type'               => 'required|in:document,video,image,link',
            'file'               => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,webp,mp4|max:102400',
            'link_url'           => 'nullable|url|max:1000',
            'description'        => 'nullable|string',
            'status'             => 'required|in:active,inactive',
        ], [
            'batch_id.required_if'           => 'Please select a Batch for this note.',
            'tuition_subject_id.required_if' => 'Please select a 1-on-1 Tuition / Student for this note.',
            'title.required'                 => 'Title / Note topic is required.',
            'type.required'                  => 'Please select the material type.',
            'link_url.url'                   => 'Please enter a valid URL (e.g., https://...).',
        ]);

        // Validate type-specific requirements
        if ($validated['type'] === 'link' && empty($validated['link_url'])) {
            return back()->withInput()->withErrors(['link_url' => 'A valid URL link is required when type is "Link".']);
        }

        if (in_array($validated['type'], ['document', 'image']) && !$request->hasFile('file') && empty($validated['link_url'])) {
            return back()->withInput()->withErrors(['file' => 'Please upload a file or provide a link for this material.']);
        }

        if ($validated['type'] === 'video' && !$request->hasFile('file') && empty($validated['link_url'])) {
            return back()->withInput()->withErrors(['file' => 'Please upload a video file or provide a video URL (YouTube, Vimeo, Google Drive).']);
        }

        // Derive academic metadata and target foreign keys
        $batchId = null;
        $tuitionSubjectId = null;
        $studentDetailId = null;
        $curriculum = null;
        $grade = null;
        $subject = null;

        if ($validated['target_type'] === 'batch') {
            $batch = Batch::where('faculty_id', $faculty->id)->findOrFail($validated['batch_id']);
            $batchId = $batch->id;
            $curriculum = $batch->curriculum;
            $grade = $batch->grade;
            $subject = $batch->subject;
        } else {
            $tuition = TuitionSubject::where('faculty_id', $faculty->id)
                ->with('studentDetail')
                ->findOrFail($validated['tuition_subject_id']);
            $tuitionSubjectId = $tuition->id;
            $studentDetailId = $tuition->student_detail_id;
            $curriculum = $tuition->curriculum;
            $grade = $tuition->grade;
            $subject = $tuition->subjects;
        }

        // Handle file upload
        $filePath = null;
        $fileName = null;
        $fileExt = null;
        $fileSize = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $fileExt = strtolower($file->extension() ?: $file->getClientOriginalExtension());
            $bytes = $file->getSize();
            $fileSize = $this->formatBytes($bytes);

            $uploadDir = storage_path("app/private/uploads/faculty_notes/{$faculty->id}");
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }

            $storedName = 'note_' . time() . '_' . Str::random(8) . '.' . $fileExt;
            $file->move($uploadDir, $storedName);
            $filePath = "private/uploads/faculty_notes/{$faculty->id}/" . $storedName;
        }

        FacultyNote::create([
            'faculty_id'         => $faculty->id,
            'target_type'        => $validated['target_type'],
            'batch_id'           => $batchId,
            'tuition_subject_id' => $tuitionSubjectId,
            'student_detail_id'  => $studentDetailId,
            'curriculum'         => $curriculum,
            'grade'              => $grade,
            'subject'            => $subject,
            'title'              => $validated['title'],
            'chapter'            => $validated['chapter'] ?? null,
            'type'               => $validated['type'],
            'file_path'          => $filePath,
            'file_name'          => $fileName,
            'file_extension'     => $fileExt,
            'file_size'          => $fileSize,
            'link_url'           => $validated['link_url'] ?? null,
            'description'        => $validated['description'] ?? null,
            'status'             => $validated['status'],
        ]);

        return redirect()->route('faculty.class-notes.index')
            ->with('success', 'Class note uploaded and published successfully!');
    }

    /**
     * Show the form for editing the note.
     */
    public function edit($id)
    {
        $faculty = $this->getFaculty();
        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Unauthorized.');
        }

        $note = FacultyNote::where('faculty_id', $faculty->id)->findOrFail($id);

        $batches = Batch::where('faculty_id', $faculty->id)->orderBy('batch_name')->get();
        $tuitions = TuitionSubject::where('faculty_id', $faculty->id)
            ->whereHas('studentDetail')
            ->with('studentDetail')
            ->orderBy('id', 'desc')
            ->get();

        return view('faculty.class_notes.edit', compact('note', 'batches', 'tuitions', 'faculty'));
    }

    /**
     * Update the specified note in storage.
     */
    public function update(Request $request, $id)
    {
        $faculty = $this->getFaculty();
        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Unauthorized.');
        }

        $note = FacultyNote::where('faculty_id', $faculty->id)->findOrFail($id);

        $validated = $request->validate([
            'target_type'        => 'required|in:batch,tuition',
            'batch_id'           => 'required_if:target_type,batch|nullable|exists:batches,id',
            'tuition_subject_id' => 'required_if:target_type,tuition|nullable|exists:tuition_subjects,id',
            'title'              => 'required|string|max:255',
            'chapter'            => 'nullable|string|max:255',
            'type'               => 'required|in:document,video,image,link',
            'file'               => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,webp,mp4|max:102400',
            'link_url'           => 'nullable|url|max:1000',
            'description'        => 'nullable|string',
            'status'             => 'required|in:active,inactive',
        ]);

        if ($validated['type'] === 'link' && empty($validated['link_url']) && empty($note->link_url)) {
            return back()->withInput()->withErrors(['link_url' => 'A valid URL link is required for Link type.']);
        }

        // Derive academic metadata and target foreign keys
        $batchId = null;
        $tuitionSubjectId = null;
        $studentDetailId = null;
        $curriculum = null;
        $grade = null;
        $subject = null;

        if ($validated['target_type'] === 'batch') {
            $batch = Batch::where('faculty_id', $faculty->id)->findOrFail($validated['batch_id']);
            $batchId = $batch->id;
            $curriculum = $batch->curriculum;
            $grade = $batch->grade;
            $subject = $batch->subject;
        } else {
            $tuition = TuitionSubject::where('faculty_id', $faculty->id)
                ->with('studentDetail')
                ->findOrFail($validated['tuition_subject_id']);
            $tuitionSubjectId = $tuition->id;
            $studentDetailId = $tuition->student_detail_id;
            $curriculum = $tuition->curriculum;
            $grade = $tuition->grade;
            $subject = $tuition->subjects;
        }

        $data = [
            'target_type'        => $validated['target_type'],
            'batch_id'           => $batchId,
            'tuition_subject_id' => $tuitionSubjectId,
            'student_detail_id'  => $studentDetailId,
            'curriculum'         => $curriculum,
            'grade'              => $grade,
            'subject'            => $subject,
            'title'              => $validated['title'],
            'chapter'            => $validated['chapter'] ?? null,
            'type'               => $validated['type'],
            'link_url'           => $validated['link_url'] ?? null,
            'description'        => $validated['description'] ?? null,
            'status'             => $validated['status'],
        ];

        // Replace file if new file uploaded
        if ($request->hasFile('file')) {
            $note->deleteStoredFile();

            $file = $request->file('file');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_extension'] = strtolower($file->extension() ?: $file->getClientOriginalExtension());
            $data['file_size'] = $this->formatBytes($file->getSize());

            $uploadDir = storage_path("app/private/uploads/faculty_notes/{$faculty->id}");
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }

            $storedName = 'note_' . time() . '_' . Str::random(8) . '.' . $data['file_extension'];
            $file->move($uploadDir, $storedName);
            $data['file_path'] = "private/uploads/faculty_notes/{$faculty->id}/" . $storedName;
        }

        $note->update($data);

        return redirect()->route('faculty.class-notes.index')
            ->with('success', 'Class note updated successfully!');
    }

    /**
     * Delete the specified note.
     */
    public function destroy($id)
    {
        $faculty = $this->getFaculty();
        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Unauthorized.');
        }

        $note = FacultyNote::where('faculty_id', $faculty->id)->findOrFail($id);
        $note->deleteStoredFile();
        $note->delete();

        return redirect()->route('faculty.class-notes.index')
            ->with('success', 'Class note deleted successfully.');
    }

    /**
     * Preview the note file inline via authenticated faculty access.
     */
    public function preview($id)
    {
        $faculty = $this->getFaculty();
        if (!$faculty) {
            abort(403, 'Unauthorized.');
        }

        $note = FacultyNote::where('faculty_id', $faculty->id)->findOrFail($id);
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
     * Download the note file securely.
     */
    public function download($id)
    {
        $faculty = $this->getFaculty();
        if (!$faculty) {
            abort(403, 'Unauthorized.');
        }

        $note = FacultyNote::where('faculty_id', $faculty->id)->findOrFail($id);
        $filePath = $note->resolveStoredPath();

        if (!$filePath) {
            return back()->with('error', 'The requested file was not found or is unavailable.');
        }

        $downloadName = $note->file_name ?: basename($filePath);
        return response()->download($filePath, $downloadName);
    }

    /**
     * Helper to format file sizes in human-friendly units.
     */
    protected function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
