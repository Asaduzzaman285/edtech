@extends('layouts.admin')

@section('title', 'Edit Course - Admin Panel')

@section('page-title', 'Edit Course')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Course Details</h5>
            </div>
            <div class="card-body">
                <form id="courseForm" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ $course->title }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4">{{ $course->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price (৳)</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="{{ $course->price ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        @if($course->image)
                            <div class="mt-2">
                                <p class="form-text text-muted">Current image:</p>
                                <img src="{{ course_image($course->image) }}" alt="{{ $course->title }}" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                            </div>
                        @endif
                        <div id="imagePreview" class="mt-2"></div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_active" name="is_active" {{ $course->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Course</button>
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
                <div id="formMessage" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Image preview functionality
    $('#image').change(function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').html('<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">');
            }
            reader.readAsDataURL(file);
        } else {
            $('#imagePreview').html('');
        }
    });

    $('#courseForm').on('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        $.ajax({
            url: '{{ route("admin.courses.update", $course->id) }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#formMessage').html('<div class="alert alert-success">' + response.message + '</div>');
                setTimeout(() => {
                    window.location.href = '{{ route("admin.courses.index") }}';
                }, 1000);
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    let errors = xhr.responseJSON.errors;
                    let errorHtml = '<div class="alert alert-danger"><ul>';
                    $.each(errors, function(key, value) {
                        errorHtml += '<li>' + value[0] + '</li>';
                    });
                    errorHtml += '</ul></div>';
                    $('#formMessage').html(errorHtml);
                } else {
                    $('#formMessage').html('<div class="alert alert-danger">An error occurred. Please try again.</div>');
                }
            }
        });
    });
});
</script>
@endsection
