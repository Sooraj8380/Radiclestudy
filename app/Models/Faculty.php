<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $table = 'faculties';

    protected $fillable = [
        'user_id',
        'faculty_code',
        'phone',
        'address',
        'country',
        'timezone',
        'qualification',
        'curriculum',
        'curriculums',
        'grades',
        'subjects',
        'experience',
        'status',
        'available_slots',
    ];

    protected $casts = [
        'curriculums' => 'array',
        'grades' => 'array',
        'subjects' => 'array',
        'available_slots' => 'array',
    ];

    /**
     * Get curriculum value (fallback to curriculums array if curriculum is not set)
     */
    public function getCurriculumAttribute($value)
    {
        if (!empty($value)) {
            return $value;
        }

        if (is_array($this->curriculums) && count($this->curriculums) > 0) {
            return implode(', ', $this->curriculums);
        }

        return null;
    }

    /**
     * Get the user that owns the faculty profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Generate next sequential Faculty Code (e.g., FAC-0001).
     */
    public static function generateFacultyCode(): string
    {
        $lastFaculty = self::orderBy('id', 'desc')->first();

        if (!$lastFaculty) {
            return 'FAC-0001';
        }

        // Extract numeric portion if available
        if (preg_match('/FAC-(\d+)/', $lastFaculty->faculty_code, $matches)) {
            $number = intval($matches[1]) + 1;
        } else {
            $number = $lastFaculty->id + 1;
        }

        return 'FAC-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Get batches assigned to this faculty.
     */
    public function batches()
    {
        return $this->hasMany(Batch::class, 'faculty_id');
    }

    /**
     * Get 1-on-1 tuition subjects assigned to this faculty.
     */
    public function tuitionSubjects()
    {
        return $this->hasMany(TuitionSubject::class, 'faculty_id');
    }

    /**
     * Get notes uploaded by this faculty.
     */
    public function facultyNotes()
    {
        return $this->hasMany(FacultyNote::class, 'faculty_id');
    }

    /**
     * Get tuition subject schedules directly assigned to this faculty.
     */
    public function tuitionSubjectSchedules()
    {
        return $this->hasMany(TuitionSubjectSchedule::class, 'faculty_id');
    }

    /**
     * Get Google Meet links assigned to this faculty (both 1-on-1 and Batch).
     */
    public function googleMeetLinks()
    {
        return $this->hasMany(GoogleMeetLink::class, 'faculty_id');
    }

    /**
     * Get demo classes assigned to this faculty.
     */
    public function demoClasses()
    {
        return $this->hasMany(EnquiryDemoClass::class, 'faculty_id');
    }

    /**
     * Retrieve all occupied schedules (Batch + 1-on-1 Tuition + optionally upcoming Demo Classes) for this faculty.
     * Always returns upcoming one-time demos separately in 'demo_list', 'demo_map', and 'demo_overlap_map'.
     */
    public function getAllOccupiedSchedules(
        ?int $excludeBatchId = null,
        ?int $excludeTuitionSubjectId = null,
        ?int $excludeDemoClassId = null,
        bool $includeDemos = true
    ): array {
        $recurringList = [];
        $recurringMap = []; // [ "Monday_14:00 - 15:00" => [ ...details ] ]

        // 1. Batch Schedules
        $batchesQuery = Batch::with(['batchSchedules', 'tuitionSubjects.studentDetail', 'googleMeetLink'])
            ->where('faculty_id', $this->id)
            ->where('status', '!=', 'cancelled');

        if (!empty($excludeBatchId)) {
            $batchesQuery->where('id', '!=', $excludeBatchId);
        }

        $batches = $batchesQuery->get();

        foreach ($batches as $b) {
            $bCount = $b->tuitionSubjects->count();
            $studentNames = $b->tuitionSubjects->map(fn($ts) => $ts->studentDetail?->student_name)->filter()->values()->toArray();
            $meetLink = $b->googleMeetLink?->meet_link ?? '';
            $isRealMeet = (bool) ($b->googleMeetLink?->isReal() ?? false);
            $startDate = $b->start_date ? \Carbon\Carbon::parse($b->start_date)->format('d M Y') : null;
            $endDate = $b->end_date ? \Carbon\Carbon::parse($b->end_date)->format('d M Y') : null;

            // From batch_schedules table
            if ($b->batchSchedules->isNotEmpty()) {
                foreach ($b->batchSchedules as $bs) {
                    $day = ucfirst(strtolower(trim($bs->day)));
                    $slot = trim($bs->time_slot);
                    $key = "{$day}_{$slot}";
                    $item = [
                        'type'            => 'batch',
                        'day'             => $day,
                        'time_slot'       => $slot,
                        'start_time'      => $bs->start_time,
                        'end_time'        => $bs->end_time,
                        'title'           => "Batch: {$b->batch_name}",
                        'batch_name'      => $b->batch_name,
                        'code'            => $b->batch_code,
                        'subject'         => $b->subject,
                        'curriculum'      => $b->curriculum,
                        'grade'           => $b->grade,
                        'students'        => "{$bCount}/{$b->max_students}",
                        'enrolled_count'  => $bCount,
                        'max_students'    => $b->max_students,
                        'student_names'   => $studentNames,
                        'meet_link'       => $meetLink,
                        'is_real_meet'    => $isRealMeet,
                        'start_date'      => $startDate,
                        'end_date'        => $endDate,
                        'status'          => $b->status,
                        'batch_id'        => $b->id,
                    ];
                    $recurringList[] = $item;
                    $recurringMap[$key] = $item;
                }
            } elseif (is_array($b->schedules)) {
                foreach ($b->schedules as $bs) {
                    $day = ucfirst(strtolower(trim($bs['day'] ?? '')));
                    $slot = trim($bs['time_slot'] ?? '');
                    if ($day && $slot) {
                        $key = "{$day}_{$slot}";
                        $item = [
                            'type'            => 'batch',
                            'day'             => $day,
                            'time_slot'       => $slot,
                            'start_time'      => $bs['start_time'] ?? '',
                            'end_time'        => $bs['end_time'] ?? '',
                            'title'           => "Batch: {$b->batch_name}",
                            'batch_name'      => $b->batch_name,
                            'code'            => $b->batch_code,
                            'subject'         => $b->subject,
                            'curriculum'      => $b->curriculum,
                            'grade'           => $b->grade,
                            'students'        => "{$bCount}/{$b->max_students}",
                            'enrolled_count'  => $bCount,
                            'max_students'    => $b->max_students,
                            'student_names'   => $studentNames,
                            'meet_link'       => $meetLink,
                            'is_real_meet'    => $isRealMeet,
                            'start_date'      => $startDate,
                            'end_date'        => $endDate,
                            'status'          => $b->status,
                            'batch_id'        => $b->id,
                        ];
                        $recurringList[] = $item;
                        $recurringMap[$key] = $item;
                    }
                }
            }
        }

        // 2. Individual 1-on-1 Tuition Schedules
        $tuitionsQuery = TuitionSubject::with(['studentDetail', 'tuitionSchedules', 'googleMeetLink'])
            ->where('faculty_id', $this->id)
            ->where('status', 'active');

        if (!empty($excludeTuitionSubjectId)) {
            $tuitionsQuery->where('id', '!=', $excludeTuitionSubjectId);
        }

        $tuitions = $tuitionsQuery->get();

        foreach ($tuitions as $t) {
            // Check if this tuition subject is in a batch - if it is, the batch schedule already covers it
            if ($t->batches()->exists()) {
                continue;
            }

            $studentName = $t->studentDetail ? $t->studentDetail->student_name : 'Student';
            $enrollNo = $t->studentDetail ? $t->studentDetail->enrollment_number : '';
            $studentPhone = $t->studentDetail ? $t->studentDetail->phone_number : '';
            $studentEmail = $t->studentDetail ? $t->studentDetail->email : '';
            $studentTz = $t->studentDetail ? $t->studentDetail->timezone : '';
            $studentCountry = $t->studentDetail ? $t->studentDetail->country : '';
            $effectiveMeet = $t->effective_meet_link;
            $meetLink = $effectiveMeet?->meet_link ?? '';
            $isRealMeet = (bool) ($effectiveMeet?->isReal() ?? false);

            if ($t->tuitionSchedules->isNotEmpty()) {
                foreach ($t->tuitionSchedules as $ts) {
                    $day = ucfirst(strtolower(trim($ts->day)));
                    $slot = trim($ts->time_slot);
                    $key = "{$day}_{$slot}";
                    $item = [
                        'type'               => 'one_to_one',
                        'day'                => $day,
                        'time_slot'          => $slot,
                        'start_time'         => $ts->start_time,
                        'end_time'           => $ts->end_time,
                        'title'              => "1-on-1: {$studentName}",
                        'student_name'       => $studentName,
                        'student_detail_id'  => $t->student_detail_id,
                        'enrollment_number'  => $enrollNo,
                        'student_phone'      => $studentPhone,
                        'student_email'      => $studentEmail,
                        'student_timezone'   => $studentTz,
                        'student_country'    => $studentCountry,
                        'subject'            => $t->subjects,
                        'curriculum'         => $t->curriculum,
                        'grade'              => $t->grade,
                        'hourly_fee'         => $t->hourly_fee,
                        'monthly_fee'        => $t->monthly_fee,
                        'meet_link'          => $meetLink,
                        'is_real_meet'       => $isRealMeet,
                        'status'             => $t->status,
                        'tuition_subject_id' => $t->id,
                    ];
                    $recurringList[] = $item;
                    $recurringMap[$key] = $item;
                }
            } elseif (is_array($t->schedules)) {
                foreach ($t->schedules as $ts) {
                    $day = ucfirst(strtolower(trim($ts['day'] ?? '')));
                    $slot = trim($ts['time_slot'] ?? '');
                    if ($day && $slot) {
                        $key = "{$day}_{$slot}";
                        $item = [
                            'type'               => 'one_to_one',
                            'day'                => $day,
                            'time_slot'          => $slot,
                            'start_time'         => $ts['start_time'] ?? '',
                            'end_time'           => $ts['end_time'] ?? '',
                            'title'              => "1-on-1: {$studentName}",
                            'student_name'       => $studentName,
                            'student_detail_id'  => $t->student_detail_id,
                            'enrollment_number'  => $enrollNo,
                            'student_phone'      => $studentPhone,
                            'student_email'      => $studentEmail,
                            'student_timezone'   => $studentTz,
                            'student_country'    => $studentCountry,
                            'subject'            => $t->subjects,
                            'curriculum'         => $t->curriculum,
                            'grade'              => $t->grade,
                            'hourly_fee'         => $t->hourly_fee,
                            'monthly_fee'        => $t->monthly_fee,
                            'meet_link'          => $meetLink,
                            'is_real_meet'       => $isRealMeet,
                            'status'             => $t->status,
                            'tuition_subject_id' => $t->id,
                        ];
                        $recurringList[] = $item;
                        $recurringMap[$key] = $item;
                    }
                }
            }
        }

        // 3. Upcoming Scheduled Demo Classes (only future / active today, and enquiry not completed)
        $facultyTz = \App\Services\TimezoneService::normalizeTimezone($this->timezone, $this->country);
        $demosQuery = EnquiryDemoClass::with('enquiry')
            ->upcoming()
            ->where('faculty_id', $this->id);

        if (!empty($excludeDemoClassId)) {
            $demosQuery->where('id', '!=', $excludeDemoClassId);
        }

        $demos = $demosQuery->get()->filter(fn($demo) => $demo->isActiveUpcoming($facultyTz));

        $demoList = [];
        $demoMap = [];

        foreach ($demos as $demo) {
            $day = $demo->demo_date ? \Carbon\Carbon::parse($demo->demo_date)->format('l') : null;
            $slot = trim($demo->time_slot);
            if ($day && $slot) {
                $day = ucfirst(strtolower($day));
                $key = "{$day}_{$slot}";
                $studentName = $demo->enquiry?->student_name ?: ($demo->enquiry?->parent_name ?: 'Demo Student');
                $demoDateStr = $demo->demo_date ? \Carbon\Carbon::parse($demo->demo_date)->format('d M Y') : '';
                $demoDateIso = $demo->demo_date ? \Carbon\Carbon::parse($demo->demo_date)->format('Y-m-d') : '';
                $item = [
                    'type'              => 'demo_class',
                    'day'               => $day,
                    'time_slot'         => $slot,
                    'start_time'        => $demo->start_time ?? '',
                    'end_time'          => $demo->end_time ?? '',
                    'title'             => "Demo: {$studentName}",
                    'student_name'      => $studentName,
                    'enquiry_id'        => $demo->enquiry_id,
                    'enquiry_code'      => $demo->enquiry?->enquiry_code,
                    'demo_class_id'     => $demo->id,
                    'demo_date'         => $demoDateStr,
                    'demo_date_iso'     => $demoDateIso,
                    'subject'           => $demo->subject,
                    'curriculum'        => $demo->curriculum ?: ($demo->enquiry?->curriculum ?? '-'),
                    'grade'             => $demo->grade ?: ($demo->enquiry?->grade ?? '-'),
                    'meet_link'         => $demo->meet_link,
                    'status'            => $demo->status,
                ];
                $demoList[] = $item;
                $demoMap[$key] = $item;
            }
        }

        // 4. Compute Overlap Maps for all common hours and scheduled slots
        $candidateSlots = array_unique(array_merge(
            Batch::getCommonHours(),
            collect($recurringList)->pluck('time_slot')->filter()->toArray(),
            collect($demoList)->pluck('time_slot')->filter()->toArray()
        ));
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        $recurringOverlapMap = $this->buildOverlapMap($recurringList, $recurringMap, $candidateSlots, $days, true);
        $demoOverlapMap = $this->buildOverlapMap($demoList, $demoMap, $candidateSlots, $days, false);

        if ($includeDemos) {
            $occupied = array_merge($recurringList, $demoList);
            $slotsMap = $recurringMap + $demoMap;
            $overlapMap = $recurringOverlapMap + $demoOverlapMap;
        } else {
            $occupied = $recurringList;
            $slotsMap = $recurringMap;
            $overlapMap = $recurringOverlapMap;
        }

        return [
            'list'             => $occupied,
            'map'              => $slotsMap,
            'overlap_map'      => $overlapMap,
            'demo_list'        => $demoList,
            'demo_map'         => $demoMap,
            'demo_overlap_map' => $demoOverlapMap,
        ];
    }

    /**
     * Build a map of overlapping candidate grid slots for a given list of occupied items.
     */
    protected function buildOverlapMap(
        array $items,
        array $directMap,
        array $candidateSlots,
        array $days,
        bool $skipDirect = true
    ): array {
        $map = [];
        foreach ($days as $d) {
            $onDay = array_values(array_filter($items, fn($item) => ucfirst(strtolower(trim($item['day']))) === $d));
            if (empty($onDay)) {
                continue;
            }

            foreach ($candidateSlots as $slot) {
                $key = "{$d}_{$slot}";
                if ($skipDirect && isset($directMap[$key])) {
                    continue;
                }

                $matches = [];
                foreach ($onDay as $occItem) {
                    if (Batch::slotsOverlap($slot, $occItem['time_slot'])) {
                        $matches[] = $occItem;
                    }
                }

                if (!empty($matches)) {
                    $first = $matches[0];
                    $dateSuffix = !empty($first['demo_date']) ? " on {$first['demo_date']}" : '';
                    $map[$key] = [
                        'conflicting_with' => $first,
                        'demos'            => $matches,
                        'message'          => "Overlaps with " . ($first['title'] ?? 'occupied class') . "{$dateSuffix} (" . $first['time_slot'] . ")",
                    ];
                }
            }
        }
        return $map;
    }

    /**
     * Check if a proposed day and time slot conflicts (overlaps) with any active schedule of this faculty.
     * Defaults to recurring schedules only ($includeDemos = false) so one-time demos do not block permanent weekly classes.
     * Returns the conflicting schedule item array, or null if free.
     */
    public function hasScheduleConflict(
        string $day,
        string $timeSlot,
        ?int $excludeBatchId = null,
        ?int $excludeTuitionSubjectId = null,
        ?int $excludeDemoClassId = null,
        bool $includeDemos = false
    ): ?array {
        $normalizedDay = ucfirst(strtolower(trim($day)));
        $schedules = $this->getAllOccupiedSchedules($excludeBatchId, $excludeTuitionSubjectId, $excludeDemoClassId, $includeDemos);

        foreach ($schedules['list'] as $item) {
            // Check day match
            if (ucfirst(strtolower(trim($item['day']))) !== $normalizedDay) {
                continue;
            }

            // Exclude specified batch, tuition, or demo (useful during update)
            if (!empty($excludeBatchId) && ($item['type'] ?? '') === 'batch' && ($item['batch_id'] ?? null) == $excludeBatchId) {
                continue;
            }
            if (!empty($excludeTuitionSubjectId) && ($item['type'] ?? '') === 'one_to_one' && ($item['tuition_subject_id'] ?? null) == $excludeTuitionSubjectId) {
                continue;
            }
            if (!empty($excludeDemoClassId) && ($item['type'] ?? '') === 'demo_class' && ($item['demo_class_id'] ?? null) == $excludeDemoClassId) {
                continue;
            }

            // Check overlap
            if (Batch::slotsOverlap($timeSlot, $item['time_slot'])) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Helper to safely extract list/array attributes whether stored as JSON array, raw JSON string, or comma-separated string.
     */
    public function getListAttributeValues(string $attribute, ?string $fallbackCol = null): array
    {
        $val = $this->getAttribute($attribute);
        if (empty($val)) {
            $raw = $this->getRawOriginal($attribute);
            if (is_string($raw) && trim($raw) !== '') {
                $decoded = json_decode($raw, true);
                $val = is_array($decoded) ? $decoded : array_map('trim', explode(',', $raw));
            }
        }
        if (empty($val) && $fallbackCol) {
            $fallback = $this->getAttribute($fallbackCol) ?? $this->getRawOriginal($fallbackCol);
            if (is_string($fallback) && trim($fallback) !== '') {
                $decoded = json_decode($fallback, true);
                $val = is_array($decoded) ? $decoded : array_map('trim', explode(',', $fallback));
            } elseif (is_array($fallback)) {
                $val = $fallback;
            }
        }
        return is_array($val) ? array_values(array_filter(array_map('trim', $val))) : (is_string($val) && trim($val) !== '' ? [trim($val)] : []);
    }

    /**
     * Normalize subject name to root keyword for comparison.
     */
    public static function normalizeSubject(string $subject): string
    {
        $s = strtolower(trim($subject));
        $s = preg_replace('/[^a-z0-9]/', '', $s);

        if (str_contains($s, 'math')) return 'math';
        if (str_contains($s, 'phys')) return 'phys';
        if (str_contains($s, 'chem')) return 'chem';
        if (str_contains($s, 'bio')) return 'bio';
        if (str_contains($s, 'comp') || str_contains($s, 'cs')) return 'cs';
        if (str_contains($s, 'eng')) return 'eng';
        if (str_contains($s, 'social') || str_contains($s, 'sst')) return 'social';
        if (str_contains($s, 'hist')) return 'hist';
        if (str_contains($s, 'geog')) return 'geog';
        if (str_contains($s, 'econ')) return 'econ';
        if (str_contains($s, 'account') || str_contains($s, 'acct')) return 'acct';
        if (str_contains($s, 'bus')) return 'bst';
        if (str_contains($s, 'hindi')) return 'hindi';
        if (str_contains($s, 'malayalam')) return 'malayalam';
        if (str_contains($s, 'arabic')) return 'arabic';
        if (str_contains($s, 'french')) return 'french';
        if (str_contains($s, 'german')) return 'german';
        if (str_contains($s, 'sanskrit')) return 'sanskrit';

        return $s;
    }

    /**
     * Retrieve active faculties matching given curriculum/course, grade, and subject.
     */
    public static function getMatchingFaculties($curriculum = null, $grade = null, $subject = null, $courseType = null)
    {
        $cLower = strtolower(trim((string) $curriculum));
        $cClean = preg_replace('/[^a-z0-9]/', '', $cLower);

        $gLower = strtolower(trim((string) $grade));
        $gClean = preg_replace('/[^a-z0-9]/', '', $gLower);
        preg_match('/\d+/', $gLower, $gNum);
        $gradeNumber = $gNum[0] ?? null;

        $sLower = strtolower(trim((string) $subject));
        $sClean = preg_replace('/[^a-z0-9]/', '', $sLower);
        $sRoot = self::normalizeSubject((string) $subject);

        return self::with('user')
            ->where(function ($q) {
                $q->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
                  ->orWhereNull('status');
            })
            ->get()
            ->filter(function ($f) use ($cLower, $cClean, $gLower, $gClean, $gradeNumber, $sLower, $sClean, $sRoot) {
                // 1. Curriculum / Course check
                $fCurrs = $f->getListAttributeValues('curriculums', 'curriculum');
                $cMatch = empty($cLower) || collect($fCurrs)->contains(function ($c) use ($cLower, $cClean) {
                    $cl = strtolower(trim($c));
                    $clClean = preg_replace('/[^a-z0-9]/', '', $cl);
                    return $cl === $cLower || $clClean === $cClean || str_contains($cl, $cLower) || str_contains($cLower, $cl);
                });

                // 2. Grade check
                $fGrades = $f->getListAttributeValues('grades');
                $gMatch = empty($gLower) || collect($fGrades)->contains(function ($g) use ($gLower, $gClean, $gradeNumber) {
                    $gl = strtolower(trim($g));
                    $glClean = preg_replace('/[^a-z0-9]/', '', $gl);
                    if ($gl === $gLower || $glClean === $gClean || str_contains($gl, $gLower) || str_contains($gLower, $gl)) {
                        return true;
                    }
                    if ($gradeNumber !== null) {
                        preg_match('/\d+/', $gl, $fNum);
                        if (!empty($fNum[0]) && $fNum[0] === $gradeNumber) {
                            return true;
                        }
                    }
                    return false;
                });

                // 3. Subject check (matching applied subject)
                $fSubjs = $f->getListAttributeValues('subjects');
                $sMatch = empty($sLower) || collect($fSubjs)->contains(function ($s) use ($sLower, $sClean, $sRoot) {
                    $sl = strtolower(trim($s));
                    $slClean = preg_replace('/[^a-z0-9]/', '', $sl);
                    $slRoot = Faculty::normalizeSubject($s);
                    return $sl === $sLower 
                        || $slClean === $sClean 
                        || (!empty($sRoot) && $slRoot === $sRoot)
                        || str_contains($sl, $sLower) 
                        || str_contains($sLower, $sl);
                });

                return $cMatch && $gMatch && $sMatch;
            })
            ->values();
    }
}

