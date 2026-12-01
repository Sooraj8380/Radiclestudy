<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EnquiryFollowup extends Model
{
    use HasFactory;

    protected $table = 'enquiry_followups';

    protected $fillable = [
        'enquiry_id',
        'followup_note',
        'next_followup_date',
    ];

    protected $casts = [
        'next_followup_date' => 'date',
    ];

    /**
     * Get the enquiry that owns the follow-up record.
     */
    public function enquiry()
    {
        return $this->belongsTo(Enquiry::class, 'enquiry_id');
    }
}
