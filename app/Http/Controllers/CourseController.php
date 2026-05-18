<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // --- 1. NAVIGATION LOGIC (For Admin/Main Table) ---
        
        // Get all unique years from Users to create the timeline
        $allBatches = User::whereNotNull('batch')
                          ->distinct()
                          ->pluck('batch')
                          ->sort()
                          ->values(); 

        // Determine which year to show in the main table. Default to latest.
        $selectedBatch = $request->get('batch', $allBatches->last());

        // Prev/Next Logic
        $currentIndex = $allBatches->search($selectedBatch);
        $prevBatch = ($currentIndex > 0) ? $allBatches[$currentIndex - 1] : null;
        $nextBatch = ($currentIndex < $allBatches->count() - 1) ? $allBatches[$currentIndex + 1] : null;

        // --- 2. DATA FETCHING ---

        // Main list: Fetch ONLY courses for the year currently being viewed
        $courses = Course::with(['department', 'teacher'])
                         ->where('batch', $selectedBatch)
                         ->get();

        // Student Specific: The "Triple Match" (Level + Dept + Batch)
        $myCourses = collect();
        if ($user && $user->role === 'student') {
            $myCourses = Course::where('department_id', $user->department_id)
                               ->where('level', $user->level)
                               ->where('batch', $user->batch)
                               ->get();
        }

        // Dropdown Data
        $departments = Department::all();
        $teachers = User::where('role', 'teacher')->get();
        $existingLevels = User::whereNotNull('level')->distinct()->pluck('level')->sort();
        $existingBatches = $allBatches->reverse(); // Show newest first in dropdown

        return view('depthead.courses.create', compact(
            'courses', 
            'departments', 
            'teachers', 
            'existingLevels', 
            'existingBatches', 
            'selectedBatch', 
            'prevBatch', 
            'nextBatch',
            'myCourses'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_name'   => 'required',
            'course_code'   => 'required|unique:courses',
            'credit_hour'   => 'required|numeric',
            'level'         => 'required',
            'batch'         => 'required',
            'department_id' => 'required',
            'teacher_id'    => 'required',
        ]);

        Course::create($request->all());

        // Redirect back to the specific batch year created
      return redirect()->route('depthead.courses.create', ['batch' => $request->batch])
                 ->with('success', 'Course created successfully!');
    }
    // Show the form to edit a specific course
public function edit($id)
{
    $course = Course::findOrFail($id);
    $departments = Department::all();
    $teachers = User::where('role', 'teacher')->get();
    
    // We use the same levels and batches as the index
    $existingLevels = User::whereNotNull('level')->distinct()->pluck('level')->sort();
    $existingBatches = User::whereNotNull('batch')->distinct()->pluck('batch')->sortDesc();

    return view('courses.edit', compact('course', 'departments', 'teachers', 'existingLevels', 'existingBatches'));
}

// Update the course in the database
public function update(Request $request, $id)
{
    $course = Course::findOrFail($id);
    $course->update($request->all());

    return redirect()->route('depthead.courses.create', ['batch' => $course->batch])
                     ->with('success', 'Course updated!');
}

// Remove the course
public function destroy($id)
{
    $course = Course::findOrFail($id);
    $batch = $course->batch; // Keep batch to redirect back to the same year
    $course->delete();

    return redirect()->route('depthead.courses.create', ['batch' => $batch])
                     ->with('success', 'Course deleted!');
}
public function create(Request $request)
{
    $departments = Department::all();
    $teachers = User::where('role', 'teacher')->get();

    $existingLevels = User::whereNotNull('level')->distinct()->pluck('level')->sort();
    $existingBatches = User::whereNotNull('batch')->distinct()->pluck('batch')->sort();

    $selectedBatch = $request->batch;

    // ADD THESE (IMPORTANT)
    $allBatches = User::whereNotNull('batch')
                      ->distinct()
                      ->pluck('batch')
                      ->sort()
                      ->values();

    $currentIndex = $allBatches->search($selectedBatch);
    $prevBatch = ($currentIndex > 0) ? $allBatches[$currentIndex - 1] : null;
    $nextBatch = ($currentIndex < $allBatches->count() - 1) ? $allBatches[$currentIndex + 1] : null;

    $courses = Course::where('batch', $selectedBatch)->get();

    $myCourses = collect();

    return view('depthead.create', compact(
        'departments',
        'teachers',
        'existingLevels',
        'existingBatches',
        'selectedBatch',
        'prevBatch',
        'nextBatch',
        'courses',
        'myCourses'
    ));
}
}