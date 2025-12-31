@extends('layouts.admin')

@section('title', 'Edit Class - Admin Panel')

@section('page-title', 'Edit Class')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Class for "{{ $course->title }}"</h5>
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

                <form method="POST" action="{{ route('admin.courses.classes.update', [$course->id, $class->id]) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Class Title</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $class->title) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date_time" class="form-label">Date & Time</label>
                                <input type="datetime-local" class="form-control" id="date_time" name="date_time" value="{{ old('date_time', $class->date_time ? $class->date_time->format('Y-m-d\\TH:i') : '') }}">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $class->description) }}</textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="joining_link" class="form-label">Joining Link (Zoom/Google Meet)</label>
                        <input type="url" class="form-control" id="joining_link" name="joining_link" value="{{ old('joining_link', $class->joining_link) }}" placeholder="https://meet.google.com/xxx-xxxx-xxx">
                    </div>
                    
                    <div class="mb-3">
                        <label for="recorded_link" class="form-label">Recorded Lecture Link (Google Drive)</label>
                        <input type="url" class="form-control" id="recorded_link" name="recorded_link" value="{{ old('recorded_link', $class->recorded_link) }}" placeholder="https://drive.google.com/file/...">
                    </div>
                    
                    <div class="mb-3">
                        <label for="materials" class="form-label">Add More Lecture Materials (PDFs, Docs, Slides)</label>
                        <input type="file" class="form-control" id="materials" name="materials[]" multiple accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png">
                        <div class="form-text">You can select multiple files. Supported formats: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, JPG, JPEG, PNG. Max file size: 10MB each.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Add Google Drive Links</label>
                        <div id="google-drive-links-container">
                            <!-- Google Drive links will be added here dynamically -->
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="add-drive-link">Add Google Drive Link</button>
                        <div class="form-text">Add external links to Google Drive or other resources.</div>
                    </div>
                    
                    @if($class->materials->count() > 0)
                    <div class="mb-3">
                        <label class="form-label">Existing Materials</label>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Name/Title</th>
                                        <th>File Size</th>
                                        <th>Uploaded At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($class->materials as $material)
                                    <tr>
                                        <td>
                                            @if($material->material_type == 'link')
                                                <span class="badge bg-info">Link</span>
                                            @else
                                                <span class="badge bg-primary">File</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($material->material_type == 'link')
                                                <a href="{{ $material->link_url }}" target="_blank">{{ $material->link_title ?: $material->file_name }}</a>
                                            @else
                                                {{ $material->file_name }}
                                            @endif
                                        </td>
                                        <td>
                                            @if($material->material_type == 'link')
                                                —
                                            @else
                                                {{ round($material->file_size / 1024, 2) }} KB
                                            @endif
                                        </td>
                                        <td>{{ $material->created_at ? $material->created_at->format('M d, Y H:i') : '—' }}</td>
                                        <td>
                                            @if($material->material_type == 'link')
                                                <a href="{{ $material->link_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-external-link-alt"></i> Open
                                                </a>
                                            @else
                                                <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-outline-danger delete-material" data-id="{{ $material->id }}">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.courses.classes.index', $course->id) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Back to Classes
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i> Update Class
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
    
    $('.delete-material').on('click', function() {
        const materialId = $(this).data('id');
        if (confirm('Are you sure you want to delete this material?')) {
            $.ajax({
                url: `/admin/course/{{ $course->id }}/classes/{{ $class->id }}/materials/${materialId}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    location.reload();
                },
                error: function(xhr) {
                    alert('An error occurred while deleting the material.');
                }
            });
        }
    });
});
</script>
@endsection