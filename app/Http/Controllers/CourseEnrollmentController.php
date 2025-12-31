<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\EnrollmentDashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CourseEnrollmentController extends Controller
{
    public function showEnrollmentForm($courseId)
    {
        $course = Course::findOrFail($courseId);
        return view('courses.enroll', compact('course'));
    }

    public function enroll(Request $request, $courseId)
    {
        $course = Course::findOrFail($courseId);

        // All fields are nullable as per requirements
        $validator = Validator::make($request->all(), [
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'parent_phone' => 'nullable|string|max:20',
            'personal_phone' => 'nullable|string|max:20',
            'school_name' => 'nullable|string|max:255',
            'roll_number' => 'nullable|string|max:50',
            'payment_method' => 'nullable|in:Nagad,Bkash,Rocket',
            'payment_number' => 'nullable|string|max:20',
            'transaction_id' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $enrollment = new CourseEnrollment();
        $enrollment->course_id = $courseId;
        $enrollment->father_name = $request->father_name;
        $enrollment->mother_name = $request->mother_name;
        $enrollment->parent_phone = $request->parent_phone;
        $enrollment->personal_phone = $request->personal_phone;
        $enrollment->school_name = $request->school_name;
        $enrollment->roll_number = $request->roll_number;
        $enrollment->payment_method = $request->payment_method;
        $enrollment->payment_number = $request->payment_number;
        $enrollment->transaction_id = $request->transaction_id;
        $enrollment->is_active = true; // Activate enrollment by default
        $enrollment->save();

        // Automatically create dashboard for this enrollment
        $dashboard = new EnrollmentDashboard();
        $dashboard->course_enrollment_id = $enrollment->id;
        $dashboard->username = 'enr_' . strtolower(Str::random(8)); // More unique username
        $dashboard->password = Str::random(12); // Temporary password
        $dashboard->save();

        return redirect()->back()->with('success', 'Enrollment submitted successfully!');
    }
}
