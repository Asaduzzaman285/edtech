<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    public function index()
    {
        $courses = Course::where('is_active', true)->get();
        return view('home', compact('courses'));
    }

    public function showEnrollmentLoginForm()
    {
        return view('enrollment-login');
    }

    public function processEnrollmentLogin(Request $request)
    {
        // Validate the enrollment ID format
        $validator = Validator::make($request->all(), [
            'enrollment_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Find the enrollment by ID
        $enrollment = CourseEnrollment::where('enrollment_id', $request->enrollment_id)->first();

        // Check if enrollment exists
        if (!$enrollment) {
            return redirect()->back()->withErrors([
                'enrollment_id' => 'Invalid Enrollment ID. Please check and try again.',
            ])->withInput();
        }

        // Check if enrollment is active
        if (!$enrollment->is_active) {
            return redirect()->back()->withErrors([
                'enrollment_id' => 'This enrollment is not active.',
            ])->withInput();
        }

        // Check if enrollment has a dashboard
        if (!$enrollment->dashboard) {
            return redirect()->back()->withErrors([
                'enrollment_id' => 'No dashboard found for this enrollment. Please contact support.',
            ])->withInput();
        }

        // Store enrollment ID in session
        Session::put('enrollment_id', $enrollment->enrollment_id);
        
        // Authenticate user directly and redirect to dashboard home
        Session::put('enrollment_dashboard_user_id', $enrollment->dashboard->id);
        Session::put('enrollment_dashboard_login_link', $enrollment->dashboard->login_link);
        
        // Log the login
        \App\Models\EnrollmentLoginLog::create([
            'enrollment_dashboard_id' => $enrollment->dashboard->id,
            'login_time' => now(),
            'ip_address' => $request->ip(),
            'device_info' => $request->header('User-Agent'),
        ]);
        
        // Redirect directly to the enrollment dashboard home
        return redirect()->route('enrollment.dashboard.home', $enrollment->dashboard->login_link);
    }
}
