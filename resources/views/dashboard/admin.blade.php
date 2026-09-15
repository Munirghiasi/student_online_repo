@extends('layouts.bootstrap')

@section('title', 'Admin Dashboard')

@section('content')
@php use Illuminate\Support\Str; @endphp
@php
    // Ensure optional variables exist to prevent undefined-variable errors
    $recent_announcements = $recent_announcements ?? collect();
@endphp
<!-- Welcome Header with System Status -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 class="mb-1 fw-bold text-dark">
                    <i class="bi bi-shield-check me-2 text-primary"></i>Admin Dashboard
                </h2>
                <p class="text-muted mb-0">
                    <i class="bi bi-server me-1"></i>
                    System Overview • Last updated: {{ now()->format('M j, g:i A') }}
                </p>
            </div>
            <div class="text-end">
                <div class="d-flex align-items-center">
                    <div class="me-3 text-end">
                        <small class="text-muted d-block">System Status</small>
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle me-1"></i>All Systems Operational
                        </span>
                    </div>
                    <div class="avatar-placeholder rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                         style="width: 50px; height: 50px; font-size: 1.2rem; font-weight: bold;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #667eea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title text-muted mb-2">
                            <i class="bi bi-people me-2 text-primary"></i>Teachers
                        </h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['total_teachers'] }}</h2>
                        <small class="text-muted">Active educators</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-2 rounded">
                        <i class="bi bi-people text-primary fs-4"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar bg-primary" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #38b2ac;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title text-muted mb-2">
                            <i class="bi bi-mortarboard me-2 text-success"></i>Students
                        </h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['total_students'] }}</h2>
                        <small class="text-muted">Registered learners</small>
                    </div>
                    <div class="bg-success bg-opacity-10 p-2 rounded">
                        <i class="bi bi-mortarboard text-success fs-4"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar bg-success" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #9f7aea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title text-muted mb-2">
                            <i class="bi bi-folder me-2 text-info"></i>Projects
                        </h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['total_projects'] }}</h2>
                        <small class="text-muted">
                            @php
                                $active_projects = $stats['total_projects'] - ($stats['closed_projects'] ?? 0);
                            @endphp
                            {{ $active_projects }} active
                        </small>
                    </div>
                    <div class="bg-info bg-opacity-10 p-2 rounded">
                        <i class="bi bi-folder text-info fs-4"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar bg-info" style="width: {{ $stats['total_projects'] > 0 ? (($active_projects / $stats['total_projects']) * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #ed8936;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title text-muted mb-2">
                            <i class="bi bi-file-earmark-arrow-up me-2 text-warning"></i>Submissions
                        </h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['total_submissions'] }}</h2>
                        <small class="text-muted">{{ $stats['pending_submissions'] }} pending review</small>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-2 rounded">
                        <i class="bi bi-file-earmark-arrow-up text-warning fs-4"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar bg-warning" style="width: {{ $stats['total_submissions'] > 0 ? (($stats['pending_submissions'] / $stats['total_submissions']) * 100) : 0 }}%"></div>
                </div>
                @if($stats['pending_submissions'] > 0)
                <div class="mt-3">
                    <span class="badge bg-warning text-dark animate-pulse">
                        <i class="bi bi-exclamation-triangle me-1"></i>Action Required
                    </span>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats & System Health -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex flex-wrap gap-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-check-circle text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $stats['graded_submissions'] ?? 0 }}</h6>
                                    <small class="text-muted">Graded submissions</small>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <div class="bg-info bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-calendar-check text-info"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $stats['active_projects'] ?? 0 }}</h6>
                                    <small class="text-muted">Active projects</small>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <div class="bg-warning bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-clock text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $stats['pending_submissions'] }}</h6>
                                    <small class="text-muted">Pending grades</small>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-graph-up text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">
                                        @php
                                            $completion_rate = $stats['total_submissions'] > 0 ? 
                                                round((($stats['total_submissions'] - $stats['pending_submissions']) / $stats['total_submissions']) * 100) : 0;
                                        @endphp
                                        {{ $completion_rate }}%
                                    </h6>
                                    <small class="text-muted">Grading completion</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        @if($stats['pending_submissions'] > 10)
                        <span class="badge bg-danger animate-pulse fs-6">
                            <i class="bi bi-exclamation-triangle me-1"></i>High Pending Load
                        </span>
                        @elseif($stats['pending_submissions'] > 0)
                        <span class="badge bg-warning fs-6">
                            <i class="bi bi-clock me-1"></i>Pending Reviews
                        </span>
                        @else
                        <span class="badge bg-success fs-6">
                            <i class="bi bi-check-circle me-1"></i>All Caught Up
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
                <h6 class="fw-semibold text-muted mb-3">Quick Administration</h6>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('admin.users') }}" class="btn btn-primary px-4 py-2 fw-semibold">
                        <i class="bi bi-people me-2"></i>Manage Users
                    </a>
                    <a href="{{ route('admin.projects') }}" class="btn btn-info px-4 py-2 fw-semibold">
                        <i class="bi bi-folder me-2"></i>Manage Projects
                    </a>
                    <a href="{{ route('admin.submissions') }}" class="btn btn-success px-4 py-2 fw-semibold">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i>Manage Submissions
                    </a>
                    <a href="{{ route('admin.reports') }}" class="btn btn-warning px-4 py-2 fw-semibold">
                        <i class="bi bi-graph-up me-2"></i>View Reports
                    </a>
                    <a href="{{ route('admin.analytics') }}" class="btn btn-outline-primary px-4 py-2 fw-semibold">
                        <i class="bi bi-bar-chart-line me-2"></i>Analytics
                    </a>
                    <a href="{{ route('admin.settings') }}" class="btn btn-outline-secondary px-4 py-2 fw-semibold">
                        <i class="bi bi-gear me-2"></i>System Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Projects -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-clock-history me-2 text-primary"></i>Recent Projects
                        <span class="badge bg-primary ms-2">{{ $recent_projects->count() }}</span>
                    </h5>
                    <a href="{{ route('admin.projects') }}" class="btn btn-sm btn-outline-primary">
                        View All
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                @if($recent_projects->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($recent_projects->take(5) as $project)
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="fw-semibold mb-1">{{ $project->title }}</h6>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <span class="badge {{ $project->isPastDeadline() ? 'bg-secondary' : 'bg-success' }}">
                                        {{ $project->isPastDeadline() ? 'Closed' : 'Active' }}
                                    </span>
                                    <span class="badge bg-info">{{ $project->submissions_count ?? 0 }} submissions</span>
                                    @if(!$project->isPastDeadline() && $project->deadline->diffInDays(now()) < 3)
                                    <span class="badge bg-warning">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $project->deadline->diffForHumans() }}
                                    </span>
                                    @endif
                                </div>
                                <p class="text-muted small mb-1">
                                    <i class="bi bi-person me-1"></i>{{ $project->teacher->name }}
                                </p>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-calendar me-1"></i>
                                    Created {{ $project->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="ms-3">
                                {{-- Admin can only view projects, not edit or delete --}}
                                <a href="{{ route('projects.show', $project) }}" 
                                   class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="View Project">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="card-body text-center py-5">
                    <i class="bi bi-folder display-4 text-muted mb-3"></i>
                    <h5 class="text-muted">No Projects</h5>
                    <p class="text-muted mb-0">No projects have been created yet.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Submissions -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-file-earmark-arrow-up me-2 text-success"></i>Recent Submissions
                        <span class="badge bg-success ms-2">{{ $recent_submissions->count() }}</span>
                    </h5>
                    <a href="{{ route('admin.submissions') }}" class="btn btn-sm btn-outline-success">
                        View All
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                @if($recent_submissions->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($recent_submissions->take(5) as $submission)
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="fw-semibold mb-1">{{ $submission->project->title }}</h6>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    @if($submission->isGraded())
                                    <span class="badge bg-info">Graded: {{ $submission->grade }}%</span>
                                    @else
                                    <span class="badge bg-warning animate-pulse">Pending Grade</span>
                                    @endif
                                    @if($submission->submitted_at->diffInDays(now()) > 3 && !$submission->isGraded())
                                    <span class="badge bg-danger">
                                        <i class="bi bi-clock me-1"></i>Overdue
                                    </span>
                                    @endif
                                </div>
                                <p class="text-muted small mb-1">
                                    <i class="bi bi-person me-1"></i>{{ $submission->student->name }}
                                </p>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-clock me-1"></i>
                                    Submitted {{ $submission->submitted_at->diffForHumans() }}
                                </p>
                            </div>
                            <div class="ms-3 d-flex flex-column align-items-end gap-2">
                                <a href="{{ route('submissions.show', $submission) }}" 
                                   class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" title="View Submission">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(!$submission->isGraded())
                                    <span class="badge bg-light text-dark" data-bs-toggle="tooltip" title="Pending review by the assigned teacher">
                                        Teacher grading pending
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="card-body text-center py-5">
                    <i class="bi bi-file-earmark display-4 text-muted mb-3"></i>
                    <h5 class="text-muted">No Submissions</h5>
                    <p class="text-muted mb-0">No submissions have been made yet.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Announcements -->
    <div class="col-lg-12 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-megaphone me-2 text-warning"></i>Recent Announcements
                    <span class="badge bg-warning text-dark ms-2">{{ $recent_announcements->count() }}</span>
                </h5>
                @if(auth()->user()->isTeacher())
                    <a href="{{ route('teacher.announcements.index') }}" class="btn btn-sm btn-outline-warning">
                        Manage announcements
                    </a>
                @endif
            </div>
            <div class="card-body p-0">
                @if($recent_announcements->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($recent_announcements as $announcement)
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <h6 class="fw-semibold mb-0">{{ $announcement->title }}</h6>
                                    <span class="badge bg-light text-dark text-capitalize">{{ $announcement->audience }}</span>
                                </div>
                                <p class="text-muted small mb-2">
                                    {!! Str::limit(strip_tags($announcement->body), 140) !!}
                                </p>
                                <div class="text-muted small">
                                    <i class="bi bi-person me-1"></i>{{ optional($announcement->author)->name ?? 'Unknown' }}
                                    <span class="mx-2">•</span>
                                    <i class="bi bi-clock-history me-1"></i>{{ $announcement->published_at?->diffForHumans() ?? 'Not published' }}
                                </div>
                            </div>
                            <span class="text-muted small">
                                @if($announcement->expires_at && $announcement->expires_at->isPast())
                                    <span class="badge bg-secondary">Expired</span>
                                @elseif($announcement->expires_at)
                                    Expires {{ $announcement->expires_at->diffForHumans() }}
                                @else
                                    Active
                                @endif
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="card-body text-center py-5">
                    <i class="bi bi-megaphone display-4 text-muted mb-3"></i>
                    <h5 class="text-muted">No announcements</h5>
                    <p class="text-muted mb-0">Create an announcement to share updates with the community.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- System Overview -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-speedometer2 me-2 text-info"></i>System Overview
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-2 col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="fw-bold text-primary mb-1">{{ $stats['total_teachers'] }}</h4>
                            <small class="text-muted">Teachers</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="fw-bold text-success mb-1">{{ $stats['total_students'] }}</h4>
                            <small class="text-muted">Students</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="fw-bold text-info mb-1">{{ $stats['total_projects'] }}</h4>
                            <small class="text-muted">Projects</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="fw-bold text-warning mb-1">{{ $stats['total_submissions'] }}</h4>
                            <small class="text-muted">Submissions</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="fw-bold text-danger mb-1">{{ $stats['pending_submissions'] }}</h4>
                            <small class="text-muted">Pending</small>
                        </div>
                    </div>
                    <div class="col-md-2 col-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="fw-bold text-dark mb-1">
                                @php
                                    $completion = $stats['total_submissions'] > 0 ? 
                                        round((($stats['total_submissions'] - $stats['pending_submissions']) / $stats['total_submissions']) * 100) : 0;
                                @endphp
                                {{ $completion }}%
                            </h4>
                            <small class="text-muted">Completion</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.animate-pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.avatar-placeholder {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.btn {
    transition: all 0.3s ease;
}

.badge {
    font-size: 0.75rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Add hover effects to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.boxShadow = '0 0.5rem 1rem rgba(0, 0, 0, 0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.boxShadow = '0 0.125rem 0.25rem rgba(0, 0, 0, 0.075)';
        });
    });

    // Auto-refresh system status every 30 seconds
    setInterval(() => {
        const statusElement = document.querySelector('.badge.bg-success');
        if (statusElement) {
            statusElement.innerHTML = '<i class="bi bi-check-circle me-1"></i>All Systems Operational • ' + new Date().toLocaleTimeString();
        }
    }, 30000);
});
</script>
@endsection