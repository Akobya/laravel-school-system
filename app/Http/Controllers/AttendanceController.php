<?php

namespace App\Http\Controllers;
    use App\Models\Attendance;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{


public function takeAttendance($courseId)
{
    $course = Course::findOrFail($courseId);

    $students = User::where('role', 'student')
        ->where('department_id', $course->department_id)
        ->where('level', $course->level)
        ->get();

    return view('teacher.attendance', compact('students', 'course'));
}
public function store(Request $request)
{
    foreach ($request->attendance as $data) {

        Attendance::updateOrCreate(
            [
                'user_id' => $data['user_id'],
                'course_id' => $request->course_id,
                'date' => date('Y-m-d'),
            ],
            [
                'status' => $data['status']
            ]
        );
    }

    return back()->with('success', 'Attendance saved!');
}
}
