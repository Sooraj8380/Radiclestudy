<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\StudentDetail;
use App\Models\TuitionPayment;
use App\Models\TuitionSubject;
use Illuminate\Database\Seeder;

class StudentDetailSyncSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update existing RSE- prefixes to RSENR-
        foreach (StudentDetail::all() as $s) {
            if (str_starts_with($s->enrollment_number, 'RSE-')) {
                $newEnr = str_replace('RSE-', 'RSENR-', $s->enrollment_number);
                $s->update(['enrollment_number' => $newEnr]);
                Application::where('student_detail_id', $s->id)->update(['enrollment_number' => $newEnr]);
            }
        }

        $applications = Application::where('status', 'joined')
            ->orWhere('payment_status', 'paid')
            ->get();

        foreach ($applications as $app) {
            $enr = $app->enrollment_number;
            if (empty($enr)) {
                $enr = StudentDetail::generateEnrollmentNumber();
            }

            $student = StudentDetail::firstOrCreate(
                ['enrollment_number' => $enr],
                [
                    'student_name' => $app->student_name,
                    'student_type' => $app->student_type ?? 'New Joinee',
                    'dob'          => $app->dob,
                    'age'          => $app->age,
                    'gender'       => $app->gender,
                    'parent_name'  => $app->parent_name,
                    'relationship' => $app->relationship,
                    'phone_number' => $app->phone_number,
                    'email'        => $app->email,
                    'location'     => $app->location,
                    'country'      => $app->country,
                    'timezone'     => $app->timezone,
                    'status'       => 'active',
                ]
            );

            $app->update([
                'enrollment_number' => $enr,
                'student_detail_id' => $student->id,
            ]);

            $rawSubjects = preg_split('/[,;\r\n]+/', $app->subjects ?? '');
            foreach ($rawSubjects as $subjName) {
                $subjName = trim($subjName);
                if (empty($subjName)) continue;

                TuitionSubject::firstOrCreate(
                    [
                        'student_detail_id' => $student->id,
                        'application_id'    => $app->id,
                        'subjects'          => $subjName,
                    ],
                    [
                        'curriculum'  => $app->curriculum,
                        'grade'       => $app->grade,
                        'course_type' => $app->course_type,
                        'monthly_fee' => 0.00,
                        'joined_date' => $app->created_at,
                        'status'      => 'active',
                    ]
                );
            }
        }
    }
}
