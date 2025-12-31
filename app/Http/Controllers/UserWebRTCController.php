<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\ClassSession;
use App\Models\EnrollmentDashboard;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UserWebRTCController extends Controller
{
    public function joinWebRTCSession($loginLink, $classId)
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
        
        // Get the class
        $class = ClassModel::with('session')->findOrFail($classId);
        
        // Verify class belongs to this course
        if ($class->course_id != $enrollment->course_id) {
            return redirect()->route('home')->with('error', 'Invalid class access.');
        }
        
        // Check if session exists and is active
        $session = $class->session;
        if (!$session || $session->status !== 'active') {
            return redirect()->route('enrollment.dashboard.classes.index', $loginLink)
                ->with('error', 'This class session is not currently active.');
        }
        
        return view('enrollment-dashboards.classes.webrtc', compact('dashboard', 'enrollment', 'class', 'session'));
    }
}