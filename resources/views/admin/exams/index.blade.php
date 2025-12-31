@extends('layouts.admin')

@section('title', 'Exams - Admin Panel')

@section('page-title', 'Exams for "' . $course->title . '"')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Exam Management</h5>
                <a href="{{ route('admin.exams.create', $course->id) }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Create New Exam
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($exams->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
<th>Title</th>
<th>Total Marks</th>
<th>Duration (min)</th>
<th>Questions</th>
<th>Status</th>
<th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($exams as $exam)
                                <tr>
                                    <td>{{ $exam->id }}</td>
                                    <td>{{ $exam->title }}</td>
                                    <td>{{ $exam->total_marks }}</td>
                                    <td>{{ $exam->duration_minutes }}</td>
                                    <td>{{ $exam->number_of_questions }}</td>
                                    <td>
                                        @if($exam->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.exams.questions', [$course->id, $exam->id]) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-question-circle"></i> Questions
                                        </a>
                                        <a href="{{ route('admin.exams.edit', [$course->id, $exam->id]) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="{{ route('admin.exams.submissions', [$course->id, $exam->id]) }}" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-file-alt"></i> Submissions
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger delete-exam" data-id="{{ $exam->id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center">No exams created for this course yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('.delete-exam').on('click', function() {
        const examId = $(this).data('id');
        if (confirm('Are you sure you want to delete this exam? All associated questions and submissions will also be deleted.')) {
            // Show loading indicator
            const button = $(this);
            const originalText = button.html();
            button.html('<i class="fas fa-spinner fa-spin"></i> Deleting...');
            button.prop('disabled', true);
            
            $.ajax({
                url: `/admin/course/{{ $course->id }}/exams/${examId}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        // Show success message
                        alert('Exam deleted successfully.');
                        // Reload the page to reflect changes
                        location.reload();
                    } else {
                        alert(response.message || 'An error occurred while deleting the exam.');
                        // Reset button
                        button.html(originalText);
                        button.prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    // Show error message
                    const errorMessage = xhr.responseJSON && xhr.responseJSON.message 
                        ? xhr.responseJSON.message 
                        : 'An error occurred while deleting the exam. Please try again.';
                    alert(errorMessage);
                    // Reset button
                    button.html(originalText);
                    button.prop('disabled', false);
                }
            });
        }
    });
});
</script>
@endsection