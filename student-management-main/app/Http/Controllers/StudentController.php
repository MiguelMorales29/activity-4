<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::latest()->get();

        return view('students.index', compact('students'));
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'student_number' => trim((string) $request->input('student_number')),
            'full_name' => trim((string) $request->input('full_name')),
            'email' => trim((string) $request->input('email')),
            'course' => trim((string) $request->input('course')),
        ]);

        $validated = $request->validate(
            [
                'student_number' => [
                    'required',
                    'string',
                    'max:50',
                    'unique:students,student_number',
                ],
                'full_name' => [
                    'required',
                    'string',
                    'max:255',
                ],
                'email' => [
                    'required',
                    'email',
                    'max:255',
                    'unique:students,email',
                ],
                'course' => [
                    'required',
                    'string',
                    'max:100',
                ],
            ],
            [
                'student_number.required' => 'Please enter the student number.',
                'student_number.unique' => 'This student number is already registered.',
                'full_name.required' => 'Please enter the student’s full name.',
                'email.required' => 'Please enter the student’s email address.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'This email address is already registered.',
                'course.required' => 'Please enter the student’s course.',
            ],
        );

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student registered successfully.');
    }
}
