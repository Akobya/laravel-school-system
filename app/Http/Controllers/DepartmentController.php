<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department; // <--- CRITICAL: You must add this line!

class DepartmentController extends Controller
{
    public function index()
    {
        // Now it knows what "Department" is
        $departments = Department::all();
       return view('admin.departments.index', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dept_name' => 'required|unique:departments,dept_name',
            'dept_code' => 'required|unique:departments,dept_code',
        ]);

        // This will save dept_name, dept_code, description, and head_of_dept
        Department::create([
            'dept_name'    => $request->dept_name,
            'dept_code'    => $request->dept_code,
            'description'  => $request->description,
            'head_of_dept' => $request->head_of_dept,
        ]);

        return redirect()->back()->with('success', 'Department added successfully!');
    }
    // Show the edit form
 public function edit($id)
 {
    $department = Department::findOrFail($id);
    return view('admin.departments.edit', compact('department'));
 }

// Save the changes
public function update(Request $request, $id)
{
    $request->validate([
        'dept_name' => 'required|unique:departments,dept_name,' . $id,
        'dept_code' => 'required|unique:departments,dept_code,' . $id,
    ]);

    $department = Department::findOrFail($id);
    $department->update($request->all());

    return redirect()->route('admin.departments.index')->with('success', 'Department updated successfully!');
}
public function head()
{
    return $this->belongsTo(User::class, 'dept_head');
}

    public function destroy($id)
    {
        $department = Department::findOrFail($id);

        $department->delete();

        return redirect()->route('admin.departments.index')
            ->with('success', 'Department deleted successfully');
    }


}