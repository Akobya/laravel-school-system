<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Grade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Teacher Dashboard
     */
    public function index()
    {
        $teacherId = Auth::id();

        $courses = Course::where('teacher_id', $teacherId)->get();

        $courseIds = $courses->pluck('id');

        $studentsCount = User::where('role', 'student')->count();

        $present = Attendance::whereIn('course_id', $courseIds)
            ->where('status', 'present')
            ->count();

        $absent = Attendance::whereIn('course_id', $courseIds)
            ->where('status', 'absent')
            ->count();

        $avgGrade = Grade::avg('score');

        return view('teacher.dashboard', [
            'courses' => $courses,
            'courseCount' => $courses->count(),
            'studentsCount' => $studentsCount,
            'present' => $present,
            'absent' => $absent,
            'avgGrade' => $avgGrade
        ]);
    }

    public function __construct()
    {
        // Removed the alumni_tracker middleware
        // $this->middleware('role:alumni_tracker'); // No longer needed
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'attendance' => 'required|array'
        ]);

        $today = now()->toDateString();

        foreach ($request->attendance as $data) {
            Attendance::updateOrCreate(
                [
                    'user_id' => $data['user_id'],
                    'course_id' => $request->course_id,
                    'date' => $today,
                ],
                [
                    'status' => $data['status']
                ]
            );
        }

        return back()->with('success', 'Attendance saved successfully!');
    }

    public function storeGrades(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'department_id' => 'required',
            'grades' => 'required|array'
        ]);

        foreach ($request->grades as $data) {
            Grade::updateOrCreate(
                [
                    'user_id' => $data['user_id'],
                    'subject_name' => $request->course_name,
                ],
                [
                    'department_id' => $request->department_id,
                    'score' => $data['score'],
                    'remarks' => $data['remarks'] ?? null,
                ]
            );
        }

        return back()->with('success', 'Grades saved successfully!');
    }

    public function profile()
    {
        return view('teacher.profile');
    }

    /**
     * Show students for a specific course
     */
    public function showStudents($id)
    {
        // Find course with department
        $course = Course::with('department')->findOrFail($id);

        // Get students matching course criteria
        $students = User::where('role', 'student')
            ->where('department_id', $course->department_id)
            ->where('level', $course->level)
            ->get();

        // Return student list view
        return view('teacher.students', compact('students', 'course'));
    }

    public function studentsPage()
    {
        $teacherId = Auth::id();

        $courses = Course::where('teacher_id', $teacherId)->get();

        return view('teacher.student_mgt.students', compact('courses'));
    }

    public function attendancePage($id, Request $request)
    {
        $course = Course::findOrFail($id);

        $selectedDate = $request->date ?? now()->toDateString();

        $students = User::where('role', 'student')
            ->where('department_id', $course->department_id)
            ->where('level', $course->level)
            ->with(['attendance' => function ($q) use ($course) {
                $q->where('course_id', $course->id)
                  ->orderBy('date', 'desc');
            }])
            ->get();

        $attendance = Attendance::where('course_id', $course->id)
            ->where('date', $selectedDate)
            ->get()
            ->keyBy('user_id');

        $dates = Attendance::where('course_id', $course->id)
            ->select('date')
            ->distinct()
            ->orderBy('date', 'desc')
            ->pluck('date');

        return view('teacher.attendance', compact(
            'course',
            'students',
            'attendance',
            'dates',
            'selectedDate'
        ));
    }

    public function courses()
    {
        $teacherId = auth()->id();

        $courses = Course::with('department')
            ->where('teacher_id', $teacherId)
            ->get();

        return view('teacher.courses', [
            'courses' => $courses,
            'totalCourses' => $courses->count()
        ]);
    }
}