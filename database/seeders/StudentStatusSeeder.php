<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentStatus;
use App\Models\User;

class StudentStatusSeeder extends Seeder
{
    public function run()
    {
        $students = User::where('role', 'student')->get();

        foreach ($students as $student) {
            StudentStatus::updateOrCreate(
                ['user_id' => $student->id],
                [
                    'student_coc' => 'pass',
                    'current_status' => 'learning',
                    'get_job' => 'no',
                    'notes' => null,
                ]
            );
        }
    }
}