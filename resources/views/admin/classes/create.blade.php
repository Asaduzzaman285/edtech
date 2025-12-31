@extends('layouts.admin')

@section('title', 'Create Class - Admin Panel')

@section('page-title', 'Create New Class')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Create Class for "{{ $course->title }}"</h5>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.courses.classes.store', $course->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Class Title</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date_time" class="form-label">Date & Time</label>
                                <input type="datetime-local" class="form-control" id="date_time" name="date_time" value="{{ old('date_time') }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="joining_link" class="form-label">Joining Link (Zoom/Google Meet)</label>
                        <input type="url" class="form-control" id="joining_link" name="joining_link" value="{{ old('joining_link') }}" placeholder="https://meet.google.com/xxx-xxxx-xxx">
                    </div>
                    
                    <div class="mb-3">
                        <label for="recorded_link" class="form-label">Recorded Lecture Link (Google Drive)</label>
                        <input type="url" class="form-control" id="recorded_link" name="recorded_link" value="{{ old('recorded_link') }}" placeholder="https://drive.google.com/file/...">
                    </div>
                    
                    <div class="mb-3">
                        <label for="materials" class="form-label">Lecture Materials (PDFs, Docs, Slides)</label>
                        <input type="file" class="form-control" id="materials" name="materials[]" multiple accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png">
                        <div class="form-text">You can select multiple files. Supported formats: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, JPG, JPEG, PNG. Max file size: 10MB each.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Google Drive Links</label>
                        <div id="google-drive-links-container">
                            <!-- Google Drive links will be added here dynamically -->
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="add-drive-link">Add Google Drive Link</button>
                        <div class="form-text">Add external links to Google Drive or other resources.</div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.courses.classes.index', $course->id) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Classes
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Create Class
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
$(document).ready(function() {
    let linkIndex = 0;
    
    $('#add-drive-link').on('click', function() {
        linkIndex++;
        const linkHtml = `
            <div class="row mb-2 drive-link-item" id="drive-link-${linkIndex}">
                <div class="col-md-5">
                    <input type="text" class="form-control" name="material_links[${linkIndex}][title]" placeholder="Link Title" required>
                </div>
                <div class="col-md-5">
                    <input type="url" class="form-control" name="material_links[${linkIndex}][url]" placeholder="https://drive.google.com/file/d/..." required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-sm remove-drive-link" data-id="${linkIndex}">Remove</button>
                </div>
            </div>
        `;
        $('#google-drive-links-container').append(linkHtml);
    });
    
    $(document).on('click', '.remove-drive-link', function() {
        const id = $(this).data('id');
        $(`#drive-link-${id}`).remove();
    });
});
</script>
@endsection