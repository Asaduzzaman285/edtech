@extends('layouts.admin')

@section('title', 'Course Classes - Admin Panel')

@section('page-title', 'Classes for "' . $course->title . '"')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Class Management</h5>
                <a href="{{ route('admin.courses.classes.create', $course->id) }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Create New Class
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($classes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Date & Time</th>
                                    <th>Materials</th>
                                    <th>WebRTC Session</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($classes as $class)
                                <tr>
                                    <td>{{ $class->id }}</td>
                                    <td>{{ $class->title }}</td>
                                    <td>{{ $class->date_time ? $class->date_time->format('M d, Y H:i') : '—' }}</td>
                                    <td>
                                        {{ $class->materials->count() }} items
                                        @if($class->materials->count() > 0)
                                            <div class="mt-1">
                                                @foreach($class->materials->take(3) as $material)
                                                    <div class="small">
                                                        @if($material->material_type == 'link')
                                                            <i class="fas fa-link text-info"></i> 
                                                            <a href="{{ $material->link_url }}" target="_blank" class="text-info text-decoration-none">
                                                                {{ Str::limit($material->link_title ?: $material->file_name, 30) }}
                                                            </a>
                                                        @else
                                                            <i class="fas fa-file text-primary"></i> 
                                                            {{ Str::limit($material->file_name, 30) }}
                                                        @endif
                                                    </div>
                                                @endforeach
                                                @if($class->materials->count() > 3)
                                                    <div class="small text-muted">+{{ $class->materials->count() - 3 }} more</div>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($class->session)
                                            @if($class->session->status == 'active')
                                                <span class="badge bg-success">Live</span>
                                                <a href="{{ route('admin.courses.classes.webrtc', [$course->id, $class->id]) }}" class="btn btn-sm btn-success ms-2">
                                                    <i class="fas fa-video"></i> Join
                                                </a>
                                            @elseif($class->session->status == 'ended')
                                                <span class="badge bg-secondary">Ended</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                                <a href="{{ route('admin.courses.classes.webrtc', [$course->id, $class->id]) }}" class="btn btn-sm btn-primary ms-2">
                                                    <i class="fas fa-play"></i> Start
                                                </a>
                                            @endif
                                        @else
                                            <a href="{{ route('admin.courses.classes.webrtc', [$course->id, $class->id]) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-play"></i> Start
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.courses.classes.edit', [$course->id, $class->id]) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger delete-class" data-id="{{ $class->id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center">No classes created for this course yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('.delete-class').on('click', function() {
        const classId = $(this).data('id');
        const row = $(this).closest('tr'); // Get the table row to remove later
        
        if (confirm('Are you sure you want to delete this class? All associated materials will also be deleted.')) {
            $.ajax({
                url: `/admin/course/{{ $course->id }}/classes/${classId}`,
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
                    alert('An error occurred while deleting the class: ' + (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Unknown error'));
                }
            });
        }
    });
});
</script>
@endsection