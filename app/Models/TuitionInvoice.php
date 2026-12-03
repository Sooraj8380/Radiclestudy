<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TuitionInvoice extends Model
{
    use HasFactory;

    protected $table = 'tuition_invoices';

    protected $fillable = [
        'invoice_number',
        'invoice_type',
        'secure_token',
        'student_detail_id',
        'billing_month',
        'due_date',
        'total_hours',
        'total_amount',
        'paid_amount',
        'balance_amount',
        'status',
        'razorpay_link_id',
        'payment_url',
        'razorpay_payment_id',
        'paid_at',
        'first_reminder_sent_at',
        'second_reminder_sent_at',
        'second_reminder_notes',
        'final_reminder_sent_at',
        'final_reminder_notes',
        'notes',
    ];

    protected $casts = [
        'due_date'                => 'date',
        'paid_at'                 => 'datetime',
        'first_reminder_sent_at'  => 'datetime',
        'second_reminder_sent_at' => 'datetime',
        'final_reminder_sent_at'  => 'datetime',
        'total_hours'             => 'decimal:2',
        'total_amount'   => 'decimal:2',
        'paid_amount'    => 'decimal:2',
        'balance_amount' => 'decimal:2',
    ];

    /**
     * Automatically ensure a secure Stripe-style token is generated for every invoice.
     */
    protected static function booted()
    {
        static::creating(function ($invoice) {
            if (empty($invoice->secure_token)) {
                $invoice->secure_token = self::generateSecureToken();
            }
        });
    }

    public function studentDetail()
    {
        return $this->belongsTo(StudentDetail::class, 'student_detail_id');
    }

    public function items()
    {
        return $this->hasMany(TuitionInvoiceItem::class, 'tuition_invoice_id');
    }

    public static function generateInvoiceNumber(string $billingMonth, int $studentId): string
    {
        $monthPart = date('Ym', strtotime($billingMonth));
        return 'INV-' . $monthPart . '-' . str_pad($studentId, 4, '0', STR_PAD_LEFT);
    }

    public static function generateSecureToken(): string
    {
        return 'inv_sec_' . bin2hex(random_bytes(14));
    }

    /**
     * Get the full masked public URL for this invoice (e.g. /invoice/inv_sec_8f9c...).
     */
    public function getPublicUrlAttribute(): string
    {
        $token = $this->secure_token;
        if (empty($token)) {
            $token = self::generateSecureToken();
            // Store quietly if secure_token column exists
            try {
                $this->secure_token = $token;
                $this->saveQuietly();
            } catch (\Throwable $e) {
                // If migration is pending, fallback to token in memory
            }
        }

        return route('invoice.public_view', $token);
    }
}
