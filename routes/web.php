<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    UserController, 
    DepartmentController, 
    CourseController, 
    TeacherController, 
    AuthController, 
    GradeController,
    StudentController,
    AttendanceController,
    StudentStatusController,
    AlumniController,
    DeptController
};

/*
|--------------------------------------------------------------------------|
| 1. Public & Authentication                                               |
|--------------------------------------------------------------------------|
*/

Route::get('/', fn() => view('welcome'));

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login')->name('login.submit');
    Route::post('/logout', 'logout')->name('logout');
});

/*
|--------------------------------------------------------------------------|
| 2. Protected Routes (Auth)                                               |
|--------------------------------------------------------------------------|
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------|
    | ADMIN SECTION                                                           |
    |--------------------------------------------------------------------------|
    */
  Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard');

    // Users (main system)
    Route::get('/users', [UserController::class, 'listAllUsers'])->name('users.index');
    Route::get('/users/role/{role}', [UserController::class, 'filterByRole'])->name('users.role');

    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    
    // Other resources
    Route::resource('courses', CourseController::class);
    Route::resource('departments', DepartmentController::class);
});

    /*
    |--------------------------------------------------------------------------|
    | TEACHER SECTION (CLEAN)                                                 |
    |--------------------------------------------------------------------------|
    */
    Route::middleware(['auth', 'role:teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {

        Route::get('/dashboard', [TeacherController::class, 'index'])->name('dashboard');
        Route::get('/profile', [TeacherController::class, 'profile'])->name('profile');
        Route::get('/courses', [TeacherController::class, 'courses'])->name('courses');

        Route::get('/course/{id}/students', [TeacherController::class, 'showStudents'])
            ->name('students');

        // ✅ Attendance page
        Route::get('/course/{id}/attendance', [TeacherController::class, 'attendancePage'])
            ->name('attendance');

        // ✅ Attendance store
        Route::post('/attendance/store', [TeacherController::class, 'store'])
            ->name('attendance.store');

        // ✅ Grades
        Route::post('/grades/store', [TeacherController::class, 'storeGrades'])
            ->name('grades.store');
    });

    /*
    |--------------------------------------------------------------------------|
    | STUDENT SECTION                                                          |
    |--------------------------------------------------------------------------|
    */
   Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        Route::get('/dashboard', [StudentController::class, 'index'])->name('dashboard');
        Route::get('/grades', [StudentController::class, 'grades'])->name('grades');
        Route::get('/attendance', [StudentController::class, 'attendance'])->name('attendance');
        Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    });

    /*
    |--------------------------------------------------------------------------|
    | STUDENT STATUS SECTION (TEACHER ONLY)                                     |
    |--------------------------------------------------------------------------|
    */
    Route::prefix('teacher')->name('teacher.')->group(function () {

        // Show Student Status
        Route::get('/student/{id}/status', [StudentStatusController::class, 'show'])
            ->name('student.status.show');  // Show student's status
        
        // Edit Student Status (form)
        Route::get('/student/{id}/status/edit', [StudentStatusController::class, 'edit'])
            ->name('student.status.edit');  // Edit student's status form
        
        // Update Student Status (submit form)
        Route::post('/student/{id}/status/update', [StudentStatusController::class, 'update'])
            ->name('student.status.update');  // Update student's status
        
        // Create Student Status
        Route::get('/student/{id}/status/create', [StudentStatusController::class, 'create'])
            ->name('student.status.create');  // Show create form
        
        // Store Student Status
        Route::post('/student/{id}/status/store', [StudentStatusController::class, 'store'])
            ->name('student.status.store');  // Save student's status
        Route::get('teacher/student/status', [StudentStatusController::class, 'index'])->name('teacher.student.status.index');
        
    });

   // routes/web.php



// routes/web.php

Route::middleware(['auth', 'role:dean'])
    ->prefix('dean')
    ->name('dean.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [StudentStatusController::class, 'dashboard'])
            ->name('dashboard');

        // Profile
        Route::get('/profile', [StudentStatusController::class, 'profile'])
            ->name('profile');

        // Resource routes (CRUD: index, create, store, show, edit, update, destroy)
        Route::resource('student-status', StudentStatusController::class);
    });




// ✅ Protected (auth) routes only
Route::middleware(['auth', 'role:alumni'])
    ->prefix('alumni')
    ->name('alumni.')
    ->group(function () {

    Route::get('/alumni/dashboard', [AlumniController::class, 'dashboard'])
        ->name('alumni.dashboard');

    Route::get('/alumni/top', [AlumniController::class, 'top'])
        ->name('alumni.top');

    Route::resource('alumni', AlumniController::class)
        ->where(['alumni' => '[0-9]+']); // ✅ correct parameter

    Route::get('/get-students-by-batch', [AlumniController::class, 'getStudentsByBatch']);

    Route::get('/get-students', [AlumniController::class, 'getStudents']);
});


  //department 

// ============================
// DEPT HEAD ROUTES
// ============================
Route::middleware(['auth', 'role:depthead'])
    ->prefix('depthead')
    ->name('depthead.')
    ->group(function () {

    // ========================
    // DASHBOARD (stats only)
    // ========================
    Route::get('/dashboard', [DeptController::class, 'dashboard'])
        ->name('dashboard');

    // ========================
    // COURSES MODULE
    // ========================

    // LIST + FILTER + BATCH NAVIGATION
    Route::get('/courses', [DeptController::class, 'index'])
        ->name('courses.index');

    // SHOW CREATE FORM
    Route::get('/courses/create', [DeptController::class, 'create'])
        ->name('courses.create');

    // STORE NEW COURSE
    Route::post('/courses', [DeptController::class, 'store'])
        ->name('courses.store');

    // SHOW EDIT FORM
    Route::get('/courses/{id}/edit', [DeptController::class, 'edit'])
        ->name('courses.edit');

    // UPDATE COURSE
    Route::put('/courses/{id}', [DeptController::class, 'update'])
        ->name('courses.update');

    // DELETE COURSE
    Route::delete('/courses/{id}', [DeptController::class, 'destroy'])
        ->name('courses.destroy');

});


});
