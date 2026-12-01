<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacultyNote extends Model
{
    use HasFactory;

    protected $table = 'faculty_notes';

    protected $fillable = [
        'faculty_id',
        'target_type',
        'batch_id',
        'tuition_subject_id',
        'student_detail_id',
        'curriculum',
        'grade',
        'subject',
        'title',
        'chapter',
        'type',
        'file_path',
        'file_name',
        'file_extension',
        'file_size',
        'link_url',
        'description',
        'status',
    ];

    /**
     * Relationship: Faculty
     */
    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    /**
     * Relationship: Batch (when target_type = 'batch')
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    /**
     * Relationship: Tuition Subject (when target_type = 'tuition')
     */
    public function tuitionSubject()
    {
        return $this->belongsTo(TuitionSubject::class, 'tuition_subject_id');
    }

    /**
     * Relationship: Student Detail (for 1-on-1 tuition student)
     */
    public function studentDetail()
    {
        return $this->belongsTo(StudentDetail::class, 'student_detail_id');
    }

    /**
     * Scope for active notes only
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for a specific faculty
     */
    public function scopeForFaculty($query, $facultyId)
    {
        return $query->where('faculty_id', $facultyId);
    }

    /**
     * Get accessible URL for file download/preview or external link
     */
    public function getAccessUrlAttribute(): ?string
    {
        if ($this->type === 'link') {
            return $this->link_url;
        }

        if ($this->file_path && file_exists(public_path($this->file_path))) {
            return asset($this->file_path);
        }

        return $this->link_url;
    }

    /**
     * Get icon class for current type
     */
    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'video'    => 'ti ti-video text-danger',
            'image'    => 'ti ti-photo text-info',
            'link'     => 'ti ti-link text-warning',
            default    => 'ti ti-file-text text-primary', // document / pdf
        };
    }

    /**
     * Get badge class for current type
     */
    public function getTypeBadgeClassAttribute(): string
    {
        return match ($this->type) {
            'video'    => 'bg-danger-subtle text-danger border-danger-subtle',
            'image'    => 'bg-info-subtle text-info border-info-subtle',
            'link'     => 'bg-warning-subtle text-warning border-warning-subtle',
            default    => 'bg-primary-subtle text-primary border-primary-subtle',
        };
    }

    /**
     * Human-friendly target description badge
     */
    public function getTargetBadgeAttribute(): string
    {
        if ($this->target_type === 'batch') {
            $code = $this->batch?->batch_code ?? 'Batch';
            $name = $this->batch?->batch_name ?? '';
            return "Batch: {$code}" . ($name ? " ({$name})" : "");
        }

        $studentName = $this->studentDetail?->student_name ?? 'Student';
        return "1-on-1: {$studentName}";
    }
}
