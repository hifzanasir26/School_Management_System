<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentCoursePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id','fee_structure_id','course_name',
        'total_fee','discount','discounted_fee','paid_fee','pending_fee',
        'due_date','payment_date','status','receipt_no','phone','father_name','note'
    ];

    public function student()
    {
        return $this->belongsTo(\App\Models\User::class, 'student_id');
    }

    public function feeStructure()
    {
        return $this->belongsTo(\App\Models\FeeStructure::class, 'fee_structure_id');
    }
}
