<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'curriculum_id',
        'grade_id',
        'subject_name',
        'subject_code',
        'description',
        'class',
        'curriculum',
    ];

    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class, 'curriculum_id');
    }

    public function curriculumRelation()
    {
        return $this->belongsTo(Curriculum::class, 'curriculum_id');
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function studyMaterials()
    {
        return $this->hasMany(StudyMaterial::class, 'subject_id');
    }

    public function notes()
    {
        return $this->studyMaterials();
    }

    protected static function booted()
    {
        static::saving(function ($subject) {
            if ($subject->curriculum_id && empty($subject->curriculum)) {
                $curriculum = Curriculum::find($subject->curriculum_id);
                if ($curriculum) {
                    $subject->curriculum = $curriculum->name;
                }
            }
            if ($subject->grade_id && empty($subject->class)) {
                $grade = Grade::find($subject->grade_id);
                if ($grade) {
                    $subject->class = $grade->name;
                }
            }
        });
    }
}
