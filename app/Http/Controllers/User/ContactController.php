<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Curriculum;
use App\Models\Enquiry;
use App\Models\Grade;
use App\Models\Subject;
use App\Rules\GradeBelongsToCurriculum;
use App\Rules\SubjectBelongsToGradeAndCurriculum;
use App\Services\Msg91WhatsAppService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function contact()
    {
        $curriculums = Curriculum::orderBy('name', 'asc')->get();
        $grades = Grade::orderBy('name', 'asc')->get();
        $subjects = Subject::orderBy('subject_name', 'asc')->get()->unique('subject_name');

        return view('user.contact', compact('curriculums', 'grades', 'subjects'));
    }

    public function store(Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $validated = $request->validate([
            'studentName'     => 'required|string|max:100',
            'curriculum'      => 'required|string|max:100',
            'grade'           => ['required', 'string', 'max:50', new GradeBelongsToCurriculum($request->input('curriculum'))],
            'subjectsNeeded'  => ['required', new SubjectBelongsToGradeAndCurriculum($request->input('curriculum'), $request->input('grade'))],
            'parentName'      => 'required|string|max:60',
            'whatsappNumber'  => [
                'required',
                'string',
                'max:25',
                'regex:/^\+?[0-9\s\-]+$/',
                function ($attribute, $value, $fail) {
                    $digits = preg_replace('/[^0-9]/', '', $value);
                    if (strlen($digits) < 10) {
                        $fail('WhatsApp number must contain at least 10 digits.');
                    }
                },
            ],
            'country'         => 'required|string|max:30',
            'timezone'        => 'nullable|string|max:50',
            'preferredTiming' => 'nullable|string|max:50',
        ], [
            'studentName.required'    => 'Student name is required.',
            'studentName.max'         => 'Student name cannot exceed 100 characters.',
            'curriculum.required'     => 'Please select a curriculum.',
            'grade.required'          => 'Please select a grade.',
            'subjectsNeeded.required' => 'Please select at least one subject.',
            'parentName.required'     => 'Parent name is required.',
            'parentName.max'          => 'Parent name cannot exceed 60 characters.',
            'whatsappNumber.required' => 'WhatsApp number is required.',
            'whatsappNumber.max'      => 'WhatsApp number cannot exceed 25 characters.',
            'whatsappNumber.regex'    => 'Please enter a valid WhatsApp number (e.g. +918276352436).',
            'country.required'        => 'Please select a country.',
            'country.max'             => 'Country cannot exceed 30 characters.',
        ]);

        $timezoneValue = $request->input('timezone') ?? $request->input('preferredTiming') ?? '';

        if (empty($timezoneValue)) {
            return redirect()->back()->withErrors(['timezone' => 'Please select a preferred timezone.'])->withInput();
        }

        $enquiryCode = Enquiry::generateEnquiryCode();

        $subjectsString = is_array($validated['subjectsNeeded']) 
            ? implode(', ', $validated['subjectsNeeded']) 
            : $validated['subjectsNeeded'];

        $rawWhatsapp = trim($validated['whatsappNumber']);
        $cleanWhatsapp = (str_starts_with($rawWhatsapp, '+') ? '+' : '') . preg_replace('/[^0-9]/', '', $rawWhatsapp);

        $enquiry = Enquiry::create([
            'enquiry_code'    => $enquiryCode,
            'student_name'    => $validated['studentName'],
            'curriculum'      => $validated['curriculum'],
            'grade'           => $validated['grade'],
            'subjects_needed' => $subjectsString,
            'parent_name'     => $validated['parentName'],
            'whatsapp_number' => $cleanWhatsapp,
            'country'         => $validated['country'],
            'timezone'        => $timezoneValue,
            'status'          => 'new',
        ]);

        // Send WhatsApp notifications to both student and admin
        $whatsAppService->sendEnquiryNotifications($enquiry);

        return redirect()->back()
            ->with('success', 'Your demo class request has been submitted successfully! Our academic advisor will contact you soon.');
    }
}

