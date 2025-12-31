@extends('layouts.app')

@section('title', 'Admin Login - EdTech Platform')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6 d-none d-md-block p-0">
            <div class="bg-primary h-100 d-flex align-items-center justify-content-center">
                <div class="text-white text-center p-5">
                    <h1 class="display-4">EdTech Platform</h1>
                    <p class="lead">Admin Dashboard</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mx-auto">
            <div class="min-vh-100 d-flex align-items-center">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card shadow">
                                <div class="card-header text-center">
                                    <h3>Admin Login</h3>
                                </div>
                                <div class="card-body">
                                    <form id="loginForm">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" id="username" name="username" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" class="form-control" id="password" name="password" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100">Login</button>
                                    </form>
                                    <div id="formMessage" class="mt-3"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '{{ route("login.post") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                window.location.href = response.redirect;
            },
            error: function(xhr) {
                $('#formMessage').html('<div class="alert alert-danger">' + xhr.responseJSON.message + '</div>');
            }
        });
    });
});
</script>
@endsection