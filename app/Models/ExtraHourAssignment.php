<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExtraHourAssignment extends Model
{
    use HasFactory;

    protected $table = 'extra_hour_assignments';

    protected $fillable = [
        'student_detail_id',
        'tuition_subject_id',
        'faculty_id',
        'assignment_type',
        'date',
        'day',
        'time_slot',
        'start_time',
        'end_time',
        'term_type',
        'term_weeks',
        'term_start_date',
        'term_end_date',
        'total_hours',
        'notes',
        'status',
        'created_by',
    ];

    protected $casts = [
        'date'            => 'date',
        'term_start_date' => 'date',
        'term_end_date'   => 'date',
        'total_hours'     => 'integer',
        'term_weeks'      => 'integer',
    ];

    public function studentDetail()
    {
        return $this->belongsTo(StudentDetail::class, 'student_detail_id');
    }

    public function tuitionSubject()
    {
        return $this->belongsTo(TuitionSubject::class, 'tuition_subject_id');
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dailyClassSessions()
    {
        return $this->hasMany(DailyClassSession::class, 'extra_hour_assignment_id');
    }

    /**
     * Get active/upcoming daily class sessions for this assignment.
     */
    public function activeSessions()
    {
        return $this->dailyClassSessions()->where('status', '!=', 'cancelled');
    }
}
