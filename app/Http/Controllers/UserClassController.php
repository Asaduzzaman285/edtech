<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\EnrollmentDashboard;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UserClassController extends Controller
{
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
        
        // Get classes for this course
        $classes = ClassModel::where('course_id', $enrollment->course_id)
            ->with('materials')
            ->orderBy('date_time', 'asc')
            ->get();
        
        return view('enrollment-dashboards.classes.index', compact('dashboard', 'enrollment', 'classes'));
    }
}