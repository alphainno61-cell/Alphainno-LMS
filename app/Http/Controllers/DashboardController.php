<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalCourses = 500; // Placeholder
        $totalStudents = 10000; // Placeholder
        $totalRevenue = 250000; // Placeholder

        return view('dashboard.index', compact('totalUsers', 'totalCourses', 'totalStudents', 'totalRevenue'));
    }
}
