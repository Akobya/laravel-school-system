<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    // Table name (optional, if it doesn't follow Laravel's naming convention)
    protected $table = 'alumnis';

    // Primary key (optional, if your primary key is 'id')
    protected $primaryKey = 'id';

    // Fillable attributes (what fields are mass assignable)
    protected $fillable = [
        'user_id',
        'job_title',
        'company_name',
        'location',
        'bio',
        'coc_pass',
        'job_status',
        'current_status',
        'album',
        'object_title',
        'location_coordinates'
    ];

    // Cast album to array (since it's stored as JSON in the database)
    protected $casts = [
        'album' => 'array', // Automatically cast the 'album' column to an array
    ];

    // Defining the relationship with the User model (One-to-One)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Add any custom methods or business logic for the Alumni here
}