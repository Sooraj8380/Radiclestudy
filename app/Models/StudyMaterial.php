<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyMaterial extends Model
{
    use HasFactory;

    protected $table = 'study_materials';

    protected $fillable = [
        'curriculum_id',
        'grade_id',
        'subject_id',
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
     * Relationship: Curriculum
     */
    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class, 'curriculum_id');
    }

    /**
     * Relationship: Grade
     */
    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    /**
     * Relationship: Subject
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    /**
     * Scope for active study materials
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Get accessible URL for file or external link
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
}
