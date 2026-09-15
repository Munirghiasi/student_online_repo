@extends('layouts.bootstrap')

@section('title', 'Teacher Dashboard')

@section('content')
@php use Illuminate\Support\Str; @endphp
<!-- Welcome Header with Profile Summary -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                            <div class="avatar-placeholder rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" 
                                 style="width: 80px; height: 80px; font-size: 2rem; font-weight: bold;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div>
                                <h2 class="mb-1 fw-bold text-dark">
                                    <i class="bi bi-person-badge me-2 text-primary"></i>{{ auth()->user()->name }}
                                </h2>
                                <p class="text-muted mb-0" id="timeGreeting">
                                    <i class="bi bi-clock me-1"></i>
                                    <span id="greetingText"></span>! Welcome back to your dashboard.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="row text-center">
                            <div class="col-4">
                                <h4 class="fw-bold text-primary mb-0">{{ $total_students ?? 0 }}</h4>
                                <small class="text-muted">Students</small>
                            </div>
                            <div class="col-4">
                                <h4 class="fw-bold text-success mb-0">{{ $active_projects ?? 0 }}</h4>
                                <small class="text-muted">Active</small>
                            </div>
                            <div class="col-4">
                                <h4 class="fw-bold text-warning mb-0">{{ $pending_grades }}</h4>
                                <small class="text-muted">Pending</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Announcements Feed -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-megaphone me-2 text-primary"></i>Announcements Board
                </h5>
                <a href="{{ route('teacher.announcements.create') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-circle me-1"></i>Post new
                </a>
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
                                        {!! Str::limit(strip_tags($announcement->body), 160) !!}
                                    </p>
                                    <div class="text-muted small">
                                        <i class="bi bi-person me-1"></i>{{ optional($announcement->author)->name ?? 'System' }}
                                        <span class="mx-2">•</span>
                                        <i class="bi bi-clock-history me-1"></i>{{ $announcement->published_at?->diffForHumans() ?? 'Draft' }}
                                    </div>
                                </div>
                                <a href="{{ route('teacher.announcements.index') }}" class="btn btn-sm btn-outline-secondary">
                                    Manage
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="card-body text-center py-5">
                        <i class="bi bi-megaphone display-4 text-muted mb-3"></i>
                        <h5 class="text-muted">No announcements yet</h5>
                        <p class="text-muted mb-0">Share quick updates or reminders with your classes.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards with Progress -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #667eea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title text-muted mb-2">
                            <i class="bi bi-folder me-2 text-primary"></i>Total Projects
                        </h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $total_projects }}</h2>
                        <small class="text-muted">{{ $active_projects ?? $total_projects }} active</small>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-2 rounded">
                        <i class="bi bi-folder text-primary fs-4"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar bg-primary" style="width: {{ min(($active_projects ?? $total_projects) / max($total_projects, 1) * 100, 100) }}%"></div>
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
                            <i class="bi bi-file-earmark-arrow-up me-2 text-success"></i>Total Submissions
                        </h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $total_submissions }}</h2>
                        <small class="text-muted">{{ $pending_grades }} pending review</small>
                    </div>
                    <div class="bg-success bg-opacity-10 p-2 rounded">
                        <i class="bi bi-file-earmark-arrow-up text-success fs-4"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar bg-success" style="width: {{ $total_submissions > 0 ? (($total_submissions - $pending_grades) / $total_submissions * 100) : 0 }}%"></div>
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
                            <i class="bi bi-clock-history me-2 text-warning"></i>Pending Grades
                        </h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $pending_grades }}</h2>
                        <small class="text-muted">Need attention</small>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-2 rounded">
                        <i class="bi bi-clock-history text-warning fs-4"></i>
                    </div>
                </div>
                @if($pending_grades > 0)
                <div class="mt-3">
                    <span class="badge bg-warning text-dark animate-pulse">
                        <i class="bi bi-exclamation-triangle me-1"></i>Action Required
                    </span>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #9f7aea;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="card-title text-muted mb-2">
                            <i class="bi bi-check-circle me-2 text-info"></i>Graded
                        </h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $graded_count ?? ($total_submissions - $pending_grades) }}</h2>
                        <small class="text-muted">Completed</small>
                    </div>
                    <div class="bg-info bg-opacity-10 p-2 rounded">
                        <i class="bi bi-check-circle text-info fs-4"></i>
                    </div>
                </div>
                <div class="progress mt-3" style="height: 6px;">
                    <div class="progress-bar bg-info" style="width: {{ $total_submissions > 0 ? ((($graded_count ?? ($total_submissions - $pending_grades)) / $total_submissions) * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions & Search -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('projects.create') }}" class="btn btn-primary px-4 py-2 fw-semibold">
                        <i class="bi bi-plus-circle me-2"></i>Create New Project
                    </a>
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-primary px-4 py-2 fw-semibold">
                        <i class="bi bi-list-ul me-2"></i>View All Projects
                    </a>
                    <a href="{{ route('submissions.index') }}" class="btn btn-outline-success px-4 py-2 fw-semibold">
                        <i class="bi bi-file-earmark-arrow-up me-2"></i>All Submissions
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
                <form id="projectSearchForm" class="d-flex">
                    <input type="text" class="form-control me-2" id="projectSearch" placeholder="Search projects...">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-bar-chart me-2 text-primary"></i>Grading Progress by Project
                </h5>
            </div>
            <div class="card-body">
                <canvas id="gradingChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-pie-chart me-2 text-success"></i>Submission Status Overview
                </h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Notifications Panel & Pending Submissions -->
<div class="row mb-4">
    <!-- Notifications Panel -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-bell me-2 text-warning"></i>Notifications
                    </h5>
                    <span class="badge bg-warning" id="notificationCount">{{ $pending_submissions->count() }}</span>
                </div>
            </div>
            <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                @if($pending_submissions->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($pending_submissions->take(10) as $submission)
                            <div class="list-group-item border-0 py-3 notification-item">
                                <div class="d-flex align-items-start">
                                    <div class="bg-warning bg-opacity-10 p-2 rounded me-3">
                                        <i class="bi bi-file-earmark-arrow-up text-warning"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-semibold mb-1 small">{{ $submission->project->title }}</h6>
                                        <p class="text-muted small mb-1">{{ $submission->student->name }} submitted</p>
                                        <small class="text-muted">{{ $submission->submitted_at->diffForHumans() }}</small>
                                    </div>
                                    <a href="{{ route('submissions.show', $submission) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="card-body text-center py-5">
                        <i class="bi bi-check-circle display-4 text-success mb-3"></i>
                        <p class="text-muted mb-0">No new notifications</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Pending Submissions Section (Collapsible) -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-exclamation-triangle me-2 text-warning"></i>Pending Grading
                        <span class="badge bg-warning ms-2">{{ $pending_submissions->count() }}</span>
                    </h5>
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#pendingSubmissions">
                        <i class="bi bi-chevron-down" id="collapseIcon"></i>
                    </button>
                </div>
            </div>
            <div class="collapse show" id="pendingSubmissions">
                <div class="card-body p-0">
                    @if($pending_submissions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Project</th>
                                    <th>Student</th>
                                    <th>Submitted At</th>
                                    <th>Days Waiting</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pending_submissions as $submission)
                                <tr>
                                    <td><strong>{{ $submission->project->title }}</strong></td>
                                    <td>{{ $submission->student->name }}</td>
                                    <td>{{ $submission->submitted_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        @php
                                            $daysWaiting = $submission->submitted_at->diffInDays(now());
                                        @endphp
                                        <span class="badge {{ $daysWaiting > 3 ? 'bg-danger' : ($daysWaiting > 1 ? 'bg-warning' : 'bg-info') }}">
                                            {{ $daysWaiting }} {{ $daysWaiting == 1 ? 'day' : 'days' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('submissions.show', $submission) }}" class="btn btn-outline-primary">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                            <a href="{{ route('submissions.edit', $submission) }}" class="btn btn-outline-success">
                                                <i class="bi bi-star"></i> Grade
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="card-body text-center py-5">
                        <i class="bi bi-check-circle display-4 text-success mb-3"></i>
                        <h5 class="text-muted">All Caught Up!</h5>
                        <p class="text-muted mb-0">No pending submissions to grade.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Projects Section with Filters -->
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="bi bi-folder me-2 text-primary"></i>My Projects
                    </h5>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" id="statusFilter" style="width: auto;">
                            <option value="all">All Status</option>
                            <option value="active">Active</option>
                            <option value="closed">Closed</option>
                        </select>
                        <select class="form-select form-select-sm" id="sortFilter" style="width: auto;">
                            <option value="latest">Latest First</option>
                            <option value="deadline">By Deadline</option>
                            <option value="submissions">Most Submissions</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                @if($projects->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="projectsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Deadline</th>
                                    <th>Submissions</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($projects as $project)
                                @php
                                    $deadline = $project->deadline;
                                    $deadlineTimestamp = optional($deadline)->getTimestamp();
                                @endphp
                                <tr data-status="{{ $project->isPastDeadline() ? 'closed' : 'active' }}" 
                                    data-deadline="{{ $deadlineTimestamp ?? 0 }}"
                                    data-submissions="{{ $project->submissions_count ?? 0 }}">
                                    <td><strong>{{ $project->title }}</strong></td>
                                    <td>
                                        {{ $deadline ? $deadline->format('M d, Y H:i') : 'No deadline set' }}
                                        @if($deadline && !$project->isPastDeadline() && $deadline->diffInDays(now()) < 7)
                                            <span class="badge bg-warning ms-2">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ $deadline->diffForHumans() }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $project->submissions_count ?? 0 }} submissions</span>
                                    </td>
                                    <td>
                                        @if($project->isPastDeadline())
                                            <span class="badge bg-secondary">Closed</span>
                                        @else
                                            <span class="badge bg-success">Active</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('projects.show', $project) }}" class="btn btn-outline-primary" 
                                               data-bs-toggle="tooltip" title="View Project">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-warning"
                                               data-bs-toggle="tooltip" title="Edit Project">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                                <tr class="no-results-row d-none">
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-search me-2"></i>No projects match your filters.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @else
                <div class="card-body text-center py-5">
                    <i class="bi bi-folder display-4 text-muted mb-3"></i>
                    <h5 class="text-muted">No Projects Yet</h5>
                    <p class="text-muted mb-3">Start by creating your first project.</p>
                    <a href="{{ route('projects.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Create Project
                    </a>
                </div>
                @endif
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

