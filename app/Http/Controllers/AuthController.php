<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return \view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = trim($credentials['username']);
        $isStudentIdLogin = preg_match('/^\d{8}$/', $username) === 1;

        if ($isStudentIdLogin) {
            $studentExists = Student::where('student_id', $username)->exists();
            $accountExists = User::where('student_id', $username)
                ->orWhere('username', $username)
                ->exists();

            if ($studentExists && !$accountExists) {
                return \back()->withErrors([
                    'username' => 'Student ID is recognized but not registered yet. Please sign up first.',
                ])->onlyInput('username');
            }
        }

        if (!Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
            return \back()->withErrors(['username' => 'Invalid username or password.'])->onlyInput('username');
        }

        $request->session()->regenerate();

        $user = $request->user();
        if ($user->role === 'admin') {
            return \redirect('/admin/students');
        }

        return \redirect('/student/dashboard');
    }

    public function showRegister()
    {
        return \view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|size:8',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $student = Student::where('student_id', $validated['student_id'])->first();
        if (!$student) {
            return \back()->withErrors(['student_id' => 'Student ID not found. Please ask the admin to add you first.'])
                ->onlyInput('student_id');
        }

        $existing = User::where('student_id', $validated['student_id'])->orWhere('username', $validated['student_id'])->first();
        if ($existing) {
            return \back()->withErrors(['student_id' => 'Account already exists for this Student ID.'])
                ->onlyInput('student_id');
        }

        User::create([
            'name' => trim($student->first_name . ' ' . $student->last_name),
            'email' => $validated['student_id'] . '@student.local',
            'username' => $validated['student_id'],
            'student_id' => $validated['student_id'],
            'role' => 'student',
            'password' => Hash::make($validated['password']),
        ]);

        return \redirect('/login')->with('success', 'Account created. You can now log in.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return \redirect('/login');
    }
}

