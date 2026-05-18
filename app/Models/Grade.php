<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Department;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'department_id',
        'subject_name',
        'score',
        'remarks',
    ];

    /**
     * A grade belongs to a student
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * A grade belongs to a department
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}