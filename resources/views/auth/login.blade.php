@extends('layouts.bootstrap')

@section('title', 'Login')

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
                    background: url('data:image/svg+xml,<svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 100 100\"><defs><pattern id=\"grid\" width=\"20\" height=\"20\" patternUnits=\"userSpaceOnUse\"><circle cx=\"10\" cy=\"10\" r=\"1\" fill=\"rgba(255,255,255,0.1)\"/></pattern></defs><rect width=\"100\" height=\"100\" fill=\"url(%23grid)\"/></svg></div>
                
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
                            <i class="bi bi-box-arrow-in-right text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <div class="ms-3 text-start">
                            <h4 class="mb-0 text-white fw-bold" style="text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                                Welcome Back!
                            </h4>
                            <p class="text-white-50 mb-0">Sign in to your academic account</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf

                    <!-- Email Field with Enhanced Icon -->
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold text-gray-700">
                            <i class="bi bi-envelope me-2 text-primary"></i>Email Address
                        </label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-end-0 py-3">
                                <i class="bi bi-envelope-at text-muted"></i>
                            </span>
                            <input type="email" class="form-control @error('email') is-invalid @enderror border-start-0 py-3" 
                                   id="email" name="email" value="{{ old('email') }}" required autofocus
                                   placeholder="your.email@university.edu"
                                   style="border-radius: 0 10px 10px 0; border-left: none;">
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password Field with Enhanced Icon -->
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold text-gray-700">
                            <i class="bi bi-shield-lock me-2 text-primary"></i>Password
                        </label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-end-0 py-3">
                                <i class="bi bi-key text-muted"></i>
                            </span>
                            <input type="password" class="form-control @error('password') is-invalid @enderror border-start-0 py-3" 
                                   id="password" name="password" required
                                   placeholder="Enter your password"
                                   style="border-radius: 0; border-left: none; border-right: none;">
                            <button type="button" class="btn btn-outline-secondary border py-3 px-3 password-toggle" 
                                    onclick="togglePassword('password', this)"
                                    style="border-radius: 0 10px 10px 0; border-left: none; transition: all 0.3s ease;">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="row align-items-center mb-4">
                        <div class="col-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember" style="
                                    border: 2px solid #dee2e6;
                                    border-radius: 4px;
                                ">
                                <label class="form-check-label fw-semibold text-gray-700" for="remember">
                                    Remember me
                                </label>
                            </div>
                        </div>
                        <div class="col-6 text-end">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="btn btn-link text-decoration-none text-primary fw-semibold p-0" style="
                                    transition: all 0.3s ease;
                                    font-size: 0.9rem;
                                " onmouseover="this.style.transform='translateX(2px)';" 
                                onmouseout="this.style.transform='translateX(0)';">
                                    <i class="bi bi-key me-1"></i>Forgot password?
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-primary fw-semibold py-3" style="
                            background: linear-gradient(135deg, #6f9ed5 0%, #4c7ca9 100%);
                            border: none;
                            border-radius: 10px;
                            transition: all 0.3s ease;
                            box-shadow: 0 4px 15px rgba(111, 158, 213, 0.4);
                        " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(111, 158, 213, 0.6)';" 
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(111, 158, 213, 0.4)';">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </button>
                        
                        <div class="text-center">
                            <a href="{{ route('register') }}" class="btn btn-link text-decoration-none text-muted fw-semibold" style="
                                transition: all 0.3s ease;
                            " onmouseover="this.style.color='#6f9ed5'; this.style.transform='translateX(5px)';" 
                            onmouseout="this.style.color='#6c757d'; this.style.transform='translateX(0)';">
                                <i class="bi bi-person-plus me-2"></i>Don't have an account? Register here
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.form-control:focus {
    border-color: #6f9ed5;
    box-shadow: 0 0 0 0.2rem rgba(111, 158, 213, 0.25);
}

.input-group-text {
    border-radius: 10px 0 0 10px !important;
    border-right: none;
    background: #f8fafc !important;
    border-color: #e2e8f0 !important;
}

/* Improved Password Toggle Button */
.password-toggle {
    background: #f8fafc !important;
    border-color: #e2e8f0 !important;
    color: #6c757d !important;
    transition: all 0.3s ease !important;
}

.password-toggle:hover {
    background: #e9ecef !important;
    border-color: #ced4da !important;
    color: #495057 !important;
    transform: scale(1.05);
}

.password-toggle:active {
    transform: scale(0.95);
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
    box-shadow: 0 0 0 0.2rem rgba(229, 62, 62, 0.25) !important;
}

.invalid-feedback {
    color: #e53e3e;
    font-size: 0.875rem;
    margin-top: 0.25rem;
}

/* Checkbox styling */
.form-check-input:checked {
    background-color: #6f9ed5;
    border-color: #6f9ed5;
}

.form-check-input:focus {
    border-color: #6f9ed5;
    box-shadow: 0 0 0 0.2rem rgba(111, 158, 213, 0.25);
}

/* Consistent input heights */
.input-group-lg .form-control,
.input-group-lg .input-group-text,
.input-group-lg .btn {
    height: 50px;
    padding-top: 0.75rem;
    padding-bottom: 0.75rem;
}
</style>

<script>
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
        button.classList.add('active');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
        button.classList.remove('active');
    }
    
    // Add click animation
    button.style.transform = 'scale(0.95)';
    setTimeout(() => {
        button.style.transform = 'scale(1)';
    }, 150);
}

document.addEventListener('DOMContentLoaded', function() {
    // Add focus effects to form inputs
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
            this.parentElement.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.1)';
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
            this.parentElement.style.boxShadow = 'none';
        });
    });

    // Add hover effects to password toggle
    const passwordToggle = document.querySelector('.password-toggle');
    if (passwordToggle) {
        passwordToggle.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 2px 8px rgba(0, 0, 0, 0.15)';
        });
        
        passwordToggle.addEventListener('mouseleave', function() {
            this.style.boxShadow = 'none';
        });
    }

    // Add remember me checkbox animation
    const rememberCheckbox = document.getElementById('remember');
    if (rememberCheckbox) {
        rememberCheckbox.addEventListener('change', function() {
            if (this.checked) {
                this.parentElement.style.transform = 'scale(1.02)';
                setTimeout(() => {
                    this.parentElement.style.transform = 'scale(1)';
                }, 150);
            }
        });
    }
});
</script>
@endsection