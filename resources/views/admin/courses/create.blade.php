@extends('layouts.admin')

@section('title', 'Add Course - Admin Panel')

@section('page-title', 'Add New Course')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Course Details</h5>
            </div>
            <div class="card-body">
                <form id="courseForm" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="price" class="form-label">Price (৳)</label>
                        <input type="number" class="form-control" id="price" name="price" step="0.01" min="0">
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <div id="imagePreview" class="mt-2"></div>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Course</button>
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
            url: '{{ route("admin.courses.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#formMessage').html('<div class="alert alert-success">' + response.message + '</div>');
                $('#courseForm')[0].reset();
                $('#imagePreview').html('');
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