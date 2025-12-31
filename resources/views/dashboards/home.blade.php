@extends('layouts.admin')

@section('title', 'Course Dashboard')

@section('page-title', 'Course Dashboard')

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ensure the sidebar is visible
        var sidebar = document.querySelector('.sidebar');
        if (sidebar) {
            sidebar.classList.add('show');
            sidebar.classList.remove('collapse');
        }
    });
</script>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
            <h1 class="h2">Welcome, {{ $dashboard->username }}</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <form method="POST" action="{{ route('dashboard.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="fas fa-sign-out-alt me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $dashboard->course->title }}</h5>
            </div>
            <div class="card-body">
                <p>{{ $dashboard->course->description ?? 'No description available.' }}</p>
                
                @if($dashboard->course->price)
                    <p><strong>Price:</strong> ${{ $dashboard->course->price }}</p>
                @else
                    <p><strong>Price:</strong> Free</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Quick Stats</h5>
            </div>
            <div class="card-body">
                <p>Your dashboard for this course is ready to use.</p>
                <p>You can access course materials, videos, and assignments from the sidebar.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Recent Activity</h5>
            </div>
            <div class="card-body">
                <p>No recent activity.</p>
            </div>
        </div>
    </div>
</div>
@endsection