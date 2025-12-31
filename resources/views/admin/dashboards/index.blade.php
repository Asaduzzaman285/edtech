@extends('layouts.admin')

@section('title', 'Course Dashboards - Admin Panel')

@section('page-title', 'Course Dashboards')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Dashboards for "{{ $course->title }}"</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($dashboards->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Login Link</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dashboards as $dashboard)
                                <tr>
                                    <td>{{ $dashboard->id }}</td>
                                    <td>{{ $dashboard->username }}</td>
                                    <td>
                                        <a href="{{ route('enrollment.dashboard.login.form', $dashboard->login_link) }}" target="_blank">
                                            {{ route('enrollment.dashboard.login.form', $dashboard->login_link) }}
                                        </a>
                                    </td>
                                    <td>{{ $dashboard->created_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('admin.dashboard-users.show', $dashboard->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center">No dashboard users created for this course yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection