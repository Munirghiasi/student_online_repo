@extends('layouts.bootstrap')

@section('title', 'Student Dashboard')

@section('content')
@php use Illuminate\Support\Str; @endphp
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 class="mb-1 fw-bold text-dark">
                    <i class="bi bi-mortarboard me-2 text-primary"></i>Student Dashboard
                </h2>
                <p class="text-muted mb-0" id="timeGreeting">
                    <i class="bi bi-clock me-1"></i>
                    <span id="greetingText"></span>, {{ auth()->user()->name }}!
                </p>
            </div>
            <div class="text-end">
                <div class="d-flex align-items-center">
                    <div class="me-3 text-end">
                        <small class="text-muted d-block">Academic Progress</small>
                        <small class="fw-semibold text-success">
                            @if($total_projects > 0)
                                {{ round(($submitted_count / $total_projects) * 100) }}% Complete
                            @else
                                0% Complete
                            @endif
                        </small>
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

<!-- Statistics Cards with Progress -->
<div class="row mb-4">
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #667eea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title text-muted mb-2">
                            <i class="bi bi-folder me-2 text-primary"></i>Total Projects
                        </h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $total_projects }}</h2>
                        <small class="text-muted">Assigned to you</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-2 rounded">
                        <i class="bi bi-folder text-primary fs-4"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar bg-primary" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #38b2ac;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title text-muted mb-2">
                            <i class="bi bi-check-circle me-2 text-success"></i>Submitted
                        </h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $submitted_count }}</h2>
                        <small class="text-muted">
                            @if($total_projects > 0)
                                {{ round(($submitted_count / $total_projects) * 100) }}% completion
                            @else
                                0% completion
                            @endif
                        </small>
                    </div>
                    <div class="bg-success bg-opacity-10 p-2 rounded">
                        <i class="bi bi-check-circle text-success fs-4"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar bg-success" style="width: {{ $total_projects > 0 ? ($submitted_count / $total_projects * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #9f7aea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title text-muted mb-2">
                            <i class="bi bi-star me-2 text-info"></i>Graded
                        </h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $graded_count }}</h2>
                        <small class="text-muted">
                            @if($submitted_count > 0)
                                {{ round(($graded_count / $submitted_count) * 100) }}% of submissions
                            @else
                                No submissions
                            @endif
                        </small>
                    </div>
                    <div class="bg-info bg-opacity-10 p-2 rounded">
                        <i class="bi bi-star text-info fs-4"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar bg-info" style="width: {{ $submitted_count > 0 ? ($graded_count / $submitted_count * 100) : 0 }}%"></div>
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
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('projects.index') }}" class="btn btn-primary px-4 py-2 fw-semibold">
                        <i class="bi bi-folder me-2"></i>View All Projects
                    </a>
                    <a href="{{ route('student.grades') }}" class="btn btn-success px-4 py-2 fw-semibold">
                        <i class="bi bi-star me-2"></i>My Grades
                    </a>
                    <a href="{{ route('submissions.index') }}" class="btn btn-outline-primary px-4 py-2 fw-semibold">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i>My Submissions
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats & Urgent Alerts -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex flex-wrap gap-4">
                            @php
                                $upcomingDeadlines = $projects->filter(function($project) {
                                    return !$project->isPastDeadline() && $project->deadline->diffInDays(now()) <= 3;
                                })->count();
                                
                                $pendingSubmission = $projects->filter(function($project) {
                                    return !$project->submissions->first() && !$project->isPastDeadline();
                                })->count();
                            @endphp
                            
                            @if($upcomingDeadlines > 0)
                            <div class="d-flex align-items-center">
                                <div class="bg-warning bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-clock text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $upcomingDeadlines }}</h6>
                                    <small class="text-muted">Upcoming deadlines</small>
                                </div>
                            </div>
                            @endif
                            
                            @if($pendingSubmission > 0)
                            <div class="d-flex align-items-center">
                                <div class="bg-danger bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-exclamation-triangle text-danger"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $pendingSubmission }}</h6>
                                    <small class="text-muted">Pending submissions</small>
                                </div>
                            </div>
                            @endif
                            
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-check-lg text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold">{{ $graded_count }}</h6>
                                    <small class="text-muted">Graded projects</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        @if($pendingSubmission > 0)
                        <span class="badge bg-danger animate-pulse fs-6">
                            <i class="bi bi-exclamation-triangle me-1"></i>Action Required
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Timeline View of Projects -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-clock-history me-2 text-primary"></i>Projects Timeline
                </h5>
            </div>
            <div class="card-body">
                <div class="timeline-container">
                    @php
                        $sortedProjects = $projects->sortBy('deadline');
                    @endphp
                    @foreach($sortedProjects as $project)
                        @php
                            $submission = $project->submissions->first();
                            $isPastDeadline = $project->isPastDeadline();
                            $hoursRemaining = $isPastDeadline ? 0 : $project->deadline->diffInHours(now());
                        @endphp
                        <div class="timeline-item mb-4">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center">
                                    <div class="timeline-marker {{ $isPastDeadline ? 'past' : ($hoursRemaining < 24 ? 'urgent' : ($hoursRemaining < 72 ? 'warning' : 'normal')) }}">
                                        <i class="bi {{ $isPastDeadline ? 'bi-x-circle' : ($submission ? 'bi-check-circle' : 'bi-clock') }}"></i>
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        {{ $project->deadline->format('M d') }}
                                    </small>
                                </div>
                                <div class="col-md-7">
                                    <h6 class="fw-semibold mb-1">{{ $project->title }}</h6>
                                    <p class="text-muted small mb-1">
                                        <i class="bi bi-person me-1"></i>{{ $project->teacher->name }}
                                    </p>
                                    <div class="d-flex flex-wrap gap-2 mb-2">
                                        @if($submission)
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-lg me-1"></i>Submitted
                                            </span>
                                            @if($submission->isGraded())
                                                <span class="badge bg-info">Grade: {{ $submission->grade }}%</span>
                                            @else
                                                <span class="badge bg-warning">Pending Grade</span>
                                            @endif
                                        @elseif($isPastDeadline)
                                            <span class="badge bg-danger">Missed Deadline</span>
                                        @else
                                            <span class="badge bg-warning">Not Submitted</span>
                                        @endif
                                    </div>
                                    @if(!$isPastDeadline)
                                    <div class="countdown-timer">
                                        <small class="text-muted">
                                            <i class="bi bi-clock me-1"></i>
                                            <span class="countdown-text" data-deadline="{{ $project->deadline->timestamp }}">Loading...</span>
                                        </small>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-md-3 text-md-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('projects.show', ['project' => $project->id]) }}" 
                                           class="btn btn-outline-primary" data-bs-toggle="tooltip" title="View Project">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if(!$submission && !$isPastDeadline)
                                        <a href="{{ route('submissions.create', ['project' => $project->id]) }}" 
                                           class="btn btn-outline-success" data-bs-toggle="tooltip" title="Submit Work">
                                            <i class="bi bi-upload"></i>
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if(!$loop->last)
                                <hr class="my-3">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Projects Overview -->
