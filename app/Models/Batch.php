<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    use HasFactory;

    protected $table = 'batches';

    protected $fillable = [
        'batch_code',
        'batch_name',
        'start_date',
        'end_date',
        'curriculum',
        'grade',
        'subject',
        'faculty_id',
        'days',
        'time_slots',
        'schedules',
        'status',
        'max_students',
        'description',
    ];

    public const DAYS_OF_WEEK = [
        'Sunday',
        'Monday',
        'Tuesday',
        'Wednesday',
        'Thursday',
        'Friday',
        'Saturday',
    ];

    /**
     * Standard 24-hour 1-hour time slots with 15-minute staggered intervals.
     */
    public static function getTimeSlots(): array
    {
        $slots = [];
        for ($hour = 0; $hour < 24; $hour++) {
            foreach ([0, 15, 30, 45] as $min) {
                $startH = str_pad($hour, 2, '0', STR_PAD_LEFT);
                $startM = str_pad($min, 2, '0', STR_PAD_LEFT);
                $startTime = "{$startH}:{$startM}";

                $endTotalMin = ($hour * 60 + $min + 60) % 1440;
                $endH = str_pad(intdiv($endTotalMin, 60), 2, '0', STR_PAD_LEFT);
                $endM = str_pad($endTotalMin % 60, 2, '0', STR_PAD_LEFT);
                $endTime = "{$endH}:{$endM}";

                $key = "{$startTime} - {$endTime}";

                $startDt = \Carbon\Carbon::createFromTime($hour, $min);
                $endDt = (clone $startDt)->addHour();
                $label = "{$key} (" . $startDt->format('h:i A') . " - " . $endDt->format('h:i A') . ")";

                $slots[$key] = $label;
            }
        }

        return $slots;
    }

    /**
     * Get common standard daytime hours (07:00 - 22:00 in 15-min staggered steps).
     */
    public static function getCommonHours(): array
    {
        $common = [];
        for ($hour = 7; $hour <= 21; $hour++) {
            foreach ([0, 15, 30, 45] as $min) {
                $startH = str_pad($hour, 2, '0', STR_PAD_LEFT);
                $startM = str_pad($min, 2, '0', STR_PAD_LEFT);
                $startTime = "{$startH}:{$startM}";

                $endTotalMin = ($hour * 60 + $min + 60) % 1440;
                $endH = str_pad(intdiv($endTotalMin, 60), 2, '0', STR_PAD_LEFT);
                $endM = str_pad($endTotalMin % 60, 2, '0', STR_PAD_LEFT);
                $endTime = "{$endH}:{$endM}";

                $common[] = "{$startTime} - {$endTime}";
            }
        }
        $common[] = "22:00 - 23:00";

        return $common;
    }

    /**
     * Get 30-minute time slots for Demo Classes (07:00 - 22:30 in 15-min staggered intervals).
     * Includes clean half-hours (e.g. 07:00 - 07:30, 07:30 - 08:00) as well as staggered slots.
     */
    public static function getDemo30MinSlots(): array
    {
        $slots = [];
        for ($hour = 7; $hour <= 22; $hour++) {
            foreach ([0, 15, 30, 45] as $min) {
                if ($hour === 22 && $min > 0) {
                    break;
                }
                $startH = str_pad($hour, 2, '0', STR_PAD_LEFT);
                $startM = str_pad($min, 2, '0', STR_PAD_LEFT);
                $startTime = "{$startH}:{$startM}";

                $endTotalMin = ($hour * 60 + $min + 30) % 1440;
                $endH = str_pad(intdiv($endTotalMin, 60), 2, '0', STR_PAD_LEFT);
                $endM = str_pad($endTotalMin % 60, 2, '0', STR_PAD_LEFT);
                $endTime = "{$endH}:{$endM}";

                $slots[] = "{$startTime} - {$endTime}";
            }
        }
        $slots[] = "22:00 - 22:30";

        return array_values(array_unique($slots));
    }

    /**
     * Parse a time slot string into start and end minutes from midnight.
     * E.g. "13:30 - 14:30" => start: 810, end: 870
     */
    public static function parseSlotTimes(string $slot): ?array
    {
        $parts = explode('-', $slot);
        if (count($parts) < 2) {
            return null;
        }

        $rawStart = trim($parts[0]);
        $rawEnd = trim($parts[1]);

        // Clean any extra labels (e.g. "13:30 (01:30 PM)")
        $rawStart = preg_replace('/\s*\(.*\)/', '', $rawStart);
        $rawEnd = preg_replace('/\s*\(.*\)/', '', $rawEnd);

        try {
            $startDt = \Carbon\Carbon::parse($rawStart);
            $endDt = \Carbon\Carbon::parse($rawEnd);
        } catch (\Exception $e) {
            return null;
        }

        $startMinutes = $startDt->hour * 60 + $startDt->minute;
        $endMinutes = $endDt->hour * 60 + $endDt->minute;

        // If end time is 00:00 or less than start time, it wraps to next day
        if ($endMinutes <= $startMinutes) {
            $endMinutes += 1440;
        }

        return [
            'start_time'    => $startDt->format('H:i'),
            'end_time'      => $endDt->format('H:i'),
            'start_minutes' => $startMinutes,
            'end_minutes'   => $endMinutes,
        ];
    }

    /**
     * Determine whether two time slots overlap in interval.
     */
    public static function slotsOverlap(string $slotA, string $slotB): bool
    {
        $a = self::parseSlotTimes($slotA);
        $b = self::parseSlotTimes($slotB);

        if (!$a || !$b) {
            return trim($slotA) === trim($slotB);
        }

        // Two intervals [S1, E1) and [S2, E2) overlap iff S1 < E2 and E1 > S2
        return ($a['start_minutes'] < $b['end_minutes']) && ($a['end_minutes'] > $b['start_minutes']);
    }

    /**
     * Validate that an array of schedule items has no mutual overlaps on the same day.
     * Returns conflict info array if an overlap is found, or null if clean.
     *
     * @param array $schedules Array of ['day' => ..., 'time_slot' => ...]
     * @return array|null
     */
    public static function validateMutualScheduleOverlaps(array $schedules): ?array
    {
        $count = count($schedules);
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                $dayA = ucfirst(strtolower(trim($schedules[$i]['day'] ?? '')));
                $dayB = ucfirst(strtolower(trim($schedules[$j]['day'] ?? '')));
                if (!empty($dayA) && $dayA === $dayB) {
                    $slotA = trim($schedules[$i]['time_slot'] ?? '');
                    $slotB = trim($schedules[$j]['time_slot'] ?? '');
                    if (!empty($slotA) && !empty($slotB) && self::slotsOverlap($slotA, $slotB)) {
                        return [
                            'day'     => $dayA,
                            'slot_a'  => $slotA,
                            'slot_b'  => $slotB,
                            'message' => "Schedule conflict: {$dayA} ({$slotA}) and {$dayA} ({$slotB}) overlap. Each class session must be non-overlapping."
                        ];
                    }
                }
            }
        }
        return null;
    }

    /**
     * Associated faculty / tutor assigned to this batch.
     */
    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    /**
     * Relational schedule entries.
     */
    public function batchSchedules()
    {
        return $this->hasMany(BatchSchedule::class, 'batch_id');
    }

    /**
     * Persistent Google Meet classroom link for this batch.
     */
    public function googleMeetLink()
    {
        return $this->hasOne(GoogleMeetLink::class, 'batch_id');
    }

    /**
     * Get or create persistent Google Meet link for this batch.
     */
    public function getOrCreateMeetLink(int $validityMonths = 12, ?string $customLink = null): GoogleMeetLink
    {
        return \App\Services\GoogleMeetService::getOrCreateForBatch($this, $validityMonths, $customLink);
    }

    protected $casts = [
        'start_date'   => 'date',
        'end_date'     => 'date',
        'max_students' => 'integer',
        'days'         => 'array',
        'time_slots'   => 'array',
        'schedules'    => 'array',
    ];

    /**
     * Get human-friendly formatted schedule string.
     * e.g. "Sunday, Tuesday (14:00 - 15:00)" or "Sunday: 14:00 - 15:00, Tuesday: 16:00 - 17:00"
     */
    public function getFormattedScheduleAttribute(): string
    {
        $scheds = $this->schedules;
        if (!is_array($scheds) || empty($scheds)) {
            if (!empty($this->days) && !empty($this->time_slots)) {
                $daysStr = implode(', ', (array) $this->days);
                $slotsStr = implode(', ', (array) $this->time_slots);
                return "{$daysStr} ({$slotsStr})";
            }
            return 'Schedule not set';
        }

        // Group by time_slot if all share the same slot
        $grouped = [];
        foreach ($scheds as $item) {
            $day = $item['day'] ?? '';
            $slot = $item['time_slot'] ?? '';
            if ($day && $slot) {
                $grouped[$slot][] = $day;
            }
        }

        if (count($grouped) === 1) {
            $slot = array_key_first($grouped);
            $days = implode(', ', $grouped[$slot]);
            return "{$days} ({$slot})";
        }

        $parts = [];
        foreach ($scheds as $item) {
            $day = $item['day'] ?? '';
            $slot = $item['time_slot'] ?? '';
            if ($day && $slot) {
                $parts[] = "{$day} ({$slot})";
            }
        }

        return !empty($parts) ? implode(' • ', $parts) : 'Schedule not set';
    }

    /**
     * Get formatted schedule converted to target timezone.
     */
    public function getFormattedScheduleForTimezone(?string $targetTz, ?string $targetCountry = null): string
    {
        $facultyTz = \App\Services\TimezoneService::normalizeTimezone($this->faculty?->timezone, $this->faculty?->country);
        $studentTz = \App\Services\TimezoneService::normalizeTimezone($targetTz, $targetCountry);

        if ($facultyTz === $studentTz) {
            return $this->formatted_schedule;
        }

        $scheds = $this->schedules;
        if (empty($scheds) && $this->batchSchedules && $this->batchSchedules->isNotEmpty()) {
            $scheds = $this->batchSchedules->toArray();
        }

        if (empty($scheds) && !empty($this->days) && !empty($this->time_slots)) {
            $scheds = [];
            foreach ((array)$this->days as $d) {
                foreach ((array)$this->time_slots as $ts) {
                    $scheds[] = ['day' => $d, 'time_slot' => $ts];
                }
            }
        }

        return \App\Services\TimezoneService::formatScheduleString($scheds ?: [], $facultyTz, $studentTz);
    }

    /**
     * Generate next sequential Batch ID (e.g., RSBAT-0000001).
     */
    public static function generateBatchCode(): string
    {
        $lastBatch = self::orderBy('id', 'desc')->first();

        if (!$lastBatch || empty($lastBatch->batch_code)) {
            return 'RSBAT-0000001';
        }

        if (preg_match('/RSBAT-(\d+)/', $lastBatch->batch_code, $matches)) {
            $number = intval($matches[1]) + 1;
        } else {
            $number = $lastBatch->id + 1;
        }

        return 'RSBAT-' . str_pad($number, 7, '0', STR_PAD_LEFT);
    }

    /**
     * Associated tuition subjects enrolled in this batch.
     */
    public function tuitionSubjects()
    {
        return $this->belongsToMany(TuitionSubject::class, 'batch_students', 'batch_id', 'tuition_subject_id')
                    ->withPivot('student_detail_id', 'assigned_date')
                    ->withTimestamps();
    }

    /**
     * Associated student details enrolled in this batch.
     */
    public function studentDetails()
    {
        return $this->belongsToMany(StudentDetail::class, 'batch_students', 'batch_id', 'student_detail_id')
                    ->withPivot('tuition_subject_id', 'assigned_date')
                    ->withTimestamps();
    }

    public function tuitionPayments()
    {
        return $this->hasMany(TuitionPayment::class, 'batch_id');
    }

    public function facultyNotes()
    {
        return $this->hasMany(FacultyNote::class, 'batch_id');
    }

    public function dailyClassSessions()
    {
        return $this->hasMany(DailyClassSession::class, 'batch_id');
    }

    /**
     * Check if this batch has reached maximum capacity.
     */
    public function isFull(): bool
    {
        $count = $this->relationLoaded('tuitionSubjects') 
            ? $this->tuitionSubjects->count() 
            : ($this->tuition_subjects_count ?? $this->tuitionSubjects()->count());

        return $count >= ($this->max_students ?? 12);
    }

    /**
     * Normalize a subject string for comparison (e.g. Maths, Mathematics -> math).
     */
    public static function normalizeSubject(string $subject): string
    {
        $s = strtolower(trim($subject));
        if (str_contains($s, 'math')) return 'math';
        if (str_contains($s, 'chem')) return 'chem';
        if (str_contains($s, 'phys')) return 'phys';
        if (str_contains($s, 'bio')) return 'bio';
        if (str_contains($s, 'eng')) return 'eng';
        if (str_contains($s, 'sci')) return 'sci';
        if (str_contains($s, 'comp') || str_contains($s, 'cs') || str_contains($s, 'informatic') || str_contains($s, 'ip')) return 'comp';
        if (str_contains($s, 'account')) return 'account';
        if (str_contains($s, 'econ')) return 'econ';
        if (str_contains($s, 'soc') || str_contains($s, 'sst')) return 'soc';
        return preg_replace('/[^a-z0-9]/', '', $s);
    }

    /**
     * Retrieve open batches that match the given curriculum, grade, and subject.
     */
    public static function getMatchingBatches($curriculum = null, $grade = null, $subject = null)
    {
        $curr = strtolower(trim((string) $curriculum));
        $currClean = preg_replace('/[^a-z0-9]/', '', $curr);

        $grd = strtolower(trim((string) $grade));
        $grdClean = preg_replace('/[^a-z0-9]/', '', $grd);
        preg_match('/\d+/', $grd, $grdNum);
        $gradeNumber = $grdNum[0] ?? null;

        $subjRoot = self::normalizeSubject((string) $subject);
        $subjRaw = strtolower(trim((string) $subject));
        $subjClean = preg_replace('/[^a-z0-9]/', '', $subjRaw);

        return self::with(['faculty.user'])
            ->withCount('tuitionSubjects')
            ->where(function ($q) {
                $q->whereNull('status')
                  ->orWhereIn('status', ['open', 'Open', 'OPEN', 'active']);
            })
            ->get()
            ->filter(function ($b) use ($curr, $currClean, $grd, $grdClean, $gradeNumber, $subjRoot, $subjRaw, $subjClean) {
                // 1. Curriculum check
                $bCurr = strtolower(trim($b->curriculum));
                $bCurrClean = preg_replace('/[^a-z0-9]/', '', $bCurr);
                $cMatch = empty($curr) || $bCurr === $curr || $bCurrClean === $currClean || str_contains($bCurr, $curr) || str_contains($curr, $bCurr);

                // 2. Grade check
                $bGrd = strtolower(trim($b->grade));
                $bGrdClean = preg_replace('/[^a-z0-9]/', '', $bGrd);
                preg_match('/\d+/', $bGrd, $bNum);
                $bGradeNumber = $bNum[0] ?? null;

                $gMatch = empty($grd) || $bGrd === $grd || $bGrdClean === $grdClean || str_contains($bGrd, $grd) || str_contains($grd, $bGrd);
                if (!$gMatch && $gradeNumber !== null && $bGradeNumber !== null) {
                    $gMatch = ($gradeNumber === $bGradeNumber);
                }

                // 3. Subject check (handles Maths vs Mathematics, Chem vs Chemistry, etc.)
                $bSubjRoot = self::normalizeSubject((string) $b->subject);
                $bSubjRaw = strtolower(trim((string) $b->subject));
                $bSubjClean = preg_replace('/[^a-z0-9]/', '', $bSubjRaw);
                $sMatch = empty($subjRaw) 
                    || $bSubjRaw === $subjRaw 
                    || $bSubjClean === $subjClean
                    || (!empty($subjRoot) && $bSubjRoot === $subjRoot)
                    || str_contains($bSubjRaw, $subjRaw) 
                    || str_contains($subjRaw, $bSubjRaw);

                return $cMatch && $gMatch && $sMatch;
            })->values();
    }
}

