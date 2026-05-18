<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    //
    protected $fillable = ['dept_name', 'dept_code', 'description', 'head_of_dept'];
}

