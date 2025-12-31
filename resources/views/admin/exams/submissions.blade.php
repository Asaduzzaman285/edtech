@extends('layouts.admin')

@section('title', 'Exam Submissions - Admin Panel')

@section('page-title', 'Submissions for "' . $exam->title . '"')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Exam Submissions</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($submissions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Enrollment ID</th>
                                    <th>Status</th>
                                    <th>Score</th>
                                    <th>Submitted At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submissions as $submission)
                                <tr>
                                    <td>{{ $submission->enrollment->father_name ?? 'N/A' }}</td>
                                    <td>{{ $submission->enrollment->enrollment_id }}</td>
                                    <td>
                                        @if($submission->status == 'submitted')
                                            <span class="badge bg-warning">Pending Evaluation</span>
                                        @else
                                            <span class="badge bg-success">Evaluated</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($submission->total_score !== null)
                                            {{ $submission->total_score }} / {{ $exam->total_marks }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ $submission->submitted_at ? $submission->submitted_at->format('M d, Y H:i') : 'N/A' }}</td>
                                    <td>
                                        @if($submission->status == 'submitted')
                                            <a href="{{ route('admin.exams.submissions.evaluate', [$course->id, $exam->id, $submission->id]) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i> Evaluate
                                            </a>
                                        @else
                                            <a href="{{ route('admin.exams.submissions.evaluate', [$course->id, $exam->id, $submission->id]) }}" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center">No submissions for this exam yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection