@extends('layouts.bootstrap')

@section('title', 'System Settings')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0"><i class="bi bi-gear me-2"></i>System Settings</h2>
            <a href="{{ route('admin.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-sliders me-2"></i>General Settings</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.settings.update') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="site_name" class="form-label fw-semibold">Site Name</label>
                        <input type="text" class="form-control @error('site_name') is-invalid @enderror" 
                               id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" required>
                        @error('site_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">The name of your application</small>
                    </div>

                    <div class="mb-4">
                        <label for="site_email" class="form-label fw-semibold">System Email</label>
                        <input type="email" class="form-control @error('site_email') is-invalid @enderror" 
                               id="site_email" name="site_email" value="{{ old('site_email', $settings['site_email']) }}" required>
                        @error('site_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Email address for system notifications</small>
                    </div>

                    <div class="mb-4">
                        <label for="max_file_size" class="form-label fw-semibold">Maximum File Upload Size (KB)</label>
                        <input type="number" class="form-control @error('max_file_size') is-invalid @enderror" 
                               id="max_file_size" name="max_file_size" 
                               value="{{ old('max_file_size', $settings['max_file_size']) }}" 
                               min="1024" max="102400" required>
                        @error('max_file_size')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="form-text text-muted">Maximum file size in kilobytes (1024 KB = 1 MB). Current: {{ number_format($settings['max_file_size'] / 1024, 0) }} MB</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Allowed File Types</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($settings['allowed_file_types'] as $type)
                                <span class="badge bg-primary">{{ strtoupper($type) }}</span>
                            @endforeach
                        </div>
                        <small class="form-text text-muted d-block mt-2">Currently allowed file extensions for submissions</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>System Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>Laravel Version:</strong>
                    <p class="text-muted mb-0">{{ app()->version() }}</p>
                </div>
                <div class="mb-3">
                    <strong>PHP Version:</strong>
                    <p class="text-muted mb-0">{{ PHP_VERSION }}</p>
                </div>
                <div class="mb-3">
                    <strong>Environment:</strong>
                    <p class="text-muted mb-0">{{ app()->environment() }}</p>
                </div>
                <div class="mb-3">
                    <strong>Maintenance Mode:</strong>
                    <p class="mb-0">
                        @if($settings['maintenance_mode'])
                            <span class="badge bg-danger">Enabled</span>
                        @else
                            <span class="badge bg-success">Disabled</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="card shadow mt-3">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-shield-check me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.users') }}" class="btn btn-outline-primary">
                        <i class="bi bi-people me-2"></i>Manage Users
                    </a>
                    <a href="{{ route('admin.projects') }}" class="btn btn-outline-info">
                        <i class="bi bi-folder me-2"></i>View Projects
                    </a>
                    <a href="{{ route('admin.submissions') }}" class="btn btn-outline-success">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i>View Submissions
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

