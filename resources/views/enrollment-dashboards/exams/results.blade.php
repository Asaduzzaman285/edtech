@extends('layouts.user-modern')

@section('title', 'Exam Results - Enrollment Dashboard')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
                <h1 class="h2">Results: {{ $exam->title }}</h1>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card fade-in">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Status: 
                                @if($submission->status == 'submitted')
                                    <span class="badge bg-warning">Pending Evaluation</span>
                                @else
                                    <span class="badge bg-success">Evaluated</span>
                                @endif
                            </h5>
                        </div>
                        <div>
                            @if($submission->status == 'evaluated')
                                <h5>Score: {{ $submission->total_score }} / {{ $exam->total_marks }}</h5>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @foreach($answers as $answer)
    <div class="card mb-4 fade-in">
        <div class="card-header">
            <h5 class="mb-0">
                Question {{ $loop->iteration }} 
                @if($submission->status == 'evaluated')
                    ({{ $answer->marks_awarded }} / {{ $answer->question->marks }} marks)
                @else
                    ({{ $answer->question->marks }} marks)
                @endif
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Question:</h6>
                    @if($answer->question->question_title)
                        <p><strong>{{ $answer->question->question_title }}</strong></p>
                    @endif
                    @if($answer->question->question_text)
                        <p>{{ $answer->question->question_text }}</p>
                    @endif
                    @if($answer->question->question_image)
                        <p><img src="{{ asset('storage/' . $answer->question->question_image) }}" alt="Question Image" class="img-fluid"></p>
                    @endif
                    
                    <h6 class="mt-3">Your Answer:</h6>
                    @if($answer->question->answer_type == 'typed' || $answer->question->answer_type == 'mixed')
                        @if($answer->typed_answer)
                            <p>{{ $answer->typed_answer }}</p>
                        @else
                            <p><em>No typed answer provided</em></p>
                        @endif
                    @endif
                    
                    @if($answer->question->answer_type == 'image' || $answer->question->answer_type == 'mixed')
                        @if($answer->uploaded_answer_image)
                            <p><img src="{{ asset('storage/' . $answer->uploaded_answer_image) }}" alt="Your Answer Image" class="img-fluid"></p>
                        @else
                            <p><em>No image answer provided</em></p>
                        @endif
                    @endif
                    
                    @if($answer->question->answer_type == 'mcq')
                        @if($answer->selectedMcqOption)
                            <p><strong>Your Selection:</strong> {{ $answer->selectedMcqOption->option_text }}</p>
                            
                            @php
                                $correctOption = $answer->question->mcqOptions->where('is_correct', true)->first();
                            @endphp
                            
                            @if($correctOption)
                                @if($answer->selectedMcqOption->id == $correctOption->id)
                                    <p class="text-success"><i class="fas fa-check"></i> Correct Answer!</p>
                                @else
                                    <p class="text-danger"><i class="fas fa-times"></i> Incorrect Answer</p>
                                    <p><strong>Correct Answer:</strong> {{ $correctOption->option_text }}</p>
                                @endif
                            @endif
                        @else
                            <p><em>No option selected</em></p>
                        @endif
                    @endif
                </div>
                @if($submission->status == 'evaluated')
                <div class="col-md-6">
                    <h6>Evaluation:</h6>
                    <p><strong>Marks Awarded:</strong> {{ $answer->marks_awarded }} / {{ $answer->question->marks }}</p>
                    
                    @if($answer->remarks)
                        <p><strong>Remarks:</strong> {{ $answer->remarks }}</p>
                    @endif
                    
                    @if($answer->annotated_image)
                        <p><strong>Annotated Answer:</strong></p>
                        <p><img src="{{ asset('storage/' . $answer->annotated_image) }}" alt="Annotated Answer" class="img-fluid"></p>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
    @endforeach

    <div class="mt-4 d-flex justify-content-between">
        <a href="{{ route('enrollment.dashboard.exams.index', $dashboard->login_link) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Exams
        </a>
        @if($submission->status == 'submitted')
            <button class="btn btn-info" disabled>
                <i class="fas fa-clock me-1"></i>Pending Evaluation
            </button>
        @endif
    </div>
</div>
@endsection