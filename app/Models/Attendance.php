<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Course;

class Attendance extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'date',
        'status'
    ];

    /**
     * Student relationship
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Course relationship
     */
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}