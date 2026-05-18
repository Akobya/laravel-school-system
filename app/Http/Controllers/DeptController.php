<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use Illuminate\Validation\Rule;

class DeptController extends Controller
{
    // =========================
    // COMMON DATA FUNCTION
    // =========================
    private function getDeptData($request)
    {
        $department = auth()->user()->department;

        if (!$department) {
            abort(403, 'No department assigned');
        }

        $existingBatches = User::where('department_id', $department->id)
            ->where('role', 'student')
            ->pluck('batch')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $existingLevels = User::where('department_id', $department->id)
            ->where('role', 'student')
            ->pluck('level')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $selectedBatch = $request->batch ?? $existingBatches->first();

        $courses = Course::where('department_id', $department->id)
            ->where('batch', $selectedBatch)
            ->get();

        $teachers = User::where('role', 'teacher')
            ->where('department_id', $department->id)
            ->get();

        $batches = $existingBatches;
        $index = $batches->search($selectedBatch);

        $prevBatch = ($index !== false && $index > 0) ? $batches[$index - 1] : null;
        $nextBatch = ($index !== false && $index < $batches->count() - 1) ? $batches[$index + 1] : null;

        return compact(
            'department',
            'existingBatches',
            'existingLevels',
            'selectedBatch',
            'courses',
            'teachers',
            'prevBatch',
            'nextBatch'
        );
    }

    // =========================
    // INDEX
    // =========================
    public function index(Request $request)
    {
        return view('depthead.courses.index', $this->getDeptData($request));
    }

    // =========================
    // CREATE
    // =========================
    public function create(Request $request)
    {
        return view('depthead.courses.create', $this->getDeptData($request));
    }

    // =========================
    // STORE (FIXED)
    // =========================
    public function store(Request $request)
    {
        $department = auth()->user()->department;

        if (!$department) {
            abort(403, 'No department assigned');
        }

        // ✅ VALIDATION (FIXED UNIQUE RULE)
        $validated = $request->validate([
            'course_name' => 'required|string|max:255',

            'course_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('courses')->where(function ($query) use ($department) {
                    return $query->where('department_id', $department->id);
                }),
            ],

            'credit_hour' => 'required|integer',
            'batch'       => 'required',
            'level'       => 'required',
            'teacher_id'  => 'required|exists:users,id',
        ]);

        // ✅ Ensure teacher belongs to same department
        $teacher = User::where('id', $validated['teacher_id'])
            ->where('department_id', $department->id)
            ->first();

        if (!$teacher) {
            return back()->withErrors([
                'teacher_id' => 'Invalid teacher for this department'
            ])->withInput();
        }

        // ✅ CREATE COURSE
        Course::create([
            'course_name'   => $validated['course_name'],
            'course_code'   => $validated['course_code'],
            'credit_hour'   => $validated['credit_hour'],
            'batch'         => $validated['batch'],
            'level'         => $validated['level'],
            'teacher_id'    => $teacher->id,
            'department_id' => $department->id,
        ]);

        return redirect()->route('depthead.courses.index')
            ->with('success', 'Course created successfully');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $department = auth()->user()->department;

        $course = Course::where('id', $id)
            ->where('department_id', $department->id)
            ->firstOrFail();

        $teachers = User::where('role', 'teacher')
            ->where('department_id', $department->id)
            ->get();

        $existingBatches = User::where('department_id', $department->id)
            ->where('role', 'student')
            ->pluck('batch')
            ->unique();

        $existingLevels = User::where('department_id', $department->id)
            ->where('role', 'student')
            ->pluck('level')
            ->unique();

        return view('depthead.courses.edit', compact(
            'course',
            'teachers',
            'existingBatches',
            'existingLevels'
        ));
    }

    // =========================
    // UPDATE (FIXED)
    // =========================
    public function update(Request $request, $id)
    {
        $department = auth()->user()->department;

        $course = Course::where('id', $id)
            ->where('department_id', $department->id)
            ->firstOrFail();

        $validated = $request->validate([
            'course_name' => 'required|string|max:255',

            'course_code' => [
                'required',
                'string',
                Rule::unique('courses')->ignore($course->id)->where(function ($query) use ($department) {
                    return $query->where('department_id', $department->id);
                }),
            ],

            'credit_hour' => 'required|integer',
            'batch'       => 'required',
            'level'       => 'required',
            'teacher_id'  => 'required|exists:users,id',
        ]);

        $course->update($validated);

        return redirect()->route('depthead.courses.index')
            ->with('success', 'Course updated successfully');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $department = auth()->user()->department;

        Course::where('id', $id)
            ->where('department_id', $department->id)
            ->delete();

        return redirect()->back()
            ->with('success', 'Deleted successfully');
    }

    // =========================
    // DASHBOARD
    // =========================
/// =========================
    // DASHBOARD
    // =========================
    public function dashboard()
    {
        if (auth()->user()->role !== 'dept_head') {
            abort(403);
        }

        $department = auth()->user()->department;

        if (!$department) {
            abort(403);
        }

        // --- Core Counts ---
        $totalCourses = Course::where('department_id', $department->id)->count();
        
        $totalTeachers = User::where('role', 'teacher')
            ->where('department_id', $department->id)
            ->count();

        $totalStudents = User::where('role', 'student')
            ->where('department_id', $department->id)
            ->count();

        // --- Enhanced Statistics ---
        $averageCreditHours = Course::where('department_id', $department->id)
            ->avg('credit_hour') ?? 0;

        $studentTeacherRatio = $totalTeachers > 0 
            ? round($totalStudents / $totalTeachers, 1) 
            : 0;

        // Cumulative stats for workload
        $totalCreditHours = Course::where('department_id', $department->id)
            ->sum('credit_hour') ?? 0;

        $coursesByLevel = Course::where('department_id', $department->id)
            ->selectRaw('level, count(*) as count, sum(credit_hour) as total_credits')
            ->groupBy('level')
            ->orderBy('level')
            ->get();

        $coursesByBatch = Course::where('department_id', $department->id)
            ->selectRaw('batch, count(*) as count, sum(credit_hour) as total_credits')
            ->groupBy('batch')
            ->orderBy('batch')
            ->get();

        // --- Recent Activity ---
        $recentCourses = Course::where('department_id', $department->id)
            ->latest()
            ->take(5)
            ->get();

        return view('depthead.dashboard', compact(
            'department',
            'totalCourses',
            'totalTeachers',
            'totalStudents',
            'averageCreditHours',
            'totalCreditHours',
            'studentTeacherRatio',
            'coursesByLevel',
            'coursesByBatch',
            'recentCourses'
        ));
    }
}