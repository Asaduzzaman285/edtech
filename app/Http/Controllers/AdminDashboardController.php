<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseUserDashboard;
use App\Models\DashboardLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function index($courseId)
    {
        $course = Course::findOrFail($courseId);
        $dashboards = CourseUserDashboard::where('course_id', $courseId)->get();
        
        return view('admin.dashboards.index', compact('course', 'dashboards'));
    }

    public function store(Request $request, $courseId)
    {
        // Disabled manual dashboard creation - dashboards are now automatically created on enrollment
        return redirect()->back()->with('error', 'Manual dashboard creation is disabled. Dashboards are automatically created when users enroll in courses.');
    }

    public function show($dashboardUserId)
    {
        $dashboard = CourseUserDashboard::with(['course', 'loginLogs'])->findOrFail($dashboardUserId);
        
        return view('admin.dashboards.show', compact('dashboard'));
    }

    public function loginLogs()
    {
        $logins = DashboardLogin::with('courseUserDashboard.course')
            ->orderBy('login_time', 'desc')
            ->get();
        
        return view('admin.dashboards.login-logs', compact('logins'));
    }
}
