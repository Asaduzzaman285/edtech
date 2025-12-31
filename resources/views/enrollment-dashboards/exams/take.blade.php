@extends('layouts.user-modern')

@section('title', 'Take Exam - Enrollment Dashboard')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
                <h1 class="h2">{{ $exam->title }}</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="toggleTimer">Pause</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card fade-in">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5>Time Remaining: <span id="timer">{{ $exam->duration_minutes }}:00</span></h5>
                        </div>
                        <div>
                            <h5>Total Marks: {{ $exam->total_marks }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('enrollment.dashboard.exams.submit', [$dashboard->login_link, $exam->id]) }}" enctype="multipart/form-data" id="examForm">
        @csrf
        @foreach($questions as $question)
        <div class="card mb-4 fade-in">
            <div class="card-header">
                <h5 class="mb-0">
                    Question {{ $loop->iteration }} ({{ $question->marks }} marks)
                </h5>
            </div>
            <div class="card-body">
                @if($question->question_title)
                    <h6>{{ $question->question_title }}</h6>
                @endif
                
                @if($question->question_text)
                    <p>{{ $question->question_text }}</p>
                @endif
                
                @if($question->question_image)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $question->question_image) }}" alt="Question Image" class="img-fluid">
                    </div>
                @endif
                
                @if($question->answer_type == 'typed' || $question->answer_type == 'mixed')
                <div class="mb-3">
                    <label for="answers[{{ $question->id }}][typed]" class="form-label">Your Answer:</label>
                    <textarea class="form-control" id="answers[{{ $question->id }}][typed]" name="answers[{{ $question->id }}][typed]" rows="4" placeholder="Type your answer here..."></textarea>
                </div>
                @endif
                
                @if($question->answer_type == 'image' || $question->answer_type == 'mixed')
                <div class="mb-3">
                    <label for="answers[{{ $question->id }}][image]" class="form-label">Upload Answer Image:</label>
                    <input type="file" class="form-control" id="answers[{{ $question->id }}][image]" name="answers[{{ $question->id }}][image]" accept="image/*,application/pdf">
                    <div class="form-text">You can upload JPG, PNG, or PDF files.</div>
                </div>
                @endif
                
                @if($question->answer_type == 'mcq')
                <div class="mb-3">
                    <label class="form-label">Select the correct option:</label>
                    @foreach($question->mcqOptions as $option)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answers[{{ $question->id }}][mcq]" id="option_{{ $question->id }}_{{ $option->id }}" value="{{ $option->id }}">
                        <label class="form-check-label" for="option_{{ $question->id }}_{{ $option->id }}">
                            {{ $option->option_text }}
                        </label>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
        @endforeach

        <div class="mt-4 d-flex justify-content-between">
            <a href="{{ route('enrollment.dashboard.exams.index', $dashboard->login_link) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Exams
            </a>
            <button type="submit" class="btn btn-success" id="submitBtn">
                <i class="fas fa-paper-plane me-1"></i>Submit Exam
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
let timeLeft = Number('{{ $exam->duration_minutes * 60 }}');
let timerInterval;
let isPaused = false;

function formatTime(seconds) {
    const mins = Math.floor(seconds / 60);
    const secs = seconds % 60;
    return `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
}

function updateTimer() {
    if (!isPaused) {
        timeLeft--;
        document.getElementById('timer').textContent = formatTime(timeLeft);
        
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            alert('Time is up! Your exam will be automatically submitted.');
            document.getElementById('examForm').submit();
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    timerInterval = setInterval(updateTimer, 1000);
    
    document.getElementById('toggleTimer').addEventListener('click', function() {
        isPaused = !isPaused;
        this.textContent = isPaused ? 'Resume' : 'Pause';
    });
    
    document.getElementById('examForm').addEventListener('submit', function(e) {
        if (!confirm('Are you sure you want to submit this exam? You cannot make changes after submission.')) {
            e.preventDefault();
        }
    });
});
</script>
@endsection