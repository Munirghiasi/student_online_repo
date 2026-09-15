@extends('layouts.bootstrap')

@section('title', 'Welcome - Student Online')

@section('content')
<!-- Hero Section with Gradient & Animation -->
<div class="row mb-5">
    <div class="col-12 text-center py-5 rounded" style="
        background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        position: relative;
        overflow: hidden;
    ">
        <!-- Animated background elements -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="
            background: url('data:image/svg+xml,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 100 100\"><defs><pattern id=\"grid\" width=\"10\" height=\"10\" patternUnits=\"userSpaceOnUse\"><path d=\"M 10 0 L 0 0 0 10\" fill=\"none\" stroke=\"rgba(255,255,255,0.1)\" stroke-width=\"0.5\"/></pattern></defs><rect width=\"100\" height=\"100\" fill=\"url(%23grid)\"/></svg>
            
        </div>
        
        <!-- Floating animation elements -->
        <div class="position-absolute" style="top: 20%; left: 10%; animation: float 6s ease-in-out infinite;">
            <i class="bi bi-journal-text text-white opacity-25" style="font-size: 3rem;"></i>
        </div>
        <div class="position-absolute" style="top: 60%; right: 15%; animation: float 8s ease-in-out infinite 1s;">
            <i class="bi bi-pencil-square text-white opacity-25" style="font-size: 2.5rem;"></i>
        </div>
        
        <div class="position-relative" style="z-index: 2;">
            <h1 class="display-4 mb-3 fw-bold text-white" style="text-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                <i class="bi bi-mortarboard-fill me-3" style="
                    background: linear-gradient(45deg, #ffffff, #e3f2fd);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                "></i>Student Online
            </h1>
            <p class="lead text-white mb-4 fs-5" style="text-shadow: 0 1px 3px rgba(0,0,0,0.3);">
                Academic Project Management System for Kabul University
            </p>
            <div class="mt-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg me-3 px-4 py-3 fw-semibold" style="
                        border-radius: 8px;
                        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
                        transition: all 0.3s ease;
                        border: none;
                    " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.25)';" 
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.2)';">
                        <i class="bi bi-speedometer2 me-2"></i>Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg me-3 px-4 py-3 fw-semibold" style="
                        border-radius: 8px;
                        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
                        transition: all 0.3s ease;
                        border: none;
                    " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(0,0,0,0.25)';" 
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.2)';">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4 py-3 fw-semibold" style="
                        border-radius: 8px;
                        border-width: 2px;
                        transition: all 0.3s ease;
                    " onmouseover="this.style.backgroundColor='rgba(255,255,255,0.15)'; this.style.transform='translateY(-2px)';" 
                    onmouseout="this.style.backgroundColor='transparent'; this.style.transform='translateY(0)';">
                        <i class="bi bi-person-plus me-2"></i>Register
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- Features Section with Enhanced Cards -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="text-center mb-5 fw-bold" style="color: #2c3e50; position: relative;">
            Features
            <div class="mx-auto mt-2" style="width: 60px; height: 3px; background: linear-gradient(90deg, #2c3e50, #3498db);"></div>
        </h2>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-0" style="
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            overflow: hidden;
        " onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.12)';" 
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';">
            <div class="card-body text-center p-4">
                <div class="mb-4" style="
                    background: linear-gradient(135deg, #2c3e50, #3498db);
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto;
                ">
                    <i class="bi bi-person-badge text-white" style="font-size: 2rem;"></i>
                </div>
                <h5 class="card-title fw-bold mb-3" style="color: #2c3e50;">For Teachers</h5>
                <p class="card-text text-muted">
                    Create and manage projects, view student submissions, grade assignments, and provide feedback.
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-0" style="
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            overflow: hidden;
        " onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.12)';" 
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';">
            <div class="card-body text-center p-4">
                <div class="mb-4" style="
                    background: linear-gradient(135deg, #27ae60, #2ecc71);
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto;
                ">
                    <i class="bi bi-mortarboard text-white" style="font-size: 2rem;"></i>
                </div>
                <h5 class="card-title fw-bold mb-3" style="color: #2c3e50;">For Students</h5>
                <p class="card-text text-muted">
                    View available projects, submit your work before deadlines, and check grades and feedback.
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-0" style="
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            overflow: hidden;
        " onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 15px 35px rgba(0,0,0,0.12)';" 
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.08)';">
            <div class="card-body text-center p-4">
                <div class="mb-4" style="
                    background: linear-gradient(135deg, #e74c3c, #e67e22);
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin: 0 auto;
                ">
                    <i class="bi bi-shield-check text-white" style="font-size: 2rem;"></i>
                </div>
                <h5 class="card-title fw-bold mb-3" style="color: #2c3e50;">For Admins</h5>
                <p class="card-text text-muted">
                    Manage all users, projects, and submissions. Monitor system activity and generate reports.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- How It Works with Enhanced Design -->
<div class="row mb-5">
    <div class="col-12">
        <h2 class="text-center mb-5 fw-bold" style="color: #2c3e50; position: relative;">
            How It Works
            <div class="mx-auto mt-2" style="width: 60px; height: 3px; background: linear-gradient(90deg, #2c3e50, #3498db);"></div>
        </h2>
        <div class="row position-relative">
            <!-- Connecting line - Positioned lower -->
            <div class="position-absolute top-0 start-0 w-100 h-100 d-none d-md-flex align-items-center justify-content-center" style="padding-top: 45px;">
                <div style="
                    width: 80%;
                    height: 3px;
                    background: linear-gradient(90deg, #2c3e50, #27ae60, #e74c3c, #e67e22);
                    opacity: 0.2;
                    border-radius: 3px;
                "></div>
            </div>
            
            <div class="col-md-3 text-center mb-4 position-relative">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle text-white fw-bold position-relative" style="
                    width: 70px;
                    height: 70px;
                    background: linear-gradient(135deg, #2c3e50, #3498db);
                    box-shadow: 0 5px 15px rgba(44, 62, 80, 0.4);
                    font-size: 1.5rem;
                    z-index: 2;
                ">1</div>
                <h5 class="fw-semibold mb-2" style="color: #2c3e50;">Register</h5>
                <p class="text-muted">Create your account as a teacher or student</p>
            </div>
            <div class="col-md-3 text-center mb-4 position-relative">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle text-white fw-bold position-relative" style="
                    width: 70px;
                    height: 70px;
                    background: linear-gradient(135deg, #27ae60, #2ecc71);
                    box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
                    font-size: 1.5rem;
                    z-index: 2;
                ">2</div>
                <h5 class="fw-semibold mb-2" style="color: #2c3e50;">Projects</h5>
                <p class="text-muted">Teachers create projects, students view them</p>
            </div>
            <div class="col-md-3 text-center mb-4 position-relative">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle text-white fw-bold position-relative" style="
                    width: 70px;
                    height: 70px;
                    background: linear-gradient(135deg, #e74c3c, #e67e22);
                    box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
                    font-size: 1.5rem;
                    z-index: 2;
                ">3</div>
                <h5 class="fw-semibold mb-2" style="color: #2c3e50;">Submit</h5>
                <p class="text-muted">Students submit their work before deadlines</p>
            </div>
            <div class="col-md-3 text-center mb-4 position-relative">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle text-white fw-bold position-relative" style="
                    width: 70px;
                    height: 70px;
                    background: linear-gradient(135deg, #f39c12, #d35400);
                    box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
                    font-size: 1.5rem;
                    z-index: 2;
                ">4</div>
                <h5 class="fw-semibold mb-2" style="color: #2c3e50;">Grade</h5>
                <p class="text-muted">Teachers grade and provide feedback</p>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
    100% { transform: translateY(0px); }
}

/* Smooth scrolling for the entire page */
html {
    scroll-behavior: smooth;
}

/* Custom styling for better text rendering */
body {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}
</style>

<!-- Navbar Color Compatibility Note -->
<!-- 
For best results with the new color scheme, ensure your navbar uses one of these colors:
- Primary: #2c3e50 (Dark blue)
- Secondary: #3498db (Blue)
- Success: #27ae60 (Green)
- Warning: #f39c12 (Orange)
- Danger: #e74c3c (Red)
-->
@endsection