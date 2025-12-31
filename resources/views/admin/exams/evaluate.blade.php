@extends('layouts.admin')

@section('title', 'Evaluate Exam - Admin Panel')

@section('page-title', 'Evaluate Exam Submission')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Exam Evaluation</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Exam: {{ $exam->title }}</h6>
                            <p>Student: {{ $submission->enrollment->father_name ?? 'N/A' }}</p>
                            <p>Enrollment ID: {{ $submission->enrollment->enrollment_id ?? 'N/A' }}</p>
                        </div>
                    <div class="col-md-6 text-md-end">
                        <p>Submitted: {{ $submission->submitted_at ? $submission->submitted_at->format('M d, Y H:i') : 'N/A' }}</p>
                        @if($submission->status == 'evaluated')
                            <p>Evaluated: {{ $submission->evaluated_at ? $submission->evaluated_at->format('M d, Y H:i') : 'N/A' }}</p>
                        @endif
                    </div>
                </div>
                
                <!-- Annotation Tools -->
                <div id="annotation-tools" class="mb-4" style="display: none;">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Annotation Tools</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-outline-primary btn-sm" data-tool="select">
                                    <i class="fas fa-mouse-pointer"></i> Select
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" data-tool="pen">
                                    <i class="fas fa-pen"></i> Pen
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" data-tool="highlighter">
                                    <i class="fas fa-highlighter"></i> Highlighter
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" data-tool="marker">
                                    <i class="fas fa-marker"></i> Marker
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-tool="zoom-in">
                                    <i class="fas fa-search-plus"></i> Zoom In
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-tool="zoom-out">
                                    <i class="fas fa-search-minus"></i> Zoom Out
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-tool="hand">
                                    <i class="fas fa-hand-paper"></i> Hand Tool
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm" data-tool="clear">
                                    <i class="fas fa-trash"></i> Clear Annotations
                                </button>
                                <button type="button" class="btn btn-success btn-sm ms-auto" id="save-annotation">
                                    <i class="fas fa-save"></i> Save Annotation
                                </button>
                            </div>
                            <div class="mt-2">
                                <label for="pen-color" class="form-label">Pen Color:</label>
                                <input type="color" id="pen-color" value="#ff0000" class="form-control form-control-sm" style="width: 50px; height: 30px; display: inline-block;">
                                <label for="pen-width" class="form-label ms-3">Pen Width:</label>
                                <input type="range" id="pen-width" min="1" max="20" value="5" class="form-range" style="width: 100px; display: inline-block;">
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.exams.submissions.save', [$course->id, $exam->id, $submission->id]) }}" enctype="multipart/form-data">
                    @csrf
                    @foreach($answers as $answer)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Question {{ $loop->iteration }} ({{ $answer->question->marks }} marks)</h5>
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
                                    
                                    <h6 class="mt-3">Student's Answer:</h6>
                                    @if($answer->question->answer_type == 'typed' || $answer->question->answer_type == 'mixed')
                                        @if($answer->typed_answer)
                                            <p>{{ $answer->typed_answer }}</p>
                                        @else
                                            <p><em>No typed answer provided</em></p>
                                        @endif
                                    @endif
                                    
                                    @if($answer->question->answer_type == 'image' || $answer->question->answer_type == 'mixed')
                                        @if($answer->uploaded_answer_image)
                                            <p><img src="{{ asset('storage/' . $answer->uploaded_answer_image) }}" alt="Answer Image" class="img-fluid"></p>
                                        @else
                                            <p><em>No image answer provided</em></p>
                                        @endif
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="answers[{{ $answer->id }}][marks_awarded]" class="form-label">Marks Awarded (out of {{ $answer->question->marks }})</label>
                                        <input type="number" class="form-control" id="answers[{{ $answer->id }}][marks_awarded]" name="answers[{{ $answer->id }}][marks_awarded]" 
                                               value="{{ old('answers.' . $answer->id . '.marks_awarded', $answer->marks_awarded) }}" 
                                               min="0" max="{{ $answer->question->marks }}" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="answers[{{ $answer->id }}][remarks]" class="form-label">Remarks (Optional)</label>
                                        <textarea class="form-control" id="answers[{{ $answer->id }}][remarks]" name="answers[{{ $answer->id }}][remarks]" rows="2">{{ old('answers.' . $answer->id . '.remarks', $answer->remarks) }}</textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="answers[{{ $answer->id }}][annotated_image]" class="form-label">Annotated Image (Optional)</label>
                                        <input type="file" class="form-control" id="answers[{{ $answer->id }}][annotated_image]" name="answers[{{ $answer->id }}][annotated_image]" accept="image/*">
                                        
                                        <!-- Annotation Canvas -->
                                        <div class="mt-2" id="annotation-container-{{ $answer->id }}" style="display: none;">
                                            <button type="button" class="btn btn-sm btn-outline-primary mb-2" onclick="showAnnotationTools('{{ $answer->id }}')">
                                                <i class="fas fa-pencil-alt"></i> Annotate Image
                                            </button>
                                            <div class="border rounded p-2">
                                                <canvas id="annotation-canvas-{{ $answer->id }}" width="800" height="600" style="max-width: 100%; cursor: crosshair;"></canvas>
                                                <input type="hidden" id="annotated-image-data-{{ $answer->id }}" name="answers[{{ $answer->id }}][annotated_image_data]">
                                            </div>
                                        </div>
                                        
                                        @if($answer->annotated_image)
                                            <div class="mt-2">
                                                <p>Current Annotated Image:</p>
                                                <img src="{{ asset('storage/' . $answer->annotated_image) }}" alt="Annotated Image" class="img-thumbnail" style="max-width: 200px;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('admin.exams.submissions', [$course->id, $exam->id]) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Submissions
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Save Evaluation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Global variables for annotation
let currentCanvas = null;
let currentAnswerId = null;
let canvasInstances = {};
let currentTool = 'pen';
let isDrawing = false;
let lastX = 0;
let lastY = 0;

