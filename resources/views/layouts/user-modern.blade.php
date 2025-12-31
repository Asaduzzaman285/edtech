<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Student Dashboard - Saif Academy')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/user.css') }}" rel="stylesheet">
    
    @yield('styles')
</head>
<body>
    <div class="user-dashboard">
        <!-- Navbar -->
        <nav class="user-navbar">
            <div class="navbar-brand">
                <img src="{{ asset('Images/Logo-White.png') }}" alt="Saif Academy Logo" style="height: 40px; margin-right: 10px;">
                Saif Academy
            </div>
            <div class="d-flex align-items-center">
                <button class="theme-toggle me-3" aria-label="Toggle dark mode">
                    <i class="fas fa-moon"></i>
                </button>
                <form method="POST" action="{{ route('enrollment.dashboard.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </button>
                </form>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="user-content">
            @yield('content')
        </main>
    </div>
    
    <!-- Custom JS -->
    <script src="{{ asset('assets/js/user.js') }}"></script>
    
    @yield('scripts')
</body>
</html>