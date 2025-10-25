<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Course extends Model
{
    protected $fillable=['teacher_id','title', 'description', 'duration'];

    public function enrollments(){
        return $this->hasMany(Enrollment::class);
    }

    public function teachers(){
        return $this->belongsTo(User::class,'teacher_id');
    }

    public function enrolled()
    {
        return $this->hasOne(Enrollment::class, 'course_id')
            ->where('student_id', Auth::id());
    }
}
