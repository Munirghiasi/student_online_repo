<section>
    <header class="mb-6">
        <div class="d-flex align-items-center mb-3">
            <div class="me-3">
                <div style="
                    width: 50px;
                    height: 50px;
                    background: linear-gradient(135deg, #4fd1c5, #38b2ac);
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                ">
                    <i class="bi bi-shield-lock text-white" style="font-size: 1.3rem;"></i>
                </div>
            </div>
            <div>
                <h2 class="fw-bold mb-1" style="color: #2d3748; font-size: 1.5rem;">
                    {{ __('Update Password') }}
                </h2>
                <p class="text-muted mb-0">
                    {{ __('Ensure your account is using a long, random password to stay secure.') }}
                </p>
            </div>
        </div>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6" id="passwordUpdateForm">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div class="mb-4">
            <label for="update_password_current_password" class="form-label fw-semibold text-gray-700 mb-3">
                <i class="bi bi-key me-2 text-primary"></i>{{ __('Current Password') }}
            </label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-lock text-muted"></i>
                </span>
                <input type="password" 
                       id="update_password_current_password" 
                       name="current_password" 
                       class="form-control @error('current_password', 'updatePassword') is-invalid @enderror border-start-0" 
                       autocomplete="current-password"
                       placeholder="Enter your current password"
                       style="border-radius: 0 12px 12px 0; border-left: none;">
                <button type="button" class="btn btn-outline-secondary border-start-0" onclick="togglePassword('update_password_current_password', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            @error('current_password', 'updatePassword')
                <div class="invalid-feedback d-block mt-2">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <!-- New Password -->
        <div class="mb-4">
            <label for="update_password_password" class="form-label fw-semibold text-gray-700 mb-3">
                <i class="bi bi-shield-plus me-2 text-primary"></i>{{ __('New Password') }}
            </label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-key-fill text-muted"></i>
                </span>
                <input type="password" 
                       id="update_password_password" 
                       name="password" 
                       class="form-control @error('password', 'updatePassword') is-invalid @enderror border-start-0" 
                       autocomplete="new-password"
                       placeholder="Create a strong new password"
                       style="border-radius: 0 12px 12px 0; border-left: none;"
                       oninput="checkPasswordStrength(this.value)">
                <button type="button" class="btn btn-outline-secondary border-start-0" onclick="togglePassword('update_password_password', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            
            <!-- Password Strength Meter -->
            <div class="mt-3" id="passwordStrengthContainer" style="display: none;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-muted">Password Strength:</small>
                    <small class="fw-semibold" id="passwordStrengthText">Weak</small>
                </div>
                <div class="progress" style="height: 6px; border-radius: 3px;">
                    <div id="passwordStrengthBar" class="progress-bar" style="
                        width: 0%; 
                        border-radius: 3px;
                        transition: all 0.3s ease;
                    "></div>
                </div>
                <div class="mt-2">
                    <small class="text-muted" id="passwordTips"></small>
                </div>
            </div>
            
            @error('password', 'updatePassword')
                <div class="invalid-feedback d-block mt-2">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="update_password_password_confirmation" class="form-label fw-semibold text-gray-700 mb-3">
                <i class="bi bi-shield-check me-2 text-primary"></i>{{ __('Confirm Password') }}
            </label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-check-circle text-muted"></i>
                </span>
                <input type="password" 
                       id="update_password_password_confirmation" 
                       name="password_confirmation" 
                       class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror border-start-0" 
                       autocomplete="new-password"
                       placeholder="Confirm your new password"
                       style="border-radius: 0 12px 12px 0; border-left: none;"
                       oninput="checkPasswordMatch()">
                <button type="button" class="btn btn-outline-secondary border-start-0" onclick="togglePassword('update_password_password_confirmation', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
            <div class="mt-2" id="passwordMatchIndicator" style="display: none;">
                <small class="fw-semibold" id="passwordMatchText"></small>
            </div>
            @error('password_confirmation', 'updatePassword')
                <div class="invalid-feedback d-block mt-2">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <!-- Action Buttons -->
        <div class="d-flex align-items-center gap-3 mt-6 pt-4 border-top">
            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" style="
                background: linear-gradient(135deg, #4fd1c5 0%, #38b2ac 100%);
                border: none;
                border-radius: 12px;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(79, 209, 197, 0.4);
            " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(79, 209, 197, 0.6)';" 
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(79, 209, 197, 0.4)';">
                <i class="bi bi-key me-2"></i>{{ __('Update Password') }}
            </button>

            <!-- Success Message -->
            @if (session('status') === 'password-updated')
                <div
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="alert alert-success border-0 d-flex align-items-center py-2 px-3" style="
                        background: rgba(72, 187, 120, 0.1);
                        border-left: 4px solid #48bb78;
                        border-radius: 8px;
                        animation: slideInRight 0.5s ease-out;
                    "
                >
                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                    <span class="text-success fw-semibold">{{ __('Password updated successfully!') }}</span>
                </div>
            @endif
        </div>
    </form>
</section>

<style>
.form-control:focus {
    border-color: #4fd1c5 !important;
    box-shadow: 0 0 0 0.2rem rgba(79, 209, 197, 0.25) !important;
}

.input-group-text {
    border-radius: 12px 0 0 12px !important;
    border-right: none;
    background: #f8fafc !important;
    border-color: #e2e8f0 !important;
}

.form-control {
    border-radius: 0 12px 12px 0 !important;
    border-left: none !important;
    transition: all 0.3s ease;
}

.btn-outline-secondary {
    border-radius: 0 12px 12px 0 !important;
    border-left: none !important;
}

.is-invalid {
    border-color: #e53e3e !important;
    box-shadow: 0 0 0 0.2rem rgba(229, 62, 62, 0.25) !important;
}

.invalid-feedback {
    color: #e53e3e;
    font-size: 0.875rem;
    display: flex;
    align-items: center;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Password strength colors */
.strength-weak { background: linear-gradient(90deg, #e53e3e, #fc8181) !important; }
.strength-fair { background: linear-gradient(90deg, #ed8936, #fbd38d) !important; }
.strength-good { background: linear-gradient(90deg, #d69e2e, #faf089) !important; }
.strength-strong { background: linear-gradient(90deg, #38a169, #68d391) !important; }
.strength-very-strong { background: linear-gradient(90deg, #25855a, #48bb78) !important; }

/* Smooth transitions */
.form-control, .btn, .input-group-text, .progress-bar {
    transition: all 0.3s ease;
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
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

function checkPasswordStrength(password) {
    const container = document.getElementById('passwordStrengthContainer');
    const bar = document.getElementById('passwordStrengthBar');
    const text = document.getElementById('passwordStrengthText');
    const tips = document.getElementById('passwordTips');
    
    if (password.length === 0) {
        container.style.display = 'none';
        return;
    }
    
    container.style.display = 'block';
    
    let strength = 0;
    let tipsText = [];
    
    // Length check
    if (password.length >= 8) strength += 25;
    else tipsText.push('at least 8 characters');
    
    // Lowercase check
    if (/[a-z]/.test(password)) strength += 25;
    else tipsText.push('lowercase letters');
    
    // Uppercase check
    if (/[A-Z]/.test(password)) strength += 25;
    else tipsText.push('uppercase letters');
    
    // Numbers/Special characters
    if (/[0-9]/.test(password) || /[^A-Za-z0-9]/.test(password)) strength += 25;
    else tipsText.push('numbers or special characters');
    
    // Update UI
    bar.style.width = strength + '%';
    
    if (strength <= 25) {
        bar.className = 'progress-bar strength-weak';
        text.textContent = 'Weak';
        text.style.color = '#e53e3e';
    } else if (strength <= 50) {
        bar.className = 'progress-bar strength-fair';
        text.textContent = 'Fair';
        text.style.color = '#ed8936';
    } else if (strength <= 75) {
        bar.className = 'progress-bar strength-good';
        text.textContent = 'Good';
        text.style.color = '#d69e2e';
    } else if (strength <= 99) {
        bar.className = 'progress-bar strength-strong';
        text.textContent = 'Strong';
        text.style.color = '#38a169';
    } else {
        bar.className = 'progress-bar strength-very-strong';
        text.textContent = 'Very Strong';
        text.style.color = '#25855a';
    }
    
    // Show tips
    if (tipsText.length > 0) {
        tips.textContent = 'Add: ' + tipsText.join(', ');
        tips.style.color = '#e53e3e';
    } else {
        tips.textContent = 'Great! Your password meets all requirements.';
        tips.style.color = '#38a169';
    }
}

function checkPasswordMatch() {
    const password = document.getElementById('update_password_password').value;
    const confirmPassword = document.getElementById('update_password_password_confirmation').value;
    const indicator = document.getElementById('passwordMatchIndicator');
    const text = document.getElementById('passwordMatchText');
    
    if (confirmPassword.length === 0) {
        indicator.style.display = 'none';
        return;
    }
    
    indicator.style.display = 'block';
    
    if (password === confirmPassword) {
        text.textContent = '✓ Passwords match';
        text.style.color = '#38a169';
    } else {
        text.textContent = '✗ Passwords do not match';
        text.style.color = '#e53e3e';
    }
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
});
</script>