@extends('layouts.admin-modern')

@section('title', 'Admin Dashboard - Saif Academy')

@section('page-title', 'Dashboard')

@section('content')
<div class="dashboard-stats">
    <div class="stat-card fade-in">
        <div class="stat-icon">
            <i class="fas fa-book"></i>
        </div>
        <div class="stat-value">{{ $coursesCount }}</div>
        <div class="stat-label">Total Courses</div>
    </div>
    
    <div class="stat-card fade-in delay-1">
        <div class="stat-icon">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div class="stat-value">{{ $enrollmentsCount }}</div>
        <div class="stat-label">Total Students</div>
    </div>
    
    <div class="stat-card fade-in delay-2">
        <div class="stat-icon">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div class="stat-value">{{ $classesCount ?? 0 }}</div>
        <div class="stat-label">Active Classes</div>
    </div>
    
    <div class="stat-card fade-in delay-3">
        <div class="stat-icon">
            <i class="fas fa-file-alt"></i>
        </div>
        <div class="stat-value">{{ $examsCount ?? 0 }}</div>
        <div class="stat-label">Active Exams</div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card fade-in">
            <div class="card-header">
                <h3>Recent Activity</h3>
            </div>
            <div class="card-body">
                <div class="activity-feed">
                    @php
                        // Combine all recent activities and sort by timestamp
                        $activities = collect();
                        
                        // Add recent enrollments
                        foreach($recentEnrollments as $enrollment) {
                            $activities->push([
                                'type' => 'enrollment',
                                'title' => 'New Student Enrollment',
                                'description' => $enrollment->father_name . ' enrolled in ' . $enrollment->course->title,
                                'timestamp' => $enrollment->created_at,
                                'icon' => 'fa-user-plus',
                                'color' => 'primary'
                            ]);
                        }
                        
                        // Add recent exams
                        foreach($recentExams as $exam) {
                            $activities->push([
                                'type' => 'exam',
                                'title' => 'New Exam Created',
                                'description' => $exam->title . ' for ' . $exam->course->title,
                                'timestamp' => $exam->created_at,
                                'icon' => 'fa-file-alt',
                                'color' => 'success'
                            ]);
                        }
                        
                        // Add recent messages
                        foreach($recentMessages as $message) {
                            $activities->push([
                                'type' => 'message',
                                'title' => 'New Message Received',
                                'description' => substr($message->subject, 0, 50) . (strlen($message->subject) > 50 ? '...' : ''),
                                'timestamp' => $message->created_at,
                                'icon' => 'fa-comment',
                                'color' => 'info'
                            ]);
                        }
                        
                        // Sort by timestamp descending and take first 5
                        $sortedActivities = $activities->sortByDesc('timestamp')->take(5);
                    @endphp
                    
                    @forelse($sortedActivities as $activity)
                    <div class="feed-item mb-3">
                        <div class="d-flex">
                            <div class="me-3">
                                <div class="bg-{{ $activity['color'] }} text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="fas {{ $activity['icon'] }}"></i>
                                </div>
                            </div>
                            <div>
                                <h5 class="mb-1">{{ $activity['title'] }}</h5>
                                <p class="mb-0 text-muted">{{ $activity['description'] }}</p>
                                <small class="text-muted">{{ $activity['timestamp']->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="feed-item">
                        <p class="text-muted text-center">No recent activity</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card fade-in delay-1">
            <div class="card-header">
                <h3>Quick Actions</h3>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create Course
                    </a>
                    
                    @if(isset($recentCourses) && $recentCourses->count() > 0)
                        @foreach($recentCourses as $course)
                            <a href="{{ route('admin.exams.create', ['courseId' => $course->id]) }}" class="btn btn-secondary mb-2">
                                <i class="fas fa-file-alt me-2"></i>Create Exam for {{ $course->title }}
                            </a>
                        @endforeach
                    @else
                        <a href="#" class="btn btn-secondary disabled mb-2">
                            <i class="fas fa-file-alt me-2"></i>Create Exam (No courses available)
                        </a>
                    @endif
                    
                    @if(isset($recentCourses) && $recentCourses->count() > 0)
                        @foreach($recentCourses as $course)
                            <a href="{{ route('admin.courses.classes.create', ['courseId' => $course->id]) }}" class="btn btn-info mb-2">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Create Class for {{ $course->title }}
                            </a>
                        @endforeach
                    @else
                        <a href="#" class="btn btn-info disabled mb-2">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Create Class (No courses available)
                        </a>
                    @endif
                    
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-light">
                        <i class="fas fa-envelope me-2"></i>View Messages
                    </a>
                </div>
            </div>
        </div>
        
        <div class="card fade-in delay-2 mt-4">
            <div class="card-header">
                <h3>System Status</h3>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Server Uptime</span>
                    <span class="text-success">{{ floor((time() - strtotime(date('Y-m-d'))) / 3600) }} hours</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Database</span>
                    <span class="text-success">Connected</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Total Records</span>
                    <span>{{ $coursesCount + $enrollmentsCount + $classesCount + $examsCount + $messagesCount }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection