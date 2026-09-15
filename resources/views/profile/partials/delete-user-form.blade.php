<section class="space-y-6">
    <header class="mb-6">
        <div class="d-flex align-items-center mb-3">
            <div class="me-3">
                <div style="
                    width: 50px;
                    height: 50px;
                    background: linear-gradient(135deg, #e53e3e, #c53030);
                    border-radius: 12px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                ">
                    <i class="bi bi-trash3 text-white" style="font-size: 1.3rem;"></i>
                </div>
            </div>
            <div>
                <h2 class="fw-bold mb-1" style="color: #2d3748; font-size: 1.5rem;">
                    {{ __('Delete Account') }}
                </h2>
                <p class="text-muted mb-0">
                    {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
                </p>
            </div>
        </div>
    </header>

    <!-- Warning Alert -->
    <div class="alert alert-warning border-0 mb-4" style="
        background: linear-gradient(135deg, rgba(237, 137, 54, 0.1) 0%, rgba(221, 107, 32, 0.1) 100%);
        border-left: 4px solid #ed8936;
        border-radius: 12px;
    ">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill text-warning me-3" style="font-size: 1.5rem;"></i>
            <div>
                <h6 class="fw-bold text-gray-800 mb-1">Important Notice</h6>
                <p class="text-gray-700 mb-0">This action cannot be undone. All your projects, submissions, and data will be permanently removed.</p>
            </div>
        </div>
    </div>

    <!-- Delete Account Button -->
    <button
        class="btn btn-danger px-4 py-2 fw-semibold"
        style="
            background: linear-gradient(135deg, #e53e3e 0%, #c53030 100%);
            border: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(229, 62, 62, 0.4);
        "
        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(229, 62, 62, 0.6)';" 
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(229, 62, 62, 0.4)';"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        <i class="bi bi-trash3 me-2"></i>{{ __('Delete Account') }}
    </button>

    <!-- Confirmation Modal -->
    <div x-data="{ open: @json($errors->userDeletion->isNotEmpty()) }" 
         x-show="open" 
         x-on:open-modal.window="open = $event.detail === 'confirm-user-deletion'"
         x-on:close.stop="open = false"
         x-on:keydown.escape.window="open = false"
         class="modal fade show d-block"
         style="background-color: rgba(0, 0, 0, 0.5);"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         tabindex="-1"
         role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <!-- Modal Header -->
                <div class="modal-header border-0 py-4" style="
                    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
                ">
                    <div class="d-flex align-items-center w-100">
                        <div class="me-3">
                            <div style="
                                width: 50px;
                                height: 50px;
                                background: linear-gradient(135deg, #e53e3e, #c53030);
                                border-radius: 12px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                            ">
                                <i class="bi bi-exclamation-triangle-fill text-white" style="font-size: 1.3rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="modal-title fw-bold text-gray-900">
                                {{ __('Confirm Account Deletion') }}
                            </h5>
                        </div>
                        <button type="button" 
                                class="btn-close" 
                                x-on:click="$dispatch('close')"
                                style="transition: all 0.3s ease;"
                                onmouseover="this.style.transform='rotate(90deg)';"
                                onmouseout="this.style.transform='rotate(0deg)';">
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <form method="post" action="{{ route('profile.destroy') }}" class="modal-body p-4 p-md-5 delete-account-form">
                    @csrf
                    @method('delete')

                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="bi bi-shield-exclamation display-4 text-danger"></i>
                        </div>
                        <h4 class="fw-bold text-gray-900 mb-3">
                            {{ __('Are you sure you want to delete your account?') }}
                        </h4>
                        <p class="text-muted mb-4">
                            {{ __('This action is permanent and cannot be undone. All your projects, submissions, grades, and personal data will be permanently erased from our systems.') }}
                        </p>
                    </div>

                    <!-- Password Confirmation -->
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold text-gray-700 mb-3">
                            <i class="bi bi-shield-lock me-2 text-danger"></i>
                            {{ __('Confirm Your Password') }}
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-key text-muted"></i>
                            </span>
                            <input type="password" 
                                   id="password"
                                   name="password" 
                                   class="form-control @error('password', 'userDeletion') is-invalid @enderror border-start-0" 
                                   placeholder="{{ __('Enter your password to confirm') }}"
                                   style="border-radius: 0 12px 12px 0; border-left: none;"
                                   required>
                            <button type="button" class="btn btn-outline-secondary border-start-0" onclick="togglePassword('password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback d-block mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <small class="text-muted mt-2 d-block">
                            <i class="bi bi-info-circle me-1"></i>
                            For security reasons, please confirm your password to proceed with account deletion.
                        </small>
                    </div>

                    <!-- Final Warning -->
                    <div class="alert alert-danger border-0 mt-4" style="
                        background: linear-gradient(135deg, rgba(229, 62, 62, 0.1) 0%, rgba(197, 48, 48, 0.1) 100%);
                        border-left: 4px solid #e53e3e;
                        border-radius: 12px;
                    ">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-diamond-fill text-danger me-3"></i>
                            <div>
                                <strong class="text-danger">Final Warning:</strong>
                                <span class="text-gray-700 ms-1">This action is irreversible. Please ensure you have backed up any important data.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="modal-footer border-0 pt-4">
                        <button type="button" 
                                class="btn btn-outline-secondary px-4 py-2 fw-semibold"
                                style="border-radius: 12px; border-width: 2px;"
                                x-on:click="$dispatch('close')"
                                onmouseover="this.style.transform='translateY(-1px)';" 
                                onmouseout="this.style.transform='translateY(0)';">
                            <i class="bi bi-x-circle me-2"></i>{{ __('Cancel') }}
                        </button>
                        
                        <button type="submit" 
                                class="btn btn-danger px-4 py-2 fw-semibold"
                                style="
                                    background: linear-gradient(135deg, #e53e3e 0%, #c53030 100%);
                                    border: none;
                                    border-radius: 12px;
                                    transition: all 0.3s ease;
                                    box-shadow: 0 4px 15px rgba(229, 62, 62, 0.4);
                                "
                                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 25px rgba(229, 62, 62, 0.6)';" 
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(229, 62, 62, 0.4)';">
                            <i class="bi bi-trash3 me-2"></i>{{ __('Permanently Delete Account') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
.modal-content {
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px) scale(0.9);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.form-control:focus {
    border-color: #e53e3e !important;
    box-shadow: 0 0 0 0.2rem rgba(229, 62, 62, 0.25) !important;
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

/* Smooth transitions for all interactive elements */
.modal-content, .btn, .form-control, .input-group-text {
    transition: all 0.3s ease;
}

/* Enhanced hover effects */
.btn-outline-secondary:hover {
    background: #f8fafc !important;
    border-color: #cbd5e0 !important;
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

document.addEventListener('DOMContentLoaded', function() {
    // Add focus effects to password input
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('focus', function() {
            this.parentElement.style.transform = 'translateY(-2px)';
            this.parentElement.style.boxShadow = '0 8px 25px rgba(0, 0, 0, 0.1)';
        });
        
        passwordInput.addEventListener('blur', function() {
            this.parentElement.style.transform = 'translateY(0)';
            this.parentElement.style.boxShadow = 'none';
        });
    }

    // Prevent accidental form submission - CORRECTED VERSION
    const deleteForm = document.querySelector('.delete-account-form');
    if (deleteForm) {
        let submitted = false;
        deleteForm.addEventListener('submit', function(e) {
            if (!submitted) {
                const confirmed = confirm('Are you absolutely sure? This action cannot be undone!');
                if (!confirmed) {
                    e.preventDefault();
                    return false;
                }
                submitted = true;
                
                // Disable the button to prevent double submission
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Deleting...';
                }
            }
        });
    }
});
</script>