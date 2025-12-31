@extends('layouts.admin')

@section('title', 'Dashboard User Details - Admin Panel')

@section('page-title', 'Dashboard User Details')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">User: {{ $dashboard->username }}</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Basic Information</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>ID:</strong></td>
                                <td>{{ $dashboard->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Username:</strong></td>
                                <td>{{ $dashboard->username }}</td>
                            </tr>
                            <tr>
                                <td><strong>Course:</strong></td>
                                <td>{{ $dashboard->course->title }}</td>
                            </tr>
                            <tr>
                                <td><strong>Login Link:</strong></td>
                                <td>
                                    <a href="{{ route('dashboard.login.form', $dashboard->login_link) }}" target="_blank">
                                        {{ route('dashboard.login.form', $dashboard->login_link) }}
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Created At:</strong></td>
                                <td>{{ $dashboard->created_at ? \Carbon\Carbon::parse($dashboard->created_at)->format('M d, Y H:i') : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Updated At:</strong></td>
                                <td>{{ $dashboard->updated_at ? \Carbon\Carbon::parse($dashboard->updated_at)->format('M d, Y H:i') : 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Login History</h6>
                        @if($dashboard->loginLogs->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Login Time</th>
                                            <th>IP Address</th>
                                            <th>Device Info</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($dashboard->loginLogs as $log)
                                        <tr>
                                            <td>{{ $log->login_time ? \Carbon\Carbon::parse($log->login_time)->format('M d, Y H:i') : 'N/A' }}</td>
                                            <td>{{ $log->ip_address ?? 'N/A' }}</td>
                                            <td>{{ $log->device_info ?? 'N/A' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p>No login history available.</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.course.dashboards', $dashboard->course_id) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboards
                </a>
            </div>
        </div>
    </div>
</div>
@endsection