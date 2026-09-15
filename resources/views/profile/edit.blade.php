@extends('layouts.bootstrap')

@section('title', 'Profile Settings')

@php
    $user = auth()->user();
@endphp

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm profile-hero">
            <div class="card-body p-4 p-lg-5 d-flex flex-column flex-lg-row align-items-center justify-content-between">
                <div class="d-flex align-items-center mb-4 mb-lg-0">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3 profile-avatar">
                        <i class="bi bi-person-gear fs-2"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1 text-dark">Manage Your Profile</h2>
                        <p class="text-muted mb-0">Update your personal information, security credentials, and privacy preferences.</p>
                    </div>
                </div>
                <div class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                    <i class="bi bi-shield-lock me-2"></i>Secure Account
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Two column layout -->
<div class="row g-4">
    <div class="col-xl-6">
        <!-- Personal Information -->
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-1 fw-bold text-dark"><i class="bi bi-person-badge me-2 text-primary"></i>Personal Information</h5>
                    <small class="text-muted">Your name and email are shared with course teachers.</small>
                </div>
                <span class="badge bg-primary bg-opacity-10 text-primary">Profile</span>
            </div>
            <div class="card-body bg-light bg-opacity-50">
                <form method="post" action="{{ route('profile.update') }}" class="g-3 needs-validation" novalidate>
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold text-dark">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autocomplete="name">
                        </div>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold text-dark">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="alert alert-warning d-flex align-items-start gap-2 mt-3 mb-0">
                                <i class="bi bi-exclamation-triangle-fill text-warning fs-5"></i>
                                <div>
                                    <strong>Email verification pending.</strong>
                                    <form method="post" action="{{ route('verification.send') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning ms-2">Resend verification email</button>
                                    </form>
                                    @if (session('status') === 'verification-link-sent')
                                        <div class="text-success small mt-2">
                                            <i class="bi bi-check-circle-fill me-1"></i>A new verification link has been sent to your email.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-4">
                        <div>
                            @if (session('status') === 'profile-updated')
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-check-circle me-1"></i>Profile updated
                                </span>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Save changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <!-- Security Settings -->
        <div class="card border-0 shadow-sm h-100 mb-4 mb-xl-0">
            <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-1 fw-bold text-dark"><i class="bi bi-shield-lock me-2 text-success"></i>Security Settings</h5>
                    <small class="text-muted">Update your password regularly to keep your account secure.</small>
                </div>
                <span class="badge bg-success bg-opacity-10 text-success">Security</span>
            </div>
            <div class="card-body bg-light bg-opacity-50">
                <form method="post" action="{{ route('password.update') }}" class="g-3">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold text-dark">Current Password</label>
                        <div class="input-group password-toggle">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="current_password" id="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" autocomplete="current-password">
                            <button class="btn btn-outline-secondary toggle-button" type="button" data-target="current_password"><i class="bi bi-eye"></i></button>
                        </div>
                        @error('current_password', 'updatePassword')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold text-dark">New Password</label>
                        <div class="input-group password-toggle">
                            <span class="input-group-text"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" id="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
                            <button class="btn btn-outline-secondary toggle-button" type="button" data-target="password"><i class="bi bi-eye"></i></button>
                        </div>
                        <small class="text-muted d-block mt-2">Use at least 8 characters, including uppercase, lowercase, and a number.</small>
                        @error('password', 'updatePassword')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-semibold text-dark">Confirm Password</label>
                        <div class="input-group password-toggle">
                            <span class="input-group-text"><i class="bi bi-check-circle"></i></span>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
                            <button class="btn btn-outline-secondary toggle-button" type="button" data-target="password_confirmation"><i class="bi bi-eye"></i></button>
                        </div>
                        @error('password_confirmation', 'updatePassword')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-4">
                        <div>
                            @if (session('status') === 'password-updated')
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-check-circle me-1"></i>Password updated
                                </span>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-shield-check me-1"></i>Update password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Danger zone -->
<div class="row g-4 mt-1">
    <div class="col-12">
        <div class="card border-0 shadow-sm bg-danger bg-opacity-10">
            <div class="card-body p-4 p-lg-5">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between">
                    <div class="d-flex align-items-center mb-3 mb-lg-0">
                        <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center me-3 danger-avatar">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Delete Account</h5>
                            <p class="text-muted mb-0">This action will permanently remove your profile, projects, and submissions.</p>
                        </div>
                    </div>
                    <button class="btn btn-danger px-4" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
                        <i class="bi bi-trash me-1"></i>Delete account
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete account modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger bg-opacity-10 border-0">
                <h5 class="modal-title fw-bold text-danger" id="confirmDeleteModalLabel">
                    <i class="bi bi-shield-exclamation me-2"></i>Confirm account deletion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')
                <div class="modal-body">
                    <p class="text-muted">Once your account is deleted, all of its resources and data will be permanently erased. Please enter your password to confirm you want to permanently delete your account.</p>
                    <div class="mb-3">
                        <label for="delete_password" class="form-label fw-semibold text-dark">Password</label>
                        <div class="input-group password-toggle">
                            <span class="input-group-text"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" id="delete_password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" placeholder="Enter your password" required>
                            <button class="btn btn-outline-secondary toggle-button" type="button" data-target="delete_password"><i class="bi bi-eye"></i></button>
                        </div>
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Permanently delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
.profile-hero {
    border-radius: 18px;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08), rgba(118, 75, 162, 0.12));
}

.profile-avatar {
    width: 72px;
    height: 72px;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.25);
}

.danger-avatar {
    width: 50px;
    height: 50px;
    box-shadow: 0 6px 12px rgba(229, 62, 62, 0.25);
}

.card {
    border-radius: 18px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 1.25rem 2.5rem rgba(15, 23, 42, 0.12);
}

.input-group-text {
    background-color: #f8fafc;
    border-right: 0;
}

.input-group .form-control {
    border-left: 0;
}

.password-toggle .toggle-button {
    border-left: 0;
}

.password-toggle .toggle-button i {
    pointer-events: none;
}

.modal-content {
    border-radius: 18px;
}

@media (max-width: 767px) {
    .profile-avatar {
        width: 56px;
        height: 56px;
    }
}

body.dark-mode .profile-hero {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(147, 51, 234, 0.15));
}

body.dark-mode .input-group-text {
    background-color: #1e293b;
    border-color: #334155;
    color: #cbd5f5;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-button').forEach(button => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = button.querySelector('i');

            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    });
});
</script>
@endpush
@endsection