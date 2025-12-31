<?php

use Illuminate\Support\Facades\Route;

// Frontend routes
Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/enrollment-login', [App\Http\Controllers\HomeController::class, 'showEnrollmentLoginForm'])->name('enrollment.login.form');
Route::post('/enrollment-login', [App\Http\Controllers\HomeController::class, 'processEnrollmentLogin'])->name('enrollment.login.submit');

// Course enrollment routes
Route::get('/courses/{id}/enroll', [App\Http\Controllers\CourseEnrollmentController::class, 'showEnrollmentForm'])->name('courses.enroll');
Route::post('/courses/{id}/enroll', [App\Http\Controllers\CourseEnrollmentController::class, 'enroll'])->name('courses.enroll.submit');

// Dashboard routes
Route::get('/dashboard/{login_link}/login', [App\Http\Controllers\DashboardController::class, 'showLoginForm'])->name('dashboard.login.form');
Route::post('/dashboard/{login_link}/login', [App\Http\Controllers\DashboardController::class, 'login'])->name('dashboard.login.submit');
Route::get('/dashboard/{login_link}', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard.home');
Route::post('/dashboard/logout', [App\Http\Controllers\DashboardController::class, 'logout'])->name('dashboard.logout');

// Enrollment Dashboard routes
Route::get('/enrollment/{login_link}/login', [App\Http\Controllers\EnrollmentDashboardController::class, 'showLoginForm'])->name('enrollment.dashboard.login.form');
Route::post('/enrollment/{login_link}/login', [App\Http\Controllers\EnrollmentDashboardController::class, 'login'])->name('enrollment.dashboard.login.submit');
Route::get('/enrollment/{login_link}', [App\Http\Controllers\EnrollmentDashboardController::class, 'index'])->name('enrollment.dashboard.home');
Route::post('/enrollment/logout', [App\Http\Controllers\EnrollmentDashboardController::class, 'logout'])->name('enrollment.dashboard.logout');

// User Exam routes
Route::get('/enrollment/{login_link}/exams', [App\Http\Controllers\UserExamController::class, 'index'])->name('enrollment.dashboard.exams.index');
Route::get('/enrollment/{login_link}/exams/{examId}', [App\Http\Controllers\UserExamController::class, 'show'])->name('enrollment.dashboard.exams.show');
Route::get('/enrollment/{login_link}/exams/{examId}/start', [App\Http\Controllers\UserExamController::class, 'start'])->name('enrollment.dashboard.exams.start');
Route::post('/enrollment/{login_link}/exams/{examId}/submit', [App\Http\Controllers\UserExamController::class, 'submit'])->name('enrollment.dashboard.exams.submit');
Route::get('/enrollment/{login_link}/exams/{examId}/results', [App\Http\Controllers\UserExamController::class, 'results'])->name('enrollment.dashboard.exams.results');

// User Class routes
Route::get('/enrollment/{login_link}/classes', [App\Http\Controllers\UserClassController::class, 'index'])->name('enrollment.dashboard.classes.index');
Route::get('/enrollment/{login_link}/classes/{classId}/webrtc', [App\Http\Controllers\UserWebRTCController::class, 'joinWebRTCSession'])->name('enrollment.dashboard.classes.webrtc');

// Contact form route
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

// Admin authentication routes
Route::get('/admin/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [App\Http\Controllers\AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('admin.logout');

// Admin routes (protected by middleware)
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => 'admin'], function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    
    // Course CRUD routes
    Route::resource('courses', App\Http\Controllers\CourseController::class);
    
    // Contact messages route
    Route::get('/messages', [App\Http\Controllers\ContactController::class, 'index'])->name('messages.index');
    
    // Course enrollments route
    Route::get('/enrollments', [App\Http\Controllers\AdminController::class, 'enrollments'])->name('enrollments.index');
    
    // Dashboard management routes
    Route::get('/course/{id}/dashboards', [App\Http\Controllers\AdminDashboardController::class, 'index'])->name('course.dashboards');
    Route::post('/course/{id}/dashboard-user', [App\Http\Controllers\AdminDashboardController::class, 'store'])->name('dashboard-user.create');
    Route::get('/dashboard-users/{id}', [App\Http\Controllers\AdminDashboardController::class, 'show'])->name('dashboard-users.show');
    Route::get('/dashboard-logins', [App\Http\Controllers\AdminDashboardController::class, 'loginLogs'])->name('dashboard.login-logs');
    
    // Exam management routes
    Route::get('/course/{courseId}/exams', [App\Http\Controllers\AdminExamController::class, 'index'])->name('exams.index');
    Route::get('/course/{courseId}/exams/create', [App\Http\Controllers\AdminExamController::class, 'create'])->name('exams.create');
    Route::post('/course/{courseId}/exams', [App\Http\Controllers\AdminExamController::class, 'store'])->name('exams.store');
    Route::get('/course/{courseId}/exams/{examId}/edit', [App\Http\Controllers\AdminExamController::class, 'edit'])->name('exams.edit');
    Route::put('/course/{courseId}/exams/{examId}', [App\Http\Controllers\AdminExamController::class, 'update'])->name('exams.update');
    Route::delete('/course/{courseId}/exams/{examId}', [App\Http\Controllers\AdminExamController::class, 'destroy'])->name('exams.destroy');
    
    // Exam questions management
    Route::get('/course/{courseId}/exams/{examId}/questions', [App\Http\Controllers\AdminExamController::class, 'questions'])->name('exams.questions');
    Route::post('/course/{courseId}/exams/{examId}/questions', [App\Http\Controllers\AdminExamController::class, 'storeQuestion'])->name('exams.questions.store');
    Route::put('/course/{courseId}/exams/{examId}/questions/{questionId}', [App\Http\Controllers\AdminExamController::class, 'updateQuestion'])->name('exams.questions.update');
    Route::delete('/course/{courseId}/exams/{examId}/questions/{questionId}', [App\Http\Controllers\AdminExamController::class, 'destroyQuestion'])->name('exams.questions.destroy');
    
    // Exam submissions and evaluation
    Route::get('/course/{courseId}/exams/{examId}/submissions', [App\Http\Controllers\AdminExamController::class, 'submissions'])->name('exams.submissions');
    Route::get('/course/{courseId}/exams/{examId}/submissions/{submissionId}/evaluate', [App\Http\Controllers\AdminExamController::class, 'evaluateSubmission'])->name('exams.submissions.evaluate');
    Route::post('/course/{courseId}/exams/{examId}/submissions/{submissionId}/evaluate', [App\Http\Controllers\AdminExamController::class, 'saveEvaluation'])->name('exams.submissions.save');
    
    // Class management routes
    Route::get('/course/{courseId}/classes', [App\Http\Controllers\AdminClassController::class, 'index'])->name('courses.classes.index');
    Route::get('/course/{courseId}/classes/create', [App\Http\Controllers\AdminClassController::class, 'create'])->name('courses.classes.create');
    Route::post('/course/{courseId}/classes', [App\Http\Controllers\AdminClassController::class, 'store'])->name('courses.classes.store');
    Route::get('/course/{courseId}/classes/{classId}/edit', [App\Http\Controllers\AdminClassController::class, 'edit'])->name('courses.classes.edit');
    Route::put('/course/{courseId}/classes/{classId}', [App\Http\Controllers\AdminClassController::class, 'update'])->name('courses.classes.update');
    Route::delete('/course/{courseId}/classes/{classId}', [App\Http\Controllers\AdminClassController::class, 'destroy'])->name('courses.classes.destroy');
    Route::delete('/course/{courseId}/classes/{classId}/materials/{materialId}', [App\Http\Controllers\AdminClassController::class, 'destroyMaterial'])->name('courses.classes.materials.destroy');
    
    // WebRTC class session routes
    Route::get('/course/{courseId}/classes/{classId}/webrtc', [App\Http\Controllers\AdminClassController::class, 'startWebRTCSession'])->name('courses.classes.webrtc');
    Route::post('/course/{courseId}/classes/{classId}/session-status', [App\Http\Controllers\AdminClassController::class, 'updateSessionStatus'])->name('courses.classes.session.status');
});