<div class="row">
    <!-- Upcoming Deadlines -->
    <div class="col-lg-6 mb-4">
        @php
            $upcomingProjects = $projects->filter(function($project) {
                return !$project->isPastDeadline() && $project->deadline->diffInDays(now()) <= 7;
            })->sortBy('deadline');
        @endphp
        
        @if($upcomingProjects->count() > 0)
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-clock me-2 text-warning"></i>Upcoming Deadlines
                        <span class="badge bg-warning ms-2">{{ $upcomingProjects->count() }}</span>
                    </h5>
                    <span class="badge bg-danger animate-pulse">
                        <i class="bi bi-clock me-1"></i>Urgent
                    </span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($upcomingProjects->take(5) as $project)
                    @php
                        $submission = $project->submissions->first();
                        $hoursRemaining = $project->deadline->diffInHours(now());
                    @endphp
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="fw-semibold mb-1">{{ $project->title }}</h6>
                                <p class="text-muted small mb-1">
                                    <i class="bi bi-person me-1"></i>{{ $project->teacher->name }}
                                </p>
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge {{ $hoursRemaining < 24 ? 'bg-danger' : ($hoursRemaining < 72 ? 'bg-warning' : 'bg-info') }}">
                                        <i class="bi bi-clock me-1"></i>
                                        <span class="countdown-short" data-deadline="{{ $project->deadline->timestamp }}">
                                            {{ $project->deadline->diffForHumans() }}
                                        </span>
                                    </span>
                                    @if($submission)
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-lg me-1"></i>Submitted
                                    </span>
                                    @else
                                    <span class="badge bg-warning">
                                        <i class="bi bi-exclamation me-1"></i>Not Submitted
                                    </span>
                                    @endif
                                </div>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-calendar me-1"></i>
                                    Due: {{ $project->deadline->format('M d, Y H:i') }}
                                </p>
                            </div>
                            <div class="ms-3">
                                @if(!$submission)
                                <a href="{{ route('submissions.create', ['project' => $project->id]) }}" 
                                   class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="Submit Project">
                                    <i class="bi bi-upload"></i>
                                </a>
                                @endif
                                <a href="{{ route('projects.show', $project) }}" 
                                   class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="View Details">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @else
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center py-5">
                <i class="bi bi-check-circle display-4 text-success mb-3"></i>
                <h5 class="text-muted">No Upcoming Deadlines</h5>
                <p class="text-muted mb-0">You're all caught up with your projects!</p>
            </div>
        </div>
        @endif
    </div>

    <!-- All Projects -->
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-list-ul me-2 text-primary"></i>All Projects
                    <span class="badge bg-primary ms-2">{{ $projects->count() }}</span>
                </h5>
            </div>
            <div class="card-body p-0">
                @if($projects->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($projects->take(6) as $project)
                    @php
                        $submission = $project->submissions->first();
                        $isPastDeadline = $project->isPastDeadline();
                    @endphp
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="fw-semibold mb-1">{{ $project->title }}</h6>
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    <span class="badge {{ $isPastDeadline ? 'bg-secondary' : 'bg-success' }}">
                                        {{ $isPastDeadline ? 'Closed' : 'Active' }}
                                    </span>
                                    @if($submission)
                                        <span class="badge bg-success">Submitted</span>
                                        @if($submission->isGraded())
                                            <span class="badge bg-info">Grade: {{ $submission->grade }}%</span>
                                        @else
                                            <span class="badge bg-warning">Pending Grade</span>
                                        @endif
                                    @elseif($isPastDeadline)
                                        <span class="badge bg-danger">Missed</span>
                                    @else
                                        <span class="badge bg-warning">Not Submitted</span>
                                    @endif
                                </div>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-person me-1"></i>{{ $project->teacher->name }}
                                    • Due: {{ $project->deadline->format('M d, Y') }}
                                </p>
                            </div>
                            <div class="ms-3">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('projects.show', $project) }}" 
                                       class="btn btn-outline-primary" data-bs-toggle="tooltip" title="View Project">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($submission)
                                    <a href="{{ route('submissions.show', $submission) }}" 
                                       class="btn btn-outline-info" data-bs-toggle="tooltip" title="View Submission">
                                        <i class="bi bi-file-text"></i>
                                    </a>
                                    @elseif(!$isPastDeadline)
                                    <a href="{{ route('submissions.create', ['project' => $project->id]) }}" 
                                       class="btn btn-outline-success" data-bs-toggle="tooltip" title="Submit Work">
                                        <i class="bi bi-upload"></i>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if($projects->count() > 6)
                <div class="card-footer bg-white border-0 text-center">
                    <a href="{{ route('projects.index') }}" class="btn btn-link text-primary">
                        View all {{ $projects->count() }} projects
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                @endif
                @else
                <div class="card-body text-center py-5">
                    <i class="bi bi-folder display-4 text-muted mb-3"></i>
                    <h5 class="text-muted">No Projects Assigned</h5>
                    <p class="text-muted mb-0">Check back later for new assignments.</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>


<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-megaphone me-2 text-success"></i>Announcements
                </h5>
                <span class="badge bg-success bg-opacity-10 text-success">{{ $announcements->count() }} new</span>
            </div>
            <div class="card-body p-0">
                @if($announcements->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($announcements as $announcement)
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <h6 class="fw-semibold mb-0">{{ $announcement->title }}</h6>
                                        <span class="badge bg-light text-dark">{{ $announcement->published_at?->diffForHumans() ?? 'Recently posted' }}</span>
                                    </div>
                                    <p class="text-muted small mb-2">
                                        {!! Str::limit(strip_tags($announcement->body), 160) !!}
                                    </p>
                                    <div class="text-muted small">
                                        <i class="bi bi-person me-1"></i>{{ optional($announcement->author)->name ?? 'Faculty' }}
                                        @if($announcement->expires_at)
                                            <span class="mx-2">•</span>
                                            Expires {{ $announcement->expires_at->diffForHumans() }}
                                        @endif
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#announcement-{{ $announcement->id }}">
                                    View
                                </button>
                            </div>
                            <div class="collapse mt-3" id="announcement-{{ $announcement->id }}">
                                <div class="alert alert-primary bg-primary bg-opacity-10 text-dark mb-0">
                                    {!! nl2br(e($announcement->body)) !!}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="card-body text-center py-5">
                        <i class="bi bi-megaphone display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">No announcements right now</h5>
                        <p class="text-muted mb-0">Keep an eye on this space for course-wide updates.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Performance Overview -->
@if($graded_count > 0)
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-graph-up me-2 text-success"></i>Performance Overview
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="fw-bold text-primary mb-1">
                                @php
                                    $averageGrade = $projects->filter(function($project) {
                                        $submission = $project->submissions->first();
                                        return $submission && $submission->isGraded();
                                    })->avg(function($project) {
                                        return $project->submissions->first()->grade;
                                    });
                                @endphp
                                {{ $averageGrade ? round($averageGrade) : 0 }}%
                            </h4>
                            <small class="text-muted">Average Grade</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="fw-bold text-success mb-1">{{ $submitted_count }}</h4>
                            <small class="text-muted">Projects Submitted</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="fw-bold text-info mb-1">{{ $graded_count }}</h4>
                            <small class="text-muted">Projects Graded</small>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3 bg-light rounded">
                            <h4 class="fw-bold text-warning mb-1">
                                {{ $total_projects - $submitted_count }}
                            </h4>
                            <small class="text-muted">Pending Submission</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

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

.countdown-short {
    font-family: 'Courier New', monospace;
    font-weight: bold;
}

.timeline-container {
    position: relative;
    padding-left: 2rem;
}

.timeline-item {
    position: relative;
}

.timeline-marker {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    font-size: 1.5rem;
    color: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.timeline-marker.normal {
    background: linear-gradient(135deg, #4299e1, #3182ce);
}

.timeline-marker.warning {
    background: linear-gradient(135deg, #ed8936, #dd6b20);
}

.timeline-marker.urgent {
    background: linear-gradient(135deg, #f56565, #e53e3e);
    animation: pulse 2s infinite;
}

.timeline-marker.past {
    background: linear-gradient(135deg, #718096, #4a5568);
}

.countdown-timer {
    margin-top: 0.5rem;
}

.countdown-text {
    font-family: 'Courier New', monospace;
    font-weight: bold;
    color: #ed8936;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Time-based greeting
    const hour = new Date().getHours();
    const greetingText = document.getElementById('greetingText');
    
    if (hour < 12) {
        greetingText.textContent = 'Good morning';
    } else if (hour < 18) {
        greetingText.textContent = 'Good afternoon';
    } else {
        greetingText.textContent = 'Good evening';
    }

    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Countdown Timer for short format
    function updateShortCountdown() {
        const elements = document.querySelectorAll('.countdown-short');
        elements.forEach(function(element) {
            const deadline = parseInt(element.getAttribute('data-deadline'));
            const now = Math.floor(Date.now() / 1000);
            const diff = deadline - now;
            
            if (diff <= 0) {
                element.textContent = 'Due';
                return;
            }
            
            const days = Math.floor(diff / 86400);
            const hours = Math.floor((diff % 86400) / 3600);
            
            if (days > 0) {
                element.textContent = days + 'd ' + hours + 'h';
            } else if (hours > 0) {
                element.textContent = hours + 'h';
            } else {
                const minutes = Math.floor((diff % 3600) / 60);
                element.textContent = minutes + 'm';
            }
        });
    }
    
    // Enhanced Countdown Timer for timeline
    function updateTimelineCountdown() {
        const timers = document.querySelectorAll('.countdown-timer');
        timers.forEach(function(timer) {
            const deadlineEl = timer.querySelector('[data-deadline]');
            if (!deadlineEl) return;
            
            const deadline = parseInt(deadlineEl.getAttribute('data-deadline'));
            const now = Math.floor(Date.now() / 1000);
            const diff = deadline - now;
            const countdownText = timer.querySelector('.countdown-text');
            
            if (!countdownText) return;
            
            if (diff <= 0) {
                countdownText.textContent = 'Deadline Passed';
                countdownText.style.color = '#e53e3e';
                return;
            }
            
            const days = Math.floor(diff / 86400);
            const hours = Math.floor((diff % 86400) / 3600);
            const minutes = Math.floor((diff % 3600) / 60);
            const seconds = diff % 60;
            
            if (days > 0) {
                countdownText.textContent = `${days}d ${hours}h ${minutes}m remaining`;
                countdownText.style.color = days < 3 ? '#ed8936' : '#4299e1';
            } else if (hours > 0) {
                countdownText.textContent = `${hours}h ${minutes}m ${seconds}s remaining`;
                countdownText.style.color = '#ed8936';
            } else {
                countdownText.textContent = `${minutes}m ${seconds}s remaining`;
                countdownText.style.color = '#f56565';
            }
        });
    }
    
    updateShortCountdown();
    updateTimelineCountdown();
    setInterval(updateShortCountdown, 60000); // Update every minute
    setInterval(updateTimelineCountdown, 1000); // Update every second for timeline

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
});
</script>
@endsection