.notification-item {
    transition: background-color 0.2s ease;
}

.notification-item:hover {
    background-color: #f8f9fa;
}

body.dark-mode .notification-item:hover {
    background-color: #374151;
}
</style>

@push('scripts')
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

    // Collapsible section icon toggle
    const collapseElement = document.getElementById('pendingSubmissions');
    const collapseIcon = document.getElementById('collapseIcon');
    if (collapseElement) {
        collapseElement.addEventListener('show.bs.collapse', function () {
            collapseIcon.className = 'bi bi-chevron-up';
        });
        collapseElement.addEventListener('hide.bs.collapse', function () {
            collapseIcon.className = 'bi bi-chevron-down';
        });
    }

    // Project Search
    const searchForm = document.getElementById('projectSearchForm');
    const searchInput = document.getElementById('projectSearch');
    const projectsTable = document.getElementById('projectsTable');
    
    const statusFilter = document.getElementById('statusFilter');
    const noResultsRow = projectsTable ? projectsTable.querySelector('.no-results-row') : null;
    const projectRows = projectsTable ? Array.from(projectsTable.querySelectorAll('tbody tr'))
        .filter(row => !row.classList.contains('no-results-row')) : [];

    function applyProjectFilters() {
        if (!projectsTable) {
            return;
        }

        const searchTerm = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const statusValue = statusFilter ? statusFilter.value : 'all';
        let visibleCount = 0;

        projectRows.forEach(row => {
            const matchesSearch = row.textContent.toLowerCase().includes(searchTerm);
            const matchesStatus = statusValue === 'all' || row.dataset.status === statusValue;

            if (matchesSearch && matchesStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (noResultsRow) {
            if (visibleCount === 0) {
                noResultsRow.classList.remove('d-none');
            } else {
                noResultsRow.classList.add('d-none');
            }
        }
    }

    if (searchForm && projectsTable) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            applyProjectFilters();
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyProjectFilters);
        }
    }

    if (statusFilter && projectsTable) {
        statusFilter.addEventListener('change', applyProjectFilters);
    }

    // Sort Filter
    const sortFilter = document.getElementById('sortFilter');
    if (sortFilter && projectsTable) {
        sortFilter.addEventListener('change', function() {
            const tbody = projectsTable.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            
            rows.sort((a, b) => {
                if (this.value === 'deadline') {
                    return parseInt(a.getAttribute('data-deadline')) - parseInt(b.getAttribute('data-deadline'));
                } else if (this.value === 'submissions') {
                    return parseInt(b.getAttribute('data-submissions')) - parseInt(a.getAttribute('data-submissions'));
                } else {
                    return 0; // Latest first (default order)
                }
            });
            
            rows.forEach(row => tbody.appendChild(row));
            applyProjectFilters();
        });
    }

    // Grading Progress Chart
    @if(isset($grading_data) && count($grading_data) > 0)
    const gradingCtx = document.getElementById('gradingChart');
    if (gradingCtx) {
        new Chart(gradingCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_column($grading_data, 'project')) !!},
                datasets: [{
                    label: 'Graded',
                    data: {!! json_encode(array_column($grading_data, 'graded')) !!},
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }, {
                    label: 'Pending',
                    data: {!! json_encode(array_column($grading_data, 'pending')) !!},
                    backgroundColor: 'rgba(255, 206, 86, 0.6)',
                    borderColor: 'rgba(255, 206, 86, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                }
            }
        });
    }
    @endif

    // Submission Status Chart
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Graded', 'Pending'],
                datasets: [{
                    data: [{{ $graded_count ?? ($total_submissions - $pending_grades) }}, {{ $pending_grades }}],
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)'
                    ],
                    borderColor: [
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endsection
