<?php

namespace App\Rules;

use App\Models\Grade;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class GradeBelongsToCurriculum implements ValidationRule
{
    protected $curriculum;

    public function __construct($curriculum)
    {
        $this->curriculum = $curriculum;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $curriculum = is_callable($this->curriculum) ? ($this->curriculum)() : $this->curriculum;

        if (empty($curriculum)) {
            return;
        }

        $query = Grade::query();

        if (is_numeric($value)) {
            $query->where('id', $value);
        } else {
            $query->where('name', $value);
        }

        if (is_string($curriculum) && str_contains($curriculum, ',')) {
            $curriculum = array_filter(array_map('trim', explode(',', $curriculum)));
        }

        if (is_array($curriculum)) {
            $numericIds = array_values(array_filter($curriculum, 'is_numeric'));
            $names = array_values(array_filter($curriculum, fn($v) => !is_numeric($v)));

            $query->where(function ($q) use ($numericIds, $names) {
                if (!empty($numericIds)) {
                    $q->whereIn('curriculum_id', $numericIds);
                }
                if (!empty($names)) {
                    if (!empty($numericIds)) {
                        $q->orWhereHas('curriculum', fn($cq) => $cq->whereIn('name', $names));
                    } else {
                        $q->whereHas('curriculum', fn($cq) => $cq->whereIn('name', $names));
                    }
                }
            });
        } elseif (is_numeric($curriculum)) {
            $query->where('curriculum_id', $curriculum);
        } else {
            $query->whereHas('curriculum', function ($q) use ($curriculum) {
                $q->where('name', $curriculum);
            });
        }

        if (!$query->exists()) {
            $fail("The selected grade '{$value}' does not belong to the selected curriculum.");
        }
    }
}
