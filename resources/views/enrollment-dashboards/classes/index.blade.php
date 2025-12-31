@extends('layouts.user-modern')

@section('title', 'Classes - Enrollment Dashboard')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
                <h1 class="h2">Classes for {{ $enrollment->course->title }}</h1>
            </div>
        </div>
    </div>

    @if($classes->count() > 0)
        @foreach($classes as $class)
        <div class="card mb-4 fade-in">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $class->title }}</h5>
                <span class="badge bg-primary">{{ $class->date_time ? $class->date_time->format('M d, Y H:i') : 'TBA' }}</span>
            </div>
            <div class="card-body">
                @if($class->description)
                <p>{{ $class->description }}</p>
                @endif
                
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @if($class->session && $class->session->status == 'active')
                        <a href="{{ route('enrollment.dashboard.classes.webrtc', [$dashboard->login_link, $class->id]) }}" class="btn btn-primary">
                            <i class="fas fa-laptop me-1"></i> Join WebRTC Class
                        </a>
                    @endif
                    
                    <a href="{{ $class->joining_link }}" target="_blank" class="btn btn-success">
                        <i class="fas fa-video me-1"></i> Join Live Class
                    </a>
                    
                    @if($class->recorded_link)
                    <a href="{{ $class->recorded_link }}" target="_blank" class="btn btn-info">
                        <i class="fas fa-play-circle me-1"></i> Watch Recording
                    </a>
                    @endif
                </div>
                
                @if($class->materials->count() > 0)
                <div class="mt-3">
                    <h6>Lecture Materials:</h6>
                    <div class="row">
                        @foreach($class->materials as $material)
                        <div class="col-md-6 col-lg-4 mb-2">
                            <div class="card">
                                <div class="card-body p-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">{{ $material->file_name }}</small>
                                        <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    @else
        <div class="alert alert-info">
            <h4 class="alert-heading">No Classes Available</h4>
            <p>There are currently no classes scheduled for this course. Please check back later.</p>
        </div>
    @endif
</div>
@endsection