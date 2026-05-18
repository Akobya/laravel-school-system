<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentStatus extends Model
{
    use HasFactory;

    protected $table = 'student_statuses';
    protected $fillable = [
        'student_id',
        'discipline_status',
        'behavior_score',
        'behavior_note',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}