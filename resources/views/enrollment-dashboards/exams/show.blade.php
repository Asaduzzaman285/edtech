@extends('layouts.user-modern')

@section('title', 'Exam Details - Enrollment Dashboard')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
                <h1 class="h2">{{ $exam->title }}</h1>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card fade-in">
                <div class="card-header">
                    <h5 class="card-title mb-0">Exam Details</h5>
                </div>
                <div class="card-body">
                    @if($exam->description)
                        <p>{{ $exam->description }}</p>
                    @endif
                    
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Total Marks:</strong></td>
                            <td>{{ $exam->total_marks }}</td>
                        </tr>
                        <tr>
                            <td><strong>Duration:</strong></td>
                            <td>{{ $exam->duration_minutes }} minutes</td>
                        </tr>
                        <tr>
                            <td><strong>Number of Questions:</strong></td>
                            <td>{{ $exam->number_of_questions }}</td>
                        </tr>
                        @if($exam->start_time)
                        <tr>
                            <td><strong>Start Time:</strong></td>
                            <td>{{ $exam->start_time->format('M d, Y H:i') }}</td>
                        </tr>
                        @endif
                        @if($exam->end_time)
                        <tr>
                            <td><strong>End Time:</strong></td>
                            <td>{{ $exam->end_time->format('M d, Y H:i') }}</td>
                        </tr>
                        @endif
                    </table>
                    
                    <div class="mt-4">
                        <a href="{{ route('enrollment.dashboard.exams.start', [$dashboard->login_link, $exam->id]) }}" class="btn btn-success btn-lg">
                            <i class="fas fa-play-circle me-2"></i>Start Exam
                        </a>
                        <a href="{{ route('enrollment.dashboard.exams.index', $dashboard->login_link) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back to Exams
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection