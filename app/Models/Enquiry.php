<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    protected $table = 'enquiries';

    protected $fillable = [
        'enquiry_code',
        'student_name',
        'curriculum',
        'grade',
        'subjects_needed',
        'parent_name',
        'whatsapp_number',
        'country',
        'timezone',
        'token',
        'status',
        'completed_at',
        'admission_reminder_sent_at',
    ];

    protected $casts = [
        'completed_at'               => 'datetime',
        'admission_reminder_sent_at' => 'datetime',
    ];

    /**
     * Boot the model to automatically generate token upon creation
     * and complete scheduled demo classes when the enquiry is completed.
     */
    protected static function booted()
    {
        static::creating(function ($enquiry) {
            if (empty($enquiry->token)) {
                $enquiry->token = self::generateUniqueToken();
            }
        });

        static::updated(function (Enquiry $enquiry) {
            if ($enquiry->wasChanged('status') && $enquiry->status === 'completed') {
                EnquiryDemoClass::where('enquiry_id', $enquiry->id)
                    ->where('status', 'scheduled')
                    ->update(['status' => 'completed']);
            }
        });
    }

    /**
     * Ensure token is always generated if accessed.
     */
    public function getTokenAttribute($value)
    {
        if (empty($value) && $this->exists) {
            $token = self::generateUniqueToken();
            $this->token = $token;
            $this->saveQuietly();
            return $token;
        }
        return $value;
    }

    /**
     * Get all follow-ups for the enquiry.
     */
    public function followups()
    {
        return $this->hasMany(EnquiryFollowup::class, 'enquiry_id')->latest();
    }

    /**
     * Get all demo classes for the enquiry.
     */
    public function demoClasses()
    {
        return $this->hasMany(EnquiryDemoClass::class, 'enquiry_id')->latest();
    }

    /**
     * Get all applications for the enquiry.
     */
    public function applications()
    {
        return $this->hasMany(Application::class, 'enquiry_id');
    }

    /**
     * Get the latest application for the enquiry.
     */
    public function application()
    {
        return $this->hasOne(Application::class, 'enquiry_id')->latestOfMany();
    }

    /**
     * Get the latest follow-up record for the enquiry.
     */
    public function latestFollowup()
    {
        return $this->hasOne(EnquiryFollowup::class, 'enquiry_id')->latestOfMany();
    }

    /**
     * Generate next sequential Enquiry ID (e.g., RSENQ-0000001).
     */
    public static function generateEnquiryCode(): string
    {
        $lastEnquiry = self::orderBy('id', 'desc')->first();

        if (!$lastEnquiry || empty($lastEnquiry->enquiry_code)) {
            return 'RSENQ-0000001';
        }

        if (preg_match('/RSENQ-(\d+)/', $lastEnquiry->enquiry_code, $matches)) {
            $number = intval($matches[1]) + 1;
        } else {
            $number = $lastEnquiry->id + 1;
        }

        return 'RSENQ-' . str_pad($number, 7, '0', STR_PAD_LEFT);
    }

    /**
     * Generate unique UUID token for link sharing.
     */
    public static function generateUniqueToken(): string
    {
        do {
            $token = (string) \Illuminate\Support\Str::uuid();
        } while (self::where('token', $token)->exists());

        return $token;
    }
}

