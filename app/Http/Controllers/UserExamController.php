<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\ExamSubmission;
use App\Models\ExamAnswer;
use App\Models\EnrollmentDashboard;
use App\Models\McqOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

class UserExamController extends Controller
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
        
        // Get exams for this course
        $exams = Exam::where('course_id', $enrollment->course_id)
            ->where('is_active', true)
            ->get();
            
        return view('enrollment-dashboards.exams.index', compact('dashboard', 'enrollment', 'exams'));
    }

    public function show($loginLink, $examId)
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
        
        $exam = Exam::findOrFail($examId);
        
        // Check if exam is for this course
        if ($exam->course_id != $enrollment->course_id) {
            return redirect()->route('enrollment.dashboard.exams.index', $loginLink)
                ->with('error', 'Invalid exam access.');
        }
        
        // Check if user has already submitted this exam
        $existingSubmission = ExamSubmission::where('exam_id', $examId)
            ->where('course_enrollment_id', $enrollment->id)
            ->first();
            
        if ($existingSubmission) {
            return redirect()->route('enrollment.dashboard.exams.results', [$loginLink, $examId])
                ->with('info', 'You have already submitted this exam. View your results below.');
        }
        
        return view('enrollment-dashboards.exams.show', compact('dashboard', 'enrollment', 'exam'));
    }

    public function start($loginLink, $examId)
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
        
        $exam = Exam::findOrFail($examId);
        
        // Check if exam is for this course
        if ($exam->course_id != $enrollment->course_id) {
            return redirect()->route('enrollment.dashboard.exams.index', $loginLink)
                ->with('error', 'Invalid exam access.');
        }
        
        // Check if user has already submitted this exam
        $existingSubmission = ExamSubmission::where('exam_id', $examId)
            ->where('course_enrollment_id', $enrollment->id)
            ->first();
            
        if ($existingSubmission) {
            return redirect()->route('enrollment.dashboard.exams.results', [$loginLink, $examId])
                ->with('info', 'You have already submitted this exam. View your results below.');
        }
        
        // Get questions for this exam
        $questions = ExamQuestion::where('exam_id', $examId)
            ->orderBy('question_order')
            ->get();
            
        return view('enrollment-dashboards.exams.take', compact('dashboard', 'enrollment', 'exam', 'questions'));
    }

    public function submit(Request $request, $loginLink, $examId)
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
        
        $exam = Exam::findOrFail($examId);
        
        // Check if exam is for this course
        if ($exam->course_id != $enrollment->course_id) {
            return redirect()->route('enrollment.dashboard.exams.index', $loginLink)
                ->with('error', 'Invalid exam access.');
        }
        
        // Check if user has already submitted this exam
        $existingSubmission = ExamSubmission::where('exam_id', $examId)
            ->where('course_enrollment_id', $enrollment->id)
            ->first();
            
        if ($existingSubmission) {
            return redirect()->route('enrollment.dashboard.exams.results', [$loginLink, $examId])
                ->with('info', 'You have already submitted this exam. View your results below.');
        }
        
        // Create exam submission
        $submission = new ExamSubmission();
        $submission->exam_id = $examId;
        $submission->course_enrollment_id = $enrollment->id;
        $submission->status = 'submitted';
        $submission->submitted_at = now();
        $submission->save();
        
        // Process each question answer
        foreach ($request->answers as $questionId => $answerData) {
            $answer = new ExamAnswer();
            $answer->exam_submission_id = $submission->id;
            $answer->exam_question_id = $questionId;
            
            // Handle typed answer
            if (isset($answerData['typed'])) {
                $answer->typed_answer = $answerData['typed'];
            }
            
            // Handle uploaded image answer
            if (isset($answerData['image']) && $request->hasFile("answers.{$questionId}.image")) {
                $imageName = time() . '_' . $request->file("answers.{$questionId}.image")->getClientOriginalName();
                $request->file("answers.{$questionId}.image")->storeAs('uploads/answers', $imageName, 'public');
                $answer->uploaded_answer_image = 'uploads/answers/' . $imageName;
            }
            
            // Handle MCQ answer
            if (isset($answerData['mcq'])) {
                $answer->selected_mcq_option_id = $answerData['mcq'];
                
                // Auto-evaluate MCQ answer
                $question = ExamQuestion::find($questionId);
                if ($question && $question->answer_type === 'mcq') {
                    $selectedOption = McqOption::find($answerData['mcq']);
                    if ($selectedOption && $selectedOption->is_correct) {
                        $answer->marks_awarded = $question->marks;
                    } else {
                        $answer->marks_awarded = 0;
                    }
                }
            }
            
            $answer->save();
        }
        
        return redirect()->route('enrollment.dashboard.exams.results', [$loginLink, $examId])
            ->with('success', 'Exam submitted successfully.');
    }

    public function results($loginLink, $examId)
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
        
        $exam = Exam::findOrFail($examId);
        
        // Check if exam is for this course
        if ($exam->course_id != $enrollment->course_id) {
            return redirect()->route('enrollment.dashboard.exams.index', $loginLink)
                ->with('error', 'Invalid exam access.');
        }
        
        // Get submission for this exam
        $submission = ExamSubmission::where('exam_id', $examId)
            ->where('course_enrollment_id', $enrollment->id)
            ->first();
            
        if (!$submission) {
            return redirect()->route('enrollment.dashboard.exams.index', $loginLink)
                ->with('error', 'Exam not found or not submitted yet.');
        }
        
        // Load answers with questions
        $answers = ExamAnswer::where('exam_submission_id', $submission->id)
            ->with('question')
            ->get();
            
        return view('enrollment-dashboards.exams.results', compact('dashboard', 'enrollment', 'exam', 'submission', 'answers'));
    }
}