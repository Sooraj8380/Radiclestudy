<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TuitionPayment extends Model
{
    use HasFactory;

    protected $table = 'tuition_payments';

    protected $fillable = [
        'student_detail_id',
        'application_id',
        'tuition_subject_id',
        'batch_id',
        'payment_type',
        'payment_month',
        'amount',
        'paid_date',
        'payment_method',
        'transaction_id',
        'payment_status',
        'notes',
    ];

    protected $casts = [
        'paid_date' => 'date',
        'amount'    => 'decimal:2',
    ];

    public function studentDetail()
    {
        return $this->belongsTo(StudentDetail::class, 'student_detail_id');
    }

    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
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
