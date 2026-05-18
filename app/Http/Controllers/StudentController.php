<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display the student dashboard with their specific courses.
     */
public function index()
{
    $user = auth()->user();

    $courses = \App\Models\Course::where('department_id', $user->department_id)
        ->where('level', $user->level)
        ->get();

    $attendanceData = [];
    $gradeData = [];
    $labels = [];

    foreach ($courses as $course) {

        $labels[] = $course->course_name;

        // Attendance
        $att = $user->attendances()
            ->where('course_id', $course->id)
            ->get();

        $present = $att->where('status', 'present')->count();
        $total = $att->count();

        $attendanceData[] = $total > 0
            ? round(($present / $total) * 100)
            : 0;

        // Grade
        $grade = $user->grades()
            ->where('subject_name', $course->course_name)
            ->first();

        $gradeData[] = $grade->score ?? 0;
    }

    return view('student.dashboard', compact(
        'courses',
        'labels',
        'attendanceData',
        'gradeData'
    ));
}

public function grades()
{
    $myCourses = \App\Models\Course::where('department_id', auth()->user()->department_id)
        ->where('level', auth()->user()->level)
        ->get();

    return view('student.grades', compact('myCourses'));
}



public function attendance()
{
    return view('student.attendance');
}

public function profile()
{
    return view('student.profile');
}

}