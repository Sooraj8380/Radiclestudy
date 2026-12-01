<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curriculum;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display a listing of subjects with live search and pagination.
     */
    public function index(Request $request)
    {
        $query = Subject::with(['curriculum', 'grade'])->latest();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('subject_name', 'like', "%{$search}%")
                  ->orWhere('subject_code', 'like', "%{$search}%")
                  ->orWhere('class', 'like', "%{$search}%")
                  ->orWhere('curriculum', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('curriculum', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('grade', function ($gq) use ($search) {
                      $gq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('curriculum_id')) {
            $query->where('curriculum_id', $request->input('curriculum_id'));
        }

        if ($request->filled('grade_id')) {
            $query->where('grade_id', $request->input('grade_id'));
        }

        $subjects = $query->paginate(10)->withQueryString();
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::with('curriculum')->orderBy('name', 'asc')->get();

        if ($request->ajax()) {
            return view('admin.subject.partials.table_content', compact('subjects', 'curriculums', 'grades'))->render();
        }

        return view('admin.subject.subjectlist', compact('subjects', 'curriculums', 'grades'));
    }

    /**
     * Return subjects for a given curriculum and grade via JSON.
     */
    public function getSubjectsByGrade(Request $request)
    {
        $query = Subject::query();

        // Filter by curriculum (ID or name, single or multiple)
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
                    if (!empty($numericIds)) {
                        $q->orWhere(function ($subQ) use ($names) {
                            $subQ->whereIn('curriculum', $names)
                                 ->orWhereHas('curriculum', fn($cq) => $cq->whereIn('name', $names));
                        });
                    } else {
                        $q->whereIn('curriculum', $names)
                          ->orWhereHas('curriculum', fn($cq) => $cq->whereIn('name', $names));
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
        }

        // Filter by grade (ID, name, or class, single or multiple)
        $grades = $request->input('grades');
        if (empty($grades) && $request->filled('grade')) {
            $grades = $request->input('grade');
        } elseif (empty($grades) && $request->filled('class')) {
            $grades = $request->input('class');
        }

        if (!empty($grades)) {
            if (is_string($grades)) {
                $grades = array_filter(array_map('trim', explode(',', $grades)));
            } elseif (!is_array($grades)) {
                $grades = [$grades];
            }

            $numericGradeIds = array_values(array_filter($grades, 'is_numeric'));
            $gradeNames = array_values(array_filter($grades, fn($val) => !is_numeric($val)));

            $query->where(function ($q) use ($numericGradeIds, $gradeNames) {
                if (!empty($numericGradeIds)) {
                    $q->whereIn('grade_id', $numericGradeIds);
                }
                if (!empty($gradeNames)) {
                    if (!empty($numericGradeIds)) {
                        $q->orWhere(function ($subQ) use ($gradeNames) {
                            $subQ->whereIn('class', $gradeNames)
                                 ->orWhereHas('grade', fn($gq) => $gq->whereIn('name', $gradeNames));
                        });
                    } else {
                        $q->whereIn('class', $gradeNames)
                          ->orWhereHas('grade', fn($gq) => $gq->whereIn('name', $gradeNames));
                    }
                }
            });
        } elseif ($request->filled('grade_id')) {
            $grdId = $request->input('grade_id');
            if (is_array($grdId)) {
                $query->whereIn('grade_id', $grdId);
            } else {
                $query->where('grade_id', $grdId);
            }
        } elseif (!$request->boolean('all_grades')) {
            // Strictly require grade! Subjects are based on curriculum and its selected grades only.
            return response()->json([]);
        } elseif (!$request->filled('curriculum_id') && empty($curriculums)) {
            return response()->json([]);
        }

        $subjects = $query->with(['grade:id,name', 'curriculumRelation:id,name'])
            ->orderBy('subject_name', 'asc')
            ->get([
                'id',
                'curriculum_id',
                'grade_id',
                'subject_name',
                'subject_code',
                'class',
                'curriculum',
                'description',
            ]);

        $result = $subjects->map(function ($s) {
            return [
                'id' => $s->id,
                'curriculum_id' => $s->curriculum_id,
                'grade_id' => $s->grade_id,
                'subject_name' => $s->subject_name,
                'subject_code' => $s->subject_code,
                'class' => $s->class ?: $s->grade?->name,
                'grade_name' => $s->grade?->name ?: $s->class,
                'curriculum' => $s->curriculum ?: $s->curriculumRelation?->name,
                'curriculum_name' => $s->curriculumRelation?->name ?: $s->curriculum,
                'description' => $s->description,
            ];
        });

        return response()->json($result);
    }

    /**
     * Store a newly created subject in storage.
     */
    public function store(Request $request)
    {
        // Support curriculum/grade by ID or resolve from name if passed
        if (!$request->filled('curriculum_id') && $request->filled('curriculum')) {
            $curriculumObj = Curriculum::where('name', $request->input('curriculum'))->first();
            if ($curriculumObj) {
                $request->merge(['curriculum_id' => $curriculumObj->id]);
            }
        }
        if (!$request->filled('grade_id') && $request->filled('class')) {
            $gradeQuery = Grade::where('name', $request->input('class'));
            if ($request->filled('curriculum_id')) {
                $gradeQuery->where('curriculum_id', $request->input('curriculum_id'));
            }
            $gradeObj = $gradeQuery->first();
            if ($gradeObj) {
                $request->merge(['grade_id' => $gradeObj->id]);
            }
        }

        $validated = $request->validate([
            'curriculum_id' => 'required|exists:curriculums,id',
            'grade_id'      => [
                'required',
                'exists:grades,id',
                function ($attribute, $value, $fail) use ($request) {
                    $grade = Grade::find($value);
                    if (!$grade || $grade->curriculum_id != $request->input('curriculum_id')) {
                        $fail('The selected Grade does not belong to the selected Curriculum.');
                    }
                },
            ],
            'subject_name' => 'required|string|max:30',
            'subject_code' => 'required|string|max:10|unique:subjects,subject_code',
            'description'  => 'nullable|string|max:100',
        ], [
            'curriculum_id.required' => 'Please select a Curriculum.',
            'curriculum_id.exists'   => 'The selected Curriculum is invalid.',
            'grade_id.required'      => 'Please select a Grade.',
            'grade_id.exists'        => 'The selected Grade is invalid.',
            'subject_name.required'  => 'Subject Name is required.',
            'subject_name.max'       => 'Subject Name cannot exceed 30 characters.',
            'subject_code.required'  => 'Subject Code is required.',
            'subject_code.max'       => 'Subject Code cannot exceed 10 characters.',
            'subject_code.unique'    => 'This Subject Code already exists.',
            'description.max'        => 'Description cannot exceed 100 characters.',
        ]);

        $curriculum = Curriculum::find($validated['curriculum_id']);
        $grade = Grade::find($validated['grade_id']);

        $validated['curriculum'] = $curriculum ? $curriculum->name : '';
        $validated['class']      = $grade ? $grade->name : '';

        Subject::create($validated);

        return redirect()->route('admin.subject.index')
            ->with('success', 'Subject added successfully!');
    }

    /**
     * Update the specified subject in storage.
     */
    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);

        if (!$request->filled('curriculum_id') && $request->filled('curriculum')) {
            $curriculumObj = Curriculum::where('name', $request->input('curriculum'))->first();
            if ($curriculumObj) {
                $request->merge(['curriculum_id' => $curriculumObj->id]);
            }
        }
        if (!$request->filled('grade_id') && $request->filled('class')) {
            $gradeQuery = Grade::where('name', $request->input('class'));
            if ($request->filled('curriculum_id')) {
                $gradeQuery->where('curriculum_id', $request->input('curriculum_id'));
            }
            $gradeObj = $gradeQuery->first();
            if ($gradeObj) {
                $request->merge(['grade_id' => $gradeObj->id]);
            }
        }

        $validated = $request->validate([
            'curriculum_id' => 'required|exists:curriculums,id',
            'grade_id'      => [
                'required',
                'exists:grades,id',
                function ($attribute, $value, $fail) use ($request) {
                    $grade = Grade::find($value);
                    if (!$grade || $grade->curriculum_id != $request->input('curriculum_id')) {
                        $fail('The selected Grade does not belong to the selected Curriculum.');
                    }
                },
            ],
            'subject_name' => 'required|string|max:30',
            'subject_code' => 'required|string|max:10|unique:subjects,subject_code,' . $subject->id,
            'description'  => 'nullable|string|max:100',
        ], [
            'curriculum_id.required' => 'Please select a Curriculum.',
            'curriculum_id.exists'   => 'The selected Curriculum is invalid.',
            'grade_id.required'      => 'Please select a Grade.',
            'grade_id.exists'        => 'The selected Grade is invalid.',
            'subject_name.required'  => 'Subject Name is required.',
            'subject_name.max'       => 'Subject Name cannot exceed 30 characters.',
            'subject_code.required'  => 'Subject Code is required.',
            'subject_code.max'       => 'Subject Code cannot exceed 10 characters.',
            'subject_code.unique'    => 'This Subject Code already exists.',
            'description.max'        => 'Description cannot exceed 100 characters.',
        ]);

        $curriculum = Curriculum::find($validated['curriculum_id']);
        $grade = Grade::find($validated['grade_id']);

        $validated['curriculum'] = $curriculum ? $curriculum->name : '';
        $validated['class']      = $grade ? $grade->name : '';

        $subject->update($validated);

        return redirect()->route('admin.subject.index')
            ->with('success', 'Subject updated successfully!');
    }

    /**
     * Remove the specified subject from storage.
     */
    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('admin.subject.index')
            ->with('success', 'Subject deleted successfully!');
    }
}
