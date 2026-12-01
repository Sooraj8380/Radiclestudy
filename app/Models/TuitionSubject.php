<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TuitionSubject extends Model
{
    use HasFactory;

    protected $table = 'tuition_subjects';

    protected $fillable = [
        'student_detail_id',
        'application_id',
        'faculty_id',
        'curriculum',
        'grade',
        'course_type',
        'subjects',
        'monthly_fee',
        'hourly_fee',
        'days',
        'time_slots',
        'schedules',
        'joined_date',
        'status',
        'dropped_date',
        'drop_reason',
        'completed_date',
    ];

    protected $casts = [
        'joined_date'    => 'date',
        'dropped_date'   => 'date',
        'completed_date' => 'date',
        'monthly_fee'  => 'decimal:2',
        'hourly_fee'   => 'decimal:2',
        'days'         => 'array',
        'time_slots'   => 'array',
        'schedules'    => 'array',
    ];

    public function tuitionSchedules()
    {
        return $this->hasMany(TuitionSubjectSchedule::class, 'tuition_subject_id');
    }

    /**
     * Get human-friendly formatted schedule string.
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
        if (empty($scheds) && $this->tuitionSchedules && $this->tuitionSchedules->isNotEmpty()) {
            $scheds = $this->tuitionSchedules->toArray();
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

    public function studentDetail()
    {
        return $this->belongsTo(StudentDetail::class, 'student_detail_id');
    }

    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }

    public function tuitionPayments()
    {
        return $this->hasMany(TuitionPayment::class, 'tuition_subject_id');
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    public function batches()
    {
        return $this->belongsToMany(Batch::class, 'batch_students', 'tuition_subject_id', 'batch_id')
                    ->withPivot('student_detail_id', 'assigned_date')
                    ->withTimestamps();
    }

    /**
     * Alias for batches relation.
     */
    public function batch()
    {
        return $this->batches();
    }

    /**
     * Get the first assigned batch if any.
     */
    public function getAssignedBatchAttribute()
    {
        return $this->batches->first();
    }

    /**
     * Check if this tuition subject is in individual 1-on-1 mode (no batch assigned).
     */
    public function getIsIndividualAttribute(): bool
    {
        return $this->batches->isEmpty();
    }

    /**
     * Google Meet link directly attached to this 1-on-1 tuition subject.
     */
    public function googleMeetLink()
    {
        return $this->hasOne(GoogleMeetLink::class, 'tuition_subject_id');
    }

    /**
     * Get effective Google Meet link (batch classroom link if assigned to batch, or 1-on-1 link).
     */
    public function getEffectiveMeetLinkAttribute(): ?GoogleMeetLink
    {
        $batch = $this->assigned_batch;
        if ($batch && $batch->googleMeetLink) {
            return $batch->googleMeetLink;
        }

        return $this->googleMeetLink;
    }

    /**
     * Get or create persistent Google Meet link for 1-on-1 tuition subject.
     */
    public function getOrCreateMeetLink(int $validityMonths = 12, ?string $customLink = null): GoogleMeetLink
    {
        return \App\Services\GoogleMeetService::getOrCreateForTuitionSubject($this, $validityMonths, $customLink);
    }

    public function extraHourAssignments()
    {
        return $this->hasMany(ExtraHourAssignment::class, 'tuition_subject_id');
    }

    public function dailyClassSessions()
    {
        return $this->hasMany(DailyClassSession::class, 'tuition_subject_id');
    }
}

