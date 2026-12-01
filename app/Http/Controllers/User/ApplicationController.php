<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Curriculum;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Enquiry;
use App\Models\StudentDetail;
use App\Rules\GradeBelongsToCurriculum;
use App\Rules\SubjectBelongsToGradeAndCurriculum;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function application(Request $request)
    {
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get()->unique('subject_name');

        $enquiry = null;
        if ($request->filled('token')) {
            $enquiry = Enquiry::where('token', $request->input('token'))->first();
        } elseif ($request->filled('ref')) {
            $enquiry = Enquiry::where('token', $request->input('ref'))->first();
        } elseif ($request->filled('enquiry_id')) {
            $enquiry = Enquiry::find($request->input('enquiry_id'));
        } elseif ($request->filled('enquiry_code')) {
            $enquiry = Enquiry::where('enquiry_code', $request->input('enquiry_code'))->first();
        }

        return view('user.application.application', compact('curriculums', 'grades', 'subjects', 'enquiry'));
    }

    public function store(Request $request)
    {
        if ($request->has('phone_number')) {
            $rawPhone = trim($request->input('phone_number'));
            $cleanPhone = (str_starts_with($rawPhone, '+') ? '+' : '') . preg_replace('/[^0-9]/', '', $rawPhone);
            $request->merge(['phone_number' => $cleanPhone]);
        }
        if ($request->has('secondary_phone') && $request->filled('secondary_phone')) {
            $rawSec = trim($request->input('secondary_phone'));
            $cleanSec = (str_starts_with($rawSec, '+') ? '+' : '') . preg_replace('/[^0-9]/', '', $rawSec);
            $request->merge(['secondary_phone' => $cleanSec]);
        }

        $validated = $request->validate([
            'enquiry_id'        => 'nullable|exists:enquiries,id',
            'enquiry_token'     => 'nullable|string',
            'student_name'      => 'required|string|max:80',
            'student_type'      => 'required|string|in:New Joinee,Existing Student',
            'enrollment_number' => 'nullable|required_if:student_type,Existing Student|string|max:50',
            'dob'               => 'nullable|date|before_or_equal:today',
            'age'               => 'nullable|numeric|min:1|max:99',
            'gender'            => 'nullable|string|max:20',
            'curriculum'        => 'required|string|max:100',
            'grade'             => ['required', 'string', 'max:50', new GradeBelongsToCurriculum($request->input('curriculum'))],
            'subjects'          => ['required', new SubjectBelongsToGradeAndCurriculum($request->input('curriculum'), $request->input('grade'))],
            'location'          => 'required|string|max:150',
            'country'           => 'nullable|string|max:50',
            'timezone'          => 'nullable|string|max:100',
            'preferred_time'    => 'nullable|string|max:120',
            'parent_name'       => 'required|string|max:80',
            'relationship'      => 'nullable|string|max:50',
            'phone_number'      => 'required|string|max:15|regex:/^[0-9+ ]+$/',
            'email'             => 'required|email|max:60',
            'prior_experience'  => 'nullable|string|max:100',
            'learning_goals'    => 'nullable|string|max:255',
            'secondary_name'    => 'nullable|string|max:80',
            'secondary_phone'   => 'nullable|string|max:15',
            'terms'             => 'accepted',
        ], [
            'student_name.required'        => 'Student name is required.',
            'student_name.max'             => 'Student name cannot exceed 80 characters.',
            'student_type.required'        => 'Please select student status.',
            'enrollment_number.required_if' => 'Please enter your Enrollment Number / Student ID.',
            'enrollment_number.max'         => 'Enrollment number cannot exceed 50 characters.',
            'dob.before_or_equal'          => 'Date of birth cannot be in the future.',
            'age.max'                      => 'Age cannot exceed 2 digits.',
            'location.required'            => 'Location is required.',
            'location.max'                 => 'Location cannot exceed 150 characters.',
            'parent_name.required'         => 'Parent/Guardian name is required.',
            'parent_name.max'              => 'Parent/Guardian name cannot exceed 80 characters.',
            'email.required'               => 'Email address is required.',
            'email.email'                  => 'Please enter a valid email address.',
            'email.max'                    => 'Email address cannot exceed 60 characters.',
            'phone_number.required'        => 'Phone number is required.',
            'phone_number.max'             => 'Phone number cannot exceed 15 digits.',
            'phone_number.regex'           => 'Phone number can contain only numbers and optional leading +.',
            'curriculum.required'         => 'Please select a curriculum.',
            'grade.required'              => 'Please select a grade.',
            'subjects.required'           => 'Please select at least one subject.',
            'terms.accepted'               => 'You must agree to the terms and privacy policy.',
        ]);

        $subjectsString = is_array($validated['subjects'])
            ? implode(', ', $validated['subjects'])
            : $validated['subjects'];

        $applicationCode = Application::generateApplicationCode();

        $enrollmentNo = $validated['student_type'] === 'Existing Student' ? ($validated['enrollment_number'] ?? null) : null;
        $studentDetailId = null;
        if (!empty($enrollmentNo)) {
            $matchedStudent = StudentDetail::where('enrollment_number', trim($enrollmentNo))
                ->orWhere('enrollment_number', strtoupper(trim($enrollmentNo)))
                ->first();
            if ($matchedStudent) {
                $studentDetailId = $matchedStudent->id;
            }
        }

        $enquiryId = $validated['enquiry_id'] ?? null;
        if (empty($enquiryId) && !empty($validated['enquiry_token'])) {
            $enquiryFromToken = Enquiry::where('token', $validated['enquiry_token'])->first();
            if ($enquiryFromToken) {
                $enquiryId = $enquiryFromToken->id;
            }
        }

        Application::create([
            'enquiry_id'        => $enquiryId,
            'application_code'  => $applicationCode,
            'student_name'      => $validated['student_name'],
            'student_type'      => $validated['student_type'],
            'enrollment_number' => $enrollmentNo,
            'student_detail_id' => $studentDetailId,
            'dob'               => $validated['dob'] ?? null,
            'age'               => $validated['age'] ?? null,
            'gender'            => $validated['gender'] ?? null,
            'curriculum'        => $validated['curriculum'],
            'grade'             => $validated['grade'],
            'subjects'          => $subjectsString,
            'location'          => $validated['location'],
            'country'           => $validated['country'] ?? null,
            'timezone'          => $validated['timezone'] ?? null,
            'preferred_time'    => $validated['preferred_time'] ?? null,
            'parent_name'       => $validated['parent_name'],
            'relationship'      => $validated['relationship'] ?? null,
            'phone_number'      => $validated['phone_number'],
            'email'             => $validated['email'],
            'prior_experience'  => $validated['prior_experience'] ?? null,
            'learning_goals'    => $validated['learning_goals'] ?? null,
            'secondary_name'    => $validated['secondary_name'] ?? null,
            'secondary_phone'   => $validated['secondary_phone'] ?? null,
            'status'            => 'new',
        ]);

        return redirect()->back()
            ->with('success', 'Your application form has been submitted successfully! Application Code: ' . $applicationCode);
    }
}
