<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnquiryDemoClass extends Model
{
    use HasFactory;

    protected $table = 'enquiry_demo_classes';

    protected $fillable = [
        'enquiry_id',
        'faculty_id',
        'subject',
        'curriculum',
        'grade',
        'demo_date',
        'start_time',
        'end_time',
        'time_slot',
        'duration_minutes',
        'meet_code',
        'meet_link',
        'google_event_id',
        'status',
        'whatsapp_confirmed_sent_at',
        'whatsapp_link_sent_at',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'demo_date'                  => 'date',
        'duration_minutes'           => 'integer',
        'whatsapp_confirmed_sent_at' => 'datetime',
        'whatsapp_link_sent_at'      => 'datetime',
    ];

    /**
     * Runtime flag to prevent duplicate cancellation notifications.
     */
    public bool $cancellationNotified = false;

    /**
     * The "booted" method of the model.
     */
    protected static function booted()
    {
        static::deleting(function (EnquiryDemoClass $demoClass) {
            if (!$demoClass->cancellationNotified && $demoClass->status === 'scheduled') {
                try {
                    app(\App\Services\Msg91WhatsAppService::class)->sendDemoCancellationToBoth($demoClass);
                    $demoClass->cancellationNotified = true;
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error("Failed to send demo cancellation WhatsApp on deleting: " . $e->getMessage(), [
                        'demo_id' => $demoClass->id,
                    ]);
                }
            }
        });

        static::updating(function (EnquiryDemoClass $demoClass) {
            if ($demoClass->isDirty('status') && $demoClass->status === 'cancelled' && $demoClass->getOriginal('status') !== 'cancelled') {
                if (!$demoClass->cancellationNotified) {
                    try {
                        app(\App\Services\Msg91WhatsAppService::class)->sendDemoCancellationToBoth($demoClass);
                        $demoClass->cancellationNotified = true;
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::error("Failed to send demo cancellation WhatsApp on status update: " . $e->getMessage(), [
                            'demo_id' => $demoClass->id,
                        ]);
                    }
                }
            }
        });
    }

    /**
     * Get the enquiry associated with this demo class.
     */
    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class, 'enquiry_id');
    }

    /**
     * Get the faculty assigned to this demo class.
     */
    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    /**
     * Get the user who created this demo class.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Format the date nicely (e.g. 24 Oct 2026).
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->demo_date ? Carbon::parse($this->demo_date)->format('d M Y') : 'N/A';
    }

    /**
     * Check if demo class is upcoming or today.
     */
    public function isUpcoming(): bool
    {
        if (!$this->demo_date) {
            return false;
        }

        return Carbon::parse($this->demo_date)->isToday() || Carbon::parse($this->demo_date)->isFuture();
    }
}
