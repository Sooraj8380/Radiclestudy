<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $table = 'grades';

    protected $fillable = [
        'curriculum_id',
        'name',
    ];

    public function curriculum()
    {
        return $this->belongsTo(Curriculum::class, 'curriculum_id');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class, 'grade_id');
    }

    public function studyMaterials()
    {
        return $this->hasMany(StudyMaterial::class, 'grade_id');
    }

    public function notes()
    {
        return $this->studyMaterials();
    }
}
