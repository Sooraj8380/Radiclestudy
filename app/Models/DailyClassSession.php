<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyClassSession extends Model
{
    use HasFactory;

    protected $table = 'daily_class_sessions';

    protected $fillable = [
        'session_date',
        'faculty_id',
        'class_type',
        'batch_id',
        'tuition_subject_id',
        'demo_class_id',
        'day',
        'time_slot',
        'start_time',
        'end_time',
        'subject',
        'status',
        'is_rescheduled',
        'is_extra_hour',
        'extra_hour_assignment_id',
        'billed_in_invoice_id',
        'rescheduled_from_session_id',
        'rescheduled_to_session_id',
        'reschedule_reason',
        'attendance_taken',
        'attendance_taken_at',
        'topics_covered',
        'faculty_notes',
        'reason',
        'status_updated_at',
        'faculty_reminder_sent_at',
        'student_reminder_sent_at',
        'status_notification_sent_at',
        'updated_by',
    ];

    protected $casts = [
        'session_date'                => 'date',
        'is_rescheduled'              => 'boolean',
        'is_extra_hour'               => 'boolean',
        'attendance_taken'            => 'boolean',
        'attendance_taken_at'         => 'datetime',
        'status_updated_at'           => 'datetime',
        'faculty_reminder_sent_at'    => 'datetime',
        'student_reminder_sent_at'    => 'datetime',
        'status_notification_sent_at' => 'datetime',
    ];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function tuitionSubject()
    {
        return $this->belongsTo(TuitionSubject::class, 'tuition_subject_id');
    }

    public function demoClass()
    {
        return $this->belongsTo(EnquiryDemoClass::class, 'demo_class_id');
    }

    public function extraHourAssignment()
    {
        return $this->belongsTo(ExtraHourAssignment::class, 'extra_hour_assignment_id');
    }

    public function billedInvoice()
    {
        return $this->belongsTo(TuitionInvoice::class, 'billed_in_invoice_id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function rescheduledTo()
    {
        return $this->belongsTo(DailyClassSession::class, 'rescheduled_to_session_id');
    }

    public function rescheduledFrom()
    {
        return $this->belongsTo(DailyClassSession::class, 'rescheduled_from_session_id');
    }

    public function studentAttendances()
    {
        return $this->hasMany(DailyClassSessionStudent::class, 'daily_class_session_id');
    }

    public function dailyClassSessionStudents()
    {
        return $this->hasMany(DailyClassSessionStudent::class, 'daily_class_session_id');
    }

    public function getStudentAttendance($studentDetailId): ?DailyClassSessionStudent
    {
        if ($this->relationLoaded('studentAttendances')) {
            return $this->studentAttendances->firstWhere('student_detail_id', $studentDetailId);
        }
        return $this->studentAttendances()->where('student_detail_id', $studentDetailId)->first();
    }

    /**
     * Get Collection of all enrolled StudentDetail models for this class session.
     */
    public function getEnrolledStudents()
    {
        // Individual extra hours (even when linked to a batch subject) belong only to that student
        if ($this->is_extra_hour && $this->tuition_subject_id) {
            $this->loadMissing('tuitionSubject.studentDetail');
            if ($this->tuitionSubject) {
                if (in_array($this->tuitionSubject->status, ['dropped', 'completed']) && !$this->attendance_taken) {
                    return collect();
                }
                $student = $this->tuitionSubject->studentDetail;
                return $student ? collect([$student]) : collect();
            }
        }

        if ($this->class_type === 'batch' && $this->batch) {
            $this->batch->loadMissing(['studentDetails', 'tuitionSubjects.studentDetail']);
            if ($this->batch->studentDetails && $this->batch->studentDetails->isNotEmpty()) {
                return $this->batch->studentDetails->filter(function ($student) {
                    $pivotTuitionId = $student->pivot->tuition_subject_id ?? null;
                    if ($pivotTuitionId) {
                        $ts = TuitionSubject::find($pivotTuitionId);
                        if ($ts && in_array($ts->status, ['dropped', 'completed'])) {
                            return false;
                        }
                    }
                    return true;
                })->unique('id')->values();
            }
            return $this->batch->tuitionSubjects->where('status', 'active')->pluck('studentDetail')->filter()->unique('id')->values();
        }

        if ($this->class_type === 'one_to_one' && $this->tuitionSubject) {
            if (in_array($this->tuitionSubject->status, ['dropped', 'completed']) && !$this->attendance_taken) {
                return collect();
            }
            $this->tuitionSubject->loadMissing('studentDetail');
            $student = $this->tuitionSubject->studentDetail;
            return $student ? collect([$student]) : collect();
        }

        return collect();
    }

    /**
     * Get comprehensive attendance summary metrics for this session.
     */
    public function getAttendanceSummaryAttribute(): array
    {
        $enrolled = $this->getEnrolledStudents();
        $total = $enrolled->count();

        $attendances = $this->relationLoaded('studentAttendances') 
            ? $this->studentAttendances 
            : $this->studentAttendances()->get();

        $present = 0;
        $absent = 0;
        $late = 0;

        foreach ($enrolled as $st) {
            $att = $attendances->firstWhere('student_detail_id', $st->id);
            if ($att) {
                if ($att->attendance_status === 'present') {
                    $present++;
                } elseif ($att->attendance_status === 'absent') {
                    $absent++;
                } elseif ($att->attendance_status === 'late') {
                    $late++;
                }
            }
        }

        $markedCount = $present + $absent + $late;
        $percentage = ($total > 0 && $markedCount > 0) ? round(($present + $late) / $total * 100, 1) : 0;

        return [
            'total'        => $total,
            'present'      => $present,
            'absent'       => $absent,
            'late'         => $late,
            'marked_count' => $markedCount,
            'percentage'   => $percentage,
            'is_taken'     => (bool) $this->attendance_taken,
        ];
    }

    /**
     * Get human-friendly class title.
     */
    public function getTitleAttribute(): string
    {
        if ($this->class_type === 'batch' && $this->batch) {
            return $this->batch->batch_name ?? ('Batch #' . $this->batch_id);
        }

        if ($this->class_type === 'one_to_one' && $this->tuitionSubject) {
            $student = $this->tuitionSubject->studentDetail;
            return $student ? "1-on-1: {$student->student_name}" : '1-on-1 Tuition';
        }

        if ($this->class_type === 'demo_class' && $this->demoClass) {
            $enquiry = $this->demoClass->enquiry;
            $sName = $enquiry?->student_name ?: ($enquiry?->parent_name ?: 'Demo Student');
            return "Demo: {$sName}";
        }

        return 'Class Session';
    }

    /**
     * Get Curriculum for this class session.
     */
    public function getCurriculumAttribute(): ?string
    {
        if ($this->class_type === 'batch' && $this->batch) {
            return $this->batch->curriculum;
        }
        if ($this->class_type === 'one_to_one' && $this->tuitionSubject) {
            return $this->tuitionSubject->curriculum;
        }
        if ($this->class_type === 'demo_class' && $this->demoClass) {
            return $this->demoClass->curriculum;
        }
        return null;
    }

    /**
     * Get Grade for this class session.
     */
    public function getGradeAttribute(): ?string
    {
        if ($this->class_type === 'batch' && $this->batch) {
            return $this->batch->grade;
        }
        if ($this->class_type === 'one_to_one' && $this->tuitionSubject) {
            return $this->tuitionSubject->grade;
        }
        if ($this->class_type === 'demo_class' && $this->demoClass) {
            return $this->demoClass->grade;
        }
        return null;
    }

    /**
     * Get active Google Meet link.
     */
    public function getMeetLinkAttribute(): ?string
    {
        if ($this->class_type === 'batch' && $this->batch) {
            return $this->batch->googleMeetLink?->meet_link ?: null;
        }
        if ($this->class_type === 'one_to_one' && $this->tuitionSubject) {
            return $this->tuitionSubject->effective_meet_link?->meet_link ?: null;
        }
        if ($this->class_type === 'demo_class' && $this->demoClass) {
            return $this->demoClass->meet_link ?: null;
        }
        return null;
    }

    /**
     * Get all recipients (students) with their phone number & name.
     */
    public function getRecipients(): array
    {
        $recipients = [];

        if ($this->class_type === 'batch' && $this->batch) {
            $this->batch->loadMissing('tuitionSubjects.studentDetail');
            foreach ($this->batch->tuitionSubjects as $ts) {
                if ($ts->studentDetail && !empty($ts->studentDetail->phone_number)) {
                    $recipients[] = [
                        'student_id' => $ts->studentDetail->id,
                        'name'       => $ts->studentDetail->student_name,
                        'phone'      => $ts->studentDetail->phone_number,
                        'country'    => $ts->studentDetail->country,
                    ];
                }
            }
        } elseif ($this->class_type === 'one_to_one' && $this->tuitionSubject) {
            $this->tuitionSubject->loadMissing('studentDetail');
            $student = $this->tuitionSubject->studentDetail;
            if ($student && !empty($student->phone_number)) {
                $recipients[] = [
                    'student_id' => $student->id,
                    'name'       => $student->student_name,
                    'phone'      => $student->phone_number,
                    'country'    => $student->country,
                ];
            }
        } elseif ($this->class_type === 'demo_class' && $this->demoClass) {
            $this->demoClass->loadMissing('enquiry');
            $enquiry = $this->demoClass->enquiry;
            if ($enquiry && !empty($enquiry->whatsapp_number)) {
                $recipients[] = [
                    'name'    => $enquiry->student_name ?: ($enquiry->parent_name ?: 'Student'),
                    'phone'   => $enquiry->whatsapp_number,
                    'country' => $enquiry->country,
                ];
            }
        }

        return $recipients;
    }

    /**
     * Scope for today's sessions.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('session_date', Carbon::today());
    }

    /**
     * Scope for a specific date.
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('session_date', $date);
    }

    public function scopeCancelledPendingReschedule($query)
    {
        return $query->where('status', 'cancelled')->whereNull('rescheduled_to_session_id');
    }

    public function scopeCancelledRescheduled($query)
    {
        return $query->where('status', 'cancelled')->whereNotNull('rescheduled_to_session_id');
    }

    public function scopeRescheduledCompleted($query)
    {
        return $query->where('status', 'cancelled')
            ->whereHas('rescheduledTo', function ($q) {
                $q->where(function ($sub) {
                    $sub->where('status', 'completed')
                        ->orWhere('attendance_taken', true);
                });
            });
    }

    public function scopeRescheduledUpcoming($query)
    {
        return $query->where('status', 'cancelled')
            ->whereHas('rescheduledTo', function ($q) {
                $q->whereIn('status', ['available', 'pending'])
                  ->where('attendance_taken', false);
            });
    }

    public function getRescheduleStageAttribute(): string
    {
        if ($this->status !== 'cancelled') {
            return $this->is_rescheduled ? 'rescheduled_makeup' : 'normal';
        }
        if (!$this->rescheduled_to_session_id) {
            return 'pending_reschedule';
        }
        $target = $this->relationLoaded('rescheduledTo') ? $this->rescheduledTo : $this->rescheduledTo()->first();
        if (!$target) {
            return 'pending_reschedule';
        }
        if ($target->status === 'completed' || $target->attendance_taken) {
            return 'completed_after_reschedule';
        }
        return 'rescheduled_upcoming';
    }

    /**
     * Synchronize and populate DailyClassSession records for a given faculty and date.
     */
    public static function syncFacultySessions(Faculty $faculty, string $date, string $dayName): void
    {
        // 1. Batches with schedules matching $dayName
        $batches = Batch::with(['batchSchedules', 'tuitionSubjects.studentDetail', 'googleMeetLink'])
            ->where('faculty_id', $faculty->id)
            ->where('status', '!=', 'cancelled')
            ->get();

        foreach ($batches as $batch) {
            $matchedSchedules = [];

            if ($batch->batchSchedules && $batch->batchSchedules->isNotEmpty()) {
                foreach ($batch->batchSchedules as $bs) {
                    if (strcasecmp(trim($bs->day), $dayName) === 0) {
                        $matchedSchedules[] = [
                            'time_slot'  => $bs->time_slot,
                            'start_time' => $bs->start_time,
                            'end_time'   => $bs->end_time,
                        ];
                    }
                }
            } elseif (is_array($batch->schedules)) {
                foreach ($batch->schedules as $bs) {
                    if (strcasecmp(trim($bs['day'] ?? ''), $dayName) === 0) {
                        $matchedSchedules[] = [
                            'time_slot'  => $bs['time_slot'] ?? '',
                            'start_time' => $bs['start_time'] ?? '',
                            'end_time'   => $bs['end_time'] ?? '',
                        ];
                    }
                }
            }

            foreach ($matchedSchedules as $slot) {
                self::firstOrCreate([
                    'session_date' => $date,
                    'faculty_id'   => $faculty->id,
                    'class_type'   => 'batch',
                    'batch_id'     => $batch->id,
                    'time_slot'    => $slot['time_slot'],
                ], [
                    'day'        => $dayName,
                    'start_time' => $slot['start_time'],
                    'end_time'   => $slot['end_time'],
                    'subject'    => $batch->subject,
                    'status'     => 'available', // Default is available unless marked unavailable or cancelled
                ]);
            }
        }

        // 2. 1-on-1 Tuition Subjects matching $dayName
        $tuitions = TuitionSubject::with(['tuitionSchedules', 'studentDetail', 'googleMeetLink'])
            ->where('faculty_id', $faculty->id)
            ->where('status', 'active')
            ->whereDoesntHave('batches')
            ->get();

        foreach ($tuitions as $t) {
            $matchedSchedules = [];

            if ($t->tuitionSchedules && $t->tuitionSchedules->isNotEmpty()) {
                foreach ($t->tuitionSchedules as $ts) {
                    if (strcasecmp(trim($ts->day), $dayName) === 0) {
                        $matchedSchedules[] = [
                            'time_slot'  => $ts->time_slot,
                            'start_time' => $ts->start_time,
                            'end_time'   => $ts->end_time,
                        ];
                    }
                }
            } elseif (is_array($t->schedules)) {
                foreach ($t->schedules as $ts) {
                    if (strcasecmp(trim($ts['day'] ?? ''), $dayName) === 0) {
                        $matchedSchedules[] = [
                            'time_slot'  => $ts['time_slot'] ?? '',
                            'start_time' => $ts['start_time'] ?? '',
                            'end_time'   => $ts['end_time'] ?? '',
                        ];
                    }
                }
            }

            foreach ($matchedSchedules as $slot) {
                self::firstOrCreate([
                    'session_date'       => $date,
                    'faculty_id'         => $faculty->id,
                    'class_type'         => 'one_to_one',
                    'tuition_subject_id' => $t->id,
                    'time_slot'          => $slot['time_slot'],
                ], [
                    'day'        => $dayName,
                    'start_time' => $slot['start_time'],
                    'end_time'   => $slot['end_time'],
                    'subject'    => $t->subjects,
                    'status'     => 'available', // Default is available unless marked unavailable or cancelled
                ]);
            }
        }

        // 3. Demo classes matching $date
        $demos = EnquiryDemoClass::with('enquiry')
            ->where('faculty_id', $faculty->id)
            ->whereDate('demo_date', $date)
            ->where('status', '!=', 'cancelled')
            ->get();

        foreach ($demos as $demo) {
            self::firstOrCreate([
                'session_date'  => $date,
                'faculty_id'    => $faculty->id,
                'class_type'    => 'demo_class',
                'demo_class_id' => $demo->id,
                'time_slot'     => $demo->time_slot,
            ], [
                'day'        => $dayName,
                'start_time' => $demo->start_time,
                'end_time'   => $demo->end_time,
                'subject'    => $demo->subject,
                'status'     => 'available', // Default is available unless marked unavailable or cancelled
            ]);
        }

        // 4. Ensure any existing legacy 'pending' sessions for this faculty/date are automatically marked 'available'
        self::where('faculty_id', $faculty->id)
            ->whereDate('session_date', $date)
            ->where('status', 'pending')
            ->update(['status' => 'available']);
    }
}
