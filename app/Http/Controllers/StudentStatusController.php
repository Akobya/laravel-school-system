<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\StudentStatus;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Department; 
use Illuminate\Support\Facades\DB;
class StudentStatusController extends Controller
{



public function index(Request $request)
{
    $query = StudentStatus::with('student');

    // =========================
    // FILTERS
    // =========================
    if ($request->batch) {
        $query->whereHas('student', function ($q) use ($request) {
            $q->where('batch', $request->batch);
        });
    }

    if ($request->level) {
        $query->whereHas('student', function ($q) use ($request) {
            $q->where('level', $request->level);
        });
    }

    if ($request->department) {
        $query->whereHas('student', function ($q) use ($request) {
            $q->where('department_id', $request->department);
        });
    }

    // =========================
    // DEFAULT BATCH = CURRENT YEAR
    // =========================
    $currentBatch = $request->batch ?? date('Y');

    // Apply default batch filter if not selected
    if (!$request->batch) {
        $query->whereHas('student', function ($q) use ($currentBatch) {
            $q->where('batch', $currentBatch);
        });
    }

    // =========================
    // RESULTS
    // =========================
    $statuses = $query->latest()->get();

    // =========================
    // DROPDOWNS (FROM USERS TABLE)
    // =========================
    $batches = User::where('role', 'student')
        ->pluck('batch')
        ->filter()
        ->unique()
        ->sort()
        ->values();

    $levels = User::where('role', 'student')
        ->pluck('level')
        ->filter()
        ->unique()
        ->sort()
        ->values();

    $departments = Department::all();

    // =========================
    // NAVIGATION (prev / next batch)
    // =========================
    $batchList = $batches->values();
    $index = $batchList->search($currentBatch);

    $prevBatch = ($index !== false && $index > 0)
        ? $batchList[$index - 1]
        : null;

    $nextBatch = ($index !== false && $index < $batchList->count() - 1)
        ? $batchList[$index + 1]
        : null;

    return view('dean.student-status.index', compact(
        'statuses',
        'batches',
        'levels',
        'departments',
        'currentBatch',
        'prevBatch',
        'nextBatch'
    ));
}
    
public function create()
{
    $students = User::where('role', 'student')->get();

    return view('dean.student-status.create', compact('students'));
}



public function dashboard(Request $request)
{
    if (auth()->user()->role !== 'dean') {
        abort(403, 'Access denied');
    }

    // =========================
    // BASE QUERY (IMPORTANT FIX)
    // =========================
    $statusesQuery = StudentStatus::with('student');

    $statuses = $statusesQuery->latest()->get();

    // =========================
    // STATS
    // =========================
    $totalReports = $statuses->count();

    $avgScore = $statuses->avg('behavior_score') ?? 0;

    $probationCount = $statuses->where('discipline_status', 'bad')->count();
    $warningCount = $statuses->where('discipline_status', 'warning')->count();
    $goodStandingCount = $statuses->where('discipline_status', 'good')->count();

    $totalStudents = User::where('role', 'student')->count();

    // =========================
    // FILTER DATA
    // =========================
    $batches = User::where('role', 'student')
        ->pluck('batch')
        ->filter()
        ->unique()
        ->sort()
        ->values();

    $levels = User::where('role', 'student')
        ->pluck('level')
        ->filter()
        ->unique()
        ->sort()
        ->values();

    $departments = Department::all();

    // =========================
    // LATEST UPDATES
    // =========================
    $latestUpdates = StudentStatus::with('student')
        ->latest()
        ->take(5)
        ->get();

    return view('dean.dashboard', compact(
        'statuses',
        'totalReports',
        'avgScore',
        'probationCount',
        'warningCount',
        'goodStandingCount',
        'totalStudents',
        'batches',
        'levels',
        'departments',
        'latestUpdates'
    ));
}

    public function profile()
    {
        return view('dean.profile');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'        => 'required|exists:users,id',
            'discipline_status' => 'required|string|max:255',
            'behavior_score'    => 'required|integer|min:0|max:100',
            'behavior_note'     => 'nullable|string',
        ]);

        StudentStatus::create($validated);

        return redirect()->route('dean.student-status.index')
            ->with('success', 'Student status created successfully.');
    }

    public function show(StudentStatus $studentStatus)
    {
        return view('dean.student-status.show', compact('studentStatus'));
    }

public function edit(StudentStatus $studentStatus)
{
    $students = User::where('role', 'student')->get();

    return view('dean.student-status.edit', [
        'studentStatus' => $studentStatus,
        'students' => $students
    ]);
}

    public function update(Request $request, StudentStatus $studentStatus)
    {
        $validated = $request->validate([
            'discipline_status' => 'required|string|max:255',
            'behavior_score'    => 'required|integer|min:0|max:100',
            'behavior_note'     => 'nullable|string',
        ]);

        $studentStatus->update($validated);

        return redirect()->route('dean.student-status.index')
            ->with('success', 'Student status updated successfully.');
    }

    public function destroy(StudentStatus $studentStatus)
    {
        $studentStatus->delete();

        return redirect()->route('dean.student-status.index')
            ->with('success', 'Record deleted successfully.');
    }
}