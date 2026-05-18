<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grade;

class GradeController extends Controller
{
    public function store(Request $request)
    {
        // ✅ Validate input first (VERY IMPORTANT)
        $request->validate([
            'grades' => 'required|array',
            'grades.*.user_id' => 'required|integer',
            'grades.*.score' => 'required|numeric|min:0|max:100',
            'course_name' => 'required',
            'department_id' => 'required',
        ]);

        // ✅ Loop safely
        foreach ($request->grades as $gradeData) {

            Grade::updateOrCreate(
                [
                    'user_id' => $gradeData['user_id'],
                    'subject_name' => $request->course_name,
                ],
                [
                    'department_id' => $request->department_id,
                    'score' => $gradeData['score'],
                    'remarks' => $gradeData['remarks'] ?? null,
                ]
            );
        }

        return back()->with('success', 'Grades updated successfully!');
    }
}