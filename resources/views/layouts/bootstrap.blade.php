<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Student Online') }} - @yield('title', 'Dashboard')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        /* Custom CSS for enhanced design */
        nav{z-index: 1000 !important;
            margin-bottom: 3em}
        .navbar-custom {
            background: linear-gradient(135deg, #6f9ed5 0%, #4c7ca9 100%) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border-bottom: none;
        }
        
        .nav-link-custom {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            margin: 0 0.2rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }
        
        .nav-link-custom:hover,
        .nav-link-custom:focus {
            color: white !important;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .nav-link-custom.active {
            color: white !important;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        
        .navbar-brand-custom {
            color: white !important;
            font-weight: 700;
            font-size: 1.5rem;
            padding: 0.5rem 0;
            transition: all 0.3s ease;
        }
        
        .navbar-brand-custom:hover {
            transform: scale(1.05);
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }
        
        .dropdown-menu-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .dropdown-item-custom {
            padding: 0.75rem 1rem;
            color: #2d3748;
            font-weight: 500;
            transition: all 0.2s ease;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .dropdown-item-custom:hover {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            transform: translateX(5px);
            margin: 0 4px;
            border-radius: 8px;
        }
        
        .dropdown-item-custom:last-child {
            border-bottom: none;
        }
        
        .dropdown-item-custom.logout:hover {
            background: linear-gradient(135deg, #e53e3e, #c53030);
        }
        
        .alert-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border-left: 4px solid;
        }
        
        .alert-success {
            background: rgba(72, 187, 120, 0.1);
            border-left-color: #48bb78;
        }
        
        .alert-danger {
            background: rgba(245, 101, 101, 0.1);
            border-left-color: #f56565;
        }
        
        .alert-info {
            background: rgba(66, 153, 225, 0.1);
            border-left-color: #4299e1;
        }
        
        .navbar-toggler-custom {
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.25rem 0.5rem;
        }
        
        .navbar-toggler-custom:focus {
            box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.25);
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        main {
            animation: fadeIn 0.5s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .user-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #ffd89b, #19547b);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 0.875rem;
            margin-right: 0.5rem;
        }

        .btn-soft-danger {
            background: linear-gradient(135deg, rgba(229, 62, 62, 0.15), rgba(229, 62, 62, 0.35));
            border: 1px solid rgba(229, 62, 62, 0.45);
            color: #a4161a;
            border-radius: 999px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 18px rgba(229, 62, 62, 0.15);
        }

        .btn-soft-danger:hover,
        .btn-soft-danger:focus {
            background: linear-gradient(135deg, rgba(229, 62, 62, 0.9), rgba(197, 48, 48, 0.95));
            color: #fff;
            border-color: transparent;
            box-shadow: 0 10px 24px rgba(229, 62, 62, 0.35);
            transform: translateY(-1px);
        }

        .btn-soft-danger:active {
            transform: translateY(0);
            box-shadow: 0 6px 16px rgba(229, 62, 62, 0.25);
        }

        .btn-soft-danger i {
            font-size: 1.1rem;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-light">
    <!-- Enhanced Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand navbar-brand-custom" href="{{ route('dashboard') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>Student Online
            </a>
            <button class="navbar-toggler navbar-toggler-custom" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    @auth
                        @if(auth()->user()->isTeacher() || auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link nav-link-custom {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">
                                    <i class="bi bi-folder me-1"></i>Projects
                                </a>
                            </li>
                            @if(auth()->user()->isTeacher())
                                <li class="nav-item">
                                    <a class="nav-link nav-link-custom {{ request()->routeIs('teacher.announcements.*') ? 'active' : '' }}" href="{{ route('teacher.announcements.index') }}">
                                        <i class="bi bi-megaphone me-1"></i>Announcements
                                    </a>
                                </li>
                            @endif
                        @endif
                        @if(auth()->user()->isStudent())
                            <li class="nav-item">
                                <a class="nav-link nav-link-custom {{ request()->routeIs('projects.*') ? 'active' : '' }}" href="{{ route('projects.index') }}">
                                    <i class="bi bi-folder me-1"></i>My Projects
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom {{ request()->routeIs('submissions.*') ? 'active' : '' }}" href="{{ route('submissions.index') }}">
                                <i class="bi bi-file-earmark-arrow-up me-1"></i>Submissions
                            </a>
                        </li>
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link nav-link-custom {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.index') }}">
                                    <i class="bi bi-shield-check me-1"></i>Admin Panel
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav">
                    @auth
                        <!-- Dark Mode Toggle -->
                        <li class="nav-item me-2">
                            <button class="btn btn-outline-light btn-sm mt-1" id="darkModeToggle" title="Toggle Dark Mode">
                                <i class="bi bi-moon-fill" id="darkModeIcon"></i>
                            </button>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle nav-link-custom" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <div class="user-avatar">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-custom dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item dropdown-item-custom" href="{{ route('profile.edit') }}">
                                        <i class="bi bi-person me-2"></i>Profile
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item dropdown-item-custom logout w-100 text-start">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom" href="{{ route('register') }}">
                                <i class="bi bi-person-plus me-1"></i>Register
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container-fluid py-4">
        <!-- Enhanced Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info alert-custom alert-dismissible fade show" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i><strong>Info:</strong> {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @php
            $previousUrl = url()->previous();
            $backTarget = $previousUrl && $previousUrl !== url()->current()
                ? $previousUrl
                : (auth()->check() ? route('dashboard') : url('/'));
        @endphp

        @if(!request()->is('/') && !request()->routeIs('dashboard'))
            <div class="mb-4">
                <a href="{{ $backTarget }}" class="btn btn-soft-danger d-inline-flex align-items-center gap-2 px-4 py-2">
                    <i class="bi bi-arrow-left-circle-fill"></i>
                    <span>Back</span>
                </a>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js for data visualization -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
    <!-- Toast Notification Container -->
    <div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index: 11;"></div>
    
    <script>
        // Add some interactive enhancements
        document.addEventListener('DOMContentLoaded', function() {
            // Add smooth scrolling
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.querySelector(this.getAttribute('href')).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
            
            // Enhance dropdown interactions
            const dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('show.bs.dropdown', function () {
                    this.querySelector('.dropdown-menu').style.opacity = '0';
                    this.querySelector('.dropdown-menu').style.transform = 'translateY(-10px)';
                });
                
                dropdown.addEventListener('shown.bs.dropdown', function () {
                    this.querySelector('.dropdown-menu').style.opacity = '1';
                    this.querySelector('.dropdown-menu').style.transform = 'translateY(0)';
                    this.querySelector('.dropdown-menu').style.transition = 'all 0.3s ease';
                });
            });
            
            // Dark Mode Toggle
            const darkModeToggle = document.getElementById('darkModeToggle');
            const darkModeIcon = document.getElementById('darkModeIcon');
            const isDarkMode = localStorage.getItem('darkMode') === 'true';
            
            function applyDarkMode(isDark) {
                if (isDark) {
                    document.body.classList.add('dark-mode');
                    darkModeIcon.className = 'bi bi-sun-fill';
                    localStorage.setItem('darkMode', 'true');
                } else {
                    document.body.classList.remove('dark-mode');
                    darkModeIcon.className = 'bi bi-moon-fill';
                    localStorage.setItem('darkMode', 'false');
                }
            }
            
            if (isDarkMode) {
                applyDarkMode(true);
            }
            
            darkModeToggle.addEventListener('click', function() {
                const isDark = document.body.classList.contains('dark-mode');
                applyDarkMode(!isDark);
            });
            
            // Toast Notification Function
            window.showToast = function(message, type = 'success') {
                const toast = document.createElement('div');
                toast.className = `alert alert-${type} alert-dismissible fade show`;
                toast.setAttribute('role', 'alert');
                toast.innerHTML = `
                    <i class="bi bi-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle'}-fill me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.getElementById('toast-container').appendChild(toast);
                
                // Auto remove after 5 seconds
                setTimeout(() => {
                    toast.remove();
                }, 5000);
            };
        });
    </script>
    
    <style>
        /* Dark Mode Styles */
        body.dark-mode {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #e0e0e0;
        }
        
        body.dark-mode .card {
            background-color: #2d3748;
            color: #e0e0e0;
            border-color: #4a5568;
        }
        
        body.dark-mode .card-header {
            background-color: #2d3748 !important;
            border-color: #4a5568;
        }
        
        body.dark-mode .navbar-custom {
            background: linear-gradient(135deg, #1f2937 0%, #0f172a 100%) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45);
        }

        body.dark-mode .nav-link-custom {
            color: rgba(255, 255, 255, 0.85) !important;
        }

        body.dark-mode .nav-link-custom.active,
        body.dark-mode .nav-link-custom:hover,
        body.dark-mode .nav-link-custom:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.25);
            color: #fff !important;
        }

        body.dark-mode .dropdown-menu-custom {
            background: rgba(30, 41, 59, 0.95);
            border-color: rgba(148, 163, 184, 0.2);
        }

        body.dark-mode .dropdown-item-custom {
            color: #e2e8f0;
            border-bottom: 1px solid rgba(148, 163, 184, 0.15);
        }

        body.dark-mode .dropdown-item-custom:hover {
            color: #fff;
        }

        body.dark-mode .table {
            color: #e0e0e0;
        }
        
        body.dark-mode .table thead,
        body.dark-mode .table thead tr {
            background-color: #111827 !important;
            color: #e2e8f0;
        }

        body.dark-mode .table-hover tbody tr:hover {
            background-color: #374151;
        }
        
        body.dark-mode .form-control,
        body.dark-mode .form-select {
            background-color: #374151;
            border-color: #4a5568;
            color: #e0e0e0;
        }
        
        body.dark-mode .text-muted {
            color: #a0a0a0 !important;
        }
        
        body.dark-mode .bg-light {
            background-color: #374151 !important;
        }

        body.dark-mode .alert {
            background-color: rgba(15, 23, 42, 0.9);
            color: #e2e8f0;
            border-color: rgba(148, 163, 184, 0.25);
        }

        body.dark-mode .btn-soft-danger {
            background: linear-gradient(135deg, rgba(229, 62, 62, 0.35), rgba(229, 62, 62, 0.55));
            color: #fff;
            border-color: rgba(229, 62, 62, 0.65);
        }

        body.dark-mode .btn-soft-danger:hover,
        body.dark-mode .btn-soft-danger:focus {
            background: linear-gradient(135deg, rgba(229, 62, 62, 0.95), rgba(197, 48, 48, 1));
            border-color: rgba(229, 62, 62, 0.95);
        }

        body.dark-mode .form-control,
        body.dark-mode .form-select {
            color: #f7fafc;
        }

        body.dark-mode .form-control:focus,
        body.dark-mode .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.25);
        }

        body.dark-mode .btn-outline-primary,
        body.dark-mode .btn-outline-success,
        body.dark-mode .btn-outline-secondary,
        body.dark-mode .btn-outline-info,
        body.dark-mode .btn-outline-warning {
            color: #e2e8f0;
            border-color: rgba(148, 163, 184, 0.5);
        }

        body.dark-mode .btn-outline-primary:hover,
        body.dark-mode .btn-outline-success:hover,
        body.dark-mode .btn-outline-secondary:hover,
        body.dark-mode .btn-outline-info:hover,
        body.dark-mode .btn-outline-warning:hover {
            border-color: transparent;
            color: #0f172a;
        }

        body.dark-mode .modal-content,
        body.dark-mode .list-group-item {
            background-color: #1f2937;
            color: #e2e8f0;
            border-color: #374151;
        }

        body.dark-mode .progress {
            background-color: #1f2937;
        }

        body.dark-mode a {
            color: #60a5fa;
        }

        body.dark-mode a:hover {
            color: #93c5fd;
        }
    </style>
    
    @stack('scripts')
</body>
</html>