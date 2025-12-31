@extends('layouts.admin')

@section('title', 'Dashboard Login Logs - Admin Panel')

@section('page-title', 'Dashboard Login Logs')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">All Dashboard Login Logs</h5>
            </div>
            <div class="card-body">
                @if($logins->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Course</th>
                                    <th>Login Time</th>
                                    <th>IP Address</th>
                                    <th>Device Info</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logins as $login)
                                <tr>
                                    <td>{{ $login->id }}</td>
                                    <td>{{ $login->courseUserDashboard->username }}</td>
                                    <td>{{ $login->courseUserDashboard->course->title }}</td>
                                    <td>{{ $login->login_time ? $login->login_time->format('M d, Y H:i') : 'N/A' }}</td>
                                    <td>{{ $login->ip_address ?? 'N/A' }}</td>
                                    <td>{{ Str::limit($login->device_info ?? 'N/A', 50) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center">No dashboard login logs found.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection