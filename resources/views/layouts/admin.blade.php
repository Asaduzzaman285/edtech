<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Admin Panel - EdTech Platform')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Fabric.js for image annotation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.1/fabric.min.js"></script>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
    
    @yield('styles')
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <nav class="admin-sidebar">
            <div class="admin-sidebar-header">
                <h3>Admin Panel</h3>
            </div>
            <ul class="admin-sidebar-nav">
                <li class="admin-sidebar-item">
                    <a class="admin-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="admin-sidebar-item">
                    <a class="admin-sidebar-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}" href="{{ route('admin.courses.index') }}">
                        <i class="fas fa-book"></i> Courses
                    </a>
                </li>
                <li class="admin-sidebar-item">
                    <a class="admin-sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}">
                        <i class="fas fa-envelope"></i> Messages
                    </a>
                </li>
                <li class="admin-sidebar-item">
                    <a class="admin-sidebar-link {{ request()->routeIs('admin.enrollments.*') ? 'active' : '' }}" href="{{ route('admin.enrollments.index') }}">
                        <i class="fas fa-user-graduate"></i> Enrollments
                    </a>
                </li>
                <li class="admin-sidebar-item">
                    <a class="admin-sidebar-link {{ request()->routeIs('admin.dashboard.login-logs') ? 'active' : '' }}" href="{{ route('admin.dashboard.login-logs') }}">
                        <i class="fas fa-history"></i> Login Logs
                    </a>
                </li>
                <li class="admin-sidebar-item">
                    <a class="admin-sidebar-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}" href="{{ route('admin.courses.index') }}">
                        <i class="fas fa-file-alt"></i> Exams
                    </a>
                </li>
                <li class="admin-sidebar-item">
                    <a class="admin-sidebar-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}" href="{{ route('admin.courses.index') }}">
                        <i class="fas fa-chalkboard-teacher"></i> Classes
                    </a>
                </li>
                <li class="admin-sidebar-item">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="admin-sidebar-link w-100 text-start no-ajax">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
        
        <!-- Main Content -->
        <main class="admin-main">
            <nav class="admin-navbar">
                <h1 class="admin-page-title">@yield('page-title', 'Dashboard')</h1>
                <button class="theme-toggle" aria-label="Toggle dark mode">
                    <i class="fas fa-moon"></i>
                </button>
            </nav>
            
            <div class="admin-content">
                @yield('content')
            </div>
        </main>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="{{ asset('assets/js/admin.js') }}"></script>
    
    @yield('scripts')
</body>
</html>