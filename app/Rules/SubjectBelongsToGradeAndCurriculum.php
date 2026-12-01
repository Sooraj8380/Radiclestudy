<?php

namespace App\Rules;

use App\Models\Subject;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SubjectBelongsToGradeAndCurriculum implements ValidationRule
{
    protected $curriculum;
    protected $grade;

    public function __construct($curriculum, $grade)
    {
        $this->curriculum = $curriculum;
        $this->grade = $grade;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (empty($this->curriculum) || empty($this->grade)) {
            return;
        }

        $items = is_array($value) ? $value : array_map('trim', explode(',', (string) $value));

        foreach ($items as $item) {
            if (empty($item)) {
                continue;
            }

            $query = Subject::query();

            if (is_numeric($item)) {
                $query->where('id', $item);
            } else {
                $query->where('subject_name', $item);
            }

            // Match curriculum (ID or name)
            if (is_numeric($this->curriculum)) {
                $query->where('curriculum_id', $this->curriculum);
            } else {
                $curr = $this->curriculum;
                $query->where(function ($q) use ($curr) {
                    $q->where('curriculum', $curr)
                      ->orWhereHas('curriculum', function ($cq) use ($curr) {
                          $cq->where('name', $curr);
                      });
                });
            }

            // Match grade (ID or name)
            if (is_numeric($this->grade)) {
                $query->where('grade_id', $this->grade);
            } else {
                $grd = $this->grade;
                $query->where(function ($q) use ($grd) {
                    $q->where('class', $grd)
                      ->orWhereHas('grade', function ($gq) use ($grd) {
                          $gq->where('name', $grd);
                      });
                });
            }

            if (!$query->exists()) {
                $fail("The subject '{$item}' does not belong to the selected curriculum and grade.");
                return;
            }
        }
    }
}
