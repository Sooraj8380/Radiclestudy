<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TuitionInvoiceItem extends Model
{
    use HasFactory;

    protected $table = 'tuition_invoice_items';

    protected $fillable = [
        'tuition_invoice_id',
        'item_type',
        'reference_month',
        'tuition_subject_id',
        'batch_id',
        'course_name',
        'description',
        'course_type',
        'joined_date',
        'billed_classes',
        'billed_hours',
        'hourly_rate',
        'subtotal',
    ];

    protected $casts = [
        'joined_date'    => 'date',
        'billed_classes' => 'integer',
        'billed_hours'   => 'decimal:2',
        'hourly_rate'    => 'decimal:2',
        'subtotal'       => 'decimal:2',
    ];

    public function invoice()
    {
        return $this->belongsTo(TuitionInvoice::class, 'tuition_invoice_id');
    }

    public function tuitionSubject()
    {
        return $this->belongsTo(TuitionSubject::class, 'tuition_subject_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }
}
