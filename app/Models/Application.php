<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    public const MONTHLY_HOUR_OPTIONS = [8, 10, 12, 14, 16, 18, 20];

    protected $table = 'applications';

    protected $fillable = [
        'application_code',
        'student_name',
        'student_type',
        'enrollment_number',
        'dob',
        'age',
        'gender',
        'curriculum',
        'grade',
        'course_type',
        'subjects',
        'subject_hours',
        'location',
        'country',
        'timezone',
        'preferred_time',
        'parent_name',
        'relationship',
        'phone_number',
        'email',
        'prior_experience',
        'learning_goals',
        'secondary_name',
        'secondary_phone',
        'status',
        'payment_status',
        'student_detail_id',
        'enquiry_id',
        'subject_statuses',
    ];

    protected $casts = [
        'subject_statuses' => 'array',
        'subject_hours'    => 'array',
    ];

    public function studentDetail()
    {
        return $this->belongsTo(StudentDetail::class, 'student_detail_id');
    }

    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class, 'enquiry_id');
    }

    public function tuitionSubjects()
    {
        return $this->hasMany(TuitionSubject::class, 'application_id');
    }

    /**
     * Get the status of a specific subject in this application.
     */
    public function getSubjectStatus(string $subjectName): string
    {
        $normalized = strtolower(trim($subjectName));
        
        // 1. Check if it is enrolled in tuition_subjects
        if ($this->relationLoaded('tuitionSubjects') && $this->tuitionSubjects) {
            $ts = $this->tuitionSubjects->first(function ($item) use ($normalized) {
                return strtolower(trim($item->subjects)) === $normalized;
            });
            if ($ts) {
                return $ts->status ?? 'active';
            }
        }

        // 2. Check subject_statuses array
        $statuses = is_array($this->subject_statuses) 
            ? $this->subject_statuses 
            : (json_decode($this->subject_statuses, true) ?? []);

        foreach ($statuses as $name => $st) {
            if (strtolower(trim($name)) === $normalized) {
                return $st;
            }
        }

        // 3. Fallback to application status
        return $this->status ?? 'new';
    }

    /**
     * Get subjects as an array of trimmed names.
     */
    public function getSubjectsListAttribute(): array
    {
        return self::parseSubjectsList($this->subjects);
    }

    /**
     * Get the monthly hours selected for a specific subject in this application.
     */
    public function getSubjectHours(string $subjectName): ?int
    {
        $normalized = strtolower(trim($subjectName));
        if ($normalized === '') {
            return null;
        }

        $hoursMap = is_array($this->subject_hours)
            ? $this->subject_hours
            : (is_string($this->subject_hours) ? (json_decode($this->subject_hours, true) ?? []) : []);

        foreach ($hoursMap as $name => $hours) {
            if (strtolower(trim((string) $name)) === $normalized && is_numeric($hours) && (int) $hours > 0) {
                return (int) $hours;
            }
        }

        return null;
    }

    /**
     * Sum monthly hours across all subjects on this application.
     */
    public function getTotalMonthlyHoursAttribute(): int
    {
        $subjects = $this->subjects_list;
        if (!empty($subjects)) {
            $total = 0;
            foreach ($subjects as $subjectName) {
                $total += $this->getSubjectHours($subjectName) ?? 0;
            }
            return $total;
        }

        $hoursMap = is_array($this->subject_hours)
            ? $this->subject_hours
            : (is_string($this->subject_hours) ? (json_decode($this->subject_hours, true) ?? []) : []);

        return array_sum(array_map('intval', $hoursMap));
    }

    /**
     * Build shared validation rules for per-subject monthly hours.
     */
    public static function subjectHoursValidationRules(mixed $subjectsInput): array
    {
        $allowedList = implode(',', self::MONTHLY_HOUR_OPTIONS);
        $selectedSubjects = self::parseSubjectsList($subjectsInput);

        return [
            'subject_hours' => [
                'required',
                'array',
                function (string $attribute, mixed $value, \Closure $fail) use ($selectedSubjects) {
                    if (!is_array($value)) {
                        $fail('Please select monthly hours for each selected subject.');
                        return;
                    }

                    $normalizedMap = [];
                    foreach ($value as $name => $hrs) {
                        $normalizedMap[strtolower(trim((string) $name))] = $hrs;
                    }

                    foreach ($selectedSubjects as $subjectName) {
                        $key = strtolower(trim($subjectName));
                        $hrs = $normalizedMap[$key] ?? null;
                        if ($hrs === null || $hrs === '' || !is_numeric($hrs) || !in_array((int) $hrs, self::MONTHLY_HOUR_OPTIONS, true)) {
                            $fail("Please select valid monthly hours for {$subjectName}.");
                            return;
                        }
                    }
                },
            ],
            'subject_hours.*' => 'required|integer|in:' . $allowedList,
        ];
    }

    /**
     * Shared validation error messages for per-subject monthly hours.
     */
    public static function subjectHoursValidationMessages(): array
    {
        $allowedText = implode(', ', self::MONTHLY_HOUR_OPTIONS);
        return [
            'subject_hours.required'   => 'Please select monthly hours for each selected subject.',
            'subject_hours.array'      => 'Invalid monthly hours format.',
            'subject_hours.*.required' => 'Please select monthly hours for each selected subject.',
            'subject_hours.*.integer'  => 'Monthly hours must be a valid number.',
            'subject_hours.*.in'       => "Monthly hours must be one of: {$allowedText} hrs/month.",
        ];
    }

    /**
     * Filter and normalize submitted subject_hours to match only selected subjects.
     */
    public static function normalizeSubjectHours(mixed $subjectsInput, mixed $rawHours): array
    {
        $selectedSubjects = self::parseSubjectsList($subjectsInput);
        if (!is_array($rawHours) || empty($selectedSubjects)) {
            return [];
        }

        $lookup = [];
        foreach ($rawHours as $name => $hrs) {
            $lookup[strtolower(trim((string) $name))] = $hrs;
        }

        $clean = [];
        foreach ($selectedSubjects as $subjectName) {
            $key = strtolower(trim($subjectName));
            if (isset($lookup[$key]) && is_numeric($lookup[$key])) {
                $intHrs = (int) $lookup[$key];
                if (in_array($intHrs, self::MONTHLY_HOUR_OPTIONS, true)) {
                    $clean[$subjectName] = $intHrs;
                }
            }
        }

        return $clean;
    }

    /**
     * Parse raw subjects input (array, JSON, or comma-separated string) into trimmed unique names.
     */
    public static function parseSubjectsList(mixed $subjectsInput): array
    {
        if (empty($subjectsInput)) {
            return [];
        }

        if (is_array($subjectsInput)) {
            $raw = $subjectsInput;
        } else {
            $decoded = json_decode((string) $subjectsInput, true);
            $raw = is_array($decoded) ? $decoded : preg_split('/[,;\r\n]+/', (string) $subjectsInput);
        }

        $list = [];
        foreach ((array) $raw as $item) {
            if (is_string($item)) {
                foreach (preg_split('/[,;\r\n]+/', $item) as $part) {
                    $trimmed = trim($part);
                    if ($trimmed !== '' && !in_array($trimmed, $list, true)) {
                        $list[] = $trimmed;
                    }
                }
            }
        }

        return $list;
    }

    /**
     * Generate next sequential Application ID (e.g., RSAPP-0000001).
     */
    public static function generateApplicationCode(): string
    {
        $lastApplication = self::orderBy('id', 'desc')->first();

        if (!$lastApplication || empty($lastApplication->application_code)) {
            return 'RSAPP-0000001';
        }

        if (preg_match('/RSAPP-(\d+)/', $lastApplication->application_code, $matches)) {
            $number = intval($matches[1]) + 1;
        } else {
            $number = $lastApplication->id + 1;
        }

        return 'RSAPP-' . str_pad($number, 7, '0', STR_PAD_LEFT);
    }

    /**
     * Get all unique batches assigned to any tuition subject in this application.
     */
    public function getAssignedBatchesAttribute()
    {
        if ($this->relationLoaded('tuitionSubjects') && $this->tuitionSubjects) {
            return $this->tuitionSubjects->flatMap(function ($ts) {
                return $ts->batches ?? collect();
            })->unique('id')->values();
        }

        return collect();
    }
}
