@extends('layouts.user-modern')

@section('title', 'Student Dashboard - Saif Academy')

@section('content')
<div class="dashboard-welcome fade-in">
    <h1>Welcome, {{ $dashboard->name ?? 'Student' }}!</h1>
    <p class="lead">Access your courses, exams, and learning materials</p>
</div>

<div class="dashboard-stats">
    <div class="stat-card fade-in">
        <div class="stat-icon">
            <i class="fas fa-book"></i>
        </div>
        <div class="stat-value">{{ $enrollment->course->title ?? 'N/A' }}</div>
        <div class="stat-label">Current Course</div>
    </div>
    
    <div class="stat-card fade-in delay-1">
        <div class="stat-icon">
            <i class="fas fa-file-alt"></i>
        </div>
        <div class="stat-value">{{ $exams->count() }}</div>
        <div class="stat-label">Available Exams</div>
    </div>
    
    <div class="stat-card fade-in delay-2">
        <div class="stat-icon">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div class="stat-value">{{ $classes->count() }}</div>
        <div class="stat-label">Active Classes</div>
    </div>
    
    <div class="stat-card fade-in delay-3">
        <div class="stat-icon">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="stat-value">{{ $submissions->count() }}</div>
        <div class="stat-label">Exams Taken</div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card fade-in">
            <div class="card-header">
                <h3>Your Learning Path</h3>
            </div>
            <div class="card-body">
                <div class="progress mb-4">
                    @php
                        // Calculate progress percentage
                        $totalItems = $exams->count() + $classes->count();
                        $completedItems = $submissions->count(); // Assuming each submission is one completed item
                        $progressPercentage = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;
                    @endphp
                    <div class="progress-bar" role="progressbar" style="width: {{ $progressPercentage }}%;" aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0" aria-valuemax="100">{{ $progressPercentage }}% Complete</div>
                </div>
                
                <h5>Upcoming Activities</h5>
                <ul class="list-group list-group-flush">
                    @php
                        // Combine upcoming exams and classes
                        $upcomingActivities = collect();
                        
                        // Add upcoming exams
                        foreach($exams as $exam) {
                            if(!$exam->start_time || $exam->start_time > now()) {
                                $upcomingActivities->push([
                                    'type' => 'exam',
                                    'title' => $exam->title,
                                    'time' => $exam->start_time ? $exam->start_time->format('M d, H:i') : 'Not scheduled',
                                    'icon' => 'fa-file-alt'
                                ]);
                            }
                        }
                        
                        // Add upcoming classes
                        foreach($classes as $class) {
                            if($class->date_time && $class->date_time > now()) {
                                $upcomingActivities->push([
                                    'type' => 'class',
                                    'title' => $class->title,
                                    'time' => $class->date_time->format('M d, H:i'),
                                    'icon' => 'fa-chalkboard-teacher'
                                ]);
                            }
                        }
                        
                        // Sort by time and take first 3
                        $sortedActivities = $upcomingActivities->sortBy('time')->take(3);
                    @endphp
                    
                    @forelse($sortedActivities as $activity)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <span><i class="fas {{ $activity['icon'] }} me-2"></i>{{ $activity['title'] }}</span>
                            <span class="text-muted">{{ $activity['time'] }}</span>
                        </div>
                    </li>
                    @empty
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <span>No upcoming activities</span>
                            <span class="text-muted">—</span>
                        </div>
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card fade-in delay-1">
            <div class="card-header">
                <h3>Quick Access</h3>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('enrollment.dashboard.exams.index', $dashboard->login_link) }}" class="btn btn-primary">
                        <i class="fas fa-file-alt me-2"></i>Take Exam
                    </a>
                    <a href="{{ route('enrollment.dashboard.classes.index', $dashboard->login_link) }}" class="btn btn-secondary">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Join Class
                    </a>
                    @php
                        // Count total materials across all classes
                        $totalMaterials = 0;
                        foreach($classes as $class) {
                            $totalMaterials += $class->materials->count();
                        }
                    @endphp
                    @if($totalMaterials > 0)
                    <a href="{{ route('enrollment.dashboard.classes.index', $dashboard->login_link) }}" class="btn btn-info">
                        <i class="fas fa-download me-2"></i>Download Materials ({{ $totalMaterials }} files)
                    </a>
                    @else
                    <a href="#" class="btn btn-info disabled">
                        <i class="fas fa-download me-2"></i>No Materials Available
                    </a>
                    @endif
                    @if($submissions->count() > 0)
                    <a href="{{ route('enrollment.dashboard.exams.index', $dashboard->login_link) }}" class="btn btn-light">
                        <i class="fas fa-chart-bar me-2"></i>View Progress ({{ $submissions->count() }} exams)
                    </a>
                    @else
                    <a href="{{ route('enrollment.dashboard.exams.index', $dashboard->login_link) }}" class="btn btn-light">
                        <i class="fas fa-chart-bar me-2"></i>View Exams
                    </a>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="card fade-in delay-2 mt-4">
            <div class="card-header">
                <h3>Announcements</h3>
            </div>
            <div class="card-body">
                <div class="text-center text-muted">
                    <i class="fas fa-bullhorn fa-2x mb-2"></i>
                    <p>No new announcements at this time.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection