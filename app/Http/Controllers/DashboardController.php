<?php

namespace App\Http\Controllers;

use App\Models\CourseUserDashboard;
use App\Models\DashboardLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    public function showLoginForm($loginLink)
    {
        $dashboard = CourseUserDashboard::where('login_link', $loginLink)->first();
        
        if (!$dashboard) {
            return redirect()->route('home')->with('error', 'Invalid dashboard link.');
        }
        
        // If already logged in, redirect to dashboard
        if (Session::get('dashboard_user_id') == $dashboard->id) {
            return redirect()->route('dashboard.home', $loginLink);
        }
        
        return view('dashboards.login', compact('dashboard', 'loginLink'));
    }

    public function login(Request $request, $loginLink)
    {
        $dashboard = CourseUserDashboard::where('login_link', $loginLink)->first();
        
        if (!$dashboard) {
            return redirect()->route('home')->with('error', 'Invalid dashboard link.');
        }

        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Check credentials
        if ($request->username === $dashboard->username && Hash::check($request->password, $dashboard->password)) {
            // Store user in session
            Session::put('dashboard_user_id', $dashboard->id);
            Session::put('dashboard_login_link', $loginLink);
            
            // Log the login
            DashboardLogin::create([
                'course_user_dashboard_id' => $dashboard->id,
                'login_time' => now(),
                'ip_address' => $request->ip(),
                'device_info' => $request->header('User-Agent'),
            ]);
            
            return redirect()->route('dashboard.home', $loginLink);
        }
        
        return redirect()->back()->withErrors([
            'username' => 'Invalid credentials.',
        ])->withInput();
    }

    public function index($loginLink)
    {
        $dashboard = CourseUserDashboard::where('login_link', $loginLink)->first();
        
        if (!$dashboard) {
            return redirect()->route('home')->with('error', 'Invalid dashboard link.');
        }
        
        // Check if user is logged in
        if (Session::get('dashboard_user_id') != $dashboard->id) {
            return redirect()->route('dashboard.login.form', $loginLink);
        }
        
        return view('dashboards.home', compact('dashboard'));
    }

    public function logout(Request $request)
    {
        Session::forget(['dashboard_user_id', 'dashboard_login_link']);
        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }
}
