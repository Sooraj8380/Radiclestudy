<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Services\TimezoneService;

class StudentDetail extends Model
{
    use HasFactory;

    protected $table = 'student_details';

    protected $fillable = [
        'enrollment_number',
        'student_name',
        'student_type',
        'dob',
        'age',
        'gender',
        'parent_name',
        'relationship',
        'phone_number',
        'email',
        'location',
        'country',
        'timezone',
        'status',
    ];

    /**
     * Generate unique sequential Enrollment Number (e.g. RSENR-0000001).
     */
    public static function generateEnrollmentNumber(): string
    {
        $lastStudent = self::orderBy('id', 'desc')->first();

        if (!$lastStudent || empty($lastStudent->enrollment_number)) {
            return 'RSENR-0000001';
        }

        if (preg_match('/RSENR-(\d+)/', $lastStudent->enrollment_number, $matches)) {
            $number = intval($matches[1]) + 1;
        } elseif (preg_match('/RSE-(\d+)/', $lastStudent->enrollment_number, $matches)) {
            $number = intval($matches[1]) + 1;
        } else {
            $number = $lastStudent->id + 1;
        }

        return 'RSENR-' . str_pad($number, 7, '0', STR_PAD_LEFT);
    }

    /**
     * The "booted" method of the model.
     * Automatically ensures enrollment number and generates student_auth credentials upon creation.
     */
    protected static function booted()
    {
        static::creating(function ($student) {
            if (empty($student->enrollment_number)) {
                $student->enrollment_number = self::generateEnrollmentNumber();
            }
        });

        static::created(function ($student) {
            StudentAuth::createCredentialsForStudent($student);
        });
    }

    public function studentAuth()
    {
        return $this->hasOne(StudentAuth::class, 'student_detail_id');
    }

    public function user()
    {
        return $this->hasOneThrough(User::class, StudentAuth::class, 'student_detail_id', 'id', 'id', 'user_id');
    }

    public function tuitionSubjects()
    {
        return $this->hasMany(TuitionSubject::class, 'student_detail_id');
    }

    public function tuitionPayments()
    {
        return $this->hasMany(TuitionPayment::class, 'student_detail_id');
    }

