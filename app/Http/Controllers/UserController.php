<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Critical import
use App\Models\Department; // 1. Add this import at the top
use App\Models\Course;
use App\Models\StudentStatus;
use Illuminate\Support\Facades\DB;


class UserController extends Controller

{


public function index(Request $request)
{
    // ======================
    // BASIC COUNTS
    // ======================
    $studentCount = User::where('role', 'student')->count();
    $teacherCount = User::where('role', 'teacher')->count();
    $courseCount  = Course::count();
    $deptCount    = Department::count();

    // ======================
    // EXTRA STATS (IMPORTANT)
    // ======================
    $adminCount = User::where('role', 'admin')->count();
    $deanCount  = User::where('role', 'dean')->count();

    // ======================
    // STUDENT STATUS STATS
    // ======================
    $totalReports = StudentStatus::count();
    $avgScore = StudentStatus::avg('behavior_score');

    $probationCount = StudentStatus::where('discipline_status', 'Probation')->count();
    $warningCount   = StudentStatus::where('discipline_status', 'Warning')->count();
    $goodCount      = StudentStatus::where('discipline_status', 'Good Standing')->count();

    // ======================
    // RECENT USERS
    // ======================
    $recentUsers = User::latest()->take(5)->get();

    // ======================
    // RECENT STATUS
    // ======================
    $recentStatuses = StudentStatus::with('student')
        ->latest()
        ->take(5)
        ->get();

    // ======================
    // MONTHLY TREND
    // ======================
    $monthlyUsers = User::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
        ->whereYear('created_at', date('Y'))
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->orderBy('month')
        ->get();

    return view('admin.dashboard', compact(
        'studentCount',
        'teacherCount',
        'courseCount',
        'deptCount',
        'adminCount',
        'deanCount',
        'totalReports',
        'avgScore',
        'probationCount',
        'warningCount',
        'goodCount',
        'recentUsers',
        'recentStatuses',
        'monthlyUsers'
    ));
}

public function listAllUsers(Request $request)
{
    $query = User::with('department');

    // SEARCH LOGIC
    if ($request->search) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('badge_id', 'LIKE', "%{$search}%")
              ->orWhereHas('department', function ($d) use ($search) {
                  $d->where('dept_name', 'LIKE', "%{$search}%")
                    ->orWhere('dept_code', 'LIKE', "%{$search}%");
              });
        });
    }

    $users = $query->latest()->get();

    return view('admin.userMgt.index', compact('users'));
}

public function listTeachers()
{
    $users = User::where('role', 'teacher')->get();
    return view('admin.userMgt.index', compact('users'));
}

// Add a NEW method for the registration form
public function listStudents() {
    $users = User::where('role', 'student')->get();
    return view('admin.userMgt.index', compact('users'));
}

public function create()
{
    $departments = Department::orderBy('dept_name', 'asc')->get();

    // Get unique batches from users
    $batches = User::whereNotNull('batch')
        ->select('batch')
        ->distinct()
        ->orderBy('batch', 'desc')
        ->pluck('batch');

    // Get unique levels from users
    $levels = User::whereNotNull('level')
        ->select('level')
        ->distinct()
        ->orderBy('level')
        ->pluck('level');

    return view('admin.userMgt.create', compact('departments', 'batches', 'levels'));
}

// Add this inside your UserController class
public function edit($id)
{
    // 1. Find the user by ID
    $user = \App\Models\User::findOrFail($id);

    // 2. Fetch departments (for the dropdown in the edit form)
    $departments = \App\Models\Department::all();

    // 3. Return the edit view (make sure this file exists)
    return view('admin.userMgt.edit', compact('user', 'departments'));
}

public function grades()
{
    return $this->hasMany(Grade::class);
}


public function filterByRole($role)
{
    $users = User::with('department')
                ->where('role', $role)
                ->get();

    return view('admin.userMgt.index', compact('users'));
}

public function store(Request $request)
{
    // 1. Validation
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'badge_id' => 'required|unique:users',
        // Only require password if the role is NOT student
        'password' => $request->role !== 'student' ? 'required|min:6' : 'nullable',
    ]);

    // 2. Logic for Password Assignment
    if ($request->role === 'student') {
        // For students, use their Badge ID (e.g., STU-001) as the password
        $finalPassword = bcrypt($request->badge_id);
    } else {
        // For others, use the password they typed in the form
        $finalPassword = bcrypt($request->password);
    }

    // 3. Photo Handling (Keep your existing code)
    $photoPath = null;
    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store('profile_photos', 'public');
    }

    // 4. Create User
    \App\Models\User::create([
        'name'          => $request->name,
        'email'         => $request->email,
        'badge_id'      => $request->badge_id,
        'department_id' => $request->department_id,
        'password'      => $finalPassword, // Use the variable we created above
        'role'          => $request->role,
        'status'        => $request->status,
        'level'         => $request->level,
        'phone'         => $request->phone,
        'onSchool'      => $request->has('onSchool'), 
        'sex'           => $request->sex, 
        'birth_date'    => $request->birth_date,
        'batch'         => $request->batch,
        'photo'         => $photoPath, 
    ]);

    return redirect()->route('admin.users.index')->with('success', 'User added successfully!');
}

public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'role' => 'required',
        'department_id' => 'nullable',
        'badge_id' => 'nullable',
        'phone' => 'nullable',
        'level' => 'nullable',
        'batch' => 'nullable',
        'status' => 'nullable',
    ]);

    // Password update (optional)
    if ($request->filled('password')) {
        $data['password'] = bcrypt($request->password);
    }

    // Photo update
    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('profile_photos', 'public');
    }

    $user->update($data);

    return redirect()->route('admin.users.index')
        ->with('success', 'User updated successfully!');
}

public function department()
{
    return $this->hasOne(Department::class, 'dept_head');
}
public function profile()
{
        return view('admin.profile');


}

}