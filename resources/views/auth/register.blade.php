@extends('layouts.bootstrap')

@section('title', 'Register')

@section('content')
<div class="row justify-content-center align-items-center py-4">
    <div class="col-xl-8 col-lg-10">
        <!-- Animated Background Elements -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="
            background: linear-gradient(135deg, #6f9ed5 0%, #4c7ca9 100%);
            opacity: 0.03;
            z-index: -1;
        "></div>
        
        <div class="card shadow-lg border-0" style="
            border-radius: 20px;
            overflow: hidden;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        ">
            <!-- Beautiful Card Header -->
            <div class="card-header text-center py-3" style="
                background: linear-gradient(135deg, #6f9ed5 0%, #4c7ca9 100%);
                border: none;
                position: relative;
                overflow: hidden;
            ">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="
                    background: url('data:image/svg+xml,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 100 100\"><defs><pattern id=\"grid\" width=\"20\" height=\"20\" patternUnits=\"userSpaceOnUse\"><circle cx=\"10\" cy=\"10\" r=\"1\" fill=\"rgba(255,255,255,0.1)\"/></pattern></defs><rect width=\"100\" height=\"100\" fill=\"url(%23grid)\"/></svg>
                   </div>
                
                <div class="position-relative" style="z-index: 2;">
                    <div class="d-flex align-items-center justify-content-center">
                        <div style="
                            width: 50px;
                            height: 50px;
                            background: rgba(255, 255, 255, 0.2);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            border: 2px solid rgba(255, 255, 255, 0.3);
                            backdrop-filter: blur(10px);
                        ">
                            <i class="bi bi-person-plus-fill text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="ms-3 text-start">
                            <h4 class="mb-0 text-white fw-bold" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                                Register here:
                            </h4>
                            <p class="text-white-50 mb-0">Create your academic account</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-4">
                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf

                    <div class="row g-3">
                        <!-- Name Field -->
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold text-gray-700">
                                <i class="bi bi-person-circle me-2 text-primary"></i>Full Name
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-person text-muted"></i>
                                </span>
                                <input type="text" class="form-control @error('name') is-invalid @enderror border-start-0" 
                                       id="name" name="name" value="{{ old('name') }}" required autofocus
                                       placeholder="Enter your full name"
                                       style="border-radius: 0 10px 10px 0;">
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold text-gray-700">
                                <i class="bi bi-envelope me-2 text-primary"></i>Email Address
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-envelope-at text-muted"></i>
                                </span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror border-start-0" 
                                       id="email" name="email" value="{{ old('email') }}" required
                                       placeholder="your.email@university.edu"
                                       style="border-radius: 0 10px 10px 0;">
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Role Selection - Horizontal Layout -->
                    <div class="mt-4">
                        <label class="form-label fw-semibold text-gray-700 mb-3">
                            <i class="bi bi-person-badge me-2 text-primary"></i>I am a:
                        </label>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="role-card">
                                    <input class="form-check-input d-none" type="radio" name="role" id="role_teacher" 
                                           value="teacher" {{ old('role') == 'teacher' ? 'checked' : '' }} required>
                                    <label class="form-check-label role-label w-100 h-100" for="role_teacher">
                                        <div class="text-center p-2 rounded-3 border-2" style="
                                            border: 2px solid #e2e8f0;
                                            transition: all 0.3s ease;
                                            cursor: pointer;
                                            min-height: 80px;
                                        ">
                                            <i class="bi bi-person-badge fs-2 mb-1" style="
                                                color: #667eea;
                                                transition: all 0.3s ease;
                                            "></i>
                                            <div class="fw-semibold text-gray-700 small">Teacher</div>
                                            <small class="text-muted" style="font-size: 0.75rem;">Educator/Professor</small>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="role-card">
                                    <input class="form-check-input d-none" type="radio" name="role" id="role_student" 
                                           value="student" {{ old('role') == 'student' || !old('role') ? 'checked' : '' }} required>
                                    <label class="form-check-label role-label w-100 h-100" for="role_student">
                                        <div class="text-center p-2 rounded-3 border-2" style="
                                            border: 2px solid #e2e8f0;
                                            transition: all 0.3s ease;
                                            cursor: pointer;
                                            min-height: 80px;
                                        ">
                                            <i class="bi bi-mortarboard fs-2 mb-1" style="
                                                color: #4fd1c5;
                                                transition: all 0.3s ease;
                                            "></i>
                                            <div class="fw-semibold text-gray-700 small">Student</div>
                                            <small class="text-muted" style="font-size: 0.75rem;">Learner</small>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        @error('role')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mt-2">
                        <!-- Password Field -->
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold text-gray-700">
                                <i class="bi bi-shield-lock me-2 text-primary"></i>Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-key text-muted"></i>
                                </span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror border-start-0" 
                                       id="password" name="password" required
                                       placeholder="Create a strong password"
                                       style="border-radius: 0 10px 10px 0;">
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold text-gray-700">
                                <i class="bi bi-shield-check me-2 text-primary"></i>Confirm Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="bi bi-key-fill text-muted"></i>
                                </span>
                                <input type="password" class="form-control border-start-0" 
                                       id="password_confirmation" name="password_confirmation" required
                                       placeholder="Confirm your password"
                                       style="border-radius: 0 10px 10px 0;">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary fw-semibold py-2" style="
                            background: linear-gradient(135deg, #6f9ed5 0%, #4c7ca9 100%);
                            border: none;
                            border-radius: 10px;
                            transition: all 0.3s ease;
                            box-shadow: 0 4px 15px rgba(111, 158, 213, 0.4);
                        " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(111, 158, 213, 0.6)';" 
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(111, 158, 213, 0.4)';">
                            <i class="bi bi-person-plus-fill me-2"></i>Create Account
                        </button>
                        
                        <div class="text-center mt-2">
                            <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-muted fw-semibold" style="
                                transition: all 0.3s ease;
                                font-size: 0.9rem;
                            " onmouseover="this.style.color='#6f9ed5'; this.style.transform='translateX(5px)';" 
                            onmouseout="this.style.color='#6c757d'; this.style.transform='translateX(0)';">
                                <i class="bi bi-arrow-left me-1"></i>Already have an account? Login here
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.role-card input[type="radio"]:checked + label > div {
    border-color: #6f9ed5 !important;
    background: linear-gradient(135deg, rgba(111, 158, 213, 0.1) 0%, rgba(76, 124, 169, 0.1) 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(111, 158, 213, 0.15);
}

.role-card input[type="radio"]:checked + label > div i {
    transform: scale(1.1);
}

.role-label:hover > div {
    border-color: #6f9ed5 !important;
    transform: translateY(-1px);
}

.form-control:focus {
    border-color: #6f9ed5;
    box-shadow: 0 0 0 0.2rem rgba(111, 158, 213, 0.25);
}

.input-group-text {
    border-radius: 8px 0 0 8px !important;
    border-right: none;
}

/* Smooth animations */
.card {
    animation: slideUp 0.4s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Enhanced form validation styling */
.is-invalid {
    border-color: #e53e3e !important;
}

.invalid-feedback {
    color: #e53e3e;
    font-size: 0.8rem;
    margin-top: 0.25rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add interactive effects to role selection
    const roleCards = document.querySelectorAll('.role-card');
    
    roleCards.forEach(card => {
        card.addEventListener('click', function() {
            // Remove any existing animations
            roleCards.forEach(c => {
                c.querySelector('div').style.transform = 'translateY(0)';
            });
            
            // Add animation to selected card
            if (this.querySelector('input').checked) {
                this.querySelector('div').style.transform = 'translateY(-2px)';
            }
        });
    });
    
    // Add focus effects to form inputs
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-1px)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
        });
    });
});
</script>
@endsection