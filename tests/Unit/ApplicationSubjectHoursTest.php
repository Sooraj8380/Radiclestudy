<?php

namespace Tests\Unit;

use App\Models\Application;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ApplicationSubjectHoursTest extends TestCase
{
    public function test_allowed_monthly_hour_options_match_specification(): void
    {
        $this->assertSame([8, 10, 12, 14, 16, 18, 20], Application::MONTHLY_HOUR_OPTIONS);
    }

    public function test_subject_hours_lookup_and_total_calculation(): void
    {
        $application = new Application([
            'subjects'      => 'Mathematics, Physics, Chemistry',
            'subject_hours' => [
                'Mathematics' => 8,
                'Physics'     => 10,
                'Chemistry'   => 20,
            ],
        ]);

        $this->assertSame(8, $application->getSubjectHours('Mathematics'));
        $this->assertSame(10, $application->getSubjectHours(' physics '));
        $this->assertSame(20, $application->getSubjectHours('CHEMISTRY'));
        $this->assertNull($application->getSubjectHours('Biology'));
        $this->assertSame(38, $application->total_monthly_hours);
    }

    public function test_legacy_application_without_subject_hours_returns_null_and_zero_total(): void
    {
        $application = new Application([
            'subjects'      => 'English, Mathematics',
            'subject_hours' => null,
        ]);

        $this->assertNull($application->getSubjectHours('English'));
        $this->assertSame(0, $application->total_monthly_hours);
    }

    public function test_normalize_subject_hours_keeps_only_selected_subjects_with_valid_options(): void
    {
        $selected = ['Mathematics', 'Physics', 'Chemistry'];
        $submitted = [
            'Mathematics' => '8',
            'Physics'     => '10',
            'Chemistry'   => '20',
            'Biology'     => '12', // unselected stale entry
        ];

        $normalized = Application::normalizeSubjectHours($selected, $submitted);

        $this->assertSame([
            'Mathematics' => 8,
            'Physics'     => 10,
            'Chemistry'   => 20,
        ], $normalized);
    }

    public function test_subject_hours_validation_accepts_valid_multi_subject_hours(): void
    {
        $subjects = ['Mathematics', 'Physics', 'Chemistry'];
        $data = [
            'subjects'      => $subjects,
            'subject_hours' => [
                'Mathematics' => 8,
                'Physics'     => 10,
                'Chemistry'   => 20,
            ],
        ];

        $validator = Validator::make(
            $data,
            Application::subjectHoursValidationRules($subjects),
            Application::subjectHoursValidationMessages()
        );

        $this->assertTrue($validator->passes());
    }

    public function test_subject_hours_validation_rejects_missing_or_out_of_range_hours(): void
    {
        $subjects = ['Mathematics', 'Physics', 'Chemistry'];

        // Missing Chemistry hours
        $missingValidator = Validator::make(
            [
                'subjects'      => $subjects,
                'subject_hours' => [
                    'Mathematics' => 8,
                    'Physics'     => 10,
                ],
            ],
            Application::subjectHoursValidationRules($subjects),
            Application::subjectHoursValidationMessages()
        );
        $this->assertTrue($missingValidator->fails());

        // Invalid hour value (not in 8,10,12,14,16,18,20)
        $invalidValueValidator = Validator::make(
            [
                'subjects'      => $subjects,
                'subject_hours' => [
                    'Mathematics' => 8,
                    'Physics'     => 9,
                    'Chemistry'   => 20,
                ],
            ],
            Application::subjectHoursValidationRules($subjects),
            Application::subjectHoursValidationMessages()
        );
        $this->assertTrue($invalidValueValidator->fails());
    }
}