// Initialize annotation when page loads
$(document).ready(function() {
    // Check if any answer has an uploaded image
    const answersData = [
        @foreach($answers as $answer)
            @if($answer->uploaded_answer_image)
                { id: '{{ $answer->id }}', imageUrl: '{{ asset('storage/' . $answer->uploaded_answer_image) }}' },
            @endif
        @endforeach
    ];
    
    // Initialize annotations for each answer
    answersData.forEach(function(answer) {
        initializeAnnotation(answer.id, answer.imageUrl);
    });
});

// Show annotation tools
function showAnnotationTools(answerId) {
    $('#annotation-tools').show();
    currentAnswerId = answerId;
    currentCanvas = canvasInstances[answerId];
}

// Initialize annotation canvas
function initializeAnnotation(answerId, imageUrl) {
    const container = $('#annotation-container-' + answerId);
    container.show();
    
    const canvasId = 'annotation-canvas-' + answerId;
    const canvasElement = document.getElementById(canvasId);
    
    // Create fabric.js canvas
    const canvas = new fabric.Canvas(canvasId, {
        isDrawingMode: true,
        selection: false
    });
    
    // Set default drawing properties
    canvas.freeDrawingBrush.color = '#ff0000';
    canvas.freeDrawingBrush.width = 5;
    
    // Store canvas instance
    canvasInstances[answerId] = canvas;
    
    // Load image onto canvas
    fabric.Image.fromURL(imageUrl, function(img) {
        // Scale image to fit canvas
        const maxWidth = canvas.getWidth();
        const maxHeight = canvas.getHeight();
        const scale = Math.min(maxWidth / img.width, maxHeight / img.height);
        
        img.scale(scale);
        img.selectable = false;
        img.evented = false;
        
        canvas.setBackgroundImage(img, canvas.renderAll.bind(canvas));
    });
    
    // Set up tool buttons
    $('[data-tool]').on('click', function() {
        const tool = $(this).data('tool');
        
        switch(tool) {
            case 'select':
                canvas.isDrawingMode = false;
                currentTool = 'select';
                break;
            case 'pen':
                canvas.isDrawingMode = true;
                canvas.freeDrawingBrush = new fabric.PencilBrush(canvas);
                currentTool = 'pen';
                break;
            case 'highlighter':
                canvas.isDrawingMode = true;
                const highlighter = new fabric.PencilBrush(canvas);
                highlighter.color = 'rgba(255, 255, 0, 0.5)';
                highlighter.width = 20;
                canvas.freeDrawingBrush = highlighter;
                currentTool = 'highlighter';
                break;
            case 'marker':
                canvas.isDrawingMode = true;
                const marker = new fabric.PencilBrush(canvas);
                marker.color = '#00ff00';
                marker.width = 10;
                canvas.freeDrawingBrush = marker;
                currentTool = 'marker';
                break;
            case 'zoom-in':
                canvas.setZoom(canvas.getZoom() * 1.2);
                break;
            case 'zoom-out':
                canvas.setZoom(canvas.getZoom() * 0.8);
                break;
            case 'hand':
                canvas.isDrawingMode = false;
                canvas.selection = true;
                currentTool = 'hand';
                break;
            case 'clear':
                if (confirm('Are you sure you want to clear all annotations?')) {
                    canvas.clear();
                    // Re-add background image
                    fabric.Image.fromURL(imageUrl, function(img) {
                        const maxWidth = canvas.getWidth();
                        const maxHeight = canvas.getHeight();
                        const scale = Math.min(maxWidth / img.width, maxHeight / img.height);
                        
                        img.scale(scale);
                        img.selectable = false;
                        img.evented = false;
                        
                        canvas.setBackgroundImage(img, canvas.renderAll.bind(canvas));
                    });
                }
                break;
        }
    });
    
    // Set up color picker
    $('#pen-color').on('change', function() {
        if (canvas.freeDrawingBrush) {
            canvas.freeDrawingBrush.color = $(this).val();
        }
    });
    
    // Set up width slider
    $('#pen-width').on('input', function() {
        if (canvas.freeDrawingBrush) {
            canvas.freeDrawingBrush.width = parseInt($(this).val());
        }
    });
    
    // Save annotation
    $('#save-annotation').on('click', function() {
        if (!currentCanvas) return;
        
        const dataURL = currentCanvas.toDataURL({
            format: 'png',
            quality: 0.8
        });
        
        $('#annotated-image-data-' + currentAnswerId).val(dataURL);
        
        alert('Annotation saved! The annotated image will be uploaded when you save the evaluation.');
    });
}
</script>
@endsection