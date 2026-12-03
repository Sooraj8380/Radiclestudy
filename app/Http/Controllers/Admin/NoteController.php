<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curriculum;
use App\Models\Grade;
use App\Models\Note;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NoteController extends Controller
{
    /**
     * Display a listing of notes with cascading filters, search, and pagination.
     */
    public function index(Request $request)
    {
        $query = Note::with(['curriculum', 'grade', 'subject'])->latest();

        // Keyword search
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('chapter', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('subject', function ($sq) use ($search) {
                      $sq->where('subject_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('curriculum', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('grade', function ($gq) use ($search) {
                      $gq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Curriculum
        if ($request->filled('curriculum_id')) {
            $query->where('curriculum_id', $request->input('curriculum_id'));
        }

        // Filter by Grade
        if ($request->filled('grade_id')) {
            $query->where('grade_id', $request->input('grade_id'));
        }

        // Filter by Subject
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->input('subject_id'));
        }

        // Filter by Type
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        // Filter by Status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $notes = $query->paginate(15)->withQueryString();

        // Statistics
        $totalNotesCount = Note::count();
        $docCount = Note::where('type', 'document')->count();
        $videoCount = Note::where('type', 'video')->count();
        $imageCount = Note::where('type', 'image')->count();
        $linkCount = Note::where('type', 'link')->count();

        // Dropdown data
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get();

        if ($request->ajax()) {
            return view('admin.notes.partials.table_content', compact('notes'))->render();
        }

        return view('admin.notes.index', compact(
            'notes',
            'curriculums',
            'grades',
            'subjects',
            'totalNotesCount',
            'docCount',
            'videoCount',
            'imageCount',
            'linkCount'
        ));
    }

    /**
     * Show the form for creating a new note.
     */
    public function create()
    {
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get();

        return view('admin.notes.create', compact('curriculums', 'grades', 'subjects'));
    }

    /**
     * Store a newly created note in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'curriculum_id' => 'required|exists:curriculums,id',
            'grade_id'      => 'required|exists:grades,id',
            'subject_id'    => 'required|exists:subjects,id',
            'title'         => 'required|string|max:255',
            'chapter'       => 'nullable|string|max:255',
            'type'          => 'required|in:document,video,image,link',
            'file'          => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,webp,mp4|max:102400',
            'link_url'      => 'nullable|url|max:1000',
            'description'   => 'nullable|string',
            'status'        => 'required|in:active,inactive',
        ], [
            'curriculum_id.required' => 'Please select a Curriculum.',
            'grade_id.required'      => 'Please select a Grade.',
            'subject_id.required'    => 'Please select a Subject.',
            'title.required'         => 'Content name / Title is required.',
            'type.required'          => 'Please select the material type.',
            'link_url.url'           => 'Please enter a valid URL (e.g. https://...).',
        ]);

        // Specific requirements depending on type
        if ($request->input('type') === 'link' && empty($request->input('link_url'))) {
            return back()->withInput()->withErrors(['link_url' => 'A valid Link / URL is required when material type is "Link".']);
        }

        if (in_array($request->input('type'), ['document', 'image']) && !$request->hasFile('file') && empty($request->input('link_url'))) {
            return back()->withInput()->withErrors(['file' => 'Please upload a file or provide a link for this material.']);
        }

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

            $uploadDir = storage_path("app/private/uploads/notes/{$validated['curriculum_id']}/{$validated['grade_id']}");
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }

            $storedName = 'note_' . time() . '_' . Str::random(10) . '.' . $fileExt;
            $file->move($uploadDir, $storedName);
            $filePath = "private/uploads/notes/{$validated['curriculum_id']}/{$validated['grade_id']}/" . $storedName;
        }

        Note::create([
            'curriculum_id'   => $validated['curriculum_id'],
            'grade_id'        => $validated['grade_id'],
            'subject_id'      => $validated['subject_id'],
            'title'           => $validated['title'],
            'chapter'         => $validated['chapter'] ?? null,
            'type'            => $validated['type'],
            'file_path'       => $filePath,
            'file_name'       => $fileName,
            'file_extension'  => $fileExt,
            'file_size'       => $fileSize,
            'link_url'        => $validated['link_url'] ?? null,
            'description'     => $validated['description'] ?? null,
            'status'          => $validated['status'],
        ]);

        return redirect()->route('admin.notes.index')
            ->with('success', 'Note / Material added successfully!');
    }

    /**
     * Show the form for editing the specified note.
     */
    public function edit($id)
    {
        $note = Note::findOrFail($id);
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::where('curriculum_id', $note->curriculum_id)->orderBy('name', 'asc')->get();
        $subjects = Subject::where('curriculum_id', $note->curriculum_id)
            ->where('grade_id', $note->grade_id)
            ->orderBy('subject_name', 'asc')
            ->get();

        return view('admin.notes.edit', compact('note', 'curriculums', 'grades', 'subjects'));
    }

    /**
     * Update the specified note in storage.
     */
    public function update(Request $request, $id)
    {
        $note = Note::findOrFail($id);

        $validated = $request->validate([
            'curriculum_id' => 'required|exists:curriculums,id',
            'grade_id'      => 'required|exists:grades,id',
            'subject_id'    => 'required|exists:subjects,id',
            'title'         => 'required|string|max:255',
            'chapter'       => 'nullable|string|max:255',
            'type'          => 'required|in:document,video,image,link',
            'file'          => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,webp,mp4|max:102400',
            'link_url'      => 'nullable|url|max:1000',
            'description'   => 'nullable|string',
            'status'        => 'required|in:active,inactive',
        ]);

        if ($request->input('type') === 'link' && empty($request->input('link_url'))) {
            return back()->withInput()->withErrors(['link_url' => 'A valid Link / URL is required when material type is "Link".']);
        }

        $data = [
            'curriculum_id' => $validated['curriculum_id'],
            'grade_id'      => $validated['grade_id'],
            'subject_id'    => $validated['subject_id'],
            'title'         => $validated['title'],
            'chapter'       => $validated['chapter'] ?? null,
            'type'          => $validated['type'],
            'link_url'      => $validated['link_url'] ?? null,
            'description'   => $validated['description'] ?? null,
            'status'        => $validated['status'],
        ];

        if ($request->hasFile('file')) {
            $note->deleteStoredFile();

            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $fileExt = strtolower($file->extension() ?: $file->getClientOriginalExtension());
            $bytes = $file->getSize();

            $uploadDir = storage_path("app/private/uploads/notes/{$validated['curriculum_id']}/{$validated['grade_id']}");
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true, true);
            }

            $storedName = 'note_' . time() . '_' . Str::random(10) . '.' . $fileExt;
            $file->move($uploadDir, $storedName);

            $data['file_path'] = "private/uploads/notes/{$validated['curriculum_id']}/{$validated['grade_id']}/" . $storedName;
            $data['file_name'] = $fileName;
            $data['file_extension'] = $fileExt;
            $data['file_size'] = $this->formatBytes($bytes);
        }

        $note->update($data);

        return redirect()->route('admin.notes.index')
            ->with('success', 'Note updated successfully!');
    }

    /**
     * Remove the specified note from storage.
     */
    public function destroy($id)
    {
        $note = Note::findOrFail($id);
        $note->deleteStoredFile();
        $note->delete();

        return redirect()->route('admin.notes.index')
            ->with('success', 'Note deleted successfully!');
    }

    /**
     * Toggle note status (active/inactive).
     */
    public function toggleStatus($id)
    {
        $note = Note::findOrFail($id);
        $note->status = $note->status === 'active' ? 'inactive' : 'active';
        $note->save();

        return response()->json([
            'success' => true,
            'status'  => $note->status,
            'message' => 'Note status updated to ' . ucfirst($note->status),
        ]);
    }

    /**
     * Preview the uploaded file inline via authenticated admin access.
     */
    public function preview($id)
    {
        $note = Note::findOrFail($id);
        $filePath = $note->resolveStoredPath();

        if (!$filePath) {
            abort(404, 'File not found or has been removed.');
        }

        $displayName = basename($note->file_name ?: $filePath);
        return response()->file($filePath, [
            'Content-Disposition' => 'inline; filename="' . str_replace('"', '', $displayName) . '"',
        ]);
    }

    /**
     * Download the uploaded file safely.
     */
    public function download($id)
    {
        $note = Note::findOrFail($id);
        $filePath = $note->resolveStoredPath();

        if (!$filePath) {
            return back()->with('error', 'File not found or has been removed.');
        }

        $downloadName = $note->file_name ?: ($note->title . '.' . ($note->file_extension ?: 'pdf'));

        return response()->download($filePath, $downloadName);
    }

    /**
     * Helper to format bytes into readable string.
     */
    private function formatBytes($bytes, $precision = 1): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
