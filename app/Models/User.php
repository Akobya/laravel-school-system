<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Department;
use App\Models\Grade;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password','photo','role', 'badge_id',
        'status', 'level', 'department_id', 'phone', 'onSchool',
        'sex', 'birth_date', 'batch'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
    public function attendances()
{
    return $this->hasMany(Attendance::class);
}
public function attendance()
{
    return $this->hasMany(Attendance::class, 'user_id');
}
// In User Model
// In User.php model

    public function studentStatus()
    {
        return $this->hasOne(StudentStatus::class, 'student_id'); // Assuming 'student_id' is the foreign key
    }

    
}