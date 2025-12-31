@extends('layouts.user-modern')

@section('title', 'Exams - Enrollment Dashboard')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
                <h1 class="h2">Exams for {{ $enrollment->course->title }}</h1>
                <a href="{{ route('enrollment.dashboard.home', $dashboard->login_link) }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info">
            {{ session('info') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            @if($exams->count() > 0)
                <div class="row">
                    @foreach($exams as $exam)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 fade-in">
                            <div class="card-body">
                                <h5 class="card-title">{{ $exam->title }}</h5>
                                @if($exam->description)
                                    <p class="card-text">{{ Str::limit($exam->description, 100) }}</p>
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
                                        <td><strong>Questions:</strong></td>
                                        <td>{{ $exam->number_of_questions }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="card-footer">
                                <a href="{{ route('enrollment.dashboard.exams.show', [$dashboard->login_link, $exam->id]) }}" class="btn btn-primary w-100">View Exam</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="card">
                    <div class="card-body text-center">
                        <p>No exams available for this course at the moment.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection