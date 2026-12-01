<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curriculum;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\Request;

class CurriculumController extends Controller
{
    /**
     * Display a listing of curriculums with live search and pagination.
     */
    public function index(Request $request)
    {
        $query = Curriculum::withCount(['grades', 'subjects'])->latest();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where('name', 'like', "%{$search}%");
        }

        $curriculums = $query->paginate(10)->withQueryString();

        if ($request->ajax()) {
            return view('admin.curriculum.partials.table_content', compact('curriculums'))->render();
        }

        return view('admin.curriculum.curriculumlist', compact('curriculums'));
    }

    /**
     * Return grades for a given curriculum (by ID or Name) via JSON.
     */
    public function getGradesByCurriculum(Request $request)
    {
        $query = Grade::with('curriculum:id,name');

        $curriculums = $request->input('curriculums');
        if (empty($curriculums) && $request->filled('curriculum')) {
            $curriculums = $request->input('curriculum');
        }

        if (!empty($curriculums)) {
            if (is_string($curriculums)) {
                $curriculums = array_filter(array_map('trim', explode(',', $curriculums)));
            } elseif (!is_array($curriculums)) {
                $curriculums = [$curriculums];
            }

            $numericIds = array_values(array_filter($curriculums, 'is_numeric'));
            $names = array_values(array_filter($curriculums, fn($val) => !is_numeric($val)));

            $query->where(function ($q) use ($numericIds, $names) {
                if (!empty($numericIds)) {
                    $q->whereIn('curriculum_id', $numericIds);
                }
                if (!empty($names)) {
                    $lowerNames = array_map('mb_strtolower', $names);
                    $hasCurriculum = function ($cq) use ($names, $lowerNames) {
                        $cq->whereIn('name', $names)
                           ->orWhereIn(\Illuminate\Support\Facades\DB::raw('LOWER(name)'), $lowerNames);
                    };

                    if (!empty($numericIds)) {
                        $q->orWhereHas('curriculum', $hasCurriculum);
                    } else {
                        $q->whereHas('curriculum', $hasCurriculum);
                    }
                }
            });
        } elseif ($request->filled('curriculum_id')) {
            $currId = $request->input('curriculum_id');
            if (is_array($currId)) {
                $query->whereIn('curriculum_id', $currId);
            } else {
                $query->where('curriculum_id', $currId);
            }
        } else {
            return response()->json([]);
        }

        $grades = $query->orderBy('name', 'asc')->get(['id', 'curriculum_id', 'name']);
        
        $result = $grades->map(function ($g) {
            return [
                'id' => $g->id,
                'curriculum_id' => $g->curriculum_id,
                'name' => $g->name,
                'curriculum_name' => $g->curriculum?->name,
            ];
        });

        return response()->json($result);
    }

    /**
     * Store a newly created curriculum in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:30|unique:curriculums,name',
        ], [
            'name.required' => 'Curriculum Name is required.',
            'name.max'      => 'Curriculum Name cannot exceed 30 characters.',
            'name.unique'   => 'This Curriculum Name already exists.',
        ]);

        Curriculum::create($validated);

        return redirect()->route('admin.curriculum.index')
            ->with('success', 'Curriculum added successfully!');
    }

    /**
     * Update the specified curriculum in storage.
     */
    public function update(Request $request, $id)
    {
        $curriculum = Curriculum::findOrFail($id);
        $oldName = $curriculum->name;

        $validated = $request->validate([
            'name' => 'required|string|max:30|unique:curriculums,name,' . $curriculum->id,
        ], [
            'name.required' => 'Curriculum Name is required.',
            'name.max'      => 'Curriculum Name cannot exceed 30 characters.',
            'name.unique'   => 'This Curriculum Name already exists.',
        ]);

        $curriculum->update($validated);

        // Update associated subjects string if name changed
        if ($oldName !== $curriculum->name) {
            Subject::where('curriculum_id', $curriculum->id)->orWhere('curriculum', $oldName)->update(['curriculum' => $curriculum->name]);
        }

        return redirect()->route('admin.curriculum.index')
            ->with('success', 'Curriculum updated successfully!');
    }

    /**
     * Remove the specified curriculum from storage.
     */
    public function destroy($id)
    {
        $curriculum = Curriculum::findOrFail($id);

        // Check if any grades or subjects are assigned to this curriculum
        $gradeCount = Grade::where('curriculum_id', $curriculum->id)->count();
        if ($gradeCount > 0) {
            return redirect()->route('admin.curriculum.index')
                ->with('error', "Cannot delete Curriculum '{$curriculum->name}' because it has {$gradeCount} grade(s) assigned. Please remove or reassign those grades first.");
        }

        $subjectCount = Subject::where('curriculum_id', $curriculum->id)->orWhere('curriculum', $curriculum->name)->count();
        if ($subjectCount > 0) {
            return redirect()->route('admin.curriculum.index')
                ->with('error', "Cannot delete Curriculum '{$curriculum->name}' because it has {$subjectCount} subject(s) assigned. Please remove or reassign those subjects first.");
        }

        $curriculum->delete();

        return redirect()->route('admin.curriculum.index')
            ->with('success', 'Curriculum deleted successfully!');
    }
}
