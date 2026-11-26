<?php

// App\Models\Classes.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    use HasFactory;

    protected $fillable = [
        'name'
    ];

    // Relation with teachers (already ok)
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'assign_teacher_to_classes', 'class_id', 'teacher_id');
    }

    // Relation with FeeStructure
    public function feeStructures()
    {
        return $this->hasMany(FeeStructure::class, 'class_id');
    }

    // ✅ Add relation with students
    public function students()
    {
        return $this->hasMany(User::class, 'class_id')->where('role', 'student');
    }
 public function feeHead()
{
    return $this->hasOneThrough(
        FeeHead::class,
        FeeStructure::class,
        'class_id',     // Foreign key on fee_structures
        'id',           // Foreign key on fee_heads
        'id',           // Local key on classes
        'fee_head_id'   // Local key on fee_structures
    );
}


}
