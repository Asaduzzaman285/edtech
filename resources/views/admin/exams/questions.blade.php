@extends('layouts.admin')

@section('title', 'Exam Questions - Admin Panel')

@section('page-title', 'Questions for "' . $exam->title . '"')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Exam Questions</h5>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                    <i class="fas fa-plus me-1"></i> Add Question
                </button>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($questions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Marks</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($questions as $question)
                                <tr>
                                    <td>{{ $question->question_order }}</td>
                                    <td>
                                        @if($question->question_title)
                                            {{ $question->question_title }}
                                        @else
                                            <em>No title</em>
                                        @endif
                                        @if($question->question_image)
                                            <br><img src="{{ asset('storage/' . $question->question_image) }}" alt="Question Image" class="img-thumbnail mt-2" style="max-width: 100px;">
                                        @endif
                                    </td>
                                    <td>
                                        @if($question->answer_type == 'typed')
                                            <span class="badge bg-primary">Typed</span>
                                        @elseif($question->answer_type == 'image')
                                            <span class="badge bg-success">Image</span>
                                        @else
                                            <span class="badge bg-warning">Mixed</span>
                                        @endif
                                    </td>
                                    <td>{{ $question->marks }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary edit-question" 
                                                data-id="{{ $question->id }}"
                                                data-title="{{ $question->question_title }}"
                                                data-text="{{ $question->question_text }}"
                                                data-marks="{{ $question->marks }}"
                                                data-type="{{ $question->answer_type }}"
                                                data-order="{{ $question->question_order }}"
                                                data-image="{{ $question->question_image }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-question" data-id="{{ $question->id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center">No questions added for this exam yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1" aria-labelledby="addQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.exams.questions.store', [$course->id, $exam->id]) }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addQuestionModalLabel">Add New Question</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="question_title" class="form-label">Question Title (Optional)</label>
                        <input type="text" class="form-control" id="question_title" name="question_title">
                    </div>

                    <div class="mb-3">
                        <label for="question_text" class="form-label">Question Text</label>
                        <textarea class="form-control" id="question_text" name="question_text" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="question_image" class="form-label">Question Image (Optional)</label>
                        <input type="file" class="form-control" id="question_image" name="question_image" accept="image/*">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="marks" class="form-label">Marks</label>
                                <input type="number" class="form-control" id="marks" name="marks" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="answer_type" class="form-label">Answer Type</label>
                                <select class="form-control" id="answer_type" name="answer_type" required>
                                    <option value="typed">Typed Answer</option>
                                    <option value="image">Image Answer</option>
                                    <option value="mixed">Mixed (Text + Image)</option>
                                    <option value="mcq">Multiple Choice Question (MCQ)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="question_order" class="form-label">Question Order</label>
                        <input type="number" class="form-control" id="question_order" name="question_order" min="1" value="{{ $questions->count() + 1 }}" required>
                    </div>
                    
                    <!-- MCQ Options Section (Hidden by default) -->
                    <div id="mcqOptionsSection" style="display: none;">
                        <hr>
                        <h6>MCQ Options</h6>
                        <div id="mcqOptionsContainer">
                            <!-- MCQ options will be added here dynamically -->
                        </div>
                        <button type="button" id="addMcqOption" class="btn btn-sm btn-outline-primary">Add Option</button>
                        <div class="form-text">Add at least 2 options and select the correct one.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Question Modal -->
<div class="modal fade" id="editQuestionModal" tabindex="-1" aria-labelledby="editQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" id="editQuestionForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="editQuestionModalLabel">Edit Question</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_question_id" name="question_id">

                    <div class="mb-3">
                        <label for="edit_question_title" class="form-label">Question Title (Optional)</label>
                        <input type="text" class="form-control" id="edit_question_title" name="question_title">
                    </div>

                    <div class="mb-3">
                        <label for="edit_question_text" class="form-label">Question Text</label>
                        <textarea class="form-control" id="edit_question_text" name="question_text" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="edit_question_image" class="form-label">Question Image (Optional)</label>
                        <input type="file" class="form-control" id="edit_question_image" name="question_image" accept="image/*">
                        <div id="current_image_container" class="mt-2" style="display: none;">
                            <p>Current Image:</p>
                            <img id="current_image" src="" alt="Current Question Image" class="img-thumbnail" style="max-width: 100px;">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_marks" class="form-label">Marks</label>
                                <input type="number" class="form-control" id="edit_marks" name="marks" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_answer_type" class="form-label">Answer Type</label>
                                <select class="form-control" id="edit_answer_type" name="answer_type" required>
                                    <option value="typed">Typed Answer</option>
                                    <option value="image">Image Answer</option>
                                    <option value="mixed">Mixed (Text + Image)</option>
                                    <option value="mcq">Multiple Choice Question (MCQ)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_question_order" class="form-label">Question Order</label>
                        <input type="number" class="form-control" id="edit_question_order" name="question_order" min="1" required>
                    </div>
                    
                    <!-- MCQ Options Section (Hidden by default) -->
                    <div id="editMcqOptionsSection" style="display: none;">
                        <hr>
                        <h6>MCQ Options</h6>
                        <div id="editMcqOptionsContainer">
                            <!-- MCQ options will be added here dynamically -->
                        </div>
                        <button type="button" id="addEditMcqOption" class="btn btn-sm btn-outline-primary">Add Option</button>
                        <div class="form-text">Add at least 2 options and select the correct one.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Question</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Edit question button click
    $('.edit-question').on('click', function() {
        const questionId = $(this).data('id');
        const title = $(this).data('title');
        const text = $(this).data('text');
        const marks = $(this).data('marks');
        const type = $(this).data('type');
        const order = $(this).data('order');
        
        // Set form values
        $('#edit_question_id').val(questionId);
        $('#edit_question_title').val(title);
        $('#edit_question_text').val(text);
        $('#edit_marks').val(marks);
        $('#edit_answer_type').val(type);
        $('#edit_question_order').val(order);
        
        // Handle current image display
        const currentImageSrc = $(this).data('image');
        if (currentImageSrc) {
            $('#current_image').attr('src', '/storage/' + currentImageSrc);
            $('#current_image_container').show();
        } else {
            $('#current_image_container').hide();
        }
        
        // Set form action
        const formAction = `/admin/course/{{ $course->id }}/exams/{{ $exam->id }}/questions/${questionId}`;
        $('#editQuestionForm').attr('action', formAction);
        
        // Show modal
        $('#editQuestionModal').modal('show');
    });

    // Delete question
    $('.delete-question').on('click', function() {
        const questionId = $(this).data('id');
        const row = $(this).closest('tr'); // Get the table row to remove later
        
        if (confirm('Are you sure you want to delete this question?')) {
            $.ajax({
                url: `/admin/course/{{ $course->id }}/exams/{{ $exam->id }}/questions/${questionId}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    // Remove the row from the table
                    row.fadeOut(300, function() {
                        $(this).remove();
                        
                        // Show success message
                        $('.alert').remove();
                        $('.card-header').after('<div class="alert alert-success">' + response.message + '</div>');
                    });
                },
                error: function(xhr) {
                    // Show error message
                    alert('An error occurred while deleting the question: ' + (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Unknown error'));
                }
            });
        }
    });
    
    // Handle answer type change for MCQ in add modal
    $('#answer_type').on('change', function() {
        if ($(this).val() === 'mcq') {
            $('#mcqOptionsSection').show();
        } else {
            $('#mcqOptionsSection').hide();
        }
    });
    
    // Handle answer type change for MCQ in edit modal
    $('#edit_answer_type').on('change', function() {
        if ($(this).val() === 'mcq') {
            $('#editMcqOptionsSection').show();
        } else {
            $('#editMcqOptionsSection').hide();
        }
    });
    
    // Add new MCQ option in edit modal
    $('#addEditMcqOption').on('click', function() {
        const optionCount = $('#editMcqOptionsContainer .mcq-option-row').length;
        const newOptionHtml = `
            <div class="row mb-2 mcq-option-row">
                <div class="col-md-1">
                    <input type="radio" name="correct_option" value="${optionCount}" class="form-check-input mt-3">
                </div>
                <div class="col-md-10">
                    <input type="text" name="mcq_options[${optionCount}][text]" class="form-control" placeholder="Option text" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-mcq-option">×</button>
                </div>
            </div>
        `;
        $('#editMcqOptionsContainer').append(newOptionHtml);
    });
    
    // Populate MCQ options when editing a question
    $('.edit-question').on('click', function() {
        // ... existing code ...
        
        // Handle MCQ options
        if (answerType === 'mcq') {
            $('#editMcqOptionsSection').show();
            
            // Clear existing options
            $('#editMcqOptionsContainer').empty();
            
            // Add options if they exist (this would need to be populated via AJAX in a real implementation)
            // For now, we'll just show the section and let the user add new options
        } else {
            $('#editMcqOptionsSection').hide();
        }
    });
    
    // Add new MCQ option
    $('#addMcqOption').on('click', function() {
        const optionCount = $('#mcqOptionsContainer .mcq-option-row').length;
        const newOptionHtml = `
            <div class="row mb-2 mcq-option-row">
                <div class="col-md-1">
                    <input type="radio" name="correct_option" value="${optionCount}" class="form-check-input mt-3">
                </div>
                <div class="col-md-10">
                    <input type="text" name="mcq_options[${optionCount}][text]" class="form-control" placeholder="Option text" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-mcq-option">×</button>
                </div>
            </div>
        `;
        $('#mcqOptionsContainer').append(newOptionHtml);
    });
    
    // Remove MCQ option
    $(document).on('click', '.remove-mcq-option', function() {
        $(this).closest('.mcq-option-row').remove();
        // Re-index the options
        $('#mcqOptionsContainer .mcq-option-row').each(function(index) {
            $(this).find('input[type="radio"]').val(index);
            $(this).find('input[name^="mcq_options"]').attr('name', `mcq_options[${index}][text]`);
        });
    });
});
</script>
@endsection