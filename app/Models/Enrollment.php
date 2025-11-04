<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'course_id',
        'enrolled_at',
    ];

    protected $casts = [
        'enrolled_at' => 'datetime',
    ];

    // Enrollment এর student
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Enrollment এর course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}