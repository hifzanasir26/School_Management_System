<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // ✅ import SoftDeletes

class FeeStructure extends Model
{
    use HasFactory, SoftDeletes; // ✅ SoftDeletes trait add kiya

    protected $fillable = [
        'total_amount',
        'class_id',
        'academic_year_id',
        'fee_head_id',
        'student_id',
        'march',
        'april',
        'may',
        'june',
        'july',
        'august',
        'september',
        'october',
        'november',
        'december',
        'january',
        'february',
    ];

    // Academic Year relation
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    // Class relation
    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    // Fee Head relation
    public function feeHead()
    {
        return $this->belongsTo(FeeHead::class, 'fee_head_id');
    }

    // Student relation
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
