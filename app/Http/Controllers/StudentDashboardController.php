<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $student = Student::where('student_id', $user->student_id)->first();

        return view('student.dashboard', [
            'student' => $student,
        ]);
    }
}

