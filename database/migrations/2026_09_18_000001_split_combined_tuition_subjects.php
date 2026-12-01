<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\TuitionSubject;

return new class extends Migration
{
    /**
     * Run the migrations to split any existing combined tuition subjects into individual records.
     */
    public function up(): void
    {
        try {
            $records = TuitionSubject::all();
            foreach ($records as $record) {
                $subjString = $record->subjects;
                if (str_contains($subjString, ',') || str_contains($subjString, ';')) {
                    $subjects = preg_split('/[,;\r\n]+/', $subjString);
                    $first = true;
                    foreach ($subjects as $sName) {
                        $sName = trim($sName);
                        if (empty($sName)) continue;

                        if ($first) {
                            $record->update(['subjects' => $sName]);
                            $first = false;
                        } else {
                            TuitionSubject::firstOrCreate([
                                'student_detail_id' => $record->student_detail_id,
                                'application_id'    => $record->application_id,
                                'subjects'          => $sName,
                            ], [
                                'curriculum'  => $record->curriculum,
                                'grade'       => $record->grade,
                                'course_type' => $record->course_type,
                                'monthly_fee' => $record->monthly_fee,
                                'joined_date' => $record->joined_date,
                                'status'      => $record->status,
                            ]);
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Ignore if table does not exist during initial migration
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse action needed
    }
};
