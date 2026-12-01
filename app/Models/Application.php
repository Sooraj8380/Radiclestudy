<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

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
        if (empty($this->subjects)) {
            return [];
        }

        if (is_array($this->subjects)) {
            $raw = $this->subjects;
        } else {
            $decoded = json_decode($this->subjects, true);
            $raw = is_array($decoded) ? $decoded : preg_split('/[,;\r\n]+/', $this->subjects);
        }

        $list = [];
        foreach ((array) $raw as $item) {
            if (is_string($item)) {
                $parts = preg_split('/[,;\r\n]+/', $item);
                foreach ($parts as $p) {
                    $trimmed = trim($p);
                    if ($trimmed !== '' && !in_array($trimmed, $list)) {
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
