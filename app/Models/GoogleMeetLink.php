<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoogleMeetLink extends Model
{
    use HasFactory;

    protected $table = 'google_meet_links';

    protected $fillable = [
        'meeting_type',
        'meet_code',
        'meet_link',
        'is_real',
        'google_event_id',
        'google_event_ids',
        'faculty_id',
        'student_detail_id',
        'tuition_subject_id',
        'batch_id',
        'subject',
        'curriculum',
        'grade',
        'validity_months',
        'valid_from',
        'valid_until',
        'status',
        'created_by',
        'notes',
    ];

    protected $casts = [
        'is_real'          => 'boolean',
        'google_event_ids' => 'array',
        'valid_from'       => 'datetime',
        'valid_until'      => 'datetime',
        'validity_months'  => 'integer',
    ];

    /**
     * Return all unique non-empty Google Calendar event IDs linked to this record.
     */
    public function getAllEventIds(): array
    {
        $ids = [];
        if (!empty($this->google_event_id)) {
            $ids[] = trim((string) $this->google_event_id);
        }
        if (is_array($this->google_event_ids)) {
            foreach ($this->google_event_ids as $eid) {
                $clean = trim((string) $eid);
                if ($clean !== '' && !in_array($clean, $ids, true)) {
                    $ids[] = $clean;
                }
            }
        }
        return $ids;
    }

    /**
     * Check if this is an authentic, verified/generated Google Meet link.
     */
    public function isReal(): bool
    {
        return (bool) $this->is_real && !empty($this->meet_link);
    }

    /**
     * Check if meeting link is currently valid and active.
     */
    public function isValid(): bool
    {
        if (!$this->isReal()) {
            return false;
        }

        if ($this->status !== 'active') {
            return false;
        }

        if ($this->valid_until && Carbon::now()->greaterThan($this->valid_until)) {
            return false;
        }

        return true;
    }

    /**
     * Check if the meeting link has expired.
     */
    public function isExpired(): bool
    {
        if ($this->status === 'expired') {
            return true;
        }

        if ($this->valid_until && Carbon::now()->greaterThan($this->valid_until)) {
            return true;
        }

        return false;
    }

    /**
     * Calculate days remaining until expiry. Returns 0 if already expired.
     */
    public function daysRemaining(): int
    {
        if ($this->isExpired()) {
            return 0;
        }

        if (!$this->valid_until) {
            return 365;
        }

        return max(0, (int) Carbon::now()->diffInDays($this->valid_until, false));
    }

    /**
     * Human-friendly validity status text.
     */
    public function getFormattedValidityAttribute(): string
    {
        if ($this->isExpired()) {
            return 'Expired (' . ($this->valid_until ? $this->valid_until->format('d M Y') : 'Ended') . ')';
        }

        $days = $this->daysRemaining();
        $dateStr = $this->valid_until ? $this->valid_until->format('d M Y') : 'Permanent';

        if ($days <= 30) {
            return "Expires in {$days} days ({$dateStr})";
        }

        return "Valid until {$dateStr} ({$this->validity_months} months)";
    }

    /**
     * Check if a specific authenticated user is authorized to view or join this link.
     * Enforces strict role-based access control.
     */
    public function canBeAccessedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        // Admin has full visibility
        if ($user->usertype === 'admin') {
            return true;
        }

        // Faculty check: Must be the faculty assigned to this meeting
        if ($user->usertype === 'faculty') {
            $faculty = Faculty::where('user_id', $user->id)->first();
            if (!$faculty) {
                return false;
            }
            return (int) $this->faculty_id === (int) $faculty->id;
        }

        // Student check: Must be the enrolled student (for 1-on-1) or enrolled in batch (for batch)
        if ($user->usertype === 'student') {
            $studentDetail = StudentDetail::whereHas('studentAuth', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->first();

            if (!$studentDetail) {
                $studentDetail = StudentDetail::where('email', $user->email)
                    ->orWhere('enrollment_number', $user->name)
                    ->first();
            }

            if (!$studentDetail) {
                return false;
            }

            // 1-on-1 tuition match: Must match assigned student detail or tuition subject student
            if ($this->meeting_type === 'one_to_one') {
                if ((int) $this->student_detail_id === (int) $studentDetail->id) {
                    return true;
                }
                if ($this->tuition_subject_id) {
                    $tuition = $this->tuitionSubject ?: TuitionSubject::find($this->tuition_subject_id);
                    if ($tuition && (int) $tuition->student_detail_id === (int) $studentDetail->id) {
                        return true;
                    }
                }
                return false;
            }

            // Batch tuition match: Must be enrolled in this specific batch
            if ($this->meeting_type === 'batch' && $this->batch_id) {
                return \DB::table('batch_students')
                    ->where('batch_id', $this->batch_id)
                    ->where(function ($q) use ($studentDetail) {
                        $q->where('student_detail_id', $studentDetail->id)
                          ->orWhereIn('tuition_subject_id', function ($sub) use ($studentDetail) {
                              $sub->select('id')
                                  ->from('tuition_subjects')
                                  ->where('student_detail_id', $studentDetail->id);
                          });
                    })
                    ->exists();
            }
        }

        return false;
    }

    /**
     * Get the authorized faculty email for this meeting room.
     */
    public function getAuthorizedFacultyEmail(): ?string
    {
        return $this->faculty?->user?->email ?: $this->faculty?->email;
    }

    /**
     * Get list of authorized student emails for this meeting room.
     */
    public function getAuthorizedStudentEmails(): array
    {
        $emails = [];

        if ($this->meeting_type === 'one_to_one') {
            $student = $this->studentDetail ?: $this->tuitionSubject?->studentDetail;
            if ($student && !empty($student->email)) {
                $emails[] = strtolower(trim($student->email));
            }
        } elseif ($this->meeting_type === 'batch' && $this->batch_id) {
            $attendees = \App\Services\GoogleMeetService::collectAttendeesForEntity($this);
            $emails = $attendees['student_emails'] ?? [];
        }

        return array_values(array_unique(array_filter($emails)));
    }

    // ==========================================
    // Relationships
    // ==========================================

    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    public function studentDetail()
    {
        return $this->belongsTo(StudentDetail::class, 'student_detail_id');
    }

    public function tuitionSubject()
    {
        return $this->belongsTo(TuitionSubject::class, 'tuition_subject_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->where(function ($q) {
                         $q->whereNull('valid_until')
                           ->orWhere('valid_until', '>=', Carbon::now());
                     });
    }

    public function scopeOneToOne($query)
    {
        return $query->where('meeting_type', 'one_to_one');
    }

    public function scopeBatch($query)
    {
        return $query->where('meeting_type', 'batch');
    }

    public function scopeReal($query)
    {
        return $query->where('is_real', true)->whereNotNull('meet_link');
    }

    public function scopePending($query)
    {
        return $query->where(function ($q) {
            $q->where('is_real', false)
              ->orWhereNull('meet_link');
        });
    }
}
