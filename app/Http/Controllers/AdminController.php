<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\ContactMessage;
use App\Models\CourseEnrollment;
use App\Models\ClassModel;
use App\Models\Exam;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Fetch real data for dashboard statistics
        $courses = Course::all();
        $coursesCount = $courses->count();
        $messagesCount = ContactMessage::count();
        $enrollmentsCount = CourseEnrollment::count();
        $classesCount = ClassModel::count();
        $examsCount = Exam::where('is_active', true)->count();
        
        // Fetch recent activity data
        $recentEnrollments = CourseEnrollment::with('course')->latest()->limit(5)->get();
        $recentExams = Exam::with('course')->latest()->limit(5)->get();
        $recentMessages = ContactMessage::latest()->limit(5)->get();
        
        // Fetch recently created courses for quick actions
        $recentCourses = Course::latest()->limit(3)->get();
        
        return view('admin.dashboard-modern', compact(
            'courses', 
            'coursesCount', 
            'messagesCount', 
            'enrollmentsCount', 
            'classesCount', 
            'examsCount',
            'recentEnrollments',
            'recentExams',
            'recentMessages',
            'recentCourses'
        ));    
    }

    public function enrollments()
    {
        $enrollments = CourseEnrollment::with(['course', 'dashboard'])->get();
        return view('admin.enrollments.index', compact('enrollments'));
    }
}
