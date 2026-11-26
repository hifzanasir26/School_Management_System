<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'fee_structure_id',
        'discount',
        'discounted_total',
        'registration_fee',
        'installment_1',
        'installment_2',
        'installment_3',
        'installment_4',
        'installment_5',
        'paid_amount',
        'remaining_amount',
        'payment_date',
        'status',
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function feeStructure()
    {
        return $this->belongsTo(FeeStructure::class, 'fee_structure_id');
    }
}
