<?php

namespace App\Http\Controllers;

use App\Models\EnrollmentDashboard;
use App\Models\EnrollmentLoginLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class EnrollmentDashboardController extends Controller
{
    public function showLoginForm($loginLink)
    {
        // Redirect to enrollment ID login form instead
        return redirect()->route('enrollment.login.form');
    }

    public function login(Request $request, $loginLink)
    {
        // Redirect to enrollment ID login form instead
        return redirect()->route('enrollment.login.form');
    }

    public function index($loginLink)
    {
        $dashboard = EnrollmentDashboard::where('login_link', $loginLink)->first();
        
        if (!$dashboard) {
            return redirect()->route('home')->with('error', 'Invalid dashboard link.');
        }
        
        // Check if user is logged in
        if (Session::get('enrollment_dashboard_user_id') != $dashboard->id) {
            return redirect()->route('enrollment.login.form');
        }
        
        // Load the enrollment with related data
        $enrollment = $dashboard->courseEnrollment()->with('course')->first();
        
        // Verify enrollment exists and is active
        if (!$enrollment || !$enrollment->is_active) {
            return redirect()->route('home')->with('error', 'Enrollment not found or inactive.');
        }
        
        // Fetch real data for exams, classes, and submissions
        $courseId = $enrollment->course_id;
        $exams = \App\Models\Exam::where('course_id', $courseId)->where('is_active', true)->get();
        $classes = \App\Models\ClassModel::where('course_id', $courseId)->get();
        $submissions = \App\Models\ExamSubmission::whereHas('exam', function($query) use ($courseId) {
            $query->where('course_id', $courseId);
        })->where('course_enrollment_id', $enrollment->id)->get();
        
        return view('enrollment-dashboards.home', compact('dashboard', 'enrollment', 'exams', 'classes', 'submissions'));
    }

    public function logout(Request $request)
    {
        Session::forget(['enrollment_dashboard_user_id', 'enrollment_dashboard_login_link']);
        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }
}
