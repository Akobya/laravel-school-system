<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\User;
use App\Models\Department; // ✅ ADD THIS

use Illuminate\Http\Request;

class AlumniController extends Controller

{
       public function dashboard()
{
     $alumnis = Alumni::with('user')->latest()->paginate(10);
    return view('alumni.dashboard', compact('alumnis'));

}

public function getStudents(Request $request)
{
    $students = User::where('batch', $request->batch)
        ->where('department_id', $request->department)
        ->get();

    return response()->json($students);
}
public function top()
{
 $alumnis = Alumni::with('user')->latest()->paginate(10);
 return view('alumni.top', compact('alumnis'));
}
public function index(Request $request)
{
    $query = Alumni::with('user.department');

    // 🔍 SEARCH
    if ($request->search) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%')
              ->orWhere('badge_id', 'like', '%' . $request->search . '%');
        });
    }

    // 🎯 FILTER: BATCH
    if ($request->batch) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('batch', $request->batch);
        });
    }

    // 🎯 FILTER: LEVEL
    if ($request->level) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('level', $request->level);
        });
    }

    // 🎯 FILTER: DEPARTMENT
    if ($request->department) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('department_id', $request->department);
        });
    }

    // ✅ PAGINATION (keep filters)
    $alumnis = $query->paginate(10)->withQueryString();

    $latestBatch = User::whereNotNull('batch')->max('batch');

if (!$request->batch) {
    $request->merge(['batch' => $latestBatch]);
}

    // ✅ REQUIRED FOR FILTER DROPDOWNS
    $batches = User::whereNotNull('batch')
        ->where('batch', '!=', '')
        ->distinct()
        ->orderBy('batch', 'desc')
        ->pluck('batch');

    $levels = User::whereNotNull('level')
        ->distinct()
        ->orderBy('level')
        ->pluck('level');

    $departments = Department::all();

    return view('alumni.index', compact(
        'alumnis',
        'batches',
        'levels',
        'departments'
    ));
}

public function show($id)
{
    $alumni = Alumni::with('user')->findOrFail($id);
    return view('alumni.show', compact('alumni'));
}

public function edit($id)
{
    $alumni = Alumni::with('user')->findOrFail($id);
    $batches = User::where('role', 'student')
                   ->whereNotNull('batch')
                   ->where('batch', '!=', '')
                   ->distinct()
                   ->orderBy('batch', 'desc')
                   ->pluck('batch');

    return view('alumni.edit', compact('alumni', 'batches'));
}

public function update(Request $request, $id)
{
    $alumni = Alumni::findOrFail($id);

    $request->validate([
        'user_id'              => 'required|exists:users,id',
        'job_title'            => 'required|string|max:255',
        'company_name'         => 'required|string|max:255',
        'location'             => 'nullable|string|max:255',
        'bio'                  => 'nullable|string',
        'coc_pass'             => 'nullable|in:pass,fail',
        'job_status'           => 'nullable|in:yes,no',
        'current_status'       => 'nullable|in:worker,student,both',
        'album'                => 'nullable|array',
        'album.*'              => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
        'object_title'         => 'nullable|string|max:255',
        'location_coordinates' => 'nullable|string',
    ]);

    $alumni->user_id              = $request->user_id;
    $alumni->job_title            = $request->job_title;
    $alumni->company_name         = $request->company_name;
    $alumni->location             = $request->location;
    $alumni->bio                  = $request->bio;
    $alumni->coc_pass             = $request->coc_pass;
    $alumni->job_status           = $request->job_status;
    $alumni->current_status       = $request->current_status;
    $alumni->object_title         = $request->object_title;
    $alumni->location_coordinates = $request->location_coordinates;

    if ($request->hasFile('album')) {
        $paths = [];
        foreach ($request->file('album') as $file) {
            $paths[] = $file->store('albums', 'public');
        }
        $alumni->album = $paths; // model auto-casts to JSON
    }

    $alumni->save();

    return redirect()->route('alumni.index')->with('success', 'Alumni record updated successfully!');
}

public function destroy($id)
{
    Alumni::findOrFail($id)->delete();
    return redirect()->route('alumni.index')->with('success', 'Alumni record deleted.');
}
public function create()
{
    $batches = User::where('role', 'student')
        ->whereNotNull('batch')
        ->where('batch', '!=', '')
        ->distinct()
        ->orderBy('batch', 'desc')
        ->pluck('batch');

    $departments = Department::all();

    return view('alumni.create', compact('batches', 'departments'));
}

    public function store(Request $request)
    {
        $request->validate([
            'user_id'              => 'required|exists:users,id',
            'job_title'            => 'required|string|max:255',
            'company_name'         => 'required|string|max:255',
            'location'             => 'nullable|string|max:255',
            'bio'                  => 'nullable|string',
            'coc_pass'             => 'nullable|in:pass,fail',
            'job_status'           => 'nullable|in:yes,no',
            'current_status'       => 'nullable|in:worker,student,both',
            'album'                => 'nullable|array',
            'album.*'              => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
            'object_title'         => 'nullable|string|max:255',
            'location_coordinates' => 'nullable|string',
        ]);

        $alumni = new Alumni();
        $alumni->user_id              = $request->user_id;
        $alumni->job_title            = $request->job_title;
        $alumni->company_name         = $request->company_name;
        $alumni->location             = $request->location;
        $alumni->bio                  = $request->bio;
        $alumni->coc_pass             = $request->coc_pass;
        $alumni->job_status           = $request->job_status;
        $alumni->current_status       = $request->current_status;
        $alumni->object_title         = $request->object_title;
        $alumni->location_coordinates = $request->location_coordinates;

        // Handle file uploads
if ($request->hasFile('album')) {

    $paths = [];

    foreach ($request->file('album') as $file) {

        if ($file && $file->isValid()) {
            $paths[] = $file->store('albums', 'public');
        }
    }

    $alumni->album = $paths;
}

        $alumni->save();

        return redirect()->route('alumni.create')->with('success', 'Alumni record created successfully!');
    }

    

    public function getStudentsByBatch(Request $request)
    {
        $students = User::where('role', 'student')
                        ->where('batch', $request->batch)
                        ->select('id', 'name')
                        ->get();

        return response()->json($students);
    }

}