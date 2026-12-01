<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyClassSessionStudent extends Model
{
    use HasFactory;

    protected $table = 'daily_class_session_students';

    protected $fillable = [
        'daily_class_session_id',
        'student_detail_id',
        'status',
        'attendance_status',
        'attendance_remarks',
        'attendance_marked_at',
        'marked_by',
    ];

    protected $casts = [
        'attendance_marked_at' => 'datetime',
    ];

    public function dailyClassSession()
    {
        return $this->belongsTo(DailyClassSession::class, 'daily_class_session_id');
    }

    public function studentDetail()
    {
        return $this->belongsTo(StudentDetail::class, 'student_detail_id');
    }

    public function marker()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }
}

