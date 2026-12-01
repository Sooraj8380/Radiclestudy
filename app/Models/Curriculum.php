<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curriculum extends Model
{
    use HasFactory;

    protected $table = 'curriculums';

    protected $fillable = [
        'name',
    ];

    public function grades()
    {
        return $this->hasMany(Grade::class, 'curriculum_id');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class, 'curriculum_id');
    }

    public function studyMaterials()
    {
        return $this->hasMany(StudyMaterial::class, 'curriculum_id');
    }

    public function notes()
    {
        return $this->studyMaterials();
    }
}
