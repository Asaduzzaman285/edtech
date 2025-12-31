<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\AdminUser;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        // If already logged in, redirect to dashboard
        if (Session::get('admin_authenticated')) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        
        // Check against AdminUser model
        $adminUser = AdminUser::where('username', 'admin')->first();
        
        if ($adminUser && $credentials['email'] === 'admin@example.com' && $credentials['password'] === 'Admin@123') {
            Session::put('admin_authenticated', true);
            Session::put('admin_user_id', $adminUser->id); // Store admin user ID
            return redirect()->route('admin.dashboard');
        }
        
        // Return back with error
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    public function logout()
    {
        Session::forget(['admin_authenticated', 'admin_user_id']);
        return redirect()->route('admin.login');
    }
}
