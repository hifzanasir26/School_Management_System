<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone', // sirf teacher-specific data
    ];

    // Relation with User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relation with Assigned Classes (Many-to-Many)
    public function assignedClasses()
    {
        return $this->belongsToMany(
            Classes::class,              // related model
            'assign_teacher_to_classes', // pivot table ka naam
            'teacher_id',                // pivot column for teacher
            'class_id'                   // pivot column for class
        );
    }

   
    public function getNameAttribute()
    {
        return $this->user?->name; // teacher->name call karoge to user ka name milega
    }

    public function getEmailAttribute()
    {
        return $this->user?->email; // teacher->email call karoge to user ka email milega
    }

public function attendances()
{
    return $this->hasMany(TeacherAttendance::class);
}
}
