<?php

namespace App\Models;

/**
 * Note model pointing to the study_materials table.
 * Extends StudyMaterial for full backwards compatibility across the application.
 */
class Note extends StudyMaterial
{
    protected $table = 'study_materials';
}
