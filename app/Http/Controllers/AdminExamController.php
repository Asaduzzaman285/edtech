<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\McqOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdminExamController extends Controller
{
    public function index($courseId)
    {
        $course = Course::findOrFail($courseId);
        $exams = Exam::where('course_id', $courseId)->get();
        return view('admin.exams.index', compact('course', 'exams'));
    }

    public function create($courseId)
    {
        $course = Course::findOrFail($courseId);
        return view('admin.exams.create', compact('course'));
    }

    public function store(Request $request, $courseId)
    {
        $course = Course::findOrFail($courseId);
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_marks' => 'required|integer|min:1',
            'duration_minutes' => 'required|integer|min:1',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'number_of_questions' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $exam = new Exam();
        $exam->course_id = $courseId;
        $exam->title = $request->title;
        $exam->description = $request->description;
        $exam->total_marks = $request->total_marks;
        $exam->duration_minutes = $request->duration_minutes;
        $exam->start_time = $request->start_time;
        $exam->end_time = $request->end_time;
        $exam->number_of_questions = $request->number_of_questions;
        $exam->is_active = true; // Exams are active by default
        $exam->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true, 
                'message' => 'Exam created successfully.',
                'redirect' => route('admin.exams.index', $courseId)
            ]);
        }

        return redirect()->route('admin.exams.index', $courseId)->with('success', 'Exam created successfully.');
    }

    public function edit($courseId, $examId)
    {
        $course = Course::findOrFail($courseId);
        $exam = Exam::findOrFail($examId);
        return view('admin.exams.edit', compact('course', 'exam'));
    }

    public function update(Request $request, $courseId, $examId)
    {
        $course = Course::findOrFail($courseId);
        $exam = Exam::findOrFail($examId);
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_marks' => 'required|integer|min:1',
            'duration_minutes' => 'required|integer|min:1',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'number_of_questions' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $exam->title = $request->title;
        $exam->description = $request->description;
        $exam->total_marks = $request->total_marks;
        $exam->duration_minutes = $request->duration_minutes;
        $exam->start_time = $request->start_time;
        $exam->end_time = $request->end_time;
        $exam->number_of_questions = $request->number_of_questions;
        $exam->is_active = true; // Keep exams active
        $exam->save();

        return redirect()->route('admin.exams.index', $courseId)->with('success', 'Exam updated successfully.');
    }

    // Questions management
    public function questions($courseId, $examId)
    {
        $course = Course::findOrFail($courseId);
        $exam = Exam::findOrFail($examId);
        $questions = ExamQuestion::where('exam_id', $examId)->orderBy('question_order')->get();
        return view('admin.exams.questions', compact('course', 'exam', 'questions'));
    }

    public function storeQuestion(Request $request, $courseId, $examId)
    {
        $course = Course::findOrFail($courseId);
        $exam = Exam::findOrFail($examId);
        
        $validator = Validator::make($request->all(), [
            'question_title' => 'nullable|string|max:255',
            'question_text' => 'nullable|string',
            'question_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'marks' => 'required|integer|min:1',
            'answer_type' => 'required|in:typed,image,mixed,mcq',
            'question_order' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $question = new ExamQuestion();
        $question->exam_id = $examId;
        $question->question_title = $request->question_title;
        $question->question_text = $request->question_text;
        $question->marks = $request->marks;
        $question->answer_type = $request->answer_type;
        $question->question_order = $request->question_order;

        if ($request->hasFile('question_image')) {
            $imageName = time() . '_' . $request->file('question_image')->getClientOriginalName();
            $request->file('question_image')->storeAs('uploads/exams/questions', $imageName, 'public');
            $question->question_image = 'uploads/exams/questions/' . $imageName;
        }

        $question->save();

        // Handle MCQ options if this is an MCQ question
        if ($request->answer_type === 'mcq') {
            $validator->sometimes('mcq_options', 'required|array|min:2', function ($input) {
                return $input->answer_type === 'mcq';
            });
            
            $validator->sometimes('mcq_options.*.text', 'required|string', function ($input) {
                return $input->answer_type === 'mcq';
            });
            
            $validator->sometimes('correct_option', 'required|integer|min:0', function ($input) {
                return $input->answer_type === 'mcq';
            });
            
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            
            // Save MCQ options
            if ($request->has('mcq_options')) {
                foreach ($request->mcq_options as $index => $optionData) {
                    $option = new McqOption();
                    $option->exam_question_id = $question->id;
                    $option->option_text = $optionData['text'];
                    $option->is_correct = ($request->correct_option == $index) ? true : false;
                    $option->option_order = $index;
                    $option->save();
                }
            }
        }

        return redirect()->back()->with('success', 'Question added successfully.');
    }

    public function updateQuestion(Request $request, $courseId, $examId, $questionId)
    {
        $course = Course::findOrFail($courseId);
        $exam = Exam::findOrFail($examId);
        $question = ExamQuestion::findOrFail($questionId);
        
        $validator = Validator::make($request->all(), [
            'question_title' => 'nullable|string|max:255',
            'question_text' => 'nullable|string',
            'question_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'marks' => 'required|integer|min:1',
            'answer_type' => 'required|in:typed,image,mixed,mcq',
            'question_order' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $question->question_title = $request->question_title;
        $question->question_text = $request->question_text;
        $question->marks = $request->marks;
        $question->answer_type = $request->answer_type;
        $question->question_order = $request->question_order;

        if ($request->hasFile('question_image')) {
            // Delete old image if exists
            if ($question->question_image && Storage::disk('public')->exists($question->question_image)) {
                Storage::disk('public')->delete($question->question_image);
            }
            
            $imageName = time() . '_' . $request->file('question_image')->getClientOriginalName();
            $request->file('question_image')->storeAs('uploads/exams/questions', $imageName, 'public');
            $question->question_image = 'uploads/exams/questions/' . $imageName;
        }

        $question->save();

        // Handle MCQ options if this is an MCQ question
        if ($request->answer_type === 'mcq') {
            $validator->sometimes('mcq_options', 'required|array|min:2', function ($input) {
                return $input->answer_type === 'mcq';
            });
            
            $validator->sometimes('mcq_options.*.text', 'required|string', function ($input) {
                return $input->answer_type === 'mcq';
            });
            
            $validator->sometimes('correct_option', 'required|integer|min:0', function ($input) {
                return $input->answer_type === 'mcq';
            });
            
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            
            // Delete existing MCQ options
            $question->mcqOptions()->delete();
            
            // Save new MCQ options
            if ($request->has('mcq_options')) {
                foreach ($request->mcq_options as $index => $optionData) {
                    $option = new McqOption();
                    $option->exam_question_id = $question->id;
                    $option->option_text = $optionData['text'];
                    $option->is_correct = ($request->correct_option == $index) ? true : false;
                    $option->option_order = $index;
                    $option->save();
                }
            }
        }

        return redirect()->back()->with('success', 'Question updated successfully.');
    }

    public function destroy($courseId, $examId)
    {
        try {
            $course = Course::findOrFail($courseId);
            $exam = Exam::findOrFail($examId);
            
            // Delete all questions and their images
            foreach ($exam->questions as $question) {
                if ($question->question_image && Storage::disk('public')->exists($question->question_image)) {
                    Storage::disk('public')->delete($question->question_image);
                }
                
                // Delete MCQ options if this is an MCQ question
                if ($question->answer_type === 'mcq') {
                    $question->mcqOptions()->delete();
                }
            }
            
            // Delete all submissions and their answers
            foreach ($exam->submissions as $submission) {
                foreach ($submission->answers as $answer) {
                    if ($answer->uploaded_answer_image && Storage::disk('public')->exists($answer->uploaded_answer_image)) {
                        Storage::disk('public')->delete($answer->uploaded_answer_image);
                    }
                    if ($answer->annotated_image && Storage::disk('public')->exists($answer->annotated_image)) {
                        Storage::disk('public')->delete($answer->annotated_image);
                    }
                    $answer->delete();
                }
                $submission->delete();
            }
            
            // Delete questions
            $exam->questions()->delete();
            
            // Delete the exam
            $exam->delete();

            // Check if the request is AJAX
            if (request()->ajax()) {
                return response()->json(['success' => true, 'message' => 'Exam deleted successfully.']);
            }

            return redirect()->route('admin.courses.exams.index', $courseId)
                ->with('success', 'Exam deleted successfully.');
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Error deleting exam: ' . $e->getMessage());
            
            // Check if the request is AJAX
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'An error occurred while deleting the exam.'], 500);
            }
            
            return redirect()->route('admin.courses.exams.index', $courseId)
                ->with('error', 'An error occurred while deleting the exam.');
        }
    }

    public function destroyQuestion($courseId, $examId, $questionId)
    {
        $course = Course::findOrFail($courseId);
        $exam = Exam::findOrFail($examId);
        $question = ExamQuestion::findOrFail($questionId);
        
        // Delete image if exists
        if ($question->question_image && Storage::disk('public')->exists($question->question_image)) {
            Storage::disk('public')->delete($question->question_image);
        }
        
        // Delete MCQ options if this is an MCQ question
        if ($question->answer_type === 'mcq') {
            $question->mcqOptions()->delete();
        }
        
        $question->delete();
        
        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Question deleted successfully.'
            ]);
        }
        
        return redirect()->back()->with('success', 'Question deleted successfully.');
    }

    // Exam submissions for evaluation
    public function submissions($courseId, $examId)
    {
        $course = Course::findOrFail($courseId);
        $exam = Exam::findOrFail($examId);
        $submissions = \App\Models\ExamSubmission::where('exam_id', $examId)
            ->with(['enrollment.course'])
            ->get();
        return view('admin.exams.submissions', compact('course', 'exam', 'submissions'));
    }

    public function evaluateSubmission($courseId, $examId, $submissionId)
    {
        $course = Course::findOrFail($courseId);
        $exam = Exam::findOrFail($examId);
        $submission = \App\Models\ExamSubmission::with('enrollment')->findOrFail($submissionId);
        
        // Load answers with questions
        $answers = \App\Models\ExamAnswer::where('exam_submission_id', $submissionId)
            ->with('question')
            ->get();
            
        return view('admin.exams.evaluate', compact('course', 'exam', 'submission', 'answers'));
    }

    public function saveEvaluation(Request $request, $courseId, $examId, $submissionId)
    {
        $course = Course::findOrFail($courseId);
        $exam = Exam::findOrFail($examId);
        $submission = \App\Models\ExamSubmission::with('enrollment')->findOrFail($submissionId);
        
        $totalScore = 0;
        
        // Process each answer
        foreach ($request->answers as $answerId => $data) {
            $answer = \App\Models\ExamAnswer::findOrFail($answerId);
            $answer->marks_awarded = $data['marks_awarded'] ?? 0;
            $answer->remarks = $data['remarks'] ?? '';
            
            // Handle annotated image upload
            if (isset($data['annotated_image']) && $request->hasFile("answers.{$answerId}.annotated_image")) {
                $imageName = time() . '_' . $request->file("answers.{$answerId}.annotated_image")->getClientOriginalName();
                $request->file("answers.{$answerId}.annotated_image")->storeAs('uploads/evaluations', $imageName, 'public');
                $answer->annotated_image = 'uploads/evaluations/' . $imageName;
            } elseif (isset($data['annotated_image_data'])) {
                // Handle annotated image from canvas
                $imageData = $data['annotated_image_data'];
                if (preg_match('/^data:image\/([a-zA-Z]+);base64,(.*)$/', $imageData, $matches)) {
                    $extension = $matches[1];
                    $imageData = base64_decode($matches[2]);
                    $imageName = time() . '_annotated.' . $extension;
                    Storage::disk('public')->put('uploads/evaluations/' . $imageName, $imageData);
                    $answer->annotated_image = 'uploads/evaluations/' . $imageName;
                }
            }
            
            $answer->save();
            $totalScore += $answer->marks_awarded;
        }
        
        // Update submission
        $submission->total_score = $totalScore;
        $submission->status = 'evaluated';
        $submission->evaluated_at = now();
        $submission->save();

        return redirect()->route('admin.exams.submissions', [$courseId, $examId])
            ->with('success', 'Exam evaluated successfully.');
    }
}