    public function invoices()
    {
        return $this->hasMany(TuitionInvoice::class, 'student_detail_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'student_detail_id');
    }

    public function extraHourAssignments()
    {
        return $this->hasMany(ExtraHourAssignment::class, 'student_detail_id');
    }

    public function batches()
    {
        return $this->belongsToMany(Batch::class, 'batch_students', 'student_detail_id', 'batch_id')
                    ->withPivot('tuition_subject_id', 'assigned_date')
                    ->withTimestamps();
    }

    public function dailyClassAttendances()
    {
        return $this->hasMany(DailyClassSessionStudent::class, 'student_detail_id');
    }

    /**
     * Google Meet links assigned directly to this student for 1-on-1 tuitions.
     */
    public function googleMeetLinks()
    {
        return $this->hasMany(GoogleMeetLink::class, 'student_detail_id');
    }

    /**
     * Get all active Google Meet classroom links assigned to this student (both 1-on-1 and Batch).
     */
    public function getAllAssignedMeetLinks()
    {
        $batchIds = $this->batches->pluck('id')->toArray();

        return GoogleMeetLink::with(['faculty.user', 'batch', 'tuitionSubject'])
            ->where(function ($q) use ($batchIds) {
                $q->where(function ($sq) {
                    $sq->where('meeting_type', 'one_to_one')
                       ->where('student_detail_id', $this->id);
                });
                if (!empty($batchIds)) {
                    $q->orWhere(function ($bq) use ($batchIds) {
                        $bq->where('meeting_type', 'batch')
                           ->whereIn('batch_id', $batchIds);
                    });
                }
            })
            ->get();
    }

    /**
     * Retrieve all occupied class schedules (Batches + 1-on-1 Tuitions) for this student.
     * Returns an array keyed by Day and TimeSlot, plus a flat list of occupied slots.
     */
    public function getAllOccupiedSchedules(): array
    {
        $occupied = [];
        $slotsMap = [];

        // 1. Batches student is enrolled in
        $directBatchIds = DB::table('batch_students')
            ->where('student_detail_id', $this->id)
            ->pluck('batch_id');

        $tuitionSubjectIds = $this->tuitionSubjects()->where('status', 'active')->pluck('id');
        $indirectBatchIds = DB::table('batch_students')
            ->whereIn('tuition_subject_id', $tuitionSubjectIds)
            ->pluck('batch_id');

        $allBatchIds = $directBatchIds->merge($indirectBatchIds)->unique()->filter();

        // Strictly ongoing / active batches only (excluding closed, cancelled or completed)
        $batches = Batch::with(['batchSchedules', 'faculty.user', 'googleMeetLink'])
            ->whereIn('id', $allBatchIds)
            ->whereIn('status', ['open', 'Open', 'active'])
            ->get();

        $studentTz = TimezoneService::normalizeTimezone($this->timezone, $this->country);
        $studentTuitions = $this->tuitionSubjects;

        foreach ($batches as $b) {
            $facultyName = $b->faculty?->user?->name ?? ($b->faculty?->faculty_code ?? 'Assigned Tutor');
            $facultyTz = TimezoneService::normalizeTimezone($b->faculty?->timezone, $b->faculty?->country);
            $meetLink = $b->googleMeetLink?->meet_link ?? '';
            $isRealMeet = (bool) ($b->googleMeetLink?->isReal() ?? false);
            $facultyEmail = $b->faculty?->user?->email ?? '';
            $facultyQual = $b->faculty?->qualification ?? 'Tutor';

            // Match student's tuition subject for fee lookup
            $matchedTuition = $studentTuitions->first(function ($ts) use ($b) {
                if ($ts->batches && $ts->batches->contains('id', $b->id)) {
                    return true;
                }
                return strcasecmp(trim($ts->subjects ?? ''), trim($b->subject ?? '')) === 0;
            });
            $bHourlyFee = $matchedTuition?->hourly_fee ?? 0;
            $bMonthlyFee = $matchedTuition?->monthly_fee ?? 0;

            if ($b->batchSchedules->isNotEmpty()) {
                foreach ($b->batchSchedules as $bs) {
                    $conv = TimezoneService::convertWeeklySlot(
                        $bs->day,
                        $bs->start_time ?? '',
                        $bs->end_time ?? '',
                        $facultyTz,
                        $studentTz
                    );

                    $day = $conv['day'];
                    $slot = $conv['time_slot'];
                    $key = "{$day}_{$slot}";
                    $item = [
                        'type'                   => 'batch',
                        'day'                    => $day,
                        'time_slot'              => $slot,
                        'start_time'             => $conv['start_time'],
                        'end_time'               => $conv['end_time'],
                        'start_time_12'          => $conv['start_time_12'],
                        'end_time_12'            => $conv['end_time_12'],
                        'original_day'           => $conv['original_day'],
                        'original_slot'          => $conv['original_slot'],
                        'from_timezone'          => $conv['from_timezone'],
                        'to_timezone'            => $conv['to_timezone'],
                        'from_abbr'              => $conv['from_abbr'],
                        'to_abbr'                => $conv['to_abbr'],
                        'is_converted'           => ($conv['from_timezone'] !== $conv['to_timezone']),
                        'title'                  => "Batch: {$b->batch_name}",
                        'code'                   => $b->batch_code,
                        'batch_name'             => $b->batch_name,
                        'subject'                => $b->subject,
                        'curriculum'             => $b->curriculum,
                        'grade'                  => $b->grade,
                        'faculty_name'           => $facultyName,
                        'faculty_code'           => $b->faculty?->faculty_code,
                        'faculty_email'          => $facultyEmail,
                        'faculty_qualification'  => $facultyQual,
                        'hourly_fee'             => $bHourlyFee,
                        'monthly_fee'            => $bMonthlyFee,
                        'meet_link'              => $meetLink,
                        'is_real_meet'           => $isRealMeet,
                        'status'                 => $b->status,
                        'batch_id'               => $b->id,
                    ];
                    $occupied[] = $item;
                    $slotsMap[$key] = $item;
                }
            } elseif (is_array($b->schedules)) {
                foreach ($b->schedules as $bs) {
                    $rawDay = trim($bs['day'] ?? '');
                    $rawStart = trim($bs['start_time'] ?? '');
                    $rawEnd = trim($bs['end_time'] ?? '');
                    $rawSlot = trim($bs['time_slot'] ?? '');

                    if ($rawDay && ($rawStart || $rawSlot)) {
                        $conv = TimezoneService::convertWeeklySlot(
                            $rawDay,
                            $rawStart ?: $rawSlot,
                            $rawEnd ?: '',
                            $facultyTz,
                            $studentTz
                        );

                        $day = $conv['day'];
                        $slot = $conv['time_slot'];
                        $key = "{$day}_{$slot}";
                        $item = [
                            'type'                   => 'batch',
                            'day'                    => $day,
                            'time_slot'              => $slot,
                            'start_time'             => $conv['start_time'],
                            'end_time'               => $conv['end_time'],
                            'start_time_12'          => $conv['start_time_12'],
                            'end_time_12'            => $conv['end_time_12'],
                            'original_day'           => $conv['original_day'],
                            'original_slot'          => $conv['original_slot'],
                            'from_timezone'          => $conv['from_timezone'],
                            'to_timezone'            => $conv['to_timezone'],
                            'from_abbr'              => $conv['from_abbr'],
                            'to_abbr'                => $conv['to_abbr'],
                            'is_converted'           => ($conv['from_timezone'] !== $conv['to_timezone']),
                            'title'                  => "Batch: {$b->batch_name}",
                            'code'                   => $b->batch_code,
                            'batch_name'             => $b->batch_name,
                            'subject'                => $b->subject,
                            'curriculum'             => $b->curriculum,
                            'grade'                  => $b->grade,
                            'faculty_name'           => $facultyName,
                            'faculty_code'           => $b->faculty?->faculty_code,
                            'faculty_email'          => $facultyEmail,
                            'faculty_qualification'  => $facultyQual,
                            'hourly_fee'             => $bHourlyFee,
                            'monthly_fee'            => $bMonthlyFee,
                            'meet_link'              => $meetLink,
                            'is_real_meet'           => $isRealMeet,
                            'status'                 => $b->status,
                            'batch_id'               => $b->id,
                        ];
                        $occupied[] = $item;
                        $slotsMap[$key] = $item;
                    }
                }
            }
        }

        // 2. Individual 1-on-1 Tuition Schedules (Active & Ongoing only, strictly no completed)
        $tuitions = TuitionSubject::with(['faculty.user', 'tuitionSchedules', 'googleMeetLink'])
            ->where('student_detail_id', $this->id)
            ->where('status', 'active')
            ->whereDoesntHave('batches')
            ->get();

        foreach ($tuitions as $t) {
            $facultyName = $t->faculty?->user?->name ?? ($t->faculty?->faculty_code ?? 'Personal Tutor');
            $facultyTz = TimezoneService::normalizeTimezone($t->faculty?->timezone, $t->faculty?->country);
            $effectiveMeet = $t->effective_meet_link;
            $meetLink = $effectiveMeet?->meet_link ?? '';
            $isRealMeet = (bool) ($effectiveMeet?->isReal() ?? false);
            $facultyEmail = $t->faculty?->user?->email ?? '';
            $facultyQual = $t->faculty?->qualification ?? 'Tutor';

            if ($t->tuitionSchedules->isNotEmpty()) {
                foreach ($t->tuitionSchedules as $ts) {
                    $conv = TimezoneService::convertWeeklySlot(
                        $ts->day,
                        $ts->start_time ?? '',
                        $ts->end_time ?? '',
                        $facultyTz,
                        $studentTz
                    );

                    $day = $conv['day'];
                    $slot = $conv['time_slot'];
                    $key = "{$day}_{$slot}";
                    $item = [
                        'type'                   => 'one_to_one',
                        'day'                    => $day,
                        'time_slot'              => $slot,
                        'start_time'             => $conv['start_time'],
                        'end_time'               => $conv['end_time'],
                        'start_time_12'          => $conv['start_time_12'],
                        'end_time_12'            => $conv['end_time_12'],
                        'original_day'           => $conv['original_day'],
                        'original_slot'          => $conv['original_slot'],
                        'from_timezone'          => $conv['from_timezone'],
                        'to_timezone'            => $conv['to_timezone'],
                        'from_abbr'              => $conv['from_abbr'],
                        'to_abbr'                => $conv['to_abbr'],
                        'is_converted'           => ($conv['from_timezone'] !== $conv['to_timezone']),
                        'title'                  => "1-on-1: {$t->subjects}",
                        'subject'                => $t->subjects,
                        'curriculum'             => $t->curriculum,
                        'grade'                  => $t->grade,
                        'faculty_name'           => $facultyName,
                        'faculty_code'           => $t->faculty?->faculty_code,
                        'faculty_email'          => $facultyEmail,
                        'faculty_qualification'  => $facultyQual,
                        'hourly_fee'             => $t->hourly_fee,
                        'monthly_fee'            => $t->monthly_fee,
                        'meet_link'              => $meetLink,
                        'is_real_meet'           => $isRealMeet,
                        'status'                 => $t->status,
                        'tuition_subject_id'     => $t->id,
                    ];
                    $occupied[] = $item;
                    $slotsMap[$key] = $item;
                }
            } elseif (is_array($t->schedules)) {
                foreach ($t->schedules as $ts) {
                    $rawDay = trim($ts['day'] ?? '');
                    $rawStart = trim($ts['start_time'] ?? '');
                    $rawEnd = trim($ts['end_time'] ?? '');
                    $rawSlot = trim($ts['time_slot'] ?? '');

                    if ($rawDay && ($rawStart || $rawSlot)) {
                        $conv = TimezoneService::convertWeeklySlot(
                            $rawDay,
                            $rawStart ?: $rawSlot,
                            $rawEnd ?: '',
                            $facultyTz,
                            $studentTz
                        );

                        $day = $conv['day'];
                        $slot = $conv['time_slot'];
                        $key = "{$day}_{$slot}";
                        $item = [
                            'type'                   => 'one_to_one',
                            'day'                    => $day,
                            'time_slot'              => $slot,
                            'start_time'             => $conv['start_time'],
                            'end_time'               => $conv['end_time'],
                            'start_time_12'          => $conv['start_time_12'],
                            'end_time_12'            => $conv['end_time_12'],
                            'original_day'           => $conv['original_day'],
                            'original_slot'          => $conv['original_slot'],
                            'from_timezone'          => $conv['from_timezone'],
                            'to_timezone'            => $conv['to_timezone'],
                            'from_abbr'              => $conv['from_abbr'],
                            'to_abbr'                => $conv['to_abbr'],
                            'is_converted'           => ($conv['from_timezone'] !== $conv['to_timezone']),
                            'title'                  => "1-on-1: {$t->subjects}",
                            'subject'                => $t->subjects,
                            'curriculum'             => $t->curriculum,
                            'grade'                  => $t->grade,
                            'faculty_name'           => $facultyName,
                            'faculty_code'           => $t->faculty?->faculty_code,
                            'faculty_email'          => $facultyEmail,
                            'faculty_qualification'  => $facultyQual,
                            'hourly_fee'             => $t->hourly_fee,
                            'monthly_fee'            => $t->monthly_fee,
                            'meet_link'              => $meetLink,
                            'is_real_meet'           => $isRealMeet,
                            'status'                 => $t->status,
                            'tuition_subject_id'     => $t->id,
                        ];
                        $occupied[] = $item;
                        $slotsMap[$key] = $item;
                    }
                }
            }
        }

        // 3. Extra Hour Assignments (Active & Ongoing)
        $extraAssignments = ExtraHourAssignment::with(['faculty.user', 'tuitionSubject.batches'])
            ->where('student_detail_id', $this->id)
            ->where('status', 'active')
            ->get();

        foreach ($extraAssignments as $ea) {
            $facultyName = $ea->faculty?->user?->name ?? ($ea->faculty?->faculty_code ?? 'Assigned Tutor');
            $facultyTz = TimezoneService::normalizeTimezone($ea->faculty?->timezone, $ea->faculty?->country);
            $ts = $ea->tuitionSubject;
            $rawDay = $ea->day;
            $rawStart = $ea->start_time;
            $rawEnd = $ea->end_time;
            $rawSlot = $ea->time_slot;

            if ($rawDay && ($rawStart || $rawSlot)) {
                $conv = TimezoneService::convertWeeklySlot(
                    $rawDay,
                    $rawStart ?: $rawSlot,
                    $rawEnd ?: '',
                    $facultyTz,
                    $studentTz
                );

                $day = $conv['day'];
                $slot = $conv['time_slot'];
                $key = "{$day}_{$slot}";

                if (isset($slotsMap[$key])) {
                    $slotsMap[$key]['has_extra_hour'] = true;
                    $slotsMap[$key]['extra_hour_assignment_id'] = $ea->id;
                    $slotsMap[$key]['extra_assignment_type'] = $ea->assignment_type;
                } else {
                    $item = [
                        'type'                     => 'extra_hour',
                        'is_extra_hour'            => true,
                        'assignment_type'          => $ea->assignment_type,
                        'day'                      => $day,
                        'time_slot'                => $slot,
                        'start_time'               => $conv['start_time'],
                        'end_time'                 => $conv['end_time'],
                        'start_time_12'            => $conv['start_time_12'],
                        'end_time_12'              => $conv['end_time_12'],
                        'original_day'             => $conv['original_day'],
                        'original_slot'            => $conv['original_slot'],
                        'from_timezone'            => $conv['from_timezone'],
                        'to_timezone'              => $conv['to_timezone'],
                        'from_abbr'                => $conv['from_abbr'],
                        'to_abbr'                  => $conv['to_abbr'],
                        'is_converted'             => ($conv['from_timezone'] !== $conv['to_timezone']),
                        'title'                    => ($ts ? $ts->subjects : 'Extra Session'),
                        'subject'                  => $ts ? $ts->subjects : 'Extra Session',
                        'curriculum'               => $ts?->curriculum ?? '-',
                        'grade'                    => $ts?->grade ?? '-',
                        'faculty_name'             => $facultyName,
                        'faculty_code'             => $ea->faculty?->faculty_code,
                        'faculty_email'            => $ea->faculty?->user?->email ?? '',
                        'faculty_qualification'    => $ea->faculty?->qualification ?? 'Tutor',
                        'hourly_fee'               => $ts?->hourly_fee ?? 0,
                        'monthly_fee'              => 0,
                        'meet_link'                => $ts?->effective_meet_link?->meet_link ?? '',
                        'is_real_meet'             => (bool) ($ts?->effective_meet_link?->isReal() ?? false),
                        'status'                   => 'active',
                        'tuition_subject_id'       => $ea->tuition_subject_id,
                        'extra_hour_assignment_id' => $ea->id,
                        'notes'                    => $ea->notes,
                        'date'                     => $ea->date ? $ea->date->format('d M Y') : null,
                    ];
                    $occupied[] = $item;
                    $slotsMap[$key] = $item;
                }
            }
        }

        return [
            'list'      => $occupied,
            'occupied'  => $occupied,
            'map'       => $slotsMap,
            'slots_map' => $slotsMap,
        ];
    }
}
