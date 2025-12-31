@extends('layouts.app')

@section('title', 'Enrollment Login')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    <h4>Enrollment Dashboard Access</h4>
                </div>
                <div class="card-body">
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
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

                    <form method="POST" action="{{ route('enrollment.login.submit') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="enrollment_id" class="form-label">Enrollment ID</label>
                            <input type="text" class="form-control" id="enrollment_id" name="enrollment_id" value="{{ old('enrollment_id') }}" placeholder="Enter your Enrollment ID (e.g. ENR-2025-XXXXXX)" required>
                            <div class="form-text">Your Enrollment ID was provided when you enrolled in a course.</div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Access Dashboard</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="btn btn-link">← Back to Home</a>
            </div>
        </div>
    </div>
</div>
@endsection