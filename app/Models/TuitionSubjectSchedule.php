<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TuitionSubjectSchedule extends Model
{
    use HasFactory;

    protected $table = 'tuition_subject_schedules';

    protected $fillable = [
        'tuition_subject_id',
        'faculty_id',
        'day',
        'start_time',
        'end_time',
        'time_slot',
    ];

    public function tuitionSubject()
    {
        return $this->belongsTo(TuitionSubject::class, 'tuition_subject_id');
    }

    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }
}
