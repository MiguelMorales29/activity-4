<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $studentCount = Student::count();

        $recentStudents = Student::query()
            ->latest()
            ->limit(5)
            ->get([
                'id',
                'student_number',
                'full_name',
                'course',
                'created_at',
            ]);

        return view('dashboard', [
            'userName' => $request->user()->name,
            'studentCount' => $studentCount,
            'recentStudents' => $recentStudents,
        ]);
    }
}
