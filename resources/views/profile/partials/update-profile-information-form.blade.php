<section>
    <header class="mb-6">
        <div class="d-flex align-items-center mb-3">
            <div class="me-3">
                <div style="
                    width: 50px;
                    height: 50px;
                    background: linear-gradient(135deg, #667eea, #764ba2);
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                ">
                    <i class="bi bi-person-badge text-white" style="font-size: 1.3rem;"></i>
                </div>
            </div>
            <div>
                <h2 class="fw-bold mb-1" style="color: #2d3748; font-size: 1.5rem;">
                    {{ __('Profile Information') }}
                </h2>
                <p class="text-muted mb-0">
                    {{ __("Update your account's profile information and email address.") }}
                </p>
            </div>
        </div>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6">
        @csrf
        @method('patch')

        <!-- Name Field -->
        <div class="mb-4">
            <label for="name" class="form-label fw-semibold text-gray-700 mb-3">
                <i class="bi bi-person-circle me-2 text-primary"></i>{{ __('Full Name') }}
            </label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-person text-muted"></i>
                </span>
                <input type="text" 
                       id="name" 
                       name="name" 
                       class="form-control @error('name') is-invalid @enderror border-start-0" 
                       value="{{ old('name', $user->name) }}" 
                       required 
                       autofocus 
                       autocomplete="name"
                       placeholder="Enter your full name"
                       style="border-radius: 0 12px 12px 0; border-left: none;">
            </div>
            @error('name')
                <div class="invalid-feedback d-block mt-2">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                </div>
            @enderror
        </div>

        <!-- Email Field -->
        <div class="mb-4">
            <label for="email" class="form-label fw-semibold text-gray-700 mb-3">
                <i class="bi bi-envelope me-2 text-primary"></i>{{ __('Email Address') }}
            </label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-envelope-at text-muted"></i>
                </span>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-control @error('email') is-invalid @enderror border-start-0" 
                       value="{{ old('email', $user->email) }}" 
                       required 
                       autocomplete="username"
                       placeholder="your.email@university.edu"
                       style="border-radius: 0 12px 12px 0; border-left: none;">
            </div>
            @error('email')
                <div class="invalid-feedback d-block mt-2">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                </div>
            @enderror

            <!-- Email Verification Section -->
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="alert alert-warning mt-4 border-0" style="
                    background: linear-gradient(135deg, rgba(237, 137, 54, 0.1) 0%, rgba(221, 107, 32, 0.1) 100%);
                    border-left: 4px solid #ed8936;
                    border-radius: 12px;
                ">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-shield-exclamation text-warning me-3" style="font-size: 1.2rem;"></i>
                        <div>
                            <p class="text-gray-800 mb-2 fw-semibold">
                                {{ __('Your email address is unverified.') }}
                            </p>
                            <button form="send-verification" class="btn btn-outline-warning btn-sm" style="
                                border-radius: 8px;
                                border-width: 2px;
                                transition: all 0.3s ease;
                            " onmouseover="this.style.transform='translateY(-1px)';" 
                            onmouseout="this.style.transform='translateY(0)';">
                                <i class="bi bi-send-check me-2"></i>
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </div>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <div class="mt-3 alert alert-success border-0 d-flex align-items-center" style="
                            background: rgba(72, 187, 120, 0.1);
                            border-left: 4px solid #48bb78;
                            border-radius: 8px;
                        ">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span class="text-success fw-semibold">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </span>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="d-flex align-items-center gap-3 mt-6 pt-4 border-top">
            <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" style="
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                border-radius: 12px;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            " onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(102, 126, 234, 0.6)';" 
            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.4)';">
                <i class="bi bi-check-circle me-2"></i>{{ __('Save Changes') }}
            </button>

            <!-- Success Message -->
            @if (session('status') === 'profile-updated')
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
                    <span class="text-success fw-semibold">{{ __('Profile updated successfully!') }}</span>
                </div>
            @endif
        </div>
    </form>
</section>

<style>
.form-control:focus {
    border-color: #667eea !important;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25) !important;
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

.form-control:focus {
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

/* Enhanced hover effects */
.btn-outline-warning:hover {
    background: linear-gradient(135deg, #ed8936, #dd6b20) !important;
    color: white !important;
    border-color: transparent !important;
}

/* Smooth transitions for all interactive elements */
.form-control, .btn, .input-group-text {
    transition: all 0.3s ease;
}

/* Enhanced focus states */
.form-control:focus {
    transform: translateY(-1px);
}
</style>

<script>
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

    // Add character counter for name field
    const nameInput = document.getElementById('name');
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            const charCount = this.value.length;
            // You can add a character counter display if needed
        });
    }

    // Enhanced email validation feedback
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            if (this.value && !this.validity.valid) {
                this.style.borderColor = '#e53e3e';
            }
        });
    }
});
</script>