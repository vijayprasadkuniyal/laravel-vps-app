<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalStudents = Student::count();
        $latestStudents = Student::latest()->take(5)->get();

        return view('dashboard', compact('totalStudents', 'latestStudents'));
    }
}
