<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'student_id',
        'class_id',
        'teacher_id',
        'date',
        'status',
        'reason',
        'is_late',
        'marked_at',
    ];

    // Relation with Student
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Relation with Class
    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    // Relation with Teacherdweiedhewkwlde09wqsansioaijdoandia'aodmciwjdndiwicisjfqwdkjoajdiadliddjfa;sladsmdd cddsni'sqwqddkmaljadiwodowqjikkkmakjjdkslalkkakddnisdjiwojdladjaojdaljdiodwoouekdjiwehjsojowddnkadadao
   public function teacher()
{
    return $this->belongsTo(User::class, 'teacher_id', 'id');
}


 public function user()
{
    return $this->belongsTo(User::class, 'student_id', 'id');
}

}
