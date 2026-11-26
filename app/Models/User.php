<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword; // YE ZAROORI HAI
use App\Notifications\TeacherResetPassword; // CUSTOM NOTIFICATION

class User extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable, CanResetPassword;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'class_id',
        'academic_year_id',
        'batch_id',
        'admission_date',
        'father_name',
        'mother_name',
        'mobno',
        'dob',
        'cnic',
        'decided_fee',
        'months',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // RELATIONSHIPS
    public function studentClass()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function studentAcademicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    // AUTO CREATE TEACHER PROFILE
    protected static function boot()
    {
        parent::boot();

        static::created(function ($user) {
            if ($user->role === 'teacher') {
                Teacher::create([
                    'user_id' => $user->id,
                ]);
            }
        });
    }

    // YE METHOD ADD KAREIN – PASSWORD RESET LINK CUSTOM
  public function sendPasswordResetNotification($token)
{
    if ($this->role === 'teacher') {
        $this->notify(new \App\Notifications\TeacherResetPassword($token, $this->email));
    } elseif ($this->role === 'student') {
        $this->notify(new \App\Notifications\StudentResetPassword($token, $this->email));
    } elseif ($this->role === 'admin') {
        $this->notify(new \App\Notifications\AdminResetPassword($token, $this->email));
    }
}

}