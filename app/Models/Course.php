<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    // Added 'level' to the fillable array so it can be saved to the database
    protected $fillable = [
        'course_name', 
        'course_code', 
        'credit_hour', 
        'description', 
        'department_id', 
        'teacher_id',
        'batch',
        'level' 
    ];

    // Link to Department
 public function department()
{
    // Ensure the column in your courses table is 'department_id'
    return $this->belongsTo(Department::class, 'department_id');
}

    // Link to Teacher (User model)
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function attendances()
{
    return $this->hasMany(Attendance::class);
}
public function students()
{
    return $this->hasMany(User::class, 'course_id');
}
    
}