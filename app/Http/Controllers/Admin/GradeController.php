<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curriculum;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GradeController extends Controller
{
    /**
     * Display a listing of grades with live search and pagination.
     */
    public function index(Request $request)
    {
        $query = Grade::with('curriculum')->withCount('subjects')->latest();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('curriculum', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('curriculum_id')) {
            $query->where('curriculum_id', $request->input('curriculum_id'));
        }

        $grades = $query->paginate(10)->withQueryString();
        $curriculums = Curriculum::orderBy('name', 'asc')->get();

        if ($request->ajax()) {
            return view('admin.grade.partials.table_content', compact('grades', 'curriculums'))->render();
        }

        return view('admin.grade.gradelist', compact('grades', 'curriculums'));
    }

    /**
     * Store a newly created grade in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'curriculum_id' => 'required|exists:curriculums,id',
            'name'          => [
                'required',
                'string',
                'max:30',
                Rule::unique('grades')->where(function ($q) use ($request) {
                    return $q->where('curriculum_id', $request->curriculum_id);
                }),
            ],
        ], [
            'curriculum_id.required' => 'Please select a Curriculum.',
            'curriculum_id.exists'   => 'The selected Curriculum is invalid.',
            'name.required'          => 'Grade Name is required.',
            'name.max'               => 'Grade Name cannot exceed 30 characters.',
            'name.unique'            => 'This Grade Name already exists in the selected Curriculum.',
        ]);

        Grade::create($validated);

        return redirect()->route('admin.grade.index')
            ->with('success', 'Grade added successfully!');
    }

    /**
     * Update the specified grade in storage.
     */
    public function update(Request $request, $id)
    {
        $grade = Grade::findOrFail($id);
        $oldName = $grade->name;
        $oldCurriculumId = $grade->curriculum_id;

        $validated = $request->validate([
            'curriculum_id' => 'required|exists:curriculums,id',
            'name'          => [
                'required',
                'string',
                'max:30',
                Rule::unique('grades')->where(function ($q) use ($request) {
                    return $q->where('curriculum_id', $request->curriculum_id);
                })->ignore($grade->id),
            ],
        ], [
            'curriculum_id.required' => 'Please select a Curriculum.',
            'curriculum_id.exists'   => 'The selected Curriculum is invalid.',
            'name.required'          => 'Grade Name is required.',
            'name.max'               => 'Grade Name cannot exceed 30 characters.',
            'name.unique'            => 'This Grade Name already exists in the selected Curriculum.',
        ]);

        $grade->update($validated);

        // Update associated subjects if name or curriculum changed
        if ($oldName !== $grade->name || $oldCurriculumId != $grade->curriculum_id) {
            $curriculum = Curriculum::find($grade->curriculum_id);
            Subject::where('grade_id', $grade->id)->update([
                'class'         => $grade->name,
                'curriculum_id' => $grade->curriculum_id,
                'curriculum'    => $curriculum ? $curriculum->name : '',
            ]);
        }

        return redirect()->route('admin.grade.index')
            ->with('success', 'Grade updated successfully!');
    }

    /**
     * Remove the specified grade from storage.
     */
    public function destroy($id)
    {
        $grade = Grade::findOrFail($id);

        // Check if any subjects are assigned to this grade
        $subjectCount = Subject::where('grade_id', $grade->id)->orWhere('class', $grade->name)->count();
        if ($subjectCount > 0) {
            return redirect()->route('admin.grade.index')
                ->with('error', "Cannot delete Grade '{$grade->name}' because it is assigned to {$subjectCount} subject(s). Please remove or reassign those subjects first.");
        }

        $grade->delete();

        return redirect()->route('admin.grade.index')
            ->with('success', 'Grade deleted successfully!');
    }
}
