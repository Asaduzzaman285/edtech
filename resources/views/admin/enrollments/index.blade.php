@extends('layouts.admin')

@section('title', 'Course Enrollments - Admin Panel')

@section('page-title', 'Course Enrollments')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">All Course Enrollments</h5>
            </div>
            <div class="card-body">
                @if($enrollments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Enrollment ID</th>
                                    <th>Course</th>
                                    <th>Student</th>
                                    <th>Parent Info</th>
                                    <th>School Info</th>
                                    <th>Payment</th>
                                    <th>Dashboard Access</th>
                                    <th>Enrolled At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enrollments as $enrollment)
                                <tr>
                                    <td>{{ $enrollment->id }}</td>
                                    <td>{{ $enrollment->enrollment_id }}</td>
                                    <td>{{ $enrollment->course->title }}</td>
                                    <td>
                                        @if($enrollment->father_name || $enrollment->mother_name)
                                            {{ $enrollment->father_name }} / {{ $enrollment->mother_name }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        @if($enrollment->parent_phone)
                                            <strong>Phone:</strong> {{ $enrollment->parent_phone }}<br>
                                        @endif
                                        @if($enrollment->personal_phone)
                                            <strong>Personal:</strong> {{ $enrollment->personal_phone }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($enrollment->school_name)
                                            <strong>School:</strong> {{ $enrollment->school_name }}<br>
                                        @endif
                                        @if($enrollment->roll_number)
                                            <strong>Roll:</strong> {{ $enrollment->roll_number }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($enrollment->payment_method)
                                            <strong>Method:</strong> {{ $enrollment->payment_method }}<br>
                                        @endif
                                        @if($enrollment->payment_number)
                                            <strong>Number:</strong> {{ $enrollment->payment_number }}<br>
                                        @endif
                                        @if($enrollment->transaction_id)
                                            <strong>Txn ID:</strong> {{ $enrollment->transaction_id }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($enrollment->dashboard && $enrollment->dashboard->login_link)
                                            <a href="{{ route('enrollment.dashboard.login.form', ['login_link' => $enrollment->dashboard->login_link]) }}" target="_blank" class="btn btn-sm btn-outline-primary">Access Dashboard</a>
                                        @else
                                            <span class="text-muted">No dashboard</span>
                                        @endif
                                    </td>
                                    <td>{{ $enrollment->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center">No course enrollments found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection