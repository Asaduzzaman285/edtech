@extends('layouts.admin-modern')

@section('title', 'Courses - Admin Panel')

@section('page-title', 'Courses')

@section('content')
<div class="card fade-in">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="mb-0">Course Management</h3>
        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add New Course
        </a>
    </div>
    <div class="card-body">
        @if($courses->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Price (BDT)</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                        <tr class="fade-in delay-{{ $loop->iteration % 5 }}">
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->title }}</td>
                            <td>{{ Str::limit($course->description, 50) }}</td>
                            <td>
                                @if($course->price)
                                    ৳{{ $course->price }}
                                @else
                                    <span class="text-muted">Free</span>
                                @endif
                            </td>
                            <td>
                                @if($course->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.courses.classes.index', $course->id) }}" class="btn btn-sm btn-outline-primary" title="Manage Classes">
                                        <i class="fas fa-chalkboard-teacher"></i>
                                    </a>
                                    <a href="{{ route('admin.exams.index', $course->id) }}" class="btn btn-sm btn-outline-success" title="Manage Exams">
                                        <i class="fas fa-file-alt"></i>
                                    </a>
                                    <a href="{{ route('admin.course.dashboards', $course->id) }}" class="btn btn-sm btn-outline-info" title="View Dashboards">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.courses.edit', $course->id) }}" class="btn btn-sm btn-outline-primary" title="Edit Course">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger delete-course" data-id="{{ $course->id }}" title="Delete Course">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-book fa-3x text-muted mb-3"></i>
                <h4>No courses found</h4>
                
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.delete-course').forEach(button => {
        button.addEventListener('click', function() {
            const courseId = this.dataset.id;
            if (confirm('Are you sure you want to delete this course? This action cannot be undone.')) {
                fetch(`/admin/courses/${courseId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.message) {
                        showToast(data.message, 'success');
                        // Reload the page after a short delay
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred while deleting the course.', 'danger');
                });
            }
        });
    });
});
</script>
@endsection